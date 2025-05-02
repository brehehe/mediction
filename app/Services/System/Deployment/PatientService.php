<?php

namespace App\Services\System\Deployment;

use App\Models\Patient\PatientAddress;
use App\Models\Patient\PatientContact;
use App\Models\Patient\PatientIdentifier;
use App\Models\Patient\PatientRelationshipContact;
use Exception;
use Throwable;
use App\Models\User;
use Carbon\Carbon;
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
        try {

            DB::beginTransaction();
                $user =  User::updateOrCreate(
                    [
                        'id' => isset($body['user_id']) ? $body['user_id'] : null
                    ],
                    [
                        'name'     => isset($body['name']) ? $body['name'] : null,
                        'email'    => isset($body['email']) ? $body['email'] : null,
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
                                'administrative_gender' => isset($body['gender']) ? $body['gender'] : null,
                                'identity_card'         => isset($identifier_use['value']) ? Crypt::encryptString($identifier_use['value']) : null,
                                'blood_group'           => isset($body['blood_group']) ? Str::upper($body['blood_group']) : null,
                                'birth_date'            => isset($body['birth_date']) ? Carbon::parse($body['birth_date'])->toDateString() : null,
                                'deceased_date'         => isset($body['deceased_date']) && $body['deceased_date'] ? Carbon::parse($body['deceased_date'])->toDateString() : null,
                                'marital_status'        => isset($body['marital_status']) ? $body['marital_status'] : null,
                            ]
                        );
                    }

                    $patient->identifiers()->create(
                        [
                            'use'    => isset($identifier_use['use']) ? $identifier_use['use'] : null,
                            'system' => isset($identifier_use['system']) ? $identifier_use['system'] : null,
                            'value'  => isset($identifier_use['value']) ? Crypt::encryptString($identifier_use['value']) : null,
                        ]
                    );
                }
                if (!empty($user?->patient?->addresses)) {
                    PatientAddress::where('patient_id', $user?->patient?->id)->delete();
                }

                foreach ($body['addresses'] as $key => $address) {

                    $extentionCollections = collect($address['extension']);
                    $patient->addresses()->create([
                        'use'               => isset($address['use']) ? $address['use'] : null,
                        'line'              => isset($address['line']) ? $address['line'] : null,
                        'city'              => isset($address['city']) ? $address['city'] : null,
                        'postal_code'       => isset($address['postal_code']) ? $address['postal_code'] : null,
                        'country'           => isset($address['country']) ? $address['country'] : null,
                        'province_code'     => $extentionCollections->firstWhere('url', 'province')['value_code'] ?? null,
                        'city_code'         => $extentionCollections->firstWhere('url', 'city')['value_code'] ?? null,
                        'district_code'     => $extentionCollections->firstWhere('url', 'district')['value_code'] ?? null,
                        'sub_district_code' => $extentionCollections->firstWhere('url', 'sub_district')['value_code'] ?? null,
                        'rt'                => $extentionCollections->firstWhere('url', 'rt')['value_code'] ?? null,
                        'rw'                => $extentionCollections->firstWhere('url', 'rw')['value_code'] ?? null,
                    ]);
                }

                if (!empty($user?->patient?->relationshipContacts)) {
                    PatientRelationshipContact::where('patient_id', $user?->patient?->id)->delete();
                }

                foreach ($body['contacts'] as $key => $contact) {
                    $relationship_contact = $patient->relationshipContacts()->create([
                        'code'      => isset($contact['code']) ? $contact['code'] : null,
                        'name_use'  => isset($contact['name']['use']) ? $contact['name']['use'] : null,
                        'name_text' => isset($contact['name']['text']) ? $contact['name']['text'] : null,
                    ]);

                    foreach ($contact['telecoms'] as $key => $telecom) {
                        $relationship_contact->contacts()->create([
                            'system' => isset($telecom['system']) ? $telecom['system'] : null,
                            'value'  => isset($telecom['value']) ? $telecom['value'] : null,
                            'use'    => isset($telecom['use']) ? $telecom['value'] : null,
                        ]);
                    }

                }
            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            throw new \Exception(json_encode([
                'error_message' => $th->getMessage(),
                'file'          => $th->getFile(),
                'line'          => $th->getLine(),
            ]));
        }

        return $user;
    }
}

