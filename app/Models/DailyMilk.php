<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyMilk extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'date'];

    public function distributionParties()
    {
        return $this->hasMany(DistributionParty::class);
    }

        public function milkEntries()
    {
        return $this->hasMany(MilkEntry::class);
    }

}
