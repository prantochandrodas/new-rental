<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>Payment Receipt - {{ $payment->receipt_no }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        .box {
            max-width: 700px;
            margin: auto;
            border: 1px solid #333;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin: 0 0 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }

        .info p {
            margin: 4px 0;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>পেমেন্ট রিসিট</h2>
        <div class="info">
            <p><strong>রিসিট নং:</strong> {{ $payment->receipt_no }}</p>
            <p><strong>তারিখ:</strong> {{ \Carbon\Carbon::parse($payment->date)->format('d M Y') }}</p>
            <p><strong>কাস্টমার:</strong> {{ $payment->customer?->name }}</p>
            <p><strong>পেমেন্ট মাধ্যম:</strong> {{ $payment->payment_type }}</p>
            @if ($payment->fund_id == 1)
                <p><strong>ব্যাংক:</strong> {{ $payment->bank_name }} | <strong>অ্যাকাউন্ট:</strong>
                    {{ $payment->account_no }}</p>
                <p><strong>চেক নম্বর:</strong> {{ $payment->cheque_no }}</p>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>ক্র/নং</th>
                    <th>বিক্রয় নম্বর</th>
                    <th>পরিশোধ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payment->details as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->sale?->qunick_no }}</td>
                        <td>{{ number_format($d->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2">মোট</th>
                    <th>{{ number_format($payment->amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>

        <button class="no-print" onclick="window.print()" style="margin-top:20px;">Print</button>
    </div>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>

</html>
