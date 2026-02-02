<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\ContactList */
class ContactListResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'unique_id' => $this->unique_id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'abbreviation_name' => $this->abbreviation_name,
            'station_code' => $this->station_code,
            'email' => $this->email,
            'telephone_no' => $this->telephone_no,
            'fax_no' => $this->fax_no,
            'country' => $this->country,
            'country_code' => $this->country_code,
            'city' => $this->city,
            'address' => $this->address,
            'postal_code' => $this->postal_code,
            'client_pic_name' => $this->client_pic_name,
            'client_pic_email' => $this->client_pic_email,
            'client_pic_telephone' => $this->client_pic_telephone,
            'client_pic_fax_no' => $this->client_pic_fax_no,
            'account_pic_name' => $this->account_pic_name,
            'account_pic_email' => $this->account_pic_email,
            'account_pic_telephone' => $this->account_pic_telephone,
            'account_pic_fax' => $this->account_pic_fax,
            'eori_no' => $this->eori_no,
            'custom_airport' => $this->custom_airport,
            'billing_address' => $this->billing_address,
            'payment_terms' => $this->payment_terms,
            'notify_party' => $this->notify_party,
            'vat_number' => $this->vat_number,
            'account_pic_country' => $this->account_pic_country,
            'account_pic_city' => $this->account_pic_city,
            'account_pic_instruction' => $this->account_pic_instruction,
            'credit_limit' => $this->credit_limit,
            'key_pic_name' => $this->key_pic_name,
            'key_pic_email' => $this->key_pic_email,
            'key_pic_telephone' => $this->key_pic_telephone,
            'key_pic_fax_no' => $this->key_pic_fax_no,
            'active' => $this->active,
            'lat' => $this->lat,
            'lon' => $this->lon,
            'formatted_address' => $this->formatted_address,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'station_detail' => $this->station_detail,

            'group_id' => $this->group_id,
            'airport_code' => $this->airport_code,
            'currency_id' => $this->currency_id,
            'opp_manager_id' => $this->opp_manager_id,

            'airPortCodeList' => new AirportCodeResource($this->whenLoaded('airPortCodeList')),
            'airPortList' => new AirportCodeResource($this->whenLoaded('airPortList')),
            'currencyName' => new CurrencyResource($this->whenLoaded('currencyName')),
            'oppManager' => new UserResource($this->whenLoaded('oppManager')),
        ];
    }
}
