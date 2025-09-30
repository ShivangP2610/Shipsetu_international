<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterPurchaseBilling extends Model
{
    use HasFactory;
    protected $table = 'inter_purchase_billlng';
    protected $primaryKey = 'purchase_billlng_id';
    public $timestamps = false;

        protected $fillable = [
        'book_id',
        'purchase_company',
        'dimension_id',
        'purchase_currency',
        'purchase_gst_type',
        'purchase_gst_applicable',
        'purchase_freight',
        'purchase_freight_perkg',
        'purchase_searchcharge',
        'purchase_clearancecharge',
        'purchase_extracharge',
        'purchase_fumigation_certificate',
        'purchase_totalothercgarge',
        'purchase_adjust_chargees',
        'purchase_fscpercentage',
        'purchase_fsc',
        'purchase_nontaxableamount',
        'purchase_gst',
        'purchase_cgst',
        'purchase_sgst',
        'purchase_taxableamount',
        'purchase_subtotal',
        'purchase_discountpercentage',
        'purchase_discountamount',
        'purchase_grandTotal',
        'enableGST',
        'purchase_product',
        'purchase_service',
        'purchase_vendor',
        'purchase_origin_zone',
        'purchase_destination',
        'purchase_pcs',
        'purchase_actual_weight',
        'purchase_cft_id',
        'purchase_cft_value',
        'purchase_cft_contract',
        'purchase_tat',
        'purchase_volume_weight',
        'purchase_chargeable_weight',
        'invoice1',
        'invoiceremarks1',
        'invoice2',
        'invoiceremarks2',
        'invoice3',
        'invoiceremarks3',
        'invoice4',
        'invoiceremarks4',
    ];

}
