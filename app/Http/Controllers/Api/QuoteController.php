<?php

namespace App\Http\Controllers\Api;

use App\Enums\QuoteRequestStatus;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\QuoteRequestResource;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $query = QuoteRequest::whereClientId(Helper::contactListId(auth()->id()))
            ->whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated, QuoteRequestStatus::QuoteCancelled]);
        if($request->vessel){
            $query->whereJsonContains('vessel_id', $request->vessel);
        }
            $quotes = $query->orderByDesc('id')->get();
        return $this->sendResponse(QuoteRequestResource::collection($quotes),'Stocks fetched successfully');
    }
}
