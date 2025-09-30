<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterPickup extends Model
{
    use HasFactory;
    // protected $hidden = ['created_at', 'updated_at'];

    protected $table = 'international_pickup';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'mobileno',
        'email',
        'pickupcity',
        'pickupaddress',
        'country',
        'weight',
        'message',
        'ref_num',
        'service_id',
        'service_name',
        'ecom_country',
        'ecom_service_id',
        'service_charge_main',
        'service_kgcharge_main',
        'order_status'
    ];
}
