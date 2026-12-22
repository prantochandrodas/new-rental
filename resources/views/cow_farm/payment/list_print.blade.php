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

    <h2>Payment List</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">ক্র/নং</th>
                <th class="text-center">পেমেন্টের তারিখ</th>
                <th class="text-center">ইনভয়েস</th>
                <th class="text-center">বিক্রয় ইনভয়েস</th>
                <th class="text-center">ক্রেতা</th>
                <th class="text-center">পেমেন্টের ধরণ</th>
                <th class="text-center">পরিশোধ পরিমাণ</th>
                <th class="text-center">অ্যাকশন</th>
                <th class="text-center">স্ট্যাটাস</th>
            </tr>
        </thead>
        <tbody>
            @php
                $serial = 0;
                $total_paid = 0;
            @endphp
            @foreach ($payment_data as $p)
                <tr>
                    <td class="text-center">{{ ++$serial }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($p->payment_date)->format('d F Y') }}
                    </td>
                    <td class="text-center">{{ $p->inv_no ?? '' }}</td>
                    <td class="text-center">{{ $p->sale?->invoice_number ?? '' }}</td>
                    <td class="text-center">{{ $p->customer?->name ?? '--' }}</td>

                    <td class="text-center">
                        {{ $p->payment_type == 1 ? 'Sales Payment' : 'Due Payment' }}</td>
                    @php

                        $total_paid += $p->amount;
                    @endphp
                    <td class="text-center">{{ $p->amount ?? '' }}</td>
                    <td class="text-center">
                        <a href="{{ route('money_recipt_print', $p->id) }}" style="padding:2px; color:white"
                            class="btn btn-xs btn-primary mr-1" target="_blank">
                            <i class="fa fa-print"></i>
                        </a>
                    </td>
                    <td class="text-center">
                        @if ($p->status == 1)
                            <p class="text-success">Approved</p>
                        @elseif($p->status == 2 && auth()->user()->role == 'SuperAdmin')
                            <a style="cursor: pointer;" data-toggle="modal"
                                data-target=".view-modal-{{ $p->id }}" class="text-warning">Pending</a>
                        @elseif($p->status == 2 && auth()->user()->role == 'Admin')
                            <a style="cursor: pointer;" class="text-warning">Pending</a>
                        @elseif($p->status == 3)
                            <p class="text-danger">Cancelled</p>
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr>
                <th colspan="6" class="text-right">সর্বমোট:</th>
                <th class="text-center">{{ $total_paid }} Tk.</th>
                <th colspan="2"></th>
            </tr>
        </tbody>

    </table>


    <h6 style="text-align:center !important;">Computer generated print</h6>
</body>

</html>
