<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterInvoice extends Model
{
    use HasFactory;
    protected $table = 'inter_invoicee';
    protected $primaryKey = 'id';
    protected $hidden = ['created_at', 'updated_at'];

    public function invoicedetails(){
        return $this->hasMany(InterInvoiceDetails::class, 'invoice_id');
    }
}
