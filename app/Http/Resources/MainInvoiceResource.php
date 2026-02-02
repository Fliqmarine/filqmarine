<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\MainInvoice */
class MainInvoiceResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'invoice_id' => $this->invoice_id,
            'invoice_no' => $this->invoice_no,
            'customer_ref_no' => $this->customer_ref_no,
            'payment_terms' => $this->payment_terms,
            'invoice_date' => $this->invoice_date,
            'due_date' => $this->due_date,
            'recipient' => $this->recipient,
            'notes' => $this->notes,
            'hub_amount' => $this->hub_amount,
            'client_amount' => $this->client_amount,
            'invoice_amount' => $this->invoice_amount,
            'invoice_currency' => $this->invoice_currency,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'media_count' => $this->media_count,
            'sub_invoices_count' => $this->sub_invoices_count,

            'client_id' => $this->client_id,
            'vessel_id' => $this->vessel_id,

            'clientList' => new ContactListResource($this->whenLoaded('clientList')),
            'vessel' => new VesselResource($this->whenLoaded('vessel')),
        ];
    }
}
