<?php

namespace syahrulzzadie\SatuSehat\JsonData;

use syahrulzzadie\SatuSehat\Utilitys\Fhir;
use syahrulzzadie\SatuSehat\Utilitys\DateTimeFormat;
use syahrulzzadie\SatuSehat\Utilitys\Enviroment;
use syahrulzzadie\SatuSehat\Utilitys\StrHelper;

class ServiceRequest
{
    public static function formCreateData($noPermintaan,$encounter,$code,$name,$description,$waktuPermintaan = null)
    {
        $organizationId = Enviroment::organizationId();
        return [
            "resourceType"=> "ServiceRequest",
            "identifier"=> [
                [
                    "system"=> "http://sys-ids.kemkes.go.id/servicerequest/".$organizationId,
                    "value"=> $noPermintaan
                ]
            ],
            "status"=> "completed",
            "intent"=> "order",
            "code"=> [
                "coding"=> [
                    [
                        "system"=> "http://loinc.org",
                        "code"=> $code,
                        "display"=> $name
                    ]
                ],
                "text"=> $description
            ],
            "subject"=> [
                "reference"=> Fhir::ref('Patient', $encounter->patient->ihs_number),
                "display"=> $encounter->patient->name
            ],
            "requester"=> [
                "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                "display"=> $encounter->practitioner->name
            ],
            "performer"=> [
                [
                    "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                    "display"=> $encounter->practitioner->name
                ]
            ],
            "encounter"=> [
                "reference"=> Fhir::ref('Encounter', $encounter->ihs_number),
                "display"=> "Kunjungan pasien ".$encounter->patient->name." pada ".StrHelper::dateTimeId($encounter->period_start)
            ],
            // waktu permintaan sebenarnya; tanpa ini permintaan harian rawat inap tercatat di jam masuk
            "occurrenceDateTime"=> DateTimeFormat::parse($waktuPermintaan ?? $encounter->period_start),
            "authoredOn"=> DateTimeFormat::parse($waktuPermintaan ?? $encounter->period_start)
        ];
    }

    public static function formUpdateData($ihsNumber,$noPermintaan,$encounter,$code,$name,$description,$waktuPermintaan = null)
    {
        $organizationId = Enviroment::organizationId();
        return [
            "id"=> $ihsNumber,
            "resourceType"=> "ServiceRequest",
            "identifier"=> [
                [
                    "system"=> "http://sys-ids.kemkes.go.id/servicerequest/".$organizationId,
                    "value"=> $noPermintaan
                ]
            ],
            "status"=> "completed",
            "intent"=> "order",
            "code"=> [
                "coding"=> [
                    [
                        "system"=> "http://loinc.org",
                        "code"=> $code,
                        "display"=> $name
                    ]
                ],
                "text"=> $description
            ],
            "subject"=> [
                "reference"=> Fhir::ref('Patient', $encounter->patient->ihs_number),
                "display"=> $encounter->patient->name
            ],
            "requester"=> [
                "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                "display"=> $encounter->practitioner->name
            ],
            "performer"=> [
                [
                    "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                    "display"=> $encounter->practitioner->name
                ]
            ],
            "encounter"=> [
                "reference"=> Fhir::ref('Encounter', $encounter->ihs_number),
                "display"=> "Kunjungan pasien ".$encounter->patient->name." pada ".StrHelper::dateTimeId($encounter->period_start)
            ],
            // waktu permintaan sebenarnya; tanpa ini permintaan harian rawat inap tercatat di jam masuk
            "occurrenceDateTime"=> DateTimeFormat::parse($waktuPermintaan ?? $encounter->period_start),
            "authoredOn"=> DateTimeFormat::parse($waktuPermintaan ?? $encounter->period_start)
        ];
    }

