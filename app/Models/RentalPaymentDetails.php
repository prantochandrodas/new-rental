<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalPaymentDetails extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function rentalPayment()
    {
        return $this->belongsTo(RentalPayment::class, 'payment_id', 'id');
    }

    public function bill(){
        return $this->belongsTo(RentalBill::class, 'bill_id', 'id');
    }
}
