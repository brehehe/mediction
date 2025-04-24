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
                $user =  User::updateOrCreate(
                    [
                        'id' => isset($body['user_id']) ? $body['user_id'] : null
                    ],
                    [
                        'name' => isset($body['name']) ? $body['name'] : null,
                        'email' => isset($body['email']) ? $body['email'] : null,
                        'username' => isset($body['name']) ? Str::lower($body['name']).rand(1111,9999) : null,
                        'password' => Hash::make(12345678),
                    ]
                );

                $user->assignRole('Pasien');

                if (!empty($user?->patient?->identifiers)) {
                    PatientIdentifier::where('patient_id', $user?->patient?->id)->delete();
                }

                foreach ($body['identifier_uses'] as $key => $identifier_use) {
                    if ($key == 0) {
                        $patient = $user->patient()->updateOrCreate(
                            [
                                'user_id' => $user?->id
                            ],
                            [
                                'identity_card' => isset($identifier_use['value']) ? Crypt::encryptString($identifier_use['value']) : null,
                                'blood_group' => isset($body['blood_group']) ? Str::upper($body['blood_group']) : null,
                                'birth_date' => isset($body['birth_date']) ? Carbon::parse($body['birth_date'])->toDateString() : null,
                                'deceased_date' => isset($body['deceased_date']) && $body['deceased_date'] ? Carbon::parse($body['deceased_date'])->toDateString() : null,
                                'marital_status' => isset($body['marital_status']) ? $body['marital_status'] : null,
                            ]
                        );
                    }

                    $patient->identifiers()->create(
                        [
                            'use' =>  isset($identifier_use['use']) ? $identifier_use['use'] : null, 
                            'system' =>  isset($identifier_use['system']) ? $identifier_use['system'] : null, 
                            'value' =>  isset($identifier_use['value']) ? Crypt::encryptString($identifier_use['value']) : null, 
                        ]
                    );
                }
                if (!empty($user?->patient?->addresses)) {
                    PatientAddress::where('patient_id', $user?->patient?->id)->delete();
                }

                foreach ($body['addresses'] as $key => $address) {

                    $extentionCollections = collect($address['extention']);
                    $patient->addresses()->create([
                        'use' => isset($address['use']) ? $address['use'] : null,
                        'line' => isset($address['line']) ? $address['line'] : null,
                        'city' => isset($address['city']) ? $address['city'] : null,
                        'postal_code' => isset($address['postal_code']) ? $address['postal_code'] : null,
                        'country' => isset($address['country']) ? $address['country'] : null,
                        'province_code' => $extentionCollections->firstWhere('url', 'province')['valueCode'] ?? null,
                        'city_code' => $extentionCollections->firstWhere('url', 'city')['valueCode'] ?? null,
                        'district_code' => $extentionCollections->firstWhere('url', 'district')['valueCode'] ?? null,
                        'sub_district_code' => $extentionCollections->firstWhere('url', 'sub_district')['valueCode'] ?? null,
                        'rt' => $extentionCollections->firstWhere('url', 'rt')['valueCode'] ?? null,
                        'rw' => $extentionCollections->firstWhere('url', 'rw')['valueCode'] ?? null,
                    ]);
                }

                if (!empty($user?->patient?->contacts)) {
                    PatientContact::where('patient_id', $user?->patient?->id)->delete();
                }

                    
            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}

