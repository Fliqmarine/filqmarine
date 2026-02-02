{{--<!DOCTYPE html>--}}

{{--<html>--}}
{{--<head>--}}
{{--    <meta name="viewport" content="width=device-width" />--}}
{{--    <title>View All Stock</title>--}}
{{--    <style>--}}
{{--        .label-detail tr > td {--}}
{{--            font-size: 18px;--}}
{{--            padding: 5px;--}}
{{--            border-left: 1px solid #000;--}}
{{--            border-bottom: 1px solid #000;--}}
{{--        }--}}

{{--        .label-detail tr:first-child > td {--}}
{{--            border-top: 1px solid #000;--}}
{{--        }--}}

{{--        .label-detail tr > td:first-child {--}}
{{--            width: 120px;--}}
{{--        }--}}

{{--        .label-detail tr > td:last-child {--}}
{{--            border-right: 1px solid #000;--}}
{{--            font-weight: bold;--}}
{{--            font-size: 18px;--}}
{{--        }--}}

{{--        .page-footer {--}}
{{--            padding-top: 30px;--}}
{{--        }--}}

{{--        .page-footer img {--}}
{{--            width: 130px;--}}
{{--            float: left;--}}
{{--            /*display: block;--}}
{{--        margin: auto;*/--}}
{{--            margin-right: 15px;--}}
{{--        }--}}

{{--        .page-footer > div {--}}
{{--            float: left;--}}
{{--            font-size: 15px;--}}
{{--            padding-top: 8px;--}}
{{--            /*width: 100%;--}}
{{--        text-align: center;*/--}}
{{--        }--}}
{{--    </style>--}}
{{--</head>--}}
{{--<body>--}}
{{--<table class="label-detail" cellpadding="0" cellspacing="0">--}}
{{--    <tr>--}}
{{--        <td width="150">Stock ID</td>--}}
{{--        <td width="200">{{ $stock->stock_entry_no }}    </td>--}}
{{--    </tr>--}}
{{--    <tr>--}}
{{--        <td width="150">Vessel Name</td>--}}
{{--        <td width="200">{{ $stock->vesselName->vessel_name }}</td>--}}
{{--    </tr>--}}
{{--    <tr>--}}
{{--        <td width="150">Po No</td>--}}
{{--        <td width="200">{{ $stock->vessel_po_no }}</td>--}}
{{--    </tr>--}}
{{--    <tr>--}}
{{--        <td width="150">Supplier Name</td>--}}
{{--        <td width="200">{{ $stock->supplierName->name ?? '-' }}</td>--}}
{{--    </tr>--}}
{{--    <tr>--}}
{{--        <td width="150">Cargo Value</td>--}}
{{--        <td width="200">{{ $stock->cargo_value ? number_format((int)$stock->cargo_value,2) : '0.00' }}</td>--}}
{{--    </tr>--}}
{{--    <tr>--}}
{{--        <td width="150">Entry Date</td>--}}
{{--        <td width="200">{{ \Carbon\Carbon::parse($stock->created_at)->format('d/m/Y') }}</td>--}}
{{--    </tr>--}}
{{--    <tr>--}}
{{--        <td width="150">No. Of Packages</td>--}}
{{--        <td width="200">{{ $stock->no_of_pieces }}</td>--}}
{{--    </tr>--}}

{{--    <tr>--}}
{{--        <td width="150">Actual Weight</td>--}}
{{--        <td width="200">{{ $stock->total_weight }} Kgs</td>--}}
{{--    </tr>--}}
{{--</table>`--}}
{{--<div class="page-footer">--}}
{{--    <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('app-assets/images/fliq_logo.png'))) }}"  class="fliqmarine" style="width: 40px;">--}}
{{--    <div>--}}
{{--        <div style="font-weight:bold;font-size:16px;">Fliqmarine</div>--}}
{{--        <div>www.fliqmarine.com</div>--}}
{{--    </div>--}}

{{--</div>--}}

{{--</body>--}}
{{--</html>--}}





{{--    <!DOCTYPE html>--}}
{{--<html lang="en">--}}
{{--<head>--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1.0">--}}
{{--    <title>Stock Details</title>--}}
{{--    <style>--}}
{{--        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');--}}

{{--        body {--}}
{{--            font-family: 'Inter', sans-serif;--}}
{{--            background: linear-gradient(135deg, #f7f9fc, #e3e9f3);--}}
{{--            margin: 0;--}}
{{--            padding: 20px;--}}
{{--            color: #111827;--}}
{{--        }--}}

{{--        .container {--}}
{{--            max-width: 420px;--}}
{{--            margin: 0 auto;--}}
{{--            background: #fff;--}}
{{--            border-radius: 16px;--}}
{{--            box-shadow: 0 4px 20px rgba(0,0,0,0.08);--}}
{{--            overflow: hidden;--}}
{{--            animation: fadeIn 0.5s ease-in-out;--}}
{{--        }--}}

{{--        .header {--}}
{{--            background: linear-gradient(135deg, #007bff, #00c3ff);--}}
{{--            color: #fff;--}}
{{--            padding: 20px;--}}
{{--            text-align: center;--}}
{{--        }--}}

{{--        .header h1 {--}}
{{--            font-size: 22px;--}}
{{--            margin: 0;--}}
{{--            letter-spacing: 0.5px;--}}
{{--        }--}}

{{--        table {--}}
{{--            width: 100%;--}}
{{--            border-collapse: collapse;--}}
{{--            font-size: 16px;--}}
{{--        }--}}

{{--        tr {--}}
{{--            border-bottom: 1px solid #f0f0f0;--}}
{{--        }--}}

{{--        td {--}}
{{--            padding: 12px 18px;--}}
{{--        }--}}

{{--        td:first-child {--}}
{{--            font-weight: 600;--}}
{{--            color: #374151;--}}
{{--            width: 45%;--}}
{{--        }--}}

{{--        td:last-child {--}}
{{--            text-align: right;--}}
{{--            font-weight: 500;--}}
{{--            color: #111827;--}}
{{--        }--}}

{{--        .page-footer {--}}
{{--            text-align: center;--}}
{{--            padding: 20px;--}}
{{--            font-size: 14px;--}}
{{--            background: #f8fafc;--}}
{{--            border-top: 1px solid #e5e7eb;--}}
{{--        }--}}

{{--        .page-footer img {--}}
{{--            width: 60px;--}}
{{--            display: block;--}}
{{--            margin: 0 auto 10px;--}}
{{--        }--}}

{{--        .brand {--}}
{{--            font-weight: 700;--}}
{{--            font-size: 16px;--}}
{{--            color: #007bff;--}}
{{--        }--}}

{{--        @keyframes fadeIn {--}}
{{--            from { opacity: 0; transform: translateY(10px); }--}}
{{--            to { opacity: 1; transform: translateY(0); }--}}
{{--        }--}}

{{--        /* Make it responsive */--}}
{{--        @media (max-width: 500px) {--}}
{{--            body {--}}
{{--                padding: 10px;--}}
{{--            }--}}
{{--            td {--}}
{{--                padding: 10px 12px;--}}
{{--            }--}}
{{--            .header h1 {--}}
{{--                font-size: 20px;--}}
{{--            }--}}
{{--        }--}}
{{--    </style>--}}
{{--</head>--}}
{{--<body>--}}
{{--<div class="container">--}}
{{--    <div class="header">--}}
{{--        <h1>Stock Details</h1>--}}
{{--    </div>--}}

{{--    <table>--}}
{{--        <tr>--}}
{{--            <td>Stock ID</td>--}}
{{--            <td>{{ $stock->stock_entry_no }}</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>Vessel Name</td>--}}
{{--            <td>{{ $stock->vesselName->vessel_name }}</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>PO No</td>--}}
{{--            <td>{{ $stock->vessel_po_no }}</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>Supplier</td>--}}
{{--            <td>{{ $stock->supplierName->name ?? '-' }}</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>Cargo Value</td>--}}
{{--            <td>${{ $stock->cargo_value ? number_format((float)$stock->cargo_value,2) : '0.00' }}</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>Entry Date</td>--}}
{{--            <td>{{ \Carbon\Carbon::parse($stock->created_at)->format('d/m/Y') }}</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>No. of Packages</td>--}}
{{--            <td>{{ $stock->no_of_pieces }}</td>--}}
{{--        </tr>--}}
{{--        <tr>--}}
{{--            <td>Actual Weight</td>--}}
{{--            <td>{{ $stock->total_weight }} Kgs</td>--}}
{{--        </tr>--}}
{{--    </table>--}}

{{--    <div class="page-footer">--}}

{{--        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/fliq_logo.png'))) }}">--}}

{{--        <div class="brand">Fliqmarine</div>--}}
{{--        <div>www.fliqmarine.com</div>--}}
{{--    </div>--}}
{{--</div>--}}
{{--</body>--}}
{{--</html>--}}


{{--    <!DOCTYPE html>--}}
{{--<html lang="en">--}}
{{--<head>--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1.0">--}}
{{--    <title>Stock Details</title>--}}
{{--    <style>--}}
{{--        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');--}}

{{--        body {--}}
{{--            font-family: 'Inter', sans-serif;--}}
{{--            background: linear-gradient(135deg, #e6edf5, #f9fbfd);--}}
{{--            margin: 0;--}}
{{--            padding: 40px 20px;--}}
{{--            color: #111827;--}}
{{--            display: flex;--}}
{{--            align-items: center;--}}
{{--            justify-content: center;--}}
{{--            min-height: 100vh;--}}
{{--        }--}}

{{--        .container {--}}
{{--            width: 100%;--}}
{{--            max-width: 460px;--}}
{{--            backdrop-filter: blur(16px);--}}
{{--            background: rgba(255, 255, 255, 0.75);--}}
{{--            border-radius: 20px;--}}
{{--            box-shadow: 0 8px 40px rgba(0, 100, 255, 0.08);--}}
{{--            overflow: hidden;--}}
{{--            animation: fadeInUp 0.6s ease-in-out;--}}
{{--            border: 1px solid rgba(200, 220, 255, 0.4);--}}
{{--        }--}}

{{--        .header {--}}
{{--            text-align: center;--}}
{{--            padding: 28px 20px 18px;--}}
{{--            border-bottom: 1px solid rgba(0, 100, 255, 0.08);--}}
{{--            background: rgba(255, 255, 255, 0.4);--}}
{{--            backdrop-filter: blur(12px);--}}
{{--        }--}}

{{--        .header h1 {--}}
{{--            font-size: 21px;--}}
{{--            font-weight: 600;--}}
{{--            letter-spacing: 0.3px;--}}
{{--            margin: 0;--}}
{{--            color: #1e3a8a;--}}
{{--        }--}}

{{--        table {--}}
{{--            width: 100%;--}}
{{--            border-collapse: collapse;--}}
{{--            font-size: 15px;--}}
{{--        }--}}

{{--        tr {--}}
{{--            border-bottom: 1px solid rgba(0, 0, 0, 0.05);--}}
{{--            transition: background-color 0.2s;--}}
{{--        }--}}

{{--        tr:hover {--}}
{{--            background: rgba(0, 100, 255, 0.04);--}}
{{--        }--}}

{{--        td {--}}
{{--            padding: 14px 20px;--}}
{{--        }--}}

{{--        td:first-child {--}}
{{--            font-weight: 500;--}}
{{--            color: #6b7280;--}}
{{--            width: 45%;--}}
{{--        }--}}

{{--        td:last-child {--}}
{{--            text-align: right;--}}
{{--            color: #0f172a;--}}
{{--            font-weight: 500;--}}
{{--        }--}}

{{--        .page-footer {--}}
{{--            text-align: center;--}}
{{--            padding: 20px;--}}
{{--            font-size: 13px;--}}
{{--            color: #64748b;--}}
{{--            background: rgba(255, 255, 255, 0.5);--}}
{{--            border-top: 1px solid rgba(0, 100, 255, 0.08);--}}
{{--            backdrop-filter: blur(8px);--}}
{{--        }--}}

{{--        .brand {--}}
{{--            font-weight: 600;--}}
{{--            font-size: 14px;--}}
{{--            color: #1d4ed8;--}}
{{--            margin-bottom: 4px;--}}
{{--            letter-spacing: 0.3px;--}}
{{--        }--}}

{{--        @keyframes fadeInUp {--}}
{{--            from { opacity: 0; transform: translateY(10px); }--}}
{{--            to { opacity: 1; transform: translateY(0); }--}}
{{--        }--}}

{{--        @media (max-width: 500px) {--}}
{{--            body {--}}
{{--                padding: 16px;--}}
{{--            }--}}
{{--            td {--}}
{{--                padding: 10px 14px;--}}
{{--            }--}}
{{--            .header h1 {--}}
{{--                font-size: 18px;--}}
{{--            }--}}
{{--        }--}}
{{--    </style>--}}
{{--</head>--}}
{{--<body>--}}
{{--<div class="container">--}}
{{--    <div class="header">--}}
{{--        <h1>Stock Details</h1>--}}
{{--    </div>--}}

{{--    <table>--}}
{{--        <tr><td>Stock ID</td><td>{{ $stock->stock_entry_no }}</td></tr>--}}
{{--        <tr><td>Vessel Name</td><td>{{ $stock->vesselName->vessel_name }}</td></tr>--}}
{{--        <tr><td>PO No</td><td>{{ $stock->vessel_po_no }}</td></tr>--}}
{{--        <tr><td>Supplier</td><td>{{ $stock->supplierName->name ?? '-' }}</td></tr>--}}
{{--        <tr><td>Cargo Value</td><td>${{ $stock->cargo_value ? number_format((float)$stock->cargo_value,2) : '0.00' }}</td></tr>--}}
{{--        <tr><td>Entry Date</td><td>{{ \Carbon\Carbon::parse($stock->created_at)->format('d/m/Y') }}</td></tr>--}}
{{--        <tr><td>No. of Packages</td><td>{{ $stock->no_of_pieces }}</td></tr>--}}
{{--        <tr><td>Actual Weight</td><td>{{ $stock->total_weight }} Kgs</td></tr>--}}
{{--    </table>--}}

{{--    <div class="page-footer">--}}
{{--        <div class="brand">Fliqmarine</div>--}}
{{--        <div>www.fliqmarine.com</div>--}}
{{--    </div>--}}
{{--</div>--}}
{{--</body>--}}
{{--</html>--}}


    <!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Details Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #f1f5f9;
        }

        .container {
            width: 100%;
            max-width: 550px;
            border-radius: 24px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(22px);
            box-shadow: 0 20px 60px rgba(0,120,255,0.25);
            border: 1px solid rgba(56,189,248,0.2);
            overflow: hidden;
            animation: fadeInUp 0.6s ease-in-out;
        }

        .header {
            text-align: center;
            padding: 36px 20px 24px;
            background: rgba(0,120,255,0.05);
            border-bottom: 1px solid rgba(56,189,248,0.3);
            backdrop-filter: blur(14px);
        }

        .header h1 {
            font-size: 26px;
            font-weight: 600;
            color: #38bdf8;
            text-shadow: 0 0 10px rgba(56,189,248,0.3);
            letter-spacing: 0.6px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 15px;
            margin: 20px 0;
        }

        tr {
            display: flex;
            justify-content: space-between;
            padding: 16px 18px;
            border-bottom: 1px solid rgba(56,189,248,0.12);
            border-radius: 12px;
            margin-bottom: 4px;
            transition: background 0.3s, transform 0.2s;
        }

        tr:nth-child(even) {
            background: rgba(56,189,248,0.03);
        }

        tr:hover {
            background: rgba(56,189,248,0.08);
            transform: translateY(-1px);
        }

        td {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 10px 12px;
        }

        td:first-child {
            font-weight: 500;
            color: #94a3b8;
        }

        td:last-child {
            justify-content: flex-end;
            font-weight: 500;
            color: #f1f5f9;
        }

        .icon {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            fill: #38bdf8;
            flex-shrink: 0;
        }

        .page-footer {
            text-align: center;
            padding: 20px;
            font-size: 13px;
            color: #94a3b8;
            background: rgba(255,255,255,0.05);
            border-top: 1px solid rgba(56,189,248,0.3);
            backdrop-filter: blur(10px);
        }

        .brand {
            font-weight: 600;
            font-size: 14px;
            color: #38bdf8;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 500px) {
            body { padding: 16px; }
            td { padding: 8px 10px; }
            .header h1 { font-size: 22px; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Stock Details</h1>
    </div>

    <table>
        <tr>
            <td><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M3 3h18v2H3V3zm0 4h12v2H3V7zm0 4h18v2H3v-2zm0 4h12v2H3v-2zm0 4h18v2H3v-2z"/></svg>Stock ID</td>
            <td>{{ $stock->stock_entry_no }}</td>
        </tr>
        <tr>
            <td><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 21H4a1 1 0 0 1-1-1V7h18v13a1 1 0 0 1-1 1zM4 5V3a1 1 0 0 1 1-1h3v3H5v2H4V5zm16 0V3a1 1 0 0 0-1-1h-3v3h3v2h1V5z"/></svg>Vessel Name</td>
            <td>{{ $stock->vesselName->vessel_name }}</td>
        </tr>
        <tr>
            <td><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M4 4h16v2H4zm0 4h16v2H4zm0 4h16v2H4z"/></svg>PO No</td>
            <td>{{ $stock->vessel_po_no }}</td>
        </tr>
        <tr>
            <td><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>Supplier</td>
            <td>{{ $stock->supplierName->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>Cargo Value</td>
            <td>${{ $stock->cargo_value ? number_format((float)$stock->cargo_value,2) : '0.00' }}</td>
        </tr>
        <tr>
            <td><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 0 0-2 2v16c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm0 18H5V8h14v13z"/></svg>Entry Date</td>
            <td>{{ \Carbon\Carbon::parse($stock->created_at)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 6H4v2h16V6zm0 4H4v2h16v-2zm0 4H4v2h16v-2zm0 4H4v2h16v-2z"/></svg>No. of Packages</td>
            <td>{{ $stock->no_of_pieces }}</td>
        </tr>
        <tr>
            <td><svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M3 3h18v18H3V3zm2 16h14V5H5v14z"/></svg>Actual Weight</td>
            <td>{{ $stock->total_weight }} Kgs</td>
        </tr>
    </table>

    <div class="page-footer">
        <div class="brand">Fliqmarine</div>
        <div>www.fliqmarine.com</div>
    </div>
</div>
</body>
</html>
