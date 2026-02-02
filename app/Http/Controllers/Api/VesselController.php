<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\VesselCollection;
use App\Http\Resources\VesselResource;
use App\Models\ContactVessel;

class VesselController extends Controller
{
    public function index()
    {
        $vessels = ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->paginate(5);

        return $this->sendResponse(new VesselCollection($vessels),'Vessels fetched successfully');

//        return $this->sendResponse(VesselResource::collection($vessels),'Vessels fetched successfully');

    }

    public function vesselList()
    {
        $vessels = ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->get(['id','vessel_name']);
        $vesselList = collect($vessels);
        return $this->sendResponse($vesselList,'Vessels fetched successfully');
    }
}
