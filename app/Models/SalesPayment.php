<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesPayment extends Model
{
    use HasFactory;
    protected $guarded = [];
    public static function generateInvoiceNumber()
    {
        $lastInvoice = self::orderBy('id', 'desc')->first();
        $lastNumber = $lastInvoice ? (int) $lastInvoice->inv_no : 100099; // Start from 100100
        return $lastNumber + 1;
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function sale()
    {
        return $this->belongsTo(SalesMaster::class, 'sales_id', 'id');
    }
    public function salesMaster()
    {
        return $this->belongsTo(SalesMaster::class, 'sales_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(CustomerType::class, 'customer_id', 'id');
    }
    public function distributor()
    {
        return $this->belongsTo(DistributionParty::class, 'distributor_id', 'id');
    }
}