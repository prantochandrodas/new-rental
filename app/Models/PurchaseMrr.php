<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseMrr extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo(CattelSupplier::class, 'supplier_id');
    }
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id');
    }
    public function details()
    {
        return $this->hasMany(PurchaseMrrDetails::class, 'mrr_no');
    }

    public function paymentDetails()
    {
        return $this->hasMany(PurchaseBillPaymentDetails::class, 'mrr_id');
    }
}
