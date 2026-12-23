<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cattel extends Model
{
    use HasFactory;
    protected $guarded = [];

    // farm e jonmano bachcha: kono supplier / payment nai
    public function isFarmBorn()
    {
        return !empty($this->created_form_id) && empty($this->supplier_id);
    }

    // mayer code-01, -02 ... (cattels o cattel_children e eki code)
    public function nextChildCode()
    {
        $number = CattelChild::where('cattel_id', $this->id)->count();

        do {
            $code = $this->code . '-' . str_pad(++$number, 2, '0', STR_PAD_LEFT);
        } while (self::where('code', $code)->exists() || CattelChild::where('code', $code)->exists());

        return $code;
    }

    public function supplier()
    {
        return $this->belongsTo(CattelSupplier::class, 'supplier_id');
    }
    public function category()
    {
        return $this->belongsTo(CattelCategory::class, 'category_id');
    }
    public function breed()
    {
        return $this->belongsTo(CattelBreed::class, 'breed_id');
    }
    public function payment()
    {
        return $this->hasOne(CattelPurchasePayment::class, 'cattel_id');
    }
    public function heats()
    {
        return $this->hasMany(CattelHeat::class, 'cattel_id');
    }

    public function lactationRecords()
    {
        return $this->hasMany(LactationRecord::class, 'cattel_id');
    }
}
