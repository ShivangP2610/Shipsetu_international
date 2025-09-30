<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZoneWeightChargeF2p extends Model
{
    use HasFactory;
    protected $hidden = ['created_at', 'updated_at'];

    protected $table = 'zone_weight_charge_f2p';
    protected $primaryKey = 'zone_weightcharge_id';

    protected $fillable = ['zone_to_id', 'zone_from_id', 'weight_charge_amount','service_partner_id'];
}
