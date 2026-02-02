<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
<head>
    <meta name="viewport" content="width=device-width"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Fliqmarine</title>
    <style>
        .response-height{
            height: 122px !important;;
        }
        @media only screen
        and (min-device-width : 320px)
        and (max-device-width : 720px){
            .response-height{
                  height: 180px !important;

              }
        }
        p.test {
            width: 11em;
            border: 1px solid #000000;
            word-wrap: break-word;
            white-space: pre-wrap;
        }

        .manifest-mail{
            font-family:Calibri;
            font-size:13px;
        }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
         table {
             font-family: arial, sans-serif;
             border-collapse: collapse;
             width: 100%;
         }

        td, th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #dddddd;
        }
    </style>
</head>

<body itemscope itemtype="http://schema.org/EmailMessage" style="font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: none; width: 100% !important; height: 100%; line-height: 1.6em;  margin-left: 7% !important;">


<pre style="font-family:Calibri;font-size:13px;white-space: pre-line !important;">{!! $content !!}</pre>

<p><strong>List of Orders</strong></p>
<?php

$header = ["VESSEL","SUPPLIER", "PO REF NO.", "NO. OF PKGS","WEIGHT(KGS)"];

$html = '<table style="width: fit-content;font-family: arial, sans-serif;border-collapse: collapse;border: 1px solid black;width: 60%;"><thead>';

$html .= '<tr>';
foreach ($header as $key => $value) {
    $html .= '<th style="font-size: 14px; padding: 5px; text-transform: capitalize;border: 1px solid black;
            text-align: left;
            padding: 8px;">'.$value.'</th>';
}
$html .= '</tr>';
$html .= '</thead><tbody>';
$totalCW = 0;
$totalPCs = 0;
$totalWeight = 0;
foreach ($manifest_details as $manifest_detail) {
    $stockDetail = \App\Models\StockEntry::whereId($manifest_detail->stock_entry_id)->first();
    $getTotalCW = \App\Models\StockEntryDetail::whereStockEntryId($manifest_detail->stock_entry_id)->sum('cw_courier');
    $totalPCs += $stockDetail->no_of_pieces;
    $totalCW += $getTotalCW;
    $totalWeight += $stockDetail->total_weight;
    $html .= '<tr>';
    $html .= '<td style="font-size: 14px; padding: 5px;border: 1px solid black;text-align: left;padding: 8px;">'.\App\Helpers\Helper::getVesselName([$stockDetail->vessel], true) ?? "-".'</td>';
    $html .= '<td style="font-size: 14px; padding: 5px;border: 1px solid black;text-align: left;padding: 8px;">'.$stockDetail->supplierName->name ?? "-".'</td>';
    $html .= '<td style="font-size: 14px; padding: 5px;border: 1px solid black;text-align: left;padding: 8px;">'.$stockDetail->vessel_po_no.'</td>';
    $html .= '<td style="font-size: 14px; padding: 5px;border: 1px solid black;text-align: left;padding: 8px;">'.$stockDetail->no_of_pieces.'</td>';
    $html .= '<td style="font-size: 14px; padding: 5px;border: 1px solid black;text-align: left;padding: 8px;">'.$stockDetail->total_weight .'</td>';
    $html .= '</tr>';
}
$html .= '</tbody></table><br>';


    ?>
{!! $html !!}

<br><br>


<p><strong>Pre Alert & Shipping Documents</strong></p>
<p><a href="{{ route('pre-alerts.showTransitInfoPdf', [$id]) }}">{{ route('pre-alerts.showTransitInfoPdf', [$id]) }}</a></p>
<p><a href="{{ route('pre-alerts.showShippingInvoice', [$id]) }}">{{ route('pre-alerts.showShippingInvoice', [$id]) }}</a></p>

<p><strong>Supplier Documents </strong></p>

<p><a href="{{ route('manifests.showSupplierDocs',$token) }}">{{ route('manifests.showSupplierDocs',$token) }}</a></p>
@if(!empty($awb_doc))
<p><strong>AWB Documents </strong></p>


@foreach ($awb_doc as $awbDoc)
    <p><a href="{{ $awbDoc->getUrl() }}">{{ $awbDoc->getUrl() }}</a></p>
@endforeach

@endif
<br>
</body>

</html>


