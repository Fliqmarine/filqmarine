<table style="width:100%; border-collapse: collapse;">

    <thead>
    <tr >
        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">PO Number</th>
        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">Vessel</th>
{{--        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">External Reference No</th>--}}
        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">Currency</th>
        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">Customs Value</th>
        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">Expected Delivery Date</th>
        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">Supplier</th>
        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">Status</th>
        <th style="background-color: #003366; color: white;padding: 8px; border: 1px solid #ccc;">Stock Status</th>
    </tr>
    </thead>

    <tbody>
    @foreach($ge_stocks as $stock)
        @php
            $supplier = is_string($stock->supplier) ? json_decode($stock->supplier, true) : $stock->supplier;
            $vessel = is_string($stock->vessel) ? json_decode($stock->vessel, true) : $stock->vessel;
        @endphp
        <tr>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $stock->purchase_order_number ?? 'NA' }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $vessel[0]['NAME'] ?? 'NA' }}</td>
{{--            <td style="padding: 8px; border: 1px solid #ccc;">{{ (string)$stock->external_reference ?? 'NA' }}</td>--}}
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $stock->currency ?? 'NA' }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $stock->customs_value ?? 'NA' }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ \Carbon\Carbon::parse($stock->expected_delivery_date)->format('d-m-Y') ?? 'NA' }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $supplier[0]['NAME'] ?? 'NA' }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $stock->order_status ?? 'NA' }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $stock->stock_status ?? 'NA' }}</td>
        </tr>
    @endforeach
    </tbody>

</table>
