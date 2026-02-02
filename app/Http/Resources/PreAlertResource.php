<?php

namespace App\Http\Resources;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\PreAlert */
class PreAlertResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => (string)$this->id,
            'pre_alert_code' => (string)$this->pre_alert_code,
            'temp_inv_no' => (string)$this->temp_inv_no,
            'vessel_id' => (string)Helper::getVesselName($this->vessel_id),
            'pre_alert_number' => (string)$this->pre_alert_number,
            'pre_alert_number_2' => (string)$this->pre_alert_number_2,
            'pre_alert_name' => (string)$this->pre_alert_name,
            'pre_alert_etd' => (string)$this->pre_alert_etd,
            'pre_alert_eta' => (string)$this->pre_alert_eta,
            'status' => (string)$this->status,
            'stage_status' => (string)$this->stage_status,
            'comment' => (string)$this->comment,
            'parent_id' => (string)$this->parent_id,
            'created_by' => (string)$this->created_by,
            'updated_by' => (string)$this->updated_by,
            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,
            'media_count' => (string)$this->media_count,
            'pre_alert_details_count' => (string)$this->pre_alert_details_count,

            'manifest_id' => (string)$this->manifest_id,
            'quote_id' => (string)$this->quote_id,
            'client_id' => (string)$this->client_id,

//            'client' => new ContactListResource($this->whenLoaded('client')),
//            'manifest' => new ManifestResource($this->whenLoaded('manifest')),
//            'quote' => new QuoteRequestResource($this->whenLoaded('quote')),
        ];
    }
}
