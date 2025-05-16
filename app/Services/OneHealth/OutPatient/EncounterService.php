<?php

namespace App\Services\OneHealth\OutPatient;

use App\Http\Controllers\API\OneHealth\Auth\AuthController;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class EncounterService
{
    /**
     * Create a new class instance.
     */
    public $url;

    public function __construct()
    {
        $this->url = config('app.one_health.url'). '/fhir-r4/v1';
    }

    public function createEncounter($encounter)
    {
        try {

            $request = [
                "resourceType" => "Encounter",
                "identifier" => [
                    [
                        "use"    => "Official",
                        "system" => "http://sys-ids.kemkes.go.id/encounter/10000004",
                        "value"  => "P20240001"
                    ]
                ],
                "status"       => "arrived",
                "statusHistory" => [
                    [
                        "status" => "arrived",
                        "period" => [
                            "start" => "2022-06-14"
                        ]
                    ]
                ],
                "classHistory" => [
                    "class"        => [
                        "system"  => "http://terminology.hl7.org/CodeSystem/v3-ActCode",
                        "code"    => "AMB",
                        "display" => "ambulatory"
                    ],
                    "period" => [
                        "start" => "2022-06-14"
                    ],
                ],
                "subject" => [
                    "reference" => "Patient/P02478375538",
                    "display"   => "Ardianto Putra"
                ],
                "class"        => [
                    "system"  => "http://terminology.hl7.org/CodeSystem/v3-ActCode",
                    "code"    => "AMB",
                    "display" => "ambulatory"
                ],
                "period" => [
                    "start" => "2022-06-14T07:00:00+07:00"
                ],
                // "reasonCode" => [

                // ],
                // "diagnosis" => [
                //     "diagnosis" => [

                //     ],
                //     "use" => [

                //     ],
                //     "rank" => [

                //     ]
                // ],
                "location" => [
                    [
                        "location" => [
                            "reference" => "Location/b017aa54-f1df-4ec2-9d84-8823815d7228",
                            "display"   => "Ruang 1A, Poliklinik Bedah Rawat Jalan Terpadu, Lantai 2, Gedung G"
                        ]
                    ]
                ],
                "serviceProvider" => [
                    "reference" => "Organization/10000004"
                ],
                "participant" => [
                    [

                    ]
                ]
            ];

            $access_token = Cache::get('accessToken');

            $response = Http::withToken(isset($access_token['access_token']) ? $access_token['access_token'] : '')
            // ->withOptions(['verify' => false])
            ->post($this->url .'/Encounter', $request);

            // dd($response->json());
            if ($response->unauthorized() || empty(Cache::get('accessToken'))) {
                (new AuthController)->accessToken();

                $access_token = Cache::get('accessToken');
                $response = Http::withToken(isset($access_token['access_token']) ? $access_token['access_token'] : '')
                    // ->withOptions(['verify' => false])
                    ->post($this->url .'/Encounter', $request);
            }

            if ($response->failed()) {
                dd($response->json());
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
}
