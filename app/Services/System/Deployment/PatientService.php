<?php

namespace App\Services\System\Deployment;

use Exception;
use Throwable;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Request;
use function PHPUnit\Framework\throwException;

class PatientService
{
    public function createPatient($body)
    {
        dd($body['name']);
        try {
            DB::beginTransaction();
                $user =  User::create([
                    'name' => isset($body['name']) ? $body['name'] : null,
                    'email' => isset($body['email']) ? $body['email'] : null,
                    'username' => isset($body['name']) ? Str::lower($body['name']).rand(1111,9999) : null,
                ]);
            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}

