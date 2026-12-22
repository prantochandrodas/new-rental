<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milkstockadjust extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'status'];

    public function milkAdjustEntries()
    {
        return $this->hasMany(MilkAdjustEntry::class, 'milkstockadjusts_id');
    }
}