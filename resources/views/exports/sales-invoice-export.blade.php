<table>
    <tr>
        <td colspan="4" rowspan="5" style="text-transform: uppercase;">
            {!! strtoupper('<b>Fliq Marine Pte. Ltd.</b> <br>
                1 C\'Wealth Ln <br>
                #06-17 <br>
                Singapore 149544.
                P: (+65)-8836-5549') !!}
        </td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
</table>
<br>
<table>
    <tr>
        <td><b>Generate Date :</b> </td>
        <td>
            {!! \Carbon\Carbon::now()->format('d-m-Y') !!}
        </td>
    </tr>
</table>
{{--<table>--}}
{{--    <thead>--}}
{{--        <tr>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">CLIENT NAME</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">FLIQ INVOICE NO</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">MANIFEST NO</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">VESSEL NAME</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">INVOICE DATE</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">INVOICE AMOUNT</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">STATUS</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">RECEIVED AMOUNT</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">RECEIVED DATE</th>--}}
{{--            <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">BANK REF NO</th>--}}
{{--        </tr>--}}
{{--    </thead>--}}
{{--    <tbody>--}}
{{--        @foreach($invoices as $invoice)--}}
{{--                <?php--}}
{{--                $services = $services ?? '';--}}
{{--                if($services != ''){--}}
{{--                    $subInvoices = \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->where('services', $services)->get();--}}
{{--                }else{--}}
{{--                    $subInvoices = \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->get();--}}
{{--                }--}}
{{--                $vessels = [];--}}
{{--                $manifests = [];--}}
{{--                $modes = [];--}}
{{--                $ports = [];--}}
{{--                $destinationPorts = [];--}}
{{--                $departs = [];--}}
{{--                $arrivals = [];--}}
{{--                foreach($subInvoices as $subInvoice) {--}}
{{--                    $res = '';--}}
{{--                    $gstAmount = 0;--}}
{{--                    foreach ($subInvoice->vessel_id as $value){--}}
{{--                        $contact_vessel = \App\Models\ContactVessel::find($value);--}}
{{--                        $res .= $contact_vessel->vessel_name;--}}
{{--                    }--}}
{{--                        $vessels[] = $res;--}}
{{--                        $manifests[] = $subInvoice->shipment_no;--}}
{{--                        $modes[] = $subInvoice->services;--}}
{{--                        $ports[] = $subInvoice->origin_port;--}}
{{--                        $destinationPorts[] = optional($subInvoice->manifest->consignee_details)->country;--}}
{{--                        $departs[] = \Carbon\Carbon::parse($subInvoice->etd)->format('d-m-Y');--}}
{{--                        $arrivals[] = \Carbon\Carbon::parse($subInvoice->eta)->format('d-m-Y');--}}
{{--                }--}}
{{--                    $subInvoiceDetails = \App\Models\SubInvoiceDetail::whereSubInvoiceId($subInvoice->id)->get();--}}
{{--                    foreach($subInvoiceDetails as $subInvoiceDetail) {--}}
{{--                        $gst = $subInvoiceDetail->gst ?? 0;--}}
{{--                        $total_price = $subInvoiceDetail->total_price ?? 0;--}}
{{--                        $gstAmount += $gst * $total_price / 100;--}}
{{--                    }--}}

{{--                        $paid = 0;--}}
{{--                        $total_cost = $invoice->total_cost ?? 0;--}}
{{--                        $final_profit_percentage = 0;--}}
{{--                        $cost = [];--}}
{{--                        $price = [];--}}
{{--                        $paidAmount = \App\Models\SalePayment::whereMainInvoiceId($invoice->id)->sum('amount');--}}
{{--                        $salePaymentDate = \App\Models\SalePayment::whereMainInvoiceId($invoice->id)->first();--}}
{{--                        $totalPrice = $services == '' ? \App\Models\MainInvoice::whereMainInvoiceNo($invoice->main_invoice_no)->sum('total_price') : \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->where('services', $services)->sum('total_price');--}}
{{--                        $totalCost = $services == '' ? \App\Models\MainInvoice::whereMainInvoiceNo($invoice->main_invoice_no)->sum('total_cost') : \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->where('services', $services)->sum('total_cost');--}}
{{--                        $final_profit = $invoice->special_commission ? ($totalPrice - $totalCost) - $invoice->special_commission : $totalPrice - $totalCost;--}}
{{--                        if($total_cost > 0 && $totalCost > 0) {--}}
{{--                            $final_profit_percentage = ($invoice->special_commission > 0) ? ((($totalPrice - $totalCost) - $invoice->special_commission) / $totalCost) * 100 : (($totalPrice - $totalCost) / $totalCost) * 100;--}}
{{--                        }--}}
{{--                        if ($invoice->amount) {--}}
{{--                                $paid =  number_format( ($paidAmount / $invoice->amount) * 100,1);--}}
{{--                            }--}}
{{--                        $maininvoices = \App\Models\MainInvoice::whereMainInvoiceNo($invoice->main_invoice_no)->get();--}}
{{--                        foreach ($maininvoices as $maininvoice){--}}
{{--                            $cost[] = number_format($maininvoice->total_cost,2).' USD';--}}
{{--                            $price[] = number_format($maininvoice->total_price,2).' USD';--}}
{{--                        }--}}

{{--                $manager = '';--}}
{{--                if($invoice->created_by){--}}
{{--                    $user = \App\Models\User::find($invoice->created_by);--}}
{{--                    $manager = optional($user)->name;--}}
{{--                }--}}
{{--            ?>--}}
{{--            <tr>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice->clientList)->name ?? '-' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->invoice_type == 'credit' ? optional($invoice)->credit_invoice_no : optional($invoice)->main_invoice_no }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $manifests) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $vessels) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ \Carbon\Carbon::parse(optional($invoice)->invoice_date)->format('d-m-Y') }}</td>--}}
{{--                <td style="text-align: right; border-collapse: collapse; border: 1px solid black;">{{ $invoice->invoice_amount ?? 0.00 }}</td>--}}
{{--                <td style="text-align: right; border-collapse: collapse; border: 1px solid black;">{{ $invoice->status ?? '-' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $paidAmount ?? 0.00 }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $salePaymentDate?->received_date ? \Carbon\Carbon::parse($salePaymentDate->received_date)->format('d-m-Y') : '-' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black; mso-number-format:'\@';">--}}
{{--                    {{ $salePaymentDate->bank_ref_no ? "'" . $salePaymentDate->bank_ref_no : '-' }}--}}
{{--                    {{ $salePaymentDate?->bank_ref_no ? "'" . $salePaymentDate->bank_ref_no : '-' }}--}}

{{--                </td>--}}
{{--            </tr>--}}
{{--        @endforeach--}}
{{--    </tbody>--}}
{{--</table>--}}

<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">CLIENT</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">FLIQ INVOICE NO</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">MANIFEST NO</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">CLIENT PO NO</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">VESSEL</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">INVOICE DATE</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">CREDIT TERMS</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">PAYMENT DUE DATE</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">CURRENCY</th>
{{--        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">AMOUNT IN LOCAL CURRENCY</th>--}}
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">GST AMOUNT</th>
{{--        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">AMOUNT IN USD</th>--}}
        @if(Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('Key Account Manager'))
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">RECEIVED AMOUNT</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">TOTAL COST</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">TOTAL PRICE</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">TOTAL PROFIT</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">SPECIAL COMMISSION</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">FINAL PROFIT</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">FINAL PROFIT PERCENTAGE</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">STATUS</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">KEY ACCOUNT MANAGER</th>
        @endif
    </tr>
    </thead>

    <tbody>
    @foreach($invoices as $invoice)

        <?php
            $services = $services ?? '';
            if($services != ''){
                $subInvoices = \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->where('services', $services)->get();
            }else{
                $subInvoices = \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->get();
            }
            $vessels = [];
            $manifests = [];
            $modes = [];
            $ports = [];
            $destinationPorts = [];
            $departs = [];
            $arrivals = [];
            foreach($subInvoices as $subInvoice) {
                $res = '';
                $gstAmount = 0;
                foreach ($subInvoice->vessel_id as $value){
                    $contact_vessel = \App\Models\ContactVessel::find($value);
                    $res .= $contact_vessel->vessel_name;
                }
                    $vessels[] = $res;
                    $manifests[] = $subInvoice->shipment_no;
                    $modes[] = $subInvoice->services;
                    $ports[] = $subInvoice->origin_port;
                    $destinationPorts[] = optional($subInvoice->manifest->consignee_details)->country;
                    $departs[] = \Carbon\Carbon::parse($subInvoice->etd)->format('d-m-Y');
                    $arrivals[] = \Carbon\Carbon::parse($subInvoice->eta)->format('d-m-Y');
            }
                $subInvoiceDetails = \App\Models\SubInvoiceDetail::whereSubInvoiceId($subInvoice->id)->get();
                foreach($subInvoiceDetails as $subInvoiceDetail) {
                    $gst = $subInvoiceDetail->gst ?? 0;
                    $total_price = $subInvoiceDetail->total_price ?? 0;
                    $gstAmount += $gst * $total_price / 100;
                }

                    $paid = 0;
                    $total_cost = $invoice->total_cost ?? 0;
                    $final_profit_percentage = 0;
                    $cost = [];
                    $price = [];
                    $paidAmount = \App\Models\SalePayment::whereMainInvoiceId($invoice->id)->sum('amount');
                    $totalPrice = $services == '' ? \App\Models\MainInvoice::whereMainInvoiceNo($invoice->main_invoice_no)->sum('total_price') : \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->where('services', $services)->sum('total_price');
                    $totalCost = $services == '' ? \App\Models\MainInvoice::whereMainInvoiceNo($invoice->main_invoice_no)->sum('total_cost') : \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->where('services', $services)->sum('total_cost');
                    $final_profit = $invoice->special_commission ? ($totalPrice - $totalCost) - $invoice->special_commission : $totalPrice - $totalCost;
                    if($total_cost > 0 && $totalCost > 0) {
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
        ?>

        <tr>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice->clientList)->name }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->invoice_type == 'credit' ? optional($invoice)->credit_invoice_no : optional($invoice)->main_invoice_no }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $manifests) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->customer_ref_no }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $vessels) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ \Carbon\Carbon::parse(optional($invoice)->invoice_date)->format('d-m-Y') }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->clientList && $invoice->clientList->payment_terms ? str_replace('_','', $invoice->clientList->payment_terms).' days' : '' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ \Carbon\Carbon::parse(optional($invoice)->due_date)->format('d-m-Y') }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->invoice_currency }}</td>
{{--            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format(optional($invoice)->total_price,'2') }}</td>--}}
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($gstAmount,'2') }}</td>
{{--            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format(optional($invoice)->total_price,'2') }}</td>--}}
{{--                            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $ports) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $destinationPorts) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $departs) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $arrivals) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($invoice->total_price,'2').' USD' }}</td>--}}

            @if(Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('Key Account Manager'))
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($paidAmount,'2').' USD' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! $services ? $totalCost : $invoice->total_cost !!}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! $services ? $totalPrice : $invoice->total_price !!}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->invoice_type == 'credit' ? $invoice->total_price : number_format(($invoice->total_price - $invoice->total_cost),'2').' USD' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($invoice->special_commission,'2').' USD' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->invoice_type == 'credit' ? '0' : number_format($final_profit,'2').' USD' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $invoice->invoice_type == 'credit' ? '0' : number_format($final_profit_percentage,'2').' %' }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->status }}</td>
                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $manager }}</td>
                @endif
        </tr>
    @endforeach
    </tbody>

</table>
