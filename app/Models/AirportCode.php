<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AirportCode extends Model
{
    protected $fillable = [
        'city_name',
        'airport_code',
        'airport_name',
        'country_name',
        'country_abbreviation',
        'world_area_code',
    ];

    public function getAirportCodeNameAttribute()
    {
        return $this->airport_code.' ('.$this->airport_name.')';
    }

    public function getAirportNameCodeAttribute()
    {
        return $this->airport_name.' ('.$this->airport_code.')';
    }
}
