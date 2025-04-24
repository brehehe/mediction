<?php

namespace App\Livewire\Admin\Purchase\Draft\MailOrder;

use App\Helpers\AlertHelper;
use App\Models\Product\ProductCategory;
use App\Models\Product\ProductFactory;
use App\Models\Product\ProductRack;
use App\Models\Product\ProductType;
use App\Traits\Product\ProductTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Illuminate\Support\Str;

class AdminPurchaseDraftMailOrderIndex extends Component
{
    use ProductTrait;

    public $registration_path;
    public $sku_number;
    public $name;
    public $description;
    public $product_category_id;
    public $product_factory_id;
    public $product_rack_id;
    public $product_type_id;
    public $is_narcotics;
    public $medicine_dosage;
    public $dosage_unit;
    public $minimun_stock;
    public $safety_stock;
    public $maximum_stock;


    public $productCategorys = [];
    public $productFactorys = [];
    public $productRacks = [];
    public $productTypes = [];

    // Product Category

    public $name_category;
    public $description_category;
    public $normal_category;
    public $recipe_category;
    public $price_category;

    // Product Rack
    public $name_rack;
    public $description_rack;

    public function mount()
    {
        $this->productCategorys = $this->getProductCategorys();
        $this->productFactorys = $this->getProductFactorys();
        $this->productRacks = $this->getProductRacks();
        $this->productTypes = $this->getProductTypes();
    }

    public function openModal($modalId)
    {
        $this->dispatch('open-modal', ['id' => $modalId]);
    }

    public function closeModal($modalId)
    {
        $this->dispatch('close-modal', ['id' => $modalId]);
    }

    public function openModalProduct($modalId) {
        $this->dispatch('close-modal', ['id' => 'modal']);

        $this->dispatch('open-modal', ['id' => $modalId]);
    }

    public function closeModalProduct($modalId) {
        $this->dispatch('close-modal', ['id' =>$modalId]);
        $this->dispatch('open-modal', ['id' => 'modal']);
    }

    public function openModalCategory($modalId) {
        $this->reset(['productCategorys']);
        $this->productCategorys = $this->getProductCategorys();
        $this->dispatch('close-modal', ['id' =>'modalProductNew']);
        $this->dispatch('open-modal', ['id' => $modalId]);
    }

    public function closeModalCategory($modalId) {
        $this->reset(['productCategorys']);
        $this->productCategorys = $this->getProductCategorys();
        $this->dispatch('close-modal', ['id' => $modalId]);
        $this->dispatch('open-modal', ['id' =>'modalProductNew']);
    }

    public function openModalRack($modalId) {
        $this->dispatch('close-modal', ['id' =>'modalProductNew']);
        $this->dispatch('open-modal', ['id' => $modalId]);
    }

    public function closeModalRack($modalId) {
        $this->dispatch('close-modal', ['id' => $modalId]);
        $this->dispatch('open-modal', ['id' =>'modalProductNew']);
    }

    public function submitCategory() {
        $this->validate([
            'name_category' => 'required',
            'description_category' => 'nullable',
            'normal_category' => 'min:0|max:100',
            'recipe_category' => 'min:0|max:100',
            'price_category' =>'nullable'
        ]);

        try {
            DB::beginTransaction();

            $price_category = intval(Str::replace('.','',$this->price_category));
            $normal_category = intval(Str::replace('.','',$this->normal_category));
            $recipe_category = intval(Str::replace('.','',$this->recipe_category));

            $productCategory = ProductCategory::create(
                [
                    'name' => $this->name_category,
                    'description' => $this->description_category,
                    'normal' => $normal_category ?? 0,
                    'recipe' => $recipe_category ?? 0,
                    'price' => $price_category,
                    'company_id' => auth()->user()->company_id,
                ]
            );

            DB::commit();
            $this->dispatch('close-modal', ['id' => 'modal']);
            $this->reset(['name_category','description_category','normal_category','recipe_category','price_category']);
            $this->closeModalCategory('modalCategory');

            $this->product_category_id = $productCategory->id;

            return AlertHelper::success('Berhasil', 'Data berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving product category', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return AlertHelper::error('Gagal', 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    public function submitRack() {
        $this->validate([
            'name_rack' => 'required',
            'description_rack' => 'nullable',
        ]);

        try {
            DB::beginTransaction();

            ProductRack::create(
                [
                    'name' => $this->name_rack,
                    'description' => $this->description_rack,
                    'company_id' => auth()->user()->company_id,
                ]
            );

            DB::commit();
            $this->closeModalCategory('modalRack');
            $this->reset(['name_rack','description_rack']);
            return AlertHelper::success('Berhasil', 'Data berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving product rack', [
                'id' => $this->data_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return AlertHelper::error('Gagal', 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    public function render()
    {
        return view('livewire.admin.purchase.draft.mail-order.admin-purchase-draft-mail-order-index')
            ->extends('layout.app')
            ->section('content');
    }
}
