<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class StockEntryDetail extends Model
{
    protected $fillable = [
        'stock_entry_id',
        'length',
        'width',
        'height',
        'weight',
        'pieces',
        'dg',
        'medicine',
        'package_type',
        'repacking_status',
        'cw_air',
        'cw_courier',
        'cbm',
        'warehouse_location',
    ];


    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class, 'stock_entry_id', 'id');
    }
}
