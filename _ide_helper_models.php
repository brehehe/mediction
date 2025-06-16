<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models\Branch{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Branch withoutTrashed()
 */
	class Branch extends \Eloquent {}
}

namespace App\Models\Cash{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $description
 * @property string $amount
 * @property string $amount_real
 * @property string $remaining_bill
 * @property string|null $company_id
 * @property string $start_date
 * @property string|null $end_date
 * @property bool $is_active
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereAmountReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereRemainingBill($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cash withoutTrashed()
 */
	class Cash extends \Eloquent {}
}

namespace App\Models\Company{
/**
 * 
 *
 * @property string $id
 * @property string|null $company_id
 * @property string|null $service_id
 * @property string $code
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string|null $website
 * @property string|null $logo
 * @property string|null $tax_id
 * @property string|null $industry
 * @property string|null $description
 * @property string|null $pic_name
 * @property string|null $pic_position
 * @property string|null $pic_email
 * @property string|null $pic_phone
 * @property bool $is_active
 * @property string|null $expires_at
 * @property int $duration_days
 * @property string|null $start_date
 * @property bool $is_central
 * @property bool $is_main
 * @property bool $is_lifetime
 * @property string|null $one_health_access_token save auth access token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read \App\Models\Company\OneHealth\OneHealthOrganization|null $OHOrganization
 * @property-read Company|null $company
 * @property-read \App\Models\Company\CompanyDetail|null $companyDetail
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MedicineType\MedicineType> $medicineTypes
 * @property-read int|null $medicine_types_count
 * @property-read \App\Models\Company\OneHealthy|null $oneHealthy
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereDurationDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereIsCentral($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereIsLifetime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereIsMain($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereOneHealthAccessToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company wherePicEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company wherePicName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company wherePicPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company wherePicPosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereTaxId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company withoutTrashed()
 */
	class Company extends \Eloquent {}
}

namespace App\Models\Company{
/**
 * 
 *
 * @property string $id
 * @property string|null $company_id
 * @property string|null $one_health_code Kode satusehat
 * @property string|null $facility_code Kode sarana by one health
 * @property string|null $organization_id Nomor organisasi by one health
 * @property string|null $province_code Kode provinsi by one health
 * @property string|null $province
 * @property string|null $city_code Kode kabupaten by one health
 * @property string|null $city
 * @property string|null $district_code Kode kecamatan by one health
 * @property string|null $district
 * @property string|null $sub_district_code Kode kelurahan by one health
 * @property string|null $sub_district
 * @property string|null $postal_code
 * @property string|null $address
 * @property string $country
 * @property string|null $rt Kode RT by one health
 * @property string|null $rw Kode RW by one health
 * @property string $longitude Kode longitude by one health
 * @property string $latitude Kode latitude by one health
 * @property string $altitude Kode altitude by one health
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereAltitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereCityCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereDistrictCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereFacilityCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereOneHealthCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereProvince($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereProvinceCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereRt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereRw($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereSubDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereSubDistrictCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyDetail withoutTrashed()
 */
	class CompanyDetail extends \Eloquent {}
}

namespace App\Models\Company{
/**
 * 
 *
 * @property string $id
 * @property string $company_id
 * @property string $service_month_id
 * @property string $start_date
 * @property string|null $expires_at
 * @property int $duration_days
 * @property int $order
 * @property bool $is_lifetime
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company\CompanyServiceMonth> $companyServiceMonths
 * @property-read int|null $company_service_months_count
 * @property-read \App\Models\Service\Service|null $service
 * @property-read \App\Models\Service\ServiceMonth|null $serviceMonth
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereDurationDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereIsLifetime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereServiceMonthId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyService withoutTrashed()
 */
	class CompanyService extends \Eloquent {}
}

namespace App\Models\Company{
/**
 * 
 *
 * @property string $id
 * @property string $company_service_id
 * @property string $service_month_id
 * @property string $start_date
 * @property int $duration_days
 * @property string|null $expires_at
 * @property bool $is_lifetime
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereCompanyServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereDurationDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereIsLifetime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereServiceMonthId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyServiceMonth withoutTrashed()
 */
	class CompanyServiceMonth extends \Eloquent {}
}

namespace App\Models\Company\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string|null $company_id
 * @property string|null $organization_id ID organisasi dari satu sehat
 * @property bool $active Berisi data status keaktifan data organisasi dengan tipe data boolean.
 * @property string $type_coding_system Berisi data tipe organisasi dengan tipe data CodeableConcept.
 * @property string $type_coding_code Berisi data tipe organisasi dengan tipe data CodeableConcept.
 * @property string $type_coding_display Berisi data tipe organisasi dengan tipe data CodeableConcept.
 * @property string $name Berisi data nama organisasi dengan tipe data string.
 * @property string|null $part_of_reference organisasi bagian dari organisasi lain (suborganisasi) dengan tipe data Reference, yang direferensikan ke data yang tersimpan di resource Organization
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Location\OneHealth\OneHealthLocation> $OHLocations
 * @property-read int|null $o_h_locations_count
 * @property-read \App\Models\Company\OneHealth\OneHealthOrganizationAddress|null $OHOrganizationAddress
 * @property-read \App\Models\Company\OneHealth\OneHealthOrganizationIdentifier|null $OHOrganizationIdentifier
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company\OneHealth\OneHealthOrganizationTelecom> $OHOrganizationTelecoms
 * @property-read int|null $o_h_organization_telecoms_count
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Master\CodeSystem\Organization\MasterOrganizationType|null $typeCodingCode
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization wherePartOfReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereTypeCodingCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereTypeCodingDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereTypeCodingSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganization withoutTrashed()
 */
	class OneHealthOrganization extends \Eloquent {}
}

namespace App\Models\Company\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string $one_health_organization_id
 * @property \App\Models\Master\CodeSystem\Organization\MasterOrganizationAddressUse|null $use Berisi data penggunaan alamat organisasi dengan tipe data code, yang nilainya mengacu pada data terminologi AddressUse.
 * @property \App\Models\Master\CodeSystem\Organization\MasterOrganizationAddressType|null $type Berisi data jenis alamat organisasi dengan tipe data code, yang nilainya mengacu pada data terminologi AddressType
 * @property string $line Berisi satu atau lebih data nama, blok, no jalan atau no rumah dengan tipe data string.
 * @property string $city Berisi satu atau lebih data mengenai nama kota, kotamadya, pinggiran kota, desa atau komunitas lain atau pusat pengiriman dengan tipe data string.
 * @property string|null $postal_code Berisi data kode pos dengan tipe data string.
 * @property string $country Berisi data kode negara berdasarkan ISO 3316 2-letter (contoh: ID) dengan dengan tipe data string.
 * @property string $extention_url
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\OneHealth\OneHealthOrganization|null $OHOrganization
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company\OneHealth\OneHealthOrganizationAddressExtention> $extentions
 * @property-read int|null $extentions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereExtentionUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereOneHealthOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddress withoutTrashed()
 */
	class OneHealthOrganizationAddress extends \Eloquent {}
}

namespace App\Models\Company\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string $one_health_organization_address_id
 * @property string $url Source of the definition for the extension code - a logical name or a URL. value : province/city/district/village
 * @property string|null $value_code value of master data region
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\OneHealth\OneHealthOrganizationAddress|null $OHOrganizationAddress
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention whereOneHealthOrganizationAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention whereValueCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationAddressExtention withoutTrashed()
 */
	class OneHealthOrganizationAddressExtention extends \Eloquent {}
}

