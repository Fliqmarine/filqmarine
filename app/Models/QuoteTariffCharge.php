<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteTariffCharge extends Model
{
    protected $fillable = [
        'quote_id',
        'total_hub_price',
        'currency',
        'client_no_of_orders',
        'client_total_kg',
        'hub_no_of_orders',
        'hub_total_kg',
        'total_client_price',
        'total_client_rate',
        'total_hub_rate',
    ];
}
