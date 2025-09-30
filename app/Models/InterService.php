<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterService extends Model
{
    use HasFactory;
    protected $table = 'inter_services';
    protected $primaryKey = 'service_id';
    protected $hidden = ['created_at', 'updated_at'];
    
    protected $fillable= [
       'parent_service_name',
       'service_name',
       'country_id',
       'ser_status',
       'service_ett_capital',
       'service_weight_to_be',
       'display_service_name'

    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id')->select('country_id','country_name');
    }
    
}
