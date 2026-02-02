<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManifestVessel extends Model
{
    protected $fillable = [
        'manifest_id',
        'vessel_id',
        'manifest_no',
        'status',
        'temp_invoice_no'
    ];

    public function manifest(): BelongsTo
    {
        return $this->belongsTo(Manifest::class);
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(ContactVessel::class,'vessel_id');
    }
}
