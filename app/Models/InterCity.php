<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterCity extends Model
{
    use HasFactory;
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = ['city_name', 'city_code', 'status'];

    protected $table = 'inter_city';
    protected $primaryKey = 'city_id';
}
