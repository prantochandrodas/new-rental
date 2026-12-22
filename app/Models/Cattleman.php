<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cattleman extends Model
{
    protected $table = 'cattlemen';

    protected $fillable = [
        'name',
        'salary',
        'work_start_date',
        'description',
        'document',
        'status',
    ];

    protected $casts = [
        'work_start_date' => 'date',
        'salary'          => 'decimal:2',
    ];
}
