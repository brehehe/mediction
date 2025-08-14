<?php

namespace App\Services\System\ApiOutboxTask;

use App\Models\Api\ApiOutboxTask;

class ApiOutboxTaskService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Undocumented function
     *
     * @param [type] $request
     * @return void
     */
    public function createApiOutbox($request)
    {
        ApiOutboxTask::create([
            'model_class'    => $request['model_class'] ?? null,
            'model_id'       => $request['model_id'] ?? null,
            'service_class'  => $request['service_class'] ?? null,
            'service_method' => $request['service_method'] ?? null,
            'request_body'   => $request['request_body'] ?? null,
            'response_body'  => $request['response_body'] ?? null,
            'status'         => $request['status'] ?? 'pending',
            'loop'           => $request['loop'] ?? 0,
        ]);
    }
}
