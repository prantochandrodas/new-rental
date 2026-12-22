<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdditionalRenter extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class, 'floor_id', 'id');
    }

    public function bill()
    {
        return $this->hasOne(RentalBill::class, 'renter_id', 'id');
    }
    public function rentalBills()
    {
        return $this->hasMany(RentalBill::class);
    }
    public function RenterAddress()
    {
        return $this->hasMany(RenterAddress::class, 'additional_renter', 'id');
    }

    public function otherDetails()
    {
        return $this->hasMany(RenterOtherDetails::class, 'additional_renter', 'id');
    }
    public function details()
    {
        return $this->hasMany(AdditionalRenterAdvanceDetails::class, 'renter_id', 'id');
    }
}
