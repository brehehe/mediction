<?php

namespace App\service;

use Http;

class apiservice
{
    protected $url;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->url = "https://mediction.test/api";
    }

    public function getPratition($request) {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])
        ->get($this->url . '/testing/practitiont/get-by-nik', $request);
        return $response->json();
    }
}
