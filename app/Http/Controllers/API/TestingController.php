<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\UpdateCreateCompany;
use App\Http\Requests\Encounter\UpdateCreateEncounter;
use App\Http\Requests\Location\UpdateCreateLocation;
use App\Http\Requests\Patient\GetPatient;
use App\Http\Requests\Patient\UpdateCreatePatient;
use App\Http\Requests\Practitiont\GetPractitiont;
use App\Models\Company\Company;
use App\Models\Encounter\Encounter;
use App\Models\Location\Location;
use App\Models\Patient\Patient;
use App\Models\Practitiont\Practitioner;
use App\Models\Practitiont\Practitiont;
use App\Services\OneHealth\Encounter\EncounterService as OneHealth_EncounterService;
use App\Services\OneHealth\Location\OneHealthLocationService as OneHealth_OneHealthLocationService;
use App\Services\System\Organizaion\OneHealthOrganizationService as System_OneHealthOrganizationService;
use App\Services\OneHealth\Organizaion\OneHealthOrganizationService as Onehealth_OneHealthOrganizationService;
use App\Services\OneHealth\Patient\PatientService as OneHealth_PatientService;
use App\Services\OneHealth\Practitiont\PractitiontService as OneHealth_PractitiontService;
use App\Services\System\Encounter\EncounterService as System_EncounterService;
use App\Services\System\Patient\PatientService as System_PatientService;
use App\Services\System\Practitiont\PractitiontService as System_PractitiontService;
use App\Traits\Encryption;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class TestingController extends BaseController
{
    use Encryption;

    // Company
    public function postPutCompany(UpdateCreateCompany $request)
    {
        $validatedData = $request->validated();

        // check if id is set
        if (isset($validatedData['id'])) {
            $company = Company::find($validatedData['id']);
            if (!$company) {
                return $this->sendError('Perusahaan tidak ditemukan', [
                    'id' => $validatedData['id']
                ], 404);
            }
        }

        // check if company_id is set
        if (isset($validatedData['company_id'])) {
            $company = Company::find($validatedData['company_id']);
            if (!$company) {
                return $this->sendError('Perusahaan cabang tidak ditemukan', [
                    'company_id' => $validatedData['company_id']
                ], 404);
            }
        }

        // unique company code
        $unique_company_code = Company::where('code', $validatedData['code'])->first();
        if ($unique_company_code && !isset($validatedData['id'])) {
            return $this->sendError('Kode perusahaan sudah tersedia', [
                'code' => $validatedData['code'],
                'id'   => $unique_company_code?->id
            ], 409);
        }

        try {
            DB::beginTransaction();
                $company = Company::updateOrCreate(
                    [
                        'id'         => $validatedData['id'] ?? null,
                    ],
                    [
                        'company_id' => $validatedData['company_id'] ?? null,
                        'code'       => $validatedData['code'] ?? null,
                        'name'       => $validatedData['name'] ?? null,
                        'email'      => $validatedData['email'] ?? null,
                        'phone'      => $validatedData['phone'] ?? null,
                        'website'    => $validatedData['website'] ?? null,

                        'pic_name'     => $validatedData['pic']['name'] ?? null,
                        'pic_position' => $validatedData['pic']['position'] ?? null,
                        'pic_email'    => $validatedData['pic']['email'] ?? null,
                        'pic_phone'    => $validatedData['pic']['phone'] ?? null,
                    ]
                );

                $companyDetail = $company->companyDetail()->updateOrCreate(
                    [
                        'company_id' => $company?->id ?? null,
                    ],
                    [
                        'province_code'     => $validatedData['company_detail']['province']['code'] ?? null,
                        'city_code'         => $validatedData['company_detail']['city']['code'] ?? null,
                        'district_code'     => $validatedData['company_detail']['district']['code'] ?? null,
                        'sub_district_code' => $validatedData['company_detail']['sub_district']['code'] ?? null,
                        'address'           => $validatedData['company_detail']['address'] ?? null,
                        'postal_code'       => $validatedData['company_detail']['postal_code'] ?? null,
                        'country'           => $validatedData['company_detail']['country'] ?? 'ID',
                        'rt'                => $validatedData['company_detail']['rt'] ?? null,
                        'rw'                => $validatedData['company_detail']['rw'] ?? null,
                        'longitude'         => $validatedData['company_detail']['longitude'] ?? null,
                        'latitude'          => $validatedData['company_detail']['latitude'] ?? null,
                        'altitude'          => $validatedData['company_detail']['altitude'] ?? null,
                    ]
                );

                if (!isset($validatedData['company_id'])) {
                    $one_health = $company->oneHealthy()->updateOrCreate(
                        [
                            'company_id' => $company?->id ?? null,
                        ],
                        [
                            'organization_id' => $validatedData['one_health']['organization_id'] ? Crypt::encryptString($validatedData['one_health']['organization_id']) : null,
                            'client_id'       => $validatedData['one_health']['client_id'] ? Crypt::encryptString($validatedData['one_health']['client_id']) : null,
                            'client_secret'   => $validatedData['one_health']['client_secret'] ? Crypt::encryptString($validatedData['one_health']['client_secret']) : null,
                        ]
                    );
                }

                 app(System_OneHealthOrganizationService::class)->updateOrCreateCompany($company);
                 app(Onehealth_OneHealthOrganizationService::class)->postPutOrganization($company?->OHOrganization);

            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat postPutCompany', $error);
            return $this->sendError('Ada Kesalahaan saat postPutCompany', $error, 500);
        }


        try {

        } catch (Exception | Throwable $th) {
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat postPutOrganization', $error);
            return $this->sendError('Ada Kesalahaan saat postPutOrganization', $error, 500);

        }
    }

    public function getCompany(Request $request)
    {
        $company = Company::find($request?->id);

        if (!$company) {
            return $this->sendError('Perusahaan tidak ditemukan', [
                'id' => $request?->id
            ], 404);
        }

        try {
            $response = app(Onehealth_OneHealthOrganizationService::class)->getOrganization($company);
        } catch (Exception | Throwable $th) {
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat getCompany', $error);
            return $this->sendError('Ada Kesalahaan saat getCompany', $error, 500);
        }

        return $this->sendResponse($response, 'Berhasil getCompany');
    }

    // Location
    public function postPutLocation(UpdateCreateLocation $request)
    {
        $validatedData = $request->validated();

        // check if company_id is set
        if (isset($validatedData['company_id'])) {
            $company = Company::find($validatedData['company_id']);
            if (!$company) {
                return $this->sendError('Perusahaan tidak ditemukan', [
                    'company_id' => $validatedData['company_id']
                ], 404);
            }
        }

        // check if location_id is set
        if (isset($validatedData['location_id'])) {
            $location = Location::find($validatedData['location_id']);
            if (!$location) {
                return $this->sendError('Lokasi tidak ditemukan', [
                    'location_id' => $validatedData['location_id']
                ], 404);
            }
        }

        try {
            DB::beginTransaction();
                $location = Location::updateOrCreate(
                    [
                        'id'         => $validatedData['id'] ?? null,
                    ],
                    [
                        'company_id'    => $validatedData['company_id'] ?? null,
                        'location_id'   => $validatedData['location_id'] ?? null,
                        'name'          => $validatedData['name'] ?? null,
                        'description'   => $validatedData['description'] ?? null,
                        'status'        => $validatedData['status'] ?? null,
                        'mode'          => $validatedData['mode'] ?? null,
                        'physical_type' => $validatedData['physical_type'] ?? null,
                    ]
                );

                app(OneHealth_OneHealthLocationService::class)->postPutLocation($location?->OHLocation);
            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat postPutLocation', $error);
            return $this->sendError('Ada Kesalahaan saat postPutLocation', $error, 500);
        }
    }

    // Practitiont
    public function getPractitiont(GetPractitiont $request)
    {
        //check company
        $company = Company::find($request?->company_id);
        if (!$company) {
            return $this->sendError('Perusahaan tidak ditemukan', [
                    'company_id' => $request?->company_id
                ], 404);
        }

        try {
            $response = app(OneHealth_PractitiontService::class)->getPractitiont($request);

            if ($response['success'] != true) throw new Exception($response['message'], 500);

            $data = $response['data']['entry'][0] ?? [];

            app(System_PractitiontService::class)->updateOrCreate($data, $request);

        } catch (Exception | Throwable $th) {
            DB::rollBack();
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat getPractitiont', $error);
            return $this->sendError('Ada Kesalahaan saat getPractitiont', $error, 500);
        }

        return $this->sendResponse('Succeessfully getPractitiont', $response['data']);
    }

    // Patient
    public function postPutPatient(UpdateCreatePatient $request)
    {
        $validatedData = $request->validated();

        // check if id is set
        if (isset($validatedData['id'])) {
            $patient = Patient::find($validatedData['id']);
            if (!$patient) {
                return $this->sendError('Data pasien tidak ditemukan', [
                    'id' => $validatedData['id']
                ], 404);
            }
        }

        // check if company_id is set
        if (isset($validatedData['company_id'])) {
            $company = Company::find($validatedData['company_id']);
            if (!$company) {
                return $this->sendError('Perusahaan tidak ditemukan', [
                    'company_id' => $validatedData['company_id']
                ], 404);
            }
        }

        try {
            $patient = app(System_PatientService::class)->updateOrCreatePatient($validatedData);
            if (!$patient) {
                return $this->sendError("Data pasien terkait kosong", $patient);
            }

            $OHPatient = app(System_PatientService::class)->updateOrCreateOHPatient($patient);
            if (!$OHPatient) {
                return Log::error('Ada kesalahaan pada PatientService->updateOrCreateOHPatient');
            }

            app(OneHealth_PatientService::class)->postPatient($OHPatient, $company?->OHOrganization);
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat postPutPatient', $error);
            return $this->sendError('Ada Kesalahaan saat postPutPatient', $error, 500);
        }
    }

    public function getpatient(GetPatient $request)
    {
        $validatedData = $request->validated();

        // check if company_id is set
        if (isset($validatedData['company_id'])) {
            $company = Company::find($validatedData['company_id']);
            if (!$company) {
                return $this->sendError('Perusahaan tidak ditemukan', [
                    'company_id' => $validatedData['company_id']
                ], 404);
            }
        }

        //get patient by identity card
        $get_patient = Patient::findByIdentityCard($validatedData['nik']);

        try {
            $response = app(OneHealth_PatientService::class)->getPatient($validatedData, $company);

            if ($response['success'] != true) throw new Exception($response['message'], 500);

            $data = $response['data']['entry'][0] ?? null;

            $body = [
                "id"                 => $get_patient?->id ?? null,
                "company_id"         => $company?->id,
                "id_patient"         => $data['resource']['id'] ?? null,
                "name"               => $validatedData['name'] ?? $data['resource']['name'][0]['text'],
                "email"              => null,
                "gender"             => null,
                "birth_date"         => null,
                "deceased_date"      => null,
                "identity_card"      => $validatedData['nik'],
                "passport_number"    => null,
                "family_card_number" => null,
                "marital_status"     => null,
                "status"             => isset($data['resource']['active']) && $data['resource']['active'] == true ? 'active' : 'non-active',
                "patient_detail"     => [
                    "province" => [
                        "code" => null
                    ],
                    "city" => [
                        "code" => null
                    ],
                    "district" => [
                        "code" => null
                    ],
                    "sub_district" => [
                        "code" => null
                    ],
                    "address"     => null,
                    "postal_code" => null,
                    "country"     => "ID",
                    "rt"          => null,
                    "rw"          => null,
                    "longitude"   => null,
                    "latitude"    => null,
                    "altitude"    => null
                ],
                "contact_relationship" => [
                    "name"  => null,
                    "code"  => null,
                    "phone" => null,
                    "email" => null
                ]
            ];

            $patient = app(System_PatientService::class)->updateOrCreatePatient($body);
            if (!$patient) {
                return $this->sendError("Data pasien terkait kosong", $patient);
            }

            $OHPatient = app(System_PatientService::class)->updateOrCreateOHPatient($patient, $body);
            if (!$OHPatient) {
                return Log::error('Ada kesalahaan pada PatientService->updateOrCreateOHPatient');
            }

        } catch (Exception | Throwable $th) {
           DB::rollBack();
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat getPatient', $error);
            return $this->sendError('Ada Kesalahaan saat getPatient', $error, 500);
        }
    }

    //Encounter
    public function postPutEncounter(UpdateCreateEncounter $request)
    {
        // check encounter
        $encounter = Encounter::find($request?->id);
        if ($request?->id && !$encounter) {
            return $this->sendError('Data kunjungan tidak ditemukan', [
                    'encounter_id' => $request?->encounter_id
                ], 404);
        }

        // check company
        $company = Company::find($request?->company_id);
        if (!$request?->company_id || !$company) {
            return $this->sendError('Data perusahaan tidak ditemukan', [
                    'company_id' => $request?->company_id
                ], 404);
        }

        // check location
        $location = Location::find($request?->location_id);
        if (!$request?->location_id || !$location) {
            return $this->sendError('Data lokasi perusahaan tidak ditemukan', [
                    'location_id' => $request?->location_id
                ], 404);
        }

        // check practiont
        $practitiont = Practitioner::find($request?->practitioner_id);
        if (!$request?->practitioner_id || !$practitiont) {
            return $this->sendError('Data praktisi tidak ditemukan', [
                    'practitiont_id' => $request?->practitioner_id
                ], 404);
        }

        // check patient
        $patient = Patient::find($request?->patient_id);
        if (!$request?->patient_id || !$patient) {
            return $this->sendError('Data pasien tidak ditemukan', [
                    'patient_id' => $request?->patient_id
                ], 404);
        }

        try {
            DB::beginTransaction();

                $encounter = app(System_EncounterService::class)->updateOrCreateEncounter($request);
                if (!$encounter) {
                    return $this->sendError("Data kunjungan pasien terkait kosong", $encounter);
                }

                $OHEncounter = app(System_EncounterService::class)->updateOrCreateOHEncounter($encounter);
                if (!$OHEncounter) {
                    return $this->sendError("Ada kesalahan saat System/EncounterService/updateOrCreateOHEncounter", $OHEncounter);
                }

                app(OneHealth_EncounterService::class)->postPutEncounter($OHEncounter);

            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat postPutEncounter', $error);
            return $this->sendError('Ada Kesalahaan saat postPutEncounter', $error, 500);
        }
    }
}
