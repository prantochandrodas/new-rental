<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MilkPayment extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'status'];  // Fillable columns in the table

    public function milkSales()
    {
        return $this->hasMany(MilkSale::class);
    }

}
