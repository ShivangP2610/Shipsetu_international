<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcomWeightChargeF2p extends Model
{
    use HasFactory; 
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = ['zone_to_id', 'zone_from_id','weight_charge_amount','ecom_service_id'];

    protected $table = 'ecom_weight_charge_f2p';
    protected $primaryKey = 'ecom_weight_charge_id';
}
