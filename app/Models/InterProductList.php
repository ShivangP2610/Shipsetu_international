<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterProductList extends Model
{
    use HasFactory;
    protected $table = 'inter_prooduct';
    public $timestamps = false;
    protected $hidden = ['created_at', 'updated_at'];
}
