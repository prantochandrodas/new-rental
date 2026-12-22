<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattelChild extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function parent()
    {
        return $this->belongsTo(Cattel::class, 'cattel_id');
    }
    public function insemination()
    {
        return $this->belongsTo(CattelInsemination::class, 'insemination_id');
    }
}