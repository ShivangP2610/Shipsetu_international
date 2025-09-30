<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterCustomer extends Model
{
    use HasFactory;
    protected $table = 'inter_customer';
    public $timestamps = false;
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'name',
        'company_name',
        'code',
        'origin_hub',
        'origin_code',
        'email_id',
        'pincode',
        'city',
        'state',
        'country',
        'contact_no',
        'address',
        'payment_type',
        'gst_number',
        'status',

    ];
}
