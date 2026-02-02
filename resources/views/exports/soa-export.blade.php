<table>
    <tr>
        <td colspan="4" rowspan="5" style="text-transform: uppercase;">
{{--            {!!  strtoupper('<b>Fliqmarine pte ltd</b> <br>--}}
{{--            50 Bukit Batok Street 23, <br>--}}
{{--            #04-07 Midview Building. <br>--}}
{{--            Singapore 659578. <br>--}}
{{--            P: (+65)-8836-5549') !!}--}}

            {!! strtoupper('<b>Fliq Marine Pte. Ltd.</b> <br>
                1 C\'Wealth Ln <br>
                #06-17 <br>
                Singapore 149544.') !!}

        </td>
        <td colspan="2" rowspan="5" style="text-transform: uppercase;">
            {!! strtoupper('<b>'.optional($client->clientList)->name .'</b><br>') !!}
            {!! strtoupper($client->clientList->address) !!}
        </td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
</table>
<br>
<table>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td><b>Invoice Date From :</b> </td>
        <td>
            {!! $date_from !!}
        </td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td><b>Invoice Date To :</b> </td>
        <td>
            {!! $date_to !!}
        </td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td><b>Generate Date :</b> </td>
        <td>
            {!! \Carbon\Carbon::now()->format('d-m-Y') !!}
        </td>
    </tr>
</table>

<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CLIENT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MANIFEST NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VESSEL
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MODE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CLIENT PO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            SERVICE MONTH
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PAYMENT DUE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CURRENCY
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            AMOUNT USD
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            OVERDUE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            OVERDUE DAY
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            COMMENT
        </th>
    </tr>
    </thead>

    <tbody>
    @php
        $invoiceAmount = 0;
        $overDueAmount = 0;
        $currency = 'USD';
    @endphp
    @foreach($invoices as $invoice)

        @php
            $currentDate = \Carbon\Carbon::now();
            $invoice_date = \Carbon\Carbon::parse($invoice->invoice_date);
            $due_date = \Carbon\Carbon::parse($invoice->due_date);
            $countDays = $due_date->diffInDays($currentDate);
            if($due_date->isFuture() || $due_date->isToday()){
                $days = '-';
            }else{
                $days = (int)$countDays.' DAYS PASSED';
            }

            $subInvoices = \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->get();
            $vessels = [];
            $manifests = [];
            $modes = [];
            $ports = [];
            $destinationPorts = [];
            $departs = [];
            $arrivals = [];
            $serviceMonth = [];
            $poClient = [];
            foreach($subInvoices as $subInvoice) {
                $res = '';
                foreach ($subInvoice->vessel_id as $value){
                    $contact_vessel = \App\Models\ContactVessel::find($value);
                    $res .= $contact_vessel->vessel_name;
                }
                    $vessels[] = $res;
                    $manifests[] = $subInvoice->shipment_no;
                    $serviceMonth[] = ($subInvoice->manifest and $subInvoice->manifest->created_at) ? \Carbon\Carbon::parse($subInvoice->manifest->created_at)->format('M-y') : '';
                    $modes[] = $subInvoice->services;
                    $ports[] = $subInvoice->origin_port;
                    $manifestCode = \App\Models\Manifest::whereManifestCode($subInvoice->shipment_no)->first();
                    $stock = \App\Models\Stock::whereManifestId($manifestCode->id)->first();
//                    $poClient[] = $stock->vessel_po ? str_replace('&', '&amp;', $stock->vessel_po) : '';
                    $destinationPorts[] = $subInvoice->destination_port;
                    $departs[] = \Carbon\Carbon::parse($subInvoice->etd)->format('d-m-Y');
                    $arrivals[] = \Carbon\Carbon::parse($subInvoice->eta)->format('d-m-Y');
                }

                    $paid = 0;
                    $total_cost = $invoice->total_cost ?? 0;
                    $final_profit_percentage = 0;
                    $cost = [];
                    $price = [];
                    $paidAmount = \App\Models\SalePayment::whereMainInvoiceId($invoice->id)->sum('amount');
                    $totalPrice = $invoice->total_price;
                    $totalCost = $invoice->total_cost;
                    $invoiceAmount += $totalPrice;
                    if($due_date->isFuture() || $due_date->isToday()){
                        $overDueAmount = 0;
                    }else{
                        $overDueAmount += $totalPrice;
                    }
                    $final_profit = $invoice->special_commission ? ($totalPrice - $totalCost) - $invoice->special_commission : $totalPrice - $totalCost;
                    if($total_cost > 0){
                        $final_profit_percentage = ($invoice->special_commission > 0) ? ((($totalPrice - $totalCost) - $invoice->special_commission) / $totalCost) * 100 : (($totalPrice - $totalCost) / $totalCost) * 100;
                    }
                    if ($invoice->amount) {
                            $paid =  number_format( ($paidAmount / $invoice->amount) * 100,1);
                        }
                    $maininvoices = \App\Models\MainInvoice::whereMainInvoiceNo($invoice->main_invoice_no)->get();
                    foreach ($maininvoices as $maininvoice){
                        $cost[] = number_format($maininvoice->total_cost,2).' USD';
                        $price[] = number_format($maininvoice->total_price,2).' USD';
                    }

            $manager = '';
            if($invoice->created_by){
                $user = \App\Models\User::find($invoice->created_by);
                $manager = optional($user)->name;
            }
            $currency = optional($invoice)->invoice_currency;
        @endphp

        <tr>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice->clientList)->name }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->credit_invoice_no ?? optional($invoice)->main_invoice_no }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $manifests) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $vessels) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $modes) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! optional($invoice)->customer_ref_no !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',',$serviceMonth) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') : '' !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y') : '' !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->invoice_currency }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->total_price ? number_format($invoice->total_price,'2', '.', '') : '' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y') : '' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $days }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->notes }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
<table>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2" style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">Total Over Due amount</td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            {{ $currency }}</td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            {{ $invoiceAmount }}</td>
    </tr>
</table>

<table>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2" style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">Total outstanding Due amount</td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">{{ $currency }}</td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            {{ $overDueAmount }}</td>
    </tr>
</table>

<table style="margin-top: -5%; width: 70%;margin-left: -1%;font-size:1rem">
    <tbody>
    <tr>
        <td colspan="6" style="text-align: left; padding: 5px;border-bottom: 1px solid black;" > <b>Bank Details</b></td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="border: 1px solid black;text-align: left;width:35%;font-size: 13px;" class="bank-style">Account Holder Name </td>
        <td colspan="4" style="border: 1px solid black;text-align: left;font-size: 13px;" class="bank-style">FLIQ MARINE PTE. LTD.</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="border: 1px solid black;text-align: left;width:35%;font-size: 13px;" class="bank-style">Account no/IBAN </td>
        <td colspan="4" style="border: 1px solid black;text-align: left;font-size: 13px;" class="bank-style">
            {{ '601421431201' }}</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="border: 1px solid black;text-align: left;width:35%;font-size: 13px;" class="bank-style">Currency </td>
        <td colspan="4" style="border: 1px solid black;text-align: left;font-size: 13px;" class="bank-style">USD</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="border: 1px solid black;text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank name </td>
        <td colspan="4" style="border: 1px solid black;text-align: left;font-size: 13px;" class="bank-style">OVERSEA-CHINESE BANKING CORPORATION LIMITED</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="border: 1px solid black;text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank SWIFT/BIC</td>
        <td colspan="4" style="border: 1px solid black;text-align: left;font-size: 13px;" class="bank-style">OCBCSGSGXXX</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="border: 1px solid black;text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank IFSC</td>
        <td colspan="4" style="border: 1px solid black;text-align: left;font-size: 13px;" class="bank-style">OCBCSGSGGCF</td>
    </tr>
    <tr class="bank-style">
        <td colspan="2" style="border: 1px solid black;text-align: left;width:35%;font-size: 13px;" class="bank-style">Bank country </td>
        <td colspan="4" style="border: 1px solid black;text-align: left;font-size: 13px;" class="bank-style">Singapore</td>
    </tr>

    </tbody>

</table>
