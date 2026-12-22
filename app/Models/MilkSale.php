<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MilkSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribution_party_id',
        'customer_type_id',
        'product_items_id',
        'price',
        'liter',
        'date',
        'total_price',
        'milk_payments_id',
        'payment',
        'deu',
        'total_milk_collected_id',
        'status',
        'note',
        'invoice_number',
        'sale_time'
    ];

    public static function generateInvoiceNumber()
    {
        $lastInvoice = self::orderBy('id', 'desc')->first();
        $lastNumber = $lastInvoice ? (int) $lastInvoice->invoice_number : 100099; // Start from 100100
        return $lastNumber + 1;
    }

    public function distributionParty()
    {
        return $this->belongsTo(DistributionParty::class);
    }

    public function customerType()
    {
        return $this->belongsTo(CustomerType::class);
    }

    public function productItem()
    {
        return $this->belongsTo(ProductItem::class, 'product_items_id', 'id');
    }


    public function totalMilkCollected()
    {
        return $this->belongsTo(TotalMilkCollected::class);
    }


    public function milkPayment()
    {
        return $this->belongsTo(MilkPayment::class, 'milk_payments_id');
    }
}
