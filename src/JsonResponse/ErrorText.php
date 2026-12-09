<?php

namespace syahrulzzadie\SatuSehat\JsonResponse;

/**
 * Menerjemahkan error teknis Satu Sehat (OperationOutcome FHIR) menjadi penjelasan bahasa Indonesia
 * yang bisa dipahami petugas non-IT. Teks asli tetap disimpan di 'teknis' untuk developer.
 */
class ErrorText
{
    const RESOURCE = [
        'Account' => 'Akun tagihan pasien', 'AllergyIntolerance' => 'Riwayat alergi',
        'BillingStatus' => 'Status penagihan', 'BiologicallyDerivedProduct' => 'Produk darah',
        'Bundle' => 'Paket data (Bundle)', 'CarePlan' => 'Rencana perawatan', 'ChargeItem' => 'Item biaya',
        'ChargeItemResponse' => 'Tanggapan item biaya', 'Claim' => 'Klaim', 'ClaimResponse' => 'Tanggapan klaim',
        'ClinicalImpression' => 'Kesan klinis / prognosis', 'Communication' => 'Komunikasi / edukasi',
        'CommunicationRequest' => 'Permintaan komunikasi', 'Composition' => 'Dokumen resume medis',
        'Condition' => 'Diagnosis / keluhan', 'Consent' => 'Persetujuan pasien', 'Coverage' => 'Penjaminan / asuransi',
        'CoverageEligibilityRequest' => 'Cek kepesertaan asuransi', 'CoverageEligibilityResponse' => 'Hasil cek kepesertaan',
        'Device' => 'Alat kesehatan', 'DeviceDispense' => 'Penyerahan alat kesehatan', 'DeviceRequest' => 'Permintaan alat kesehatan',
        'DeviceUseStatement' => 'Pemakaian alat kesehatan', 'DiagnosticReport' => 'Hasil pemeriksaan penunjang',
        'DocumentReference' => 'Dokumen', 'Encounter' => 'Kunjungan pasien', 'EpisodeOfCare' => 'Episode perawatan',
        'FamilyMemberHistory' => 'Riwayat penyakit keluarga', 'Goal' => 'Target perawatan', 'HealthcareService' => 'Layanan kesehatan',
        'ImagingStudy' => 'Hasil radiologi (DICOM)', 'Immunization' => 'Imunisasi', 'Invoice' => 'Tagihan',
        'Location' => 'Lokasi / ruangan', 'Medication' => 'Data obat', 'MedicationAdministration' => 'Pemberian obat',
        'MedicationDispense' => 'Penyerahan obat', 'MedicationRequest' => 'Resep obat', 'MedicationStatement' => 'Riwayat konsumsi obat',
        'NutritionOrder' => 'Order diet / gizi', 'Observation' => 'Hasil pemeriksaan / observasi', 'Organization' => 'Organisasi / unit',
        'Patient' => 'Data pasien', 'PaymentNotice' => 'Pemberitahuan pembayaran', 'PaymentReconciliation' => 'Rekonsiliasi pembayaran',
        'Practitioner' => 'Data tenaga kesehatan', 'PractitionerRole' => 'Peran tenaga kesehatan', 'Procedure' => 'Tindakan / prosedur',
        'Provenance' => 'Tanda tangan elektronik', 'QuestionnaireResponse' => 'Jawaban kuesioner / skrining',
        'RelatedPerson' => 'Keluarga / penanggung jawab', 'RiskAssessment' => 'Penilaian risiko',
        'ServiceRequest' => 'Permintaan pemeriksaan / rujukan', 'Specimen' => 'Spesimen / sampel',
        'SupplyDelivery' => 'Pengiriman barang', 'SupplyRequest' => 'Permintaan barang', 'Task' => 'Tugas / alur rujukan',
        'VisionPrescription' => 'Resep kacamata'
    ];

