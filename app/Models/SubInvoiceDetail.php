<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubInvoiceDetail extends Model
{
    protected $fillable =[
        'main_invoice_id',
        'description',
        'total_amount',
        'currency',
        'quantity',
        'gst',
        'sub_invoice_id',
        'total_price',
        'unit_price',
        'usd_net_value',
        'vessel_id',
        'additional_description'
    ];

    public function sub_invoice(): BelongsTo
    {
        return $this->belongsTo(SubInvoice::class);
    }

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(TariffMaster::class,'description');
    }



    public function getusdAmountAttributes()
    {
        if ($this->currency){
            $currencyRate = CurrencyRate::whereQuoteCurrency($this->currency)->first();
            $rate =  (int)$currencyRate->convertion_rate ?? 1;
        }
        else{
            $rate = 1;
        }
        $total_price = (int)$this->total_price ?? 0;
        return $rate * $total_price;
    }
}
