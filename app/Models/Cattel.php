<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cattel extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo(CattelSupplier::class, 'supplier_id');
    }
    public function category()
    {
        return $this->belongsTo(CattelCategory::class, 'category_id');
    }
    public function breed()
    {
        return $this->belongsTo(CattelBreed::class, 'breed_id');
    }
    public function payment()
    {
        return $this->hasOne(CattelPurchasePayment::class, 'cattel_id');
    }
    public function heats()
    {
        return $this->hasMany(CattelHeat::class, 'cattel_id');
    }

    public function lactationRecords()
    {
        return $this->hasMany(LactationRecord::class, 'cattel_id');
    }
}
