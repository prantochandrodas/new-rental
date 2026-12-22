<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MilkEntry extends Model
{
    use HasFactory;

    protected $fillable = ['dailymilk_id', 'date', 'liter', 'status'];


    // public static function boot()
    // {
    //     parent::boot();

    //     // After creating a milk entry
    //     static::created(function ($milkEntry) {
    //         TotalMilkCollected::updateTotalMilk();
    //     });

    //     // After updating a milk entry
    //     static::updated(function ($milkEntry) {
    //         TotalMilkCollected::updateTotalMilk();
    //     });

    //     // After deleting a milk entry
    //     static::deleted(function ($milkEntry) {
    //         TotalMilkCollected::updateTotalMilk();
    //     });
    // }

    public function dailyMilk()
    {
        return $this->belongsTo(DailyMilk::class, 'dailymilk_id');
    }
}
