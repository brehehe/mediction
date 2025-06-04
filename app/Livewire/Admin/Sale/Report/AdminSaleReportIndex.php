<?php

namespace App\Livewire\Admin\Sale\Report;

use App\Models\Transaction\Transaction;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\WithPagination;

class AdminSaleReportIndex extends Component
{
    use WithPagination;
    protected $queryString = [
        // 'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];
    public $search = '';
    public $perPage = 5;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function mount()
    {
        Session::forget('transaction_id');
    }

    public function edit($id)
    {
        Session::put('transaction_id', $id);
        return redirect()->route('user.sale.report-sale.detail');
    }

    public function render()
    {
        $transaction = Transaction::search($this->search)
        ->select('id','code','branch_id','company_id','patient_name','sub_total_price','discount_value','grand_total_price','type','status')
            ->where('company_id', auth()->user()->company_id)
            ->with(['branch:id,name', 'company:id,name'])
            ->where('status','completed')
            ->orderBy('order', 'desc');

        return view('livewire.admin.sale.report.admin-sale-report-index',[
            'transactions' => $transaction->paginate($this->perPage),
        ])
        ->extends('layout.app')
        ->section('content');
    }
}
