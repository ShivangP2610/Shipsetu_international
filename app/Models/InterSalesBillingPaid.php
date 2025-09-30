<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterSalesBillingPaid extends Model
{
    use HasFactory;
    protected $hidden = ['created_at', 'updated_at'];
    protected $table = 'inter_salesbilling_paid';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function orderbook()
    {
        return $this->belongsTo(InterOrderBook::class, 'book_id', 'book_id');
    } 
    
     public function orderbooknew()
    {
        return $this->belongsTo(InterOrderBook::class, 'book_id', 'book_id')->where('order_status','booked');
    }


}
