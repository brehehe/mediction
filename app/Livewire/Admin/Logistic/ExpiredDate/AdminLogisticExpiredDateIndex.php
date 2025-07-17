<?php

namespace App\Livewire\Admin\Logistic\ExpiredDate;

use App\Models\Product\Product;
use App\Models\Product\ProductExpiredDate;
use Auth;
use Livewire\Component;
use Livewire\WithPagination;

class AdminLogisticExpiredDateIndex extends Component
{

    use WithPagination;
    protected $queryString = [
        // 'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];
    public $search = '';
    public $perPage = 5;
    public $start_date;
    public $end_date;
    public $products = [];
    public $product_id;

    public function mount()
    {
        $this->start_date = now()->startOfMonth()->format('Y-m-d');
        $this->end_date = now()->endOfMonth()->format('Y-m-d');
        $this->products = Product::select('name', 'id')->where('company_id', Auth::user()->company_id)->get()->pluck('name', 'id'); // Assuming you will fetch products here if needed
    }
    public function resetDates()
    {
        $this->reset(['start_date', 'end_date']);
    }
    public function render()
    {
        $products = ProductExpiredDate::search($this->search)
            ->with('product:id,name,sku_number,unit_id', 'company:id,name', 'branch:id,name', 'product.unit:id,name'); // Assuming you will fetch products here if needed

        if ($this->product_id) {
            $products->where('product_id', $this->product_id);
        }


        if ($this->start_date && $this->end_date) {
            $products->whereBetween('expired_date', [$this->start_date, $this->end_date]);
        }

        return view('livewire.admin.logistic.expired-date.admin-logistic-expired-date-index', [
            'productExpiredDates' => $products->paginate($this->perPage),
        ])
            ->extends('layout.app')
            ->section('content');
    }
}
