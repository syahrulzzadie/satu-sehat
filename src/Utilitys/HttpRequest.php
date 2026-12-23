<?php

namespace syahrulzzadie\SatuSehat\Utilitys;

use Illuminate\Support\Facades\Cache;
use syahrulzzadie\SatuSehat\JsonResponse as jsonResponse;

class HttpRequest
{
    /** Handle curl dipakai ulang dalam satu proses: koneksi HTTPS keep-alive, tanpa handshake TLS tiap request. */
    private static $ch = null;

    /**
     * Penjaga duplikat POST (diisi aplikasi, mis. SIM): fn(string $url, string $body): ?string. Bila mengembalikan string,
     * string itu dipakai sebagai respons dan POST tidak dilakukan (data yang sama sudah pernah tersimpan di Satu Sehat).
     */
    public static $sebelumPost = null;

    /** fn(string $url, string $body, array $hasil): void, dipanggil setelah POST (hasil berisi status, response / message, http_code). */
    public static $setelahPost = null;

    /**
     * Penjaga duplikat bawaan untuk POST resource FHIR: body yang sama (urn:uuid Bundle diabaikan) yang berhasil
     * tersimpan dalam N detik terakhir tidak dikirim ulang, respons sebelumnya yang dikembalikan ('duplikat' => true).
     * Kiriman identik yang masih berjalan (klik dua kali / dua worker) langsung ditolak. 0 = nonaktif.
     */
    public static $jedaDuplikat = 600;

    /** Masa berlaku kunci "sedang dikirim": lebih lama dari kasus terburuk send() (30 dtk x 3 percobaan + jeda 429). */
    const KUNCI_KIRIM_DETIK = 120;

    /**
     * Field yang diisi builder dengan jam saat ini (DateTimeFormat::now): diabaikan saat membandingkan kiriman,
     * agar klik ulang beberapa detik kemudian tetap dikenali sebagai data yang sama.
     */
    const FIELD_WAKTU_KIRIM = [
        'Composition' => [['date']]
    ];

    /**
     * Tindakan, obat & permintaan lab/radiologi: duplikat ditentukan dari KEJADIANNYA (pasien, kunjungan, kode, tanggal & jam),
     * bukan dari seluruh isi data, dan diingat lebih lama (default 7 hari) karena rawat inap sering dikirim saat pulang.
     */
    public static $jedaDuplikatKejadian = 604800;

    /** Diagnosa dijaga per kunjungan tanpa waktu: TTL panjang agar rawat inap lama tetap terlindungi (detik, default 90 hari). */
    public static $jedaDuplikatDiagnosa = 7776000;

    private static function handle()
    {
        if (self::$ch === null) {
            self::$ch = curl_init();
        } else {
            curl_reset(self::$ch);
        }
        return self::$ch;
    }

    private static function tutup()
    {
        if (self::$ch !== null) {
            curl_close(self::$ch);
            self::$ch = null;
        }
    }

