<?php

namespace App\Console\Commands\Api;

use Exception;
use Throwable;
use Illuminate\Console\Command;
use App\Models\Api\ApiOutboxTask;
use Illuminate\Support\Facades\DB;
use App\Services\System\ApiOutboxTask\ApiOutboxTaskService;

class ApiOutbox extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:api-outbox';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command Executionn Of Pending API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $api_outbox     = ApiOutboxTask::where('status', 'pending')->first();
        $model_class    = $api_outbox?->model_class;
        $model_id       = $api_outbox?->model_id;
        $service_class  = $api_outbox?->service_class;
        $service_method = $api_outbox?->service_method;
        $request        = json_decode($api_outbox?->request_body, true);
        $model = $api_outbox?->model_class::find($api_outbox?->model_id);

        // dd($api_outbox, $model_class, $model_id, $service_class, $service_method, $request, $model);

        if (!$api_outbox) return;

        try {
            DB::beginTransaction();
                $api_outbox->update([
                    'status' => 'process'
                ]);

                app($service_class)->$service_method($model, false, $request);

                $api_outbox->update([
                    'status' => 'success'
                ]);
            DB::commit();
        } catch (Throwable $th) {
            DB::rollBack();
            $api_outbox->update([
                'status' => 'failed'
            ]);
            $request = [
                'model_class'   => $api_outbox->model_class,
                'model_id'      => $api_outbox->model_id,
                'service_class' => $api_outbox->service_class,
                'service_method'=> $api_outbox->service_method,
                'request_body'  => $api_outbox->request_body,
                'status'        => 'pending',
                'execution'     => $api_outbox->execution + 1,
            ];

            app(ApiOutboxTaskService::class)->createApiOutbox($request);

        }
    }
}
