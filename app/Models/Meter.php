<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meter extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function unit(){
        return $this->hasMany(Unit::class, 'meter_id','id');
    }

    public function meter_assign(){
        return $this->hasMany(MeterAssignUnit::class, 'meter_id','id');
    }
}
