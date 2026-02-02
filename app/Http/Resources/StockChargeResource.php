<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\StockCharge */
class StockChargeResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'invoice' => $this->invoice,
            'charges' => $this->charges,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'stock_entry_id' => $this->stock_entry_id,
            'agent' => $this->agent,
            'currency' => $this->currency,

            'currencyName' => new CurrencyResource($this->whenLoaded('currencyName')),
            'stockEntry' => new StockEntryResource($this->whenLoaded('stockEntry')),
        ];
    }
}
