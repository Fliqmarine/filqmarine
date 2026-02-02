<x-filament-panels::page>

    <style>
        /*body {*/
        /*    font-family: 'Inter', sans-serif;*/
        /*    background: #f5f7fa;*/
        /*    margin: 0;*/
        /*    padding: 40px;*/
        /*    color: #1e293b;*/
        /*}*/

        .container {
            max-width: 1700px;
            margin: 0 auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .header {
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 1.5rem;
            margin: 0;
            font-weight: 600;
        }

        .header .status {
            background: rgba(246, 13, 13, 0.75);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .section {
            padding: 25px 30px;
            border-bottom: 1px solid #f1f5f9;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .meta-item {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 15px;
            transition: all 0.2s ease;
        }

        .meta-item:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
        }

        .meta-item label {
            display: block;
            font-size: 0.8rem;
            color: #6b7280;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .meta-item span {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.95rem;
        }

        h2 {
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: #334155;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            background: #f8fafc;
            color: #475569;
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        .footer {
            padding: 20px 30px;
            text-align: right;
            font-size: 1rem;
            font-weight: 500;
            color: #334155;
        }

        .footer strong {
            color: #0072ff;
        }

        @media (max-width: 600px) {
            .header, .section, .footer {
                padding: 20px;
            }
        }
    </style>

    <div class="container">

        <!-- Header -->
        <div class="header">
            <h1>Expense Details</h1>
            <div class="status">{{ $this->expense->status ?? 'NA' }}</div>
        </div>

        <!-- Expense Info -->
        <div class="section">
            <h2>Expense Summary</h2>
            <div class="meta-grid">
                <div class="meta-item">
                    <label>Vendor Name</label>
                    <span>{{ $this->expense->vendorName->name ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <label>Invoice No</label>
                    <span>{{ $this->expense->vendor_inv_no ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <label>Invoice Amount</label>
                    <span>{{ number_format($this->expense->invoice_amount,2) ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <label>Invoice Date</label>
                    <span>{{ \Carbon\Carbon::parse($this->expense->vendor_inv_date)->format('d-m-Y') ?? '' }}</span>
                </div>
                <div class="meta-item">
                    <label>Invoice Due Date</label>
                    <span>{{ \Carbon\Carbon::parse($this->expense->vendor_due_date)->format('d-m-Y') ?? '' }}</span>
                </div>
            </div>
            <br>
            <div class="meta-grid">
                <div class="meta-item">
                    <label>Invoice Amount (USD)</label>
                    <span>{{ number_format($this->expense->invoice_amount_usd,2) ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <label>Currency</label>
                    <span>{{ $this->expense->currencyName->code ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <label>GL Code Parent</label>
                    <span>{{ $this->expense->glParent->name ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <label>GL Code Child</label>
                    <span>{{ $this->expense->glChild->name ?? '' }}</span>
                </div>
                <div class="meta-item">
                    <label>GL Code Sub Child</label>
                    <span>{{ $this->expense->glSubChild->name ?? '' }}</span>
                </div>
            </div>
        </div>

        <!-- Expense Details -->
        <div class="section">
            <h2>Expense Payments</h2>
            <table>
                <thead>
                <tr>
                    <th>#</th>
                    <th>Payment Date</th>
                    <th>Payment Ref No</th>
                    <th>Payment Amount</th>
                    <th>Bank Code</th>
                    <th>Documents</th>
                </tr>
                </thead>
                <tbody>
                @foreach($this->expenseDetails as $detail)
                    <tr>
                        <td>1</td>
                        <td>{{ \Carbon\Carbon::parse($detail->payment_date)->format('d-m-Y') ?? '' }}</td>
                        <td>{{ $detail->payment_ref_no ?? '' }}</td>
                        <td>{{ number_format($detail->payment_amount,2) ?? '0.00' }}</td>
                        <td>{{ $detail->payment_bank_code ?? '' }}</td>
                        <td>
                        @php
                            $files = $detail->getMedia('ap_expense_payment');
                        @endphp

                            @if($files->count() > 0)
                                @foreach($files as $document)
                                    <a href="{{ $document->getUrl() }}" target="_blank" style="float:left; margin-right:6px;">
                                        <svg height="22px" width="22px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 309.267 309.267" fill="#ff4d4d">
                                            <path d="M38.658,0h164.23l87.049,86.711v203.227c0,10.679-8.659,19.329-19.329,19.329H38.658
                                    c-10.67,0-19.329-8.65-19.329-19.329V19.329C19.329,8.65,27.989,0,38.658,0z" />
                                            <path d="M289.658,86.981h-67.372c-10.67,0-19.329-8.659-19.329-19.329V0.193L289.658,86.981z" fill="#b32424"/>
                                            <path fill="#ffffff" d="M217.434,146.544c3.238,0,4.823-2.822,4.823-5.557c0-2.832-1.653-5.567-4.823-5.567h-18.44
                                    c-3.605,0-5.615,2.986-5.615,6.282v45.317c0,4.04,2.3,6.282,5.412,6.282c3.093,0,5.403-2.242,5.403-6.282v-12.438h11.153
                                    c3.46,0,5.19-2.832,5.19-5.644c0-2.754-1.73-5.49-5.19-5.49h-11.153v-16.903H217.434z M155.107,135.42h-13.492
                                    c-3.663,0-6.263,2.513-6.263,6.243v45.395c0,4.629,3.74,6.079,6.417,6.079h14.159c16.758,0,27.824-11.027,27.824-28.047
                                    C183.743,147.095,173.325,135.42,155.107,135.42z M106.33,135.42H92.964c-3.779,0-5.886,2.493-5.886,6.282v45.317
                                    c0,4.04,2.416,6.282,5.663,6.282s5.663-2.242,5.663-6.282v-13.231h8.379c10.341,0,18.875-7.326,18.875-19.107
                                    C125.659,143.152,117.425,135.42,106.33,135.42z" />
                                        </svg>
                                    </a>
                                @endforeach
                            @else
                        <span style="color:#777;">—</span>
                        @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            Outstanding: <strong>{{ number_format($this->expense->outstanding_amount,2) ?? '0.00' }}</strong>
        </div>

    </div>


</x-filament-panels::page>