namespace App\Models\Company\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string $one_health_organization_id
 * @property \App\Models\Master\CodeSystem\Organization\MasterOrganizationIndentifierUse|null $use Berisi data dengan tipe data code, yang nilainya mengacu pada data terminologi IdentifierUse
 * @property string $system Di mana isi dari parameter {organization-ihs-number} adalah ID organisasi induk yang didapatkan dari master sarana indeks.
 * @property string $value Berisi kode atau nomor internal sub organisasi. (value of one_health_organization.id)
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\OneHealth\OneHealthOrganization|null $OHOrganization
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereOneHealthOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationIdentifier withoutTrashed()
 */
	class OneHealthOrganizationIdentifier extends \Eloquent {}
}

namespace App\Models\Company\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string $one_health_organization_id
 * @property \App\Models\Master\CodeSystem\Organization\MasterOrganizationContactPointSystem|null $system Berisi data jenis kontak dengan tipe data code, yang nilainya mengacu pada data terminologi ContactPointSystem.
 * @property string $value Berisi data nomor/email/website kontak organisasi dengan tipe data string.
 * @property \App\Models\Master\CodeSystem\Organization\MasterOrganizationContactPointUse|null $use Berisi data penggunaan kontak organisasi dengan tipe data code, yang nilainya mengacu pada data terminologi ContactPointUse.
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\OneHealth\OneHealthOrganization|null $OHOrganization
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereOneHealthOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthOrganizationTelecom withoutTrashed()
 */
	class OneHealthOrganizationTelecom extends \Eloquent {}
}

namespace App\Models\Company{
/**
 * 
 *
 * @property string $id
 * @property string $company_id
 * @property mixed|null $organization_id
 * @property mixed|null $client_id
 * @property mixed|null $client_secret
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereClientSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthy withoutTrashed()
 */
	class OneHealthy extends \Eloquent {}
}

namespace App\Models\Country{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string $code
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country withoutTrashed()
 */
	class Country extends \Eloquent {}
}

namespace App\Models\DeadStock{
/**
 * 
 *
 * @property string $id
 * @property string|null $branch_id
 * @property string $product_id
 * @property string $name
 * @property int $quantity_old
 * @property int $quantity
 * @property string $price
 * @property string $total
 * @property string $status
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereQuantityOld($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DeadStock withoutTrashed()
 */
	class DeadStock extends \Eloquent {}
}

namespace App\Models\Defecta{
/**
 * 
 *
 * @property string $id
 * @property string $product_stock_id
 * @property string $product_id
 * @property string $branch_id
 * @property int $minimum_stock
 * @property int|null $edited_minimum_stock
 * @property string $status
 * @property string|null $company_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Product\ProductStock|null $productStock
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta search($term)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereEditedMinimumStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereMinimumStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereProductStockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Defecta withoutTrashed()
 */
	class Defecta extends \Eloquent {}
}

namespace App\Models\Discount{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string $discount_type
 * @property string $discount_value
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereDiscountType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereDiscountValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Discount withoutTrashed()
 */
	class Discount extends \Eloquent {}
}

namespace App\Models\Doctor{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $specialization
 * @property string|null $hospital
 * @property string $type
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereHospital($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereSpecialization($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Doctor withoutTrashed()
 */
	class Doctor extends \Eloquent {}
}

namespace App\Models\Icd{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string|null $display
 * @property string $version
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 whereVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd10 withoutTrashed()
 */
	class Icd10 extends \Eloquent {}
}

namespace App\Models\Icd{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string|null $display
 * @property string $version
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 whereVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Icd9 withoutTrashed()
 */
	class Icd9 extends \Eloquent {}
}

namespace App\Models\Location{
/**
 * 
 *
 * @property string $id
 * @property string|null $company_id
 * @property \App\Models\Master\CodeSystem\Location\MasterLocationStatus|null $status Berisi data status lokasi dengan tipe data code, yang nilainya mengacu pada data terminologi LocationStatus.
 * @property string $name Berisi data nama lokasi dengan tipe data string.
 * @property string $description Berisi data deskripsi lokasi dengan tipe data string.
 * @property \App\Models\Master\CodeSystem\Location\MasterLocationMode|null $mode Berisi data mode lokasi dengan tipe data code, yang nilainya mengacu pada data terminologi LocationMode.
 * @property string $physical_type Berisi satu atau lebih daftar data mengenai informasi terkait tipe fisik lokasi dengan tipe data Coding.
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Location\OneHealth\OneHealthLocation|null $OHLocation
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Master\CodeSystem\Location\MasterLocationType|null $physicalType
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location wherePhysicalType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Location withoutTrashed()
 */
	class Location extends \Eloquent {}
}

namespace App\Models\Location\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string|null $one_health_organization_id
 * @property string|null $location_id
 * @property \App\Models\Master\CodeSystem\Location\MasterLocationStatus|null $status Berisi data status lokasi dengan tipe data code, yang nilainya mengacu pada data terminologi LocationStatus.
 * @property string $name Berisi data nama lokasi dengan tipe data string.
 * @property string $description Berisi data deskripsi lokasi dengan tipe data string.
 * @property \App\Models\Master\CodeSystem\Location\MasterLocationMode|null $mode Berisi data mode lokasi dengan tipe data code, yang nilainya mengacu pada data terminologi LocationMode.
 * @property string $physicalType_coding_system Berisi satu atau lebih daftar data mengenai informasi terkait tipe fisik lokasi dengan tipe data Coding.
 * @property string $physicalType_coding_code Berisi satu atau lebih daftar data mengenai informasi terkait tipe fisik lokasi dengan tipe data Coding.
 * @property string $physicalType_coding_display Berisi satu atau lebih daftar data mengenai informasi terkait tipe fisik lokasi dengan tipe data Coding.
 * @property string $position_longitude Berisi data informasi mengenai garis bujur dengan tipe data decimal.
 * @property string $position_latitude Berisi data informasi mengenai garis lintang dengan tipe data decimal.
 * @property string $position_altitude Berisi data informasi mengenai ketinggian dengan tipe data decimal.
 * @property string|null $managingOrganization_reference Berisi data organisasi pengelola lokasi dengan tipe data Reference, yang direferensikan ke data yang tersimpan di resource Organization.
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Location\OneHealth\OneHealthLocationIdentifier|null $OHLIdentifier
 * @property-read \App\Models\Location\OneHealth\OneHealthLocationAddress|null $OHLocationAddress
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Location\OneHealth\OneHealthLocationTelecom> $OHLocationTelecoms
 * @property-read int|null $o_h_location_telecoms_count
 * @property-read \App\Models\Company\OneHealth\OneHealthOrganization|null $OHOrganization
 * @property-read \App\Models\Location\Location|null $location
 * @property-read \App\Models\Master\CodeSystem\Location\MasterLocationType|null $physicalType
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereLocationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereManagingOrganizationReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereOneHealthOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation wherePhysicalTypeCodingCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation wherePhysicalTypeCodingDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation wherePhysicalTypeCodingSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation wherePositionAltitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation wherePositionLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation wherePositionLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocation withoutTrashed()
 */
	class OneHealthLocation extends \Eloquent {}
}

namespace App\Models\Location\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string|null $one_health_location_id
 * @property \App\Models\Master\CodeSystem\Location\MasterLocationAddressUse|null $use Berisi data penggunaan alamat organisasi dengan tipe data code, yang nilainya mengacu pada data terminologi AddressUse.
 * @property string $line Berisi satu atau lebih data nama, blok, no jalan atau no rumah dengan tipe data string.
 * @property string $city Berisi satu atau lebih data mengenai nama kota, kotamadya, pinggiran kota, desa atau komunitas lain atau pusat pengiriman dengan tipe data string.
 * @property string|null $postal_code Berisi data kode pos dengan tipe data string.
 * @property string $country Berisi data kode negara berdasarkan ISO 3316 2-letter (contoh: ID) dengan dengan tipe data string.
 * @property string $extention_url
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Location\OneHealth\OneHealthLocation|null $OHLocation
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company\OneHealth\OneHealthOrganizationAddressExtention> $extentions
 * @property-read int|null $extentions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereExtentionUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereOneHealthLocationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddress withoutTrashed()
 */
	class OneHealthLocationAddress extends \Eloquent {}
}

