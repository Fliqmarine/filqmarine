<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadyStock extends Model
{
    protected $fillable = [
        'stock_id',
        'vessel_id',
        'vessel_name',
        'po_no',
        'supplier',
        'cargo_value',
        'cargo_location',
        'mode_of_arrival',
        'transit_id',
        'entry_date',
        'custom_reference',
        'is_dg',
        'status',
        'stock_status',
    ];
}
