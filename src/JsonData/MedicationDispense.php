<?php

namespace syahrulzzadie\SatuSehat\JsonData;

use syahrulzzadie\SatuSehat\Utilitys\Fhir;
use syahrulzzadie\SatuSehat\Utilitys\DateTimeFormat;
use syahrulzzadie\SatuSehat\Utilitys\Enviroment;

class MedicationDispense
{
    public static function formCreateData($encounter, $practitioner, $noRawat, $medicationRequest, $waktuDiserahkan = null, $waktuDisiapkan = null)
    {
        $organizationId = Enviroment::organizationId();
        return [
            "resourceType"=> "MedicationDispense",
            "identifier"=> [
                [
                    "system"=> "http://sys-ids.kemkes.go.id/prescription/".$organizationId,
                    "use"=> "official",
                    "value"=> $noRawat
                ]
            ],
            "status"=> "completed",
            "authorizingPrescription"=> [
                [
                    "reference"=> Fhir::ref('MedicationRequest', $medicationRequest->ihs_number)
                ]
            ],
            "medicationReference"=> [
                "reference"=> Fhir::ref('Medication', $medicationRequest->medication->ihs_number),
                "display"=> $medicationRequest->medication->name
            ],
            "subject"=> [
                "reference"=> Fhir::ref('Patient', $encounter->patient->ihs_number),
                "display"=> $encounter->patient->name
            ],
            "context"=> [
                "reference"=> Fhir::ref('Encounter', $encounter->ihs_number)
            ],
            "performer"=> [
                [
                    "actor"=> [
                        "reference"=> Fhir::ref('Practitioner', $practitioner->ihs_number),
                        "display"=> $practitioner->name
                    ]
                ]
            ],
            "location"=> [
                "reference"=> Fhir::ref('Location', $encounter->location->ihs_number),
                "display"=> $encounter->location->name
            ],
            "whenPrepared"=> self::waktu($waktuDisiapkan ?? $waktuDiserahkan),
            "whenHandedOver"=> self::waktu($waktuDiserahkan)
        ];
    }

    public static function formUpdateData($ihsNumber, $encounter, $practitioner, $noRawat, $medicationRequest, $waktuDiserahkan = null, $waktuDisiapkan = null)
    {
        $organizationId = Enviroment::organizationId();
        return [
            "id" => $ihsNumber,
            "resourceType"=> "MedicationDispense",
            "identifier"=> [
                [
                    "system"=> "http://sys-ids.kemkes.go.id/prescription/".$organizationId,
                    "use"=> "official",
                    "value"=> $noRawat
                ]
            ],
            "status"=> "completed",
            "authorizingPrescription"=> [
                [
                    "reference"=> Fhir::ref('MedicationRequest', $medicationRequest->ihs_number)
                ]
            ],
            "medicationReference"=> [
                "reference"=> Fhir::ref('Medication', $medicationRequest->medication->ihs_number),
                "display"=> $medicationRequest->medication->name
            ],
            "subject"=> [
                "reference"=> Fhir::ref('Patient', $encounter->patient->ihs_number),
                "display"=> $encounter->patient->name
            ],
            "context"=> [
                "reference"=> Fhir::ref('Encounter', $encounter->ihs_number)
            ],
            "performer"=> [
                [
                    "actor"=> [
                        "reference"=> Fhir::ref('Practitioner', $practitioner->ihs_number),
                        "display"=> $practitioner->name
                    ]
                ]
            ],
            "location"=> [
                "reference"=> Fhir::ref('Location', $encounter->location->ihs_number),
                "display"=> $encounter->location->name
            ],
            "whenPrepared"=> self::waktu($waktuDisiapkan ?? $waktuDiserahkan),
            "whenHandedOver"=> self::waktu($waktuDiserahkan)
        ];
    }

    private static function waktu($dateTime)
    {
        return $dateTime ? DateTimeFormat::parse($dateTime) : DateTimeFormat::now();
    }
}
