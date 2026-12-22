<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function distributor()
{
    return $this->belongsTo(DistributionParty::class, 'distribution_party_id');
}
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }
    public function sales_details()
    {
        return $this->hasMany(SalesDetails::class, 'sales_id', 'id');
    }
    public function sales_payment()
    {
        return $this->hasMany(SalesPayment::class, 'sales_id', 'id');
    }
    public function product()
    {
        return $this->belongsTo(ProductItem::class, 'product_items_id');
    }

    public function master()
    {
        return $this->belongsTo(SalesMaster::class, 'master_id', 'id');
    }

    public function partyType()
    {
        return $this->belongsTo(DistributionParty::class, 'distribution_party_id', 'id');
    }
}
