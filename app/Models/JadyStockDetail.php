<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadyStockDetail extends Model
{
    protected $fillable = [
        'jady_stock_id',
        'pieces',
        'length',
        'width',
        'height',
        'weight',
        'cw_air',
        'cw_courier',
        'cbm',
        'cargo_description',
        'cargo_type',
        'unit_price',
    ];
}
