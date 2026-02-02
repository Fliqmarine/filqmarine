<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteRequestDetail extends Model
{
    protected $fillable = [
        'status',
        'stock_entry_id',
        'quote_request_id',
    ];

    public function stock(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class, 'stock_entry_id', 'id');
    }
}
