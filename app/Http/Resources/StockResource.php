<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Stock */
class StockResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => (string)$this->id,
            'vessel_po' => (string)$this->vessel_po,
            'mode_of_arrival' => (string)$this->mode_of_arrival,
            'arrival_date' => (string)$this->arrival_date ? Carbon::parse($this->arrival_date)->format('d-m-Y') : null,
            'transit_no' => (string)$this->transit_no,
            'stock_status' => (string)$this->stock_status,
            'status' => (string)$this->status,
            'active' => (string)$this->active,
            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,

            'stock_id' => (string)$this->stock_id,
            'quote_id' => (string)$this->quote_id,
            'manifest_id' => (string)$this->manifest_id,
            'pre_alert_id' => (string)$this->pre_alert_id,
            'consignee_id' => (string)$this->consignee_id,
            'client_id' => (string)$this->client_id,
            'vessel_id' => (string)$this->vessel->vessel_name,
            'supplier_id' => (string)$this->supplier->name,
            'origin_station_id' => (string)$this->originStation->station_code,
            'destination_station_id' => (string)$this->destination_station_id,

            'stock' => new StockEntryResource($this->whenLoaded('stock')),
//            'vessel' => new VesselResource($this->whenLoaded('vessel')),
//            'manifest' => new ManifestResource($this->whenLoaded('manifest')),
//            'quote' => new QuoteRequestResource($this->whenLoaded('quote')),
        ];
    }
}
