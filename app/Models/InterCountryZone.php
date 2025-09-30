<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterCountryZone extends Model
{
    use HasFactory;

    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = ['zone_code', 'zone_name','country_id','service_id'];

    protected $table = 'inter_country_zone';
    protected $primaryKey = 'zone_id';
}
