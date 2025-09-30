<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterInvoiceDetails extends Model
{
    use HasFactory;

    protected $table = 'inter_invoice_details';
    protected $primaryKey = 'id';
    protected $hidden = ['created_at', 'updated_at'];

     public function invoice(){
        return $this->belongsTo(InterInvoice::class,'id');
     }
}
