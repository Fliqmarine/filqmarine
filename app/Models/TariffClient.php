<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TariffClient extends Model
{
    protected $fillable = [
        'tariff_id',
        'tariff_template_id',
        'amount',
        'rate',
        'station_id',
        'client_id',
    ];
}
