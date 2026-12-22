<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattelSalePayment extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function customer()
    {
        return $this->belongsTo(CustomerType::class, 'customer_id');
    }
    public function details()
    {
        return $this->hasMany(CattelSalePaymentDetail::class, 'cattel_sale_payment_id');
    }
}