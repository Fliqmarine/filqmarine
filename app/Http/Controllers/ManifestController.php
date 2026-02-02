<?php

namespace App\Http\Controllers;

use App\Models\AdHocQuote;
use App\Models\AdHocQuoteDetail;
use App\Models\ContactList;
use App\Models\CurrencyRate;
use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\MainInvoice;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\ManifestVessel;
use App\Models\PreAlert;
use App\Models\PreAlertDetail;
use App\Models\PreAlertRevision;
use App\Models\QuoteRequest;
use App\Models\Stock;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\SubInvoice;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Support\Facades\App;
use LynX39\LaraPdfMerger\Facades\PdfMerger;
use App\Services\PdfMergeService;

class ManifestController extends Controller
{

    function showAllStock($id)
    {
        $stock = StockEntry::find($id);
        $stock_details = StockEntryDetail::whereStockEntryId($id)->get();
        $stock_charges = StockCharge::whereStockEntryId($id)->get();


        $data = [
            'stock' => $stock,
            'stock_detail' => $stock_details,
        ];
        return view('pages.manifest.all-stock-details',$data);
    }

    function showManifestPdf($id)
    {

//        $manifest_revision = ManifestRevision::whereManifestId($id)->orderBy('id','desc')->first();
//        $revision_doc = $manifest_revision->getMedia('manifest_revision');
//        return response()->json($revision_doc[0]->getUrl());
//        $id = 1;
        $manifest = Manifest::find($id);
        $manifest_details = ManifestDetail::whereManifestId($id)->get();
        $manifest_detail_stock = ManifestDetail::whereManifestId($id)->first();
        $stock = StockEntry::whereId($manifest_detail_stock->stock_entry_id)->first();
        $stock_details = StockEntryDetail::whereStockEntryId($stock->id)->get();
        $totalPcs = 0;
        $totalWeight = 0;
        $totalCargoValue = 0;
        foreach ($manifest_details as $manifest_detail) {
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $totalPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $totalCargoValue += (int)$stocks->cargo_value;
        }
        $getStockId = ManifestDetail::whereManifestId($id)->pluck('stock_entry_id')->toArray();
        $sD = StockEntryDetail::whereIn('stock_entry_id', $getStockId)->get();
        if(count($sD) > 0 and count($sD) <= 10){
            $pageSizePackage = 1 * 1340;
        } elseif (count($sD) > 10 and count($sD) <= 25){
            $pageSizePackage = 2 * 1340;
        } elseif (count($sD) > 25 and count($sD) <= 40){
            $pageSizePackage = 3 * 1340;
        } else{
            $pageSizePackage = 1 * 1340;
        }
        $revision_table = ManifestRevision::whereManifestId($id)->orderBy('id','desc')->first();
        $manifest_revisions = ManifestRevision::whereManifestId($id)->get();
        $signature = asset('images/tohub.png');

        $revised = $revision_table->revision;
        $data = [
            'page_tile' => 'Manifest',
            'manifest' => $manifest,
            'manifest_details' => $manifest_details,
            'stock' => $stock,
            'stock_details' => $stock_details,
            'totalPcs' => $totalPcs,
            'totalWeight' => $totalWeight,
            'totalCargoValue' => $totalCargoValue,
            'sDs' => $sD,
            'pageSizePackage' => $pageSizePackage,
            'revised' => $revised,
            'manifest_revisions' => $manifest_revisions,
            'header_date' => $manifest->updated_at,
            'signature' => $signature,
        ];
        $fileName = $manifest->manifest_code . '-' . time();
        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.manifest.pdf-footer', $data);
        $header = view('pages.manifest.pdf-header', $data);
//        $header = view()->make('pages.manifest.pdf-header', $data)->render();
//        return view('pages.manifest.pdf-sample',$data);
        $pdf->loadView('pages.manifest.pdf-sample', $data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer);

//        $footerHtml = view('pages.manifest.pdf-footer', $data)->render();
////        $footerHtml = view()->make('pages.manifest.pdf-footer', $data)->render();
//        $headerHtml = view()->make('pages.manifest.pdf-header')->render();
//        $options = [
//            'orientation'   => 'portrait',
//            'encoding'      => 'UTF-8',
//            'header-html'   => $headerHtml,
//            'footer-html'   => $footerHtml,
//            'margin-bottom'   => '90mm',
//            'margin-top'   => '90mm',
//        ];

//        $html = view('pages.manifest.pdf-sample',$data)->render();
//        return view('pages.manifest.pdf',$data);

//        $pdf = PDF::loadView('pages.manifest.pdf-sample', $data);
//            $pdf->setOptions($options);
//            ->setOption('margin-left', '5mm')
//            ->setOption('margin-top', '10mm')
//            ->setOption('margin-right', '5mm')
//            ->setOption('footer-html', $footerHtml)
//        ;

//        $pdf = PDF::loadView('pages.manifest.pdf', $data)->setOption('margin-top', '80mm')->setOption('footer-html', $footerHtml);

        return $pdf->inline($fileName);

    }

