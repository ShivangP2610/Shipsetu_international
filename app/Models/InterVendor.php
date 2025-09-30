<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterVendor extends Model
{
    use HasFactory;

    protected $table = 'inter_vendor';
    protected $primaryKey = 'id';
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'vendor_name', 'vendor_code' , 'status'
    ];
}
