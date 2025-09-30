<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterServicesEcom extends Model
{
    use HasFactory;

    protected $table = 'inter_services_ecom';

    protected $primaryKey = 'ecom_service_id';
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'ecom_service_name',
        'ecom_ett',
        'ecom_status',

    ];
}
