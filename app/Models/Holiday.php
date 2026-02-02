<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'country',
        'description',
        'holiday_from',
        'holiday_to',
        'visible_from',
        'visible_to',
        'booking_cutoff',
    ];

    protected $casts = [
        'country' => 'array'
    ];
}
