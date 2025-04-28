<?php

namespace Database\Seeders\CodeSystem\Encounter;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Master\CodeSystem\Encounter\EncounterStatus;

class EncounterStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $datas = [
            [
                'code'       => 'planned',
                'display'    => 'Planned',
                'definition' => 'The Encounter has not yet started.',
            ],
            [
                'code'       => 'in-progress',
                'display'    => 'In Progress',
                'definition' => 'The Encounter has begun and the patient is present / the practitioner and the patient are meeting.',
            ],
            [
                'code'       => 'on-hold',
                'display'    => 'On Hold',
                'definition' => 'The Encounter has begun, but is currently on hold, e.g. because the patient is temporarily on leave.',
            ],
            [
                'code'       => 'discharged',
                'display'    => 'Discharged',
                'definition' => 'The Encounter has been clinically completed, the patient has been discharged from the facility or the visit has ended, and the patient may have departed (refer to subjectStatus). While the encounter is in this status, administrative activities are usually performed, collating all required documentation and charge information before being released for billing, at which point the status will move to completed.',
            ],
            [
                'code'       => 'completed',
                'display'    => 'Completed',
                'definition' => 'The Encounter has ended.',
            ],
            [
                'code'       => 'cancelled',
                'display'    => 'Cancelled',
                'definition' => 'The Encounter has ended before it has begun.',
            ],
            [
                'code'       => 'discontinued',
                'display'    => 'Discontinued',
                'definition' => 'The Encounter has started, but was not able to be completed. Further action may need to be performed, such as rescheduling appointments related to this encounter.',
            ],
            [
                'code'       => 'entered-in-error',
                'display'    => 'Entered in Error',
                'definition' => "This instance should not have been part of this patient's medical record.",
            ],
            [
                'code'       => 'unknown',
                'display'    => 'Unknown',
                'definition' => "The encounter status is unknown. Note that 'unknown' is a value of last resort and every attempt should be made to provide a meaningful value other than 'unknown'.",
            ]
        ];

        foreach ($datas as $key => $value) {
            EncounterStatus::create([
                'code'       => Str::lower($value['code']),
                'display'    => $value['display'],
                'definition' => $value['definition'],
            ]);
        }
    }
}