    public static function formCreateDataRadiologi($noPermintaan,$encounter,$code,$name,$description,$acsn,$waktuPermintaan = null)
    {
        $organizationId = Enviroment::organizationId();
        return [
            "resourceType"=> "ServiceRequest",
            "identifier"=> [
                [
                    "system"=> "http://sys-ids.kemkes.go.id/servicerequest/".$organizationId,
                    "value"=> $noPermintaan
                ],
                [
                    "use" => "usual",
                    "type" => [
                        "coding" => [
                            [
                                "system" => "http://terminology.hl7.org/CodeSystem/v2-0203",
                                "code"   => "ACSN"
                            ]
                        ]
                    ],
                    "system" => "http://sys-ids.kemkes.go.id/acsn/".$organizationId,
                    "value"  => $acsn
                ]
            ],
            "status"=> "completed",
            "intent"=> "order",
            "category" => [
                [
                    "coding" => [
                        [
                            "system"  => "http://snomed.info/sct",
                            "code"    => "363679005",
                            "display" => "Imaging"
                        ]
                    ]
                ]
            ],
            "code"=> [
                "coding"=> [
                    [
                        "system"=> "http://loinc.org",
                        "code"=> $code,
                        "display"=> $name
                    ]
                ],
                "text"=> $description
            ],
            "subject"=> [
                "reference"=> Fhir::ref('Patient', $encounter->patient->ihs_number),
                "display"=> $encounter->patient->name
            ],
            "requester"=> [
                "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                "display"=> $encounter->practitioner->name
            ],
            "performer"=> [
                [
                    "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                    "display"=> $encounter->practitioner->name
                ]
            ],
            "encounter"=> [
                "reference"=> Fhir::ref('Encounter', $encounter->ihs_number),
                "display"=> "Kunjungan pasien ".$encounter->patient->name." pada ".StrHelper::dateTimeId($encounter->period_start)
            ],
            // waktu permintaan sebenarnya; tanpa ini permintaan harian rawat inap tercatat di jam masuk
            "occurrenceDateTime"=> DateTimeFormat::parse($waktuPermintaan ?? $encounter->period_start),
            "authoredOn"=> DateTimeFormat::parse($waktuPermintaan ?? $encounter->period_start)
        ];
    }

    public static function formUpdateDataRadiologi($ihsNumber,$noPermintaan,$encounter,$code,$name,$description,$acsn,$waktuPermintaan = null)
    {
        $organizationId = Enviroment::organizationId();
        return [
            "id"=> $ihsNumber,
            "resourceType"=> "ServiceRequest",
            "identifier"=> [
                [
                    "system"=> "http://sys-ids.kemkes.go.id/servicerequest/".$organizationId,
                    "value"=> $noPermintaan
                ],
                [
                    "use" => "usual",
                    "type" => [
                        "coding" => [
                            [
                                "system" => "http://terminology.hl7.org/CodeSystem/v2-0203",
                                "code"   => "ACSN"
                            ]
                        ]
                    ],
                    "system" => "http://sys-ids.kemkes.go.id/acsn/".$organizationId,
                    "value"  => $acsn
                ]
            ],
            "status"=> "completed",
            "intent"=> "order",
            "category" => [
                [
                    "coding" => [
                        [
                            "system"  => "http://snomed.info/sct",
                            "code"    => "363679005",
                            "display" => "Imaging"
                        ]
                    ]
                ]
            ],
            "code"=> [
                "coding"=> [
                    [
                        "system"=> "http://loinc.org",
                        "code"=> $code,
                        "display"=> $name
                    ]
                ],
                "text"=> $description
            ],
            "subject"=> [
                "reference"=> Fhir::ref('Patient', $encounter->patient->ihs_number),
                "display"=> $encounter->patient->name
            ],
            "requester"=> [
                "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                "display"=> $encounter->practitioner->name
            ],
            "performer"=> [
                [
                    "reference"=> Fhir::ref('Practitioner', $encounter->practitioner->ihs_number),
                    "display"=> $encounter->practitioner->name
                ]
            ],
            "encounter"=> [
                "reference"=> Fhir::ref('Encounter', $encounter->ihs_number),
                "display"=> "Kunjungan pasien ".$encounter->patient->name." pada ".StrHelper::dateTimeId($encounter->period_start)
            ],
            // waktu permintaan sebenarnya; tanpa ini permintaan harian rawat inap tercatat di jam masuk
            "occurrenceDateTime"=> DateTimeFormat::parse($waktuPermintaan ?? $encounter->period_start),
            "authoredOn"=> DateTimeFormat::parse($waktuPermintaan ?? $encounter->period_start)
        ];
    }
}