<?php

namespace App\Services\System\Deployment;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Throwable;

use function PHPUnit\Framework\throwException;

class PatientService
{
    public function createPatient($body)
    {
        dd($body);
        try {
            DB::beginTransaction();
                // $user =  User::create([
                //     // 'name'
                // ]);
            DB::commit();
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}

