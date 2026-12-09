<?php

namespace syahrulzzadie\SatuSehat\JsonData;

use syahrulzzadie\SatuSehat\Utilitys\Fhir;
use syahrulzzadie\SatuSehat\Utilitys\DateTimeFormat;

class Procedure
{
    public static function formCreateData($encounter, $procedureCode, $procedureName, $waktuMulai = null, $waktuSelesai = null)
    {
        return [
            "resourceType"=> "Procedure",
            "status"=> "completed",
            "category"=> [
                "coding"=> [
                    [
                        "system"=> "http://terminology.kemkes.go.id",
                        "code"=> "TK000028",
                        "display"=> "Diagnostic procedure"
                    ]
                ],
                "text"=> "Prosedur diagnostik"
            ],
            "code"=> [
                "coding"=> [
                    [
                        "system"=> "http://hl7.org/fhir/sid/icd-9-cm",
                        "code"=> $procedureCode,
                        "display"=> $procedureName
                    ]
                ]
            ],
            "subject"=> [
                "reference"=> Fhir::ref('Patient', $encounter->patient->ihs_number),
                "display"=> $encounter->patient->name
            ],
            "encounter"=> [
                "reference"=> Fhir::ref('Encounter', $encounter->ihs_number),
                "display"=> "Tindakan pasien ".$encounter->patient->name." pada ".($waktuMulai ?? $encounter->period_start)
            ],
            "performedPeriod"=> [
                // waktu tindakan sebenarnya; tanpa ini rawat inap berhari-hari tercatat di jam masuk
                "start"=> DateTimeFormat::parse($waktuMulai ?? $encounter->period_start),
                "end"=> DateTimeFormat::parse($waktuSelesai ?? $waktuMulai ?? $encounter->period_start)
            ],
            "performer"=> [
                [
                    "actor"=> [
                        "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                        "display"=> $encounter->practitioner->name
                    ]
                ]
            ]
        ];
    }

    public static function formUpdateData($ihsNumber, $encounter, $procedureCode, $procedureName, $waktuMulai = null, $waktuSelesai = null)
    {
        return [
            "id"=> $ihsNumber,
            "resourceType"=> "Procedure",
            "status"=> "completed",
            "category"=> [
                "coding"=> [
                    [
                        "system"=> "http://terminology.kemkes.go.id",
                        "code"=> "TK000028",
                        "display"=> "Diagnostic procedure"
                    ]
                ],
                "text"=> "Prosedur diagnostik"
            ],
            "code"=> [
                "coding"=> [
                    [
                        "system"=> "http://hl7.org/fhir/sid/icd-9-cm",
                        "code"=> $procedureCode,
                        "display"=> $procedureName
                    ]
                ]
            ],
            "subject"=> [
                "reference"=> Fhir::ref('Patient', $encounter->patient->ihs_number),
                "display"=> $encounter->patient->name
            ],
            "encounter"=> [
                "reference"=> Fhir::ref('Encounter', $encounter->ihs_number),
                "display"=> "Tindakan pasien ".$encounter->patient->name." pada ".($waktuMulai ?? $encounter->period_start)
            ],
            "performedPeriod"=> [
                // waktu tindakan sebenarnya; tanpa ini rawat inap berhari-hari tercatat di jam masuk
                "start"=> DateTimeFormat::parse($waktuMulai ?? $encounter->period_start),
                "end"=> DateTimeFormat::parse($waktuSelesai ?? $waktuMulai ?? $encounter->period_start)
            ],
            "performer"=> [
                [
                    "actor"=> [
                        "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                        "display"=> $encounter->practitioner->name
                    ]
                ]
            ]
        ];
    }
}