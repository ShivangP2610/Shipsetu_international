<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $table = 'inter_country';
    protected $primaryKey = 'country_id';
    protected $hidden = ['created_at', 'updated_at'];

    public function interServices()
    {
        return $this->hasMany(InterService::class, 'country_id');
    }
}
