<?php

namespace App\Livewire\Admin\Master\Action;

use App\Helpers\AlertHelper;
use App\Models\Branch\Branch;
use App\Models\Product\Product;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductType;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class AdminMasterActionIndex extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
    ];
    public $search = '';
    public $perPage = 5;
    public $data_id = null;
    public $name;
    public $description;
    public $hpp_average;
    public $product_type_id;
    public $price;
    public $type_incentive_nurse;
    public $type_incentive_doctor;
    public $incentive_nurse;
    public $incentive_doctor;


    public function mount()
    {
        $this->product_type_id = ProductType::where('name', 'Tindakan')->first()->id;
    }

    public function openModal()
    {
        return $this->dispatch('open-modal', ['id' => 'modal']);
    }

    public function closeModal($modal)
    {
        $this->reset([
            'data_id',
            'name',
            'description',
            'hpp_average',
            'price',
            'type_incentive_nurse',
            'type_incentive_doctor',
            'incentive_nurse',
            'incentive_doctor',
        ]);
        return $this->dispatch('close-modal', ['id' => $modal]);
    }

    public function edit($id)
    {
        $this->data_id = $id;
        $product = Product::find($id);
        if ($product) {
            $this->name = $product->name;
            $this->description = $product->description;
            $this->product_type_id = $product->product_type_id;
            $this->type_incentive_nurse = $product->type_incentive_nurse;
            $this->type_incentive_doctor = $product->type_incentive_doctor;
            $this->incentive_doctor = $product->incentive_doctor;
            $this->incentive_nurse = $product->incentive_nurse;

            $productPrice = ProductPrice::where('product_id', $id)->where('company_id', auth()->user()->company_id)->where('is_updated', true)->first();
            if ($productPrice) {
                $this->hpp_average = number_format($productPrice->hpp_average, 0, ',', '.');
                $this->price = number_format($productPrice->price, 0, ',', '.');
            }
        }
        $this->openModal();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'hpp_average' => 'required',
            'price' => 'required',
            'type_incentive_nurse' => 'required|in:percentage,rupiah',
            'type_incentive_doctor' => 'required|in:percentage,rupiah',
            'incentive_nurse' => 'nullable',
            'incentive_doctor' => 'nullable',
        ]);

        $product = Product::updateOrCreate(
            ['id' => $this->data_id],
            [
                'name' => $this->name,
                'description' => $this->description,
                'product_type_id' => $this->product_type_id,
                'company_id' => auth()->user()->company_id,
                'is_non_stock' => true,
                'branch_id' => Branch::where('company_id', auth()->user()->company_id)->first()->id ?? null,
                'type_incentive_nurse' => $this->type_incentive_nurse,
                'type_incentive_doctor' => $this->type_incentive_doctor,
                'incentive_nurse' => intval(Str::replace('.', '', $this->incentive_nurse)),
                'incentive_doctor' => intval(Str::replace('.', '', $this->incentive_doctor)),
            ]
        );

        ProductPrice::updateOrCreate(
            [
                'product_id' => $product->id,
                'company_id' => auth()->user()->company_id,
                'branch_id' => Branch::where('company_id', auth()->user()->company_id)->first()->id ?? null,
            ],
            [
                'hpp_average' => intval(Str::replace('.', '', $this->hpp_average)),
                'price' => intval(Str::replace('.', '', $this->price)),
                'is_updated' => true,
            ]
        );

        $this->closeModal('modal');
        return AlertHelper::success('Berhasil', 'Data tindakan berhasil disimpan.');
    }

    public function confirmDelete($id)
    {
        return AlertHelper::confirmDelete('delete', 'Apakah Anda yakin ingin menghapus tindakan ini?', $id);
    }

    public function delete($id)
    {
        $product = Product::find($id[0]);
        if ($product) {
            $product->delete();
            return AlertHelper::success('Berhasil', 'Tindakan berhasil dihapus.');
        }
        return AlertHelper::error('Gagal', 'Tindakan tidak ditemukan.');
    }

    public function render()
    {
        $products = Product::where('product_type_id', $this->product_type_id)
            ->select('id', 'name', 'description')
            ->where('is_non_stock', true)
            ->with(['productPrice:product_id,hpp_average,price'])
            ->search($this->search)
            ->orderBy('name');

        return view('livewire.admin.master.action.admin-master-action-index', [
            'products' => $products->paginate($this->perPage),
        ])
            ->extends('layout.app')
            ->section('content');
    }

    public function updatedTypeIncentiveDoctor()
    {
        $this->incentive_doctor = 0; // Reset to 0 if switching to percentage
    }

    public function updatedTypeIncentiveNurse()
    {
        $this->incentive_nurse = 0; // Reset to 0 if switching to percentage
    }

    public function updatedIncentiveDoctor()
    {
        $incentive_doctor = intval(Str::replace('.', '', $this->incentive_doctor));
        // Jika tipe insentif adalah percentage, pastikan nilainya tidak lebih dari 100
        if ($this->type_incentive_doctor == 'percentage' && $incentive_doctor > 100) {
            $this->incentive_doctor = 100;
        } else {
            $this->incentive_doctor = number_format($incentive_doctor, 0, ',', '.');
        }
    }

    public function updatedIncentiveNurse()
    {
        $incentive_nurse = intval(Str::replace('.', '', $this->incentive_nurse));
        // Jika tipe insentif adalah percentage, pastikan nilainya tidak lebih dari 100
        if ($this->type_incentive_nurse == 'percentage' && $incentive_nurse > 100) {
            $this->incentive_nurse = 100;
        } else {
            $this->incentive_nurse = number_format($incentive_nurse, 0, ',', '.');
        }
    }
}
