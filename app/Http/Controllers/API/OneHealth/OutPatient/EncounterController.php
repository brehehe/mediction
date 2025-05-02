<?php

namespace App\Http\Controllers\API\OneHealth\OutPatient;

use App\Http\Controllers\API\BaseController;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\System\OutPatient\EncounterService as OneHealth_EncounterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EncounterController extends BaseController
{
    //
    public $url, $oneHealthEncounterService, $systemPatientService;

    public function __construct()
    {
        $this->url = config('app.one_health.url'). '/fhir-r4/v1';
        $this->oneHealthEncounterService = new OneHealth_EncounterService();
        // $this->systemPatientService = new System_PatientService();
    }

    public function createEncounter(Request $request)
    {
        $body = $request->all();

        $rules = [
            'user_id' => ['required'],

            // 'identifier_uses'         => ['required', 'array'],
            // 'identifier_uses.*.use'   => ['required', Rule::exists('identifier_uses', 'code')],
            // 'identifier_uses.*.value' => ['required'],

            // 'name'          => ['required'],
            // 'email'         => ['nullable'],
            // 'gender'        => ['required', Rule::exists('administrative_genders', 'code')],
            // 'birth_date'    => ['required', 'date'],
            // 'deceased_date' => ['nullable', 'date'],
            // 'blood_group'   => ['nullable'],

            // 'addresses'               => ['required', 'array'],
            // 'addresses.*.use'         => ['required', Rule::exists('address_uses', 'code')],
            // 'addresses.*.city'        => ['required'],
            // 'addresses.*.postal_code' => ['required'],
            // 'addresses.*.extension'   => ['required', 'array'],

            // 'marital_status' => ['required', Rule::exists('marital_statuses', 'display')],

            // 'contacts'                    => ['required', 'array'],
            // 'contacts.*.code'             => ['required', Rule::exists('contact_relationships', 'code')],
            // 'contacts.*.name.use'         => ['required', Rule::exists('identifier_uses', 'code')],
            // 'contacts.*.telecom.*.system' => ['required', Rule::exists('contact_point_systems', 'code')],
            // 'contacts.*.telecom.*.use'    => ['required', Rule::exists('contact_point_uses', 'code')],
        ];

        $validator = Validator::make($body, $rules);

        if ($validator->fails()) {
            return $this->sendError("Input tidak sesuai dengan ketentuan.". json_encode($body) , $validator->errors(), 400);
        }

        $user = User::find($body['user_id']);

        if (!$user) {
            return $this->sendError("Data Pasien $this->notfound_msg, id Patient : ". $body['user_id']);
        }

        

        $request_body = [
            "resourceType" => "Encounter",
            "identifier"   => [
                [
                    "system" => "http://sys-ids.kemkes.go.id/encounter/{{Org_id}}",
                    "value"  => "{{Registration_ID}}"
                ]
            ],
            "status" => "arrived",
            "class" => [
                [
                    "system"  => "http://terminology.hl7.org/CodeSystem/v3-ActCode",
                    "code"    => "AMB",
                    "display" => "ambulatory"
                ]
            ],
            "subject" => [
                "reference" => "Patient/{{Patient_id}}",
                "display"   => "{{Patient_Name}}"
            ],
            "participant" => [
                [
                    "type" => [
                        [
                            "coding" => [
                                [
                                    "system"  => "http://terminology.hl7.org/CodeSystem/v3-ParticipationType",
                                    "code"    => "ATND",
                                    "display" => "attender"
                                ]
                            ]
                        ]
                    ],
                    "individual" => [
                        "reference" => "Practitioner/{{Practitioner_id}}",
                        "display"   => "{{Practitioner_Name}}"
                    ]
                ]
            ],
            "period" => [
                "start" => "2023-06-04T05:24:47+00:00"
            ],
            "location" => [
                [
                    "location" => [
                        "reference" => "Location/{{Location_Poli}}",
                        "display"   => "{{Location_Poli_Name}}"
                    ],
                    "period" => [
                        "start" => "2023-06-04T05:24:47+00:00"
                    ],
                    "extension" => [
                        [
                            "url"                  => "value",
                            "valueCodeableConcept" => [
                                "coding" => [
                                    [
                                        "system"  => "http://terminology.kemkes.go.id/CodeSystem/locationServiceClass-Outpatient",
                                        "code"    => "reguler",
                                        "display" => "Kelas Reguler"
                                    ]
                                ]
                            ]
                        ],
                        [
                            "url"                  => "upgradeClassIndicator",
                            "valueCodeableConcept" => [
                                "coding" => [
                                    [
                                        "system"  => "http://terminology.kemkes.go.id/CodeSystem/locationUpgradeClass",
                                        "code"    => "kelas-tetap",
                                        "display" => "Kelas Tetap Perawatan"
                                    ]
                                ]
                            ]
                        ],
                    ]
                ]
            ],
            "statusHistory" => [
                [
                    "status" => "arrived",
                    "period" => [
                        "start" => "2023-06-04T05:24:47+00:00"
                    ]
                ]
            ],
            "serviceProvider" => [
                "reference" => "Organization/{{Org_id}}"
            ]
        ];
    }
}
