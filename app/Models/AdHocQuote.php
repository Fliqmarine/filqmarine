<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AdHocQuote extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'vessel_id',
        'client_id',
        'status',
        'station_id',
        'link_ref_no',
        'comment',
        'created_by',
        'updated_by',
        'service_required',
        'destination_airport_code',
        'origin_airport_code',
        'vessel_etd',
        'vessel_eta',
        'request_date',
        'quote_ref',
    ];

    protected $casts = [
    'service_required' => 'array',
    ];

    public function adHocQuoteDetails(): HasMany
    {
        return $this->hasMany(AdHocQuoteDetail::class, 'ad_hoc_quote_id');
    }

    public function clientName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'client_id', 'id');
    }

    public function stationName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'station_id', 'id');
    }

    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(AirportCode::class, 'origin_airport_code', 'id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(AirportCode::class, 'destination_airport_code', 'id');
    }

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('adHocQuoteMedia')
            ->singleFile();

        $this
            ->addMediaCollection('adHocQuoteRequestMedia')
            ->singleFile();

        $this
            ->addMediaCollection('adHocQuoteDetailMedia')
            ->singleFile();

        $this
            ->addMediaCollection('adHocQuoteInvoice')
            ->singleFile();
    }



}
