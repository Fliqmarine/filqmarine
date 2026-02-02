<?php

namespace App\Http\Resources;

use App\Helpers\Helper;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class UserResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $myVessels = ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->count();
        $onGoingShipments = Manifest::whereClientId(Helper::contactListId(auth()->id()))->count();
        $pendingQuotes = QuoteRequest::whereClientId(Helper::contactListId(auth()->id()))->count();
        $pendingInvoices = 0;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'notifications_count' => $this->notifications_count,
            'initial' => $this->initial,
            'api_token' => $this->api_token,
            'device_token' => $this->device_token,
            'read_notifications_count' => $this->read_notifications_count,
            'unread_notifications_count' => $this->unread_notifications_count,
            'my_vessels' => $myVessels,
            'on_going_shipments' => $onGoingShipments,
            'pending_quotes' => $pendingQuotes,
            'pending_invoices' => $pendingInvoices
        ];
    }
}
