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

    <h2>Rental Bill List</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>সম্পত্তি</th>
                <th>ইউনিট</th>
                <th>বাসিন্দা</th>
                <th>বকেয়া পরিমাণ</th>
                <th>মোট পরিমাণ</th>
                <th>সংগৃহীত পরিমাণ</th>
                <th>পেমেন্ট স্ট্যাটাস</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bill_data as $item)
                @php
                    $dueDate = \Carbon\Carbon::parse($item->due_date);
                    $today = \Carbon\Carbon::today();
                    $isOverdue = $dueDate->lessThan($today);
                    $advanceDetuctionAmount = $renterPaymentDetails
                        ->where('bill_id', $item->id)
                        ->filter(function ($detail) {
                            return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
                        })
                        ->sum('advance_deduction');
                    $paymentAmount = $renterPaymentDetails

                        ->where('bill_id', $item->id)
                        ->filter(function ($detail) {
                            return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
                        })
                        ->sum('paid_amount');
                    $collectedAmount = $advanceDetuctionAmount + $paymentAmount;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->unit->property->name ?? '-' }}</td>
                    <td>{{ $item->unit->unit_name ?? '-' }}, {{ $item->unit->floor->floor_name ?? '-' }}</td>
                    <td>{{ $item->renter->name ?? '-' }}</td>
                    <td>{{ $item->due_amount ?? '-' }} Tk</td>
                    <td>{{ $item->total_amount ?? '-' }} Tk</td>
                    <td>{{ $collectedAmount ?? 0 }} Tk</td>
                    <td>
                        @if ($item->status == 1)
                            <span class="status-unpaid">Unpaid</span>
                        @elseif ($item->status == 2)
                            <span class="status-paid">Paid</span>
                        @else
                            <span class="status-partial">Partial Paid</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr class="bg-light">
                @if (auth()->user()->role == 'SuperAdmin')
                    <td class="text-center"></td>
                @endif
                <td class="text-center" colspan="3"><strong>মোট</strong></td>
                <td class="text-center"><strong>{{ $bill_data->sum('due_amount') ?? 0 }} Tk</strong></td>
                <td class="text-center"><strong>{{ $bill_data->sum('total_amount') ?? 0 }} Tk</strong></td>
                <td class="text-center">
                    <strong>{{ $bill_data->sum(function ($item) use ($renterPaymentDetails) {
                        $advanceDetuctionAmount = $renterPaymentDetails->where('bill_id', $item->id)->filter(function ($detail) {
                                return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
                            })->sum('advance_deduction');
                    
                        $paymentAmount = $renterPaymentDetails->where('bill_id', $item->id)->filter(function ($detail) {
                                return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
                            })->sum('paid_amount');
                    
                        return $advanceDetuctionAmount + $paymentAmount;
                    }) ?? 0 }}
                        Tk</strong>
                </td>
                <td class="text-center"></td>
            </tr>
        </tbody>
        {{-- <tfoot class="bg-light">
            <tr>
                @if (auth()->user()->role == 'SuperAdmin')
                    <td class="text-center"></td>
                @endif
                <td class="text-center" colspan="3"><strong>মোট</strong></td>
                <td class="text-center"><strong>{{ $bill_data->sum('due_amount') ?? 0 }} Tk</strong>
                </td>
                <td class="text-center"><strong>{{ $bill_data->sum('total_amount') ?? 0 }} Tk</strong>
                </td>
                <td class="text-center">
                    <strong>{{ $bill_data->sum(function ($item) use ($renterPaymentDetails) {
                        $advanceDetuctionAmount = $renterPaymentDetails->where('bill_id', $item->id)->filter(function ($detail) {
                                return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
                            })->sum('advance_deduction');
                    
                        $paymentAmount = $renterPaymentDetails->where('bill_id', $item->id)->filter(function ($detail) {
                                return $detail->rentalPayment && $detail->rentalPayment->payment_status === 1;
                            })->sum('paid_amount');
                    
                        return $advanceDetuctionAmount + $paymentAmount;
                    }) ?? 0 }}
                        Tk</strong>
                </td>
                <td class="text-center"></td>
            </tr>
        </tfoot> --}}
    </table>

    {{-- @endsection --}}

    <h6 style="text-align:center !important;">Computer generated print</h6>
</body>

</html>
