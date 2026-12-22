<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>অর্ডার তথ্য</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
        }

        @media print {
            .no-print {
                display: none;
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 8px;
        }
    </style>
</head>

<body>

    <div class="container mt-4">
        <div class="invoice-box bg-white p-4 rounded shadow-sm">

            <!-- Header -->
            <div class="row mb-3 border-bottom pb-2">
                <div class="col-md-6">
                    <h4 class="mb-0">{{ Session::get('company_name') }}</h4>
                    <small class="text-muted">অর্ডার তথ্য</small>
                </div>
                <div class="col-md-6 text-end">
                    <strong>তারিখ:</strong><br>
                    {{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}
                </div>
            </div>

            <!-- Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="mb-1"><strong>অর্ডার নং:</strong> {{ $data->order_number ?? '' }}</p>


                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-1"><strong>ক্রেতা তথ্য:</strong> </p>
                    <p class="mb-1"><strong>নাম: </strong> {{ $data->customer->name ?? '' }}</p>
                    <p class="mb-1"><strong>ফোন: </strong> {{ $data->customer->number ?? '' }}</p>
                    <p class="mb-1"><strong>ঠিকানা: </strong> {{ $data->customer->address ?? '' }}</p>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th width="10%" class="text-center"> ক্র/নং </th>
                            <th width="15%" class="text-center">পণ্যের নাম </th>
                            <th width="20%" class="text-center"> পরিমাণ </th>
                            <th width="20%" class="text-center"> মূল্য </th>
                            <th width="20%" class="text-center"> মোট মূল্য </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->details as $item)
                            <tr>
                                <td class="text-center"> {{ $loop->iteration }} </td>
                                <td class="text-center"> {{ $item->item->name }} </td>
                                <td class="text-center"> {{ $item->quantity ? $item->quantity : 0 }}
                                </td>
                                <td class="text-center"> {{ $item->unit_price ? $item->unit_price : 0 }}
                                </td>
                                <td class="text-center">
                                    {{ $item->total_price ? $item->total_price : 0 }}
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold table-light">
                            <th colspan="2" class="text-end">মোট</th>
                            <th class="text-center">
                                {{ $data->details->sum('quantity') }}
                            </th>
                            <th class="text-center">
                                {{ $data->details->sum('price') }}
                            </th>
                            <th class="text-center">
                                {{ $data->details->sum('total_price') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <!-- Amount Summary -->
            <div class="row mt-3">
                <div class="col-md-6 offset-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th class="text-end">মোট মূল্য</th>
                            <td class="text-end">
                                {{ number_format($data->total_amount ?? $data->details->sum('total_price'), 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th class="text-end">পরিশোধিত মূল্য</th>
                            <td class="text-end">
                                {{ number_format($data->paid_amount ?? 0, 2) }}
                            </td>
                        </tr>
                        <tr class="fw-bold">
                            <th class="text-end">বকেয়া মূল্য</th>
                            <td class="text-end text-danger">
                                {{ number_format($data->due_amount ?? ($data->total_amount ?? $data->details->sum('total_price')) - ($data->paid_amount ?? 0), 2) }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Footer Note -->
            <div class="row mt-4 border-top pt-2">
                <div class="col-md-12 text-center text-muted">
                    <small>এই অর্ডার তথ্য সিস্টেম দ্বারা প্রস্তুতকৃত</small>
                </div>
            </div>

        </div>
    </div>
    <script>
        window.onload = function() {
            window.print();

            window.onafterprint = function() {
                window.location.href = '/product-order/list'; // original page
            };
        };
    </script>
</body>

</html>