    public function showSupplierDocs($token)
    {
        $manifest = Manifest::whereMailPdfToken($token)->first();
        if (!$manifest) {
            return 'Manifest not found!';
        }

        $stockIds = ManifestDetail::whereManifestId($manifest->id)->pluck('stock_entry_id')->toArray();
        $stocks = StockEntry::whereIn('id', $stockIds)->get();

        if ($stocks->isEmpty()) {
            return 'No documents found!';
        }

        $pdfPaths = [];

        foreach ($stocks as $stock) {
            $documents = $stock->getMedia('stock_documents');
            foreach ($documents as $doc) {
                $path = $doc->getPath();
                if (file_exists($path)) {
                    $pdfPaths[] = $path;
                }
            }
        }

        if (empty($pdfPaths)) {
            return 'No valid PDF documents found!';
        }

        $fileName = $manifest->manifest_code . '.pdf';
        $savePath = public_path('uploads/' . $fileName);

        $mergeService = new PdfMergeService();
        $success = $mergeService->merge($pdfPaths, $savePath);

        if (!$success) {
            return 'Failed to save merged PDF.';
        }

        // Optional: attach merged file to media library
        $manifest->addMedia($savePath)->toMediaCollection('merge_pdf');

        $mergedDoc = $manifest->getMedia('merge_pdf')->first();
        return redirect($mergedDoc->getUrl());
    }

    function showTransitInfoPdfTest($id)
    {
        $prealert = PreAlert::find($id);
        $preAlertDetails = PreAlertDetail::wherePreAlertId($id)->get();
        $manifest = Manifest::find($prealert->manifest_id);
        $manifest_details = ManifestDetail::whereManifestId($prealert->manifest_id)->get();
        $manifest_detail_single = ManifestDetail::whereManifestId($prealert->manifest_id)->first();
        $stock = StockEntry::find($manifest_detail_single->stock_entry_id);

        $totalCargoCW= 0;
        $totalCargoPcs= 0;
        $totalWeight= 0;
        foreach ($manifest_details as $manifest_detail){
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $getTotalCW = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cw_courier');
            $totalCargoPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $totalCargoCW += $getTotalCW;
        }
        $data = [
            'page_title' => 'PreAlert ' . $prealert->pre_alert_code,
            'prealert' => $prealert,
            'preAlertDetails' => $preAlertDetails,
            'manifest' => $manifest,
            'manifest_details' => $manifest_details,
            'stock' => $stock,
            'totalWeight' => $totalWeight,
            'totalCargoCW' => $totalCargoCW,
            'totalCargoPcs' => $totalCargoPcs,
        ];
        $fileName = $data['page_title'].'-'.time();
        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.pre-alert.pdf-footer', $data);
        $header = view('pages.pre-alert.pdf-header-transit', $data);

        $pdf->loadView('pages.pre-alert.transit-info-test', $data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer);

//       return view('pages.pre-alert.transit-info-test', $data);

        return $pdf->inline($fileName);

//        return PDF::loadView('pages.pre-alert.transit-info',$data)->inline($fileName);
//        return $pdf->download('pages.pre-alert.transit-info',$data);
//       return view('pages.pre-alert.transit-info', $data);
    }

