<title>
    Money Receipt</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Roboto', sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8f9fa;
        color: #333;
    }

    .container {
        width: 90%;
        max-width: 800px;
        margin: 20px auto;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 20px;
    }

    header {
        text-align: center;
        margin-bottom: 10px;
    }

    header h1 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    .receipt-title {
        text-align: center;
        font-size: 15px;
        font-weight: 500;
        color: #444;
        margin-top: 0px;
        margin-bottom: 5px;

    }

    .row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .row div {
        width: 48%;
    }

    .row div p {
        margin: 5px 0;
        font-size: 14px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th,
    td {
        border: 1px solid #ddd;
        text-align: left;
        padding: 10px;
        font-size: 14px;
    }

    th {
        background-color: #f1f1f1;
        font-weight: 500;
    }

    .signature {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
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
</style>
{{-- <script>
    window.print();
    window.onafterprint = function() {
        window.close(); // Closes the window after printing
        window.location.href = document.referrer; // Redirects back to the previous page
    };
</script> --}}
<script>
    window.print();
    window.onafterprint = function() {
        window.close(); // Closes the current print window/tab
        history.back(); // Goes back without refreshing the page
    };
</script>
</head>

<body>
    <div id="printSection">

        @if ($report !== null)
            <div class="text-center" style="margin-bottom: 20px;">
                <div>
                    <h2 style="font-size: 24px; font-weight: bold; text-align:center; margin:5px 0px">{{ $company_name }}
                    </h2>
                    <h5 style="font-size: 20px; font-weight: bold; text-align:center; margin:5px 0px">বকেয়া বিল</h5>
                    <h6 style="font-size: 16px; color: #7f8c8d; text-align:center; margin:5px 0px">
                        {{ date('d/m/Y', strtotime($start_date ?? '')) }} -
                        {{ date('d/m/Y', strtotime($end_date ?? '')) }}
                    </h6>
                </div>
            </div>



            <div class="text-center" style="margin-top: 10px; font-size: 15px;">
                <p><strong>প্রিয় {{ $report->name }},</strong></p>
                <p>আপনার ক্রয় সংক্রান্ত বিবরণ নিম্নরূপ:</p>
                <p style="margin-top: 20px;  font-size: 15px;">
                    মোট সরবরাহকৃত দুধ: {{ $report->total_quantity }} লিটার।
                    আপনার পূর্বের বকেয়া সহ সর্বমোট পরিশোধযোগ্য পরিমাণ: {{ $report->total_due }} টাকা
                    অনুগ্রহ করে নির্ধারিত সময়ের মধ্যে আপনার বকেয়া পরিশোধ করুন।
                </p>
            </div>

            <div class="text-center" style="margin-top: 10px;">
                <strong>ধন্যবাদ,</strong><br>
                <strong style="font-size: 20px; color: #2c3e50;">{{ $company_name }}</strong>
            </div>
        @endif
    </div>


</body>

</html>
