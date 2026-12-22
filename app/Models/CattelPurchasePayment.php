<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattelPurchasePayment extends Model
{
    use HasFactory;
    protected $guarded = [];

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