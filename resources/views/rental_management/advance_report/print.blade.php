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

    <h2>এডভান্স রিপোর্ট</h2>
    <table class="table table-bordered table-striped">
        <thead class="thead-light">
            <tr>
                <th class="text-center">ক্র/নং</th>
                {{-- <th class="text-center">বিল নম্বর</th> --}}
                <th class="text-center">সম্পত্তি</th>
                <th class="text-center">ফ্লোর</th>
                <th class="text-center">ইউনিট</th>
                <th class="text-center">বাসিন্দা</th>
                <th class="text-center">বাসিন্দা স্ট্যাটাস</th>
                <th class="text-center">অগ্রিমের পরিমাণ</th>
            </tr>
        </thead>
        <tbody>
            @php
                $serial = 0;
                $totalDueAmount = $renter_data->sum('advance_left');
            @endphp
            @foreach ($renter_data as $item)
                <tr>
                    <td class="text-center">{{ ++$serial }}</td>
                    {{-- <td class="text-center">{{ $item->invoice_no ? $item->invoice_no : '-' }}</td> --}}
                    <td class="text-center">{{ $item->property ? $item->property->name : '-' }}</td>
                    <td class="text-center">{{ $item->floor ? $item->floor->floor_name : '-' }}</td>
                    <td class="text-center">{{ $item->unit ? $item->unit->unit_name : '-' }}</td>
                    <td class="text-center">{{ $item->name ? $item->name : '-' }}</td>
                    <td class="text-center">
                        @if ($item->status && $item->status == 1)
                            <span class="text-success">Active</span>
                        @else
                            <span class="text-danger">Inactive</span>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($item->advance_left, 0) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="6" class="text-right"><strong>মোট বকেয়া পরিমাণ:</strong></td>
                <td class="text-center"><strong>{{ number_format($totalDueAmount, 0) }}</strong></td>
            </tr>
        </tbody>

    </table>

    {{-- @endsection --}}

</body>

</html>
