<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>Purchase Requisition Print</title>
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
                    <small class="text-muted">Requisition Invoice</small>
                </div>
                <div class="col-md-6 text-end">
                    <strong>Req. Date:</strong><br>
                    {{ date('d/m/Y', strtotime($data->date)) }}
                </div>
            </div>

            <!-- Info -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>অনুরোধকারী:</strong> {{ $data->requstedBy->name }}</p>
                    <p class="mb-1"><strong>রেফারেন্স নং:</strong> {{ $data->ref_no }}</p>
                </div>

            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="10%">ক্র/নং</th>
                            <th class="text-center">আইটেম নাম</th>
                            <th class="text-center" width="25%">রিকুইজিশন পরিমাণ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->details as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ $item->item->name }}</td>
                                <td class="text-center">
                                    {{ $item->quantity ?? 0 }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <th colspan="2" class="text-end">মোট পরিমাণ</th>
                            <th class="text-center">
                                {{ $data->details->sum('quantity') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Footer Note -->
            <div class="row mt-4 border-top pt-2">
                <div class="col-md-12 text-center text-muted">
                    <small>এই ইনভয়েসটি সিস্টেম দ্বারা প্রস্তুতকৃত</small>
                </div>
            </div>

        </div>

    </div>
    <script>
        window.onload = function() {
            window.print();

            window.onafterprint = function() {
                window.location.href = '/purchase-penddding-requisition/list'; // original page
            };
        };
    </script>
</body>

</html>
