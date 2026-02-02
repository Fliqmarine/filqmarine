<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TariffTemplateDetail extends Model
{
    protected $fillable = [
        'tariff_id',
        'tariff_template_id',
    ];

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(TariffMaster::class,'tariff_id','id');
    }
}
