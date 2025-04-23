<?php

namespace App\Services\System\Deployment;

use Exception;
use Throwable;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use function PHPUnit\Framework\throwException;

class PatientService
{
    public function createPatient($body)
    {
        dd($body['identifier_uses'][0]['use']);

        try {
            DB::beginTransaction();
                $user =  User::create([
                    'name' => isset($body['name']) ? $body['name'] : null,
                    'email' => isset($body['email']) ? $body['email'] : null,
                    'username' => isset($body['name']) ? Str::lower($body['name']).rand(1111,9999) : null,
                    'password' => Hash::make(12345678),
                ]);

                $user->assignRole('Pasien');

                foreach ($body['identifier_uses'] as $key => $identifier_use) {
                    dd($identifier_use);
                    if ($key == 0) {
                        $user->patient()->create([
                            'identity_card' => Crypt::encryptString($identifier_use['use']),
                            'identity_card' => Crypt::encryptString($identifier_use['use']),
                        ]);
                    }
                }


            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}

