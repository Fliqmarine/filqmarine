<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Stock extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'client_id',
        'active',
        'vessel_id',
        'quote_id',
        'status',
        'consignee_id',
        'arrival_date',
        'destination_station_id',
        'manifest_id',
        'mode_of_arrival',
        'origin_station_id',
        'pre_alert_id',
        'stock_id',
        'stock_status',
        'supplier_id',
        'transit_no',
        'vessel_po',
        'child_id',
        'ge_stock_id',
        'jady_stock_id',
    ];

    public function originStation(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'origin_station_id', 'id');
    }

    public function destinationStation(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'destination_station_id', 'id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'supplier_id', 'id');
    }

    public function stock(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class, 'stock_id', 'id');
    }

    public function consignee(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'consignee_id', 'id');
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(ContactVessel::class, 'vessel_id', 'id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'client_id', 'id');
    }

    public function manifest(): BelongsTo
    {
        return $this->belongsTo(Manifest::class);
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class);
    }

    public function pre_alert(): BelongsTo
    {
        return $this->belongsTo(PreAlert::class);
    }


}
