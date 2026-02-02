<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TariffTemplate extends Model
{
    protected $fillable = [
        'name',
        'mode_of_transport',
        'currency',
    ];

    protected $casts = [
        'tariff_master_id' => 'array',
    ];

    public function template_detail(): HasMany
    {
        return $this->hasMany(TariffTemplateDetail::class,'tariff_template_id');
    }

    public function currencyName(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency', 'id');
    }

    public function template_details(): BelongsToMany
    {
        return $this->belongsToMany(TariffMaster::class, 'tariff_template_details', 'tariff_template_id', 'tariff_id');
    }
}
