<?php

namespace App\Services\System\OutPatient;

use App\Models\Company\Company;
use App\Models\Patient\Patient;
use Exception;
use Illuminate\Support\Facades\DB;
use Throwable;

class EncounterService
{
    /**
     * Create a new class instance.
     */
    public function createEncounter($body)
    {
        $patient = Patient::find($body['patient_id']);
        
        $company = Company::find($body['company_id']);
        try {
            DB::beginTransaction();

            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            throw new \Exception(json_encode([
                'error_message' => $th->getMessage(),
                'file'          => $th->getFile(),
                'line'          => $th->getLine(),
            ]));
        }
    }
}
