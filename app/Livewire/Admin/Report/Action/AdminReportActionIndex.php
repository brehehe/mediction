<?php

namespace App\Livewire\Admin\Report\Action;

use App\Models\Transaction\TransactionDetail;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AdminReportActionIndex extends Component
{
    use WithPagination;

    public $nurse_id;
    public $doctor_id;
    public $perPage = 10;
    public $nurses = [];
    public $doctors = [];

    protected $queryString = [
        'nurse_id' => ['except' => ''],
        'doctor_id' => ['except' => ''],
    ];

    public function mount()
    {
        $this->nurses = User::whereIn('id', TransactionDetail::whereNotNull('nurse_id')->distinct()->pluck('nurse_id'))
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $this->doctors = User::whereIn('id', TransactionDetail::whereNotNull('doctor_id')->distinct()->pluck('doctor_id'))
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    public function render()
    {
        $details = TransactionDetail::query()
            ->whereNull('transaction_recipe_id')
            ->whereNull('odontogram_code')
            ->when($this->nurse_id, function ($query) {
                $query->where('nurse_id', $this->nurse_id);
            })
            ->when($this->doctor_id, function ($query) {
                $query->where('doctor_id', $this->doctor_id);
            })
            ->with(['product:id,sku_number,name,description,company_id', 'nurse:id,name', 'doctor:id,name', 'transaction:id,code,created_at'])
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.admin.report.action.admin-report-action-index', [
            'details' => $details
        ])
        ->extends('layout.app')
        ->section('content');
    }
}
