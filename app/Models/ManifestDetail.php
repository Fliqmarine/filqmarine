<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManifestDetail extends Model
{
    protected $fillable = [
        'stock_entry_id',
        'manifest_id',
        'contact_list_id',
        'contact_vessel_id',
    ];

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class, 'stock_entry_id', 'id');
    }

    public function vesselName(): BelongsTo
    {
        return $this->belongsTo(ContactVessel::class, 'contact_vessel_id', 'id');
    }

    public function manifest(): BelongsTo
    {
        return $this->belongsTo(Manifest::class, 'manifest_id', 'id');
    }
}
