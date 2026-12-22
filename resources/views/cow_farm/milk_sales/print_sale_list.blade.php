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

            /* Hide headers and footers when printing */
            header,
            footer {
                display: none !important;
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
                background-color: #f4f4f4;
                font-weight: bold;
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
            background-color: #6c757d;
            color: #fff;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .status-unpaid {
            color: red;
            font-weight: bold;
        }

        .status-paid {
            color: green;
            font-weight: bold;
        }

        .status-partial {
            color: orange;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <h2>Sale List</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ক্র/নং</th>
                <th>বিক্রয় তারিখ</th>
                <th>ইনভয়েস</th>
                <th>পার্টি টাইপ</th>
                <th>ক্রেতা</th>
                <th>বিক্রয় পরিমাণ</th>
                <th>মোট মূল্য</th>
            </tr>
        </thead>
        <tbody>
            @php
                $serial = 0;
                $total_quantity = 0;
                $total_paid = 0;
            @endphp

            {{-- @dd($due_payment_data) --}}
            @foreach ($sale_data_list as $p)
                @php

                    $total_quantity += $p->getsaleInfo->quantity ?? 0;
                    $total_paid += $p->total_price;
                @endphp
                <tr>
                    <td class="text-center">{{ ++$serial }}</td>
                    <td class="text-center">{{ $p->date ?? '' }}</td>
                    <td class="text-center">{{ $p->invoice_number ?? '' }}</td>
                    <td class="text-center">{{ $p->getsaleInfo?->partyType?->name ?? '' }}</td>
                    <td class="text-center">{{ $p->customer->name ?? '--' }}</td>
                    <td class="text-center">{{ $p->getsaleInfo->quantity ?? '--' }}</td>
                    <td class="text-center">{{ $p->total_price ?? '--' }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="5" class="text-right">সর্বমোট:</th>
                <th class="text-center">{{ $total_quantity }}</th>
                <th class="text-center">{{ $total_paid }} Tk.</th>
            </tr>
        </tbody>

    </table>

    {{-- @endsection --}}

    <h6 style="text-align:center !important;">Computer generated print</h6>
</body>

</html>
