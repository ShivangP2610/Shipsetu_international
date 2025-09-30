<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterCityAll extends Model
{
    use HasFactory;
    protected $hidden = ['created_at', 'update_at'];

    protected $table = 'inter_city_all';
    protected $primaryKey = 'id';
}