    /** Nama field umum (berlaku di semua resource). */
    const FIELD = [
        'resourceType' => 'jenis resource', 'id' => 'ID data', 'meta' => 'profil data', 'identifier' => 'nomor identitas / nomor rekam',
        'status' => 'status', 'intent' => 'tujuan permintaan', 'category' => 'kategori', 'code' => 'kode', 'subject' => 'pasien',
        'patient' => 'pasien', 'encounter' => 'kunjungan', 'context' => 'kunjungan', 'performer' => 'petugas pelaksana',
        'requester' => 'peminta / dokter pengirim', 'recorder' => 'petugas pencatat', 'asserter' => 'petugas yang menyatakan',
        'author' => 'pembuat', 'participant' => 'tenaga kesehatan yang terlibat', 'individual' => 'tenaga kesehatan',
        'practitioner' => 'tenaga kesehatan', 'location' => 'lokasi / ruangan', 'serviceProvider' => 'fasyankes',
        'managingOrganization' => 'organisasi pengelola', 'partOf' => 'induk organisasi / lokasi', 'organization' => 'organisasi',
        'period' => 'periode waktu', 'start' => 'waktu mulai', 'end' => 'waktu selesai', 'class' => 'jenis kunjungan',
        'statusHistory' => 'riwayat status', 'diagnosis' => 'diagnosis', 'hospitalization' => 'data rawat inap / cara pulang',
        'value' => 'nilai hasil', 'valueQuantity' => 'nilai hasil', 'valueCodeableConcept' => 'nilai hasil (kode)',
        'valueString' => 'nilai hasil (teks)', 'valueBoolean' => 'nilai hasil (ya/tidak)', 'valueInteger' => 'nilai hasil (angka)',
        'unit' => 'satuan', 'system' => 'sistem kode', 'display' => 'keterangan kode', 'coding' => 'kode',
        'effective' => 'waktu pemeriksaan', 'effectiveDateTime' => 'waktu pemeriksaan', 'effectivePeriod' => 'periode pemeriksaan',
        'issued' => 'waktu hasil dikeluarkan', 'onset' => 'waktu mulai sakit', 'onsetDateTime' => 'waktu mulai sakit',
        'recordedDate' => 'tanggal dicatat', 'authoredOn' => 'tanggal dibuat', 'occurrence' => 'waktu pelaksanaan',
        'occurrenceDateTime' => 'waktu pelaksanaan', 'performed' => 'waktu tindakan', 'performedPeriod' => 'waktu tindakan',
        'performedDateTime' => 'waktu tindakan', 'date' => 'tanggal', 'created' => 'tanggal dibuat', 'birthDate' => 'tanggal lahir',
        'clinicalStatus' => 'status klinis', 'verificationStatus' => 'status verifikasi', 'severity' => 'tingkat keparahan',
        'bodySite' => 'lokasi tubuh', 'reasonCode' => 'alasan / indikasi', 'reasonReference' => 'alasan / indikasi',
        'basedOn' => 'dasar permintaan', 'specimen' => 'spesimen', 'result' => 'hasil', 'conclusion' => 'kesimpulan',
        'interpretation' => 'interpretasi', 'referenceRange' => 'nilai rujukan', 'note' => 'catatan', 'text' => 'teks',
        'medication' => 'obat', 'medicationReference' => 'obat', 'medicationCodeableConcept' => 'obat',
        'dosageInstruction' => 'aturan pakai', 'dispenseRequest' => 'jumlah / pengambilan obat', 'quantity' => 'jumlah',
        'form' => 'bentuk sediaan', 'ingredient' => 'komposisi obat', 'extension' => 'data tambahan (extension)',
        'vaccineCode' => 'jenis vaksin', 'lotNumber' => 'nomor batch', 'name' => 'nama', 'family' => 'nama',
        'gender' => 'jenis kelamin', 'address' => 'alamat', 'telecom' => 'kontak (telepon/email)', 'type' => 'jenis',
        'physicalType' => 'jenis fisik lokasi', 'position' => 'koordinat lokasi', 'section' => 'bagian dokumen',
        'title' => 'judul', 'custodian' => 'pemilik dokumen', 'attester' => 'pengesah', 'entry' => 'isi paket data',
        'fullUrl' => 'alamat sementara (urn:uuid)', 'request' => 'perintah kirim', 'reference' => 'rujukan data',
        'insurer' => 'penjamin', 'provider' => 'fasyankes', 'item' => 'rincian', 'total' => 'total',
        'priority' => 'prioritas', 'collection' => 'pengambilan sampel', 'receivedTime' => 'waktu sampel diterima',
        'whenPrepared' => 'waktu obat disiapkan', 'whenHandedOver' => 'waktu obat diserahkan',
        'authorizingPrescription' => 'resep asal', 'lifecycleStatus' => 'status target', 'description' => 'keterangan'
    ];

