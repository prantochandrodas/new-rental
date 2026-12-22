<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Purchase MRR Print</title>

    <style>
        @page {
            size: A4;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
            color: #000 !important;
        }

        body {
            font-family: "Noto Sans Bengali", "SolaimanLipi", "Kalpurush", Arial, sans-serif;
            font-size: 13px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .page {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
        }

        /* ---------- Toolbar (print e dekha jabe na) ---------- */
        .toolbar {
            text-align: right;
            margin-bottom: 15px;
        }

        .toolbar button {
            padding: 6px 16px;
            border: 1px solid #000;
            background: #fff;
            color: #000;
            cursor: pointer;
            border-radius: 4px;
            font-size: 13px;
        }

        /* ---------- Header ---------- */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0 0 4px;
            font-size: 22px;
        }

        .header .sub {
            font-size: 13px;
        }

        .header .date {
            text-align: right;
            line-height: 1.6;
        }

        /* ---------- Info boxes ---------- */
        .info {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
        }

        .info-box {
            width: 50%;
            border: 1px solid #000;
            padding: 8px 12px;
            line-height: 1.7;
            background: #fff;
        }

        .info-box h4 {
            margin: 0 0 4px;
            padding-bottom: 4px;
            font-size: 14px;
            border-bottom: 1px dashed #000;
        }

        /* ---------- Items table ---------- */
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            background: #fff;
        }

        table.items th,
        table.items td {
            border: 1px solid #000;
            padding: 7px 8px;
            background: #fff;
        }

        table.items thead th {
            text-align: center;
            font-weight: bold;
        }

        table.items td.c {
            text-align: center;
        }

        table.items td.r,
        table.items th.r {
            text-align: right;
        }

        table.items tfoot td {
            font-weight: bold;
        }

        table.items tr {
            page-break-inside: avoid;
        }

        /* ---------- Signature ---------- */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 70px;
        }

        .sign {
            width: 28%;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 5px;
            font-size: 13px;
        }

        .footer-note {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            border-top: 1px solid #000;
            padding-top: 6px;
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

    <div class="page">

        <div class="toolbar no-print">
            <button onclick="window.print()">Print</button>
            <button onclick="window.location.href='/purchase-mrr/list'">Back</button>
        </div>

        {{-- Header --}}
        <div class="header">
            <div>
                <h2>{{ Session::get('company_name') }}</h2>
                <div class="sub">পণ্য গ্রহণ রশিদ (Purchase MRR)</div>
            </div>
            <div class="date">
                <strong>তারিখ:</strong>
                {{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}<br>
                <strong>রেফ. নং:</strong> {{ $data->qunick_no ?? '' }}
            </div>
        </div>

        {{-- Info --}}
        <div class="info">
            <div class="info-box">
                <h4>বিল তথ্য</h4>
                <div><strong>রেফ. নং:</strong> {{ $data->qunick_no ?? '' }}</div>
                <div><strong>ক্রয় আদেশ নং:</strong> {{ $data->purchaseOrder->qunick_no ?? '' }}</div>
                <div><strong>তারিখ:</strong> {{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}</div>
            </div>

            <div class="info-box">
                <h4>সরবরাহকারী তথ্য</h4>
                <div><strong>নাম:</strong> {{ $data->supplier->name ?? '' }}</div>
                <div><strong>ফোন:</strong> {{ $data->supplier->contact_number ?? '' }}</div>
                <div><strong>ইমেইল:</strong> {{ $data->supplier->email ?? '' }}</div>
                <div><strong>ঠিকানা:</strong> {{ $data->supplier->address ?? '' }}</div>
            </div>
        </div>

        {{-- Items --}}
        <table class="items">
            <thead>
                <tr>
                    <th style="width: 8%;">ক্র/নং</th>
                    <th style="width: 37%;">আইটেম নাম</th>
                    <th style="width: 15%;">পরিমাণ</th>
                    <th style="width: 20%;">মূল্য</th>
                    <th style="width: 20%;">মোট মূল্য</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->details as $item)
                    <tr>
                        <td class="c">{{ $loop->iteration }}</td>
                        <td>{{ $item->item->name ?? '' }}</td>
                        <td class="c">{{ $item->quantity ?? 0 }}</td>
                        <td class="r">{{ number_format($item->price ?? 0, 2) }}</td>
                        <td class="r">{{ number_format($item->total_price ?? 0, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="r">মোট</td>
                    <td class="c">{{ $data->details->sum('quantity') }}</td>
                    <td></td>
                    <td class="r">{{ number_format($data->details->sum('total_price'), 2) }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- Signature --}}
        <div class="signatures">
            <div class="sign">প্রস্তুতকারী</div>
            <div class="sign">গ্রহণকারী</div>
            <div class="sign">অনুমোদনকারী</div>
        </div>

        <div class="footer-note">
            এই বিল Invoice সিস্টেম দ্বারা প্রস্তুতকৃত
        </div>

    </div>

    <script>
        window.onload = function() {
            window.print();

            window.onafterprint = function() {
                window.location.href = '/purchase-mrr/list'; // original page
            };
        };
    </script>
</body>

</html>
