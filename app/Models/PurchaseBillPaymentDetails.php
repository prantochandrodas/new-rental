<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseBillPaymentDetails extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function payment()
    {
        return $this->belongsTo(PurchaseBillPayment::class, 'payment_id');
    }

    public function mrr()
    {
        return $this->belongsTo(PurchaseMrr::class, 'mrr_id');
    }
}
