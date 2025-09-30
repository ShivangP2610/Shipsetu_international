<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterCountryWeightEcom extends Model
{
    use HasFactory;  

    
    protected $hidden = ['created_at', 'update_at'];
    protected $fillable = ['ecom_weight_gm'];

    protected $table = 'inter_country_weight_ecom';
    protected $primaryKey = 'ecom_weight_id';
}
