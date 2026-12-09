<?php

namespace syahrulzzadie\SatuSehat\JsonResponse;

/**
 * Bentuk error seragam: ['status' => false, 'message' => penjelasan bahasa awam,
 * 'detail' => [['bagian' => ..., 'penjelasan' => ..., 'teknis' => teks asli Satu Sehat], ...]]
 */
class Error
{
    public static function response($response)
    {
        $data = is_string($response) ? json_decode($response, true) : $response;
        return self::checkOperationOutcome(null, $data);
    }

    public static function getToken($getToken)
    {
        return [
            'status' => false,
            'message' => 'Gagal masuk ke Satu Sehat (token). '.($getToken['message'] ?? 'Tanpa keterangan.')
        ];
    }

    public static function http($http)
    {
        $error = [
            'status' => false,
            'message' => $http['message'] ?? 'Gagal terhubung ke Satu Sehat.'
        ];
        foreach (['detail', 'duplikat', 'http_code'] as $key) {
            if (isset($http[$key])) {
                $error[$key] = $http[$key];
            }
        }
        return $error;
    }

    /**
     * $resourceType = resource yang sedang dikirim/diminta (opsional), dipakai sebagai judul pesan.
     */
    public static function checkOperationOutcome($resType, $data, $resourceType = null)
    {
        return [
            'status' => false,
            'message' => self::message($data, $resourceType),
            'detail' => self::detail($data)
        ];
    }

    /** Rincian per issue (lihat ErrorText::issue). */
    public static function detail($data)
    {
        if (!is_array($data) || ($data['resourceType'] ?? null) != 'OperationOutcome') {
            return [];
        }
        $detail = [];
        foreach ($data['issue'] ?? [] as $issue) {
            if (in_array($issue['severity'] ?? 'error', ['error', 'fatal'])) {
                $detail[] = ErrorText::issue($issue);
            }
        }
        if (!$detail) { // hanya warning/information: tetap tampilkan
            foreach ($data['issue'] ?? [] as $issue) {
                $detail[] = ErrorText::issue($issue);
            }
        }
        return $detail;
    }

    /**
     * Pesan error bahasa Indonesia untuk semua bentuk respons gagal Satu Sehat: OperationOutcome FHIR
     * (semua issue), fault gateway (token/kuota), {"message"/"error_description"} API non-FHIR,
     * atau respons kosong / bukan JSON.
     */
    public static function message($data, $resourceType = null)
    {
        if (!is_array($data)) {
            return 'Respons Satu Sehat kosong atau tidak bisa dibaca. Kemungkinan server Satu Sehat sedang gangguan, coba lagi beberapa saat.';
        }
        if (($data['resourceType'] ?? null) == 'OperationOutcome') {
            $penjelasan = array_values(array_unique(array_column(self::detail($data), 'penjelasan')));
            if (!$penjelasan) {
                $penjelasan = ['Satu Sehat menolak data tanpa keterangan.'];
            }
            if ($resourceType === null) {
                foreach ($data['issue'] ?? [] as $issue) {
                    $expression = $issue['expression'][0] ?? ($issue['details']['text'] ?? '');
                    if (preg_match('/\b([A-Z][A-Za-z]+)\./', $expression, $m) && isset(ErrorText::RESOURCE[$m[1]])) {
                        $resourceType = $m[1];
                        break;
                    }
                }
            }
            $judul = $resourceType ? ErrorText::resource($resourceType).' gagal diproses' : 'Satu Sehat menolak permintaan';
            return $judul.': '.implode(' ', array_map(function ($p) {
                return rtrim($p, '.').'.';
            }, $penjelasan));
        }
        if (isset($data['fault'])) {
            return ErrorText::issue(['details' => ['text' => $data['fault']['faultstring'] ?? ($data['fault']['detail']['errorcode'] ?? 'Ditolak gateway Satu Sehat')]])['penjelasan'];
        }
        foreach (['error_description', 'message', 'error'] as $key) {
            if (isset($data[$key]) && is_string($data[$key]) && $data[$key] !== '') {
                return ErrorText::issue(['details' => ['text' => $data[$key]]])['penjelasan'];
            }
        }
        if (isset($data['resourceType'])) {
            return 'Satu Sehat mengirim data '.ErrorText::resource($data['resourceType']).', bukan data yang diminta'
                .($resourceType ? ' ('.ErrorText::resource($resourceType).')' : '').'.';
        }
        return 'Respons Satu Sehat tidak dikenali: '.substr(json_encode($data), 0, 300);
    }

    public static function searchIsEmpty($response)
    {
        return strpos((string) $response, '"total":0') !== false;
    }
}
