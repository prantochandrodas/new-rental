{{-- @extends('layouts.print') --}}
{{-- @section('content') --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <script>
        window.addEventListener("load", function() {
            window.print(); // This will trigger the print dialog
        });

        window.onafterprint = function() {
            window.close(); // Closes the window after printing
            window.location.href = document.referrer; // Redirects back to the previous page
        };
    </script>
    <style>
        /* General print styles */
        @media print {
            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
                margin: 0;
                padding: 0;
            }

            table {
                border-collapse: collapse;
                width: 100%;
                margin: 0 auto;
            }

            th,
            td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: center;
                font-size: 11px;
            }

            th {
                background-color: #ffffff;
                color: #000;
                font-weight: bold;
            }

            .text-center {
                text-align: center;
            }

            h2 {
                margin: 10px 0;
                font-size: 16px;
                text-align: center;
            }
        }

        /* Styles for screen preview */
        .table {
            border-collapse: collapse;
            margin: 20px 0;
            width: 100%;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .table thead {
            background-color: #17a2b8 !important;
            color: #fff;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .status-approved {
            color: green;
            font-weight: bold;
        }

        .status-pending {
            color: orange;
            font-weight: bold;
        }

        .status-cancelled {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>নগদ গ্রহণ</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">ক্র/নং</th>
                <th class="text-center">বিবরণ</th>
                <th class="text-center">ক্রেতা</th>
                <th class="text-center">পেমেন্টের তারিখ</th>
                <th class="text-center">মোট পরিশোধ</th>
            </tr>
        </thead>
        <tbody>
            @php
                $serial = 0;
                $total = 0;
                $total_advance = 0;
                $total_amount = 0;
                $finalTotal_paid = 0;
                $total_paid = 0;
            @endphp
            @foreach ($cattel_sale_payment_data as $p)
                <tr>
                    <td class="text-center">{{ ++$serial }}</td>

                    <td class="text-center">Cattel Sale Payment</td>
                    <td class="text-center"></td>

                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($p->date)->format('d F Y') }}
                    </td>

                    <td class="text-center">
                        @php
                            $total += $p->amount;
                        @endphp
                        {{ $p->amount }} </td>

                </tr>
            @endforeach
            @foreach ($payment_data as $p)
                @php
                    $advance = $p->advance_deduction ?? 0;
                    $amount = $p->amount;
                    $paid = $amount + $advance;

                    $total_advance += $advance;
                    $finalTotal_paid += $amount;
                    $total_paid += $paid;
                @endphp
                <tr>
                    <td class="text-center">{{ ++$serial }}</td>

                    <td class="text-center">
                        {{ $p->distributor ? $p->distributor->name : '' }}
                    </td>
                    <td class="text-center">
                        {{ $p->customer ? $p->customer->name : '--' }}
                    </td>

                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($p->payment_date)->format('d F Y') }}
                    </td>

                    <td class="text-center">
                        @php
                            $total_amount = $p->amount + $p->advance_deduction;
                            $total += $total_amount;
                        @endphp
                        {{ $total_amount }} </td>

                </tr>
            @endforeach
            @foreach ($income_data as $p)
                <tr>
                    <td class="text-center">{{ ++$serial }}</td>

                    <td class="text-center">{{ $p->head->head_name }}</td>
                    <td></td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($p->payment_date)->format('d F Y') }}
                    </td>

                    <td class="text-center">
                        @php
                            $total += $p->amount;
                        @endphp
                        {{ $p->amount }} </td>

                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-right">মোট:</td>
                <td class="text-center">{{ $total }}</td>
            </tr>
        </tbody>

    </table>
    {{-- <P>
        {{ $total_advance }}
        {{ $total_amount }}
        {{ $total_paid }}
    </P> --}}
    {{-- @endsection --}}
</body>

</html>
