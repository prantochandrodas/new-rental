<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequisition extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function requstedBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function supplier()
    {
        return $this->belongsTo(CattelSupplier::class, 'supplier_id');
    }
    public function details()
    {
        return $this->hasMany(PurchaseRequisitionDetails::class, 'requisition_id');
    }
}
