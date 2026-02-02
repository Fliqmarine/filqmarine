<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class QuoteRequest extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'client_id',
        'station_id',
        'tariff_template_id',
        'currency',
        'status',
        'vessel_id',
        'created_by',
        'updated_by',
        'vendor_po',
        'usd_amount',
        'purchase_amount',
        'vendor_name',
        'link_ref_no',
        'comment',
        'destination_airport_code',
        'destination_country',
        'origin_airport_code',
        'origin_country',
        'quote_ref',
        'request_date',
        'service_required',
        'vessel_eta',
        'vessel_etd',
        'reject_reason'
    ];

    protected $casts = [
      'service_required' => 'array',
      'vessel_id' => 'array'
    ];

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

    public function consigneeName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'station_id', 'id');
    }

    public function currencyName(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency', 'id');
    }

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('quote_invoice')
            ->singleFile();
        $this
            ->addMediaCollection('quote_pdf')
            ->singleFile();

        $this
            ->addMediaCollection('quote_detail_pdf')
            ->singleFile();
    }

}
