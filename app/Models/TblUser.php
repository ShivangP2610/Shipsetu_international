<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblUser extends Model
{
    use HasFactory; 
    protected $table = 'tbl_user';
    protected $primaryKey = 'user_id';
    public $timestamps = false; 

    protected $fillable = [
        'user_email',
        'user_password',
        'user_first_name',
        'user_last_name',
        'user_hash', 
      
    ];  
 

    protected $hidden = [
        'user_password',
        'user_hash',
    ];
    
}
