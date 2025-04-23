<?php

namespace App\Http\Controllers\API\OneHealth\Deployment;

use App\Http\Controllers\API\BaseController;
use App\Http\Controllers\Controller;
use App\Models\Master\CodeSystem\Patient\IdentifierUse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class PatientController extends BaseController
{
    //
    public $url;

    public function __construct()
    {
        $this->url = config('app.one_health.url'). '/fhir-r4/v1';
    }

    public function createPatient(Request $request)
    {
        // dd(json_decode($request->identifier_uses));
        $data = $request->all();

        $rules = [
            'identifier_uses'         => ['required', 'array'],
            'identifier_uses.*.use'   => ['required', Rule::exists('identifier_uses', 'code')],
            'identifier_uses.*.value' => ['required'],

            'name'         => ['required'],
            'gender'       => ['required', Rule::exists('administrative_genders', 'code')],
            'birthDate'    => ['required', 'date'],
            'deceasedDate' => ['nullable', 'date'],

            'addresses'                         => ['required', 'array'],
            'addresses.*.use'                   => ['required', Rule::exists('address_uses', 'code')],
            'addresses.*.city'                  => ['required'],
            'addresses.*.postalCode'            => ['required'],
            'addresses.*.extension'             => ['required'],
            'addresses.*.extension.*.extension' => ['required', 'array'],

            'maritalStatus' => ['required', Rule::exists('marital_statuses', 'display')],

            'contacts'               => ['required', 'array'],
            'contacts.*.code'        => ['required', Rule::exists('contact_relationships', 'code')],
            'contacts.*.name.use'    => ['required', Rule::exists('identifier_uses', 'code')],
            'contacts.*.name.system' => ['required', Rule::exists('contact_point_systems', 'code')],
        ];

        if ($request->has('identifier_uses') && is_string($request->identifier_uses)) {
            $data['identifier_uses'] = json_decode($request->identifier_uses, true);
        }

        if ($request->has('addresses') && is_string($request->addresses)) {
            $data['addresses'] = json_decode($request->addresses, true);
        }

        if ($request->has('contacts') && is_string($request->contacts)) {
            $data['contacts'] = json_decode($request->contacts, true);
        }

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return $this->sendError('Input tidak sesuai dengan ketentuan.', $validator->errors(), 400);
        }
    }

    public function createdByNIK()
    {
        $request = [
            'resourceType' => 'Patient',
            'meta' => [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/Patient'
                ]
            ],
            'identifier' => [
                [
                    'use'    => 'official',
                    'system' => 'https://fhir.kemkes.go.id/id/nik',
                    'value'  => '3212121007331111',
                ]
            ],
            'active' => true,
            'name'   => [
                [
                    'use'  => 'official',
                    'text' => 'DUNSTAN GAGG',
                ]
            ],
            'gender'          => 'male',
            'birthDate'       => "1999-11-26",
            'deceasedBoolean' => false,
            'address' => [
                [
                    'use'  => 'home',
                    'line' => [
                        'Gd. Prof. Dr. Sujudi Lt.5, Jl. H.R. Rasuna Said Blok X5 Kav. 4-9 Kuningan'
                    ],
                    'city'       => 'Jakarta',
                    'postalCode' => '12950',
                    'country'    => 'ID',
                    'extention'  => [
                        [
                            'url'       => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
                            'extension' => [
                                [
                                    'url'       => 'province',
                                    'valueCode' => '32',
                                ],
                                [
                                    'url'       => 'city',
                                    'valueCode' => '3212',
                                ],
                                [
                                    'url'       => 'district',
                                    'valueCode' => '321212',
                                ],
                                [
                                    'url'       => 'village',
                                    'valueCode' => '3212122013',
                                ],
                                [
                                    'url'       => 'rw',
                                    'valueCode' => '4',
                                ],
                                [
                                    'url'       => 'rt',
                                    'valueCode' => '50',
                                ],
                            ]
                        ]
                    ]
                ]
            ],
            'maritalStatus' => [
                'coding' => [
                    [
                        'system'  => 'http://terminology.hl7.org/CodeSystem/v3-MaritalStatus',
                        'code'    => 'U',
                        'display' => 'Unmarried'
                    ]
                ],
                'text' => 'Unmarried'
            ],
            'multipleBirthInteger' => 0,
            'contact' => [
                [
                    'relationship' => [
                        [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/v2-0131',
                                    'code'   => 'c'
                                ]
                            ]
                        ]
                    ],
                    'name' => [
                        'use'  => 'official',
                        'text' => 'HESTA BAYBUTT',
                    ],
                    'telecom' => [
                        [
                            'system' => 'phone',
                            'value'  => '0690383372',
                            'use'    => 'mobile'
                        ]
                    ]
                ]
            ],
            'communication' => [
                [
                    'language' => [
                        'coding' => [
                            [
                                'system'  => 'urn:ietf:bcp:47',
                                'code'    => 'id-ID',
                                'display' => 'Indonesian'
                            ]
                        ],
                        'text' => 'Indonesian'
                    ],
                    'preferred' => true
                ]
            ]
        ];

        try {

            $access_token = Cache::get('accessToken');
            $response = Http::withToken(isset($access_token['access_token']) ? $access_token['access_token'] : '')->post($this->url .'/Patients', $request);


        } catch (Exception | Throwable $th) {
            $error = array(
                'error_message' => $th->getMessage()
            );
            Log::error("Ada kesalahan saat Created By NIK", $error);
            return $this->sendError("Ada kesalahan saat Created By NIK", $error, 500);
        }
    }
}
