<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterCountry extends Model
{
    use HasFactory;
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = ['country_name', 'status','code','dial_code'];

    protected $table = 'inter_country';
    protected $primaryKey = 'country_id';
}
