<?php

namespace App\Http\Controllers;

use App\Enums\ModeArrival;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Http\Livewire\Client\StockDetail;
use App\Models\ApiSyncHash;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\JadyStock;
use App\Models\JadyStockDetail;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\ManifestVessel;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\QuoteRequest;
use App\Models\QuoteRequestDetail;
use App\Models\QuoteTariff;
use App\Models\QuoteTariffCharge;
use App\Models\Stock;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\SubInvoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class TestController extends Controller
{
    public function stockEntryWeightUpdate()
    {
        $stocks = StockEntry::all();
        foreach($stocks as $stock){
            $stockDetail = StockEntryDetail::whereStockEntryId($stock->id)->sum('weight');
            StockEntry::whereId($stock->id)->update(['total_weight' => $stockDetail]);
        }
        dd('stock updated');
    }

    public function tempInvoiceUpdate()
    {
        $manifestVessels = ManifestVessel::all();
        $preAlerts = PreAlert::all();
        $preAlertVendors = PreAlertVendor::all();

        foreach($manifestVessels as $manifestVessel){
            if(empty($manifestVessel->manifest->quote)){
            }
            else{
                ManifestVessel::whereId($manifestVessel->id)->update(['temp_invoice_no' => optional($manifestVessel->manifest->quote)->link_ref_no]);
            }
        }
        foreach($preAlerts as $preAlert){
            if(empty($preAlert->manifest->quote)){
            }
            else {
                PreAlert::whereManifestId($preAlert->manifest_id)->update(['temp_inv_no' => optional($preAlert->manifest->quote)->link_ref_no]);
            }
        }

        foreach($preAlertVendors as $preAlertVendor){
            if(empty($preAlertVendor->preAlert->manifest->quote)){
            }
            else {
                PreAlertVendor::whereId($preAlertVendor->id)->update(['temp_inv_no' => optional($preAlertVendor->preAlert->manifest->quote)->link_ref_no]);
            }

        }
        dd('Manifest updated');
    }

    public function deleteQuote()
    {
        $q = [
            'ICN10081',
            'ICN10080',
            'ICN10019',
            'BAH0002',
        ];

        $stockEntry = StockEntry::whereIn('stock_entry_no',$q)->pluck('id')->toArray();
        $stocks = Stock::whereIn('stock_id',$stockEntry)->pluck('id')->toArray();
        foreach($stocks as $stock){
            $getStock = Stock::find($stock);
            $quote = QuoteRequest::whereId($getStock['quote_id'])->first();
            if($quote) {
                QuoteRequestDetail::whereQuoteRequestId($quote->id)->delete();
                QuoteTariff::whereQuoteId($quote->id)->delete();
                QuoteTariffCharge::whereQuoteId($quote->id)->delete();
                $quote->delete();
            }
            $getStock->delete();
        }
        StockEntryDetail::whereIn('stock_entry_id',$stockEntry)->delete();
        StockCharge::whereIn('stock_entry_id',$stockEntry)->delete();
        StockEntry::whereIn('stock_entry_no',$q)->delete();
        dd('deleted');
    }
    public function deleteManifest()
    {
        $m = [
            'SIN10063',
            'BAH0007',
            'BAH0004'

        ];

        $stockEntry = StockEntry::whereIn('stock_entry_no',$m)->pluck('id')->toArray();
        $stocks = Stock::whereIn('stock_id',$stockEntry)->pluck('id')->toArray();
        foreach($stocks as $stock){
            $getStock = Stock::find($stock);
            $manifest = Manifest::whereId($getStock['manifest_id'])->first();
            if($manifest){
                ManifestDetail::whereManifestId($manifest->id)->delete();
                ManifestRevision::whereManifestId($manifest->id)->delete();
                ManifestVessel::whereManifestId($manifest->id)->delete();
                $manifest->delete();
            }

            $quote = QuoteRequest::whereId($getStock['quote_id'])->first();
            if($quote) {
                QuoteRequestDetail::whereQuoteRequestId($quote->id)->delete();
                QuoteTariff::whereQuoteId($quote->id)->delete();
                QuoteTariffCharge::whereQuoteId($quote->id)->delete();
                $quote->delete();
            }
            $getStock->delete();
        }
        StockEntryDetail::whereIn('stock_entry_id',$stockEntry)->delete();
        StockCharge::whereIn('stock_entry_id',$stockEntry)->delete();
        StockEntry::whereIn('stock_entry_no',$m)->delete();
        dd('deleted');
    }

    public function subInvoiceUpdate()
    {
        $subInvoices = SubInvoice::all();
        foreach($subInvoices as $subInvoice){
            $subInvoice->invoice_date = optional($subInvoice->mainInvoice)->invoice_date;
            $subInvoice->save();
        }
        dd('Sub Invoice Updated');
    }

    public function mailTest()
    {
        $data = [
//            'send_to' => ['manus.manoj558@gmail.com'],
            'send_to' => ['manus.manoj558@gmail.com','manoj.pachamuthu@eirsworld.com','nagarjun.thiruvengadam@eirsworld.com','harrish.gunasekaran@eirsworld.com','arjunabimanyu20@gmail.com'],
//            'cc_to' => ['bebin.raju@etgworld.com','pranita.jain@etgworld.com','abhishek.jain@etgworld.com','sumantra.banerjee@etgworld.com','saviraj.shetty@etgworld.com'],
            'subject' => 'fliq test mail',
        ];

        try{

            Mail::send('pages.email.manifest-detail', $data, function ($message) use ($data) {
                $date = Carbon::now()->format("d-m-Y");
                $message->to($data["send_to"], config('app.name'))
                    ->subject($data["subject"]);

            });

            dd('Mail sent');
        }catch (\Exception $exception){
            dd($exception);
        }

    }

    public function updateKeyManager()
    {
        $prealerts = PreAlert::all();
        foreach ($prealerts as $prealert){
            $prealert->key_account_manager_id = optional($prealert->manifest)->created_by;
            $prealert->save();
        }
        dd('executed');
    }

//    public function fetchAndSaveJadyStock()
//    {
//        $response = Http::get(env('JADY_STOCK_API_URL'));
//
//        if ($response->failed()) {
//            dd('❌ API request failed', $response->status(), $response->body());
//        }
//
//        $data = $response->json();
//
//        if (!isset($data['data']) || empty($data['data'])) {
//            dd('🟡 No stock data found in API response');
//        }
//
//        $pvgStocks = collect($data['data'])->filter(function ($stockItem) {
//            return isset($stockItem['CargoLocation']) && $stockItem['CargoLocation'] === 'PVG';
//        });
//
//        foreach ($pvgStocks as $stockItem) {
//
//            $existingStock = Stock::where('vessel_po', $stockItem['PONumber'])->exists();
//
//            if ($existingStock) {
//                \Log::info("⏭️ Skipped PO Number {$stockItem['PONumber']} — already exists in Stock table");
//                continue;
//            }
//
//            $vessel = ContactVessel::firstOrCreate(
//                ['vessel_name' => $stockItem['VesselName']],
//                ['contact_list_id' => 8],
//            );
//
//            $supplier = ContactList::firstOrCreate(
//                ['name' => $stockItem['SupplierName']],
//                ['group_id' => 8],
//            );
//
//            $vesselId = $vessel->id;
//
//            $jadyStock = JadyStock::updateOrCreate(
//                ['stock_id' => $stockItem['StockID']], // unique key
//                [
//                    'vessel_id' => $vesselId,
//                    'vessel_name' => $stockItem['VesselName'],
//                    'po_no' => $stockItem['PONumber'],
//                    'supplier' => $stockItem['SupplierName'],
//                    'cargo_value' => $stockItem['CargoValue'],
//                    'cargo_location' => $stockItem['CargoLocation'],
//                    'custom_reference' => $stockItem['CustomsReference'],
//                    'mode_of_arrival' => $stockItem['ModeOfArrival'],
//                    'transit_id' => $stockItem['TransitID'],
//                    'entry_date' => $stockItem['EntryDate'],
//                    'is_dg' => $stockItem['IsDG'],
//                    'status' => $stockItem['Status'],
//                ]
//            );
//
//            if (!empty($stockItem['CargoEntries'])) {
//                foreach ($stockItem['CargoEntries'] as $cargo) {
//                    JadyStockDetail::updateOrCreate(
//                        [
//                            'jady_stock_id' => $jadyStock->id,
//                            'pieces' => $cargo['NoOfPackages'],
//                            'length' => $cargo['Length'],
//                            'width' => $cargo['Width'],
//                            'height' => $cargo['Height'],
//                            'weight' => $cargo['ActualWeight'],
//                        ],
//                        [
//                            'cw_air' => $cargo['VWeightAir'],
//                            'cw_courier' => $cargo['VWeightCourier'],
//                            'cbm' => $cargo['CBM'],
//                            'cargo_description' => $cargo['CargoItemDescription'],
//                            'cargo_type' => $cargo['CargoType'],
//                            'unit_price' => $cargo['UnitPrice'],
//                        ]
//                    );
//                }
//            }
//
//            if($stockItem['ModeOfArrival'] == 'SL' || $stockItem['ModeOfArrival'] == 'SF' || $stockItem['ModeOfArrival'] == 'A'){
//                $storage_type = 'Bonded';
//            }else{
//                $storage_type = 'Non-Bonded';
//            }
//
//            $stockEntry = StockEntry::updateOrCreate(
//                [
//                    'station_code' => 935,
//                    'origin_station_code' => 935,
//                    'arrival_date' => Carbon::now(),
//                    'entry_date' => $stockItem['EntryDate'],
//                    'vessel' => $vesselId,
//                    'client' => $vessel->contact_list_id,
//                    'supplier' => $supplier->id,
//                    'vessel_po_no' => $stockItem['PONumber'],
//                    'cargo' => 1,
//                    'cargo_hsn' => '73269080',
//                    'transit_no' => $stockItem['TransitID'],
//                    'cargo_value' => $stockItem['CargoValue'],
//                    'pickup_status' => $stockItem['IsPickup'],
//                    'mode_of_arrival' => $stockItem['ModeOfArrival'],
//                    'storge_type' => $storage_type,
//                    'status' => StockEntryStatus::NEW,
//                    'created_by' => 1,
//                ],
//            );
//
//            if (!empty($stockItem['CargoEntries'])) {
//                foreach ($stockItem['CargoEntries'] as $cargo) {
//                    $stockDetail = new StockEntryDetail();
//                    $stockDetail->stock_entry_id = $stockEntry->id;
//                    $stockDetail->length = $cargo['Length'];
//                    $stockDetail->width = $cargo['Width'];
//                    $stockDetail->height = $cargo['Height'];
//                    $stockDetail->weight = $cargo['ActualWeight'];
//                    $stockDetail->pieces = $cargo['NoOfPackages'];
//                    $stockDetail->cw_air = $cargo['VWeightAir'];
//                    $stockDetail->cw_courier = $cargo['VWeightCourier'];
//                    $stockDetail->cbm = $cargo['CBM'];
//                    $stockDetail->save();
//                }
//            }
//
//            $prefix = $stockEntry->stationName->station_code;
//            $contact_last_id = StockEntry::whereOriginStationCode($stockEntry->station_code)->orderByDesc('id')->whereNotNull('stock_entry_no')->first();
//            $contact_id_tmp = $contact_last_id ? substr($contact_last_id->stock_entry_no,
//                strlen($prefix)) : "0000";
//            $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);
//
//            StockEntry::whereId($stockEntry->id)->update([
//                'stock_entry_no' => $unique_code,
//            ]);
//
//            $stock = Stock::updateOrCreate(
//                [
//                    'stock_id' => $stockEntry->id,
//                    'client_id' => $vessel->contact_list_id,
//                    'vessel_id' => $vesselId,
//                    'supplier_id' => $supplier->id,
//                    'origin_station_code' => 935,
//                    'vessel_po' => $stockItem['PONumber'],
//                    'mode_of_arrival' => $stockItem['ModeOfArrival'],
//                    'arrival_date' => Carbon::now(),
//                    'transit_no' => $stockItem['TransitID'] ?? null,
//                    'stock_status' => StockEntryStatus::NEW,
//                    'status' => StockStatus::StockCreated,
//                ]
//            );
//
//        }
//
//        dd('✅ Jady stock data saved successfully with PVG filter (skipping existing PO Numbers)!');
//    }

//    public function fetchAndSaveJadyStock()
//    {
//        try {
//
//            $response = Http::timeout(60)->get(env('JADY_STOCK_API_URL'));
//
//            if ($response->failed()) {
//                \Log::error('❌ Jady Stock API request failed', [
//                    'status' => $response->status(),
//                    'body' => $response->body(),
//                ]);
//                return;
//            }
//
//            $data = $response->json();
//
//            if (!isset($data['data']) || empty($data['data'])) {
//                \Log::warning('🟡 No stock data found in API response');
//                return;
//            }
//
//            $pvgStocks = collect($data['data'])->filter(fn($stockItem) =>
//                isset($stockItem['CargoLocation']) && $stockItem['CargoLocation'] === 'PVG'
//            );
//
//            foreach ($pvgStocks as $stockItem) {
//                $existingStock = Stock::where('vessel_po', $stockItem['PONumber'])->exists();
//                if ($existingStock) {
//                    continue;
//                }
//
//                $vessel = ContactVessel::firstOrCreate(
//                    ['vessel_name' => $stockItem['VesselName']],
//                );
//
//                $supplier = ContactList::firstOrCreate(
//                    ['name' => $stockItem['SupplierName']],
//                    ['group_id' => 8]
//                );
//
//                $vesselId = $vessel->id;
//
//                $jadyStock = JadyStock::updateOrCreate(
//                    ['stock_id' => $stockItem['StockID']],
//                    [
//                        'vessel_id' => $vesselId,
//                        'vessel_name' => $stockItem['VesselName'],
//                        'po_no' => $stockItem['PONumber'],
//                        'supplier' => $stockItem['SupplierName'],
//                        'cargo_value' => $stockItem['CargoValue'],
//                        'cargo_location' => $stockItem['CargoLocation'],
//                        'custom_reference' => $stockItem['CustomsReference'] ?? null,
//                        'mode_of_arrival' => $stockItem['ModeOfArrival'],
//                        'transit_id' => $stockItem['TransitID'] ?? null,
//                        'entry_date' => $stockItem['EntryDate'],
//                        'is_dg' => $stockItem['IsDG'],
//                        'status' => $stockItem['Status'],
//                    ]
//                );
//
//                if (!empty($stockItem['CargoEntries'])) {
//                    foreach ($stockItem['CargoEntries'] as $cargo) {
//                        JadyStockDetail::updateOrCreate(
//                            [
//                                'jady_stock_id' => $jadyStock->id,
//                                'pieces' => $cargo['NoOfPackages'],
//                                'length' => $cargo['Length'],
//                                'width' => $cargo['Width'],
//                                'height' => $cargo['Height'],
//                                'weight' => $cargo['ActualWeight'],
//                            ],
//                            [
//                                'cw_air' => $cargo['VWeightAir'],
//                                'cw_courier' => $cargo['VWeightCourier'],
//                                'cbm' => $cargo['CBM'],
//                                'cargo_description' => $cargo['CargoItemDescription'],
//                                'cargo_type' => $cargo['CargoType'],
//                                'unit_price' => $cargo['UnitPrice'],
//                            ]
//                        );
//                    }
//                }
//
//                $storage_type = in_array($stockItem['ModeOfArrival'], ['SL', 'SF', 'A'])
//                    ? 'Bonded'
//                    : 'Non-Bonded';
//
//
//                $modeMap = [
//                    'A' => ModeArrival::Air,
//                    'SL' => ModeArrival::Sea,
//                    'SF' => ModeArrival::Sea,
//                    'C' => ModeArrival::Courier,
//                    'T' => ModeArrival::Truck,
//                    'H' => ModeArrival::HandCarry,
//                ];
//
//                $modeOfArrival = $modeMap[$stockItem['ModeOfArrival']] ?? $stockItem['ModeOfArrival'];
//
//                $stockEntry = StockEntry::updateOrCreate(
//                    [
//                        'station_code' => 935,
//                        'origin_station_code' => 935,
//                        'arrival_date' => Carbon::now(),
//                        'entry_date' => $stockItem['EntryDate'],
//                        'vessel' => $vesselId,
//                        'client' => $vessel->contact_list_id ?? null,
//                        'supplier' => $supplier->id,
//                        'vessel_po_no' => $stockItem['PONumber'],
//                    ],
//                    [
//                        'cargo' => 1,
//                        'cargo_hsn' => '73269080',
//                        'transit_no' => $stockItem['TransitID'],
//                        'cargo_value' => $stockItem['CargoValue'],
//                        'pickup_status' => $stockItem['IsPickup'],
//                        'mode_of_arrival' =>  $modeOfArrival,
//                        'storge_type' => $storage_type,
//                        'status' => StockEntryStatus::NEW,
//                        'created_by' => 1,
//                    ]
//                );
//
//                if (!empty($stockItem['CargoEntries'])) {
//                    foreach ($stockItem['CargoEntries'] as $cargo) {
//                        StockEntryDetail::updateOrCreate(
//                            [
//                                'stock_entry_id' => $stockEntry->id,
//                                'length' => $cargo['Length'],
//                                'width' => $cargo['Width'],
//                                'height' => $cargo['Height'],
//                                'weight' => $cargo['ActualWeight'],
//                                'pieces' => $cargo['NoOfPackages'],
//                            ],
//                            [
//                                'cw_air' => $cargo['VWeightAir'],
//                                'cw_courier' => $cargo['VWeightCourier'],
//                                'cbm' => $cargo['CBM'],
//                            ]
//                        );
//                    }
//                }
//
//                $prefix = $stockEntry->stationName->station_code;
//                $contact_last_id = StockEntry::whereOriginStationCode($stockEntry->station_code)
//                    ->orderByDesc('id')
//                    ->whereNotNull('stock_entry_no')
//                    ->first();
//
//                $contact_id_tmp = $contact_last_id
//                    ? substr($contact_last_id->stock_entry_no, strlen($prefix))
//                    : "0000";
//                $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);
//                $stockEntry->update(['stock_entry_no' => $unique_code]);
//
//                $stock = Stock::updateOrCreate(
//                    [
//                        'stock_id' => $stockEntry->id,
//                        'client_id' => $vessel->contact_list_id,
//                        'vessel_id' => $vesselId,
//                        'supplier_id' => $supplier->id,
//                        'origin_station_id' => 935,
//                        'vessel_po' => $stockItem['PONumber'],
//                    ],
//                    [
//                        'mode_of_arrival' => $stockItem['ModeOfArrival'],
//                        'arrival_date' => Carbon::now(),
//                        'transit_no' => $stockItem['TransitID'] ?? null,
//                        'stock_status' => StockEntryStatus::NEW,
//                        'status' => StockStatus::StockCreated,
//                    ]
//                );
//
//                try {
//                    $docResponse = Http::timeout(30)->get(env('JADY_GET_DOCUMENTS_API_URL'), [
//                        'apiuser' => env('JADY_API_USER'),
//                        'apipass' => env('JADY_API_PASS'),
//                        'StockID' => $stockItem['StockID'],
//                    ]);
//
//                    if ($docResponse->failed()) {
//                        \Log::warning("⚠️ Failed to fetch docs for StockID {$stockItem['StockID']} ({$docResponse->status()})");
//                        continue;
//                    }
//
//                    $docData = $docResponse->json();
//                    \Log::info("📄 Document API response for {$stockItem['StockID']}", $docData);
//
//                    if (!empty($docData['data'])) {
//                        foreach ($docData['data'] as $doc) {
//                            $documentUrl = $doc['DocumentURL']
//                                ?? $doc['DownloadURL']
//                                ?? $doc['DownlodDownloadURL']
//                                ?? null;
//
//                            $documentName = $doc['DocumentName'] ?? "document_{$stockItem['StockID']}.pdf";
//
//                            if (!$documentUrl) {
//                                \Log::warning("⚠️ Missing document URL for {$stockItem['StockID']}", $doc);
//                                continue;
//                            }
//
//                            try {
//                                $media = $stockEntry
//                                    ->addMediaFromUrl($documentUrl)
//                                    ->usingName($documentName)
//                                    ->toMediaCollection('stock_documents');
//
//                                \Log::info("✅ Saved document {$documentName} for StockID {$stockItem['StockID']} (media ID: {$media->id})");
//                            } catch (\Exception $e) {
//                                \Log::error("❌ Failed to save document {$documentName} for {$stockItem['StockID']}: {$e->getMessage()}");
//                            }
//                        }
//                    } else {
//                        \Log::info("📁 No documents found for StockID {$stockItem['StockID']}");
//                    }
//                }
//                catch (\Exception $e) {
//                    \Log::error("❌ Error fetching/saving documents for StockID {$stockItem['StockID']}: {$e->getMessage()}");
//                }
//            }
//
//            dd('✅ Jady stock data + documents synced successfully.');
//        }
//        catch (\Throwable $e) {
//            \Log::error('❌ Fatal error in fetchAndSaveJadyStock(): ' . $e->getMessage(), [
//                'trace' => $e->getTraceAsString()
//            ]);
//            dd('❌ Something went wrong. Check logs.');
//        }
//    }

//    public function fetchAndSaveJadyStock()
//    {
//        try {
//            $response = Http::timeout(60)->get(env('JADY_STOCK_API_URL'));
//
//            if ($response->failed()) {
//                return;
//            }
//
//            $payload = $response->json();
//
//            if (!isset($payload['data']) || empty($payload['data'])) {
//                return;
//            }
//
//            $pvgStocks = collect($payload['data'])
//                ->filter(fn($s) => isset($s['CargoLocation']) && $s['CargoLocation'] === 'PVG')
//                ->values();
//
//            if ($pvgStocks->isEmpty()) {
//                return;
//            }
//
//            $stableJson = $pvgStocks->sortBy('StockID')->values()->toJson(JSON_UNESCAPED_UNICODE);
//            $currentHash = md5($stableJson);
//            $cacheKey = 'jady_pvg_api_hash';
//
//            $hashRecord = ApiSyncHash::firstOrNew(['key' => $cacheKey]);
//            if ($hashRecord->exists && $hashRecord->hash === $currentHash) {
//                return;
//            }
//
//            $hashRecord->hash = $currentHash;
//            $hashRecord->save();
//
//            foreach ($pvgStocks as $stockItem) {
//                $existingJady = JadyStock::where('stock_id', $stockItem['StockID'])->first();
//
//                $isNew = $existingJady === null;
//                $hasChanged = $isNew;
//
//                if (!$isNew) {
//                    $hasChanged = (
//                        floatval($existingJady->cargo_value) !== floatval($stockItem['CargoValue'])
//                        || ($existingJady->status ?? '') !== ($stockItem['Status'] ?? '')
//                        || ($existingJady->po_no ?? '') !== ($stockItem['PONumber'] ?? '')
//                        || ($existingJady->vessel_name ?? '') !== ($stockItem['VesselName'] ?? '')
//                    );
//                }
//
//                if (!$hasChanged) {
//                    continue;
//                }
//
//                $vessel = ContactVessel::firstOrCreate(['vessel_name' => $stockItem['VesselName']]);
//                $currency = Currency::firstOrCreate(['code' => $stockItem['Currency']]);
//                $supplier = ContactList::firstOrCreate(
//                    ['name' => $stockItem['SupplierName']],
//                    ['group_id' => 8]
//                );
//
//                $vesselId = $vessel->id;
//
//                $jadyStock = JadyStock::updateOrCreate(
//                    ['stock_id' => $stockItem['StockID']],
//                    [
//                        'vessel_id' => $vesselId,
//                        'vessel_name' => $stockItem['VesselName'],
//                        'po_no' => $stockItem['PONumber'],
//                        'supplier' => $stockItem['SupplierName'],
//                        'cargo_value' => $stockItem['CargoValue'],
//                        'cargo_location' => $stockItem['CargoLocation'],
//                        'custom_reference' => $stockItem['CustomsReference'] ?? null,
//                        'mode_of_arrival' => $stockItem['ModeOfArrival'],
//                        'transit_id' => $stockItem['TransitID'] ?? null,
//                        'entry_date' => $stockItem['EntryDate'],
//                        'is_dg' => $stockItem['IsDG'],
//                        'status' => $stockItem['Status'],
//                    ]
//                );
//
//                if (!empty($stockItem['CargoEntries'])) {
//                    foreach ($stockItem['CargoEntries'] as $cargo) {
//                        JadyStockDetail::updateOrCreate(
//                            [
//                                'jady_stock_id' => $jadyStock->id,
//                                'pieces' => $cargo['NoOfPackages'],
//                                'length' => $cargo['Length'],
//                                'width' => $cargo['Width'],
//                                'height' => $cargo['Height'],
//                                'weight' => $cargo['ActualWeight'],
//                            ],
//                            [
//                                'cw_air' => $cargo['VWeightAir'],
//                                'cw_courier' => $cargo['VWeightCourier'],
//                                'cbm' => $cargo['CBM'],
//                                'cargo_description' => $cargo['CargoItemDescription'] ?? null,
//                                'cargo_type' => $cargo['CargoType'] ?? null,
//                                'unit_price' => $cargo['UnitPrice'] ?? 0,
//                            ]
//                        );
//                    }
//                }
//
//                $storage_type = in_array($stockItem['ModeOfArrival'], ['SL', 'SF', 'A']) ? 'Bonded' : 'Non-Bonded';
//                $modeMap = [
//                    'A' => ModeArrival::Air,
//                    'SL' => ModeArrival::Sea,
//                    'SF' => ModeArrival::Sea,
//                    'C' => ModeArrival::Courier,
//                    'T' => ModeArrival::Truck,
//                    'H' => ModeArrival::HandCarry,
//                ];
//                $modeOfArrival = $modeMap[$stockItem['ModeOfArrival']] ?? $stockItem['ModeOfArrival'];
//
//                $stockEntry = StockEntry::updateOrCreate(
//                    [
//                        'station_code' => 935,
//                        'origin_station_code' => 935,
//                        'arrival_date' => Carbon::now(),
//                        'entry_date' => $stockItem['EntryDate'],
//                        'vessel' => $vesselId,
//                        'client' => $vessel->contact_list_id ?? null,
//                        'supplier' => $supplier->id,
//                        'vessel_po_no' => $stockItem['PONumber'],
//                    ],
//                    [
//                        'cargo' => 1,
//                        'cargo_hsn' => '73269080',
//                        'transit_no' => $stockItem['TransitID'] ?? null,
//                        'cargo_value' => $stockItem['CargoValue'],
//                        'pickup_status' => $stockItem['IsPickup'],
//                        'country' => 'China',
//                        'fumigation_status' => 0,
//                        'currency' => $currency->id ?? null,
//                        'mode_of_arrival' =>  $modeOfArrival,
//                        'storge_type' => $storage_type,
//                        'status' => StockEntryStatus::NEW,
//                        'created_by' => 1,
//                    ]
//                );
//
//                if (!empty($stockItem['CargoEntries'])) {
//                    foreach ($stockItem['CargoEntries'] as $cargo) {
//                        StockEntryDetail::updateOrCreate(
//                            [
//                                'stock_entry_id' => $stockEntry->id,
//                                'length' => $cargo['Length'],
//                                'width' => $cargo['Width'],
//                                'height' => $cargo['Height'],
//                                'weight' => $cargo['ActualWeight'],
//                                'pieces' => $cargo['NoOfPackages'],
//                            ],
//                            [
//                                'cw_air' => $cargo['VWeightAir'],
//                                'cw_courier' => $cargo['VWeightCourier'],
//                                'cbm' => $cargo['CBM'],
//                                'dg' => $stockItem['IsDG'] ?? 0,
//                                'medicine' => 0,
//                                'package_type' => '',
//                                'repacking_status' => 0,
//                            ]
//                        );
//                    }
//                }
//
//                $prefix = $stockEntry->stationName->station_code;
//                $contact_last = StockEntry::whereOriginStationCode($stockEntry->station_code)
//                    ->orderByDesc('id')
//                    ->whereNotNull('stock_entry_no')
//                    ->first();
//
//                $contact_id_tmp = $contact_last
//                    ? substr($contact_last->stock_entry_no, strlen($prefix))
//                    : "0000";
//                $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);
//
//                if (!$stockEntry->stock_entry_no) {
//                    $stockEntry->update(['stock_entry_no' => $unique_code]);
//                }
//
//                Stock::updateOrCreate(
//                    [
//                        'stock_id' => $stockEntry->id,
//                        'client_id' => $vessel->contact_list_id,
//                        'vessel_id' => $vesselId,
//                        'supplier_id' => $supplier->id,
//                        'origin_station_id' => 935,
//                        'vessel_po' => $stockItem['PONumber'],
//                    ],
//                    [
//                        'mode_of_arrival' => $modeOfArrival,
//                        'arrival_date' => Carbon::now(),
//                        'transit_no' => $stockItem['TransitID'] ?? null,
//                        'stock_status' => StockEntryStatus::NEW,
//                        'status' => StockStatus::StockCreated,
//                    ]
//                );
//
//                try {
//                    $docResponse = Http::timeout(30)->get(env('JADY_GET_DOCUMENTS_API_URL'), [
//                        'apiuser' => env('JADY_API_USER'),
//                        'apipass' => env('JADY_API_PASS'),
//                        'StockID' => $stockItem['StockID'],
//                    ]);
//
//                    if ($docResponse->successful() && !empty($docResponse->json('data'))) {
//                        foreach ($docResponse->json('data') as $doc) {
//                            $documentUrl = $doc['DocumentURL'] ?? $doc['DownloadURL'] ?? $doc['DownlodDownloadURL'] ?? null;
//                            $documentName = $doc['DocumentName'] ?? "document_{$stockItem['StockID']}.pdf";
//
//                            if (!$documentUrl) {
//                                continue;
//                            }
//
//                            try {
//
//                                $media = $stockEntry
//                                    ->addMediaFromUrl($documentUrl)
//                                    ->usingName($documentName)
//                                    ->toMediaCollection('stock_documents');
//
//                                \Log::info("Saved document {$documentName} for StockID {$stockItem['StockID']} (media ID: {$media->id})");
//                            } catch (\Exception $e) {
//                                \Log::error("Failed to save document {$documentName} for StockID {$stockItem['StockID']}: {$e->getMessage()}");
//                            }
//                        }
//                    } else {
//                        \Log::info("No documents found for StockID {$stockItem['StockID']}");
//                    }
//                } catch (\Exception $e) {
//                    \Log::error("Error fetching documents for StockID {$stockItem['StockID']}: {$e->getMessage()}");
//                }
//            }
//
//            \Log::info('✅ Jady stock data sync completed successfully.');
//        }
//        catch (\Throwable $e) {
//            \Log::error('❌ Fatal error in fetchAndSaveJadyStock(): ' . $e->getMessage(), [
//                'trace' => $e->getTraceAsString()
//            ]);
//        }
//    }

    public function fetchAndSaveJadyStock()
    {
        try {
            $url = config('services.jady.stock_url');
            $response = Http::timeout(30)->get($url);

//            $response = Http::timeout(30)->get(env('JADY_STOCK_API_URL'));

            if ($response->failed()) {
                \Log::error("Jady API Failed");
                return;
            }

            $payload = $response->json();
            if (empty($payload['data'])) {
                return;
            }

            $pvgStocks = collect($payload['data'])
                ->filter(fn($s) => ($s['CargoLocation'] ?? null) === 'PVG')
                ->values();

            if ($pvgStocks->isEmpty()) {
                return;
            }

            $apiIds = $pvgStocks->pluck('StockID')->unique()->values();

            $existingIds = JadyStock::whereIn('stock_id', $apiIds)
                ->pluck('stock_id')
                ->toArray();

            $newIds = $apiIds->diff($existingIds);

            if ($newIds->isEmpty()) {
                return;
            }

            $newStockItems = $pvgStocks->filter(fn($s) => $newIds->contains($s['StockID']));

            foreach ($newStockItems as $stockItem) {

                $existingStock = Stock::where('vessel_po', $stockItem['PONumber'])->exists();
                if ($existingStock) {
                    continue;
                }

                $vessel = ContactVessel::firstOrCreate(
                    [
                        'vessel_name' => $stockItem['VesselName'],
                    ]);
                $currency = Currency::firstOrCreate(['code' => $stockItem['Currency']]);
                $supplier = ContactList::firstOrCreate(
                    ['name' => $stockItem['SupplierName']],
                    ['group_id' => 8]
                );

                $jadyStock = JadyStock::create([
                    'stock_id' => $stockItem['StockID'],
                    'vessel_id' => $vessel->id,
                    'vessel_name' => $stockItem['VesselName'],
                    'po_no' => $stockItem['PONumber'],
                    'supplier' => $stockItem['SupplierName'],
                    'cargo_value' => $stockItem['CargoValue'],
                    'cargo_location' => $stockItem['CargoLocation'],
                    'custom_reference' => $stockItem['CustomsReference'] ?? null,
                    'mode_of_arrival' => $stockItem['ModeOfArrival'],
                    'transit_id' => $stockItem['TransitID'] ?? null,
                    'entry_date' => $stockItem['EntryDate'],
                    'is_dg' => $stockItem['IsDG'],
                    'status' => $stockItem['Status'],
                ]);

                if (!empty($stockItem['CargoEntries'])) {
                    foreach ($stockItem['CargoEntries'] as $cargo) {
                        JadyStockDetail::create([
                            'jady_stock_id' => $jadyStock->id,
                            'pieces' => $cargo['NoOfPackages'],
                            'length' => $cargo['Length'],
                            'width' => $cargo['Width'],
                            'height' => $cargo['Height'],
                            'weight' => $cargo['ActualWeight'],
                            'cw_air' => $cargo['VWeightAir'],
                            'cw_courier' => $cargo['VWeightCourier'],
                            'cbm' => $cargo['CBM'],
                            'cargo_description' => $cargo['CargoItemDescription'] ?? null,
                            'cargo_type' => $cargo['CargoType'] ?? null,
                            'unit_price' => $cargo['UnitPrice'] ?? 0,
                        ]);
                    }
                }

                $modeMap = [
                    'A' => ModeArrival::Air,
                    'SL' => ModeArrival::Sea,
                    'SF' => ModeArrival::Sea,
                    'C' => ModeArrival::Courier,
                    'T' => ModeArrival::Truck,
                    'H' => ModeArrival::HandCarry,
                ];
                $modeOfArrival = $modeMap[$stockItem['ModeOfArrival']] ?? null;
                $storageType = in_array($stockItem['ModeOfArrival'], ['SL', 'SF', 'A']) ? 'Bonded' : 'Non-Bonded';

                $stockEntry = StockEntry::create([
                    'station_code' => 935,
                    'origin_station_code' => 935,
                    'arrival_date' => now(),
                    'entry_date' => $stockItem['EntryDate'],
                    'vessel' => $vessel->id,
                    'client' => $vessel->contact_list_id ?? null,
                    'supplier' => $supplier->id,
                    'jady_stock_id' => $jadyStock->id,
                    'vessel_po_no' => $stockItem['PONumber'],
                    'cargo' => 1,
                    'cargo_hsn' => '73269080',
                    'transit_no' => $stockItem['TransitID'] ?? null,
                    'cargo_value' => $stockItem['CargoValue'],
                    'pickup_status' => $stockItem['IsPickup'],
                    'country' => 'China',
                    'fumigation_status' => 0,
                    'currency' => $currency->id,
                    'mode_of_arrival' => $modeOfArrival,
                    'storage_type' => $storageType,
                    'status' => 'Unknown JadyStock',
                    'created_by' => 1,
                ]);

                $totalPieces = 0;
                $totalWeight = 0;

                if (!empty($stockItem['CargoEntries'])) {
                    foreach ($stockItem['CargoEntries'] as $cargo) {

                        $totalPieces += $cargo['NoOfPackages'] ?? 0;
                        $totalWeight += $cargo['ActualWeight'] ?? 0;

                        StockEntryDetail::create([
                            'stock_entry_id' => $stockEntry->id,
                            'length' => $cargo['Length'],
                            'width' => $cargo['Width'],
                            'height' => $cargo['Height'],
                            'weight' => $cargo['ActualWeight'],
                            'pieces' => $cargo['NoOfPackages'],
                            'cw_air' => $cargo['VWeightAir'],
                            'cw_courier' => $cargo['VWeightCourier'],
                            'cbm' => $cargo['CBM'],
                            'dg' => $stockItem['IsDG'],
                            'medicine' => 0,
                            'package_type' => '',
                            'repacking_status' => 0,
                        ]);
                    }
                }

                $prefix = $stockEntry->stationName->station_code;
                $last = StockEntry::whereOriginStationCode(935)
                    ->whereNotNull('stock_entry_no')
                    ->orderByDesc('id')
                    ->first();
                $lastCode = $last ? substr($last->stock_entry_no, strlen($prefix)) : "0000";
                $newCode = $prefix . sprintf('%04d', intval($lastCode) + 1);

                $stockEntry->update([
                    'stock_entry_no' => $newCode,
                    'no_of_pieces' => $totalPieces,
                    'total_weight' => $totalWeight,
                ]);

                Stock::create([
                    'stock_id' => $stockEntry->id,
                    'client_id' => $vessel->contact_list_id,
                    'vessel_id' => $vessel->id,
                    'supplier_id' => $supplier->id,
                    'jady_stock_id' => $jadyStock->id,
                    'origin_station_id' => 935,
                    'vessel_po' => $stockItem['PONumber'],
                    'mode_of_arrival' => $modeOfArrival,
                    'arrival_date' => now(),
                    'transit_no' => $stockItem['TransitID'] ?? null,
                    'stock_status' => 'Unknown JadyStock',
                    'status' => StockStatus::StockCreated,
                ]);

                try {
//                    $docResponse = Http::timeout(30)->get(env('JADY_GET_DOCUMENTS_API_URL'), [
//                        'apiuser' => env('JADY_API_USER'),
//                        'apipass' => env('JADY_API_PASS'),
//                        'StockID' => $stockItem['StockID'],
//                    ]);
                    $docResponse = Http::timeout(30)->get(
                        config('services.jady.documents_url'),
                        [
                            'apiuser' => config('services.jady.user'),
                            'apipass' => config('services.jady.pass'),
                            'StockID' => $stockItem['StockID'],
                        ]
                    );

                    if ($docResponse->successful() && !empty($docResponse->json('data'))) {
                        foreach ($docResponse->json('data') as $doc) {
                            $documentUrl = $doc['DocumentURL'] ?? $doc['DownloadURL'] ?? $doc['DownlodDownloadURL'] ?? null;
                            $documentName = $doc['DocumentName'] ?? "document_{$stockItem['StockID']}.pdf";

                            if (!$documentUrl) {
                                continue;
                            }

                            try {

                                $media = $stockEntry
                                    ->addMediaFromUrl($documentUrl)
                                    ->usingName($documentName)
                                    ->toMediaCollection('stock_documents');

                                \Log::info("Saved document {$documentName} for StockID {$stockItem['StockID']} (media ID: {$media->id})");
                            } catch (\Exception $e) {
                                \Log::error("Failed to save document {$documentName} for StockID {$stockItem['StockID']}: {$e->getMessage()}");
                            }
                        }
                    } else {
                        \Log::info("No documents found for StockID {$stockItem['StockID']}");
                    }
                }
                catch (\Exception $e) {
                    \Log::error("Error fetching documents for StockID {$stockItem['StockID']}: {$e->getMessage()}");
                }

//                \Log::info('stock id: ' . $stockItem['StockID'] );
            }

        } catch (\Throwable $e) {
            \Log::error("Jady Fatal Error: " . $e->getMessage());
        }
    }











}
