<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit',
        'product_sku',
        'price',
        'status',
    ];

    public function milkSales()
    {
        return $this->hasMany(MilkSale::class);
    }
    public function Productunit()
    {
        return $this->belongsTo(ProductUnit::class, 'unit_id');
    }


    public function milkAdjustEntries()
    {
        return $this->hasMany(MilkAdjustEntry::class, 'product_items_id');
    }
}
