<?php

namespace App\Services\OneHealth\OutPatient;

use App\Http\Controllers\API\OneHealth\Auth\AuthController;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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
        $request = [
            "resourceType" => "Encounter",
            "identifier" => [
                [

                    "system" => "http://sys-ids.kemkes.go.id/encounter/3e1a2508-04ef-43da-ac34-ff7a8ad6bc88",
                    "value"  => "P20240001"
                ]
            ],
            "status"       => "arrived",
            "statusHistory" => [
                [
                    "status" => "arrived",
                    "period" => [
                        "start" => "2025-05-17T07:00:00+07:00"
                    ]
                ]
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
                "start" => "2025-05-17T07:00:00+07:00"
            ],
            "location" => [
                [
                    "location" => [
                        "reference" => "Location/a4726c78-9acc-4ed8-96ff-275026207da1",
                        "display"   => "Ruang 1A, Poliklinik Bedah Rawat Jalan Terpadu"
                    ]
                ]
            ],
            "serviceProvider" => [
                "reference" => "Organization/3e1a2508-04ef-43da-ac34-ff7a8ad6bc88"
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
                    ]
                ]
            ]
        ];

        $access_token = Cache::get('accessToken');

        $response = Http::withToken(isset($access_token['access_token']) ? $access_token['access_token'] : '')
        // ->withOptions(['verify' => false])
        ->post($this->url .'/Encounter', $request);

        if ($response->unauthorized() || empty(Cache::get('accessToken'))) {
            (new AuthController)->accessToken();
            $access_token = Cache::get('accessToken');

            $response = Http::withToken(isset($access_token['access_token']) ? $access_token['access_token'] : '')
                // ->withOptions(['verify' => false])
                ->post($this->url .'/Encounter', $request);
        }

        if (!$response->successful()) {
            $responseBody = $response->json();                                       // sudah array
            $message      = $responseBody['message'] ?? json_encode($responseBody);
            throw new Exception($message, 500);
        }

        return $response->json();
    }
}
