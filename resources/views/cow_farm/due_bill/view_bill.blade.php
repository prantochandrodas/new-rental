<title>Money Receipt</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Roboto', sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8f9fa;
        color: #333;
        line-height: 1.6;
    }

    .container {
        width: 95%;
        max-width: 850px;
        margin: 30px auto;
        background: #fff;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        padding: 30px;
    }

    header {
        text-align: center;
        margin-bottom: 25px;
    }

    header h1 {
        font-size: 26px;
        font-weight: 700;
        margin: 0;
    }

    .receipt-title {
        text-align: center;
        font-size: 16px;
        font-weight: 500;
        color: #444;
        margin-top: 0;
        margin-bottom: 20px;
    }

    .row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 15px;
    }

    .row div {
        width: 48%;
    }

    .row div p {
        margin: 8px 0;
        font-size: 14px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th,
    td {
        border: 1px solid #ddd;
        text-align: left;
        padding: 12px;
        font-size: 14px;
    }

    th {
        background-color: #f1f1f1;
        font-weight: 500;
    }

    .signature {
        display: flex;
        justify-content: space-between;
        margin-top: 50px;
    }

    .signature p {
        font-size: 14px;
        text-align: center;
        width: 30%;
        font-weight: bold;
        color: #000;
    }

    @media print {
        body {
            background: #fff;
            color: #000;
        }

        .container {
            box-shadow: none;
            border-radius: 0;
        }
    }

    /* .text-center {
        text-align: center;
    } */

    p {
        margin: 15px 0;
    }
</style>
</head>

<body>
    <div id="printSection" class="container">
        @if ($report !== null)
            <div class="text-center" style="margin-bottom: 30px;">
                <div>
                    <h2 style="font-size: 24px; font-weight: bold; margin: 10px 0;">{{ $company_name }}</h2>
                    <h5 style="font-size: 20px; font-weight: bold; margin: 10px 0;">বকেয়া বিল</h5>
                    <h6 style="font-size: 16px; color: #7f8c8d; margin: 5px 0;">
                        {{ date('d/m/Y', strtotime($start_date ?? '')) }} -
                        {{ date('d/m/Y', strtotime($end_date ?? '')) }}
                    </h6>
                </div>
            </div>

            <div class="text-center" style="font-size: 15px; margin-bottom: 20px;">
                <p><strong>প্রিয় {{ $report->name }},</strong></p>
                <p>আপনার ক্রয় সংক্রান্ত বিবরণ নিম্নরূপ:</p>
                <p style="margin-top: 20px;">
                    মোট সরবরাহকৃত দুধ: {{ $report->total_quantity }} লিটার।
                    আপনার পূর্বের বকেয়া সহ সর্বমোট পরিশোধযোগ্য পরিমাণ: {{ $report->total_due }} টাকা
                    অনুগ্রহ করে নির্ধারিত সময়ের মধ্যে আপনার বকেয়া পরিশোধ করুন।
                </p>
            </div>

            <div class="text-center" style="margin-top: 30px;">
                <strong>ধন্যবাদ,</strong><br>
                <strong style="font-size: 20px; color: #2c3e50;">{{ $company_name }}</strong>
            </div>
        @endif
    </div>
</body>

</html>
