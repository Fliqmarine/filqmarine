<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Manifest extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'status',
        'client_id',
        'vessel_id',
        'updated_by',
        'created_by',
        'mode_of_arrival',
        'consignee_id',
        'activation',
        'agent_instruction',
        'consignee_airport_code',
        'customer_po_ref',
        'deadline',
        'is_quote_request',
        'is_remainder_mail_sent',
        'is_request_approved',
        'mail_pdf_token',
        'manifest_code',
        'notify_party',
        'remainder_count',
        'station_code',
        'quote_id',
        'consignee_address',
    ];

    protected $casts = [
        'mode_of_arrival' => 'array',
        'vessel_id' => 'array'
    ];

    public function consignee_details(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'consignee_id', 'id');
    }

    public function stationCode(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'station_code', 'id');
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(ContactVessel::class, 'vessel_id', 'id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'client_id', 'id');
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class, 'quote_id', 'id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'client_id', 'id');
    }

    public function prealert()
    {
        return $this->hasOne(PreAlert::class,'manifest_id');
    }

    public function manifestId(): BelongsTo
    {
        return $this->belongsTo(Manifest::class, 'id', 'id');
    }

    public function remainderId(): BelongsTo
    {
        return $this->belongsTo(Manifest::class, 'id', 'id');
    }

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('instruction_attachment')
            ->singleFile();

        $this
            ->addMediaCollection('merge_pdf')
            ->singleFile();

        $this
            ->addMediaCollection('manifest_pdf')
            ->singleFile();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(AirportCode::class, 'destination_airport_code', 'id');
    }

    public function consigneeAirport(): BelongsTo
    {
        return $this->belongsTo(AirportCode::class, 'consignee_airport_code', 'id');
    }

    public function currencyName(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency', 'id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'manifest_id');
    }

}