    function showShippingInvoiceTest($id)
    {
        $prealert = PreAlert::find($id);
        $preAlertDetails = PreAlertDetail::wherePreAlertId($id)->get();
        $manifest = Manifest::find($prealert->manifest_id);
        $manifest_details = ManifestDetail::whereManifestId($prealert->manifest_id)->get();
        $manifest_detail_single = ManifestDetail::whereManifestId($prealert->manifest_id)->first();
        $stock = StockEntry::find($manifest_detail_single->stock_entry_id);

        $getStockId = ManifestDetail::whereManifestId($prealert->manifest_id)->pluck('stock_entry_id')->toArray();
        $stock_packing_list = StockEntryDetail::whereIn('stock_entry_id',$getStockId)->get();

        $totalWeight= 0;
        foreach ($manifest_details as $manifest_detail){
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $totalWeight += $stocks->total_weight;
        }
        $revision_table = PreAlertRevision::wherePreAlertId($id)->orderBy('id','desc')->first();
        $pre_alert_revisions = PreAlertRevision::wherePreAlertId($id)->get();

        $revised = $revision_table->revision;

        $data = [
            'page_title' => 'PreAlert Shipping Invoice ' . $prealert->pre_alert_code,
            'prealert' => $prealert,
            'preAlertDetails' => $preAlertDetails,
            'manifest' => $manifest,
            'manifest_details' => $manifest_details,
            'stock' => $stock,
            'stock_packing_lists' => $stock_packing_list,
            'totalWeight' => $totalWeight,
            'revised' => $revised,
            'pre_alert_revisions' => $pre_alert_revisions,
        ];
        $fileName = $data['page_title'].'-'.time();
        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.pre-alert.pdf-footer', $data);
        $header = view('pages.pre-alert.pdf-header', $data);
//        $header = view()->make('pages.pre-alert.pdf-header', $data)->render();
//        return view('pages.pre-alert.shipping-invoice-test',$data);
        $pdf->loadView('pages.pre-alert.shipping-invoice-test', $data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer);

        return $pdf->inline($fileName);
        $html = view('pages.pre-alert.shipping-invoice-test',$data)->render();
        return $html;
        return PDF::loadView('pages.pre-alert.shipping-invoice-test',$data)->inline($fileName);
//        return $pdf->download('pages.pre-alert.shipping-invoice',$data);
//       return view('pages.pre-alert.shipping-invoice', $data);
    }

    public function invoiceTest($invoiceId)
    {
        $fileName = time();
        $invoice = Invoice::find($invoiceId);
        $invoiceDetails = InvoiceDetail::whereInvoiceId($invoiceId)->get();
        $data = [
            'invoice' => $invoice,
            'invoiceDetails' => $invoiceDetails,
        ];
        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.invoice.pdf-footer');
        $header = view('pages.invoice.pdf-header',$data);
        $html = view('pages.invoice.invoice')->render();
//        return $html;
//        return PDF::loadView('pages.invoice.invoice-test')->inline($fileName);
        $pdf->loadView('pages.invoice.invoice',$data)
            ->setOption('margin-top', '60mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer);
        return $pdf->inline($fileName);

    }


    public function invoiceFirst()
    {
        $fileName = time();

        $pdf = App::make('snappy.pdf.wrapper');
//        $footer = view('pages.invoice.pdf-footer');
        $header = view('pages.invoice.pdf-header');
        $html = view('pages.invoice.invoice')->render();
//        return $html;
//        return PDF::loadView('pages.invoice.invoice-test')->inline($fileName);
        $pdf->loadView('pages.invoice.invoice')
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header);
//            ->setOption('footer-html', $footer);
        return $pdf->inline($fileName);

    }

