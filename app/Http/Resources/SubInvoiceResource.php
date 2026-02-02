<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\SubInvoice */
class SubInvoiceResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'main_invoice_id' => $this->main_invoice_id,
            'sub_invoice_no' => $this->sub_invoice_no,
            'shipment_no' => $this->shipment_no,
            'customer_ref_no' => $this->customer_ref_no,
            'payment_terms' => $this->payment_terms,
            'invoice_date' => $this->invoice_date,
            'due_date' => $this->due_date,
            'recipient' => $this->recipient,
            'notes' => $this->notes,
            'chargeable_weight' => $this->chargeable_weight,
            'invoice_amount' => $this->invoice_amount,
            'invoice_currency' => $this->invoice_currency,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'media_count' => $this->media_count,
            'sub_invoice_details_count' => $this->sub_invoice_details_count,

            'vessel_id' => $this->vessel_id,

            'vessel' => new VesselResource($this->whenLoaded('vessel')),
        ];
    }
}
