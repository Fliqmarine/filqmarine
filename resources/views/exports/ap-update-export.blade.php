<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">INVOICE DATE</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">OVERDUE DATE</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">VENDOR NAME</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">VENDOR INVOICE NO</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">MANIFEST NO</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">INVOICE AMOUNT (LC)</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">CURRENCY</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">GST AMOUNT</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">AMOUNT (USD)</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">PAID AMOUNT (LC)</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">PAID DATE</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">BANK REF NO</th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; vertical-align: middle; border-collapse: collapse; border: 1px solid black;">STATUS</th>
    </tr>
    </thead>

    <tbody>
    @foreach($payments as $payment)
        <?php
            $paidAmount = \App\Models\VendorPayment::whereVendorId($payment->id)->sum('amount');
        ?>
        <tr>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $payment->invoice_date ? \Carbon\Carbon::parse($payment->invoice_date)->format('d-m-Y') : 'NA' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $payment->overdue_date ? \Carbon\Carbon::parse($payment->overdue_date)->format('d-m-Y') : 'NA' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{  optional($payment->vendor)->name ?? 'NA' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{  $payment->vendor_invoice ?? 'NA' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{  $payment->preAlert->pre_alert_code ?? 'NA' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($payment->purchase_amount, 2) ?? '0.00' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $payment->currency ?? 'NA' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($payment->gst_amount, 2) ?? '0.00' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($payment->final_amount, 2) ?? '0.00' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ number_format($paidAmount, 2) ?? '0.00' }}</td>
{{--            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $payment->received_date ? \Carbon\Carbon::parse($payment->received_date)->format('d-m-Y') : 'NA' }}</td>--}}
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{$payment->vendorPayments->pluck('received_date')->filter()->map(fn($date) => \Carbon\Carbon::parse($date)->format('d-m-Y'))->join(', ') ?: 'NA' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $payment->vendorPayments->pluck('bank_ref_no')->filter()->join(', ') ?: 'NA' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ in_array($payment->status, ['Partially Paid', 'Paid']) ? $payment->status : 'Pending' }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