    /** Arti field yang berbeda per resource. */
    const FIELD_RESOURCE = [
        'Observation.code' => 'jenis pemeriksaan (kode LOINC/SNOMED)', 'Condition.code' => 'kode diagnosis (ICD-10)',
        'Procedure.code' => 'kode tindakan (ICD-9-CM)', 'Medication.code' => 'kode obat (KFA)',
        'MedicationRequest.medicationReference' => 'obat yang diresepkan', 'ServiceRequest.code' => 'jenis pemeriksaan yang diminta',
        'DiagnosticReport.code' => 'jenis laporan hasil', 'Specimen.type' => 'jenis spesimen', 'Encounter.class' => 'jenis kunjungan (rawat jalan/inap/IGD)',
        'Encounter.period' => 'waktu kunjungan', 'Encounter.subject' => 'pasien yang berkunjung', 'Encounter.participant' => 'dokter penanggung jawab (DPJP)',
        'Encounter.location' => 'poli / ruangan kunjungan', 'Encounter.hospitalization' => 'cara pulang / data rawat inap',
        'Composition.section' => 'isi resume medis', 'Patient.address' => 'alamat pasien (sesuai KTP)',
        'Patient.identifier' => 'NIK pasien', 'Patient.birthDate' => 'tanggal lahir pasien', 'Patient.gender' => 'jenis kelamin pasien',
        'Location.physicalType' => 'jenis lokasi (gedung/ruang/bed)', 'Location.partOf' => 'lokasi induk',
        'Organization.partOf' => 'organisasi induk', 'Immunization.vaccineCode' => 'jenis vaksin (KFA)',
        'AllergyIntolerance.code' => 'zat penyebab alergi', 'Claim.item' => 'rincian klaim'
    ];

    const DUKCAPIL = [
        'alamat' => 'alamat', 'no_rt' => 'nomor RT', 'no_rw' => 'nomor RW', 'jenis_kelamin' => 'jenis kelamin',
        'nama' => 'nama', 'tgl_lahir' => 'tanggal lahir', 'tanggal_lahir' => 'tanggal lahir', 'tempat_lahir' => 'tempat lahir'
    ];

    /** Arti issue.code FHIR bila teksnya tidak dikenali. */
    const ISSUE_CODE = [
        'required' => 'ada data wajib yang belum diisi.',
        'value' => 'ada isian yang nilainya tidak valid.',
        'invariant' => 'ada aturan isian yang dilanggar (kombinasi data tidak sesuai).',
        'structure' => 'format data tidak sesuai standar FHIR.',
        'invalid' => 'data yang dikirim tidak valid.',
        'code-invalid' => 'ada kode yang tidak dikenali Satu Sehat.',
        'not-found' => 'data yang dicari / dirujuk tidak ditemukan di Satu Sehat.',
        'duplicate' => 'data yang sama sudah pernah tersimpan di Satu Sehat.',
        'conflict' => 'data bertabrakan dengan data lain yang sudah ada.',
        'business-rule' => 'ditolak karena aturan bisnis Satu Sehat (urutan atau status data tidak memungkinkan).',
        'forbidden' => 'fasyankes tidak berhak melakukan tindakan ini, atau pasien tidak memberi persetujuan.',
        'security' => 'ditolak karena alasan keamanan / hak akses.',
        'login' => 'perlu login ulang (token tidak valid).',
        'expired' => 'sesi (token) sudah kedaluwarsa.',
        'throttled' => 'terlalu banyak permintaan dalam waktu singkat, coba beberapa saat lagi.',
        'suppressed' => 'data disembunyikan karena pasien tidak memberi persetujuan berbagi data (OPTOUT).',
        'not-supported' => 'fitur ini tidak didukung Satu Sehat.',
        'processing' => 'Satu Sehat gagal memproses data ini.',
        'exception' => 'terjadi kesalahan di server Satu Sehat.',
        'timeout' => 'Satu Sehat terlalu lama merespons.',
        'transient' => 'gangguan sementara di Satu Sehat, coba lagi nanti.',
        'incomplete' => 'data yang dikirim belum lengkap.'
    ];