    /**
     * Kirim request ke Satu Sehat. Jika token ditolak (401), token di-cache
     * dibuang lalu request diulang sekali dengan token baru. Bila dibatasi
     * (429 rate limit), request diulang sekali setelah jeda singkat.
     */
    private static function send($method, $url, $body, $contentType, $retry = true, $headers = [], $retryLimit = true)
    {
        $getToken = jsonResponse\Auth::getToken();
        if (!$getToken['status']) {
            return jsonResponse\Error::getToken($getToken);
        }
        try {
            $ch = self::handle();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_ENCODING, ''); // terima gzip: respons lebih kecil
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            if ($method == 'GET') {
                curl_setopt($ch, CURLOPT_HTTPGET, true);
            } else if ($method == 'POST') {
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            } else {
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
                if ($body !== null) {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
                }
            }
            curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge([
                'Content-Type: '.$contentType,
                'Authorization: Bearer ' . $getToken['token']
            ], $headers));
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                $errno = curl_errno($ch);
                $timeout = $errno == CURLE_OPERATION_TIMEDOUT;
                $sebab = [
                    CURLE_COULDNT_RESOLVE_HOST => 'Alamat server Satu Sehat tidak ditemukan. Periksa koneksi internet / DNS server.',
                    CURLE_COULDNT_CONNECT => 'Tidak bisa terhubung ke server Satu Sehat. Periksa koneksi internet, firewall, atau proxy.',
                    CURLE_OPERATION_TIMEDOUT => 'Satu Sehat tidak merespons dalam 30 detik (koneksi lambat atau server sibuk).',
                    CURLE_SSL_CONNECT_ERROR => 'Gagal membuat koneksi aman (SSL). Periksa jam server dan sertifikat CA.',
                    60 => 'Sertifikat SSL Satu Sehat tidak bisa diverifikasi. Perbarui CA bundle (cacert.pem) di PHP.'
                ];
                $message = ($sebab[$errno] ?? 'Gagal terhubung ke Satu Sehat.').' (teknis: '.curl_error($ch).')';
                self::tutup(); // koneksi bermasalah: request berikutnya membuka koneksi baru
                if ($timeout && $method != 'GET') {
                    // data mungkin sudah tersimpan walau respons tidak diterima
                    $message .= '. Data mungkin sudah tersimpan, cek di Satu Sehat sebelum mengirim ulang.';
                }
                return [
                    'status' => false,
                    'message' => $message
                ];
            }
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($httpCode == 401 && $retry) {
                jsonResponse\Auth::forgetToken();
                return self::send($method, $url, $body, $contentType, false, $headers, $retryLimit);
            }
            // hanya 429: request pasti belum diproses, jadi aman diulang (503/504 bisa sudah tersimpan -> duplikat)
            if ($httpCode == 429 && $retryLimit) {
                sleep(2);
                return self::send($method, $url, $body, $contentType, $retry, $headers, false);
            }
            if ($httpCode >= 400 && $contentType != 'text/plain' && !is_array(json_decode($response, true))) {
                // respons error tanpa JSON (halaman HTML gateway): jelaskan dari kode HTTP; KYC (text/plain terenkripsi) dibiarkan
                return ['status' => false, 'http_code' => $httpCode, 'message' => self::pesanHttp($httpCode, $method)];
            }
            return [
                'status' => true,
                'response' => $response,
                'http_code' => $httpCode
            ];
        } catch (\Throwable $e) {
            return ['status' => false, 'message' => 'Gagal mengirim ke Satu Sehat: '.$e->getMessage()];
        }
    }

    private static function pesanHttp($code, $method)
    {
        if ($code == 401 || $code == 403) {
            return 'Akses ke Satu Sehat ditolak (HTTP '.$code.'). Periksa Client ID / Secret dan ID organisasi di pengaturan .env.';
        }
        if ($code == 404) {
            return 'Alamat atau data tidak ditemukan di Satu Sehat (HTTP 404).';
        }
        if ($code == 429) {
            return 'Terlalu banyak pengiriman ke Satu Sehat dalam waktu singkat (HTTP 429). Coba lagi beberapa saat.';
        }
        if ($code >= 500) {
            return 'Server Satu Sehat sedang gangguan (HTTP '.$code.'). Coba lagi nanti.'
                .($method != 'GET' ? ' Data mungkin sudah tersimpan, cek di Satu Sehat sebelum mengirim ulang.' : '');
        }
        return 'Permintaan ditolak Satu Sehat (HTTP '.$code.').';
    }

    /**
     * Lepas penjaga duplikat untuk resource yang sudah dibatalkan (entered-in-error),
     * supaya data yang sama boleh dikirim ulang sebagai data baru.
     */
    public static function lupakanDuplikat($resourceType, $id)
    {
        $ref = 'satusehat_post_ref_'.md5(Enviroment::clientId().'|'.$resourceType.'/'.$id);
        $kunci = Cache::get($ref);
        if ($kunci) {
            Cache::forget($kunci);
        }
        Cache::forget($ref);
    }

    /** Kunci cache penjaga duplikat, null bila penjaga tidak berlaku untuk URL ini. */
    private static function kunciDuplikat($url, $formData)
    {
        if (self::$jedaDuplikat <= 0 || strpos($url, Constant::$baseUrl) !== 0 || !is_array($formData)) {
            return null; // hanya POST data FHIR; pencarian/SSRME/KFA lewat POST tidak ditahan
        }
        $kejadian = self::kunciKejadian($formData);
        if ($kejadian !== null) {
            $ttl = ($formData['resourceType'] ?? null) == 'Condition' ? self::$jedaDuplikatDiagnosa : self::$jedaDuplikatKejadian;
            return ['kunci' => 'satusehat_post_kejadian_'.md5(Enviroment::clientId().'|'.$kejadian), 'ttl' => $ttl];
        }
        if (($formData['resourceType'] ?? null) == 'Bundle') {
            foreach ($formData['entry'] ?? [] as $i => $entry) {
                if (isset($entry['resource'])) {
                    $formData['entry'][$i]['resource'] = self::tanpaWaktuKirim($entry['resource']);
                }
            }
        } else {
            $formData = self::tanpaWaktuKirim($formData);
        }
        $body = preg_replace('/urn:uuid:[0-9a-fA-F-]{36}/', 'urn:uuid', json_encode($formData));
        return ['kunci' => 'satusehat_post_'.md5(Enviroment::clientId().'|'.$url.'|'.$body), 'ttl' => self::$jedaDuplikat];
    }

    /** Waktu kejadian tindakan / obat (null bila bukan resource tersebut atau waktunya kosong). */
    public static function waktuKejadian(array $resource)
    {
        switch ($resource['resourceType'] ?? null) {
            case 'Procedure':
                return $resource['performedDateTime'] ?? ($resource['performedPeriod']['start'] ?? null);
            case 'MedicationRequest':
                return $resource['authoredOn'] ?? null;
            case 'MedicationDispense':
                return $resource['whenHandedOver'] ?? null;
            case 'MedicationAdministration':
                return $resource['effectiveDateTime'] ?? ($resource['effectivePeriod']['start'] ?? null);
            case 'ServiceRequest':
                return $resource['authoredOn'] ?? ($resource['occurrenceDateTime'] ?? ($resource['occurrencePeriod']['start'] ?? null));
            case 'Observation':
                if (self::hasilLabRad($resource)) {
                    return $resource['issued'] ?? null; // hasil lab / radiologi: jam hasil keluar
                }
                return $resource['effectiveDateTime'] ?? ($resource['effectivePeriod']['start'] ?? ($resource['effectiveInstant'] ?? null));
            case 'DiagnosticReport':
                return $resource['issued'] ?? null; // jam hasil keluar, bukan jam pemeriksaan
        }
        return null;
    }

    /** Observation hasil lab / radiologi: kategori laboratory / imaging. */
    public static function hasilLabRad(array $resource)
    {
        return self::berkategori($resource, ['laboratory', 'imaging']);
    }

    /** Kategori Observation berupa array FHIR atau string shortcut builder. */
    private static function berkategori(array $resource, array $dicari)
    {
        $kategori = $resource['category'] ?? [];
        if (is_string($kategori)) {
            return in_array($kategori, $dicari);
        }
        foreach ((array) $kategori as $concept) {
            if (is_array($concept) && array_intersect($dicari, array_column($concept['coding'] ?? [], 'code'))) {
                return true;
            }
        }
        return false;
    }

    /** Daftar "system|code" (urut) dari CodeableConcept. */
    public static function kodeConcept($concept)
    {
        $codes = [];
        foreach ((is_array($concept) ? $concept['coding'] ?? [] : []) as $coding) {
            if (!empty($coding['code'])) {
                $codes[] = ($coding['system'] ?? '').'|'.$coding['code'];
            }
        }
        sort($codes);
        return $codes;
    }

    /** Kode lokasi tubuh diagnosa (Condition.bodySite berupa list), mis. mata kiri / mata kanan. */
    public static function kodeLokasi(array $condition)
    {
        $codes = [];
        foreach ($condition['bodySite'] ?? [] as $lokasi) {
            $codes = array_merge($codes, self::kodeConcept($lokasi));
        }
        sort($codes);
        return $codes;
    }

    /**
     * Identitas obat. Referensi "#..." hanya nomor lokal di dalam kiriman dan bisa sama untuk obat berbeda,
     * jadi yang dibandingkan isi obatnya: kode KFA, atau komposisi untuk racikan tanpa kode.
     */
    private static function identitasObat(array $resource)
    {
        $ref = $resource['medicationReference']['reference'] ?? '';
        if ($ref === '') {
            return implode(',', self::kodeConcept($resource['medicationCodeableConcept'] ?? []));
        }
        foreach ($ref[0] == '#' ? $resource['contained'] ?? [] : [] as $obat) {
            if ('#'.($obat['id'] ?? '') === $ref) {
                $kode = self::kodeConcept($obat['code'] ?? []);
                unset($obat['id'], $obat['identifier']);
                return $kode ? implode(',', $kode) : md5(json_encode($obat['ingredient'] ?? $obat));
            }
        }
        return $ref;
    }

    /**
     * Observasi selain TTV, lab & radiologi (pemeriksaan fisik, survei, SMPK) sering memakai satu kode umum untuk beberapa
     * temuan pada jam yang sama (penyebab kematian a/b/c/d), jadi isinya ikut dibandingkan. '' = isi tidak dibandingkan.
     */
    private static function isiObservasi(array $resource)
    {
        if (self::berkategori($resource, ['vital-signs', 'laboratory', 'imaging'])) {
            return '';
        }
        $isi = ['text' => $resource['code']['text'] ?? null];
        foreach ($resource as $field => $nilai) {
            if ($field == 'component' || strpos($field, 'value') === 0) {
                $isi[$field] = $nilai;
            }
        }
        ksort($isi);
        return ';'.md5(json_encode($isi));
    }

    private static function kunciKejadian(array $resource)
    {
        $kode = function ($concept) {
            return implode(',', self::kodeConcept($concept));
        };
        $type = $resource['resourceType'] ?? null;
        if ($type == 'Condition') {
            // diagnosa ketat: pasien + kunjungan + kode (+ lokasi tubuh bila diisi), tanpa waktu & kategori
            $encounter = $resource['encounter']['reference'] ?? '';
            $codes = $kode($resource['code'] ?? []);
            $bagian = [$type, $resource['subject']['reference'] ?? '', $encounter, $codes];
            if ($lokasi = self::kodeLokasi($resource)) {
                $bagian[] = implode(',', $lokasi);
            }
            return $encounter !== '' && $codes !== '' ? implode('#', $bagian) : null;
        }
        $waktu = self::waktuKejadian($resource);
        if (!is_string($waktu) || ($detik = strtotime($waktu)) === false) {
            return null;
        }
        $ref = function ($field) use ($resource) {
            $list = isset($resource[$field]['reference']) ? [$resource[$field]] : ($resource[$field] ?? []);
            return implode(',', array_column($list, 'reference'));
        };
        // pembeda selain kode: spesimen / janin (focus) / lokasi tubuh / isi observasi, spesimen laporan hasil
        $pembeda = [
            'MedicationDispense' => $ref('authorizingPrescription'),
            'Observation' => implode(';', [$ref('specimen'), $ref('focus'), $kode($resource['bodySite'] ?? [])]).($type == 'Observation' ? self::isiObservasi($resource) : ''),
            'DiagnosticReport' => $ref('specimen')
        ];
        $bagian = [
            $type,
            $resource['subject']['reference'] ?? '',
            $resource['encounter']['reference'] ?? ($resource['context']['reference'] ?? ''),
            in_array($type, ['Procedure', 'ServiceRequest', 'Observation', 'DiagnosticReport']) ? $kode($resource['code'] ?? []) : self::identitasObat($resource),
            $pembeda[$type] ?? '',
            gmdate('Y-m-d\TH:i:s', $detik) // zona waktu disamakan: 14:00+07:00 == 07:00Z
        ];
        return implode('#', $bagian);
    }

    private static function tanpaWaktuKirim(array $resource)
    {
        foreach (self::FIELD_WAKTU_KIRIM[$resource['resourceType'] ?? ''] ?? [] as $path) {
            $node = &$resource;
            $last = array_pop($path);
            foreach ($path as $key) {
                if (!isset($node[$key]) || !is_array($node[$key])) {
                    unset($node);
                    continue 2;
                }
                $node = &$node[$key];
            }
            unset($node[$last]);
            unset($node);
        }
        return $resource;
    }

    public static function get($url)
    {
        return self::send('GET', $url, null, 'application/x-www-form-urlencoded');
    }

    public static function post($url,$formData)
    {
        $body = json_encode($formData);
        if (self::$sebelumPost) {
            try {
                $tersimpan = (self::$sebelumPost)($url, $body);
            } catch (\Throwable $e) {
                $tersimpan = null; // penjaga bermasalah: kirim seperti biasa
            }
            if ($tersimpan !== null) {
                return ['status' => true, 'response' => $tersimpan, 'http_code' => 200, 'dari_penjaga' => true];
            }
        }
        $penjaga = self::kunciDuplikat($url, $formData);
        $kunci = $penjaga['kunci'] ?? null;
        if ($kunci) {
            $tersimpan = Cache::get($kunci);
            if ($tersimpan !== null) {
                return ['status' => true, 'response' => $tersimpan, 'http_code' => 200, 'duplikat' => true];
            }
            if (!Cache::add($kunci.'_kirim', 1, self::KUNCI_KIRIM_DETIK)) {
                return ['status' => false, 'duplikat' => true, 'message' => 'Data yang sama sedang dikirim ke Satu Sehat, tunggu hingga selesai.'];
            }
        }
        try {
            $hasil = self::send('POST', $url, $body, 'application/json');
            // hasil disimpan SEBELUM kunci "sedang dikirim" dilepas, supaya tidak ada celah kirim ganda
            if ($kunci && $hasil['status'] && $hasil['http_code'] >= 200 && $hasil['http_code'] < 300) {
                Cache::put($kunci, $hasil['response'], $penjaga['ttl']);
                // Resource/id -> kunci, agar bisa dilepas saat data ditandai entered-in-error. Hanya untuk POST satu
                // resource: kunci Bundle tidak dilepas, karena kirim ulang Bundle yang sama akan menggandakan semua entry lain.
                $data = json_decode($hasil['response'], true);
                if (isset($data['id'], $data['resourceType']) && $data['resourceType'] != 'Bundle') {
                    Cache::put('satusehat_post_ref_'.md5(Enviroment::clientId().'|'.$data['resourceType'].'/'.$data['id']), $kunci, $penjaga['ttl']);
                }
            }
        } finally {
            if ($kunci) {
                Cache::forget($kunci.'_kirim');
            }
        }
        if (self::$setelahPost) {
            try {
                (self::$setelahPost)($url, $body, $hasil);
            } catch (\Throwable $e) {
                // pencatatan gagal tidak membatalkan hasil kirim
            }
        }
        return $hasil;
    }

    /**
     * POST JSON dengan header tambahan, mis. ['X-Encryption-Disabled: true'] untuk KPTL.
     */
    public static function postWithHeaders($url,$formData,array $headers)
    {
        return self::send('POST', $url, json_encode($formData), 'application/json', true, $headers);
    }

    public static function postTextPlain($url,$textPlain)
    {
        return self::send('POST', $url, $textPlain, 'text/plain');
    }

    public static function put($url,$formData)
    {
        $http = self::send('PUT', $url, json_encode($formData), 'application/json');
        // isi resource berubah (mis. kode diagnosa diganti): penjaga yang menunjuk ID ini sudah tidak sesuai
        if ($http['status'] && strpos($url, Constant::$baseUrl) === 0 && preg_match('#/([A-Z][A-Za-z]+)/([A-Za-z0-9\-.]{1,64})$#', $url, $m)) {
            self::lupakanDuplikat($m[1], $m[2]);
        }
        return $http;
    }

    /**
     * JSON Patch (RFC 6902), dipakai Postman SATUSEHAT untuk ClinicalImpression,
     * CarePlan, EpisodeOfCare, Location, dll.
     */
    public static function patch($url,$operations)
    {
        return self::send('PATCH', $url, json_encode($operations), 'application/json-patch+json');
    }

    public static function poolGet($urls = [])
    {
        $responses = [];
        foreach ($urls as $name => $url) {
            $responses[$name] = self::get($url);
        }
        return $responses;
    }
}
