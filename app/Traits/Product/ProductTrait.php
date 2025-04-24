<?php

namespace App\Traits\Product;

use App\Models\Product\ProductCategory;
use App\Models\Product\ProductFactory;
use App\Models\Product\ProductRack;
use App\Models\Product\ProductType;
use App\Models\Unit\Unit;
use Illuminate\Support\Facades\Auth;

trait ProductTrait
{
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
}