    /** "Hasil pemeriksaan / observasi (Observation)" */
    public static function resource($type)
    {
        return isset(self::RESOURCE[$type]) ? self::RESOURCE[$type].' ('.$type.')' : $type;
    }

    /** "Observation.subject.reference" -> "pasien (subject)" */
    public static function field($expression)
    {
        $path = preg_replace('/\[\d+\]|\[x\]/', '', $expression);
        $parts = explode('.', $path);
        if (!isset(self::RESOURCE[$parts[0]])) {
            array_unshift($parts, ''); // ekspresi tanpa nama resource, mis. "subject.reference"
        }
        $type = $parts[0];
        for ($i = count($parts); $i >= 2; $i--) {
            $key = $type.'.'.implode('.', array_slice($parts, 1, $i - 1));
            if (isset(self::FIELD_RESOURCE[$key])) {
                return self::FIELD_RESOURCE[$key].' ('.implode('.', array_slice($parts, 1)).')';
            }
        }
        $label = null;
        foreach (array_slice($parts, 1) as $part) {
            $label = $label ?? (self::FIELD[$part] ?? null); // pakai nama bagian terluar yang dikenal
        }
        $field = implode('.', array_slice($parts, 1));
        return $label ? $label.' ('.$field.')' : $field;
    }

    /**
     * Satu issue OperationOutcome -> ['bagian' => ..., 'penjelasan' => ..., 'teknis' => ...]
     */
    public static function issue(array $issue)
    {
        $teks = $issue['details']['text'] ?? ($issue['diagnostics'] ?? ($issue['details']['coding'][0]['display'] ?? ($issue['details']['coding'][0]['code'] ?? '')));
        $expression = $issue['expression'][0] ?? ($issue['location'][0] ?? '');
        if ($expression === '' && preg_match('/\b([A-Z][A-Za-z]+(?:\.[A-Za-z\[\]0-9]+)+)/', $teks, $m)) {
            $expression = $m[1];
        }
        $bagian = $expression !== '' ? self::field($expression) : '';
        $penjelasan = self::explain($teks, $bagian, $issue['code'] ?? '');
        $teknis = trim(($issue['code'] ?? '').': '.$teks.($expression !== '' && strpos($teks, $expression) === false ? ' ['.$expression.']' : ''), ': ');
        return ['bagian' => $bagian, 'penjelasan' => $penjelasan, 'teknis' => $teknis];
    }

