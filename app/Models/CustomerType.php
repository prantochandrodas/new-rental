<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerType extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribution_party_id',
        'name',
        'number',
        'address',
        'shop_name',
        'shop_address',
        'status',
        'description',
        'due_amount',
        'daily_delivery_amount'
    ];

    public function distributionParty()
    {
        return $this->belongsTo(DistributionParty::class, 'distribution_party_id');
    }

    public function milkSales()
    {
        return $this->hasMany(MilkSale::class);
    }
}
