<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\StockEntry */
class StockEntryResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => (string)$this->id,
            'stock_entry_no' => (string)$this->stock_entry_no,
            'arrival_date' => (string)$this->arrival_date,
            'entry_date' => (string)$this->entry_date,
            'vessel_po_no' => (string)$this->vessel_po_no,
            'cargo_hsn' => (string)$this->cargo_hsn,
            'country' => (string)$this->country,
            'transit_no' => (string)$this->transit_no,
            'package_type' => (string)$this->package_type,
            'status' => (string)$this->status,
            'repacking_status' => (string)$this->repacking_status,
            'repacking_status_remarks' => (string)$this->repacking_status_remarks,
            'fumigation_status' => (string)$this->fumigation_status,
            'no_of_pieces' => (string)$this->no_of_pieces,
            'total_weight' => (string)$this->total_weight,
            'cargo_value' => (string)$this->cargo_value,
            'cargo_charges' => (string)$this->cargo_charges,
            'mode_of_arrival' => (string)$this->mode_of_arrival,
            'pickup_status' => (string)$this->pickup_status,
            'storage_type' => (string)$this->storage_type,
            'comments' => (string)$this->comments,
            'eu_reference' => (string)$this->eu_reference,
            't1_validity_date' => (string)$this->t1_validity_date,
            'exa_validity_date' => (string)$this->exa_validity_date,
            'is_approved' => (string)$this->is_approved,
            'is_remainder_mail_sent' => (string)$this->is_remainder_mail_sent,
            'remainder_count' => (string)$this->remainder_count,
            'active' => (string)$this->active,
            'created_by' => (string)$this->created_by,
            'updated_by' => (string)$this->updated_by,
            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,
            'media_count' => (string)$this->media_count,
            'stock_charges_count' => (string)$this->stock_charges_count,
            'stock_details_count' => (string)$this->stock_details_count,
            'stock_history_count' => (string)$this->stock_history_count,

            'station_code' => (string)$this->station_code,
            'vessel' => (string)$this->vessel,
            'client' => (string)$this->client,
            'supplier' => (string)$this->supplier,
            'cargo' => (string)$this->cargo,
            'currency' => (string)$this->currency,

//            'cargoDesc' => new CargoResource($this->whenLoaded('cargoDesc')),
//            'clientName' => new ContactListResource($this->whenLoaded('clientName')),
//            'currencyName' => new CurrencyResource($this->whenLoaded('currencyName')),
//            'stationName' => new ContactListResource($this->whenLoaded('stationName')),
//            'stockCharges' => StockChargeResource::collection($this->whenLoaded('stockCharges')),
//            'stockDetails' => StockEntryDetailResource::collection($this->whenLoaded('stockDetails')),
//            'stockHistory' => StockResource::collection($this->whenLoaded('stockHistory')),
//            'supplierName' => new ContactListResource($this->whenLoaded('supplierName')),
//            'vesselName' => new VesselResource($this->whenLoaded('vesselName')),
        ];
    }
}
