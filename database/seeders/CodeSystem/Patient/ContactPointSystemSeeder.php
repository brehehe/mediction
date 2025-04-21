<?php

namespace Database\Seeders\CodeSystem\Patient;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Master\CodeSystem\Patient\ContactPointSystem;

class ContactPointSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $datas = [
            [
                'code'       => 'phone',
                'display'    => 'Phone',
                'definition' => 'The value is a telephone number used for voice calls. Use of full international numbers starting with + is recommended to enable automatic dialing support but not required.',
            ],
            [
                'code'       => 'fax',
                'display'    => 'Fax',
                'definition' => 'The value is a fax machine. Use of full international numbers starting with + is recommended to enable automatic dialing support but not required.',
            ],
            [
                'code'       => 'email',
                'display'    => 'Email',
                'definition' => 'The value is an email address.',
            ],
            [
                'code'       => 'pager',
                'display'    => 'Pager',
                'definition' => 'AThe value is a pager number. These may be local pager numbers that are only usable on a particular pager system.',
            ],
            [
                'code'       => 'url',
                'display'    => 'URL',
                'definition' => 'A contact that is not a phone, fax, pager or email address and is expressed as a URL. This is intended for various institutional or personal contacts including web sites, blogs, Skype, Twitter, Facebook, etc. Do not use for email addresses.',
            ],
            [
                'code'       => 'sms',
                'display'    => 'SMS',
                'definition' => 'A contact that can be used for sending a sms message (e.g. mobile phones, some landlines).',
            ],
            [
                'code'       => 'other',
                'display'    => 'Other',
                'definition' => 'A contact that is not a phone, fax, page or email address and is not expressible as a URL. E.g. Internal mail address. This SHOULD NOT be used for contacts that are expressible as a URL (e.g. Skype, Twitter, Facebook, etc.) Extensions may be used to distinguish "other" contact types.',
            ],
        ];

        foreach ($datas as $key => $value) {
            ContactPointSystem::create([
                'code'       => Str::lower($value['code']),
                'display'    => $value['display'],
                'definition' => $value['definition'],
            ]);
        }
    }
}
