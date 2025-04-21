<?php

namespace App\Models\Product;

use App\Models\Company\Company;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductFactory extends Model
{
    //
    use SoftDeletes, HasUuids;
    protected $guarded = ['id'];

    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where('name', 'ilike', '%' . $search . '%')
                         ->orWhere('description', 'ilike', '%' . $search . '%');
        }

        return $query;
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
