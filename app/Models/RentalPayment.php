<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalPayment extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(RentalPaymentDetails::class, 'payment_id', 'id');
    }
    public function payment()
    {
        return $this->hasOne(RentalPaymentDetails::class, 'payment_id', 'id');
    }

    public function renter()
    {
        return $this->belongsTo(Renter::class, 'renter_id', 'id');
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function bill()
    {
        return $this->belongsTo(RentalBill::class, 'bill_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }


    public function fund()
    {
        return $this->belongsTo(Fund::class, 'fund_id', 'id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id', 'id');
    }
    public function account()
    {
        return $this->belongsTo(BankAccount::class, 'account_id', 'id');
    }
}
