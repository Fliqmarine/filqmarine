<?php

use App\Http\Controllers\ManifestController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/stock-test', function () {
//    $prefix = 'CPH';
//    $contact_last_id = \App\Models\StockEntry::whereStationCode('238')->orderByDesc('id')->whereNotNull('stock_entry_no')->first();
//
//    $contact_id_tmp = $contact_last_id ? substr($contact_last_id->stock_entry_no,
//        strlen($prefix)) : "0000";
//    $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);
//    dd($unique_code, $contact_last_id, $contact_id_tmp);

    $stockEntries = \App\Models\StockEntry::all();
    foreach ($stockEntries as $stockEntry) {
        $stock_entry = \App\Models\StockEntry::find($stockEntry->id);
        $stock = \App\Models\Stock::whereStockId($stock_entry->id)->first();
        $stock_entry->origin_station_code = $stock->origin_station_id ?? '';
        $stock_entry->save();
    }
});
Route::get('/', function () {
    return redirect('admin');
});
Route::get('/getShipDetail', function (Request $request) {
    $service = new \App\Services\MarineTrafficService();

    return $service->getShipDetail($request->get('ship_id'));
});
Route::get('/getAllVessels', [\App\Http\Controllers\VesselsServiceController::class, 'getAllVessels']);
Route::get('stock/view-stock-cargos/{id}', [ManifestController::class, 'showAllStock'])->name('stock.showAllStock');
Route::get('manifests/packing-list/show/{id}', [ManifestController::class, 'showManifestPdf'])->name('manifests.showPdf');
Route::get('pre-alerts/transit-information/pdf/{id}', [ManifestController::class, 'showTransitInfoPdfTest'])->name('pre-alerts.showTransitInfoPdf');
Route::get('pre-alerts/shipping-invoice/{id}', [ManifestController::class, 'showShippingInvoiceTest'])->name('pre-alerts.showShippingInvoice');
Route::get('manifest/supplier-docs/mail/{token}', [ManifestController::class, 'showSupplierDocs'])->name('manifests.showSupplierDocs');
Route::get('client/vessel/{slugs}', \App\Filament\Pages\Client\Vessel::class)->name('client.vessel');
//Route::get('/invoice',[ManifestController::class, 'invoiceTest']);
Route::get('/invoiceTest',[ManifestController::class, 'invoiceFirst']);
Route::get('/main-invoice/{id}',[ManifestController::class, 'mainInvoicePDF'])->name('main-invoice-pdf');
Route::get('/main-single-invoice/{id}',[ManifestController::class, 'mainSingleInvoicePDF'])->name('main-single-invoice-pdf');
Route::get('/credit-invoice/{id}',[ManifestController::class, 'creditMainInvoiceAndSubInvoicePDF'])->name('credit-invoice-pdf');
Route::get('/sub-invoice/{id}',[ManifestController::class, 'subInvoicePDF'])->name('sub-invoice-pdf');
Route::get('/quote/{id}',[ManifestController::class, 'quotePDF'])->name('quote-pdf');
Route::get('/quote-cargo/{id}',[ManifestController::class, 'quoteCargoPDF'])->name('quote-cargo-pdf');
Route::get('/quote-invoice/{id}',[ManifestController::class, 'finalQuotePDF'])->name('quote-invoice-pdf');
Route::get('/invoice/{id}',[ManifestController::class, 'mainInvoiceAndSubInvoicePDF'])->name('invoice-pdf');
Route::get('/view-invoice/{id}',[ManifestController::class, 'viewMainInvoiceAndSubInvoicePDF'])->name('view-receipt-pdf');
Route::get('/final-invoice/{id}',[ManifestController::class, 'finalInvoicePDF'])->name('final-invoice-pdf');
Route::get('/adhoc-quote/{id}',[ManifestController::class, 'adHocQuotePDF'])->name('adhoc-quote-pdf');
Route::get('/adhoc-quote-cargo/{id}',[ManifestController::class, 'adHocQuoteCargoPDF'])->name('adhoc-quote-cargo-pdf');
Route::get('/adhoc-quote-invoice/{id}',[ManifestController::class, 'finalAdHocQuotePDF'])->name('adhoc-quote-invoice-pdf');
Route::get('stock-weight-update',[TestController::class, 'stockEntryWeightUpdate']);
Route::get('temp_invoice-update',[TestController::class, 'tempInvoiceUpdate']);
Route::get('quote-delete',[TestController::class, 'deleteQuote']);
Route::get('manifest-delete',[TestController::class, 'deleteManifest']);
Route::get('sub-invoice-update',[TestController::class, 'subInvoiceUpdate']);
Route::get('mail-test',[TestController::class, 'mailTest']);
Route::get('prealert/update-key-manager',[TestController::class, 'updateKeyManager']);
Route::get('combined-docs/{temp_inv_no}',[ManifestController::class, 'combinedDocs'])->name('combined-docs');
Route::get('stocklist-pdf/{client_id}/{stockIds}',[ManifestController::class, 'stocklistPdf'])->name('stocklist-pdf');
//Route::get('stocklist-new-pdf/{client_id}/{stockIds}',[ManifestController::class, 'stocklistNewPdf'])->name('stocklist-new-pdf');
Route::get('client-receipt/{bank_ref}', \App\Filament\Pages\ClientReceiptView::class)->name('client.receipt');

Route::get('/change-stock-status', function () {
    try {
        // --- STEP 1: Get stocks for client and status ---
        $stocks = \App\Models\Stock::whereIn('client_id', [1765])
            ->whereIn('stock_status', ['New', 'Pending', 'Hold', 'Landed Goods', 'Stock'])
            ->update([
                'stock_status' => 'Transferred',
                'status' => 'Transferred',
            ]);


        return response()->json(['message' => 'Stocks status changed successfully!']);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
});

Route::get('/test-stock-api', [App\Http\Controllers\TestController::class, 'fetchAndSaveJadyStock']);
