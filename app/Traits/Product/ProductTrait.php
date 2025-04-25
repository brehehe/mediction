<?php

namespace App\Traits\Product;

use App\Models\Company\Company;
use App\Models\Product\Product;
use App\Models\Product\ProductCategory;
use App\Models\Product\ProductFactory;
use App\Models\Product\ProductRack;
use App\Models\Product\ProductType;
use App\Models\Unit\Unit;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

trait ProductTrait
{
    use WithPagination;

    public function getProductCategorys()
    {
       return ProductCategory::select('id','name')->where('company_id', Auth::user()->company_id)->get()->toArray();
    }
    public function getProductFactorys()
    {
       return ProductFactory::select('id','name')->where('company_id', Auth::user()->company_id)->get()->toArray();
    }
    public function getProductRacks()
    {
       return ProductRack::select('id','name')->where('company_id', Auth::user()->company_id)->get()->toArray();
    }
    public function getProductTypes()
    {
       return ProductType::select('id','name')->get()->toArray();
    }
    public function getUnits()
    {
       return Unit::select('id','name')->get()->toArray();
    }

    public function getProductPaginates()
    {
        $products = Product::search($this->searchProduct)
            ->select('id','sku_number','name','description','company_id')
            ->with('company:id,name');

        $company = Company::where('id', Auth::user()->company_id)->first();

        if (!$company->is_main) {
            $products->where('company_id', $company->id);
        }

        return $products->paginate($this->perPageProduct, ['*'], 'pageProduct');
    }

    public function getProducts(){
        $products = Product::search($this->searchProduct)
        ->select('id','sku_number','name','description','company_id')
        ->with('company:id,name');

        $company = Company::where('id', Auth::user()->company_id)->first();

        if (!$company->is_main) {
            $products->where('company_id', $company->id);
        }
        return $products->get();
    }

    public function getProductsProperty()
    {
        return $this->getProductPaginates(); // gunakan method reusable
    }

    public function generateSkuNumber()
    {
        do {
            $this->sku_number = random_int(00000000000001, 99999999999999);
        } while (strlen(strval($this->sku_number)) < 14 || Product::where('sku_number', $this->sku_number)->first());
    }

}
