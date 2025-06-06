<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\UpdateCreateCompany;
use App\Models\Company\Company;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class TestingController extends BaseController
{
    //
    public function postPutCompany(UpdateCreateCompany $request)
    {
        dd($request->all());
        $validatedData = $request->validated();



        try {

        } catch (Exception | Throwable $th) {
            $error = [
                'message' => $th->getMessage(),
                'file'    => $th->getFile(),
                'line'    => $th->getLine(),
            ];
            Log::error('Ada Kesalahaan saat postPutOrganization', $error);
            return $this->sendError('Ada Kesalahaan saat postPutOrganization', $error, 500);
        }
    }
}
