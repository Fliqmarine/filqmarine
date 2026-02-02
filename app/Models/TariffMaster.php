<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TariffMaster extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'calculation_rule',
    ];
}
