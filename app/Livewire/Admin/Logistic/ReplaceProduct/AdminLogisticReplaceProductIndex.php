<?php

namespace App\Livewire\Admin\Logistic\ReplaceProduct;

use App\Helpers\AlertHelper;
use App\Imports\ProductImport;
use App\Traits\Product\ProductStockTrait;
use Livewire\Component;
use Livewire\WithPagination;
use Log;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Livewire\WithFileUploads;

class AdminLogisticReplaceProductIndex extends Component
{
    use ProductStockTrait, WithPagination, WithFileUploads;
    protected $queryString = [
        // 'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];
    public $search = '';
    public $perPage = 5;
    public $import;

    public function openModal()
    {
        return $this->dispatch('open-modal', ['id' => 'modal']);
    }

    public function closeModal()
    {
        $this->reset(['import']);
        return $this->dispatch('close-modal', ['id' => 'modal']);
    }

    public function saveImport()
    {
        $this->validate([
            'import' => 'required|file|mimes:xlsx,xls|max:10240', // Max 10MB
        ]);

        try {
            DB::beginTransaction();
            $file = $this->import;
            $import = new ProductImport();
            Excel::import($import, $file);
            $results = $import->getResults();
            DB::commit();
            $this->closeModal();
            AlertHelper::success('Berhasil', 'Sesuaikan Produk Berhasil!');
            return;
        } catch (\Exception $e) {
            DB::rollBack();
            AlertHelper::error('Gagal', 'Terjadi kesalahan saat mengimpor data. Silakan coba lagi.');
            Log::error('Replace Product Import failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);

            return;
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.logistic.replace-product.admin-logistic-replace-product-index',
            [
                'products' => $this->getProductStocks(),
            ]
        )
            ->extends('layout.app')
            ->section('content');
    }
}
