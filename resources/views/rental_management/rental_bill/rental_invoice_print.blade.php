<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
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

        header p {
            font-size: 14px;
            color: #666;
        }

        .invoice-title {
            text-align: center;
            margin-top: 0px !important;
            font-size: 15px;
            font-weight: 500;
            color: #444;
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
            padding: 6px 8px;
            /* Reduced padding */
            font-size: 13px;
            /* Reduced font size */
        }

        th {
            background-color: #f1f1f1;
            font-weight: 500;
        }

        tfoot {
            font-weight: 700;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .signature p {
            font-size: 14px;
            text-align: center;
            border-top: 1px solid #ddd;
            width: 30%;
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
                window.location.href = "{{ route('rental_bill_list') }}";
            }, 1000); // Redirect after 1 second
        };
    </script>
    {{-- <script>
        window.print();
        window.onafterprint = function() {
            window.close();
        };
    </script> --}}
</head>

<body>
    <div class="container" style="margin-top: 5px; padding-top:5px">
        <!-- Header Section -->
        <header>
            <h1 style="margin: 0!important; padding:0px!important;">
                {{ $model->property ? $model->property->name : 'Property Name' }}</h1>
            <p style="margin:5px 0px!important; padding:0px!important;">
                {{ $model->property ? $model->property->address : 'Property Address' }}</p>
        </header>

        <!-- Invoice Title -->
        <p style="margin: 0!important; padding:0px!important;" class="invoice-title">Month of Billing Statement -
            {{ \Carbon\Carbon::createFromFormat('Y-m', $model->month)->format('F Y') }}</p>

        <!-- Invoice To Section -->
        <div style="display: flex; justify-content: space-between;">
            <div>
                <p style="margin:4px 0px">
                    <img style="width: 150px" src="{{ generateBarcode($model->invoice_no) }}" alt="Rent Barcode">
                <p style="margin:5px 0px"><strong>INVOICE NO:</strong></p>

                <p style="margin:0px 0px"><strong>{{ $model->invoice_no }}</strong></p>
                </p>
            </div>
            <div>
                <p style="margin:5px 0px">{{ $model->renter->name }}</p>
                <p style="margin:5px 0px">{{ $model->floor?->floor_name }} : {{ $model->unit?->unit_name }}</p>
                <p style="margin:5px 0px">{{ $model->renter->phone }}</p>
            </div>
        </div>

        <!-- Table Section -->
        {{-- <table>
            <thead>
                <tr>
                    <th style="width: 70%;">
                        <p style="font-size: 18px; margin:5px 0px;">Description</p>
                    </th>
                    @if ($model->type == 'Electricity Bill')
                        <th>Meter No.</th>
                    @endif
                    <th>Amount (Tk)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $grandTotal = 0;

                @endphp
                @if ($previousDue->isNotEmpty())
                    @foreach ($previousDue as $item)
                        @php
                            $grandTotal += $item->due_amount;
                        @endphp
                        @if ($item->due_amount > 0)
                            <tr>
                                <td> {{ \Carbon\Carbon::createFromFormat('Y-m', $item->month)->format('F Y') }} Due
                                    Rent</td>
                                <td>{{ number_format($item->due_amount, 2) }}</td>
                            </tr>
                        @endif
                    @endforeach
                @endif

                @if ($model->rent_amount > 0)
                    <tr>
                        <td>Monthly Rent</td>
                        <td>{{ number_format($model->rent_amount, 2) }}</td>
                    </tr>
                @endif
                @if ($model->electricity_bill > 0)
                    <tr>
                        <td>Electricity Bill</td>
                        <td>{{ number_format($model->electricity_bill, 2) }}</td>
                    </tr>
                @endif
                @if ($model->gas_bill > 0)
                    <tr>
                        <td>Gas Bill</td>
                        <td>{{ number_format($model->gas_bill, 2) }}</td>
                    </tr>
                @endif
                @if ($model->water_bill > 0)
                    <tr>
                        <td>Water Bill</td>
                        <td>{{ number_format($model->water_bill, 2) }}</td>
                    </tr>
                @endif
                @if ($model->garbage_bill > 0)
                    <tr>
                        <td>Trash Bill</td>
                        <td>{{ number_format($model->garbage_bill, 2) }}</td>
                    </tr>
                @endif
                @if ($model->security_bill > 0)
                    <tr>
                        <td>Security Bill</td>
                        <td>{{ number_format($model->security_bill, 2) }}</td>
                    </tr>
                @endif
                @if ($model->service_charge > 0)
                    <tr>
                        <td>Service Charge</td>
                        <td>{{ number_format($model->service_charge, 2) }}</td>
                    </tr>
                @endif
            </tbody>
            @php
                $finalTotal = $grandTotal + $model->total_amount;
            @endphp
            <tfoot>
                <tr>
                    <td><strong style="font-size: 18px;">Total</strong></td>
                    <td style="font-size: 18px;">{{ number_format($finalTotal, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: right;">
                        <strong>({{ convertNumberToWords($finalTotal) }} Taka Only)</strong>
                    </td>
                </tr>
            </tfoot>
        </table> --}}
        <!-- Table Section -->
        <table>
            <thead>
                <tr>
                    <th style="width: 70%;">
                        <p style="font-size: 18px; margin:5px 0px;">Description</p>
                    </th>
                    <th>Amount (Tk)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $grandTotal = 0;
                @endphp

                @if ($previousDue->isNotEmpty())
                    @foreach ($previousDue as $item)
                        @php
                            $grandTotal += $item->due_amount;
                        @endphp
                        @if ($item->due_amount > 0)
                            <tr>
                                <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $item->month)->format('F Y') }} Due Rent
                                </td>
                                <td>{{ number_format($item->due_amount, 2) }}</td>
                            </tr>
                        @endif
                    @endforeach
                @endif

                @if ($model->rent_amount > 0)
                    <tr>
                        <td>Monthly Rent</td>
                        <td>{{ number_format($model->rent_amount, 2) }}</td>
                    </tr>
                @endif

                @if ($model->electricity_bill > 0)
                    <tr>
                        <td>
                            Electricity Bill
                            @if (!is_null($model->last_reading) && !is_null($model->current_reading))
                                <br>
                                <small style="color:#666;">
                                    Reading: {{ number_format($model->last_reading, 2) }}
                                    &rarr; {{ number_format($model->current_reading, 2) }}
                                    ({{ number_format($model->current_reading - $model->last_reading, 2) }} unit
                                    @if ($model->unit?->e_rate_per_unit)
                                        &times; {{ number_format($model->unit->e_rate_per_unit, 2) }}/unit
                                        =
                                        {{ number_format(($model->current_reading - $model->last_reading) * $model->unit->e_rate_per_unit, 2) }}
                                    @endif
                                    )
                                </small>
                            @endif
                            @if ($model->demand_charge > 0)
                                <br><small style="color:#666;">Demand Charge:
                                    {{ number_format($model->demand_charge, 2) }}</small>
                            @endif
                            @if ($model->pfc > 0)
                                <br><small style="color:#666;">PFC: {{ number_format($model->pfc, 2) }}</small>
                            @endif
                        </td>
                        <td>{{ number_format($model->electricity_bill, 2) }}</td>
                    </tr>
                @endif

                @if ($model->gas_bill > 0)
                    <tr>
                        <td>
                            Gas Bill
                            @if (!is_null($model->gas_last_reading) && !is_null($model->gas_current_reading))
                                <br>
                                <small style="color:#666;">
                                    Reading: {{ number_format($model->gas_last_reading, 2) }}
                                    &rarr; {{ number_format($model->gas_current_reading, 2) }}
                                    ({{ number_format($model->gas_current_reading - $model->gas_last_reading, 2) }}
                                    unit)
                                </small>
                            @endif
                        </td>
                        <td>{{ number_format($model->gas_bill, 2) }}</td>
                    </tr>
                @endif

                @if ($model->water_bill > 0)
                    <tr>
                        <td>Water Bill</td>
                        <td>{{ number_format($model->water_bill, 2) }}</td>
                    </tr>
                @endif
                @if ($model->garbage_bill > 0)
                    <tr>
                        <td>Trash Bill</td>
                        <td>{{ number_format($model->garbage_bill, 2) }}</td>
                    </tr>
                @endif
                @if ($model->security_bill > 0)
                    <tr>
                        <td>Security Bill</td>
                        <td>{{ number_format($model->security_bill, 2) }}</td>
                    </tr>
                @endif
                @if ($model->service_charge > 0)
                    <tr>
                        <td>Service Charge</td>
                        <td>{{ number_format($model->service_charge, 2) }}</td>
                    </tr>
                @endif
            </tbody>
            @php
                $finalTotal = $grandTotal + $model->total_amount;
            @endphp
            <tfoot>
                <tr>
                    <td><strong style="font-size: 18px;">Total</strong></td>
                    <td style="font-size: 18px;">{{ number_format($finalTotal, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: right;">
                        <strong>({{ convertNumberToWords($finalTotal) }} Taka Only)</strong>
                    </td>
                </tr>
            </tfoot>
        </table>
        <!-- Signature Section -->
        <div class="signature">
            <p>Secretary</p>
            <p>President</p>
        </div>
    </div>
</body>

</html>
