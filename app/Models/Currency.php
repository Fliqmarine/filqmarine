<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{

    public function getCurrencyDetailAttribute(): string
    {
        return $this->name.' ('.$this->country.')';
    }

    protected $fillable = [
        'name',
        'code',
        'country',
        'currency',
        'symbol',
        'active',
    ];
}
