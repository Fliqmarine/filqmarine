<?php

namespace App\Http\Resources;

use App\Helpers\Helper;
use App\Models\PreAlert;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Manifest */
class ManifestResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $preAlert = PreAlert::whereManifestId($this->id)->first();
        $airportCodeOrigin = $this->quote->originAirport->airport_code ?? ' ';
        $countryOrigin = $this->quote->originAirport->country_name ?? ' ';
        $origin = $airportCodeOrigin.' ('.$countryOrigin.')';
        $airportCodeDestination = $this->quote->destinationAirport->airport_code ?? ' ';
        $countryDestination = $this->quote->destinationAirport->country_name ?? ' ';
        $destination = $airportCodeDestination.' ('.$countryDestination.')';


        return [
            'id' => (string)$this->id,
            'manifest_code' => (string)$this->manifest_code,
            'activation' => (string)$this->activation,
            'deadline' => (string)$this->deadline,
            'mode_of_arrival' => (string)$this->mode_of_arrival[0],
            'is_quote_request' => (string)$this->is_quote_request,
            'agent_instruction' => (string)$this->agent_instruction,
            'customer_po_ref' => (string)$this->customer_po_ref,
            'is_request_approved' => (string)$this->is_request_approved,
            'status' => (string)$this->status,
            'notify_party' => (string)$this->notify_party,
            'mail_pdf_token' => (string)$this->mail_pdf_token,
            'is_remainder_mail_sent' => (string)$this->is_remainder_mail_sent,
            'remainder_count' => (string)$this->remainder_count,
            'created_by' => (string)$this->created_by,
            'updated_by' => (string)$this->updated_by,
            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,
            'media_count' => (string)$this->media_count,

            'quote_id' => (string)$this->quote_id,
            'client_id' => (string)$this->client_id,
            'vessel_id' => (string)Helper::getVesselName($this->vessel_id),
            'station_code' => (string)$this->station_code,
            'consignee_id' => (string)$this->consignee_id,
            'consignee_airport_code' => (string)$this->consignee_airport_code,
            'pre_alert' => $preAlert ? new PreAlertResource($preAlert) : null,
            'origin' => (string)$origin,
            'destination' => (string)$destination,

//            'consigneeAirport' => new AirportCodeResource($this->whenLoaded('consigneeAirport')),
//            'currencyName' => new CurrencyResource($this->whenLoaded('currencyName')),
//            'destinationAirport' => new AirportCodeResource($this->whenLoaded('destinationAirport')),
//            'manifestId' => new ManifestResource($this->whenLoaded('manifestId')),
//            'remainderId' => new ManifestResource($this->whenLoaded('remainderId')),
//            'vessel' => new VesselResource($this->whenLoaded('vessel')),
        ];
    }
}
