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
<script>
    window.print();
    window.onafterprint = function() {
        setTimeout(function() {
            window.location.href = "{{ route('rental-payment-details') }}";
        }, 1000); // Redirect after 1 second
    };
</script>
</head>

<body>

    <p style="text-align: end; font-size: 14px;">{{ \Carbon\Carbon::now()->format('j/n/y, g:i A') }}</p>

    <div class="container">
        <header>
            <h1>{{ $model->unit ? $model->unit->property->name : 'Property Name' }}</h1>
            <p style="margin: 5px 0px">{{ $model->unit ? $model->unit->property->address : 'Property Address' }}</p>
            <p style="text-align: center; font-size: 14px;">Money receipt to owner</p>
        </header>



        <p style="margin:4px 0px">
            <img style="width: 150px" src="{{ generateBarcode($model->receipt_no) }}" alt="Rent Barcode">
        <p style=" margin-top:0px; margin-bottom:5px;">Voucher No: {{ $model->receipt_no }}</p>
        <p style="text-align: end">
            {{ \Carbon\Carbon::parse($model->date)->format('d/m/Y') }}
        </p>
        <p>This is to acknowledge that
            @php
                $total = 0;
            @endphp
            @php
                $count = count($model->details);
                $index = 0;
            @endphp


            @if ($model->amount > 0 && $model->advance_deduction == 0)
                total bill <strong> received taka {{ number_format($model->amount, 0) }}/- TK
                    ({{ convertNumberToWords($model->amount) }} only).
                </strong> Thanks to {{ $model->renter?->name }}
                ({{ $model->unit?->floor->floor_name }}, {{ $model->unit?->unit_name }},
                {{ $model->unit?->property->name }})
                . Current due is taka

                @php
                    $totalDue = $model->renter->rentalBills->sum('due_amount');
                @endphp
                {{ number_format($totalDue, 0) }}/- Tk.
            @elseif($model->advance_deduction > 0 && $model->amount == 0)
                an advance amount of <strong> {{ number_format($model->advance_deduction, 0) }} Tk has been deducted
                </strong> for
                the rent bill
                <strong>at
                    {{ \Carbon\Carbon::parse($model->date)->format('d/m/Y') }}
                </strong> with thanks from {{ $model->renter?->name }}
                ({{ $model->unit?->floor->floor_name }}, {{ $model->unit?->unit_name }},
                {{ $model->unit?->property->name }})
                .The current Due Amount is

                @php
                    $totalDue = $model->renter->rentalBills->sum('due_amount');
                @endphp
                {{ number_format($totalDue, 0) }} Tk.
            @elseif($model->advance_deduction > 0 && $model->amount > 0)
                total bill <strong> received taka {{ number_format($model->amount, 0) }}/- TK
                    ({{ convertNumberToWords($model->amount) }} only).
                </strong> an advance amount of <strong> {{ number_format($model->advance_deduction, 0) }} Tk has been
                    deducted </strong>
                for
                the rent bill. Thanks to {{ $model->renter?->name }}
                ({{ $model->unit?->floor->floor_name }}, {{ $model->unit?->unit_name }},
                {{ $model->unit?->property->name }})
                . Current due is taka

                @php
                    $totalDue = $model->renter->rentalBills->sum('due_amount');
                @endphp
                {{ number_format($totalDue, 0) }}/- Tk.
            @endif
        </p>

        {{-- <p>We appreciate your prompt action in settling the outstanding amount. If you require any
            additional information or have further questions, please do not hesitate to contact us. Thanks!
            Manager </p> --}}

        <div class="signature">
            <p>Manager</p>
            <p>Treasurer</p>
            <p>Secretary</p>
            <p>President</p>
        </div>
    </div>
    <p style="text-align: center; font-size: 14px;">This is a computer generated bill</p>

    <p style="text-align: end; font-size: 14px;">{{ \Carbon\Carbon::now()->format('j/n/y, g:i A') }}</p>
    <div class="container">
        <header>
            <h1>{{ $model->unit ? $model->unit->property->name : 'Property Name' }}</h1>
            <p style="margin: 5px 0px">{{ $model->unit ? $model->unit->property->address : 'Property Address' }}</p>
            <p style="text-align: center; font-size: 14px;">Money receipt to renter</p>
        </header>



        <p style="margin:4px 0px">
            <img style="width: 150px" src="{{ generateBarcode($model->receipt_no) }}" alt="Rent Barcode">
        <p style=" margin-top:0px; margin-bottom:5px;">Voucher No: {{ $model->receipt_no }}</p>
        <p style="text-align: end">
            {{ \Carbon\Carbon::parse($model->date)->format('d/m/Y') }}
        </p>
        <p>This is to acknowledge that
            @php
                $total = 0;
            @endphp
            @php
                $count = count($model->details);
                $index = 0;
            @endphp


            @if ($model->amount > 0 && $model->advance_deduction == 0)
                total bill <strong> received taka {{ number_format($model->amount, 0) }}/- TK
                    ({{ convertNumberToWords($model->amount) }} only).
                </strong> Thanks to {{ $model->renter?->name }}
                ({{ $model->unit?->floor->floor_name }}, {{ $model->unit?->unit_name }},
                {{ $model->unit?->property->name }})
                . Current due is taka

                @php
                    $totalDue = $model->renter->rentalBills->sum('due_amount');
                @endphp
                {{ number_format($totalDue, 0) }}/- Tk.
            @elseif($model->advance_deduction > 0 && $model->amount == 0)
                an advance amount of {{ number_format($model->advance_deduction, 0) }} Tk has been deducted for
                the rent bill
                <strong>at
                    {{ \Carbon\Carbon::parse($model->date)->format('d/m/Y') }}
                </strong> with thanks from {{ $model->renter?->name }}
                ({{ $model->unit?->floor->floor_name }}, {{ $model->unit?->unit_name }},
                {{ $model->unit?->property->name }})
                .The current Due Amount is

                @php
                    $totalDue = $model->renter->rentalBills->sum('due_amount');
                @endphp
                {{ number_format($totalDue, 0) }} Tk.
            @elseif($model->advance_deduction > 0 && $model->amount > 0)
                total bill <strong> received taka {{ number_format($model->amount, 0) }}/- TK
                    ({{ convertNumberToWords($model->amount) }} only).
                </strong> an advance amount of {{ number_format($model->advance_deduction, 0) }} Tk has been deducted
                for
                the rent bill. Thanks to {{ $model->renter?->name }}
                ({{ $model->unit?->floor->floor_name }}, {{ $model->unit?->unit_name }},
                {{ $model->unit?->property->name }})
                . Current due is taka

                @php
                    $totalDue = $model->renter->rentalBills->sum('due_amount');
                @endphp
                {{ number_format($totalDue, 0) }}/- Tk.
            @endif
        </p>


        {{-- <p>We appreciate your prompt action in settling the outstanding amount. If you require any
            additional information or have further questions, please do not hesitate to contact us. Thanks!
            Manager </p> --}}

        <div class="signature">
            <p>Manager</p>
            <p>Treasurer</p>
            <p>Secretary</p>
            <p>President</p>
        </div>
    </div>
    <div>
        <p style="text-align: center; font-size: 14px;">This is a computer generated bill</p>
    </div>

</body>

</html>
