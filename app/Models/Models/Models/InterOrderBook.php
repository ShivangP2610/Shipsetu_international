<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterOrderBook extends Model
{
    use HasFactory; 
    protected $table = 'inter_order_book';  
    protected $primaryKey = 'book_id';

    // protected $fillable = [
    //     'order_number',
    //     'book_title',
    //     'quantity',
    //     'price',
    // ];
}
