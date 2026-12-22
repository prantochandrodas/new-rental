<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SemenInformation extends Model
{
    protected $table = 'semen_information';

    protected $fillable = [
        'company_name',
        'cattel_breed_id',
        'semen_percentage',
        'status',
        'created_by',
        'updated_by',
    ];

    public function breed()
    {
        return $this->belongsTo(CattelBreed::class, 'cattel_breed_id');
    }
}
