<?php

namespace App\Services\OneHealth\Deployment;

use App\Http\Controllers\API\OneHealth\Auth\AuthController;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;
use App\Models\Master\CodeSystem\Patient\MaritalStatus;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class PatientService
{
    public $url;

    public function __construct()
    {
        $this->url = config('app.one_health.url'). '/fhir-r4/v1';
    }

    public function createByNik($user)
    {
        try {
            $identifier_data = $address_data = $contact_data = array();

            $identifiers = $user?->patient?->identifiers;
            // dd($user?->patient);
            foreach ($identifiers as $key => $identifier) {
                $identifier_data[] = array(
                    'use' => $identifier?->use,
                    'system' => 'https://fhir.kemkes.go.id/id/'.$identifier?->system,
                    'value' => Crypt::decryptString($identifier?->value),
                );
            }

            $addresses = $user?->patient?->addresses;

            foreach ($addresses as $key => $address) {
                $address_data[] = array(
                    'use' => $address?->use,
                    'line' => [$address?->line],
                    'city' => $address?->city,
                    'postalCode' => $address?->postal_code,
                    'country' => $address?->country,
                    'extension' => array(
                        array(
                            'url'       => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
                            'extension' => [
                                [
                                    'url'       => 'province',
                                    'valueCode' => $address?->province_code,
                                ],
                                [
                                    'url'       => 'city',
                                    'valueCode' => $address?->city_code,
                                ],
                                [
                                    'url'       => 'district',
                                    'valueCode' => $address?->district_code,
                                ],
                                [
                                    'url'       => 'village',
                                    'valueCode' => $address?->sub_district_code,
                                ],
                                [
                                    'url'       => 'rt',
                                    'valueCode' => $address?->rt,
                                ],
                                [
                                    'url'       => 'rw',
                                    'valueCode' => $address?->rw,
                                ],
                            ]
                        )
                    ),
                );
            }

            $relationship_contacts = $user?->patient?->relationshipContacts;

            foreach ($relationship_contacts as $key => $relationship_contact) {
                $telecoms = array();
                foreach ($relationship_contact?->contacts as $key => $telecom) {
                    $telecoms[] = array(
                        'system' => $telecom?->system,
                        'value' => $telecom?->value,
                        'use' => $telecom?->use,
                    );
                }
                $contact_data[] = array(
                    'relationship' => [
                        [
                            'coding' => [
                                [
                                    'system' => 'http://terminology.hl7.org/CodeSystem/v2-0131',
                                    'code'   => $relationship_contact?->code
                                ]
                            ]
                        ]
                    ],
                    'name' => [
                        'use'  => $relationship_contact?->name_use,
                        'text' => Str::upper($relationship_contact?->name_text),
                    ],
                    'telecom' => [
                        [
                            'system' => 'phone',
                            'value'  => '0690383372',
                            'use'    => 'mobile'
                        ]
                    ]
                );
            }

            $request = [
                'resourceType' => 'Patient',
                'meta' => [
                    'profile' => [
                        'https://fhir.kemkes.go.id/r4/StructureDefinition/Patient'
                    ]
                ],
                'identifier' => $identifier_data,
                'active' => true,
                'name' => [
                    [
                        'use'  => 'official',
                        'text' => Str::upper($user?->name),
                    ]
                ],
                'gender' => $user?->patient?->administrative_gender,
                'birthDate'       => $user?->patient?->birth_date?->toDateString(),
                'deceasedBoolean' => $user?->patient?->deceased_date ? true : false,
                'deceasedDateTime' => $user?->patient?->deceased_date?->toDateString() ?? null,
                'address' => $address_data,
                'maritalStatus' => [
                    'coding' => [
                        'system'  => 'http://terminology.hl7.org/CodeSystem/v3-MaritalStatus',
                        'code'    => MaritalStatus::where('display', $user?->patient?->marital_status)->first()?->code,
                        'display' => $user?->patient?->marital_status
                    ],
                    'text' => $user?->patient?->marital_status
                ],
                'multipleBirthInteger' => 0,
                'contact' => $contact_data,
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

            $access_token = Cache::get('accessToken');

            $response = Http::withToken(isset($access_token['access_token']) ? $access_token['access_token'] : '')
                // ->withOptions(['verify' => false])
                ->post($this->url .'/Patient', json_encode($request));

            if ($response->unauthorized() || empty(Cache::get('accessToken'))) {
                (new AuthController)->accessToken();

                $access_token = Cache::get('accessToken');
                $response = Http::withToken(isset($access_token['access_token']) ? $access_token['access_token'] : '')
                    // ->withOptions(['verify' => false])
                    ->post($this->url .'/Patient', json_encode($request));
            }

            if ($response->failed()) {
                throw new Exception(json_encode($response->json()), 500);
            }

        } catch (Exception | Throwable $th) {
            throw new \Exception(json_encode([
                'error_message' => $th->getMessage(),
                'file'          => $th->getFile(),
                'line'          => $th->getLine(),
            ]));
        }
    }

    // public function createdByNIK()
    // {
    //     $request = [
    //         'resourceType' => 'Patient',
    //         'meta' => [
    //             'profile' => [
    //                 'https://fhir.kemkes.go.id/r4/StructureDefinition/Patient'
    //             ]
    //         ],
    //         'identifier' => [
    //             [
    //                 'use'    => 'official',
    //                 'system' => 'https://fhir.kemkes.go.id/id/nik',
    //                 'value'  => '3212121007331111',
    //             ]
    //         ],
    //         'active' => true,
    //         'name'   => [
    //             [
    //                 'use'  => 'official',
    //                 'text' => 'DUNSTAN GAGG',
    //             ]
    //         ],
    //         'gender'          => 'male',
    //         'birthDate'       => "1999-11-26",
    //         'deceasedBoolean' => false,
    //         'address' => [
    //             [
    //                 'use'  => 'home',
    //                 'line' => [
    //                     'Gd. Prof. Dr. Sujudi Lt.5, Jl. H.R. Rasuna Said Blok X5 Kav. 4-9 Kuningan'
    //                 ],
    //                 'city'       => 'Jakarta',
    //                 'postalCode' => '12950',
    //                 'country'    => 'ID',
    //                 'extention'  => [
    //                     [
    //                         'url'       => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
    //                         'extension' => [
    //                             [
    //                                 'url'       => 'province',
    //                                 'valueCode' => '32',
    //                             ],
    //                             [
    //                                 'url'       => 'city',
    //                                 'valueCode' => '3212',
    //                             ],
    //                             [
    //                                 'url'       => 'district',
    //                                 'valueCode' => '321212',
    //                             ],
    //                             [
    //                                 'url'       => 'village',
    //                                 'valueCode' => '3212122013',
    //                             ],
    //                             [
    //                                 'url'       => 'rw',
    //                                 'valueCode' => '4',
    //                             ],
    //                             [
    //                                 'url'       => 'rt',
    //                                 'valueCode' => '50',
    //                             ],
    //                         ]
    //                     ]
    //                 ]
    //             ]
    //         ],
    //         'maritalStatus' => [
    //             'coding' => [
    //                 [
    //                     'system'  => 'http://terminology.hl7.org/CodeSystem/v3-MaritalStatus',
    //                     'code'    => 'U',
    //                     'display' => 'Unmarried'
    //                 ]
    //             ],
    //             'text' => 'Unmarried'
    //         ],
    //         'multipleBirthInteger' => 0,
    //         'contact' => [
    //             [
    //                 'relationship' => [
    //                     [
    //                         'coding' => [
    //                             [
    //                                 'system' => 'http://terminology.hl7.org/CodeSystem/v2-0131',
    //                                 'code'   => 'c'
    //                             ]
    //                         ]
    //                     ]
    //                 ],
    //                 'name' => [
    //                     'use'  => 'official',
    //                     'text' => 'HESTA BAYBUTT',
    //                 ],
    //                 'telecom' => [
    //                     [
    //                         'system' => 'phone',
    //                         'value'  => '0690383372',
    //                         'use'    => 'mobile'
    //                     ]
    //                 ]
    //             ]
    //         ],
    //         'communication' => [
    //             [
    //                 'language' => [
    //                     'coding' => [
    //                         [
    //                             'system'  => 'urn:ietf:bcp:47',
    //                             'code'    => 'id-ID',
    //                             'display' => 'Indonesian'
    //                         ]
    //                     ],
    //                     'text' => 'Indonesian'
    //                 ],
    //                 'preferred' => true
    //             ]
    //         ]
    //     ];

    //     try {

    //         $access_token = Cache::get('accessToken');
    //         $response = Http::withToken(isset($access_token['access_token']) ? $access_token['access_token'] : '')->post($this->url .'/Patients', $request);


    //     } catch (Exception | Throwable $th) {
    //         $error = array(
    //             'error_message' => $th->getMessage()
    //         );
    //         Log::error("Ada kesalahan saat Created By NIK", $error);
    //         return $this->sendError("Ada kesalahan saat Created By NIK", $error, 500);
    //     }
    // }





}
