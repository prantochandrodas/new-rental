<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattelHeat extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function cattel()
    {
        return $this->belongsTo(Cattel::class, 'cattel_id');
    }

    public function inseminations()
    {
        return $this->hasMany(CattelInsemination::class, 'heat_id');
    }
}
