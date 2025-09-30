<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterProduct extends Model
{
    use HasFactory;
    protected $table = 'inter_product';
    protected $primaryKey = 'id';

    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'invoice_type',
        'currency',
        'incoterms',
        'termofinvoice',
        'noil',
        'box_no',
        'sr_no',
        'description',
        'hs_code',
        'unit_type',
        'quantity',
        'unit_weight',
        'igst',
        'unit_rates',
        'amount',
        'booking_id',
    ];

}
