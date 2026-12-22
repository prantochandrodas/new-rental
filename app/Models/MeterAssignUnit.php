<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeterAssignUnit extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id', 'id');
    }
    public function meter(){
        return $this->belongsTo(Meter::class,'meter_id', 'id');
    }
}
