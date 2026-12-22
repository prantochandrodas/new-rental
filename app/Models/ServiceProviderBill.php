<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceProviderBill extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function property(){
        return $this->belongsTo(Property::class, 'property_id', 'id' );
    }
    public function unit(){
        return $this->belongsTo(Unit::class, 'unit_id', 'id' );
    }
    public function provider(){
        return $this->belongsTo(Supplier::class, 'service_provider_id', 'id' );
    }

    public function company(){
        return $this->belongsTo(Company::class, 'company_id', 'id' );
    }

}
