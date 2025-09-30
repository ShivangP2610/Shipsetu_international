<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterOrderDimension extends Model
{
    use HasFactory; 
    protected $table = 'inter_order_dimension';  
    protected $primaryKey = 'dimension_id';
}
