<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function unit()
    {
        return $this->belongsTo(PurchaseItemUnit::class, 'unit_id');
    }
    public function category()
    {
        return $this->belongsTo(PurchaseItemCategory::class, 'category_id');
    }
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function currentStock()
    {
        return $this->hasOne(ItemStock::class, 'item_id');
    }
}
