<?php

namespace App\Http\Controllers\Api;

use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\GeStock;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SapController extends Controller
{
    public function getGeStocks(Request $request)
    {
        $request = $request->json();

        $data = collect($request)->toArray();

        if (isset($data['TRANS_DATA'])) {
            $transData = $data['TRANS_DATA'];

            $geStock = GeStock::create([
                'purchase_order_number' => $transData['PURCHASE_ORDER_NUMBER'] ?? null,
                'external_reference' => $transData['EXTERNAL_REFERENCE'] ?? null,
                'vessel' => $transData['VESSEL'] ?? null,
                'currency' => $transData['CURRENCY'] ?? null,
                'customs_value' => $transData['CUSTOMS_VALUE'] ?? null,
                'expected_delivery_date' => $transData['EXPECTED_DELIVERY_DATE'] ?? null,
                'priority' => $transData['PRIORITY'] ?? null,
                'description' => $transData['DESCRIPTION'] ?? null,
                'expected_warehouse' => $transData['EXPECTEDWAREHOUSE'] ?? null,
                'supplier' => $transData['SUPPLIER'] ?? null,
            ]);

            $vesselInfo = $transData['VESSEL'] ?? null;
            $supplierInfo = $transData['SUPPLIER'] ?? null;

            $vesselName = is_array($vesselInfo) && isset($vesselInfo[0]['NAME']) ? $vesselInfo[0]['NAME'] : null;
            $supplierName = is_array($supplierInfo) && isset($supplierInfo[0]['NAME']) ? $supplierInfo[0]['NAME'] : null;

            $contactVessel = $vesselName
                ? ContactVessel::where('vessel_name', 'LIKE', $vesselName)->first()
                : null;

//            $contactSupplier = $supplierName
//                ? ContactList::where('name', 'LIKE', $supplierName)->first()
//                : null;

            $contactSupplier = null;

            if ($supplierName) {
                $normalized = strtolower(trim($supplierName));

                $contactSupplier = ContactList::whereRaw(
                    'LOWER(TRIM(name)) = ?',
                    [$normalized]
                )->first();

                if (! $contactSupplier) {
                    $contactSupplier = ContactList::create([
                        'name' => trim($supplierName),
                        'group_id' => 8,
                    ]);
                }
            }



            $currency = !empty($transData['CURRENCY'])
                ? Currency::whereCode($transData['CURRENCY'])->first()
                : null;

            $stockEntry = new StockEntry();
            $stockEntry->entry_date = Carbon::now();
            $stockEntry->arrival_date = $transData['EXPECTED_DELIVERY_DATE'] ?? null;
            $stockEntry->vessel_po_no = $transData['PURCHASE_ORDER_NUMBER'] ?? null;
            $stockEntry->vessel = $contactVessel?->id;
            $stockEntry->client = $contactVessel?->contact_list_id;
            $stockEntry->supplier = $contactSupplier?->id;
            $stockEntry->currency = $currency?->id;
            $stockEntry->cargo_value = $transData['CUSTOMS_VALUE'] ?? null;
            $stockEntry->cargo = 1;
            $stockEntry->cargo_hsn = '73269080';
            $stockEntry->ge_stock_id = $geStock->id;
            $stockEntry->status = StockEntryStatus::PENDING;
            $stockEntry->save();

            $stock = new Stock();
            $stock->stock_id = $stockEntry->id;
            $stock->client_id = $stockEntry->client;
            $stock->vessel_id = $stockEntry->vessel;
            $stock->supplier_id = $stockEntry->supplier;
            $stock->vessel_po = $stockEntry->vessel_po_no;
            $stock->arrival_date = $stockEntry->arrival_date;
            $stock->ge_stock_id = $geStock->id;
            $stock->stock_status = StockEntryStatus::PENDING;
            $stock->status = StockStatus::StockCreated;
            $stock->save();

            return response()->json([
                "data" => [
                    [
                        "data_id" => $geStock->id,
                        "purchase_order_number" => $geStock->purchase_order_number,
                        "updated_at" => Carbon::parse( $geStock->updated_at)->toDateTimeString()
                    ]
                ],
                'message' => 'GeStocks processed',
            ]);
        } else {
            return response()->json([
                "data" => [],
                'message' => 'Missing TRANS_DATA, operation was cancelled',
            ], 400);
        }
    }
}
