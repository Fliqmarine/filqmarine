<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PreAlert extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'manifest_id',
        'created_by',
        'updated_by',
        'comment',
        'vessel_id',
        'client_id',
        'status',
        'parent_id',
        'pre_alert_code',
        'pre_alert_eta',
        'pre_alert_etd',
        'pre_alert_name',
        'pre_alert_number',
        'stage_status',
        'temp_inv_no',
        'quote_id',
        'pre_alert_number_2',
        'payment_status',
        'distance',
        'pieces',
        'co2_emission',
        'weight',
        'freight',
        'is_mail',
        'previous_stage',
        'is_new',
        'key_account_manager_id',
        'etd_time',
        'eta_time',
    ];

    protected $casts = [
        'vessel_id' => 'array'
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'client_id', 'id');
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class, 'quote_id', 'id');
    }

    public function manifest(): BelongsTo
    {
        return $this->belongsTo(Manifest::class, 'manifest_id', 'id');
    }

    public function preAlertDetails(): HasMany
    {
        return $this->hasMany(PreAlertDetail::class, 'pre_alert_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'pre_alert_id');
    }

    public function keyAccountManager()
    {
       return $this->belongsTo(User::class,'key_account_manager_id');
    }

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('awb_bill');

        $this
            ->addMediaCollection('shipping_invoice')
            ->singleFile();

        $this
            ->addMediaCollection('transit_invoice')
            ->singleFile();

        $this
            ->addMediaCollection('stage2_pod');

        $this
            ->addMediaCollection('client_po')
            ->singleFile();

        $this
            ->addMediaCollection('email_confirmation')
            ->singleFile();

        $this
            ->addMediaCollection('quote_confirmation')
            ->singleFile();

    }
}
