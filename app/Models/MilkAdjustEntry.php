<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MilkAdjustEntry extends Model
{
    use HasFactory;

    protected $table = 'milk_adjust_entries'; // Specify the table name
    protected $fillable = [
        'milkstockadjusts_id',
        'product_items_id',
        'liter_loss',
        'date',
        'status',
    ];

    public function milkStockAdjust()
    {
        return $this->belongsTo(MilkStockAdjust::class, 'milkstockadjusts_id');
    }

    public function productItem()
    {
        return $this->belongsTo(ProductItem::class, 'product_items_id');
    }
}
