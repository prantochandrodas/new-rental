<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandSale extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'land_sales';

    public function company(){
        return $this->belongsTo(Company::class, 'company_id', 'id' );
    }

    public function plot(){
        return $this->belongsTo(Plot::class, 'plot_id', 'id' );
    }

    public function flat(){
        return $this->belongsTo(Flat::class, 'flat_id', 'id' );
    }

    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id', 'id' );
    }

    public function land_payments()
    {
        return $this->hasMany(LandPayment::class,'land_sale_id');
    }

    public function incentive()
    {
        return $this->hasMany(SalesIncentive::class,'land_sale_id');
    }

    public function director(){
        return $this->belongsTo(LandSaleEmployee::class,'director_id', 'id' );
    }

    public function installment()
    {
        return $this->belongsTo(Installment::class,'land_sale_id','id');
    }
}
