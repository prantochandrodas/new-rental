<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Money Receipt - {{ $payment->receipt_no }}</title>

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
            font-family: "Roboto", "Noto Sans Bengali", "SolaimanLipi", "Kalpurush", Arial, sans-serif;
            font-size: 15px;
            background: #fff;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .page {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px 40px;
        }

        .toolbar {
            text-align: right;
            margin-bottom: 10px;
        }

        .toolbar button {
            padding: 6px 16px;
            border: 1px solid #000;
            background: #fff;
            cursor: pointer;
            border-radius: 4px;
            font-size: 13px;
        }

        .print-time {
            text-align: right;
            font-size: 14px;
        }

        .company {
            text-align: center;
            margin-top: 25px;
        }

        .company h2 {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: bold;
        }

        .company .address {
            font-size: 15px;
        }

        .company .title {
            font-size: 14px;
            margin-top: 12px;
        }

        .voucher {
            margin-top: 25px;
            font-size: 16px;
        }

        .date {
            text-align: right;
            margin-top: 10px;
            font-size: 16px;
        }

        .ack {
            margin-top: 20px;
            font-size: 16px;
            line-height: 1.7;
        }

        .items {
            margin-top: 18px;
            font-size: 15px;
        }

        .items .line {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dotted #000;
        }

        .items .line.total {
            font-weight: bold;
            border-bottom: 1px solid #000;
        }

        .signs {
            display: flex;
            justify-content: space-between;
            margin-top: 90px;
            font-size: 16px;
            font-weight: bold;
        }

        .signs div {
            width: 30%;
            text-align: center;
        }

        .footer-note {
            text-align: center;
            margin-top: 50px;
            font-size: 14px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .page {
                max-width: 100%;
                padding: 0 10px;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        <div class="toolbar no-print">
            <button onclick="window.print()">Print</button>
            <button onclick="window.close()">Close</button>
        </div>

        <div class="print-time">{{ now()->format('d/m/y, h:i A') }}</div>

        {{-- Company --}}
        <div class="company">
            <h2>{{ Session::get('company_name') }}</h2>
            @if (Session::get('company_address'))
                <div class="address">{{ Session::get('company_address') }}</div>
            @endif
            {{-- <div class="title">Money receipt to customer</div> --}}
        </div>

        <div class="voucher">Receipt No: {{ $payment->receipt_no }}</div>

        <div class="date">{{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y') }}</div>

        {{-- Acknowledge --}}
        <div class="ack">
            এই মর্মে নিশ্চিত করা যাচ্ছে যে, গবাদি পশু বিক্রয়ের অগ্রিম হিসেবে
            <strong>{{ number_format($payment->amount, 2) }}/- টাকা</strong> গ্রহণ করা হয়েছে।
            @if (!empty($payment->customer->name))
                ধন্যবাদ <strong>{{ $payment->customer->name }}</strong>
                @if (!empty($payment->customer->number))
                    ({{ $payment->customer->number }})
                @endif
                কে।
            @endif
            ইনভয়েস নং: {{ $sale->qunick_no }}, পেমেন্ট মাধ্যম: {{ $payment->payment_type }}
            @if ($payment->bank_name)
                , ব্যাংক: {{ $payment->bank_name }}
                @if ($payment->account_no)
                    ({{ $payment->account_no }})
                @endif
            @endif
            @if ($payment->cheque_no)
                , চেক নং: {{ $payment->cheque_no }}
                @if ($payment->cheque_issue_date)
                    ({{ \Carbon\Carbon::parse($payment->cheque_issue_date)->format('d/m/Y') }})
                @endif
            @endif
            । বর্তমান বাকি <strong>{{ number_format($sale->total_amount - $payment->amount, 2) }}/- টাকা</strong>।
        </div>

        {{-- Cattel list + totals --}}
        <div class="items">
            @foreach ($sale->details as $d)
                <div class="line">
                    <span>
                        {{ $loop->iteration }}. {{ $d->cattel->code ?? '' }}
                        ({{ $d->cattel->color ?? '' }}, {{ $d->cattel->weight ?? '' }} কেজি)
                    </span>
                    <span>{{ number_format($d->price, 2) }}</span>
                </div>
            @endforeach

            <div class="line total">
                <span>মোট বিক্রয় মূল্য</span>
                <span>{{ number_format($sale->total_amount, 2) }}</span>
            </div>
            <div class="line total">
                <span>অগ্রিম গ্রহণ</span>
                <span>{{ number_format($payment->amount, 2) }}</span>
            </div>
            <div class="line total">
                <span>বাকি</span>
                <span>{{ number_format($sale->total_amount - $payment->amount, 2) }}</span>
            </div>
        </div>

        {{-- Signature --}}
        <div class="signs">
            <div>Customer</div>
            <div>Accountant</div>
            <div>Authority</div>
        </div>

        <div class="footer-note">This is a computer generated receipt</div>

    </div>

    <script>
        window.onload = function() {
            window.print();
        };

        // Print dialog close hole (print ba cancel dui khetre-i) redirect hobe
        window.onafterprint = function() {
            window.location.href = "{{ route('cattel-sale.index') }}";
        };
    </script>
</body>

</html>
