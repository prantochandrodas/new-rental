<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattelSaleDetail extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function sale()
    {
        return $this->belongsTo(CattelSale::class, 'cattel_sale_id');
    }

    public function cattel()
    {
        return $this->belongsTo(Cattel::class, 'cattel_id');
    }
}