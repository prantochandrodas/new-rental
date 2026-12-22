<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capital extends Model
{
    use HasFactory;

    public function category(){
        return $this->belongsTo(CapitalCategory::class,'category_id');
    }
}
