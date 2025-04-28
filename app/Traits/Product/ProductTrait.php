<?php

namespace App\Traits\Product;

use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Product\ProductCategory;
use App\Models\Product\ProductFactory;
use App\Models\Product\ProductRack;
use App\Models\Product\ProductType;
use App\Models\Product\ProductUnit;
use App\Models\PurchaseRequisition\PurchaseRequisitionItem;
use App\Models\Unit\Unit;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

trait ProductTrait
{
    use WithPagination;

    public function getProductCategorys()
    {
        return ProductCategory::select('id', 'name')->orderBy('name', 'asc')->where('company_id', Auth::user()->company_id)->get()->toArray();
    }

    public function getProductFactorys()
    {
        return ProductFactory::select('id', 'name')->orderBy('name', 'asc')->where('company_id', Auth::user()->company_id)->get()->toArray();
    }

    public function getProductRacks()
    {
        return ProductRack::select('id', 'name')->orderBy('name', 'asc')->where('company_id', Auth::user()->company_id)->get()->toArray();
    }

    public function getProductTypes()
    {
        return ProductType::select('id', 'name')->orderBy('name', 'asc')->get()->toArray();
    }

    public function getUnits()
    {
        return Unit::select('id', 'name')->orderBy('name', 'asc')->get()->toArray();
    }

    public function getProductPaginates()
    {
        $products = Product::search($this->searchProduct)
            ->select('id', 'sku_number', 'name', 'description', 'company_id')
            ->with('company:id,name');

        $company = Company::where('id', Auth::user()->company_id)->first();

        if (! $company->is_main) {
            $products->where('company_id', $company->id);
        }

        return $products->orderBy('name', 'asc')->paginate($this->perPageProduct, ['*'], 'pageProduct');
    }

    public function getProducts()
    {
        $products = Product::search($this->searchProduct)
            ->select('id', 'sku_number', 'name', 'description', 'company_id')
            ->with('company:id,name');

        $company = Company::where('id', Auth::user()->company_id)->first();

        if (! $company->is_main) {
            $products->where('company_id', $company->id);
        }

        return $products->orderBy('name', 'asc')->get();
    }

    public function getProductsProperty()
    {
        return $this->getProductPaginates(); // gunakan method reusable
    }

    public function generateSkuNumber()
    {
        do {
            $this->sku_number = random_int(00000000000001, 99999999999999);
        } while (strlen(strval($this->sku_number)) < 14 || Product::where('company_id', Auth::user()->company_id)->where('sku_number', $this->sku_number)->first());
    }

    public function generateUpdatePurchaseUnit()
    {
        $purchaseRequisitionItems = PurchaseRequisitionItem::whereNotNull('product_unit_id')->where('company_id', Auth::user()->company_id)->where('status', 'draft')->get();

        if (count($purchaseRequisitionItems) < 1) {
            return;
        }
        foreach ($purchaseRequisitionItems as $purchaseRequisitionItem) {
            $quantity_detail = 0;
            $quantity_real = 0;

            $productUnit = ProductUnit::findOrFail($purchaseRequisitionItem->product_unit_id);
            if ($purchaseRequisitionItem->product_unit_id) {

                $quantityProdukUnit = $productUnit->quantity;
                $quantityProdukPurchaseRequisitionItem = $purchaseRequisitionItem->quantity;

                $quantity_detail = ceil($quantityProdukPurchaseRequisitionItem / $quantityProdukUnit);
                $quantity_real = $quantity_detail * $quantityProdukUnit;
            }

            // $purchaseRequisitionItem->product_unit_id = $productUnit->id;
            $purchaseRequisitionItem->quantity_detail = $quantity_detail;
            $purchaseRequisitionItem->quantity_real = $quantity_real;
            $purchaseRequisitionItem->save();
        }
    }
}
