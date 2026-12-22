<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattelInsemination extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function cattel()
    {
        return $this->belongsTo(Cattel::class, 'cattel_id');
    }

    public function heat()
    {
        return $this->belongsTo(CattelHeat::class, 'heat_id');
    }

    public function semen()
    {
        return $this->belongsTo(SemenInformation::class, 'semen_information_id');
    }
}
