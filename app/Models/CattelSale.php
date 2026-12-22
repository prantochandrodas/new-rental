<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattelSale extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function cattel()
    {
        return $this->belongsTo(Cattel::class, 'cattel_id');
    }
    public function customer()
    {
        return $this->belongsTo(CustomerType::class, 'customer_id');
    }

    public function details()
    {
        return $this->hasMany(CattelSaleDetail::class, 'cattel_sale_id');
    }

    public function paymentDetails()
    {
        return $this->hasMany(CattelSalePaymentDetail::class, 'cattel_sale_id');
    }
}
