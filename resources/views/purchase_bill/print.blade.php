<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>Purchase Mrr Print</title>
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
                    <small class="text-muted">Purchase Bill</small>
                </div>
                <div class="col-md-6 text-end">
                    <strong>তারিখ:</strong><br>
                    {{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}
                </div>
            </div>

            <!-- Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="mb-1"><strong>বিল নং:</strong> {{ $data->bill_no ?? '' }}</p>
                    <p class="mb-1"><strong>ক্রয় আদেশ নং:</strong> {{ $data->purchaseOrder->qunick_no ?? '' }}</p>

                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-1"><strong>সরবরাহকারী তথ্য:</strong> </p>
                    <p class="mb-1"><strong>নাম: </strong> {{ $data->supplier->name ?? '' }}</p>
                    <p class="mb-1"><strong>ফোন: </strong> {{ $data->supplier->contact_number ?? '' }}</p>
                    <p class="mb-1"><strong>ইমেইল: </strong> {{ $data->supplier->email ?? '' }}</p>
                    <p class="mb-1"><strong>ঠিকানা: </strong> {{ $data->supplier->address ?? '' }}</p>




                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center"> ক্র/নং </th>
                            <th class="text-center">তহবিল </th>
                            <th class="text-center"> ব্যাংক </th>
                            <th class="text-center"> ব্যাংক অ্যাকাউন্ট </th>
                            <th class="text-center"> চেক নম্বর </th>
                            <th class="text-center"> পেমেন্টের তারিখ </th>
                            <th class="text-center"> পেমেন্টের পরিমান </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->payment as $item)
                            <tr>
                                <td class="text-center"> {{ $loop->iteration }} </td>
                                <td class="text-center"> {{ $item->fund->name ?? '' }} </td>
                                <td class="text-center"> {{ $item->bank->name ?? '' }} </td>
                                <td class="text-center"> {{ $item->account->account_no ?? '' }} </td>
                                <td class="text-center"> {{ $item->account->check_no ?? '' }} </td>
                                <td class="text-center"> {{ $item->date ?? '' }} </td>
                                <td class="text-center"> {{ $item->amount ?? '' }} </td>
                            </tr>
                        @endforeach
                    </tbody>
                    {{-- <tfoot>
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
                    </tfoot> --}}
                </table>
            </div>

            <!-- Footer Note -->
            <div class="row mt-4 border-top pt-2">
                <div class="col-md-12 text-center text-muted">
                    <small>এই সিস্টেম দ্বারা প্রস্তুতকৃত</small>
                </div>
            </div>

        </div>
    </div>
    <script>
        window.onload = function() {
            window.print();

            window.onafterprint = function() {
                window.location.href = '/purchase-bill/list'; // original page
            };
        };
    </script>
</body>

</html>
