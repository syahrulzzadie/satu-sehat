<?php

namespace syahrulzzadie\SatuSehat;

use syahrulzzadie\SatuSehat\JsonData as jsonData;
use syahrulzzadie\SatuSehat\JsonResponse as jsonResponse;
use syahrulzzadie\SatuSehat\Utilitys\Constant;
use syahrulzzadie\SatuSehat\Utilitys\Enviroment;
use syahrulzzadie\SatuSehat\Utilitys\Fhir;
use syahrulzzadie\SatuSehat\Utilitys\HttpRequest;
use syahrulzzadie\SatuSehat\Utilitys\Security;
use syahrulzzadie\SatuSehat\Utilitys\Url;

/**
 * Resource tanpa method khusus (lihat __callStatic & JsonData\Resource).
 * $encounter boleh null untuk resource non-kunjungan (Device, Coverage, Account, dst).
 * @method static array createAccount($encounter, array $data, $practitioner = null)
 * @method static array updateAccount($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createAllergyIntolerance($encounter, array $data, $practitioner = null)
 * @method static array updateAllergyIntolerance($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createBillingStatus($encounter, array $data, $practitioner = null)
 * @method static array updateBillingStatus($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createBiologicallyDerivedProduct($encounter, array $data, $practitioner = null)
 * @method static array updateBiologicallyDerivedProduct($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createCarePlan($encounter, array $data, $practitioner = null)
 * @method static array updateCarePlan($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createChargeItem($encounter, array $data, $practitioner = null)
 * @method static array updateChargeItem($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createChargeItemResponse($encounter, array $data, $practitioner = null)
 * @method static array updateChargeItemResponse($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createClaim($encounter, array $data, $practitioner = null)
 * @method static array updateClaim($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createClaimResponse($encounter, array $data, $practitioner = null)
 * @method static array updateClaimResponse($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createClinicalImpression($encounter, array $data, $practitioner = null)
 * @method static array updateClinicalImpression($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createCommunication($encounter, array $data, $practitioner = null)
 * @method static array updateCommunication($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createCommunicationRequest($encounter, array $data, $practitioner = null)
 * @method static array updateCommunicationRequest($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createConsent($encounter, array $data, $practitioner = null)
 * @method static array createCoverage($encounter, array $data, $practitioner = null)
 * @method static array updateCoverage($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createCoverageEligibilityRequest($encounter, array $data, $practitioner = null)
 * @method static array updateCoverageEligibilityRequest($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createCoverageEligibilityResponse($encounter, array $data, $practitioner = null)
 * @method static array updateCoverageEligibilityResponse($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createDevice($encounter, array $data, $practitioner = null)
 * @method static array updateDevice($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createDeviceDispense($encounter, array $data, $practitioner = null)
 * @method static array updateDeviceDispense($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createDeviceRequest($encounter, array $data, $practitioner = null)
 * @method static array updateDeviceRequest($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createDeviceUseStatement($encounter, array $data, $practitioner = null)
 * @method static array updateDeviceUseStatement($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createDiagnosticReport($encounter, array $data, $practitioner = null)
 * @method static array updateDiagnosticReport($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createDocumentReference($encounter, array $data, $practitioner = null)
 * @method static array updateDocumentReference($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createEpisodeOfCare($encounter, array $data, $practitioner = null)
 * @method static array updateEpisodeOfCare($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createFamilyMemberHistory($encounter, array $data, $practitioner = null)
 * @method static array updateFamilyMemberHistory($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createGoal($encounter, array $data, $practitioner = null)
 * @method static array updateGoal($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createImmunization($encounter, array $data, $practitioner = null)
 * @method static array updateImmunization($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createInvoice($encounter, array $data, $practitioner = null)
 * @method static array updateInvoice($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createMedicationAdministration($encounter, array $data, $practitioner = null)
 * @method static array updateMedicationAdministration($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createMedicationStatement($encounter, array $data, $practitioner = null)
 * @method static array updateMedicationStatement($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createNutritionOrder($encounter, array $data, $practitioner = null)
 * @method static array updateNutritionOrder($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array updatePatient($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createPaymentNotice($encounter, array $data, $practitioner = null)
 * @method static array updatePaymentNotice($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createPaymentReconciliation($encounter, array $data, $practitioner = null)
 * @method static array updatePaymentReconciliation($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createProvenance($encounter, array $data, $practitioner = null)
 * @method static array updateProvenance($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createQuestionnaireResponse($encounter, array $data, $practitioner = null)
 * @method static array updateQuestionnaireResponse($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createRelatedPerson($encounter, array $data, $practitioner = null)
 * @method static array updateRelatedPerson($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createRiskAssessment($encounter, array $data, $practitioner = null)
 * @method static array updateRiskAssessment($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createSupplyDelivery($encounter, array $data, $practitioner = null)
 * @method static array updateSupplyDelivery($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createSupplyRequest($encounter, array $data, $practitioner = null)
 * @method static array updateSupplyRequest($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createTask($encounter, array $data, $practitioner = null)
 * @method static array updateTask($ihsNumber, $encounter, array $data, $practitioner = null)
 * @method static array createVisionPrescription($encounter, array $data, $practitioner = null)
 * @method static array updateVisionPrescription($ihsNumber, $encounter, array $data, $practitioner = null)
 */
