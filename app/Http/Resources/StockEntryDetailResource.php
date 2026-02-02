<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\StockEntryDetail */
class StockEntryDetailResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'length' => $this->length,
            'width' => $this->width,
            'height' => $this->height,
            'weight' => $this->weight,
            'pieces' => $this->pieces,
            'dg' => $this->dg,
            'medicine' => $this->medicine,
            'package_type' => $this->package_type,
            'repacking_status' => $this->repacking_status,
            'cw_air' => $this->cw_air,
            'cw_courier' => $this->cw_courier,
            'cbm' => $this->cbm,
            'chargeable_weight' => $this->chargeable_weight,
            'cargo_type' => $this->cargo_type,
            'warehouse_location' => $this->warehouse_location,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'stock_entry_id' => $this->stock_entry_id,

            'stockEntry' => new StockEntryResource($this->whenLoaded('stockEntry')),
        ];
    }
}
