<?php

namespace App\Http\Resources;

use App\Enums\QuoteRequestStatus;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\QuoteRequest */
class QuoteRequestResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $airportCodeOrigin = $this->originAirport->airport_code ?? ' ';
        $countryOrigin = $this->originAirport->country_name ?? ' ';
        $origin = $airportCodeOrigin.' ('.$countryOrigin.')';
        $airportCodeDestination = $this->destinationAirport->airport_code ?? ' ';
        $countryDestination = $this->destinationAirport->country_name ?? ' ';
        $destination = $airportCodeDestination.' ('.$countryDestination.')';
        $this->vessel_id = array_unique($this->vessel_id);
        $status = '';
        switch ($this->status){
            case(QuoteRequestStatus::HubPending == $this->status):
                $status = 'Hub Tariff Pending';
                break;
            case(QuoteRequestStatus::HubTariff == $this->status):
                $status = 'Hub Tariff Updated';
                break;
            case(QuoteRequestStatus::HubTariffApproved == $this->status):
                $status = 'Hub Tariff Approved';
                break;
            case(QuoteRequestStatus::HubTariffRejected == $this->status):
                $status = 'Hub Tariff Rejected';
                break;
            case(QuoteRequestStatus::ClientPending == $this->status):
                $status = 'Client Tariff Pending';
                break;
            case(QuoteRequestStatus::ClientTariff == $this->status):
                $status = 'Client Tariff Updated';
                break;
            case(QuoteRequestStatus::ClientTariffApproved == $this->status):
                $status = 'Client Tariff Approved';
                break;
            case(QuoteRequestStatus::ClientTariffRejected == $this->status):
                $status = 'Client Tariff Rejected';
                break;
            case(QuoteRequestStatus::ClientCancelled == $this->status):
                $status = 'Client Cancelled';
                break;
            case(QuoteRequestStatus::ManifestCreated == $this->status):
                $status = 'Manifest Created';
                break;
        }
        return [
            'id' => (string)$this->id,
            'quote_ref' => (string)$this->quote_ref,
            'link_ref_no' => (string)$this->link_ref_no,
            'vendor_name' => (string)$this->vendor_name,
            'purchase_amount' => (string)$this->purchase_amount,
            'usd_amount' => (string)$this->usd_amount,
            'vendor_po' => (string)$this->vendor_po,
            'request_date' => (string)$this->request_date,
            'vessel_id' => (string)Helper::getVesselName($this->vessel_id),
            'tariff_template_id' => (string)$this->tariff_template_id,
            'origin_country' => (string)$this->origin_country,
            'destination_country' => (string)$this->destination_country,
            'vessel_eta' => (string)$this->vessel_eta,
            'vessel_etd' => (string)$this->vessel_etd,
            'service_required' => implode(',',$this->service_required),
            'comment' => (string)$this->comment,
            'status' => (string)$status,
            'created_by' => (string)$this->created_by,
            'updated_by' => (string)$this->updated_by,
            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,
            'media_count' => (string)$this->media_count,

            'currency' => (string)$this->currency,
            'client_id' => (string)$this->client_id,
            'station_id' => (string)$this->station_id,
            'origin_airport_code' => (string)$origin,
            'destination_airport_code' => (string)$destination,

//            'currencyName' => new CurrencyResource($this->whenLoaded('currencyName')),
//            'destinationAirport' => new AirportCodeResource($this->whenLoaded('destinationAirport')),
//            'originAirport' => new AirportCodeResource($this->whenLoaded('originAirport')),
        ];
    }
}
