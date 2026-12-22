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
        window.close(); // Closes the current print window/tab
        history.back(); // Goes back without refreshing the page
    };
</script> --}}
<script>
    window.print();
    window.onafterprint = function() {
        window.close(); // Closes the window after printing
        window.location.href = document.referrer; // Redirects back to the previous page
    };
</script>
</head>

<body>

    <p style="text-align: end; font-size: 14px;">{{ \Carbon\Carbon::now()->format('j/n/y, g:i A') }}</p>

    <div class="container">
        <header>
            <h1>{{ $model->company ? $model->company->name : '' }}</h1>
            <p style="text-align: center; font-size: 14px;">Money receipt to customer</p>
        </header>



        <p style="margin:4px 0px">
            <img style="width: 150px" src="{{ generateBarcode($model->inv_no) }}" alt="Rent Barcode">
        <p style=" margin-top:0px; margin-bottom:5px;">Voucher No: {{ $model->inv_no }}</p>
        <p style="text-align: end">
            {{ \Carbon\Carbon::parse($model->payment_date)->format('d/m/Y') }}
        </p>
        <p>
            This is to acknowledge that a total amount of <strong>{{ number_format($model->amount, 0) }} TK
                ({{ convertNumberToWords($model->amount) }} only)</strong> has been received for the sale of milk
            @if ($model->adjust_amount != null && $model->adjust_amount > 0)
                and allowance for defective Milk <strong>{{ number_format($model->adjust_amount, 0) }} TK
                    ({{ convertNumberToWords($model->adjust_amount) }} Tk)</strong>
            @endif.Your
            current due amount is <strong>{{ number_format($model->customer?->due_amount, 0) }} TK
                ({{ convertNumberToWords($model->customer?->due_amount) }} only)</strong>
            Thank
            you for your purchase.
        </p>
        <div class="signature">
            <p>Manager</p>
            <p>Accountant</p>
            <p>Buyer</p>
        </div>
    </div>
    <p style="text-align: center; font-size: 14px;">This is a computer generated bill</p>

    <div class="container">
        <header>
            <h1>{{ $model->company ? $model->company->name : '' }}</h1>
            <p style="text-align: center; font-size: 14px;">Money receipt to customer</p>
        </header>



        <p style="margin:4px 0px">
            <img style="width: 150px" src="{{ generateBarcode($model->inv_no) }}" alt="Rent Barcode">
        <p style=" margin-top:0px; margin-bottom:5px;">Voucher No: {{ $model->inv_no }}</p>
        <p style="text-align: end">
            {{ \Carbon\Carbon::parse($model->payment_date)->format('d/m/Y') }}
        </p>
        <p>
            This is to acknowledge that a total amount of <strong>{{ number_format($model->amount, 0) }} TK
                ({{ convertNumberToWords($model->amount) }} only)</strong> has been received for the sale of milk
            @if ($model->adjust_amount != null && $model->adjust_amount > 0)
                and allowance for defective Milk <strong>{{ number_format($model->adjust_amount, 0) }} TK
                    ({{ convertNumberToWords($model->adjust_amount) }} Tk)</strong>
            @endif.Your
            current due amount is <strong>{{ number_format($model->customer?->due_amount, 0) }} TK
                ({{ convertNumberToWords($model->customer?->due_amount) }} only)</strong>
            Thank
            you for your purchase.
        </p>
        <div class="signature">
            <p>Manager</p>
            <p>Accountant</p>
            <p>Buyer</p>
        </div>
    </div>
    <p style="text-align: center; font-size: 14px;">This is a computer generated bill</p>

</body>

</html>
