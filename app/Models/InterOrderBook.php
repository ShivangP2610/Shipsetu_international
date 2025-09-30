<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterOrderBook extends Model
{
    use HasFactory;
    protected $table = 'inter_order_book';
    protected $primaryKey='book_id';

    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'awbnumber',
        'customer',
        'company',
        'origin',
        'destination',
        'product',
        'shipmenttype',
        'bookingdate',
        'bookingtime',
        'service',
        'vendor',
        'forwardingno',
        'forwardingno2',
        'shipmentvalue',

        'currency',
        'invoicedate',
        'invoicenumber',
        'content',
        'remarks',
        'paymentmethod',
        'originhub',
        'destinationhub',
        'booking_invoice_type',
        'invoiceOption',
        'note',

        // Shipper
        'shipper_company',
        'shipper_personname',
        'shipper_address1',
        'shipper_address2',
        'shipper_address3',
        'shipper_postzipcode',
        'shipper_city',
        'shipper_statecountry',
        'shipper_entercountry',
        'shipper_phoneno',
        'shipper_emailaddress',
        'shipper_kyctype',
        'shipper_kycnumber',
        'shipper_uplodkyc',

        // Consignee
        'consignee_company',
        'consignee_personname',
        'consignee_address1',
        'consignee_address2',
        'consignee_address3',
        'consignee_postzipcode',
        'consignee_city',
        'consignee_statecounty',
        'consignee_country',
        'phoneno',
        'consignee_email',
        'pcss',
        'actualweight',
        'volumetericweight',
        'consignerweight',
        'addweight',
        'chargeablweight',
        'pickupid',

        'dimension_id',
        'product_id',
        'book_charge_main',
        'invoicefile',
        'total_final_amount',
        'lebelurl',
        'created_invoice'
    ];

    public function salesBilling()
    {
        return $this->hasOne(InterSalesBilling::class, 'book_id', 'book_id');
    }




}
