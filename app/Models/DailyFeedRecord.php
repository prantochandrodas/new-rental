<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyFeedRecord extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function cattel()
    {
        return $this->belongsTo(Cattel::class);
    }

    public function item()
    {
        return $this->belongsTo(PurchaseItem::class, 'item_id');
    }
}