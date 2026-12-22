@php
    // Company info: same logic as the credit voucher (other_company_id first, then company_id)
    $companyId = $payment->other_company_id ?? ($payment->company_id ?? null);
    $company = $companyId ? \App\Models\Company::find($companyId) : \App\Models\Company::first();

    $supplierName = $payment->supplier?->name ?? ($payment->details->first()?->mrr?->supplier?->name ?? '');

    $statusText = match ((int) $payment->status) {
        1 => 'Approved',
        2 => 'Rejected',
        default => 'Pending',
    };

    $hasBank = $payment->bank_id || $payment->account_id || $payment->check_no;
    $dateText = $payment->date ? \Carbon\Carbon::parse($payment->date)->format('d/m/Y') : '';
    $accountNo = $payment->account?->account_no ?? ($payment->account?->account_number ?? '');

    $hasDetails = $payment->details->count() > 0;
    $totalMrr = $payment->details->sum(fn($d) => $d->mrr?->total_amount ?? 0);
    $totalPaid = $hasDetails ? $payment->details->sum('amount') : $payment->amount;
    $totalDue = $payment->details->sum(fn($d) => $d->mrr?->due_amount ?? 0);

    // Amount in words (uses the project's existing helper if available)
    $amountInWords = function_exists('getBangladeshCurrency') ? getBangladeshCurrency($payment->amount) : null;

@endphp
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>Payment Voucher - {{ $payment->qunick_no }}</title>
    <style>
        @page {
            size: A4;
            margin: 10mm 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, "Noto Sans Bengali", sans-serif;
            font-size: 12px;
            color: #111;
            margin: 0;
        }

        .voucher {
            position: relative;
            padding: 6px 0 0;
            margin-bottom: 8mm;
            page-break-inside: avoid;
        }

        .head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-top: 0;
        }

        .head-side {
            width: 190px;
        }

        .company {
            flex: 1;
            text-align: center;
        }

        .company h1 {
            margin: 0 0 4px;
            font-size: 34px;
            font-weight: 400;
            letter-spacing: .5px;
        }

        .company p {
            margin: 0;
            font-size: 11.5px;
            line-height: 1.45;
            color: #333;
        }

        .meta {
            text-align: center;
        }

        .meta .small {
            font-size: 11.5px;
            margin-bottom: 3px;
        }

        .pill {
            border: 1.5px solid #111;
            border-radius: 7px;
            padding: 5px 8px;
            font-weight: 700;
            font-size: 12.5px;
            margin-bottom: 6px;
        }

        .meta .date {
            text-align: right;
            font-weight: 700;
            font-size: 11.5px;
            margin-top: 4px;
        }

        .field {
            display: flex;
            align-items: baseline;
            margin-top: 12px;
        }

        .field b {
            white-space: nowrap;
            margin-right: 10px;
        }

        .field span {
            flex: 1;
            border-bottom: 1.5px dotted #111;
            padding: 0 4px 2px;
        }

        table.vt {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            border: 1.5px solid #111;
        }

        .vt th,
        .vt td {
            border: 1px solid #111;
            padding: 6px 8px;
        }

        .vt thead th {
            font-weight: 700;
            text-align: center;
            font-size: 11.5px;
        }

        .vt td.c {
            text-align: center;
        }

        .vt td.n {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .vt .info td {
            border-top: 1.5px solid #111;
        }

        .vt .total td {
            font-weight: 700;
            font-size: 13px;
            border-top: 1.5px solid #111;
        }

        .vt .words td {
            font-size: 11.5px;
        }

        .vt .empty {
            text-align: center;
            padding: 16px;
        }

        .status {
            margin-top: 8px;
            font-size: 10.5px;
            color: #555;
        }

        .sign {
            display: flex;
            justify-content: space-between;
            margin-top: 38px;
            padding: 0 10px;
        }

        .sign div {
            min-width: 100px;
            text-align: center;
            border-top: 1px solid #111;
            padding-top: 4px;
            font-size: 11.5px;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
    <script>
        window.print();
        window.onafterprint = function() {
            window.close();
        };
    </script>
</head>

<body>
    <div class="voucher">
        <div class="head">
            <div class="head-side"></div>

            <div class="company">
                <h1>{{ $company?->name }}</h1>
                <p>
                    {{ $company?->address }}<br>
                    E-Mail: {{ $company?->email }}, Phone: {{ $company?->phone }}
                </p>
            </div>

            <div class="head-side meta">
                <div class="small">Voucher No.:</div>
                <div class="pill">{{ $payment->qunick_no }}</div>
                <div class="pill">Payment Voucher</div>
                <div class="date">Date: {{ $dateText }}</div>
            </div>
        </div>

        <div class="field"><b>Paid To (Supplier):</b><span>{{ $supplierName }}</span></div>
        <div class="field"><b>Payment Fund:</b><span>{{ $payment->fund?->name ?? '' }}</span></div>

        <table class="vt">
            <thead>
                <tr>
                    <th style="width:6%">SL</th>
                    <th>Bill No</th>
                    <th>PO No</th>
                    <th>Bill Date</th>
                    <th>Bill Total (BDT)</th>
                    <th>Paid Now (BDT)</th>
                    <th>Current Due (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payment->details as $detail)
                    @php $mrr = $detail->mrr; @endphp
                    <tr>
                        <td class="c">{{ $loop->iteration }}</td>
                        <td class="c">{{ $mrr?->qunick_no ?? '' }}</td>
                        <td class="c">{{ $mrr?->purchaseOrder?->qunick_no ?? '' }}</td>
                        <td class="c">
                            {{ $mrr?->date ? \Carbon\Carbon::parse($mrr->date)->format('d/m/Y') : '' }}</td>
                        <td class="n">{{ number_format((float) ($mrr?->total_amount ?? 0), 2) }}</td>
                        <td class="n"><b>{{ number_format((float) $detail->amount, 2) }}</b></td>
                        <td class="n">{{ number_format((float) ($mrr?->due_amount ?? 0), 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">No MRR linked</td>
                    </tr>
                @endforelse
            </tbody>

            @if ($hasBank)
                <tbody class="info">
                    <tr>
                        <td colspan="3"><b>Bank:</b> {{ $payment->bank?->name ?? 'N/A' }}</td>
                        <td colspan="2"><b>Accounts no:</b> {{ $accountNo ?: 'N/A' }}</td>
                        <td colspan="2"><b>Cheque No:</b> {{ $payment->check_no ?: 'N/A' }}</td>
                    </tr>
                </tbody>
            @endif

            <tfoot>
                @if ($amountInWords)
                    <tr class="words">
                        <td colspan="7"><b>In Words:</b> {{ $amountInWords }} Only</td>
                    </tr>
                @endif
                <tr class="total">
                    <td colspan="4" class="n">Total:</td>
                    <td class="n">{{ $hasDetails ? number_format((float) $totalMrr, 2) : '' }}</td>
                    <td class="n">{{ number_format((float) $totalPaid, 2) }}</td>
                    <td class="n">{{ $hasDetails ? number_format((float) $totalDue, 2) : '' }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="status">Status: {{ $statusText }}</div>

        <div class="sign">
            <div>Prepared by</div>
            <div>Accountant</div>
            <div>Checked by</div>
            <div>Approved by</div>
            <div>Received by</div>
        </div>
    </div>
</body>

</html>
