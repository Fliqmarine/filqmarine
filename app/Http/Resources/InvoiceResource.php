<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Invoice */
class InvoiceResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'temp_invoice_no' => $this->temp_invoice_no,
            'vessel_id' => $this->vessel_id,
            'invoice_date' => $this->invoice_date,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'amount' => $this->amount,
            'invoice_details_count' => $this->invoice_details_count,
            'main_invoices_count' => $this->main_invoices_count,
            'media_count' => $this->media_count,
            'pre_alert_vendors_count' => $this->pre_alert_vendors_count,

            'client_id' => $this->client_id,

            'client' => new ContactListResource($this->whenLoaded('client')),
        ];
    }
}
