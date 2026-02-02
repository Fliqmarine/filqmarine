<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable =[
        'name',
        'currency_id',
        'payment_term',
        'status',
    ];
}
