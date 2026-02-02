<body>
<table style="border-collapse: collapse; width: 100%; font-size: 12px; border: 1px solid #000;">
    <thead>
    <tr>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">S.No</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Vendor</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Invoice No</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Currency</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Invoice Amount (LC)</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Invoice Amount (USD)</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Outstanding Amount</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Invoice Date</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Due Date</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Payment Status</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Payment Date</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Payment Ref No</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Payment Amount</th>
        <th style="border: 1px solid #000; padding: 6px; background-color: #3535b8;color: white">Payment Bank Code</th>
    </tr>
    </thead>
    <tbody>
    @php $rowNumber = 1; @endphp
    @foreach($expenses as $expense)
        @php
            $details = \App\Models\APExpenseDetail::where('ap_expense_id', $expense->id)->get();
            $detailCount = $details->count();
        @endphp

        @if($detailCount > 0)
            @foreach($details as $index => $detail)
                <tr>
                    @if($index == 0)
                        <td style="border: 1px solid #000; padding: 6px;" rowspan="{{ $detailCount }}">{{ $rowNumber++ }}</td>
                        <td style="border: 1px solid #000; padding: 6px;" rowspan="{{ $detailCount }}">{{ optional($expense->vendorName)->name }}</td>
                        <td style="border: 1px solid #000; padding: 6px;" rowspan="{{ $detailCount }}">{{ $expense->vendor_inv_no ?? '' }}</td>
                        <td style="border: 1px solid #000; padding: 6px;" rowspan="{{ $detailCount }}">{{ $expense->currencyName->code ?? '' }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: right;" rowspan="{{ $detailCount }}">{{ number_format($expense->invoice_amount, 2) }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: right;" rowspan="{{ $detailCount }}">{{ number_format($expense->invoice_amount_usd, 2) }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: right;" rowspan="{{ $detailCount }}">{{ number_format($expense->outstanding_amount, 2) }}</td>
                        <td style="border: 1px solid #000; padding: 6px;" rowspan="{{ $detailCount }}">{{ \Carbon\Carbon::parse($expense->vendor_inv_date)->format('d-m-Y') }}</td>
                        <td style="border: 1px solid #000; padding: 6px;" rowspan="{{ $detailCount }}">{{ \Carbon\Carbon::parse($expense->vendor_due_date)->format('d-m-Y') }}</td>
                        <td style="border: 1px solid #000; padding: 6px;" rowspan="{{ $detailCount }}">{{ $expense->payment_status ?? '' }}</td>
                    @endif

                    <td style="border: 1px solid #000; padding: 6px;">{{ \Carbon\Carbon::parse($detail->payment_date)->format('d-m-Y') }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ $detail->payment_ref_no ?? '' }}</td>
                    <td style="border: 1px solid #000; padding: 6px; text-align: right;">{{ number_format($detail->payment_amount, 2) }}</td>
                    <td style="border: 1px solid #000; padding: 6px;">{{ $detail->payment_bank_code ?? '' }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td style="border: 1px solid #000; padding: 6px;">{{ $rowNumber++ }}</td>
                <td style="border: 1px solid #000; padding: 6px;">{{ optional($expense->vendorName)->name ?? '' }}</td>
                <td style="border: 1px solid #000; padding: 6px;">{{ $expense->vendor_inv_no ?? '' }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: right;">{{ number_format($expense->invoice_amount, 2) }}</td>
                <td style="border: 1px solid #000; padding: 6px; text-align: right;">{{ number_format($expense->outstanding_amount, 2) }}</td>
                <td style="border: 1px solid #000; padding: 6px;">{{ \Carbon\Carbon::parse($expense->vendor_inv_date)->format('d-m-Y') }}</td>
                <td colspan="4" style="border: 1px solid #000; padding: 6px; text-align: center; color: #666;">No Payments</td>
            </tr>
        @endif
    @endforeach
    </tbody>
</table>
</body>
