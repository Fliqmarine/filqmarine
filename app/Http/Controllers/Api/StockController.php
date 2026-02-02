<?php

namespace App\Http\Controllers\Api;

use App\Enums\ManifestStatus;
use App\Enums\StockStatus;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceSplitUpResource;
use App\Http\Resources\ManifestResource;
use App\Http\Resources\StockResource;
use App\Models\InvoiceSplitUp;
use App\Models\Manifest;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Stock::whereClientId(Helper::contactListId(auth()->id()));

        if ($request->vessel) {
            $vessel = explode(',', $request->vessel);
            $query->whereIn('vessel_id', $vessel);
        }

        $stocks = $query->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
            ->orderByDesc('stock_id')->with(['stock'])->get();
        return $this->sendResponse(StockResource::collection($stocks),'Stocks fetched successfully');
    }
    public function jobs(Request $request)
    {
        $query = Manifest::whereNotIn('status', [ManifestStatus::Completed, ManifestStatus::PreAlertStage4])
            ->whereClientId(Helper::contactListId(auth()->id()));

        if ($request->vessel) {
//            $vessel = explode(',', $request->vessel);
            $query->whereJsonContains('vessel_id', $request->vessel);
        }

        $jobs = $query->orderByDesc('id')
            ->get();
        return $this->sendResponse(ManifestResource::collection($jobs),'Jobs fetched successfully');
    }

    public function invoice(Request $request)
    {
        $query = InvoiceSplitUp::whereRelation('main_invoice','client_id',Helper::contactListId(auth()->id()));

        if ($request->vessel) {
            $query->whereRelation('main_invoice','vessel_id' ,$request->vessel);
        }

        $invoices = $query->orderByDesc('id')
                        ->get();
        return $this->sendResponse(InvoiceSplitUpResource::collection($invoices),'Invoices fetched successfully');
    }
}
