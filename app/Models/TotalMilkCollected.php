<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TotalMilkCollected extends Model
{
    protected $guarded = [];

    // public static function updateTotalMilk()
    // {
    //     // Calculate the total milk collected
    //     $totalMilk = MilkEntry::sum('liter');

    //     // Check if there is an existing record; if not, create a new one
    //     $totalMilkRecord = self::first();

    //     if ($totalMilkRecord) {
    //         // If a record exists, update it
    //         $totalMilkRecord->update(['total_liter' => $totalMilk]);
    //     } else {
    //         // If no record exists, create a new one
    //         self::create(['total_liter' => $totalMilk]);
    //     }
    // }


    public function milkSales()
    {
        return $this->hasMany(MilkSale::class);
    }
}