class SatuSehatCore
{
    public static function getPatientByNik($nik)
    {
        $url = Url::patientUrl($nik);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Patient::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function getPractitionerByNik($nik)
    {
        $url = Url::practitionerUrl($nik);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Practitioner::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function showOrganization()
    {
        $url = Url::showOrganizationUrl();
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Organization::show($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createOrganization($hospitalName, $kode, $name, $type, $phone, $email, $site, $address, $city, $postCode)
    {
        $url = Url::createOrganizationUrl();
        $formData = jsonData\Organization::formCreateData($hospitalName, $kode, $name, $type, $phone, $email, $site, $address, $city, $postCode);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Organization::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateOrganization($ihsNumber, $hospitalName, $kode, $name, $type, $phone, $email, $site, $address, $city, $postCode)
    {
        $url = Url::updateOrganizationUrl($ihsNumber);
        $formData = jsonData\Organization::formUpdateData($ihsNumber, $hospitalName, $kode, $name, $type, $phone, $email, $site, $address, $city, $postCode);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Organization::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function showLocation($ihsNumberOrganization)
    {
        $url = Url::showLocationUrl($ihsNumberOrganization);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Location::show($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createLocation($organization,$kode,$name,$hospitalName,$phone,$email,$website,$address,$city,$postCode)
    {
        $url = Url::createLocationUrl();
        $formData = jsonData\Location::formCreateData($organization,$kode,$name,$hospitalName,$phone,$email,$website,$address,$city,$postCode);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Location::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateLocation($ihsNumber,$organization,$kode,$name,$hospitalName,$phone,$email,$website,$address,$city,$postCode)
    {
        $url = Url::updateLocationUrl($ihsNumber);
        $formData = jsonData\Location::formUpdateData($ihsNumber,$organization,$kode,$name,$hospitalName,$phone,$email,$website,$address,$city,$postCode);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Location::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateConsent($ihsNumber,$petugas,$status)
    {
        $url = Url::updateConsentPatientUrl();
        $formData = jsonData\Consent::formData($ihsNumber,$petugas,$status);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Consent::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * @param string $classCode AMB (rawat jalan), EMER (IGD), IMP (rawat inap)
     * @param array $options lihat JsonData\Encounter (serviceType, serviceClass, toFacility, healthcareService, dst)
     */
    public static function createEncounter($noRawat,$date,$time,$patient,$practitioner,$location,$hospitalName,$classCode = 'AMB',$options = [])
    {
        $url = Url::createEncounterUrl();
        $formData = jsonData\Encounter::formCreateData($noRawat,$date,$time,$patient,$practitioner,$location,$hospitalName,$classCode,$options);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Encounter::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateEncounter($encounter,$patient,$practitioner,$location,$hospitalName,$classCode = 'AMB',$options = [])
    {
        $url = Url::updateEncounterUrl($encounter->ihs_number);
        $formData = jsonData\Encounter::formUpdateData($encounter,$patient,$practitioner,$location,$hospitalName,$classCode,$options);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Encounter::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Encounter fleksibel untuk semua variasi Postman (rawat inap pindah ruang, titip rawat,
     * ganti DPJP, rawat bersama, menunggu ruang, IGD). POST bila belum ada ihs_number, PUT bila ada.
     * Struktur $data lihat JsonData\Encounter::formData().
     */
    public static function saveEncounter(array $data)
    {
        $formData = jsonData\Encounter::formData($data);
        if (empty($data['ihs_number'])) {
            $http = HttpRequest::post(Url::createEncounterUrl(),$formData);
        } else {
            $http = HttpRequest::put(Url::updateEncounterUrl($data['ihs_number']),$formData);
        }
        if ($http['status']) {
            return jsonResponse\Encounter::convert($http['response']);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Pasien masuk ruang pemeriksaan: status arrived -> in-progress.
     */
    public static function inProgressEncounter($encounter,$inProgressDateTime,$hospitalName,$classCode = 'AMB',$options = [])
    {
        $url = Url::updateEncounterUrl($encounter->ihs_number);
        $formData = jsonData\Encounter::formInProgressData($encounter,$inProgressDateTime,$hospitalName,$classCode,$options);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Encounter::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Kunjungan selesai: status finished + diagnosis + cara pulang ($options['dischargeDisposition']).
     * $dataDiagnosa: [['ihs_number' => ..., 'code_name' => ..., 'rank' => 1, 'use' => 'DD'], ['ihs_number' => ..., 'use' => 'CC']]
     */
    public static function finishEncounter($encounter,$dataDiagnosa,$inProgressDateTime,$finishedDateTime,$hospitalName,$classCode = 'AMB',$options = [])
    {
        $url = Url::updateEncounterUrl($encounter->ihs_number);
        $formData = jsonData\Encounter::formFinishedData($encounter,$dataDiagnosa,$inProgressDateTime,$finishedDateTime,$hospitalName,$classCode,$options);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Encounter::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function cancelEncounter($encounter,$patient,$practitioner,$location,$hospitalName,$classCode = 'AMB',$options = [])
    {
        $url = Url::updateEncounterUrl($encounter->ihs_number);
        $formData = jsonData\Encounter::formCancelData($encounter,$patient,$practitioner,$location,$hospitalName,$classCode,$options);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Encounter::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateEncounterCondition($encounter,$dataDiagnosa,$hospitalName,$classCode = 'AMB',$options = [])
    {
        $url = Url::updateEncounterUrl($encounter->ihs_number);
        $formData = jsonData\Encounter::formUpdateCondition($encounter,$dataDiagnosa,$hospitalName,$classCode,$options);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Encounter::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyEncounter($ihsNumberPatient)
    {
        $url = Url::historyEncounterUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Encounter::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Satu kunjungan tidak boleh punya kode diagnosa yang sama dua kali (tidak melihat waktu).
     * Diagnosa yang sudah ada dikembalikan dengan 'duplikat' => true tanpa mengirim data baru.
     */
    public static function createCondition($encounter,$code,$name)
    {
        $url = Url::createConditionUrl();
        $formData = jsonData\Condition::formCreateData($encounter,$code,$name);
        if ($hasil = self::cekDiagnosaGanda($formData, null, [jsonResponse\Condition::class, 'convert'])) {
            return $hasil;
        }
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return self::tandaiDuplikat(jsonResponse\Condition::convert($response), $http, 'Condition');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateCondition($ihsNumber,$encounter,$code,$name)
    {
        $url = Url::updateConditionUrl($ihsNumber);
        $formData = jsonData\Condition::formUpdateData($ihsNumber,$encounter,$code,$name);
        if ($error = self::cekDiagnosaGanda($formData, $ihsNumber)) {
            return $error;
        }
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Condition::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyCondition($ihsNumberPatient)
    {
        $url = Url::historyConditionUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Condition::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Observation TTV. effectiveDateTime wajib (RuleNumber 10295) dan harus bertanggal & berjam.
     */
    public static function createObservation($encounter,$practitioner,$name,$value,$effectiveDateTime = null)
    {
        if ($error = self::cekWaktuParam('Observation', $effectiveDateTime)) {
            return $error;
        }
        $url = Url::createObservationUrl();
        $formData = jsonData\Observation::formCreateData($encounter,$practitioner,$name,$value,$effectiveDateTime);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return self::tandaiDuplikat(jsonResponse\Observation::convert($response), $http, 'Observation');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateObservation($ihsNumber,$encounter,$practitioner,$name,$value,$effectiveDateTime = null)
    {
        if ($error = self::cekWaktuParam('Observation', $effectiveDateTime)) {
            return $error;
        }
        $url = Url::updateObservationUrl($ihsNumber);
        $formData = jsonData\Observation::formUpdateData($ihsNumber,$encounter,$practitioner,$name,$value,$effectiveDateTime);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Observation::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyObservation($ihsNumberPatient)
    {
        $url = Url::historyObservationUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Observation::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createComposition($encounter,$noRawat,$subjective,$objective,$analisys,$planning,$instruksi)
    {
        $url = Url::createCompositionUrl();
        $formData = jsonData\Composition::formCreateData($encounter,$noRawat,$subjective,$objective,$analisys,$planning,$instruksi);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Composition::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateComposition($ihsNumber,$encounter,$noRawat,$subjective,$objective,$analisys,$planning,$instruksi)
    {
        $url = Url::updateCompositionUrl($ihsNumber);
        $formData = jsonData\Composition::formUpdateData($ihsNumber,$encounter,$noRawat,$subjective,$objective,$analisys,$planning,$instruksi);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Composition::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyComposition($ihsNumberPatient)
    {
        $url = Url::historyCompositionUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Composition::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createProcedure($encounter, $procedureCode, $procedureName, $waktuMulai = null, $waktuSelesai = null)
    {
        if ($error = self::cekWaktuParam('Procedure', $waktuMulai)) {
            return $error;
        }
        $url = Url::createProcedureUrl();
        $formData = jsonData\Procedure::formCreateData($encounter, $procedureCode, $procedureName, $waktuMulai, $waktuSelesai);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            return self::tandaiDuplikat(jsonResponse\Procedure::convert($http['response']), $http, 'Procedure');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateProcedure($ihsNumber, $encounter, $procedureCode, $procedureName, $waktuMulai = null, $waktuSelesai = null)
    {
        if ($error = self::cekWaktuParam('Procedure', $waktuMulai)) {
            return $error;
        }
        $url = Url::updateProcedureUrl($ihsNumber);
        $formData = jsonData\Procedure::formUpdateData($ihsNumber, $encounter, $procedureCode, $procedureName, $waktuMulai, $waktuSelesai);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Procedure::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyProcedure($ihsNumberPatient)
    {
        $url = Url::historyProcedureUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Procedure::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createMedication($noResep, $kodeObat, $namaObat)
    {
        $url = Url::createMedicationUrl();
        $formData = jsonData\Medication::formCreateData($noResep, $kodeObat, $namaObat);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Medication::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateMedication($ihsNumber,$noResep,$kodeObat,$namaObat)
    {
        $url = Url::updateMedicationUrl($ihsNumber);
        $formData = jsonData\Medication::formUpdateData($ihsNumber,$noResep,$kodeObat,$namaObat);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Medication::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * @param string $category outpatient | inpatient
     */
    public static function createMedicationRequest($encounter,$medication,$noRawat,$aturanPakai,$category = 'outpatient',$waktuResep = null)
    {
        if ($error = self::cekWaktuParam('MedicationRequest', $waktuResep)) {
            return $error;
        }
        $url = Url::createMedicationRequestUrl();
        $formData = jsonData\MedicationRequest::formCreateData($encounter, $medication, $noRawat, $aturanPakai, $category, $waktuResep);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            return self::tandaiDuplikat(jsonResponse\MedicationRequest::convert($http['response']), $http, 'MedicationRequest');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateMedicationRequest($ihsNumber,$encounter,$medication,$noRawat,$aturanPakai,$category = 'outpatient',$waktuResep = null)
    {
        if ($error = self::cekWaktuParam('MedicationRequest', $waktuResep)) {
            return $error;
        }
        $url = Url::updateMedicationRequestUrl($ihsNumber);
        $formData = jsonData\MedicationRequest::formUpdateData($ihsNumber, $encounter,$medication,$noRawat,$aturanPakai,$category,$waktuResep);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\MedicationRequest::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyMedicationRequest($ihsNumberPatient)
    {
        $url = Url::historyMedicationRequestUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\MedicationRequest::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createMedicationDispense($encounter,$practitoner,$noRawat,$medicationRequest,$waktuDiserahkan = null,$waktuDisiapkan = null)
    {
        if ($error = self::cekWaktuParam('MedicationDispense', $waktuDiserahkan)) {
            return $error;
        }
        $url = Url::createMedicationDispenseUrl();
        $formData = jsonData\MedicationDispense::formCreateData($encounter,$practitoner,$noRawat,$medicationRequest,$waktuDiserahkan,$waktuDisiapkan);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            return self::tandaiDuplikat(jsonResponse\MedicationDispense::convert($http['response']), $http, 'MedicationDispense');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateMedicationDispense($ihsNumber,$encounter,$practitoner,$noRawat,$medicationRequest,$waktuDiserahkan = null,$waktuDisiapkan = null)
    {
        if ($error = self::cekWaktuParam('MedicationDispense', $waktuDiserahkan)) {
            return $error;
        }
        $url = Url::updateMedicationDispenseUrl($ihsNumber);
        $formData = jsonData\MedicationDispense::formUpdateData($ihsNumber,$encounter,$practitoner,$noRawat,$medicationRequest,$waktuDiserahkan,$waktuDisiapkan);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\MedicationDispense::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyMedicationDispense($ihsNumberPatient)
    {
        $url = Url::historyMedicationDispenseUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\MedicationDispense::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createServiceRequest($noPermintaan,$encounter,$code,$name,$description,$waktuPermintaan = null)
    {
        if ($error = self::cekWaktuParam('ServiceRequest', $waktuPermintaan)) {
            return $error;
        }
        $url = Url::createServiceRequestUrl();
        $formData = jsonData\ServiceRequest::formCreateData($noPermintaan,$encounter,$code,$name,$description,$waktuPermintaan);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            return self::tandaiDuplikat(jsonResponse\ServiceRequest::convert($http['response']), $http, 'ServiceRequest');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateServiceRequest($ihsNumber,$noPermintaan,$encounter,$code,$name,$description,$waktuPermintaan = null)
    {
        if ($error = self::cekWaktuParam('ServiceRequest', $waktuPermintaan)) {
            return $error;
        }
        $url = Url::updateServiceRequestUrl($ihsNumber);
        $formData = jsonData\ServiceRequest::formUpdateData($ihsNumber,$noPermintaan,$encounter,$code,$name,$description,$waktuPermintaan);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\ServiceRequest::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyServiceRequest($ihsNumberPatient)
    {
        $url = Url::historyServiceRequestUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\ServiceRequest::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createServiceRequestRadiologi($noPermintaan,$encounter,$code,$name,$description,$acsn,$waktuPermintaan = null)
    {
        if ($error = self::cekWaktuParam('ServiceRequest', $waktuPermintaan)) {
            return $error;
        }
        $url = Url::createServiceRequestUrl();
        $formData = jsonData\ServiceRequest::formCreateDataRadiologi($noPermintaan,$encounter,$code,$name,$description,$acsn,$waktuPermintaan);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            return self::tandaiDuplikat(jsonResponse\ServiceRequest::convertRadiologi($http['response']), $http, 'ServiceRequest');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateServiceRequestRadiologi($ihsNumber,$noPermintaan,$encounter,$code,$name,$description,$acsn,$waktuPermintaan = null)
    {
        if ($error = self::cekWaktuParam('ServiceRequest', $waktuPermintaan)) {
            return $error;
        }
        $url = Url::updateServiceRequestUrl($ihsNumber);
        $formData = jsonData\ServiceRequest::formUpdateDataRadiologi($ihsNumber,$noPermintaan,$encounter,$code,$name,$description,$acsn,$waktuPermintaan);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\ServiceRequest::convertRadiologi($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyServiceRequestRadiologi($ihsNumberPatient)
    {
        $url = Url::historyServiceRequestUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\ServiceRequest::historyRadiologi($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createObservationLab($noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$specimenIhs,$value,$effectiveDateTime,$issuedDateTime = null)
    {
        if ($error = self::cekWaktuParam('Observation', $effectiveDateTime)) {
            return $error;
        }
        // hasil lab / radiologi: duplikat dibedakan dari jam hasil keluar
        if ($error = self::cekWaktuParam('Observation', $issuedDateTime, self::WAKTU_WAJIB['DiagnosticReport'])) {
            return $error;
        }
        $url = Url::createObservationUrl();
        $formData = jsonData\Observation::formCreateDataLab($noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$specimenIhs,$value,$effectiveDateTime,$issuedDateTime);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return self::tandaiDuplikat(jsonResponse\Observation::convertResult($response), $http, 'Observation');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateObservationLab($ihsNumber,$noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$specimenIhs,$value,$effectiveDateTime,$issuedDateTime = null)
    {
        if ($error = self::cekWaktuParam('Observation', $effectiveDateTime)) {
            return $error;
        }
        // hasil lab / radiologi: duplikat dibedakan dari jam hasil keluar
        if ($error = self::cekWaktuParam('Observation', $issuedDateTime, self::WAKTU_WAJIB['DiagnosticReport'])) {
            return $error;
        }
        $url = Url::updateObservationUrl($ihsNumber);
        $formData = jsonData\Observation::formUpdateDataLab($ihsNumber,$noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$specimenIhs,$value,$effectiveDateTime,$issuedDateTime);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Observation::convertResult($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createObservationRadiologi($noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$value,$effectiveDateTime,$issuedDateTime = null)
    {
        if ($error = self::cekWaktuParam('Observation', $effectiveDateTime)) {
            return $error;
        }
        // hasil lab / radiologi: duplikat dibedakan dari jam hasil keluar
        if ($error = self::cekWaktuParam('Observation', $issuedDateTime, self::WAKTU_WAJIB['DiagnosticReport'])) {
            return $error;
        }
        $url = Url::createObservationUrl();
        $formData = jsonData\Observation::formCreateDataRadiologi($noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$value,$effectiveDateTime,$issuedDateTime);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return self::tandaiDuplikat(jsonResponse\Observation::convertResult($response), $http, 'Observation');
        }
        return jsonResponse\Error::http($http);
    }

    public static function createSpecimen($noSpecimen,$encounter,$serviceRequestIhs,$specimenCode,$specimenName,$collectedDateTime,$receivedDateTime = null)
    {
        $url = Url::createSpecimenUrl();
        $formData = jsonData\Specimen::formCreateData($noSpecimen,$encounter,$serviceRequestIhs,$specimenCode,$specimenName,$collectedDateTime,$receivedDateTime);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Specimen::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateSpecimen($ihsNumber,$noSpecimen,$encounter,$serviceRequestIhs,$specimenCode,$specimenName,$collectedDateTime,$receivedDateTime = null)
    {
        $url = Url::updateSpecimenUrl($ihsNumber);
        $formData = jsonData\Specimen::formUpdateData($ihsNumber,$noSpecimen,$encounter,$serviceRequestIhs,$specimenCode,$specimenName,$collectedDateTime,$receivedDateTime);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Specimen::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historySpecimen($ihsNumberPatient)
    {
        $url = Url::historySpecimenUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Specimen::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createDiagnosticReportLab($noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$specimenIhs,$observationIhs,$conclusion,$effectiveDateTime,$issuedDateTime = null)
    {
        if ($error = self::cekWaktuParam('DiagnosticReport', $issuedDateTime)) {
            return $error;
        }
        $url = Url::createDiagnosticReportUrl();
        $formData = jsonData\DiagnosticReport::formCreateDataLab($noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$specimenIhs,$observationIhs,$conclusion,$effectiveDateTime,$issuedDateTime);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return self::tandaiDuplikat(jsonResponse\DiagnosticReport::convert($response), $http, 'DiagnosticReport');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateDiagnosticReportLab($ihsNumber,$noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$specimenIhs,$observationIhs,$conclusion,$effectiveDateTime,$issuedDateTime = null)
    {
        if ($error = self::cekWaktuParam('DiagnosticReport', $issuedDateTime)) {
            return $error;
        }
        $url = Url::updateDiagnosticReportUrl($ihsNumber);
        $formData = jsonData\DiagnosticReport::formUpdateDataLab($ihsNumber,$noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$specimenIhs,$observationIhs,$conclusion,$effectiveDateTime,$issuedDateTime);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\DiagnosticReport::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function createDiagnosticReportRadiologi($noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$observationIhs,$conclusion,$effectiveDateTime,$issuedDateTime = null,$imagingStudyIhs = null)
    {
        if ($error = self::cekWaktuParam('DiagnosticReport', $issuedDateTime)) {
            return $error;
        }
        $url = Url::createDiagnosticReportUrl();
        $formData = jsonData\DiagnosticReport::formCreateDataRadiologi($noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$observationIhs,$conclusion,$effectiveDateTime,$issuedDateTime,$imagingStudyIhs);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return self::tandaiDuplikat(jsonResponse\DiagnosticReport::convert($response), $http, 'DiagnosticReport');
        }
        return jsonResponse\Error::http($http);
    }

    public static function updateDiagnosticReportRadiologi($ihsNumber,$noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$observationIhs,$conclusion,$effectiveDateTime,$issuedDateTime = null,$imagingStudyIhs = null)
    {
        if ($error = self::cekWaktuParam('DiagnosticReport', $issuedDateTime)) {
            return $error;
        }
        $url = Url::updateDiagnosticReportUrl($ihsNumber);
        $formData = jsonData\DiagnosticReport::formUpdateDataRadiologi($ihsNumber,$noPermintaan,$encounter,$practitioner,$code,$name,$serviceRequestIhs,$observationIhs,$conclusion,$effectiveDateTime,$issuedDateTime,$imagingStudyIhs);
        $http = HttpRequest::put($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\DiagnosticReport::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyDiagnosticReport($ihsNumberPatient)
    {
        $url = Url::historyDiagnosticReportUrl($ihsNumberPatient);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\DiagnosticReport::history($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function searchProductsByCode($code)
    {
        $url = Url::searchProductsByCode($code);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Kfa::convertByCode($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function searchProductsByType($type,$start = 1,$limit = 10)
    {
        $url = Url::searchProductsByType($type,$start,$limit);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Kfa::convertByType($response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function KycGenerateUrl($nik,$name)
    {
        $url = Url::kycGenerateUrl();
        $keyPair = Security::generateKey();
        $formData = jsonData\Kyc::formDataGenerateUrl($keyPair,$nik,$name);
        $http = HttpRequest::postTextPlain($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Kyc::convertGenerateUrl($keyPair,$response);
        }
        return jsonResponse\Error::http($http);
    }

    public static function KycChallengeCode($nik,$name)
    {
        $url = Url::kycChallengeCode();
        $formData = jsonData\Kyc::formDataChallengeCode($nik,$name);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Kyc::convertChallengeCode($response);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * SSRME v2 (Postman "SATUSEHAT RME" > Membuka RME Nasional, POST /ssrme/v2/ntl/shl).
     * Berhasil: data.shlinkUrl & data.expiredAt. Pasien belum memberi persetujuan:
     * status false dengan code CONSENT_REQUIRED, lanjutkan ke createSsrmeConsentLink().
     */
    public static function createSsrmeLink($patient,$practitioner,$organization,$encounterId = null,$emergencyReason = null)
    {
        $url = Url::createSsrmeLinkUrl();
        $formData = $emergencyReason
            ? jsonData\Ssrme::formDataEmergency($patient,$practitioner,$organization,$encounterId,$emergencyReason)
            : jsonData\Ssrme::formData($patient,$practitioner,$organization,$encounterId);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Ssrme::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * SSRME v2 (Postman "SATUSEHAT RME" > Membuat consent health link, POST /ssrme/v2/ntl/chl).
     * Berhasil: data.verificationUrl (halaman persetujuan pasien), data.shlinkId, data.expiredAt.
     * Setelah pasien menyetujui, panggil createSsrmeLink() lagi.
     */
    public static function createSsrmeConsentLink($patient,$practitioner,$organization)
    {
        $url = Url::createSsrmeConsentLinkUrl();
        $formData = jsonData\Ssrme::formData($patient,$practitioner,$organization);
        $http = HttpRequest::post($url,$formData);
        if ($http['status']) {
            $response = $http['response'];
            return jsonResponse\Ssrme::convert($response);
        }
        return jsonResponse\Error::http($http);
    }

    /*
    |--------------------------------------------------------------------------
    | FHIR generik
    |--------------------------------------------------------------------------
    | Semua endpoint di Postman SATUSEHAT PUBLIC ({{base_url}}/{Resource}) bisa
    | dikirim lewat method ini dengan payload array yang sama dengan body Postman.
    */

    public static function createResource($resourceType, array $formData)
    {
        $formData['resourceType'] = $formData['resourceType'] ?? $resourceType;
        if ($error = self::cekWaktuResource($formData)) {
            return $error;
        }
        if ($hasil = self::cekDiagnosaGanda($formData)) {
            return $hasil;
        }
        $http = HttpRequest::post(Url::fhirUrl($resourceType),$formData);
        if ($http['status']) {
            return self::tandaiDuplikat(jsonResponse\Fhir::convert($http['response'],$resourceType), $http, $resourceType);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Tindakan, obat, permintaan, observasi & laporan hasil (jam hasil keluar) wajib bertanggal dan berjam: kejadian yang sama (pasien, kunjungan,
     * kode, tanggal & jam) dianggap duplikat oleh HttpRequest, jadi data berulang dibedakan dari waktunya.
     * Diagnosa tidak memakai waktu: lihat cekDiagnosaGanda.
     */
    const WAKTU_WAJIB = [
        'Procedure' => 'Waktu tindakan',
        'MedicationRequest' => 'Waktu resep',
        'MedicationDispense' => 'Waktu obat diserahkan',
        'MedicationAdministration' => 'Waktu pemberian obat',
        'ServiceRequest' => 'Waktu permintaan (lab / radiologi / rujukan)',
        'Observation' => 'Waktu pemeriksaan / observasi',
        'DiagnosticReport' => 'Waktu hasil keluar (issued)'
    ];

    /** Waktu kejadian dari resource / $data builder (lihat HttpRequest::waktuKejadian). */
    public static function waktuKejadian($resourceType, array $resource)
    {
        return HttpRequest::waktuKejadian(['resourceType' => $resourceType] + $resource);
    }

    /** Teks tanggal & jam: "2026-12-03 14:00", "2026-12-03 14:00:00" atau ISO "2026-12-03T14:00:00+07:00". */
    private static function adaJam($waktu)
    {
        return is_string($waktu) && preg_match('/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}/', $waktu) && strtotime($waktu) !== false;
    }

    private static function cekWaktuParam($resourceType, $waktu, $label = null)
    {
        if (self::adaJam($waktu)) {
            return null;
        }
        $nama = jsonResponse\ErrorText::resource($resourceType);
        return [
            'status' => false,
            'message' => ($label ?: self::WAKTU_WAJIB[$resourceType]).' wajib diisi lengkap dengan tanggal dan jam (contoh: 2026-12-03 14:00:00) untuk '
                .$nama.'. Data yang sama pada tanggal & jam yang sama dianggap data ganda.'
                .($waktu !== null && $waktu !== '' ? ' Nilai yang diterima: "'.(is_scalar($waktu) ? $waktu : gettype($waktu)).'".' : '')
        ];
    }

    private static function cekWaktuResource(array $resource)
    {
        $type = $resource['resourceType'] ?? null;
        if (!isset(self::WAKTU_WAJIB[$type])) {
            return null;
        }
        return self::cekWaktuParam($type, HttpRequest::waktuKejadian($resource), self::labelWaktu($type, $resource));
    }

    /** Observation hasil lab / radiologi memakai jam hasil keluar (issued), observasi lain jam pemeriksaan. */
    private static function labelWaktu($resourceType, array $resource)
    {
        return $resourceType == 'Observation' && HttpRequest::hasilLabRad($resource) ? self::WAKTU_WAJIB['DiagnosticReport'] : null;
    }

    /**
     * Diagnosa ketat: satu kunjungan tidak boleh punya kode diagnosa yang sama dua kali, berapa pun jamnya,
     * kecuali lokasi tubuhnya berbeda (lihat diagnosaSama).
     * Selain penjaga cache di HttpRequest, Satu Sehat dicek langsung (Condition?encounter=) agar diagnosa dari
     * komputer / sesi lain atau yang cache-nya sudah habis ikut terdeteksi. Gagal cek = tidak dikirim (aman dari double).
     * Hasil null = boleh dikirim. Create: diagnosa yang sudah ada (duplikat => true). Update ($kecualiId): ditolak.
     */
    private static function cekDiagnosaGanda(array $formData, $kecualiId = null, $convert = null)
    {
        if (($formData['resourceType'] ?? null) != 'Condition') {
            return null;
        }
        $ada = self::diagnosaSudahAda($formData, $kecualiId);
        if (($ada['resourceType'] ?? null) != 'Condition') {
            return $ada; // null (aman) atau respons gagal cek
        }
        $pesan = 'Diagnosa '.($ada['code']['coding'][0]['code'] ?? '').' sudah ada di kunjungan ini (ID '.$ada['id'].'). '
            .'Satu kunjungan tidak boleh punya kode diagnosa yang sama dua kali.';
        if ($kecualiId !== null) {
            return ['status' => false, 'duplikat' => true, 'message' => $pesan.' Perubahan tidak dikirim.'];
        }
        $result = $convert ? $convert(json_encode($ada)) : jsonResponse\Fhir::convert(json_encode($ada), 'Condition');
        $result['duplikat'] = true;
        $result['message'] = $pesan.' Data tidak dikirim ulang; ID diagnosa yang sudah ada dikembalikan.';
        return $result;
    }

    /** Kode sama = diagnosa sama, kecuali keduanya menyebut lokasi tubuh (bodySite) yang berbeda, mis. katarak mata kiri & kanan. */
    private static function diagnosaSama(array $a, array $b)
    {
        $lokasiA = HttpRequest::kodeLokasi($a);
        $lokasiB = HttpRequest::kodeLokasi($b);
        return array_intersect(HttpRequest::kodeConcept($a['code'] ?? []), HttpRequest::kodeConcept($b['code'] ?? []))
            && (!$lokasiA || !$lokasiB || array_intersect($lokasiA, $lokasiB));
    }

    /**
     * null = tidak ada / tidak bisa dicek (encounter baru urn:uuid); resource Condition = sudah ada; array lain = gagal cek.
     * $hasilCari menyimpan hasil pencarian per kunjungan agar Bundle berisi banyak diagnosa cukup sekali GET.
     */
    private static function diagnosaSudahAda(array $condition, $kecualiId = null, array &$hasilCari = [])
    {
        $encounter = $condition['encounter']['reference'] ?? '';
        if (!HttpRequest::kodeConcept($condition['code'] ?? []) || strpos($encounter, 'Encounter/') !== 0) {
            return null;
        }
        // shortcut: hanya halaman pertama hasil pencarian, cukup untuk jumlah diagnosa wajar per kunjungan
        if (!isset($hasilCari[$encounter])) {
            $hasilCari[$encounter] = HttpRequest::get(Url::fhirUrl('Condition', ['encounter' => substr($encounter, strlen('Encounter/'))]));
        }
        $http = $hasilCari[$encounter];
        if (!$http['status']) {
            $error = jsonResponse\Error::http($http);
            $error['message'] = 'Diagnosa belum dikirim: pengecekan diagnosa ganda di Satu Sehat gagal, coba lagi. '.$error['message'];
            return $error;
        }
        foreach (json_decode($http['response'], true)['entry'] ?? [] as $entry) {
            $ada = $entry['resource'] ?? [];
            if (($ada['resourceType'] ?? null) != 'Condition' || ($ada['id'] ?? null) === $kecualiId
                || in_array('entered-in-error', array_column($ada['verificationStatus']['coding'] ?? [], 'code'))) {
                continue;
            }
            if (self::diagnosaSama($condition, $ada)) {
                return $ada;
            }
        }
        return null;
    }

    /** Respons dari penjaga kirim ganda: tetap sukses (ID lama), tapi ditandai agar SIM tahu tidak ada data baru. */
    private static function tandaiDuplikat(array $result, array $http, $resourceType)
    {
        if (!empty($http['duplikat']) && !empty($result['status'])) {
            $result['duplikat'] = true;
            $result['message'] = jsonResponse\ErrorText::resource($resourceType)
                .' yang sama sudah pernah dikirim; data tidak dikirim ulang dan ID sebelumnya yang dikembalikan.';
        }
        return $result;
    }

    /**
     * Jenis resource & ID masuk ke path URL: tolak "/", "..", "?" dsb. agar tidak mengenai resource lain
     * (curl menormalkan "a/../b"). Pola ID mengikuti FHIR: huruf, angka, "-", "." maks. 64 karakter.
     */
    private static function cekId($resourceType, $ihsNumber)
    {
        if (!preg_match('/^[A-Z][A-Za-z]+$/', (string) $resourceType) || !preg_match('/^[A-Za-z0-9\-.]{1,64}$/', (string) $ihsNumber)) {
            return [
                'status' => false,
                'message' => 'Jenis data atau ID tidak valid: "'.$resourceType.'/'.$ihsNumber.'". ID Satu Sehat hanya berisi huruf, angka, "-" dan "." (maksimal 64 karakter).'
            ];
        }
        return null;
    }

    public static function updateResource($resourceType, $ihsNumber, array $formData)
    {
        if ($error = self::cekId($resourceType, $ihsNumber)) {
            return $error;
        }
        $formData['resourceType'] = $formData['resourceType'] ?? $resourceType;
        $formData['id'] = $ihsNumber;
        if ($error = self::cekWaktuResource($formData)) {
            return $error;
        }
        if ($error = self::cekDiagnosaGanda($formData, $ihsNumber)) {
            return $error;
        }
        $http = HttpRequest::put(Url::fhirUrl($resourceType.'/'.$ihsNumber),$formData);
        if ($http['status']) {
            return jsonResponse\Fhir::convert($http['response'],$resourceType);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * @param array $operations JSON Patch, mis. [['op' => 'add', 'path' => '/problem', 'value' => [...]]]
     */
    public static function patchResource($resourceType, $ihsNumber, array $operations)
    {
        if ($error = self::cekId($resourceType, $ihsNumber)) {
            return $error;
        }
        $http = HttpRequest::patch(Url::fhirUrl($resourceType.'/'.$ihsNumber),$operations);
        if ($http['status']) {
            return jsonResponse\Fhir::convert($http['response'],$resourceType);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * "Hapus" data yang salah input. Satu Sehat tidak menyediakan DELETE untuk data klinis; data dibatalkan dengan
     * status entered-in-error (Postman 00 FHIR Resource > ClinicalImpression/ServiceRequest/Immunization - PATCH).
     * Condition & AllergyIntolerance memakai verificationStatus, Goal memakai lifecycleStatus.
     * $alasan disimpan sebagai catatan (note) bila resource punya kolom note; selain itu dikembalikan sebagai 'peringatan'.
     * Penjaga kirim ganda untuk resource ini ikut dilepas, sehingga data perbaikan bisa langsung dikirim.
     */
    public static function enteredInError($resourceType, $ihsNumber, $alasan = null)
    {
        if ($error = self::cekId($resourceType, $ihsNumber)) {
            return $error;
        }
        $nama = jsonResponse\ErrorText::resource($resourceType);
        $tanpaStatus = [
            'Patient' => 'data pasien dikelola Dukcapil / Satu Sehat dan tidak bisa dihapus fasyankes',
            'Practitioner' => 'data tenaga kesehatan dikelola SISDMK',
            'PractitionerRole' => 'data tenaga kesehatan dikelola SISDMK',
            'Organization' => 'nonaktifkan dengan updateResource, isi "active": false',
            'Location' => 'nonaktifkan dengan updateResource, isi "status": "inactive"',
            'HealthcareService' => 'nonaktifkan dengan updateResource, isi "active": false',
            'RelatedPerson' => 'nonaktifkan dengan updateResource, isi "active": false',
            'BiologicallyDerivedProduct' => 'ubah status menjadi "unavailable" dengan updateResource',
            'Provenance' => 'tanda tangan elektronik tidak memiliki status'
        ];
        if (isset($tanpaStatus[$resourceType])) {
            return ['status' => false, 'message' => $nama.' tidak bisa dibatalkan (entered-in-error): '.$tanpaStatus[$resourceType].'.'];
        }
        $lama = self::getResource($resourceType, $ihsNumber);
        if (!$lama['status']) {
            $sebab = !empty($lama['detail']) ? implode(' ', array_unique(array_column($lama['detail'], 'penjelasan'))) : $lama['message'];
            $lama['message'] = 'Pembatalan '.$nama.' dengan ID '.$ihsNumber.' gagal: '.$sebab;
            return $lama;
        }
        $resource = $lama['data']['resource'];
        $verifikasi = [
            'Condition' => 'http://terminology.hl7.org/CodeSystem/condition-ver-status',
            'AllergyIntolerance' => 'http://terminology.hl7.org/CodeSystem/allergyintolerance-verification'
        ];
        if (isset($verifikasi[$resourceType])) {
            $statusKini = $resource['verificationStatus']['coding'][0]['code'] ?? null;
            // "add" mengganti nilai bila verificationStatus sudah ada, dan menambah bila belum (RFC 6902)
            $operations = [['op' => 'add', 'path' => '/verificationStatus', 'value' => [
                'coding' => [['system' => $verifikasi[$resourceType], 'code' => 'entered-in-error', 'display' => 'Entered in Error']]
            ]]];
        } else {
            $field = $resourceType == 'Goal' ? 'lifecycleStatus' : 'status';
            $statusKini = $resource[$field] ?? null;
            $operations = [['op' => 'replace', 'path' => '/'.$field, 'value' => 'entered-in-error']];
        }
        if ($statusKini == 'entered-in-error') {
            HttpRequest::lupakanDuplikat($resourceType, $ihsNumber);
            return ['status' => true, 'message' => $nama.' dengan ID '.$ihsNumber.' sudah dibatalkan sebelumnya.', 'data' => $lama['data']];
        }
        $peringatan = null;
        $alasan = trim((string) $alasan);
        if ($alasan !== '') {
            $punyaNote = ['AllergyIntolerance', 'CarePlan', 'ChargeItem', 'ClinicalImpression', 'Communication', 'CommunicationRequest',
                'Condition', 'Device', 'DeviceRequest', 'DeviceUseStatement', 'FamilyMemberHistory', 'Goal', 'ImagingStudy', 'Immunization',
                'Invoice', 'MedicationAdministration', 'MedicationDispense', 'MedicationRequest', 'MedicationStatement', 'NutritionOrder',
                'Observation', 'Procedure', 'RiskAssessment', 'ServiceRequest', 'Specimen', 'Task'];
            if (in_array($resourceType, $punyaNote)) {
                $catatan = ['text' => 'Dibatalkan (entered-in-error): '.$alasan, 'time' => date('c')];
                // tambahkan ke catatan yang sudah ada, jangan menimpa
                $operations[] = isset($resource['note'])
                    ? ['op' => 'add', 'path' => '/note/-', 'value' => $catatan]
                    : ['op' => 'add', 'path' => '/note', 'value' => [$catatan]];
            } else {
                $peringatan = 'Alasan pembatalan tidak tersimpan di Satu Sehat karena '.$nama.' tidak memiliki kolom catatan. Simpan alasan di SIM.';
            }
        }
        $result = self::patchResource($resourceType, $ihsNumber, $operations);
        if (!$result['status']) {
            $result['message'] = 'Pembatalan gagal. '.$result['message'];
            return $result;
        }
        HttpRequest::lupakanDuplikat($resourceType, $ihsNumber);
        $result['message'] = $nama.' dengan ID '.$ihsNumber.' berhasil dibatalkan (entered-in-error).';
        if ($peringatan) {
            $result['peringatan'] = $peringatan;
        }
        return $result;
    }

    public static function getResource($resourceType, $ihsNumber)
    {
        if ($error = self::cekId($resourceType, $ihsNumber)) {
            return $error;
        }
        $http = HttpRequest::get(Url::fhirUrl($resourceType.'/'.$ihsNumber));
        if ($http['status']) {
            return jsonResponse\Fhir::convert($http['response'],$resourceType);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * @param array $params mis. ['subject' => $ihsPatient, 'encounter' => $ihsEncounter]
     */
    public static function searchResource($resourceType, array $params = [])
    {
        $http = HttpRequest::get(Url::fhirUrl($resourceType,$params));
        if ($http['status']) {
            // tanpa filter tipe: hasil _include (mis. DocumentReference:related) ikut dikembalikan
            return jsonResponse\Fhir::search($http['response']);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Kirim Bundle transaction (POST {{base_url}}). $entries berisi resource array;
     * fullUrl urn:uuid dibuat otomatis bila resource belum punya 'fullUrl'.
     * Untuk merujuk resource lain dalam bundle pakai Bundle::uuid() lalu "urn:uuid:..." sebagai reference.
     */
    public static function sendBundle(array $entries)
    {
        $formData = jsonData\Bundle::transaction($entries);
        $diagnosa = [];
        $hasilCari = [];
        foreach ($formData['entry'] as $i => $entry) {
            $resource = $entry['resource'];
            if (!($error = self::cekWaktuResource($resource)) && ($resource['resourceType'] ?? null) == 'Condition') {
                // diagnosa ketat: kode sama dalam satu kunjungan, baik sesama entry maupun yang sudah ada di Satu Sehat
                $encounter = $resource['encounter']['reference'] ?? '';
                foreach ($diagnosa[$encounter] ?? [] as $ke => $lain) {
                    if ($encounter !== '' && self::diagnosaSama($resource, $lain)) {
                        $error = ['status' => false, 'duplikat' => true, 'message' => 'Diagnosa '.($resource['code']['coding'][0]['code'] ?? '')
                            .' muncul dua kali untuk kunjungan yang sama (entry ke-'.$ke.' dan ke-'.($i + 1).').'];
                        break;
                    }
                }
                $diagnosa[$encounter][$i + 1] = $resource;
                $ada = $error ? null : self::diagnosaSudahAda($resource, null, $hasilCari);
                if (($ada['resourceType'] ?? null) == 'Condition') {
                    $error = ['status' => false, 'duplikat' => true, 'message' => 'Diagnosa '.($ada['code']['coding'][0]['code'] ?? '')
                        .' sudah ada di kunjungan ini (ID '.$ada['id'].'). Hapus entry ini dari Bundle.'];
                } else if ($ada) {
                    $error = $ada;
                }
            }
            if ($error) {
                $error['message'] = 'Entry ke-'.($i + 1).' Bundle: '.$error['message'];
                return $error;
            }
        }
        $http = HttpRequest::post(Url::fhirUrl(),$formData);
        if ($http['status']) {
            $result = self::tandaiDuplikat(jsonResponse\Fhir::bundle($http['response']), $http, 'Bundle');
            // urutan entry respons = urutan entry kiriman: sertakan fullUrl agar urn:uuid bisa dipetakan ke ID Satu Sehat
            foreach ($result['data']['entry'] ?? [] as $i => $entry) {
                $result['data']['entry'][$i]['fullUrl'] = $formData['entry'][$i]['fullUrl'] ?? null;
            }
            return $result;
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Resource klinis dengan bagian standar (pasien, encounter, nakes, tanggal) diisi otomatis.
     * $data = field FHIR sesuai body Postman, lihat JsonData\Resource untuk shortcut.
     */
    public static function createClinicalResource($resourceType, $encounter, array $data, $practitioner = null)
    {
        // builder mengisi waktu dari jam masuk kunjungan bila kosong: untuk tindakan & obat waktu harus diisi sendiri
        if (isset(self::WAKTU_WAJIB[$resourceType])
            && ($error = self::cekWaktuParam($resourceType, $data['datetime'] ?? self::waktuKejadian($resourceType, $data), self::labelWaktu($resourceType, $data)))) {
            return $error;
        }
        $formData = jsonData\Resource::formData($resourceType,$encounter,$data,$practitioner);
        return self::createResource($resourceType,$formData);
    }

    public static function updateClinicalResource($resourceType, $ihsNumber, $encounter, array $data, $practitioner = null)
    {
        if (isset(self::WAKTU_WAJIB[$resourceType])
            && ($error = self::cekWaktuParam($resourceType, $data['datetime'] ?? self::waktuKejadian($resourceType, $data), self::labelWaktu($resourceType, $data)))) {
            return $error;
        }
        $formData = jsonData\Resource::formData($resourceType,$encounter,$data,$practitioner);
        return self::updateResource($resourceType,$ihsNumber,$formData);
    }

    /**
     * create{Resource}($encounter, array $data, $practitioner = null) dan
     * update{Resource}($ihsNumber, $encounter, array $data, $practitioner = null)
     * untuk resource di JsonData\Resource yang belum punya method khusus,
     * mis. createAllergyIntolerance, createCarePlan, updateGoal, createNutritionOrder.
     */
    public static function __callStatic($method, $args)
    {
        if (preg_match('/^(create|update)([A-Z]\w+)$/', $method, $match) && jsonData\Resource::supports($match[2])) {
            if ($match[1] == 'create') {
                return self::createClinicalResource($match[2], ...$args);
            }
            return self::updateClinicalResource($match[2], ...$args);
        }
        throw new \BadMethodCallException('Method '.static::class.'::'.$method.' tidak ditemukan.');
    }

    /**
     * ImagingStudy hasil DICOM Router dicari berdasarkan Accession Number (ACSN).
     */
    public static function searchImagingStudyByAcsn($acsn)
    {
        $identifier = 'http://sys-ids.kemkes.go.id/acsn/'.Enviroment::organizationId().'|'.$acsn;
        return self::searchResource('ImagingStudy',['identifier' => $identifier]);
    }

    /**
     * Buat pasien baru (by NIK, atau bayi baru lahir dengan identifier nik-ibu).
     * $data = body Postman "Patient - Create", meta profile & active diisi otomatis.
     */
    public static function createPatient(array $data)
    {
        return self::createClinicalResource('Patient',null,$data);
    }

    /**
     * Location / Organization dengan body bebas sesuai Postman (bangsal, ruang, bed,
     * partOf, operationalStatus, extension LocationServiceClass, dst).
     */
    public static function createLocationData(array $data)
    {
        return self::createClinicalResource('Location',null,$data);
    }

    public static function createOrganizationData(array $data)
    {
        return self::createClinicalResource('Organization',null,$data);
    }

    /**
     * Status bed (operationalStatus) via PATCH, sesuai Postman Rawat Inap.
     * $code: O Occupied | U Unoccupied | C Closed | H Housekeeping | I Isolated | K Contaminated
     * $pathExists: false bila Location belum pernah punya operationalStatus (op add), true = op replace.
     */
    public static function updateBedStatus($locationIhs, $code, $pathExists = true)
    {
        $display = [
            'O' => 'Occupied', 'U' => 'Unoccupied', 'C' => 'Closed',
            'H' => 'Housekeeping', 'I' => 'Isolated', 'K' => 'Contaminated'
        ];
        if ($pathExists) {
            $operations = [
                ['op' => 'replace', 'path' => '/operationalStatus/code', 'value' => $code],
                ['op' => 'replace', 'path' => '/operationalStatus/display', 'value' => $display[$code] ?? $code]
            ];
        } else {
            $operations = [
                ['op' => 'add', 'path' => '/operationalStatus/system', 'value' => 'http://terminology.hl7.org/CodeSystem/v2-0116'],
                ['op' => 'add', 'path' => '/operationalStatus/code', 'value' => $code],
                ['op' => 'add', 'path' => '/operationalStatus/display', 'value' => $display[$code] ?? $code]
            ];
        }
        return self::patchResource('Location',$locationIhs,$operations);
    }

    /**
     * e-Resep (Postman "04. Pelayanan - Farmasi"): DocumentReference resep beserta
     * MedicationRequest, Observation & MedicationDispense terkait berdasarkan No. Resep Nasional.
     */
    public static function searchResepNasional($noResepNasional)
    {
        return self::searchResource('DocumentReference',[
            'identifier' => 'http://sys-ids.kemkes.go.id/prescription/national|'.$noResepNasional,
            '_include' => 'DocumentReference:related'
        ]);
    }

    public static function searchMedicationRequestByResepNasional($noResepNasional)
    {
        return self::searchResource('MedicationRequest',[
            'identifier' => 'http://sys-ids.kemkes.go.id/prescription/national|'.$noResepNasional
        ]);
    }

    /**
     * Ganti status EpisodeOfCare (waitlist -> active -> finished, dst) dengan PATCH seperti Postman:
     * replace /status, tutup period statusHistory terakhir, tambah statusHistory baru.
     */
    public static function changeEpisodeOfCareStatus($ihsNumber, $status, $dateTime = null)
    {
        $current = self::getResource('EpisodeOfCare',$ihsNumber);
        if (!$current['status']) {
            return $current;
        }
        $history = $current['data']['resource']['statusHistory'] ?? [];
        $at = Fhir::dateTime($dateTime);
        $closed = in_array($status, ['finished', 'cancelled', 'entered-in-error']);
        $operations = [['op' => 'replace', 'path' => '/status', 'value' => $status]];
        if (count($history) > 0) {
            $operations[] = ['op' => 'add', 'path' => '/statusHistory/'.(count($history) - 1).'/period/end', 'value' => $at];
        }
        $operations[] = ['op' => 'add', 'path' => '/statusHistory/'.count($history), 'value' => [
            'status' => $status,
            'period' => $closed ? ['start' => $at, 'end' => $at] : ['start' => $at]
        ]];
        if ($closed) {
            $operations[] = ['op' => 'add', 'path' => '/period/end', 'value' => $at];
        }
        return self::patchResource('EpisodeOfCare',$ihsNumber,$operations);
    }

    public static function getPatientById($ihsNumber)
    {
        return self::getResource('Patient',$ihsNumber);
    }

    /**
     * Cari pasien tanpa NIK, mis. ['name' => 'patient 8', 'birthdate' => '2015-01-09', 'gender' => 'female'].
     */
    public static function searchPatient(array $params)
    {
        return self::searchResource('Patient',$params);
    }

    public static function getPractitionerById($ihsNumber)
    {
        return self::getResource('Practitioner',$ihsNumber);
    }

    public static function searchPractitioner(array $params)
    {
        return self::searchResource('Practitioner',$params);
    }

    /*
    |--------------------------------------------------------------------------
    | Master Data & KFA (Postman "Master Data API - APIGEE (v2.0)")
    |--------------------------------------------------------------------------
    */

    /**
     * @param string $type provinces | cities | districts | sub-districts
     * @param array $params v1: ['codes' => '11,12'] / ['province_codes' => ...] / ['city_codes' => ...] / ['district_codes' => ...]
     *                      v2: ['current_page' => 1]
     */
    public static function getMasterWilayah($type, array $params = [], $version = 'v1')
    {
        $http = HttpRequest::get(Url::apiUrl('masterdata/'.$version.'/'.$type,$params));
        if ($http['status']) {
            return jsonResponse\Fhir::raw($http['response']);
        }
        return jsonResponse\Error::http($http);
    }

    public static function getMasterSarana($jenisSarana, $page = 1, $limit = 10)
    {
        $url = Url::apiUrl('masterdata/v1/mastersaranaindex/mastersarana',['limit' => $limit, 'page' => $page, 'jenis_sarana' => $jenisSarana]);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            return jsonResponse\Fhir::raw($http['response']);
        }
        return jsonResponse\Error::http($http);
    }

    public static function getKfaPriceJkn($kfaCode, $page = 1, $limit = 10)
    {
        $http = HttpRequest::get(Url::kfaPriceJknUrl($kfaCode,$page,$limit));
        if ($http['status']) {
            return jsonResponse\Fhir::raw($http['response']);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * KFA v3 Alkes: $type 'template' | 'products', $params mis. ['page' => 1, 'size' => 10]
     */
    public static function searchKfaAlkes($type = 'products', array $params = ['page' => 1, 'size' => 10])
    {
        $http = HttpRequest::post(Url::apiUrl('kfa-v3/alkes/'.$type),$params);
        if ($http['status']) {
            return jsonResponse\Fhir::raw($http['response']);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Master Data KPTL (Postman "Master Data API - KPTL"). Set Constant::$kptlUrl terlebih dahulu.
     * $endpoint: code | base_code | base_code_combination | modifier | modifier_value | base_code_by_modifier
     * $body mis. ['method' => 'get_all_code', 'query_string' => '12027', 'offset' => 0, 'limit' => 5]
     */
    public static function searchKptl($endpoint, array $body)
    {
        if (empty(Constant::$kptlUrl)) {
            return ['status' => false, 'message' => 'Constant::$kptlUrl belum diisi (host KPTL tidak tercantum di Postman publik).'];
        }
        $url = rtrim(Constant::$kptlUrl,'/').'/'.$endpoint;
        $http = HttpRequest::postWithHeaders($url,$body,['X-Encryption-Disabled: true']);
        if ($http['status']) {
            return jsonResponse\Fhir::raw($http['response']);
        }
        return jsonResponse\Error::http($http);
    }

    /**
     * Status pengajuan Data Kelahiran ke Dukcapil (Postman "49. Use Case - Data Kelahiran").
     */
    public static function getStatusDataKelahiran($transactionNumber)
    {
        $url = Url::apiUrl('v1/data-kelahiran-rme/status',[
            'transaction_number' => $transactionNumber,
            'faskes_code' => Enviroment::organizationId()
        ]);
        $http = HttpRequest::get($url);
        if ($http['status']) {
            return jsonResponse\Fhir::raw($http['response']);
        }
        return jsonResponse\Error::http($http);
    }

    public static function historyPatient($ihsNumber)
    {
        $dataHistory = [];
        $urls['encounter'] = Url::historyEncounterUrl($ihsNumber);
        $urls['condition'] = Url::historyConditionUrl($ihsNumber);
        $urls['observation'] = Url::historyObservationUrl($ihsNumber);
        $urls['composition'] = Url::historyCompositionUrl($ihsNumber);
        $urls['procedure'] = Url::historyProcedureUrl($ihsNumber);
        $urls['medicationRequest'] = Url::historyMedicationRequestUrl($ihsNumber);
        $urls['medicationDispense'] = Url::historyMedicationDispenseUrl($ihsNumber);
        $urls['serviceRequest'] = Url::historyServiceRequestUrl($ihsNumber);
        $urls['specimen'] = Url::historySpecimenUrl($ihsNumber);
        $urls['diagnosticReport'] = Url::historyDiagnosticReportUrl($ihsNumber);
        /////////////////////////////////////
        $gets = HttpRequest::poolGet($urls);
        ///////////////////////////////////
        $getEncounter = $gets['encounter'];
        if ($getEncounter['status']) {
            $dataHistory['encounter'] = jsonResponse\Encounter::history($getEncounter['response']);
        }
        $getCondition = $gets['condition'];
        if ($getCondition['status']) {
            $dataHistory['condition'] = jsonResponse\Condition::history($getCondition['response']);
        }
        $getObservation = $gets['observation'];
        if ($getObservation['status']) {
            $dataHistory['observation'] = jsonResponse\Observation::history($getObservation['response']);
        }
        $getComposition = $gets['composition'];
        if ($getComposition['status']) {
            $dataHistory['composition'] = jsonResponse\Composition::history($getComposition['response']);
        }
        $getProcedure = $gets['procedure'];
        if ($getProcedure['status']) {
            $dataHistory['procedure'] = jsonResponse\Procedure::history($getProcedure['response']);
        }
        $getMedicationRequest = $gets['medicationRequest'];
        if ($getMedicationRequest['status']) {
            $dataHistory['medicationRequest'] = jsonResponse\MedicationRequest::history($getMedicationRequest['response']);
        }
        $getMedicationDispense = $gets['medicationDispense'];
        if ($getMedicationDispense['status']) {
            $dataHistory['medicationDispense'] = jsonResponse\MedicationDispense::history($getMedicationDispense['response']);
        }
        $getServiceRequest = $gets['serviceRequest'];
        if ($getServiceRequest['status']) {
            $dataHistory['serviceRequest'] = jsonResponse\ServiceRequest::history($getServiceRequest['response']);
        }
        $getSpecimen = $gets['specimen'];
        if ($getSpecimen['status']) {
            $dataHistory['specimen'] = jsonResponse\Specimen::history($getSpecimen['response']);
        }
        $getDiagnosticReport = $gets['diagnosticReport'];
        if ($getDiagnosticReport['status']) {
            $dataHistory['diagnosticReport'] = jsonResponse\DiagnosticReport::history($getDiagnosticReport['response']);
        }
        /////////////////////
        return $dataHistory;
    }
}
