<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterSalesBilling extends Model
{
    use HasFactory;
    protected $table = 'inter_salesbilling';
    protected $primaryKey = 'salesbilling_id';
    public $timestamps = false;

    protected $fillable = [
        'book_id',
        'freight',
        'freightPerKg',
        'searchCharge',
        'clearancecharge',
        'extracharge',
        'fumigation_certificate',
        'totalothercharges',
        'adjustmentamount',
        'fscpercentage',
        'fscamount',
        'nontaxableamount',
        'gst',
        'cgst',
        'sgst',
        'taxableamount',
        'subtotal',
        'discountpercentage',
        'discountamount',
        'grandTotal',
        'enableGST',
        'bilingpcs',
        'bilingactualweight',
        'bilingvolumetricweight',
        'bilingconsignerweight',
        'bilingchargeableweight',
        'bilingpaidamount',
        'bilingbalanceamount',
        'remainamount',
        'bilinginvoicedate',
        'bilinginvoicenumber',
        'bilinginvoiceremarks',
        'bilingcreditdebitnote',
        'invoiceremarks1',
        'invoiceremarks2',
        'invoiceremarks3',
        'invoiceremarks4',
        'paymentdate',
        'paymode',
        'paydetails'
    ];

    public function orderBook()
    {
        return $this->belongsTo(InterOrderBook::class, 'book_id', 'book_id');
    }
}
