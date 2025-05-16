<?php

namespace App\Livewire\Admin\Logistic\StockProduct;

use Livewire\Component;

class AdminLogisticStockProductIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.logistic.stock-product.admin-logistic-stock-product-index')
        ->extends('layout.app')
        ->section('content');
    }
}
