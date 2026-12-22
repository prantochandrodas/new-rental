<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ByProductProduction extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function usedItem()
    {
        return $this->belongsTo(ProductItem::class, 'used_item_id');
    }
    public function ProductionItem()
    {
        return $this->belongsTo(ProductItem::class, 'produced_item_id');
    }
}
