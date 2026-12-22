<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function requisition()
    {
        return $this->belongsTo(PurchaseRequisition::class, 'requisition_id');
    }
    public function supplier()
    {
        return $this->belongsTo(CattelSupplier::class, 'supplier_id');
    }
    public function details()
    {
        return $this->hasMany(PurchaseOrderDetails::class, 'po_id');
    }
}