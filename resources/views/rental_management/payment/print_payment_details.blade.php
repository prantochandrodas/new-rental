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
                background-color: #f4f4f4;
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
    <h2>Rental Payment Details</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th class="text-center">ক্র/নং</th>
                <th class="text-center">সম্পত্তি</th>
                <th class="text-center">ফ্লোর</th>
                <th class="text-center">ইউনিট</th>
                <th class="text-center">বাসিন্দা</th>
                {{-- <th class="text-center">সম্পত্তি</th>
                {{-- <th class="text-center">পেমেন্ট তহবিল</th> --}}
                {{-- <th class="text-center">পেমেন্টের ধরণ</th> --}}
                <th class="text-center">পেমেন্টের তারিখ</th>
                {{-- <th class="text-center">ব্যাংকের নাম</th> --}}
                {{-- <th class="text-center">ব্যাংক অ্যাকাউন্ট নম্বর</th> --}}
                <th class="text-center">অগ্রিম কর্তন</th>
                <th class="text-center">পরিশোধ পরিমাণ</th>
                <th class="text-center">মোট পরিশোধ</th>

                <th class="text-center">স্ট্যাটাস</th>
            </tr>
        </thead>
        <tbody>
            @php
                // $serial = ($payment_data->currentPage() - 1) * $payment_data->perPage();
                $total_advance = 0;
                $total_amount = 0;
                $total_paid = 0;
            @endphp
            @foreach ($payment_data as $item)
                @php
                    $advance = $item->advance_deduction ?? 0;
                    $amount = $item->amount;
                    $paid = $amount + $advance;

                    $total_advance += $advance;
                    $total_amount += $amount;
                    $total_paid += $paid;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->unit->property->name ?? '-' }}</td>
                    <td>{{ $item->unit->floor->floor_name ?? '-' }}</td>
                    <td>{{ $item->unit->unit_name ?? '-' }}</td>
                    <td>{{ $item->renter->name ?? '-' }}</td>
                    {{-- <td>{{ $item->fund->name ?? '-' }}</td> --}}
                    {{-- <td>{{ $item->payment_type ?? '-' }}</td> --}}
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}
                    </td>
                    {{-- <td>{{ $item->bank->name ?? '-' }}</td> --}}
                    {{-- <td>{{ $item->account->account_no ?? '-' }}</td> --}}
                    <td class="text-center">
                        {{ $item->advance_deduction ? $item->advance_deduction : 0 }}
                        Tk.</td>
                    <td>{{ $item->amount ?? '-' }} Tk</td>
                    <td class="text-center">
                        @php
                            $total_amount = $item->amount + $item->advance_deduction;
                        @endphp
                        {{ $total_amount }} Tk.</td>
                    <td>
                        @if ($item->payment_status == 1)
                            <span class="status-approved">Approved</span>
                        @elseif($item->payment_status == 2)
                            <span class="status-pending">Pending</span>
                        @elseif($item->payment_status == 3)
                            <span class="status-cancelled">Cancelled</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr>
                <td colspan="6" class="text-right"><strong>সর্বমোট:</strong></td>
                <td class="text-center"><strong>{{ $total_advance }} Tk.</strong></td>
                <td class="text-center"><strong>{{ $total_amount }} Tk.</strong></td>
                <td class="text-center"><strong>{{ $total_paid }} Tk.</strong></td>
                <td class="text-center"></td>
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
