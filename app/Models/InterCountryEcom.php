<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterCountryEcom extends Model
{
    use HasFactory;

    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = ['ecom_country_id', 'ecom_status'];

    protected $table = 'inter_country_ecom';
    protected $primaryKey = 'ecom_country_id';
}