    public function mainInvoicePDF($id)
    {
        $main_invoice = MainInvoice::find($id);
        $data = [
            'page_title' => 'Main Invoice ' . $main_invoice->invoice_no,
            'main_invoice' => $main_invoice
        ];
        $fileName = $data['page_title'].'-'.time();
        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.invoice.pdf-footer',$data);
        $header = view('pages.invoice.pdf-header',$data);
//        $html = view('pages.invoice.invoice', $data)->render();
//        return $html;
        $pdf->loadView('pages.invoice.invoice',$data)
            ->setOption('margin-top', '30mm')
            ->setOption('margin-bottom', '35mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer);
        return $pdf->inline($fileName);
    }

    public function mainSingleInvoicePDF($id)
    {
        $main_invoice = MainInvoice::find($id);
        $sub_invoice = SubInvoice::whereMainInvoiceId($id)->first();

        $data = [
            'page_title' => 'Main Invoice ' . $main_invoice->invoice_no,
            'sub_invoice' => $sub_invoice,
            'main_invoice' => $main_invoice
        ];
        $fileName = $data['page_title'].'-'.time();
        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.invoice.pdf-footer',$data);
        $header = view('pages.invoice.pdf-header',$data);
//        return $header;
        $html = view('pages.invoice.invoice', $data)->render();
//        return view('pages.invoice.invoice_single',$data);
        $pdf->loadView('pages.invoice.invoice_single',$data)
            ->setOption('margin-top', '30mm')
            ->setOption('margin-bottom', '35mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer);
        return $pdf->inline($fileName);
    }

    public function subInvoicePDF($id)
    {
        $sub_invoice = SubInvoice::find($id);
        $main_invoice = MainInvoice::find($sub_invoice->main_invoice_id);
        $data = [
            'page_title' => 'Sub Invoice ' . $main_invoice->invoice_no,
            'main_invoice' => $main_invoice,
            'sub_invoice' => $sub_invoice,
        ];
        $fileName = $data['page_title'].'-'.time();
        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.sub-invoice.pdf-footer', $data);
        $header = view('pages.sub-invoice.pdf-header', $data);
//        return $header;
//        $html = view('pages.sub-invoice.sub-invoice',$data)->render();
//        return $html;
        $pdf->loadView('pages.sub-invoice.sub-invoice',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header);
//            ->setOption('footer-html', $footer);
        return $pdf->inline($fileName);
    }

    public function creditMainInvoiceAndSubInvoicePDF($id)
    {
        $main_invoice = MainInvoice::find($id);

        $manifest_vessel_count = ManifestVessel::whereTempInvoiceNo($main_invoice->invoice_no)
            ->groupBy('manifest_id')->get()
            ->count();
        if($manifest_vessel_count == 1){
            self::storeMainSingleInvoicePdf($main_invoice->id);
            $main_single_doc = $main_invoice->getFirstMedia('creditMainInvoice');
            return response()->download($main_single_doc->getPath());
        }
        $pdfMerger = PdfMerger::init();
        $main_invoice_doc = $main_invoice->getFirstMedia('creditMainInvoice');
        $vesselName = $main_invoice->vessel ? $main_invoice->vessel->vessel_name : '-';
        $fileName = $main_invoice->invoice_no.'-'.$vesselName.'.pdf';

        if ($main_invoice_doc) {
            $pdfMerger->addPDF($main_invoice_doc->getPath());
        }

        $sub_invoices = SubInvoice::whereMainInvoiceId($main_invoice->id)->get();

        foreach ($sub_invoices as $sub_invoice) {
            $sub_invoice_doc = $sub_invoice->getFirstMedia('creditSubInvoice');
            if ($sub_invoice_doc) {
                $pdfMerger->addPDF($sub_invoice_doc->getPath());
            }
        }

        $pdfMerger->merge();

        $path = public_path('uploads/');
        $pdfMerger->save($path.$fileName) ;

        $main_invoice->addMedia($path.$fileName)->toMediaCollection('creditMainSubInvoice');

        $main_sub_doc = $main_invoice->getFirstMedia('creditMainSubInvoice');

        return response()->download($main_sub_doc->getPath());

    }

    public function combinedDocs($temp_inv_no){

        $invoice = Invoice::whereTempInvoiceNo($temp_inv_no)->first();

        $pdfMerger = PdfMerger::init();
        $pod = $invoice->getMedia('proof_of_delivery');
        $clientPo = $invoice->getFirstMedia('client_po');
        $email_confirmation = $invoice->getMedia('email_confirmation');
        foreach ($pod as $proofDoc) {
            $pdfMerger->addPDF($proofDoc->getPath());
        }
        if ($clientPo && $clientPo->getPath()) {
            $pdfMerger->addPDF($clientPo->getPath());
        }
        foreach ($email_confirmation as $emailDoc) {
            $pdfMerger->addPDF($emailDoc->getPath());
        }

        $pdfMerger->merge();

        $path = public_path('uploads/');
        $fileName = $invoice->temp_invoice_no.'.pdf';
        $pdfMerger->save($path.$fileName) ;

        $invoice->addMedia($path.$fileName)->toMediaCollection('combined_docs');

        $main_sub_doc = $invoice->getFirstMedia('combined_docs');

        return response()->download($main_sub_doc->getPath());
    }

    public function mainInvoiceAndSubInvoicePDF($id)
    {
        $main_invoice = MainInvoice::find($id);

        $sub_invoices = SubInvoice::whereMainInvoiceId($main_invoice->id)->get();
        $contact_vessel = collect($sub_invoices)->pluck('vessel_id')->toArray();
        $manifest_vessel_count = count($contact_vessel);
        if($manifest_vessel_count == 1){
            self::storeMainSingleInvoicePdf($main_invoice->id);
            $main_single_doc = $main_invoice->invoice_type == 'credit' ? $main_invoice->getFirstMedia('creditMainInvoice') : $main_invoice->getFirstMedia('mainInvoice');
            return response()->download($main_single_doc->getPath());
        }
        $pdfMerger = PdfMerger::init();
        $main_invoice_doc = $main_invoice->invoice_type == 'credit' ? $main_invoice->getFirstMedia('creditMainInvoice') : $main_invoice->getFirstMedia('mainInvoice');
        $vesselName = $main_invoice->vessel ? $main_invoice->vessel->vessel_name : '-';
        $fileName = $main_invoice->invoice_no.'-'.$vesselName.'.pdf';

        if ($main_invoice_doc) {
            $pdfMerger->addPDF($main_invoice_doc->getPath());
        }
        if($manifest_vessel_count > 1) {

            foreach ($sub_invoices as $sub_invoice) {
                $sub_invoice_doc = $sub_invoice->getFirstMedia('subInvoice');
                if ($sub_invoice_doc) {
                    $pdfMerger->addPDF($sub_invoice_doc->getPath());
                }
            }
        }

        $pdfMerger->merge();

        $path = public_path('uploads/');
        $pdfMerger->save($path.$fileName) ;

        $main_invoice->addMedia($path.$fileName)->toMediaCollection('mainSubInvoice');

        $main_sub_doc = $main_invoice->getFirstMedia('mainSubInvoice');

        return response()->download($main_sub_doc->getPath());

    }

    public function viewMainInvoiceAndSubInvoicePDF($id)
    {
        $main_invoice = MainInvoice::find($id);

        $manifest_vessel_count = ManifestVessel::whereTempInvoiceNo($main_invoice->invoice_no)
            ->groupBy('manifest_id')->get()
            ->count();
        if($manifest_vessel_count == 1){
            self::storeMainSingleInvoicePdf($main_invoice->id);
            $main_single_doc = $main_invoice->getFirstMedia('mainInvoice');
            return redirect($main_single_doc->getUrl());
        }
        $pdfMerger = PdfMerger::init();
        $main_invoice_doc = $main_invoice->getFirstMedia('mainInvoice');
        $vesselName = $main_invoice->vessel ? $main_invoice->vessel->vessel_name : '-';
        $fileName = $main_invoice->invoice_no.'-'.$vesselName.'.pdf';

        if ($main_invoice_doc) {
            $pdfMerger->addPDF($main_invoice_doc->getPath());
        }

        $sub_invoices = SubInvoice::whereMainInvoiceId($main_invoice->id)->get();

        foreach ($sub_invoices as $sub_invoice) {
            $sub_invoice_doc = $sub_invoice->getFirstMedia('subInvoice');
            if ($sub_invoice_doc) {
                $pdfMerger->addPDF($sub_invoice_doc->getPath());
            }
        }

        $pdfMerger->merge();

        $path = public_path('uploads/');
        $pdfMerger->save($path.$fileName) ;

        $main_invoice->addMedia($path.$fileName)->toMediaCollection('mainSubInvoice');

        $main_sub_doc = $main_invoice->getFirstMedia('mainSubInvoice');
        return redirect($main_sub_doc->getUrl());

    }

    public function finalInvoicePDF($invoiceId)
    {
        $invoice = Invoice::find($invoiceId);
        $main_invoices = MainInvoice::whereInvoiceId($invoiceId)->get();
        $pdfMerger = PdfMerger::init();
        $fileName = $invoice->temp_invoice_no.'.pdf';

        foreach ($main_invoices as $main_invoice) {
            $main_invoice_doc = $main_invoice->getFirstMedia('mainSubInvoice');
            if ($main_invoice_doc) {
                $pdfMerger->addPDF($main_invoice_doc->getPath());
            }
        }

        $pdfMerger->merge();

        $path = public_path('uploads/');
        $pdfMerger->save($path.$fileName) ;

        $invoice->addMedia($path.$fileName)->toMediaCollection('invoice');

        $invoice_doc = $invoice->getFirstMedia('invoice');

        return response()->download($invoice_doc->getPath());

    }

    public function quotePDF($id)
    {
        $quoteRequest = QuoteRequest::find($id);
        $quoteStock = Stock::whereQuoteId($id)->pluck('stock_id')->toArray();
        $stockEntry = StockEntry::whereIn('id',$quoteStock)->get();
        $stockCharges = StockCharge::whereIn('stock_entry_id',$quoteStock)->get();
        $totalValue = 0;
        $entries = StockCharge::whereIn('stock_entry_id',$quoteStock)->get();
        foreach ($entries as $entry){
            $totalValue += $entry->usdValue();
        }
        $data = [
            'page_title' => 'Quote ' . $quoteRequest->quote_ref,
            'quoteRequest' => $quoteRequest,
            'quoteStock' => $quoteStock,
            'stockEntry' => $stockEntry,
            'stockCharges' => $stockCharges,
            'totalValue' => $totalValue
        ];
        $fileName = $quoteRequest->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/quote');
        $html = view('pages.quote.quote-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.quote.pdf-footer');
        $header = view('pages.quote.pdf-header',$data);
        $pdf->loadView('pages.quote.quote-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header);
        return $pdf->inline($fileName);
    }

    public function quoteCargoPDF($id)
    {
        $quoteRequest = QuoteRequest::find($id);
        $quoteStock = Stock::whereQuoteId($id)->pluck('stock_id')->toArray();
        $stockEntry = StockEntry::whereIn('id',$quoteStock)->get();
        $data = [
            'page_title' => 'Quote ' . $quoteRequest->quote_ref,
            'quoteRequest' => $quoteRequest,
            'quoteStock' => $quoteStock,
            'stockEntry' => $stockEntry
        ];
        $fileName = $quoteRequest->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/quote');
        $html = view('pages.quote.quote-cargo-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.quote.pdf-footer');
        $header = view('pages.quote.pdf-header',$data);
        $pdf->loadView('pages.quote.quote-cargo-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header);
        return $pdf->inline($fileName);
    }

    public function stocklistPdf($client_id, $stockIds)
    {
        $stockIds = explode(',',$stockIds);
        $client = ContactList::find($client_id);
        $stock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('Stock')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $newStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('New')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $holdStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('Hold')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $landedStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('Landed Goods')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $storageStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('Storage')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $processStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('In Process')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $transitStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('Transit')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $pendingStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('Pending')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $shippedStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('Shipped')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $deliveredStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereStockStatus('Delivered')->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $totalStock = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->whereNotIn('stock_id',['79','80','81','88','99','106','110','111',
            '112','159','192','220','336','337','347','375',
            '375','403','407','471','690','649','515','477','268','6','72','29','28','27','26','25','24','22','21','20','2','14','1516','1074','572','1344','1267','845','844','694','686','484','472','460','459','372','356','345','334','333','332','331','330','267','200','189','187','177','165','145','144','143','142','141','5','1442','1486','1515','1484','1518','1423','1655','1398','254','381','516', '1221'])->orderByDesc('origin_station_id')->get();
        $data = [
            'page_title' => 'Stocklist - ' . $client->name,
            'client' => $client,
            'stocks' => $stock,
            'newStocks' => $newStock,
            'holdStocks' => $holdStock,
            'landedStocks' => $landedStock,
            'storageStocks' => $storageStock,
            'processStocks' => $processStock,
            'transitStocks' => $transitStock,
            'pendingStocks' => $pendingStock,
            'shippedStocks' => $shippedStock,
            'deliveredStocks' => $deliveredStock,
            'totalStock' => $totalStock
        ];
        $fileName = $client->name.'-'.time().'.pdf';
//        $path = public_path('uploads/quote');
//        $html = view('pages.stocklist.stocklist-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.stocklist.pdf-footer');
        $header = view('pages.stocklist.pdf-header',$data);
        $pdf->loadView('pages.stocklist.stocklist-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer);
        return $pdf->download($fileName);
    }


    public function stocklistNewPdf($client_id, $stockIds)
    {
        $stockIds = explode(',',$stockIds);
        $client = ContactList::find($client_id);
        $stocks = Stock::whereClientId($client_id)->whereIn('id',$stockIds)->get();
        $groupedStocks = $stocks->groupBy('vessel_id');

        $data = [
            'page_title' => 'Stocklist - ' . $client->name,
            'client' => $client,
            'stocks' => $stocks,
            'groupedStocks' => $groupedStocks,
        ];
        $fileName = $client->name.'-'.time().'.pdf';

        $path = public_path('uploads/quote');
//        $html = view('pages.stocklist.stocklist-update-pdf',$data)->render();
//        return $html;

        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.stocklist.pdf-update-footer');
        $header = view('pages.stocklist.pdf-header',$data);
        $pdf->loadView('pages.stocklist.stocklist-update-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer);
        return $pdf->download($fileName);
    }

    public function finalQuotePDF($id)
    {
        $quoteRequest = QuoteRequest::find($id);
        $pdfMerger = PdfMerger::init();
        $quote_doc = $quoteRequest->getFirstMedia('quote_pdf');
        $quote_detail_doc = $quoteRequest->getFirstMedia('quote_detail_pdf');
        $fileName = $quoteRequest->quote_ref.'.pdf';

        if ($quote_doc) {
            $pdfMerger->addPDF($quote_doc->getPath());
        }

        if ($quote_detail_doc) {
            $pdfMerger->addPDF($quote_detail_doc->getPath());
        }

        $pdfMerger->merge();

        $path = public_path('uploads/');
        $pdfMerger->save($path.$fileName) ;

        $quoteRequest->addMedia($path.$fileName)->toMediaCollection('quote_invoice');

        $quote_invoice_doc = $quoteRequest->getFirstMedia('quote_invoice');

        return response()->download($quote_invoice_doc->getPath());

    }

    public function adHocQuotePDF($id)
    {
        $quoteRequest = AdHocQuote::find($id);
        $data = [
            'page_title' => 'Ad Hoc Quote ' . $quoteRequest->quote_ref,
            'quoteRequest' => $quoteRequest,
            'adhocQuoteId' => $id,
        ];
        $fileName = $quoteRequest->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/adHocQuote');
        $html = view('pages.adHocQuote.quote-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.adHocQuote.pdf-footer');
        $header = view('pages.adHocQuote.pdf-header',$data);
        $pdf->loadView('pages.adHocQuote.quote-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header);
        return $pdf->inline($fileName);
    }

    public function adHocQuoteCargoPDF($id)
    {
        $quoteRequest = AdHocQuote::find($id);
        $stockEntry = AdHocQuoteDetail::whereAdHocQuoteId($id)->get();
        $data = [
            'page_title' => 'Ad Hoc Quote ' . $quoteRequest->quote_ref,
            'quoteRequest' => $quoteRequest,
            'adhocQuoteId' => $id,
            'stockEntry' => $stockEntry
        ];
        $fileName = $quoteRequest->quote_ref.'-'.time().'.pdf';
        $path = public_path('uploads/adHocQuote');
        $html = view('pages.adHocQuote.quote-cargo-pdf',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.adHocQuote.pdf-footer');
        $header = view('pages.adHocQuote.pdf-header',$data);
        $pdf->loadView('pages.adHocQuote.quote-cargo-pdf',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header);
        return $pdf->inline($fileName);
    }

    public function finalAdHocQuotePDF($id)
    {
        $adHocQuoteRequest = AdHocQuote::find($id);
        $pdfMerger = PdfMerger::init();
        $quote_doc = $adHocQuoteRequest->getFirstMedia('adHocQuoteRequestMedia');
        $quote_detail_doc = $adHocQuoteRequest->getFirstMedia('adHocQuoteDetailMedia');
        $fileName = $adHocQuoteRequest->quote_ref.'.pdf';

        if ($quote_doc) {
            $pdfMerger->addPDF($quote_doc->getPath());
        }

        if ($quote_detail_doc) {
            $pdfMerger->addPDF($quote_detail_doc->getPath());
        }

        $pdfMerger->merge();

        $path = public_path('uploads/');
        $pdfMerger->save($path.$fileName) ;

        $adHocQuoteRequest->addMedia($path.$fileName)->toMediaCollection('adHocQuoteInvoice');

        $quote_invoice_doc = $adHocQuoteRequest->getFirstMedia('adHocQuoteInvoice');

        return response()->download($quote_invoice_doc->getPath());

    }



    function storeMainSingleInvoicePdf($id)
    {
        $main_invoice = \App\Models\MainInvoice::find($id);
        $sub_invoice = SubInvoice::whereMainInvoiceId($id)->first();
        $data = [
            'page_title' => 'Main Invoice ' . $main_invoice->invoice_no,
            'sub_invoice' => $sub_invoice,
            'main_invoice' => $main_invoice
        ];
        $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
        $path = public_path('uploads/main_invoice');
        $html = view('pages.invoice.invoice_single',$data);
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.invoice.pdf-footer',$data);
        $header = view('pages.invoice.pdf-header',$data);
        $pdf->loadView('pages.invoice.invoice_single',$data)
            ->setOption('margin-top', '30mm')
            ->setOption('margin-bottom', '35mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);



        $main_invoice->addMedia($path . $fileName)->toMediaCollection('mainInvoice');
    }

    public function manifestPdfGibberish()
    {
        $stockDetails = Stock::where('consignee_id',  '58')->whereNotNull('manifest_id')->get();

        foreach ($stockDetails as $stockDetail){
            $id = $stockDetail['manifest_id'];
            $manifest = Manifest::find($id);
            $manifest_details = ManifestDetail::whereManifestId($id)->get();
            $manifest_detail_stock = ManifestDetail::whereManifestId($id)->first();
            $stock = StockEntry::whereId($manifest_detail_stock->stock_entry_id)->first();
            $stock_details = StockEntryDetail::whereStockEntryId($stock->id)->get();
            $totalPcs = 0;
            $totalWeight = 0;
            $totalCargoValue = 0;
            foreach ($manifest_details as $manifest_detail) {
                $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
                $currencyRate = CurrencyRate::whereQuoteCurrency($stocks->currencyName->id)->first();
                $rate =  $currencyRate->convertion_rate ?? 1;
                $totalPcs += $stocks->no_of_pieces;
                $totalWeight += $stocks->total_weight;
                $totalCargoValue += (int)$stocks->cargo_value * $rate;
            }
            $getStockId = ManifestDetail::whereManifestId($id)->pluck('stock_entry_id')->toArray();
            $sD = StockEntryDetail::whereIn('stock_entry_id', $getStockId)->get();
            if (count($sD) > 0 and count($sD) <= 10) {
                $pageSizePackage = 1 * 1200;
            } elseif (count($sD) > 10 and count($sD) <= 25) {
                $pageSizePackage = 2 * 1200;
            } elseif (count($sD) > 25 and count($sD) <= 40) {
                $pageSizePackage = 3 * 1200;
            } else {
                $pageSizePackage = 1 * 1200;
            }
            $manifest_revisions = ManifestRevision::whereManifestId($id)->get();

            $data = [
                'page_tile' => 'Manifest',
                'manifest' => $manifest,
                'manifest_details' => $manifest_details,
                'stock' => $stock,
                'stock_details' => $stock_details,
                'totalPcs' => $totalPcs,
                'totalWeight' => $totalWeight,
                'totalCargoValue' => $totalCargoValue,
                'sDs' => $sD,
                'pageSizePackage' => $pageSizePackage,
                'manifest_revisions' => $manifest_revisions,
                'revised' => null,
                'header_date' => $manifest->updated_at,
            ];
            $fileName = $manifest->manifest_code . '-' . time() . '.pdf';
            $path = public_path('uploads/manifest');


            $pdf = App::make('snappy.pdf.wrapper');
            $footer = view('pages.manifest.pdf-footer', $data);
            $header = view('pages.manifest.pdf-header', $data);
            $pdf->loadView('pages.manifest.pdf-sample', $data)
                ->setOption('margin-top', '20mm')
                ->setOption('margin-bottom', '30mm')
                ->setOption('minimum-font-size', 14)
                ->setOption('orientation', 'portrait')
                ->setOption('header-html', $header)
                ->setOption('footer-html', $footer)
                ->save($path . $fileName);


            $manifest_revision = new ManifestRevision();
            $manifest_revision->manifest_id = $id;
            $manifest_revision->revision = 0;
            $manifest_revision->comment = 'Manifest Created';
            $manifest_revision->save();
            $manifest_revision->addMedia($path . $fileName)->toMediaCollection('manifest_revision');
        }

        dd('done');

    }
    public function getCreditInvoiceSingle($id)
    {
        $main_invoice = \App\Models\MainInvoice::find($id);
        $sub_invoice = SubInvoice::whereMainInvoiceId($id)->first();
        $data = [
            'page_title' => 'Main Invoice ' . $main_invoice->invoice_no,
            'sub_invoice' => $sub_invoice,
            'main_invoice' => $main_invoice
        ];
        $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
        $path = public_path('uploads/main_invoice');

//        $html = view('pages.credit-invoice.invoice_single',$data)->render();
//        return $html;


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.credit-invoice.pdf-footer',$data);
        $header = view('pages.credit-invoice.pdf-header',$data);
        $pdf->loadView('pages.credit-invoice.invoice_single',$data)
            ->setOption('margin-top', '30mm')
            ->setOption('margin-bottom', '35mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);

        $main_invoice->addMedia($path . $fileName)->toMediaCollection('creditMainInvoice');
    }
}
