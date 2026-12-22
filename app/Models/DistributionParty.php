<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributionParty extends Model
{
    use HasFactory;

    protected $fillable = ['name','price', 'status', 'description'];

    public function dailyMilk()
    {
        return $this->belongsTo(DailyMilk::class, 'dailymilk_id');
    }

    public function milkSales()
    {
        return $this->hasMany(MilkSale::class);
    }

}
