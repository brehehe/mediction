<?php

namespace App\Livewire\Admin\Report\Stock;

use App\Traits\Product\ProductStockTrait;
use Livewire\Component;
use Livewire\WithPagination;

class AdminReportStockIndex extends Component
{
    use ProductStockTrait, WithPagination;
    protected $queryString = [
        // 'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];
    public $search = '';
    public $perPage = 5;

    public function render()
    {
        return view(
        'livewire.admin.report.stock.admin-report-stock-index',
            [
                'products' => $this->getProductStocks(),
            ]
        )
            ->extends('layout.app')
            ->section('content');
    }
}
