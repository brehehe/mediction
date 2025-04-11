<?php

namespace App\Http\Controllers\API\OneHealth\Auth;

use App\Http\Controllers\API\BaseController;
use App\Http\Controllers\Controller;
use App\Models\Company\Company;
use App\Models\Company\OneHealthy;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AuthController extends BaseController
{
    //
    public $url, $organization_id, $client_id, $client_secret;

    public function __construct()
    {
        $this->url             = config('app.one_health.url');
        $this->organization_id = config('app.one_health.organization_id');
        $this->client_id       = config('app.one_health.client_id');
        $this->client_secret   = config('app.one_health.client_secret');
    }

    public function accessToken()
    {
        $one_healthy = OneHealthy::first();
        dd($one_healthy?->organization_id, Crypt::decryptString($one_healthy?->organization_id));
        try {

            $response = Http::withUrlParameters([
                'grant_type' => 'client_credentials'
            ])->post($this->url .'/oauth2/v1', [
                ''
            ]);

        } catch (Exception | Throwable $th) {
            Log::error($th->getMessage());
            Log::error("Ada kesalahan saat Access Token");
            return $this->sendError("Ada kesalahan saat Access Token");
        }
    }
}