    private static function explain($teks, $bagian, $code)
    {
        $di = $bagian !== '' ? ucfirst($bagian).' ' : 'Ada isian yang ';
        $rules = [
            '/Element not found|minimum required = \d+, but only found 0|is required|missing required/i'
                => $di.'wajib diisi tetapi belum dikirim.',
            '/Text is empty/i' => $di.'berisi teks kosong. Isi keterangannya atau jangan kirim field tersebut.',
            '/Invalid coding system: (\S+)/i'
                => $di.'memakai sistem kode "$1" yang tidak diterima. Gunakan sistem kode sesuai panduan Satu Sehat (mis. ICD-10, LOINC, SNOMED, KFA).',
            '/Found duplicate: (\w+)/i'
                => 'Data ini sudah pernah tersimpan di Satu Sehat (nomor identitas sama). Pakai data yang sudah ada atau perbarui datanya, jangan dikirim sebagai data baru.',
            '/Patient Resource Exists/i' => 'Pasien dengan NIK ini sudah terdaftar di Satu Sehat. Cari nomor IHS-nya dengan pencarian pasien berdasarkan NIK.',
            '/Failed to get citizen/i' => 'NIK tidak ditemukan di data Dukcapil. Periksa kembali NIK pasien.',
            '/nik-ibu not found/i' => 'NIK ibu tidak ditemukan. Pastikan NIK ibu benar dan ibu sudah terdaftar di Satu Sehat.',
            '/Day difference from Birth Date.*?(\d+) days/i'
                => 'Bayi hanya bisa didaftarkan memakai NIK ibu paling lambat $1 hari setelah tanggal lahir. Daftarkan bayi memakai NIK bayi sendiri.',
            '/(\w+) TIDAK SESUAI/' => null, // ditangani khusus di bawah (data Dukcapil)
            '/Unknown code|value ?set|code ?system|Invalid code|code .{0,60}not (valid|found)/i'
                => $di.'berisi kode yang tidak dikenali. Gunakan kode dari daftar terminologi Satu Sehat.',
            '/reference_not_found|Reference not found|referenced resource|is not known|not found/i'
                => ($bagian !== '' ? ucfirst($bagian).' merujuk data yang tidak ditemukan di Satu Sehat.' : 'Data tidak ditemukan di Satu Sehat.')
                    .' Pastikan ID / nomor IHS (pasien, nakes, kunjungan, lokasi) benar dan terdaftar di lingkungan yang sama (staging / production).',
            '/resource_mismatch/i' => 'Jenis data atau ID di isi data tidak sama dengan alamat tujuan (mis. ID di body berbeda dengan ID yang di-update).',
            '/unparseable_resource|unparseable|Failed to parse|Unexpected (character|token)/i'
                => 'Format data tidak bisa dibaca Satu Sehat (nama field atau tipe isian salah).',
            '/business rules|access permission/i' => 'Ditolak oleh aturan Satu Sehat: fasyankes tidak berhak mengubah data ini, pasien tidak memberi persetujuan, atau status data saat ini tidak mengizinkan perubahan.',
            '/consent|privacy/i' => 'Data tidak bisa diakses karena pasien tidak memberi persetujuan berbagi data (OPTOUT) atau dibatasi aturan privasi.',
            '/invalid_client|client credentials|client_id/i' => 'Client ID / Client Secret salah atau belum aktif untuk lingkungan ini (staging / production). Periksa pengaturan .env.',
            '/access token|token.*(expired|invalid)|unauthori[sz]ed/i' => 'Sesi (token) tidak valid atau kedaluwarsa. Library meminta token baru otomatis; bila tetap gagal periksa Client ID / Secret.',
            '/quota|rate limit|too many requests|spike arrest/i' => 'Batas jumlah pengiriman ke Satu Sehat terlampaui. Tunggu beberapa saat lalu coba lagi.',
            '/(invalid|not a valid|format|parse).{0,40}(date|instant)|(date|instant).{0,40}(invalid|format)/i' => $di.'berformat tanggal salah. Gunakan format seperti 2024-01-31T10:00:00+07:00.',
            '/must be one of|Invalid value|not a valid/i' => $di.'berisi nilai yang tidak termasuk pilihan yang diperbolehkan.',
        ];
        foreach ($rules as $pola => $arti) {
            if (preg_match($pola, $teks, $m)) {
                if ($arti === null) {
                    $nama = self::DUKCAPIL[strtolower($m[1])] ?? str_replace('_', ' ', strtolower($m[1]));
                    return 'Data '.$nama.' tidak sama dengan data Dukcapil untuk NIK ini. Samakan dengan KTP / KK pasien.';
                }
                return preg_replace_callback('/\$(\d)/', function ($r) use ($m) {
                    return $m[$r[1]] ?? '';
                }, $arti);
            }
        }
        if (isset(self::ISSUE_CODE[$code])) {
            $arti = ($bagian !== '' ? ucfirst($bagian).': ' : '').ucfirst(self::ISSUE_CODE[$code]);
            // teks asli yang belum dikenali tetap ditampilkan agar bisa dilaporkan ke Kemenkes
            return $teks !== '' && strcasecmp($teks, $code) != 0 ? rtrim($arti, '.').' (keterangan Satu Sehat: '.rtrim($teks, '.').').' : $arti;
        }
        return $teks !== '' ? $teks : 'Satu Sehat menolak data tanpa keterangan.';
    }
}
