<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterProduct extends Model
{
    use HasFactory; 
    protected $table = 'inter_product';
    protected $primaryKey = 'id';
}
