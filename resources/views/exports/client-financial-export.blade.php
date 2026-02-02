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
    @if($date_from)
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td><b>Report Date From :</b> </td>
            <td>
                {!! $date_from !!}
            </td>
        </tr>
    @endif
    @if($date_to)
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td><b>Report Date To :</b> </td>
            <td>
                {!! $date_to !!}
            </td>
        </tr>
    @endif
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
    @if($mode)
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td><b>Mode :</b> </td>
            <td>
                {!! $mode !!}
            </td>
        </tr>
    @endif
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
{{--        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">--}}
{{--            MODE--}}
{{--        </th>--}}
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            SERVICE MONTH
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            INVOICE DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CURRENCY
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL COST
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL SELLING
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL PROFIT
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PROFIT PERCENTAGE
        </th>
    </tr>
    </thead>

    <tbody>
    @php

    $totalProfit = 0;
    $totalCommission = 0;
    $finalProfitPercentage = [];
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
                $days = $countDays.' DAYS PASSED';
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
            foreach($subInvoices as $subInvoice) {
                $res = '';
                foreach ($subInvoice->vessel_id as $value){
                    $contact_vessel = \App\Models\ContactVessel::find($value);
                    $res .= $contact_vessel->vessel_name;
                }
                    $vessels[] = $res;
                    $manifests[] = $subInvoice->shipment_no;
                    $serviceMonth[] = ($subInvoice->manifest && $subInvoice->manifest->created_at) ? \Carbon\Carbon::parse($subInvoice->manifest->created_at)->format('M-y') : '';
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

            $manager = '';
            if($invoice->created_by){
                $user = \App\Models\User::find($invoice->created_by);
                $manager = optional($user)->name;
            }

                $totalProfit += $final_profit;
                $totalCommission += $invoice->special_commission ?? 0;
                $finalProfitPercentage[] = $final_profit_percentage;
        @endphp

        <tr>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice->clientList)->name }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->main_invoice_no }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $manifests) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $vessels) !!}</td>
{{--            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',', $modes) !!}</td>--}}
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! implode(',',$serviceMonth) !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{!! $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') : '' !!}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($invoice)->invoice_currency }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($totalCost,'2')}}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($totalPrice,'2')}}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($final_profit,'2')}}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($final_profit_percentage,'2') . ' %'}}</td>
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
        <td colspan="2" style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">TOTAL OVERALL PROFIT</td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">USD</td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            {{ $totalProfit }}</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td colspan="2" style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">AVERAGE PROFIT PERCENTAGE
        </td>
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">%</td>
        @php
            $finalProfitPercentage = array_filter($finalProfitPercentage);
        @endphp
        <td style="background-color: #FBF719;color: red ;font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            {{ (count($finalProfitPercentage) > 0) ? number_format(array_sum($finalProfitPercentage) / count($finalProfitPercentage),'2') : '0.00'}}</td>
    </tr>
</table>
