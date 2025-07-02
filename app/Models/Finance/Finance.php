<?php

namespace App\Models\Finance;

use App\Models\Company\Company;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Finance extends Model
{
    //
    use SoftDeletes, HasUuids;
    protected $guarded = ['id'];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function paymentFirst()
    {
        return $this->belongsTo(FinancePayment::class, 'finance_id')->where('order', 'asc');
    }

    public function payments()
    {
        return $this->hasMany(FinancePayment::class, 'finance_id');
    }

    public function items()
    {
        return $this->hasMany(FinanceItem::class, 'finance_id');
    }

    public function scopeSearch($query, $search)
    {
        if ($search) {
            $query->where('description', 'like', '%' . $search . '%')
                ->orWhere('date', 'like', '%' . $search . '%')
                ->orWhere('type', 'like', '%' . $search . '%')
                ->orWhere('sub_total', 'like', '%' . $search . '%')
                ->orWhere('discount', 'like', '%' . $search . '%')
                ->orWhere('tax', 'like', '%' . $search . '%')
                ->orWhere('grand_total', 'like', '%' . $search . '%');
        }
        return $query;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($modelCreate) {
            $lastOrder = static::max('order');
            $modelCreate->order = $lastOrder ? $lastOrder + 1 : 1;
            $modelCreate->company_id = $modelCreate->company_id ?? auth()->user()->company_id;
        });
    }
}
