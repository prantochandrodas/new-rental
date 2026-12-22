<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sale Invoice - {{ $sale->qunick_no }}</title>

    <style>
        @page {
            size: A4;
            margin: 8mm;
        }

        * {
            box-sizing: border-box;
            color: #000 !important;
        }

        body {
            font-family: "Roboto", "Noto Sans Bengali", "SolaimanLipi", "Kalpurush", Arial, sans-serif;
            font-size: 14px;
            background: #fff;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .page {
            max-width: 800px;
            margin: 0 auto;
            padding: 6px 12px;
        }

        .toolbar {
            text-align: right;
            margin-bottom: 6px;
        }

        .toolbar button {
            padding: 4px 14px;
            border: 1px solid #000;
            background: #fff;
            cursor: pointer;
            border-radius: 4px;
            font-size: 13px;
        }

        /* ---------- Header ---------- */
        .company {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
        }

        .company h2 {
            margin: 0 0 2px;
            font-size: 26px;
            font-weight: bold;
        }

        .company .address {
            font-size: 14px;
        }

        .doc-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 8px 0 2px;
        }

        .doc-sub {
            text-align: center;
            font-size: 13px;
            margin-bottom: 8px;
        }

        /* ---------- Info boxes ---------- */
        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .boxes {
            display: flex;
            gap: 8px;
        }

        .box {
            flex: 1;
            border: 1px solid #000;
            border-radius: 4px;
            padding: 5px 8px;
        }

        .box h4 {
            margin: 0 0 4px;
            padding-bottom: 3px;
            font-size: 14px;
            border-bottom: 1px solid #000;
        }

        .box .row {
            display: flex;
            padding: 1px 0;
            line-height: 1.4;
        }

        .box .row .k {
            width: 38%;
            font-weight: bold;
        }

        .box .row .v {
            width: 62%;
        }

        /* ---------- Table ---------- */
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.items th,
        table.items td {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: left;
        }

        table.items th {
            font-weight: bold;
            background: #f2f2f2;
        }

        table.items .num {
            text-align: right;
            white-space: nowrap;
        }

        table.items .center {
            text-align: center;
        }

        table.items tfoot td {
            font-weight: bold;
        }

        /* ---------- Ack / signs ---------- */
        .ack {
            margin-top: 12px;
            line-height: 1.6;
            font-size: 14px;
        }

        .signs {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            font-size: 14px;
            font-weight: bold;
        }

        .signs div {
            width: 30%;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 4px;
        }

        .footer-note {
            text-align: center;
            margin-top: 16px;
            font-size: 12px;
        }

        .stamp {
            display: inline-block;
            border: 1px solid #000;
            border-radius: 4px;
            padding: 1px 8px;
            font-size: 12px;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .page {
                max-width: 100%;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    @php
        $statusText = [1 => 'Pending', 2 => 'Confirmed', 3 => 'Rejected'][$sale->status] ?? '';
    @endphp

    <div class="page">

        <div class="toolbar no-print">
            <button onclick="window.print()">Print</button>
            <button onclick="window.location.href='{{ route('cattel-sale.index') }}'">Back</button>
        </div>

        {{-- Company --}}
        <div class="company">
            <h2>{{ Session::get('company_name') }}</h2>
            @if (Session::get('company_address'))
                <div class="address">{{ Session::get('company_address') }}</div>
            @endif
        </div>

        <div class="doc-title">বিক্রয় ইনভয়েস (গ্রাহক কপি)</div>
        <div class="doc-sub">
            অবস্থা: <span class="stamp">{{ $statusText }}</span>
        </div>

        <div class="meta-row">
            <div><strong>ইনভয়েস নং:</strong> {{ $sale->qunick_no }}</div>
            <div><strong>তারিখ:</strong> {{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</div>
        </div>

        {{-- Customer + Summary --}}
        <div class="boxes">
            <div class="box">
                <h4>গ্রাহকের তথ্য</h4>
                <div class="row"><span class="k">নাম</span><span
                        class="v">{{ $sale->customer->name ?? 'N/A' }}</span></div>
                <div class="row"><span class="k">ফোন</span><span
                        class="v">{{ $sale->customer->number ?? 'N/A' }}</span></div>
                <div class="row"><span class="k">ঠিকানা</span><span
                        class="v">{{ $sale->customer->address ?? 'N/A' }}</span></div>
            </div>

            <div class="box">
                <h4>বিক্রয় তথ্য</h4>
                <div class="row"><span class="k">মোট পশু</span><span class="v">{{ $sale->total_quantity }}
                        টি</span></div>
                <div class="row"><span class="k">মোট মূল্য</span><span
                        class="v">{{ number_format($sale->total_amount, 2) }}</span></div>
                <div class="row"><span class="k">পরিশোধিত</span><span
                        class="v">{{ number_format($sale->paid_amount, 2) }}</span></div>
                <div class="row"><span class="k">বাকি</span><span
                        class="v">{{ number_format($sale->due_amount, 2) }}</span></div>
            </div>
        </div>

        {{-- Cattel list --}}
        <table class="items">
            <thead>
                <tr>
                    <th class="center" style="width:7%">ক্র/নং</th>
                    <th>গবাদি পশু</th>
                    <th>রং</th>
                    <th class="num">ওজন (কেজি)</th>
                    <th class="num">বিক্রয় মূল্য</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->details as $d)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td>{{ $d->cattel->code ?? '' }}</td>
                        <td>{{ $d->cattel->color ?? '' }}</td>
                        <td class="num">{{ $d->cattel->weight ?? '' }}</td>
                        <td class="num">{{ number_format($d->price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="num">মোট বিক্রয় মূল্য</td>
                    <td class="num">{{ number_format($sale->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="num">অগ্রিম / পরিশোধিত</td>
                    <td class="num">{{ number_format($sale->paid_amount, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="num">বাকি</td>
                    <td class="num">{{ number_format($sale->due_amount, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="ack">
            এই মর্মে নিশ্চিত করা যাচ্ছে যে,
            <strong>{{ $sale->customer->name ?? '' }}</strong> এর নিকট
            {{ $sale->total_quantity }} টি গবাদি পশু মোট
            <strong>{{ number_format($sale->total_amount, 2) }}/- টাকা</strong> মূল্যে বিক্রয় করা হয়েছে।
            এর মধ্যে <strong>{{ number_format($sale->paid_amount, 2) }}/- টাকা</strong> গ্রহণ করা হয়েছে এবং
            বর্তমান বাকি <strong>{{ number_format($sale->due_amount, 2) }}/- টাকা</strong>।
        </div>

        <div class="signs">
            <div>গ্রাহকের স্বাক্ষর</div>
            <div>হিসাবরক্ষক</div>
            <div>কর্তৃপক্ষ</div>
        </div>

        <div class="footer-note">এই ইনভয়েস সিস্টেম দ্বারা প্রস্তুতকৃত</div>

    </div>

    <script>
        window.onload = function() {
            window.print();
        };

        window.onafterprint = function() {
            window.close();
            setTimeout(function() {
                window.location.href = "{{ route('cattel-sale.index') }}";
            }, 300);
        };
    </script>
</body>

</html>
