<?php

namespace syahrulzzadie\SatuSehat\Utilitys;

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
                $message = curl_error($ch);
                self::tutup(); // koneksi bermasalah: request berikutnya membuka koneksi baru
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
            return [
                'status' => true,
                'response' => $response,
                'http_code' => $httpCode
            ];
        } catch (\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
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
        $hasil = self::send('POST', $url, $body, 'application/json');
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
        return self::send('PUT', $url, json_encode($formData), 'application/json');
    }

    /**
     * JSON Patch (RFC 6902), dipakai Postman SATUSEHAT untuk ClinicalImpression,
     * CarePlan, EpisodeOfCare, Location, dll.
     */
    public static function patch($url,$operations)
    {
        return self::send('PATCH', $url, json_encode($operations), 'application/json-patch+json');
    }

    public static function delete($url)
    {
        return self::send('DELETE', $url, null, 'application/json');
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
