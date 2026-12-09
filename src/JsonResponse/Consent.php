<?php

namespace syahrulzzadie\SatuSehat\JsonResponse;

class Consent
{
    public static function convert($response)
    {
        $data = json_decode($response,true);
        $resType = $data['resourceType'] ?? null;
        if ($resType == 'Consent') {
            $code = $data['policyRule']['coding'][0]['code'];
            return [
                'status' => true,
                'data' => [
                    'ihs_number' => $data['id'],
                    'code' => $code
                ]
            ];
        }
        return Error::checkOperationOutcome($resType,$data,'Consent');
    }
}