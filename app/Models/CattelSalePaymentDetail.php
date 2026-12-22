<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattelSalePaymentDetail extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function sale()
    {
        return $this->belongsTo(CattelSale::class, 'cattel_sale_id');
    }

    public function payment()
    {
        return $this->belongsTo(CattelSalePayment::class, 'cattel_sale_payment_id');
    }
}
