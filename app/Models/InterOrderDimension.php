<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterOrderDimension extends Model
{
    use HasFactory;
    protected $table = 'inter_order_dimension';
     protected $primaryKey = 'dimension_id';
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'parcel_no',
        'box_no',
        'actual_wt',
        'l_cm',
        'b_cm',
        'h_cm',
        'volumrtric_kg',
        'chargeable_kg',
        'amount',
        'pickup_id',
    ];
}
