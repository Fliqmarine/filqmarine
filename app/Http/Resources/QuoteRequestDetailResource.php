<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\QuoteRequestDetail */
class QuoteRequestDetailResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'quote_request_id' => $this->quote_request_id,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'stock_entry_id' => $this->stock_entry_id,

            'stock' => new StockEntryResource($this->whenLoaded('stock')),
        ];
    }
}
