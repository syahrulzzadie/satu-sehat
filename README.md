# Satu Sehat KemenKes
Library Satu Sehat for PHP Laravel v8+

# Bridging List
* Organization
* Location
* Practitioner
* Patient
* Kyc
* Encounter
* Observation (TTV)
* Condition
* Composition
* Procedure
* MedicationRequest
* Medication
* MedicationDispense
* ServiceRequest (Rujuk Internal, Laboratorium, Radiologi)
* Observation Hasil Laboratorium & Radiologi
* Specimen (Laboratorium)
* DiagnosticReport (Laboratorium & Radiologi)
* SSRME (SHLink)
* Semua resource di Postman **SATUSEHAT PUBLIC** (51 resource FHIR, lihat [Mengikuti Postman SATUSEHAT PUBLIC](#mengikuti-postman-satusehat-public))
* Bundle transaction, JSON Patch, Master Data Wilayah/Sarana, KFA (harga JKN & Alkes v3), KPTL, Status Data Kelahiran, UPD (produk darah)

# Resource Wajib Satu Sehat (Penilaian Kelengkapan & Konsistensi)
| No | Resource | Method |
|----|----------|--------|
| 1 | Kunjungan (Encounter) | `createEncounter(..., $classCode)` AMB / EMER / IMP |
| 2 | Diagnosis (Condition) | `createCondition` (1 kode diagnosa per kunjungan) |
| 3 | Observation | `createObservation` (TTV), `createObservationLab` / `updateObservationLab` (nilai teks atau terstruktur: valueQuantity UCUM, referenceRange, interpretation), `createObservationRadiologi` |
| 4 | Tindakan (Procedure) | `createProcedure` |
| 5 | Peresepan (MedicationRequest) | `createMedicationRequest(..., $category)` |
| 6 | Obat diambil (MedicationDispense) | `createMedicationDispense` |
| 7 | Service Request | `createServiceRequest`, `createServiceRequestRadiologi` |
| 8 | Specimen Lab | `createSpecimen` |
| 9 | Radiologi (ImagingStudy) | dikirim dari aplikasi (DICOM dari RIS) |
| 10 | Diagnostic Report | `createDiagnosticReportLab`, `createDiagnosticReportRadiologi` (wajib jam hasil keluar) |

> Token Satu Sehat disimpan di Cache Laravel (bukan session) sehingga aman dipakai dari route API / scheduler / n8n.

> NOTE: Beberapa masih belum sempurna, maka akan terus di update secara berkala. Terimakasih. 

# Mengikuti Postman SATUSEHAT PUBLIC
Acuan: workspace Postman [SATUSEHAT PUBLIC](https://www.postman.com/satusehat/satusehat-public/overview) (collection 00 s.d. 53, Master Data, KPTL).

## Builder resource (`createClinicalResource` / `create{Resource}`)
Body Postman dipindahkan apa adanya ke array `$data`. Bagian standar diisi otomatis dari objek `$encounter`
(`ihs_number`, `no_rawat`, `period_start`, `patient`, `practitioner`, `location`):
subject/patient, encounter/context, nakes (performer/recorder/requester/author/...), tanggal, status default,
Organization fasyankes (custodian/owner/provider/...).

Shortcut di `$data`:
* `datetime` waktu kejadian (`Y-m-d H:i:s`), default `period_start` encounter
* `identifier` string -> `http://sys-ids.kemkes.go.id/{tipe}/{org_id}`
* `category` string untuk Observation (`vital-signs`, `exam`, `survey`, `laboratory`, ...) & Condition (`chief-complaint`, `previous-condition`, `problem-list-item`, `encounter-diagnosis`)
* `note` string

```php
use syahrulzzadie\SatuSehat\SatuSehatCore as SS;
use syahrulzzadie\SatuSehat\Utilitys\Fhir;

// Postman 01 Rawat Jalan > 03. Anamnesis > Keluhan Utama
SS::createClinicalResource('Condition', $encounter, [
    'category' => 'chief-complaint',
    'code' => Fhir::concept(Fhir::SNOMED, '274640006', 'Fever with chills'),
    'note' => 'Demam menggigil sejak 2 hari yll'
]);

// Postman 01 Rawat Jalan > 04. Pemeriksaan Fisik > Kepala
SS::createClinicalResource('Observation', $encounter, [
    'category' => 'exam',
    'code' => Fhir::concept(Fhir::LOINC, '10199-8', 'Physical findings of Head Narrative'),
    'valueString' => 'Bentuk kepala simetris'
]);

// Resource tanpa method khusus memakai create{Resource}($encounter, $data, $practitioner = null)
SS::createAllergyIntolerance($encounter, [
    'identifier' => '202401123456',
    'category' => ['food'],
    'code' => Fhir::concept(Fhir::SNOMED, '226963000', 'Duck - meat', 'Alergi daging bebek')
]);
SS::createImmunization($encounter, [...]);
SS::createEpisodeOfCare($encounter, [...]);
SS::updateGoal($ihsGoal, $encounter, [...]);
```

Resource yang didukung builder: Account, AllergyIntolerance, BillingStatus, BiologicallyDerivedProduct, CarePlan, ChargeItem, ChargeItemResponse,
Claim, ClaimResponse, ClinicalImpression, Communication, CommunicationRequest, Composition, Condition, Consent, Coverage,
CoverageEligibilityRequest, CoverageEligibilityResponse, Device, DeviceDispense, DeviceRequest, DeviceUseStatement,
DiagnosticReport, DocumentReference, EpisodeOfCare, FamilyMemberHistory, Goal, Immunization, Invoice, Location,
Medication, MedicationAdministration, MedicationDispense, MedicationRequest, MedicationStatement, NutritionOrder,
Observation, Organization, Patient, PaymentNotice, PaymentReconciliation, Procedure, Provenance, QuestionnaireResponse,
RelatedPerson, RiskAssessment, ServiceRequest, Specimen, SupplyDelivery, SupplyRequest, Task, VisionPrescription.

## FHIR generik
| Method | Postman |
|--------|---------|
| `createResource($type, $body)` | `POST {{base_url}}/{Resource}` |
| `updateResource($type, $id, $body)` | `PUT {{base_url}}/{Resource}/:id` |
| `patchResource($type, $id, $operations)` | `PATCH {{base_url}}/{Resource}/:id` (JSON Patch) |
| `enteredInError($type, $id, $alasan)` | Hapus/batalkan data salah input (lihat bagian *Membatalkan data salah input*) |
| `getResource($type, $id)` | `GET {{base_url}}/{Resource}/:id` |
| `searchResource($type, $params)` | `GET {{base_url}}/{Resource}?...` (termasuk hasil `_include`) |
| `sendBundle($entries)` | `POST {{base_url}}` Bundle transaction (lihat bagian *Bundle*) |

## Bundle (kirim satu kunjungan sekaligus)
Semua data satu kunjungan bisa dikirim dalam satu request `sendBundle` (Bundle `transaction`, semua entry `POST`, kecuali Anda isi `request` sendiri mis. `PUT`).
Resource yang saling merujuk di Bundle yang sama memakai `urn:uuid`: isi `ihs_number` dengan `'urn:uuid:'.$uuid` dan builder otomatis membuat referensinya.

```php
use syahrulzzadie\SatuSehat\JsonData\Bundle;
use syahrulzzadie\SatuSehat\JsonData\Encounter;
use syahrulzzadie\SatuSehat\JsonData\Resource;

$uEnc = Bundle::uuid(); $uCond = Bundle::uuid();
$encounter->ihs_number = 'urn:uuid:'.$uEnc;           // dipakai builder resource lain
$hasil = SS::sendBundle([
    ['fullUrl' => $uEnc, 'resource' => Encounter::formData([... 'ihs_number' => 'urn:uuid:'.$uEnc,
        'diagnosis' => [['ihs_number' => 'urn:uuid:'.$uCond, 'code_name' => 'Hipertensi', 'rank' => 1, 'use' => 'DD']]])],
    ['fullUrl' => $uCond, 'resource' => Resource::formData('Condition', $encounter, [...], $dokter)],
    Resource::formData('Observation', $encounter, [...], $dokter),   // fullUrl dibuat otomatis
]);
// $hasil['data']['entry'][i] = ['fullUrl' => 'urn:uuid:...', 'resource_type' => 'Condition', 'ihs_number' => 'id Satu Sehat', ...]
```

Bundle yang dicontohkan Postman SATUSEHAT (semua bisa dikirim lewat `sendBundle`):

| Collection | Bundle | Isi |
|------------|--------|-----|
| 01 Rawat Jalan, 03 IGD, 24 Gigi | Kunjungan lengkap | Encounter, Condition, Observation, Procedure, AllergyIntolerance, CarePlan, ServiceRequest, Specimen, DiagnosticReport, Medication, MedicationRequest, MedicationDispense, QuestionnaireResponse, ClinicalImpression |
| 02 Rawat Inap | Pelayanan rawat inap | + FamilyMemberHistory, MedicationStatement, Goal, RiskAssessment, MedicationAdministration, NutritionOrder, Composition |
| 04 Farmasi | Peresepan / Dispensing eResep | Encounter, Condition, Observation, MedicationRequest, DocumentReference / MedicationDispense |
| 06 ANC, 07 INC (ibu/bayi), 08 PNC, 09 Neonatus | Kunjungan KIA | Encounter, Condition, EpisodeOfCare, Procedure, Observation, Immunization, ... |
| 10 SHK, 34 TB | Rujukan spesimen / radiologi, tahapan kasus TB | Encounter, Condition, ServiceRequest, Specimen, Observation, DiagnosticReport, EpisodeOfCare, ... |
| 11 Kematian Maternal | Pelaporan kematian ibu / anak | Composition, Observation, QuestionnaireResponse, Condition, Encounter |
| 13 Imunisasi, 18 Covid-19 | Imunisasi | Encounter, Condition, Observation, Immunization, Procedure, QuestionnaireResponse |
| 14 Gizi, 15 Tumbuh Kembang, 16 PKPR (UKS/Posyandu) | Kunjungan program | Encounter, Observation, Condition, QuestionnaireResponse, NutritionOrder, ... |
| 21 Jantung, 22 Stroke, 23 Uronefrologi | Kunjungan registri (FKTP/FKTL, RJ/RI/IGD) | Encounter, Condition, Observation, Procedure, CarePlan, ServiceRequest, ... |
| 30 Rujukan | ServiceRequest + CarePlan, Task + CarePlan | ServiceRequest, CarePlan, Task |
| 49 Data Kelahiran | Data kelahiran | Encounter, EpisodeOfCare, Observation, RelatedPerson, DocumentReference |
| 51 TTE | Provenance & Task | Provenance, Task |

## Encounter
| Alur | Method |
|------|--------|
| Rawat jalan: kunjungan baru (arrived) | `createEncounter(..., $classCode, $options)` |
| Masuk ruang periksa (in-progress) | `inProgressEncounter($encounter, $waktuMasuk, $hospitalName, $classCode, $options)` |
| Pulang (finished + diagnosis + cara pulang) | `finishEncounter($encounter, $diagnosa, $waktuMasuk, $waktuPulang, $hospitalName, $classCode, $options)` |
| Rawat inap / IGD: menunggu ruang, pindah ruang, titip rawat, ganti DPJP, rawat bersama, ICU | `saveEncounter($data)` (POST bila belum ada `ihs_number`, PUT bila ada) |

`$options`: `serviceType`, `serviceClass` (`reguler`, `1`, `2`, `3`, `vip`), `upgradeClass` (`kelas-tetap`, `naik-kelas`, `turun-kelas`, `titip-rawat`),
`toFacility`/`toSpecialty`/`toEpisode` (`new`/`returning`), `healthcareService`, `episodeOfCare`, `basedOn`, `dischargeDisposition` (`['home', 'Home', 'teks']`).

```php
// Postman 02 Rawat Inap > Variasi H. Perpindahan Ruangan ke ICU
SS::saveEncounter([
    'ihs_number' => $ihsEncounter, 'no_rawat' => $noRawat, 'class' => 'IMP', 'status' => 'in-progress',
    'patient' => $patient, 'period' => ['2021-09-10 15:00:00'], 'basedOn' => $ihsSuratPerintahRanap,
    'statusHistory' => [['in-progress', '2021-09-10 15:00:00']],
    'locations' => [
        ['location' => $bed2, 'start' => '2021-09-10 15:00:00', 'end' => '2021-09-11 15:00:00', 'serviceClass' => '1'],
        ['location' => $bedIcu, 'start' => '2021-09-11 15:00:00', 'serviceClass' => '1']
    ],
    'participants' => [['practitioner' => $dpjp]],  // type ATND default, SPRF untuk rawat bersama
    'hospitalName' => 'RS ...'
]);
```

## Per collection Postman
| Collection | Method khusus |
|------------|---------------|
| 01 Rawat Jalan | Encounter di atas, builder resource, `searchImagingStudyByAcsn`, `patchResource('ClinicalImpression', ...)` |
| 02 Rawat Inap / 03 IGD | `saveEncounter`, `createLocationData` (bangsal/ruang/bed), `updateBedStatus($bed, 'O'/'U', $pathSudahAda)`, `createPatient` (NIK / `nik-ibu` bayi baru lahir) |
| 04 Farmasi | `createDocumentReference`, `searchResepNasional`, `searchMedicationRequestByResepNasional`; Data Kebutuhan & Stok Obat: `createObservation` dengan `effectivePeriod` + `valueInteger` (default `effectiveDateTime` otomatis tidak dikirim) |
| 06-24, 31-53 Use Case | builder resource + `createEpisodeOfCare`, `changeEpisodeOfCareStatus($id, 'active'/'finished', $waktu)`, `createImmunization`, `createRelatedPerson`, `createVisionPrescription` |
| 25-26 Modul Klaim | `createAccount`, `createChargeItem`, `createCoverage`, `createCoverageEligibilityRequest`, `createClaim`, `createInvoice`, `createPaymentNotice`, ... |
| 30 Rujukan | `createTask`, `createClinicalResource('ServiceRequest', ...)` |
| 49 Data Kelahiran | `getStatusDataKelahiran` |
| 52 UPD (Unit Pelayanan Darah) | `createBiologicallyDerivedProduct`, `updateBiologicallyDerivedProduct` (distribusi/pemusnahan), `createSupplyRequest`, `createSupplyDelivery`, builder `Specimen`/`ServiceRequest`/`DiagnosticReport`/`Observation` |
| 48 SMPK (versi 7) | builder `Observation` + `createComposition`/`createResource('Composition', ...)`. Setelah diverifikasi Tim Sentral Koder Kemenkes, baca hasilnya dengan `getResource('Observation', $id)` (component `verify-code`, kini ICD-11 `Fhir::ICD11`) dan `getResource('Composition', $id)` (entry Observation UCoD, LOINC `80359-3`). Verifikasi kode, Observation UCoD, dan PATCH Composition dikerjakan Tim Sentral Koder, bukan fasyankes |
| 51 TTE | `createConsent`, `createProvenance`, `createTask`. **Hanya tersedia di Sandbox** (pemberitahuan resmi di Postman: akses production dibatasi) |
| Master Data APIGEE | `getMasterWilayah('provinces', [...], 'v1')`, `getMasterSarana`, `getKfaPriceJkn`, `searchKfaAlkes` |
| Master Data KPTL | `searchKptl($endpoint, $body)`; isi `Constant::$kptlUrl` dulu (host tidak tercantum di Postman publik) |
| 01 Mencari Pasien & Nakes | `getPatientById`, `searchPatient`, `getPractitionerById`, `searchPractitioner` |

Tidak dicakup library: request `{{webhook_url}}` (contoh payload yang *diterima* server fasyankes), `{{privateHost}}` (DICOM Router lokal), SSRME memakai v2 `ssrme/v2/ntl` (collection "SATUSEHAT RME"): `createSsrmeLink` (shl) dan `createSsrmeConsentLink` (chl, bila shl menjawab `CONSENT_REQUIRED`); `ssrme/v1/hf/shl` lama sudah tidak aktif.

## Pencegahan kirim ganda
`POST` resource FHIR (create resource, `sendBundle`) dijaga otomatis lewat Laravel Cache:
* **Tindakan, obat & permintaan lab / radiologi** (Procedure, MedicationRequest, MedicationDispense, MedicationAdministration,
  ServiceRequest): data dianggap sama bila **kejadiannya** sama: pasien + kunjungan + kode tindakan / pemeriksaan / obat (+ resep asal untuk penyerahan obat) + **tanggal & jam**.
  Obat yang ditulis di dalam kiriman (`contained`, referensi `#...`) dibandingkan dari kode KFA-nya, atau komposisi + dosis untuk racikan tanpa kode.
  Field lain (nama, catatan, aturan pakai, jam selesai) tidak menentukan. Diingat 7 hari (`HttpRequest::$jedaDuplikatKejadian`).
* Resource lain: body yang sama (fullUrl `urn:uuid` Bundle dan `Composition.date` otomatis diabaikan) yang **berhasil**
  tersimpan dalam 10 menit terakhir tidak dikirim ulang.
* Data yang ditahan tetap mengembalikan `status => true` dengan ID data sebelumnya, ditambah `'duplikat' => true` dan
  `message` "... yang sama sudah pernah dikirim; data tidak dikirim ulang dan ID sebelumnya yang dikembalikan."
* Kiriman identik yang masih berjalan (klik dua kali, dua worker queue) ditolak: `['status' => false, 'duplikat' => true, 'message' => 'Data yang sama sedang dikirim ...']`.
* Kiriman yang gagal tidak dicatat, jadi bisa langsung dikirim ulang. Timeout pada POST/PUT diberi peringatan bahwa data mungkin sudah tersimpan.
* Atur jeda: `HttpRequest::$jedaDuplikat = 600;` (detik, `0` = nonaktif). Butuh cache driver bersama (redis/database/file) agar berlaku lintas proses.
* Setelah `enteredInError($type, $id)` berhasil, penjaga untuk resource tersebut dilepas, sehingga data perbaikan yang isinya sama boleh dikirim lagi.
  Untuk resource yang dikirim lewat Bundle, penjaga Bundle **tidak** dilepas (kirim ulang Bundle yang sama akan menggandakan Encounter & entry lain);
  kirim data perbaikannya sebagai resource tunggal atau Bundle baru yang hanya berisi entry pengganti.
* Hook `HttpRequest::$sebelumPost` / `$setelahPost` tetap tersedia untuk pengecekan dari database SIM sendiri.

**Tanggal & jam wajib untuk tindakan, obat, permintaan lab / radiologi, observasi, dan laporan hasil (DiagnosticReport).** Tanpa tanggal + jam (atau hanya tanggal), data ditolak sebelum dikirim:
`"Waktu tindakan wajib diisi lengkap dengan tanggal dan jam (contoh: 2026-12-03 14:00:00) ..."`. Berlaku di semua jalur:
method lama, builder generik (`'datetime'`), `createResource`/`updateResource` mentah, dan setiap entry `sendBundle`.
Format diterima: `2026-12-03 14:00`, `2026-12-03 14:00:00`, `2026-12-03T14:00:00+07:00`.
```php
SS::createProcedure($encounter, '93.94', 'Nebulisasi', '2026-12-03 14:00:00', '2026-12-03 14:15:00');     // mulai (wajib), selesai
SS::createMedicationRequest($encounter, $obat, $noRawat, '3x1', 'inpatient', '2026-12-03 18:00:00');      // waktu resep (wajib)
SS::createMedicationDispense($encounter, $apoteker, $noRawat, $resep, '2026-12-03 19:00:00', '2026-12-03 18:45:00'); // diserahkan (wajib), disiapkan
SS::createMedicationAdministration($encounter, ['datetime' => '2026-12-03 20:00:00', ...]);              // pemberian obat (wajib)
SS::createClinicalResource('Procedure', $encounter, ['datetime' => '2026-12-03 14:00:00', ...], $dokter); // builder generik
SS::createServiceRequest($noPermintaan, $encounter, '58410-2', 'Darah lengkap', 'DL', '2026-12-03 06:00:00');            // lab (wajib)
SS::createServiceRequestRadiologi($noPermintaan, $encounter, '24627-2', 'Thorax', 'Foto thorax', $acsn, '2026-12-03 09:00:00'); // radiologi (wajib)
SS::createObservation($encounter, $perawat, 'heart_rate', 80, '2026-12-03 08:00:00');                  // TTV (wajib)
SS::createObservationLab($noPermintaan, $encounter, $analis, '718-7', 'Hb', $sr, $spesimen, '12',
    '2026-12-03 07:00:00', '2026-12-03 10:00:00');                                                    // pemeriksaan, hasil keluar (wajib)
SS::createDiagnosticReportLab($noPermintaan, $encounter, $dokter, '58410-2', 'Darah lengkap', $sr, $spesimen, $obs, 'Normal',
    '2026-12-03 07:00:00', '2026-12-03 10:00:00');                                                    // pemeriksaan, hasil keluar (wajib)
SS::createDiagnosticReportRadiologi($noPermintaan, $encounter, $dokter, '24627-2', 'Thorax', $sr, $obs, 'Normal',
    '2026-12-03 09:00:00', '2026-12-03 11:00:00', $imagingStudy);                                      // pemeriksaan, hasil keluar (wajib)
```
Waktu permintaan lab / radiologi dipakai untuk `authoredOn` dan `occurrenceDateTime`. Aturan ini berlaku untuk semua ServiceRequest,
termasuk rujukan dan rencana kontrol.
Untuk observasi dipakai `effectiveDateTime` (atau `effectivePeriod.start`, mis. data stok obat), kecuali hasil lab / radiologi
(Observation kategori `laboratory` / `imaging`) yang memakai **jam hasil keluar** (`issued`) seperti DiagnosticReport.
TTV, lab & radiologi: kode sama + spesimen / janin (`focus`) / lokasi tubuh sama + tanggal & jam sama = duplikat, walau nilainya berbeda.
Observasi lain (pemeriksaan fisik, survei, SMPK, atau tanpa kategori): isi (`value[x]`, `component`, `code.text`) ikut dibandingkan, karena satu kode
umum dipakai untuk beberapa temuan pada jam yang sama (penyebab kematian a/b/c/d, "bintil sakit" & "nyeri perut").
Nilai yang salah ketik diperbaiki dengan `updateObservation` / `updateResource` / `enteredInError`, bukan dikirim ulang.
Hasil lab / radiologi (Observation `laboratory` / `imaging` dan DiagnosticReport) memakai **jam hasil keluar** (`issued`, parameter `$issuedDateTime`), bukan jam pemeriksaan:
kode sama + spesimen sama + jam hasil keluar sama = duplikat, walau kesimpulannya berbeda. `$issuedDateTime` tidak lagi
otomatis diisi dari jam pemeriksaan.
Nebulisasi / darah lengkap hari ke-1, ke-2, ke-3 (jam berbeda) = 3 data. Tindakan / pemeriksaan yang sama, tanggal & jam sama = duplikat.

**Diagnosa (Condition) ketat: satu kunjungan tidak boleh punya kode diagnosa yang sama dua kali**, berapa pun jam dan kategorinya
(diagnosa kunjungan, riwayat, keluhan). Satu-satunya pengecualian: kedua diagnosa mengisi kode `bodySite` yang berbeda
(mis. katarak mata kiri & mata kanan), dikirim lewat `createClinicalResource('Condition', ...)`. Tidak ada parameter waktu; `recordedDate` diisi jam masuk kunjungan.
```php
$r = SS::createCondition($encounter, 'A91', 'Dengue haemorrhagic fever');
// kode sama di kunjungan yang sama: ['status' => true, 'duplikat' => true, 'data' => ['ihs_number' => ID lama, ...],
//   'message' => 'Diagnosa A91 sudah ada di kunjungan ini (ID ...). Satu kunjungan tidak boleh ...']
```
* Dicek dua lapis: cache (`HttpRequest::$jedaDuplikatDiagnosa`, default 90 hari) dan langsung ke Satu Sehat
  (`GET Condition?encounter=`), sehingga diagnosa yang dikirim dari komputer lain atau sebelum cache dibersihkan ikut terdeteksi.
* Pengecekan ke Satu Sehat gagal (jaringan / server) = diagnosa **tidak dikirim** dan pesan meminta coba lagi.
* `updateCondition` / `updateResource` ke kode yang sudah dipakai diagnosa lain di kunjungan itu ditolak.
  Setelah kode diagnosa diganti lewat update, kode lama boleh dipakai lagi.
* Diagnosa yang sudah `enteredInError` tidak dihitung.
* `sendBundle`: kode sama dua kali untuk kunjungan yang sama, atau sudah ada di Satu Sehat, membuat Bundle ditolak sebelum dikirim.
* Berlaku di `createCondition`, builder generik, `createResource` mentah, dan `sendBundle`.

## Membatalkan data salah input
Satu Sehat tidak menyediakan DELETE untuk data klinis. Data yang salah input dibatalkan dengan status `entered-in-error`:
```php
SS::enteredInError('Observation', $ihsObservation, 'Salah pasien, seharusnya pasien lain');
// ['status' => true, 'message' => 'Hasil pemeriksaan / observasi (Observation) dengan ID ... berhasil dibatalkan (entered-in-error).', 'data' => [...]]
```
* Data dicek dulu (GET): data yang tidak ada atau sudah dibatalkan mendapat pesan jelas, tanpa PATCH.
* Condition & AllergyIntolerance memakai `verificationStatus`, Goal memakai `lifecycleStatus`, resource lain `status`.
* `$alasan` (opsional) disimpan sebagai catatan `note` (ditambahkan, catatan lama tidak ditimpa) dengan waktu pembatalan.
  Resource tanpa kolom `note` (mis. Encounter, Composition, DiagnosticReport, EpisodeOfCare, Klaim) tetap dibatalkan,
  dan hasilnya berisi `'peringatan'` agar alasan disimpan di SIM.
* Data master (Patient, Practitioner, Organization, Location, dll.) tidak bisa di-entered-in-error; pesan menjelaskan cara menonaktifkannya.
* Penjaga kirim ganda untuk data tersebut dilepas (kecuali data dari Bundle, lihat *Pencegahan kirim ganda*), sehingga data perbaikan bisa langsung dikirim.
* Jenis resource & ID divalidasi (huruf, angka, `-`, `.`; maks. 64 karakter) sebelum request, juga di `getResource`/`updateResource`/`patchResource`.

## Pesan error
Semua method mengembalikan error dalam bahasa Indonesia yang bisa dipahami petugas non-IT, ditambah rincian per bagian:
```php
[
  'status'  => false,
  'message' => 'Hasil pemeriksaan / observasi (Observation) gagal diproses: Pasien (subject) merujuk data yang tidak ditemukan di Satu Sehat. Pastikan ID / nomor IHS ...',
  'detail'  => [[
      'bagian'     => 'pasien (subject)',                       // bagian data yang bermasalah
      'penjelasan' => 'Pasien (subject) merujuk data yang ...', // bahasa awam
      'teknis'     => 'value: reference_not_found [Observation.subject]' // teks asli Satu Sehat untuk developer
  ]]
]
```
* Nama resource & field diterjemahkan (`JsonResponse\ErrorText`), termasuk arti khusus per resource (mis. `Condition.code` = kode diagnosis ICD-10, `Medication.code` = kode obat KFA).
* Pesan Satu Sehat yang dikenali: field wajib kosong, teks kosong, sistem kode salah, data duplikat, pasien sudah terdaftar,
  data Dukcapil tidak sesuai (alamat/RT/RW/jenis kelamin), NIK / NIK ibu tidak ditemukan, batas 60 hari pendaftaran bayi,
  rujukan tidak ditemukan, format tanggal salah, kode tidak dikenal, aturan bisnis / hak akses, OPTOUT, token & Client ID, kuota.
  Teks yang belum dikenali tetap ditampilkan apa adanya.
* Gangguan koneksi (DNS, firewall, timeout, SSL) dan halaman error server (HTTP 401/403/404/429/5xx) dijelaskan beserta langkah yang perlu dilakukan;
  untuk pengiriman data yang timeout / 5xx diberi peringatan bahwa data mungkin sudah tersimpan.

## Tabel database (`database-core/satusehat_tables.sql`)
MySQL / MariaDB, aman dijalankan berulang (`CREATE TABLE IF NOT EXISTS`):

| Tabel | Kegunaan |
|-------|----------|
| `cache`, `cache_locks` | Wajib bila `CACHE_DRIVER=database`: token & penjaga kirim ganda berlaku lintas proses/worker |
| `satusehat_kirim_log` | Log setiap POST (isi lewat `HttpRequest::$setelahPost`); bisa jadi penjaga kirim ganda permanen lewat `$sebelumPost` |
| `satusehat_resource` | Peta data SIM -> ID Satu Sehat; `UNIQUE (sumber_tabel, sumber_id, resource_type)` menolak data SIM yang sama dikirim dua kali |
| `satusehat_pembatalan` | Riwayat `enteredInError` + alasan (untuk resource yang tidak punya kolom catatan) |

```php
// AppServiceProvider::boot()
use Illuminate\Support\Facades\DB;
use syahrulzzadie\SatuSehat\Utilitys\HttpRequest;

HttpRequest::$setelahPost = function ($url, $body, $hasil) {
    $res = json_decode($hasil['response'] ?? '', true);
    DB::table('satusehat_kirim_log')->insert([
        'url' => $url, 'resource_type' => json_decode($body, true)['resourceType'] ?? null,
        'body_hash' => md5($body), 'request_body' => $body,
        'http_code' => $hasil['http_code'] ?? null,
        'berhasil' => !empty($hasil['status']) && ($hasil['http_code'] ?? 0) < 300,
        'ihs_number' => $res['id'] ?? null, 'pesan' => $hasil['message'] ?? null,
        'response_body' => $hasil['response'] ?? null, 'petugas' => optional(auth()->user())->name,
    ]);
};
// penjaga permanen: body persis sama yang pernah berhasil tidak dikirim lagi
HttpRequest::$sebelumPost = function ($url, $body) {
    return DB::table('satusehat_kirim_log')->where('body_hash', md5($body))->where('berhasil', 1)
        ->value('response_body');
};
```
Kiriman yang ditahan penjaga cache (10 menit) tidak memanggil `$setelahPost`, jadi tidak tercatat dua kali di log.

## Perubahan perilaku (mengikuti Postman)
* **Wajib waktu (memengaruhi kode lama):** `createProcedure`/`updateProcedure` (`$waktuMulai`), `createMedicationRequest`/`updateMedicationRequest`
  (`$waktuResep`), `createMedicationDispense`/`updateMedicationDispense` (`$waktuDiserahkan`), `createServiceRequest`/`createServiceRequestRadiologi`
  dan versi update-nya (`$waktuPermintaan`), `createObservation`/`updateObservation`/
  `createObservationLab`/`updateObservationLab`/`createObservationRadiologi` (`$effectiveDateTime` dan `$issuedDateTime`),
  `createDiagnosticReportLab`/`createDiagnosticReportRadiologi` dan versi update-nya (`$issuedDateTime`), serta builder Procedure /
  MedicationAdministration / ServiceRequest / Observation / DiagnosticReport
  kini menolak data tanpa tanggal & jam. Sebelumnya waktu diisi otomatis dari jam masuk kunjungan atau jam saat kirim.
* `createEncounter` kini `statusHistory` = `[arrived]` saja (sebelumnya langsung berisi `finished`), `period.end` tidak dikirim, `location.period` ikut dikirim.
* `updateEncounterCondition` mengirim riwayat `arrived -> in-progress -> finished` beserta `length` (menit).
* `cancelEncounter` mengirim riwayat `arrived -> cancelled`.
* `createCondition` menambah `onsetDateTime` & `recordedDate` (jam masuk kunjungan).
* **Diagnosa ketat (memengaruhi kode lama):** kode diagnosa yang sama dalam satu kunjungan tidak dikirim lagi; ID yang sudah ada dikembalikan
  dengan `duplikat => true`. Setiap pengiriman diagnosa menambah satu `GET Condition?encounter=` ke Satu Sehat.
* `createProcedure` memakai kategori `http://terminology.kemkes.go.id|TK000028` (sebelumnya SNOMED 103693007).
* `deleteDataKelahiran` dihapus (endpoint DELETE sudah tidak ada di Postman 49 Data Kelahiran).
* Field pilihan tanggal (`effective[x]`, `occurrence[x]`, `performed[x]`) tidak diisi default bila `$data` sudah memakai varian lain (mis. `effectivePeriod`).
* `createMedication` menambah `meta.profile`; `createMedicationDispense` menambah `whenPrepared` & `whenHandedOver`.
