<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\AirportCode */
class AirportCodeResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'city_name' => $this->city_name,
            'airport_code' => $this->airport_code,
            'airport_name' => $this->airport_name,
            'country_name' => $this->country_name,
            'country_abbreviation' => $this->country_abbreviation,
            'world_area_code' => $this->world_area_code,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'airport_code_name' => $this->airport_code_name,
        ];
    }
}
