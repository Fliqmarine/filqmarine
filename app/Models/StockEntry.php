<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class StockEntry extends Model implements HasMedia, Auditable
{
    use InteractsWithMedia;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'stock_entry_no',
        'station_code',
        'arrival_date',
        'entry_date',
        'vessel',
        'client',
        'supplier',
        'vessel_po_no',
        'cargo',
        'cargo_hsn',
        'country',
        'status',
        'fumigation_status',
        'pickup_status',
        'storage_type',
        'comments',
        'eu_reference',
        'ge_stocks',
        'ge_stock_id',
        'jady_stock_id',
        'sap_gesco_no',
        'sap_priority',
        'sap_external_ref_no',
        'sap_description',
        'sap_packing_status',
        'sap_current_location',
        'sap_stock_date',
        't1_validity_date',
        'exa_validity_date',
        'mode_of_arrival',
        'transit_no',
        'currency',
        'cargo_value',
        'is_approved',
        'created_by',
        'created_by',
        'origin_station_code',
    ];

    protected $casts = [
        'ge_stocks' => 'array',
    ];

    protected $auditEvents = [
        'created',
        'updated',
        'deleted',
    ];

    public function usdValue()
    {
        if ($this->currencyName){
            $currencyRate = CurrencyRate::whereQuoteCurrency($this->currencyName->id)->first();
            $rate =  $currencyRate->convertion_rate ?? 1;
        }
        else{
            $rate = 1;
        }
        $cargo_value = (float)$this->cargo_value ?? 0;
        return $rate * $cargo_value;
    }

    public function getusdAmountAttributes()
    {
        if ($this->currencyName){
            $currencyRate = CurrencyRate::whereQuoteCurrency($this->currencyName->code)->first();
            $rate =  (int)$currencyRate->convertion_rate ?? 1;
        }
        else{
            $rate = 1;
        }
        $cargo_value = (int)$this->cargo_value ?? 0;
        return $rate * $cargo_value;
    }

    public function supplierName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'supplier', 'id');
    }

    public function vesselName(): BelongsTo
    {
        return $this->belongsTo(ContactVessel::class, 'vessel', 'id');
    }

    public function stationName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'station_code', 'id')->orderBy('station_code');
    }

    public function cargoDesc(): BelongsTo
    {
        return $this->belongsTo(Cargo::class, 'cargo', 'id');
    }


    public function clientName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'client', 'id');
    }

    public function stockDetails(): HasMany
    {
        return $this->hasMany(StockEntryDetail::class, 'stock_entry_id');
    }

    public function stockCharges(): HasMany
    {
        return $this->hasMany(StockCharge::class, 'stock_entry_id');
    }

    public function currencyName(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency', 'id');
    }

    public function stockHistory(): HasMany
    {
        return $this->hasMany(Stock::class, 'stock_id');
    }
}
