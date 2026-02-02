<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockCharge extends Model
{

    protected $fillable = [
        'stock_entry_id',
        'description',
        'invoice',
        'currency',
        'charges',
        'agent',
    ];

    public function currencyName(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency', 'id');
    }

    public function agentName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'agent', 'id');
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class, 'stock_entry_id', 'id');
    }

    public function usdValue()
    {
        if ($this->currencyName){
            $currencyRate = CurrencyRate::whereQuoteCurrency($this->currencyName->id)->first();
            $rate =  $currencyRate->convertion_rate ?? 1;
        }
        else{
            $rate = 1;
        }
        $charge = $this->charges ?? 0;
        return $rate * $charge;
    }
}
