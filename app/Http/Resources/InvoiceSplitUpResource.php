<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\InvoiceSplitUp */
class InvoiceSplitUpResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {

        return [
            'id' => (string)$this->id,
            'sub_invoice' => $this->sub_invoice,
            'invoice_no' => (string)$this->invoice_no,
            'invoice_date' => (string)$this->invoice_date ? Carbon::parse($this->invoice_date)->format('d-m-Y') : null,
            'amount' => (string)($this->amount ? number_format($this->amount,2) : '0.00'),
            'status' => (string)$this->status,
            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,
            'media_count' => (string)$this->media_count,

            'invoice_id' => (string)$this->invoice_id,
            'main_invoice_id' => (string)$this->main_invoice_id,
            'vessel' => (string)$this->main_invoice->vessel->vessel_name,

//            'invoice' => new InvoiceResource($this->whenLoaded('invoice')),
//            'main_invoice' => new MainInvoiceResource($this->whenLoaded('main_invoice')),
        ];
    }
}
