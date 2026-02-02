<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GeStock extends Model
{
    use HasFactory;

    protected $table = 'ge_stocks';

    protected $fillable = [
        'purchase_order_number',
        'external_reference',
        'vessel',
        'currency',
        'customs_value',
        'expected_delivery_date',
        'priority',
        'description',
        'expected_warehouse',
        'supplier',
        'forwarder_name',
        'po_request_number',
        'po_sap_number',
        'order_status',
        'order_description',
        'is_heavy_weight',
        'is_odd_size',
        'is_dangerous_goods',
        'weight',
        'dimension',
        'transport_mode',
        'stock_date',
        'pack_status',
        'gesco_order_no',
        'current_location',
        'delivery_date',
        'station_code',
        'sync_status',
        'sync_message',
        'synced_at'
    ];

    protected $casts = [
        'vessel' => 'array',
        'expected_warehouse' => 'array',
        'supplier' => 'array',
        'expected_delivery_date' => 'date',
        'stock_date' => 'date',
        'delivery_date' => 'date',
        'is_heavy_weight' => 'boolean',
        'is_dangerous_goods' => 'boolean',
        'synced_at' => 'datetime'
    ];

    public function geStockDetails(): HasMany
    {
        return $this->hasMany(GeStockDetail::class);
    }

    public function stationName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'station_code', 'id')->orderBy('station_code');
    }


    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->order_status = "PENDING";
        });
    }
}
