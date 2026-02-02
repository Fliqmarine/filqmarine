<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">
            INVOICE NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CLIENT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CLIENT PO NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VESSEL
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MANIFEST NO
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            MODE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            ORIGIN
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DESTINATION
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            DEPARTURE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            ARRIVAL DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL AMOUNT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            RECEIVED AMOUNT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL COST
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL PRICE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL PROFIT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            SPECIAL COMMISSION
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            FINAL PROFIT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            FINAL PROFIT PERCENTAGE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            STATUS
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            KEY ACCOUNT MANAGER
        </th>
    </tr>
    </thead>

    <tbody>
    @foreach($invoices as $invoice)

        @php

            $subInvoices = \App\Models\SubInvoice::whereMainInvoiceId($invoice->id)->get();
            $vessels = [];
            $manifests = [];
            $modes = [];
            $ports = [];
            $destinationPorts = [];
            $departs = [];
            $arrivals = [];
            foreach($subInvoices as $subInvoice) {
                $res = '';
                foreach ($subInvoice->vessel_id as $value){
                    $contact_vessel = \App\Models\ContactVessel::find($value);
                    $res .= $contact_vessel->vessel_name;
                }
                    $vessels[] = $res;
                    $manifests[] = $subInvoice->shipment_no;
                    $modes[] = $subInvoice->services;
                    $ports[] = $subInvoice->origin_port;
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
                    $totalPrice = \App\Models\MainInvoice::whereMainInvoiceNo($invoice->main_invoice_no)->sum('total_price');
                    $totalCost = \App\Models\MainInvoice::whereMainInvoiceNo($invoice->main_invoice_no)->sum('total_cost');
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

                    $profit = (float)$invoice->total_price - (float)$invoice->total_cost;

            $manager = '';
            if($invoice->created_by){
                $user = \App\Models\User::find($invoice->created_by);
                $manager = optional($user)->name;
            }
        @endphp

{{--        <tr>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->main_invoice_no }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice->clientList)->name }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->customer_ref_no }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $vessels) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $manifests) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $modes) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $ports) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $destinationPorts) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $departs) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $arrivals) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($invoice->total_price,'2').' USD' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($paidAmount,'2').' USD' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode('<br>', $cost) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode('<br>', $price) !!}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($invoice->total_profit,'2').' USD' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($invoice->special_commission,'2').' USD' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($final_profit,'2').' USD' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($final_profit_percentage,'2').' %' }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->status }}</td>--}}
{{--                <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $manager }}</td>--}}
{{--        </tr>--}}
        <tr>
            @if($invoice->invoice_type == 'credit')
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional($invoice)->credit_invoice_no ?? '-' }}
            </td>
            @else
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional($invoice)->main_invoice_no ?? '-' }}
            </td>
            @endif
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional($invoice)->invoice_date }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional($invoice->clientList)->name }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional($invoice)->customer_ref_no }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ implode(',', $vessels) }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ implode(',', $manifests) }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ implode(',', $modes) }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ implode(',', $ports) }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ implode(',', $destinationPorts) }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ implode(',', $departs) }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ implode(',', $arrivals) }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ number_format($invoice->total_price, 2) . ' USD' }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ number_format($paidAmount, 2) . ' USD' }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
{{--                {!! implode('<br>', array_map('e', $cost)) !!}--}}
                {{ number_format($invoice->total_cost,2) ?? '0.00' }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
{{--                {!! implode('<br>', array_map('e', $price)) !!}--}}
                {{ number_format($invoice->total_price,2) ?? '0.00' }}
            </td>

            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ number_format($profit, 2) . ' USD' }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ number_format($invoice->special_commission, 2) . ' USD' }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ number_format($final_profit, 2) . ' USD' }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ number_format($final_profit_percentage, 2) . ' %' }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ optional($invoice)->status }}
            </td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">
                {{ $manager }}
            </td>
        </tr>

    @endforeach
    </tbody>

</table>
