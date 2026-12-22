<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(CattelSupplier::class, 'supplier_id', 'id');
    }
    public function purchase_details()
    {
        return $this->hasMany(PurchaseDetails::class);
    }
    public function payment_details()
    {
        return $this->hasMany(PurchasePayment::class, 'purchase_id');
    }
}