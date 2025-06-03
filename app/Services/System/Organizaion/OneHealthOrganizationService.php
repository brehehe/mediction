<?php

namespace App\Services\System\Organizaion;

use App\Models\Company\Company;
use App\Traits\Company\CompanyTrait;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class OneHealthOrganizationService
{
    /**
     * Create a new class instance.
     */
    use CompanyTrait;

    public function __construct()
    {
        //
    }

    public function updateOrCreate($company, $request = [])
    {
        $request = [
            'organization' => [
                // 'organization_id'     => null,
                'type_coding_code'    => null,
                'type_coding_display' => null,
                'name'                => null,
                'active'              => null,
                'part_of'             => null,
            ],
            'organization_identifier' => [
                'use'    => null,
                'system' => null,
                'value'  => null,
            ],
            'organization_telecoms' => $this->getOrganizationTelecom($company),
            'organization_address' => [
                'use'         => null,
                'type'        => null,
                'line'        => null,
                'city'        => null,
                'postal_code' => null,
                'extentions'  => $this->getAddressExtention($company),
            ]
        ];

        DB::beginTransaction();
            // update or create One health Organization
            $OHOrganization =  $company?->OHOrganization()?->updateOrCreate(
                [
                    'company_id' => $company?->id
                ],
                [
                    // 'organization_id'     => $request['organization']['organization_id'],
                    'type_coding_code'    => $request['organization']['type_coding_code'] ?? 'dept',
                    'type_coding_display' => $request['organization']['type_coding_display'] ?? $company?->name,
                    'name'                => $request['organization']['name'] ?? $company?->name,
                    'active'              => $request['organization']['active'] ?? 1,
                    'part_of_reference'   => $request['organization']['name'] ?? $company?->company?->OHOrganization?->id
                ]
            );

            // update or create One Organization Identifier
            $OHOrganization?->OHOrganizationIdentifier()->updateOrCreate(
                [
                    'one_health_organization_id' => $OHOrganization?->id
                ],
                [
                    'use'   => $request['organization_identifier']['use'] ?? 'official',
                    'value' => $request['organization_identifier']['value'] ?? $OHOrganization?->id,
                ]
            );

            // update or create One Organization Telecoms
            foreach ($request['organization_telecoms'] ?? [] as $key => $value) {
                $OHOrganization?->OHOrganizationTelecoms()->updateOrCreate(
                    [
                        'system' => $value['system'],
                    ],
                    [
                        'value'  => $value['value'],
                    ]
                );
            }

            // update or create One Organization Address
            $OHorganizationAddress = $OHOrganization?->OHOrganizationAddress()->updateOrCreate(
                [
                    'one_health_organization_id' => $OHOrganization?->id
                ],
                [
                    'use'         => $request['organization_address']['use'] ?? 'work',
                    'type'        => $request['organization_address']['type'] ?? 'both',
                    'line'        => $request['organization_address']['line'] ?? $company?->address,
                    'city'        => $request['organization_address']['city'] ?? $company?->city,
                    'postal_code' => $request['organization_address']['postal_code'] ?? $company?->postal_code,
                    'country'     => $request['organization_address']['country'] ?? $company?->country,
                ]
            );

            // update or create One Organization Address Extention
            foreach ($request['organization_address']['extentions'] ?? [] as $key => $extention) {
                $OHorganizationAddress?->extentions()->updateOrCreate(
                    [
                        'url' => $extention['url']
                    ],
                    [
                        'value_code' => $extention['value_code']
                    ]
                );
            }
        DB::commit();
    }

    private function getOrganizationTelecom($company)
    {
        $organization_telecoms = [];
        $categories = [
            'email'   => 'email',
            'phone'   => 'phone',
            'website' => 'url',
        ];

        foreach ($categories as $key => $category) {
            if ($company?->$key != null) {
                $organization_telecoms [] = [
                    'system' => $category,
                    'value'  => $company?->$key,
                ];
            }
        }

        return $organization_telecoms;
    }

    private function getAddressExtention($company)
    {
        $address_extentions = [];
        $datas = [
            'province_code'     => 'province',
            'city_code'         => 'city',
            'district_code'     => 'district',
            'sub_district_code' => 'village',
            'rt'                => 'rt',
            'rw'                => 'rw',
        ];

        foreach ($datas as $key => $data) {
            if ($company?->companyDetail?->$key != null) {
                $address_extentions [] = [
                    'url'        => $data,
                    'value_code' => $company?->companyDetail?->$key,
                ];
            }
        }

        return $address_extentions;
    }
}
