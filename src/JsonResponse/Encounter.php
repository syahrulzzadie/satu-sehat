<?php

namespace syahrulzzadie\SatuSehat\JsonResponse;

use ErrorException;
use syahrulzzadie\SatuSehat\Utilitys\StrHelper;

class Encounter
{
    /**
     * Field wajib yang hilang (undefined index) dijadikan ErrorException hanya selama parsing di kelas ini,
     * bukan lewat set_error_handler global yang ikut mengubah penanganan error seluruh aplikasi.
     */
    private static function ketat(callable $fn)
    {
        set_error_handler(function ($severity, $message, $file, $line) {
            throw new ErrorException($message, 0, $severity, $file, $line);
        });
        try {
            return $fn();
        } finally {
            restore_error_handler();
        }
    }

    public static function convert($response)
    {
        return self::ketat(function () use ($response) {
            return self::convertData($response);
        });
    }

    public static function history($response)
    {
        return self::ketat(function () use ($response) {
            return self::historyData($response);
        });
    }

    private static function convertData($response)
    {
        $data = json_decode($response,true);
        $resType = $data['resourceType'] ?? null;
        if ($resType == 'Encounter') {
            try {
                return [
                    'status' => true,
                    'data' => [
                        'status' => $data['status'],
                        'ihs_number' => $data['id'],
                        'no_rawat' => $data['identifier'][0]['value'] ?? '',
                        'ihs_number_patient' => StrHelper::getIhsNumber($data['subject']['reference']),
                        'name_patient' => $data['subject']['display'] ?? '',
                        'ihs_number_location' => StrHelper::getIhsNumber($data['location'][0]['location']['reference']),
                        'name_location' => $data['location'][0]['location']['display'] ?? '',
                        'ihs_number_practitioner' => StrHelper::getIhsNumber($data['participant'][0]['individual']['reference']),
                        'name_practitioner' => $data['participant'][0]['individual']['display'] ?? '',
                        'ihs_number_organization' => StrHelper::getIhsNumber($data['serviceProvider']['reference']),
                        'name_organization' => $data['serviceProvider']['display'] ?? '',
                        'period_start' => $data['period']['start'] ?? '',
                        'period_end' => $data['period']['end'] ?? ''
                    ]
                ];
            } catch (\ErrorException $e) {
                return ['status' => false, 'message' => $e->getMessage()];
            } catch (\TypeError $e) {
                return ['status' => false, 'message' => $e->getMessage()];
            }
        }
        return Error::checkOperationOutcome($resType,$data,'Encounter');
    }

    private static function getDiagnosis($res)
    {
        $data = [];
        $diagnosis = $res['diagnosis'] ?? [];
        foreach ($diagnosis as $item) {
            $dt['ihs_number_condition'] = StrHelper::getIhsNumber($item['condition']['reference']);
            $dt['condition_name'] = $item['condition']['display'];
            $dt['rank'] = $item['rank'] ?? '1';
            $dt['coding_code'] = $item['use']['coding'][0]['code'];
            $dt['coding_name'] = $item['use']['coding'][0]['display'];
            $data[] = $dt;
        }
        return $data;
    }

    private static function historyData($response)
    {
        $history = [];
        $data = json_decode($response,true);
        $entry = $data['entry'] ?? false;
        if ($entry) {
            foreach ($entry as $item) {
                $res = $item['resource'];
                $resType = $res['resourceType'];
                if ($resType == 'Encounter') {
                    try {
                        $dt['consent'] = 'OPTIN';
                        $dt['status'] = $res['status'];
                        $dt['ihs_number'] = $res['id'];
                        $dt['no_rawat'] = $res['identifier'][0]['value'] ?? '';
                        $dt['ihs_number_patient'] = StrHelper::getIhsNumber($res['subject']['reference']);
                        $dt['name_patient'] = $res['subject']['display'] ?? '';
                        $dt['ihs_number_location'] = StrHelper::getIhsNumber($res['location'][0]['location']['reference']);
                        $dt['name_location'] = $res['location'][0]['location']['display'] ?? '';
                        $dt['ihs_number_practitioner'] = StrHelper::getIhsNumber($res['participant'][0]['individual']['reference']);
                        $dt['name_practitioner'] = $res['participant'][0]['individual']['display'] ?? '';
                        $dt['ihs_number_organization'] = StrHelper::getIhsNumber($res['serviceProvider']['reference']);
                        $dt['name_organization'] = $res['serviceProvider']['display'] ?? '';
                        $dt['period_start'] = $res['period']['start'] ?? '';
                        $dt['period_end'] = $res['period']['end'] ?? '';
                        $dt['diagnosis'] = self::getDiagnosis($res);
                    } catch (\ErrorException $e) {
                        $dt['consent'] = 'OPTOUT';
                        $dt['message'] = $e->getMessage();
                    } catch (\TypeError $e) {
                        $dt['consent'] = 'OPTOUT';
                        $dt['message'] = $e->getMessage();
                    }
                } else {
                    $dt['consent'] = 'OPTOUT';
                    $dt['message'] = 'The operation did not return any information due to consent or privacy rules.';
                }
                $history[] = $dt;
            }
        }
        return $history;
    }
}