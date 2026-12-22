<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesMaster extends Model
{
    use HasFactory;
    protected $guarded = [];

    public static function generateInvoiceNumber()
    {
        $lastInvoice = self::orderBy('id', 'desc')->first();
        $lastNumber = $lastInvoice ? (int) $lastInvoice->invoice_number : 100099; // Start from 100100
        return $lastNumber + 1;
    }

    public function customer()
    {
        return $this->belongsTo(CustomerType::class, 'customer_id');
    }
    public function customerType()
    {
        return $this->belongsTo(CustomerType::class, 'customer_id');
    }
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function saleInfo()
    {
        return $this->hasMany(Sales::class, 'master_id');
    }

    public function getsaleInfo()
    {
        return $this->hasOne(Sales::class, 'master_id');
    }

    public function salesPayments()
    {
        return $this->hasMany(SalesPayment::class, 'customer_id', 'customer_id');
    }

    public function sales()
    {
        return $this->hasMany(Sales::class, 'master_id');
    }
}
