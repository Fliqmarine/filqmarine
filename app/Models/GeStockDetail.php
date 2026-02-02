<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;

class GeStockDetail extends Model
{
    protected $fillable = [
        'ge_stock_id',
        'length',
        'width',
        'height',
        'weight',
        'dimension',
        'is_heavy_weight',
        'is_odd_size',
        'is_dangerous_goods',
    ];

    protected $casts = [
        'is_heavy_weight' => 'boolean',
        'is_odd_size' => 'boolean',
        'is_dangerous_goods' => 'boolean',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    public function geStock(): BelongsTo
    {
        return $this->belongsTo(GeStock::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->length && $model->width && $model->height) {
                $model->dimension = Number::format($model->length,0) . 'x' . Number::format($model->width, 0) . 'x' . Number::format($model->height, 0);
            }
        });
    }
}
