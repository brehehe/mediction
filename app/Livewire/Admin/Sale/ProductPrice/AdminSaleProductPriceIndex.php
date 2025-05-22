<?php

namespace App\Livewire\Admin\Sale\ProductPrice;

use App\Traits\Product\ProductPriceTrait;
use Livewire\Component;
use Livewire\WithPagination;

class AdminSaleProductPriceIndex extends Component
{
    use WithPagination, ProductPriceTrait;
    protected $queryString = [
        'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];
    public $search = '';
    public $perPage = 5;

    public function updatingSearch()
    {
        $this->resetPage();
    }


    public function render()
    {
        return view('livewire.admin.sale.product-price.admin-sale-product-price-index',[
            'productPrices' => $this->getProductPriceUpdates()->paginate($this->perPage),
        ])
        ->extends('layout.app')
        ->section('content');
    }
}
