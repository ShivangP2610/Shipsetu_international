<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceWeight extends Model
{
    use HasFactory;

    protected $table = 'inter_country_weight';
    protected $primaryKey = 'weight_id';
    protected $hidden = ['created_at', 'update_at'];
}
