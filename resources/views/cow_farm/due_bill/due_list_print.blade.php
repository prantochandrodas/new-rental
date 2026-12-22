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

    <h2>Due List</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">ক্র/নং</th>
                <th class="text-center">ক্রেতা</th>
                <th class="text-center">ডিস্ট্রিবিউশন পার্টি টাইপ</th>
                <th class="text-center">বকেয়া পরিমাণ</th>
            </tr>
        </thead>
        <tbody>
            @php
                $serial = 0;
                $total_paid = 0;
            @endphp
            @foreach ($due_payment_data as $p)
                @php
                    $total_paid += $p->due_amount;
                @endphp
                <tr>
                    <td class="text-center">{{ ++$serial }}</td>
                    <td class="text-center">{{ $p->name ?? '' }}</td>
                    <td class="text-center">{{ $p->distributionParty?->name ?? '' }}</td>
                    <td class="text-center">{{ $p->due_amount ?? '--' }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="3" class="text-right">সর্বমোট:</th>
                <th class="text-center">{{ $total_paid }} Tk.</th>
            </tr>
        </tbody>

    </table>

    {{-- @endsection --}}

    <h6 style="text-align:center !important;">Computer generated print</h6>
</body>

</html>