namespace App\Models\Location\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string|null $one_health_location_address_id
 * @property string $url Source of the definition for the extension code - a logical name or a URL. value : province/city/district/village
 * @property string $value_code value of master data region
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention whereOneHealthLocationAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention whereValueCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationAddressExtention withoutTrashed()
 */
	class OneHealthLocationAddressExtention extends \Eloquent {}
}

namespace App\Models\Location\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string|null $one_health_location_id
 * @property string $use Berisi data dengan tipe data code, yang nilainya mengacu pada data terminologi IdentifierUse.
 * @property string $system Di mana isi dari parameter {organization-ihs-number} adalah ID organisasi induk yang didapatkan dari master sarana indeks.
 * @property string $value BerIsi kode atau nomor internal lokasi. (value of one_health_location.id)
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Location\OneHealth\OneHealthLocation|null $OHLocation
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereOneHealthLocationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationIdentifier withoutTrashed()
 */
	class OneHealthLocationIdentifier extends \Eloquent {}
}

namespace App\Models\Location\OneHealth{
/**
 * 
 *
 * @property string $id
 * @property string|null $one_health_location_id
 * @property string $system Berisi data jenis kontak dengan tipe data code, yang nilainya mengacu pada data terminologi ContactPointSystem.
 * @property string $value Berisi data nomor/email/website kontak organisasi dengan tipe data string.
 * @property string $use Berisi data penggunaan kontak organisasi dengan tipe data code, yang nilainya mengacu pada data terminologi ContactPointUse.
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Location\OneHealth\OneHealthLocation|null $OHLocation
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereOneHealthLocationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OneHealthLocationTelecom withoutTrashed()
 */
	class OneHealthLocationTelecom extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Encounter{
/**
 * 
 *
 * @property string $id
 * @property string|null $code
 * @property string|null $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActCode withoutTrashed()
 */
	class ActCode extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Encounter{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActPriority withoutTrashed()
 */
	class ActPriority extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Encounter{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterStatus withoutTrashed()
 */
	class EncounterStatus extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Encounter{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EncounterType withoutTrashed()
 */
	class EncounterType extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Encounter{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParticipationType withoutTrashed()
 */
	class ParticipationType extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Encounter{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceType withoutTrashed()
 */
	class ServiceType extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Location{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Location\OneHealth\OneHealthLocationAddress> $OHLocationAddresses
 * @property-read int|null $o_h_location_addresses_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationAddressUse withoutTrashed()
 */
	class MasterLocationAddressUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Location{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointSystem withoutTrashed()
 */
	class MasterLocationContactPointSystem extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Location{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationContactPointUse withoutTrashed()
 */
	class MasterLocationContactPointUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Location{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationIdentifierUse withoutTrashed()
 */
	class MasterLocationIdentifierUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Location{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Location\OneHealth\OneHealthLocation> $OHLocations
 * @property-read int|null $o_h_locations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationMode withoutTrashed()
 */
	class MasterLocationMode extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Location{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Location\OneHealth\OneHealthLocation> $OHLocations
 * @property-read int|null $o_h_locations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationStatus withoutTrashed()
 */
	class MasterLocationStatus extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Location{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Location\OneHealth\OneHealthLocation> $OHLocations
 * @property-read int|null $o_h_locations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterLocationType withoutTrashed()
 */
	class MasterLocationType extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Organization{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressType withoutTrashed()
 */
	class MasterOrganizationAddressType extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Organization{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationAddressUse withoutTrashed()
 */
	class MasterOrganizationAddressUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Organization{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointSystem withoutTrashed()
 */
	class MasterOrganizationContactPointSystem extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Organization{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, MasterOrganizationContactPointUse> $use
 * @property-read int|null $use_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationContactPointUse withoutTrashed()
 */
	class MasterOrganizationContactPointUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Organization{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company\OneHealth\OneHealthOrganizationIdentifier> $OHOrganizationIdentifier
 * @property-read int|null $o_h_organization_identifier_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationIndentifierUse withoutTrashed()
 */
	class MasterOrganizationIndentifierUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Organization{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company\OneHealth\OneHealthOrganization> $OHOrganization
 * @property-read int|null $o_h_organization_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MasterOrganizationType withoutTrashed()
 */
	class MasterOrganizationType extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AddressUse withoutTrashed()
 */
	class AddressUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdministrativeGender withoutTrashed()
 */
	class AdministrativeGender extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Patient\PatientContact> $patientContacts
 * @property-read int|null $patient_contacts_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointSystem withoutTrashed()
 */
	class ContactPointSystem extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Patient\PatientContact> $patientContacts
 * @property-read int|null $patient_contacts_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactPointUse withoutTrashed()
 */
	class ContactPointUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactRelationship withoutTrashed()
 */
	class ContactRelationship extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IdentifierUse withoutTrashed()
 */
	class IdentifierUse extends \Eloquent {}
}

namespace App\Models\Master\CodeSystem\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string $display
 * @property string|null $definition
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read mixed $display_ind
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereDefinition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereDisplay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus withoutTrashed()
 */
	class MaritalStatus extends \Eloquent {}
}

namespace App\Models\Master\Region{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string|null $parent_code
 * @property string|null $bps_code
 * @property string $name
 * @property int $order
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Master\Region\District> $districts
 * @property-read int|null $districts_count
 * @property-read \App\Models\Master\Region\Province|null $province
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereBpsCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereParentCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereUpdatedAt($value)
 */
	class City extends \Eloquent {}
}

namespace App\Models\Master\Region{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string|null $parent_code
 * @property string|null $bps_code
 * @property string $name
 * @property int $order
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Master\Region\City|null $city
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Master\Region\SubDistrict> $subDistricts
 * @property-read int|null $sub_districts_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereBpsCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereParentCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereUpdatedAt($value)
 */
	class District extends \Eloquent {}
}

namespace App\Models\Master\Region{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string|null $parent_code
 * @property string|null $bps_code
 * @property string $name
 * @property int $order
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Master\Region\City> $cities
 * @property-read int|null $cities_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereBpsCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereParentCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereUpdatedAt($value)
 */
	class Province extends \Eloquent {}
}

namespace App\Models\Master\Region{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string|null $parent_code
 * @property string|null $bps_code
 * @property string $name
 * @property int $order
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Master\Region\District|null $district
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereBpsCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereParentCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubDistrict whereUpdatedAt($value)
 */
	class SubDistrict extends \Eloquent {}
}

namespace App\Models\MedicineType{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string $service_price
 * @property bool $is_single
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereIsSingle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereServicePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MedicineType withoutTrashed()
 */
	class MedicineType extends \Eloquent {}
}

namespace App\Models\OutPatient\Encounter{
/**
 * 
 *
 * @property string $id
 * @property string|null $company_id Value untuk pasien
 * @property string|null $patient_id Value untuk klinik
 * @property string $period_start
 * @property string $period_end
 * @property string $act_code Berisi data klasifikasi dari pertemuan pasien dengan tipe data Coding, yang nilainya mengacu pada salah satu data terminologi dengan nama ActEncounterCode.
 * @property string $status
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter whereActCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter wherePeriodEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter wherePeriodStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Encounter withoutTrashed()
 */
	class Encounter extends \Eloquent {}
}

namespace App\Models\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $address
 * @property string|null $ihs_number
 * @property mixed|null $identity_card
 * @property string|null $blood_group
 * @property string $administrative_gender Berisi data jenis kelamin pasien dengan tipe data code, yang nilainya mengacu pada salah satu data di terminologi dengan nama AdministrativeGender
 * @property \Illuminate\Support\Carbon|null $birth_date Berisi data tanggal lahir pasien.
 * @property \Illuminate\Support\Carbon|null $deceased_date Berisi data yang menunjukkan apakah individu tersebut meninggal atau tidak.
 * @property string|null $marital_status Berisi data status perkawinan (sipil) terakhir pasien dengan tipe data Coding, yang nilainya mengacu pada data terminologi Marital Status Codes.
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Patient\PatientAddress> $addresses
 * @property-read int|null $addresses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Patient\PatientContact> $contacts
 * @property-read int|null $contacts_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Patient\PatientIdentifier> $identifiers
 * @property-read int|null $identifiers_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Patient\PatientRelationshipContact> $relationshipContacts
 * @property-read int|null $relationship_contacts_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereAdministrativeGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereBloodGroup($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereDeceasedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereIdentityCard($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereIhsNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereMaritalStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Patient withoutTrashed()
 */
	class Patient extends \Eloquent {}
}

namespace App\Models\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $patient_id
 * @property string $use Berisi data penggunaan alamat pasien dengan tipe data code, yang nilainya mengacu pada data terminologi AddressUse
 * @property string $line Berisi satu atau lebih data nama, blok, no jalan atau no rumah dengan tipe data
 * @property string $city Berisi satu data kota
 * @property string $postal_code Berisi data kode pos
 * @property string $country Berisi data kode negara berdasarkan ISO 3316 2-letter (contoh: ID)
 * @property string $province_code Berisi satu data kode provinsi
 * @property string $city_code Berisi satu data kode kota
 * @property string $district_code Berisi satu data kode kecamatan
 * @property string $sub_district_code Berisi satu data kode kelurahan
 * @property string $rt Berisi satu data nomor rt
 * @property string $rw Berisi satu data nomor rw
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read \App\Models\Patient\Patient|null $patient
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereCityCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereDistrictCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereProvinceCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereRt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereRw($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereSubDistrictCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientAddress withoutTrashed()
 */
	class PatientAddress extends \Eloquent {}
}

namespace App\Models\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $patient_id
 * @property string $company_id
 * @property string|null $medical_number_record
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Patient\Patient|null $patient
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany whereMedicalNumberRecord($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientCompany withoutTrashed()
 */
	class PatientCompany extends \Eloquent {}
}

namespace App\Models\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $contactable_type
 * @property string $contactable_id
 * @property string $use Berisi data penggunaan kontak dengan tipe data code, yang nilainya mengacu pada data terminologi ContactPointUse
 * @property string $system Berisi data jenis kontak dengan tipe data code, yang nilainya mengacu pada data terminologi ContactPointSystem
 * @property string $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read \App\Models\Master\CodeSystem\Patient\ContactPointSystem|null $contactPointSystem
 * @property-read \App\Models\Master\CodeSystem\Patient\ContactPointUse|null $contactPointUse
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $contactable
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereContactableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereContactableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientContact withoutTrashed()
 */
	class PatientContact extends \Eloquent {}
}

namespace App\Models\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $patient_id
 * @property string $use Berisi data dengan tipe data code, yang nilainya mengacu pada data terminologi IdentifierUse
 * @property string $system Berisi data yang nilainya memiliki format : nik, paspor, kk
 * @property string $value Berisi kode atau nomor pasien.
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read \App\Models\Patient\Patient|null $patient
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier whereSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier whereUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientIdentifier withoutTrashed()
 */
	class PatientIdentifier extends \Eloquent {}
}

namespace App\Models\Patient{
/**
 * 
 *
 * @property string $id
 * @property string $patient_id
 * @property string $code Berisi data mengenai hubungan antara pasien dan orang yang dihubungi dengan tipe data Coding, yang nilainya mengacu pada data terminologi PatientContactRelationship.
 * @property string $name_use Berisi data dengan tipe data code, yang nilainya mengacu pada data terminologi IdentifierUse
 * @property string $name_text Berisi data nama lengkap kontak
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Patient\PatientContact> $contacts
 * @property-read int|null $contacts_count
 * @property-read \App\Models\Patient\Patient|null $patient
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact whereNameText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact whereNameUse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientRelationshipContact withoutTrashed()
 */
	class PatientRelationshipContact extends \Eloquent {}
}

namespace App\Models\PaymentMethod{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $code
 * @property string $type
 * @property float $value
 * @property string $type_admin_fee
 * @property float $value_admin_fee
 * @property bool $is_offline_payment
 * @property bool $is_single_payment
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction\TransactionPayment> $transactionPayments
 * @property-read int|null $transaction_payments_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereIsOfflinePayment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereIsSinglePayment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereTypeAdminFee($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod whereValueAdminFee($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentMethod withoutTrashed()
 */
	class PaymentMethod extends \Eloquent {}
}

namespace App\Models\Poly{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $image
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poly withoutTrashed()
 */
	class Poly extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string|null $sku_number
 * @property string $name
 * @property string|null $description
 * @property string|null $product_category_id
 * @property string|null $product_factory_id
 * @property string|null $product_rack_id
 * @property string|null $product_type_id
 * @property string $company_id
 * @property string|null $registration_path
 * @property bool|null $is_narcotics
 * @property bool|null $is_non_stock
 * @property int $medicine_dosage
 * @property string|null $dosage_unit
 * @property string|null $unit_id
 * @property int $normal
 * @property int $recipe
 * @property int|null $minimun_stock
 * @property int|null $safety_stock
 * @property int|null $maximum_stock
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\ProductCategory|null $productCategory
 * @property-read \App\Models\Product\ProductFactory|null $productFactory
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product\ProductPackage> $productPackages
 * @property-read int|null $product_packages_count
 * @property-read \App\Models\Product\ProductPrice|null $productPrice
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product\ProductPriceHistory> $productPriceHistories
 * @property-read int|null $product_price_histories_count
 * @property-read \App\Models\Product\ProductRack|null $productRack
 * @property-read \App\Models\Product\ProductStock|null $productStock
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product\ProductStockHistory> $productStockHistories
 * @property-read int|null $product_stock_histories_count
 * @property-read \App\Models\Product\ProductType|null $productType
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product\ProductUnit> $productUnits
 * @property-read int|null $product_units_count
 * @property-read \App\Models\Unit\Unit|null $unit
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereDosageUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereIsNarcotics($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereIsNonStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereMaximumStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereMedicineDosage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereMinimunStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereNormal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereProductCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereProductFactoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereProductRackId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereProductTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereRecipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereRegistrationPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereSafetyStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereSkuNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product withoutTrashed()
 */
	class Product extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property int $normal
 * @property int $recipe
 * @property string $price
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereNormal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereRecipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductCategory withoutTrashed()
 */
	class ProductCategory extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $product_stock_id
 * @property string $product_id
 * @property string $branch_id
 * @property string $expired_date
 * @property string $batch_number
 * @property int $quantity
 * @property string|null $user_id
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereBatchNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereExpiredDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereProductStockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductExpiredDate withoutTrashed()
 */
	class ProductExpiredDate extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductFactory withoutTrashed()
 */
	class ProductFactory extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $product_id
 * @property string $product_type_id
 * @property string|null $batch_number
 * @property string|null $expired_date
 * @property int $quantity
 * @property int $hpp_average
 * @property int $selling_price
 * @property int $selling_price_recipe
 * @property string|null $branch_id
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereBatchNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereExpiredDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereHppAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereProductTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereSellingPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereSellingPriceRecipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductImportStock withoutTrashed()
 */
	class ProductImportStock extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string|null $product_id
 * @property string|null $product_child_id
 * @property string $name
 * @property int $quantity
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Product\Product|null $productChild
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereProductChildId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPackage withoutTrashed()
 */
	class ProductPackage extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $product_id
 * @property string $branch_id
 * @property string $hpp_average
 * @property string $hpp_average_generate
 * @property string $price_generate
 * @property string $price
 * @property string $recipe_generate
 * @property string $recipe
 * @property bool $is_updated
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereHppAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereHppAverageGenerate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereIsUpdated($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice wherePriceGenerate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereRecipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereRecipeGenerate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPrice withoutTrashed()
 */
	class ProductPrice extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $product_id
 * @property string|null $product_price_id
 * @property string|null $user_id
 * @property string $branch_id
 * @property string|null $product_unit_id
 * @property string|null $purchase_order_item_id
 * @property string|null $transaction_detail_id
 * @property string|null $product_import_stock_id
 * @property string $price
 * @property string $quantity
 * @property string $sub_total_price
 * @property string $hpp_average
 * @property bool $is_updated
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereHppAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereIsUpdated($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereProductImportStockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereProductPriceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereProductUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory wherePurchaseOrderItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereSubTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereTransactionDetailId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductPriceHistory withoutTrashed()
 */
	class ProductPriceHistory extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductRack withoutTrashed()
 */
	class ProductRack extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $product_id
 * @property string $branch_id
 * @property int $quantity
 * @property int $quantity_lock
 * @property int $quantity_real
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product\ProductStockHistory> $productStockHistories
 * @property-read int|null $product_stock_histories_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereQuantityLock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereQuantityReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStock withoutTrashed()
 */
	class ProductStock extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $product_id
 * @property string|null $product_stock_id
 * @property string|null $product_unit_id
 * @property string|null $purchase_order_item_id
 * @property string|null $transaction_detail_id
 * @property string|null $transaction_recipe_id
 * @property string|null $product_import_stock_id
 * @property string|null $dead_stock_id
 * @property string|null $user_id
 * @property string $branch_id
 * @property string $code
 * @property string $description
 * @property string|null $reference
 * @property string $date
 * @property int $quantity
 * @property string $type
 * @property string $price
 * @property string $sub_total_price
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Product\ProductStock|null $productStock
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereDeadStockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereProductImportStockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereProductStockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereProductUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory wherePurchaseOrderItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereSubTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereTransactionDetailId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereTransactionRecipeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductStockHistory withoutTrashed()
 */
	class ProductStockHistory extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductType withoutTrashed()
 */
	class ProductType extends \Eloquent {}
}

namespace App\Models\Product{
/**
 * 
 *
 * @property string $id
 * @property string $product_id
 * @property string $unit_id
 * @property int $quantity
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Unit\Unit|null $unit
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit search($term)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductUnit withoutTrashed()
 */
	class ProductUnit extends \Eloquent {}
}

namespace App\Models\Promotion{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string $hpp_average_real
 * @property string $hpp_average
 * @property string $selling_price_real
 * @property string $selling_price
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereHppAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereHppAverageReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereSellingPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereSellingPriceReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Promotion withoutTrashed()
 */
	class Promotion extends \Eloquent {}
}

namespace App\Models\Promotion{
/**
 * 
 *
 * @property string $id
 * @property string $promotion_id
 * @property string $product_id
 * @property string|null $name
 * @property string|null $description
 * @property string $hpp_average_real
 * @property string $hpp_average
 * @property string $selling_price_real
 * @property string $selling_price
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereHppAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereHppAverageReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail wherePromotionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereSellingPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereSellingPriceReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromotionDetail withoutTrashed()
 */
	class PromotionDetail extends \Eloquent {}
}

namespace App\Models\PurchaseOrder{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $purchase_return_id
 * @property string $supplier_id
 * @property string|null $branch_id
 * @property string|null $number
 * @property string $status
 * @property string $price
 * @property string $discount
 * @property string $grand_total
 * @property string|null $note
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PurchaseOrder\PurchaseOrderItem> $purchaseOrderItems
 * @property-read int|null $purchase_order_items_count
 * @property-read \App\Models\PurchaseRequisition\PurchaseRequisition|null $purchaseRequisition
 * @property-read \App\Models\Supplier\Supplier|null $supplier
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereGrandTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder wherePurchaseReturnId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereSupplierId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrder withoutTrashed()
 */
	class PurchaseOrder extends \Eloquent {}
}

namespace App\Models\PurchaseOrder{
/**
 * 
 *
 * @property string $id
 * @property string $purchase_order_id
 * @property string $purchase_requisition_item_id
 * @property string|null $purchase_return_index_id
 * @property string $product_unit_id
 * @property string $product_id
 * @property string $product_name
 * @property int $quantity
 * @property int $product_unit_quantity
 * @property int $quantity_bonus
 * @property int $quantity_accepted
 * @property int $quantity_less
 * @property int $quantity_return
 * @property int $quantity_total
 * @property int $quantity_detail
 * @property int $quantity_real
 * @property int $quantity_return_accepted
 * @property string $price
 * @property string $hna
 * @property string $ppn
 * @property string $hna_ppn
 * @property string $sub_total
 * @property string $discount
 * @property string $total
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Product\ProductUnit|null $productUnit
 * @property-read \App\Models\PurchaseOrder\PurchaseOrder|null $purchaseOrder
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereHna($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereHnaPpn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem wherePpn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereProductName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereProductUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereProductUnitQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem wherePurchaseOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem wherePurchaseRequisitionItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem wherePurchaseReturnIndexId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantityAccepted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantityBonus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantityDetail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantityLess($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantityReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantityReturn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantityReturnAccepted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereQuantityTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereSubTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseOrderItem withoutTrashed()
 */
	class PurchaseOrderItem extends \Eloquent {}
}

namespace App\Models\PurchaseRequisition{
/**
 * 
 *
 * @property string $id
 * @property string|null $purchase_order_id
 * @property string|null $purchase_return_id
 * @property string $user_id
 * @property string $number
 * @property string $status
 * @property string $company_id
 * @property string|null $branch_id
 * @property string|null $supplier_id
 * @property string $grand_total
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\PurchaseOrder\PurchaseOrder|null $purchaseOrder
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PurchaseRequisition\PurchaseRequisitionItem> $purchaseRequisitionItems
 * @property-read int|null $purchase_requisition_items_count
 * @property-read \App\Models\Supplier\Supplier|null $supplier
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereGrandTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition wherePurchaseOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition wherePurchaseReturnId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereSupplierId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisition withoutTrashed()
 */
	class PurchaseRequisition extends \Eloquent {}
}

namespace App\Models\PurchaseRequisition{
/**
 * 
 *
 * @property string $id
 * @property string|null $purchase_requisition_id
 * @property string|null $branch_id
 * @property string|null $company_id
 * @property string $product_id
 * @property string $product_name
 * @property string|null $unit_id
 * @property string|null $product_unit_id
 * @property int $quantity
 * @property int $quantity_detail
 * @property int $quantity_real
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Product\ProductUnit|null $productUnit
 * @property-read \App\Models\PurchaseRequisition\PurchaseRequisition|null $purchaseRequisition
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereProductName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereProductUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem wherePurchaseRequisitionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereQuantityDetail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereQuantityReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseRequisitionItem withoutTrashed()
 */
	class PurchaseRequisitionItem extends \Eloquent {}
}

namespace App\Models\PurchaseReturn{
/**
 * 
 *
 * @property string $id
 * @property string $purchase_order_id
 * @property string $supplier_id
 * @property string $branch_id
 * @property string $return_number
 * @property string $date
 * @property string $price
 * @property string $grand_total
 * @property string $type
 * @property string|null $description
 * @property string $status
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\PurchaseOrder\PurchaseOrder|null $purchaseOrder
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PurchaseReturn\PurchaseReturnIndex> $purchaseReturnsItems
 * @property-read int|null $purchase_returns_items_count
 * @property-read \App\Models\Supplier\Supplier|null $supplier
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereGrandTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn wherePurchaseOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereReturnNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereSupplierId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturn withoutTrashed()
 */
	class PurchaseReturn extends \Eloquent {}
}

namespace App\Models\PurchaseReturn{
/**
 * 
 *
 * @property string $id
 * @property string $purchase_return_id
 * @property string $purchase_order_item_id
 * @property string $product_unit_id
 * @property string $product_id
 * @property int $quantity
 * @property string $price
 * @property string $hna
 * @property string $ppn
 * @property string $hna_ppn
 * @property string $sub_total
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Product\ProductUnit|null $productUnit
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereHna($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereHnaPpn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex wherePpn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereProductUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex wherePurchaseOrderItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex wherePurchaseReturnId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereSubTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PurchaseReturnIndex withoutTrashed()
 */
	class PurchaseReturnIndex extends \Eloquent {}
}

namespace App\Models\Role{
/**
 * 
 *
 * @property string $id
 * @property string $role_id
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Spatie\Role|null $role
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleCompany withoutTrashed()
 */
	class RoleCompany extends \Eloquent {}
}

namespace App\Models\Service{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string $description
 * @property bool $is_active
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service withoutTrashed()
 */
	class Service extends \Eloquent {}
}

namespace App\Models\Service{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string $description
 * @property int $duration_days
 * @property string $price
 * @property bool $is_trial
 * @property bool $is_lifetime
 * @property bool $is_active
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service\ServiceMonthDetail> $serviceMonthDetails
 * @property-read int|null $service_month_details_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereDurationDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereIsLifetime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereIsTrial($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonth withoutTrashed()
 */
	class ServiceMonth extends \Eloquent {}
}

namespace App\Models\Service{
/**
 * 
 *
 * @property string $id
 * @property string $service_month_id
 * @property string $service_id
 * @property string $status
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail whereServiceMonthId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceMonthDetail withoutTrashed()
 */
	class ServiceMonthDetail extends \Eloquent {}
}

namespace App\Models\Spatie{
/**
 * 
 *
 * @property string $uuid
 * @property string $name
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Spatie\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission withoutRole($roles, $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Permission withoutTrashed()
 */
	class Permission extends \Eloquent {}
}

namespace App\Models\Spatie{
/**
 * 
 *
 * @property string $uuid
 * @property string $name
 * @property string|null $company_id
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Spatie\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role withoutTrashed()
 */
	class Role extends \Eloquent {}
}

namespace App\Models\StockOpname{
/**
 * 
 *
 * @property string $id
 * @property string $product_id
 * @property string|null $stock_opname_item_id
 * @property string|null $product_expired_date_id
 * @property int $quantity
 * @property int $quantity_system
 * @property int $quantity_difference
 * @property string $hpp_average
 * @property string $loss_value
 * @property string $excess_value
 * @property string|null $description
 * @property string|null $branch_id
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereExcessValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereHppAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereLossValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereProductExpiredDateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereQuantityDifference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereQuantitySystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereStockOpnameItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HistoryStockOpnameItem withoutTrashed()
 */
	class HistoryStockOpnameItem extends \Eloquent {}
}

namespace App\Models\StockOpname{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property \Illuminate\Support\Carbon $date
 * @property string|null $description
 * @property string|null $company_id
 * @property string|null $user_id
 * @property string|null $branch_id
 * @property string $status
 * @property int $order
 * @property numeric $total_loss_value
 * @property numeric $total_excess_value
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property string|null $approved_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $approvedBy
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StockOpname\StockOpnameItem> $stockOpnameItems
 * @property-read int|null $stock_opname_items_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereTotalExcessValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereTotalLossValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpname withoutTrashed()
 */
	class StockOpname extends \Eloquent {}
}

namespace App\Models\StockOpname{
/**
 * 
 *
 * @property string $id
 * @property string $stock_opname_id
 * @property string $product_id
 * @property string|null $product_expired_date_id
 * @property int $quantity
 * @property int $quantity_system
 * @property int $quantity_difference
 * @property string $hpp_average
 * @property string $loss_value
 * @property string $excess_value
 * @property string|null $description
 * @property string|null $branch_id
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereExcessValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereHppAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereLossValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereProductExpiredDateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereQuantityDifference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereQuantitySystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereStockOpnameId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StockOpnameItem withoutTrashed()
 */
	class StockOpnameItem extends \Eloquent {}
}

namespace App\Models\Supplier{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string|null $address
 * @property string|null $province
 * @property string|null $city
 * @property string|null $district
 * @property string|null $sub_district
 * @property string $company_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereProvince($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereSubDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier withoutTrashed()
 */
	class Supplier extends \Eloquent {}
}

namespace App\Models\SystemSetting{
/**
 * 
 *
 * @property string $id
 * @property int $tax
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting withoutTrashed()
 */
	class SystemSetting extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $code
 * @property string|null $code_consultation
 * @property string|null $doctor_id
 * @property string|null $doctor_name
 * @property string|null $poly_id
 * @property string|null $poly_name
 * @property string|null $date
 * @property string|null $day
 * @property string|null $control_doctor_id
 * @property string|null $number_recipe
 * @property string|null $patient_id
 * @property string|null $patient_company_role_id
 * @property string|null $payment_method_single_payment_id
 * @property string $single_payment_admin_fee
 * @property string $single_payment_payment_amount
 * @property string $single_payment_payment_real
 * @property bool $is_single_payment
 * @property string|null $branch_id
 * @property string $type_customer
 * @property string $type_doctor
 * @property string|null $patient_name
 * @property string $first_service_price
 * @property string $price_product_price
 * @property string $product_price
 * @property string $second_service_price
 * @property string $embalage
 * @property string $sub_total_price_embalage
 * @property string $sub_total_price
 * @property string|null $discount_id
 * @property string $discount_real
 * @property string $discount
 * @property string $discount_type
 * @property string $discount_value
 * @property string $sub_total_price_before_rounding
 * @property string $rounding
 * @property string $rounding_remainder
 * @property string $grand_total_price
 * @property string $grand_total_price_admin_fee
 * @property string $payment_amount
 * @property string $payment_change
 * @property string $remaining_bill
 * @property string|null $company_id
 * @property string|null $created_by
 * @property string $status
 * @property bool $is_take_medicine
 * @property string $consultation
 * @property string $type
 * @property bool $is_outside_pharmacy
 * @property string|null $note
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property bool|null $is_take_medicine
 * @property-read \App\Models\Branch\Branch|null $branch
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\User\ControlDoctor|null $controlDoctor
 * @property-read \App\Models\User|null $createdBy
 * @property-read \App\Models\User|null $doctor
 * @property-read \App\Models\User|null $patient
 * @property-read \App\Models\User\UserCompanyRole|null $patientCompanyRole
 * @property-read \App\Models\Poly\Poly|null $poly
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction\TransactionDetail> $transactionDetails
 * @property-read int|null $transaction_details_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction\TransactionPayment> $transactionPayments
 * @property-read int|null $transaction_payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction\TransactionRecipe> $transactionRecipes
 * @property-read int|null $transaction_recipes_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereBranchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCodeConsultation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereConsultation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereControlDoctorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDiscountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDiscountReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDiscountType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDiscountValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDoctorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDoctorName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereEmbalage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereFirstServicePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereGrandTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereGrandTotalPriceAdminFee($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereIsOutsidePharmacy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereIsSinglePayment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereIsTakeMedicine($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereNumberRecipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePatientCompanyRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePatientName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePaymentAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePaymentChange($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePaymentMethodSinglePaymentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePolyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePolyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction wherePriceProductPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereProductPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereRemainingBill($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereRounding($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereRoundingRemainder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereSecondServicePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereSinglePaymentAdminFee($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereSinglePaymentPaymentAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereSinglePaymentPaymentReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereSubTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereSubTotalPriceBeforeRounding($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereSubTotalPriceEmbalage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereTypeCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereTypeDoctor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction withoutTrashed()
 */
	class Transaction extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_id
 * @property string|null $product_id
 * @property string|null $name
 * @property int $quantity
 * @property string $price
 * @property string $sub_total_price
 * @property string|null $description
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Transaction\Transaction|null $transaction
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereSubTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionAction withoutTrashed()
 */
	class TransactionAction extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $transaction_action_id
 * @property string $transaction_id
 * @property string|null $product_package_id
 * @property string|null $product_id
 * @property int $quantity_real
 * @property int $quantity
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereProductPackageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereQuantityReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereTransactionActionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionActionDetail withoutTrashed()
 */
	class TransactionActionDetail extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_id
 * @property string|null $transaction_recipe_id
 * @property string $type
 * @property string $dosage_doctor
 * @property string $doctor_dosage_gram
 * @property int $dosage_drug
 * @property string|null $product_id
 * @property string|null $company_id
 * @property string $quantity_real
 * @property string $price
 * @property string $price_hpp
 * @property int $quantity
 * @property string $discount
 * @property string $sub_total_price
 * @property string $sub_total_price_hpp
 * @property bool $is_narcotic
 * @property string|null $user_asign_narcotic_id
 * @property string $type_transaction
 * @property bool $is_outside_pharmacy
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Transaction\Transaction|null $transaction
 * @property-read \App\Models\Transaction\TransactionRecipe|null $transactionRecipe
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereDoctorDosageGram($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereDosageDoctor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereDosageDrug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereIsNarcotic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereIsOutsidePharmacy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail wherePriceHpp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereQuantityReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereSubTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereSubTotalPriceHpp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereTransactionRecipeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereTypeTransaction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail whereUserAsignNarcoticId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetail withoutTrashed()
 */
	class TransactionDetail extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $transaction_detail_id
 * @property string $transaction_id
 * @property string|null $product_package_id
 * @property string|null $product_id
 * @property int $quantity_real
 * @property int $quantity
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereProductPackageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereQuantityReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereTransactionDetailId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDetailPackage withoutTrashed()
 */
	class TransactionDetailPackage extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $transaction_id
 * @property string|null $subjective
 * @property string|null $objective
 * @property string|null $assessment
 * @property string|null $plan
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereAssessment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereObjective($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis wherePlan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereSubjective($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionDiagnosis withoutTrashed()
 */
	class TransactionDiagnosis extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $transaction_id
 * @property string $icd10_id
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Icd\Icd10|null $icd10
 * @property-read \App\Models\Transaction\Transaction|null $transaction
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 whereIcd10Id($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd10 withoutTrashed()
 */
	class TransactionIcd10 extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $transaction_id
 * @property string $icd9_id
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Icd\Icd9|null $icd9
 * @property-read \App\Models\Transaction\Transaction|null $transaction
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 whereIcd9Id($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionIcd9 withoutTrashed()
 */
	class TransactionIcd9 extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $transaction_id
 * @property string $payment_method_id
 * @property string|null $description
 * @property float $admin_fee
 * @property float $payment_amount
 * @property float $payment_real
 * @property bool $is_single_payment
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\PaymentMethod\PaymentMethod|null $paymentMethod
 * @property-read \App\Models\Transaction\Transaction|null $transaction
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereAdminFee($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereIsSinglePayment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment wherePaymentAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment wherePaymentMethodId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment wherePaymentReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionPayment withoutTrashed()
 */
	class TransactionPayment extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $transaction_id
 * @property string|null $transaction_recipe_id
 * @property string|null $transaction_detail_id
 * @property string $product_id
 * @property string $product_name
 * @property int $quantity
 * @property string $price
 * @property string $total
 * @property string $hpp_average
 * @property string $hpp_total
 * @property string $profit
 * @property int $margin
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \App\Models\Transaction\Transaction|null $transaction
 * @property-read \App\Models\Transaction\TransactionDetail|null $transactionDetail
 * @property-read \App\Models\Transaction\TransactionRecipe|null $transactionRecipe
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereHppAverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereHppTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereMargin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereProductName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereProfit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereTransactionDetailId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereTransactionRecipeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProduct withoutTrashed()
 */
	class TransactionProduct extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string $transaction_id
 * @property string $date
 * @property string|null $description
 * @property string|null $before_photo
 * @property string|null $after_photo
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereAfterPhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereBeforePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionProofOfAction withoutTrashed()
 */
	class TransactionProofOfAction extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_id
 * @property string|null $medicine_type_id
 * @property int $numero_recipe
 * @property string $price_service_one
 * @property string|null $product_id
 * @property int $quantity
 * @property string $price
 * @property string $price_hpp
 * @property string $sub_total_price
 * @property string $sub_total_price_hpp
 * @property string|null $description
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\MedicineType\MedicineType|null $medicineType
 * @property-read \App\Models\Product\Product|null $product
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction\TransactionDetail> $transactionDetail
 * @property-read int|null $transaction_detail_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereMedicineTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereNumeroRecipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe wherePriceHpp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe wherePriceServiceOne($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereSubTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereSubTotalPriceHpp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipe withoutTrashed()
 */
	class TransactionRecipe extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_recipe_real_id
 * @property string|null $transaction_id
 * @property string|null $transaction_recipe_id
 * @property string|null $product_id
 * @property string|null $product_name
 * @property string|null $medicine_type_id
 * @property string|null $medicine_type_name
 * @property int $numero_recipe
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereMedicineTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereMedicineTypeName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereNumeroRecipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereProductName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereTransactionRecipeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereTransactionRecipeRealId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal withoutTrashed()
 */
	class TransactionRecipeReal extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_recipe_real_id
 * @property string|null $transaction_id
 * @property string|null $transaction_detail_id
 * @property string|null $product_id
 * @property string|null $product_name
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereProductName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereTransactionDetailId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereTransactionRecipeRealId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail withoutTrashed()
 */
	class TransactionRecipeRealDetail extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_id
 * @property string|null $transaction_recipe_id
 * @property string|null $product_id
 * @property string|null $product_name
 * @property string|null $medicine_type_id
 * @property string|null $medicine_type_name
 * @property int $numero_recipe
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereMedicineTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereMedicineTypeName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereNumeroRecipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereProductName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereTransactionRecipeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeReal withoutTrashed()
 */
	class TransactionRecipeReal extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_recipe_real_id
 * @property string|null $transaction_id
 * @property string|null $transaction_detail_id
 * @property string|null $product_id
 * @property string|null $product_name
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereProductName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereTransactionDetailId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereTransactionRecipeRealId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionRecipeRealDetail withoutTrashed()
 */
	class TransactionRecipeRealDetail extends \Eloquent {}
}

namespace App\Models\Transaction{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_id
 * @property string $user_id
 * @property string|null $date
 * @property string|null $hospital
 * @property string|null $doctor_name
 * @property string|null $description
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereDoctorName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereHospital($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransactionReference withoutTrashed()
 */
	class TransactionReference extends \Eloquent {}
}

namespace App\Models\Unit{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Unit withoutTrashed()
 */
	class Unit extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property string $id
 * @property string $name
 * @property string|null $email
 * @property string|null $username
 * @property string|null $phone
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $profile
 * @property string|null $company_id
 * @property int $order
 * @property string|null $alternative_contacts Alternative emails/phones for different contexts
 * @property string $type_user Type of user: employee, or patient
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company\Company> $companies
 * @property-read int|null $companies_count
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User\UserCompanyRole> $companyRoles
 * @property-read int|null $company_roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User\ControlDoctor> $controlDoctors
 * @property-read int|null $control_doctors_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\Patient\Patient|null $patient
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Spatie\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Spatie\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\User\UserDetail|null $userDetail
 * @property-read \App\Models\User\UserPrice|null $userPrice
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User companyChoice($companyId, $is_head = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User companyRole($roleName, $companyId)
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAlternativeContacts($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereProfile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTypeUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTrashed()
 */
	class User extends \Eloquent {}
}

namespace App\Models\User{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $product_id
 * @property string|null $description
 * @property string|null $transaction_id
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllergyMedicine withoutTrashed()
 */
	class AllergyMedicine extends \Eloquent {}
}

namespace App\Models\User{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $poly_id
 * @property string $day
 * @property string $start_time
 * @property string $end_time
 * @property int $max_patients
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor search($search)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereMaxPatients($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor wherePolyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ControlDoctor withoutTrashed()
 */
	class ControlDoctor extends \Eloquent {}
}

namespace App\Models\User{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string $role_id
 * @property string|null $role_company_id
 * @property string|null $company_id
 * @property string|null $medical_record_number Nomor rekam medis untuk pasien (bisa kosong untuk non-pasien)
 * @property bool $is_head Apakah role ini adalah kepala dari perusahaan atau tidak
 * @property bool $is_active Status aktif dari role ini
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @property-read \App\Models\Spatie\Role|null $role
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole companyRole($roleName, $companyId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereIsHead($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereMedicalRecordNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereRoleCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserCompanyRole withoutTrashed()
 */
	class UserCompanyRole extends \Eloquent {}
}

namespace App\Models\User{
/**
 * 
 *
 * @property string $id
 * @property string|null $transaction_id
 * @property string $user_id
 * @property string|null $date
 * @property string|null $doctor_id
 * @property string|null $poly_id
 * @property string|null $description
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereDoctorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule wherePolyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserControlSchedule withoutTrashed()
 */
	class UserControlSchedule extends \Eloquent {}
}

namespace App\Models\User{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $province_code Kode provinsi by one health
 * @property string|null $province
 * @property string|null $city_code Kode kabupaten by one health
 * @property string|null $city
 * @property string|null $district_code Kode kecamatan by one health
 * @property string|null $district
 * @property string|null $sub_district_code Kode kelurahan by one health
 * @property string|null $sub_district
 * @property string|null $postal_code
 * @property string|null $address Alamat lengkap pengguna
 * @property string $country
 * @property string|null $rt Kode RT by one health
 * @property string|null $rw Kode RW by one health
 * @property string $longitude Kode longitude by one health
 * @property string $latitude Kode latitude by one health
 * @property string $altitude Kode altitude by one health
 * @property string|null $ihs_number Nomor IHS untuk pasien (bisa kosong untuk non-pasien)
 * @property string|null $identity_card Foto / path file kartu identitas (KTP, BPJS, dll)
 * @property string|null $blood_group Golongan darah (jika tersedia)
 * @property string|null $administrative_gender Jenis kelamin administratif, mengacu pada terminologi AdministrativeGender
 * @property string|null $birth_date Tanggal lahir
 * @property string|null $deceased_date Tanggal kematian (jika pasien sudah meninggal)
 * @property string|null $marital_status Status pernikahan sipil, mengacu pada terminologi Marital Status Codes
 * @property string $status Status akun pengguna
 * @property string|null $sip_number Nomor Surat Izin Praktik (hanya untuk dokter)
 * @property string|null $specialization Spesialisasi dokter
 * @property string $doctor_type Tipe dokter (umum atau spesialis)
 * @property string $type Tipe dokter (in house atau out house)
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereAdministrativeGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereAltitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereBloodGroup($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereCityCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereDeceasedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereDistrictCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereDoctorType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereIdentityCard($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereIhsNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereMaritalStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereProvince($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereProvinceCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereRt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereRw($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereSipNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereSpecialization($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereSubDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereSubDistrictCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail withoutTrashed()
 */
	class UserDetail extends \Eloquent {}
}

namespace App\Models\User{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $insurance_number Nomor asuransi pasien (jika ada)
 * @property string|null $insurance_type Tipe asuransi pasien (jika ada)
 * @property string|null $insurance_company Perusahaan asuransi pasien (jika ada)
 * @property string|null $insurance_expiry_date Tanggal kedaluwarsa asuransi pasien (jika ada)
 * @property string|null $insurance_status Status asuransi pasien (aktif/non-aktif)
 * @property string|null $insurance_card Foto / path file kartu asuransi (jika ada)
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereInsuranceCard($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereInsuranceCompany($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereInsuranceExpiryDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereInsuranceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereInsuranceStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereInsuranceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserInsurance withoutTrashed()
 */
	class UserInsurance extends \Eloquent {}
}

namespace App\Models\User{
/**
 * 
 *
 * @property string $id
 * @property string $user_id
 * @property string|null $price_doctor Harga untuk dokter, bisa kosong jika tidak ada harga
 * @property string|null $incentive_sale Incentive untuk Sales, bisa kosong jika tidak ada
 * @property string|null $incentive_cashier Incentive untuk Kasir, bisa kosong jika tidak ada
 * @property string|null $company_id
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereIncentiveCashier($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereIncentiveSale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice wherePriceDoctor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserPrice withoutTrashed()
 */
	class UserPrice extends \Eloquent {}
}

