@extends('layouts.app')

@section('content')
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #d4edda;">
                    <h5 class="modal-title text-center" id="successModalLabel" style="font-weight: bold; color: #155724;">
                        Success!
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #155724;">
                    {{ session('modal_message') }}
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #f8d7da;">
                    <h5 class="modal-title text-center" id="errorModalLabel" style="font-weight: bold; color: #721c24;">
                        Error!
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #721c24;">
                    {{ session('modal_error_message') }}
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                অর্ডার পেমেন্ট তালিকা
                            </h3>
                            <button class="btn btn-success" onclick="window.history.back();">
                                <svg style="width: 20px;" fill="#ffffff" viewBox="0 0 24 24" id="left-arrow"
                                    xmlns="http://www.w3.org/2000/svg" class="icon line">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path id="primary" d="M21,12H3M6,9,3,12l3,3"
                                            style="fill: none; stroke: #ffffff; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.5;">
                                        </path>
                                    </g>
                                </svg>
                                পিছনে
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="filterForm" class="row g-3 align-items-end py-4 ml-2">
                            <div class="col-md-2">
                                <label>শুরুর তারিখ</label>
                                <input type="date" id="from_date" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>শেষ তারিখ</label>
                                <input type="date" id="to_date" class="form-control">
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-4 text-end">
                                <button type="button" id="applyFilter" class="btn  btn-primary">
                                    <i class="bi bi-search me-1"></i> সার্চ
                                </button>
                                <button type="button" id="resetFilter" class="btn  btn-secondary">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> রিসেট
                                </button>
                            </div>

                        </form>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="milkEntriesTable">
                                <thead>
                                    <tr class="bg-info text-center">
                                        <th>ক্র/নং</th>
                                        <th>অর্ডার নং</th>
                                        <th>রিসিপ্ট নং</th>
                                        <th>পেমেন্ট তারিখ</th>
                                        <th>তহবিল</th>
                                        <th>পরিশোধ পরিমাণ</th>
                                        <th>অ্যাকশন</th>
                                        <th>স্ট্যাটাস</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <!-- DataTable will populate this dynamically -->
                                </tbody>
                                <tfoot>
                                    <tr class="bg-info text-center">
                                        <th colspan="5" style="text-align:right">মোট:</th>
                                        <th id="totalAmount"></th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .contain {
            max-width: 900px !important;
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            margin: 20px 0;
            font-size: 16px;
            text-align: left;
            background-color: #f9f9f9;
            /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); */
        }

        .styled-table thead tr {
            background-color: #4CAF50;
            color: white;
            text-align: center;
        }

        .styled-table th,
        .styled-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
        }

        .styled-table tbody tr {
            transition: background-color 0.3s ease;
        }

        .styled-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }

        .styled-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .styled-table th {
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .styled-table td {
            text-align: center;
        }

        @media (max-width: 768px) {
            .styled-table {
                font-size: 14px;
            }

            .styled-table th,
            .styled-table td {
                padding: 10px;
            }
        }
    </style>
    @foreach ($payment_data as $item)
        <div class="modal fade view-modal-{{ $item->id }}" id="modal-{{ $item->id }}" tabindex="-1" role="dialog"
            aria-labelledby="modalLabel-{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content custom-modal">
                    <div class="d-flex justify-content-end">

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span class="fs-2 mr-3 mt-3" aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <h5 class="mb-4 text-center">পেমেন্টের বিবরণ</h5>
                            <ul class="row ">

                                <li class="col-md-6 list-group-item"><strong>পেমেন্টের তারিখ:</strong>
                                    {{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}</li>
                                <li class="col-md-6 list-group-item"><strong>পেমেন্টের তহবিল:</strong>
                                    {{ $item->fund->name ?? '' }}</li>
                                @if ($item->bank_name)
                                    <li class="col-md-6 list-group-item"><strong>ব্যাংকের নাম:</strong>
                                        {{ $item->bank_name ?? '' }}</li>
                                @endif

                                @if ($item->account_no)
                                    <li class="col-md-6 list-group-item"><strong>ব্যাংক অ্যাকাউন্ট নম্বর:</strong>
                                        {{ $item->account_no ?? '' }}</li>
                                @endif
                                @if ($item->cheque_no)
                                    <li class="col-md-6 list-group-item"><strong>চেক নম্বর:</strong>
                                        {{ $item->cheque_no ?? '' }}</li>
                                @endif

                                @php
                                    $total_amount = $item->amount;
                                @endphp
                                <li class="col-md-6 list-group-item"><strong>পরিমাণ:</strong> {{ $total_amount }} Tk.</li>
                                @if ($item->order)
                                    <li class="col-md-6 list-group-item"><strong>অর্ডার নং:</strong>
                                        {{ $item->order->order_number ?? '' }}</li>
                                    <li class="col-md-6 list-group-item"><strong>গ্রাহকের নাম:</strong>
                                        {{ $item->order->customer->name ?? '' }}</li>
                                @endif

                            </ul>

                            <h6 class="mb-2">বিলের হিসাব</h6>

                            <table class="styled-table" id="due-table">
                                <thead>
                                    <tr>
                                        <th>ক্র/নং</th>
                                        <th>মোট বিল</th>
                                        <th>আগের বকেয়া</th>
                                        <th>এই পেমেন্ট</th>
                                        <th>নতুন বকেয়া</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->order->total_amount ?? '' }}</td>
                                        <td>{{ ($item->order->due_amount ?? 0) + $item->amount }} </td>
                                        <td>{{ $item->amount ?? '' }} </td>
                                        <td>{{ $item->order->due_amount ?? '' }} </td>

                                        {{-- <td class="text-center">{{ number_format($current_due, 0) }}</td> --}}
                                    </tr>
                                </tbody>

                            </table>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="{{ route('product-order-payment-status', $item->id) }}" type="button"
                            class="btn btn-success" onclick="approvePayment({{ $item->id }})">অনুমোদন </a>
                        <a href="{{ route('product-order-payment-cancel', $item->id) }}" type="button"
                            class="btn btn-danger" onclick="cancelPayment({{ $item->id }})">বাতিল </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="dataShowModal" tabindex="-1" aria-labelledby="dataShowModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow"
                style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">

            </div>
        </div>
    </div>
@endsection


@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#milkEntriesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('product-order-payment.getdata') }}',
                    data: function(d) {
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                    }
                },
                columns: [{
                        data: null,
                        name: 'serial_number',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'order_no',
                        name: 'order_no'
                    },
                    {
                        data: 'invoice_no',
                        name: 'invoice_no'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'fund',
                        name: 'fund'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    }
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    // Calculate total over all pages
                    var total = api
                        .column(5, {
                            search: 'applied'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return parseFloat(a) + parseFloat(b);
                        }, 0);

                    // Update footer
                    $(api.column(5).footer()).html(total.toFixed(2) + ' Tk');
                }
            });

            $('#applyFilter').on('click', function() {
                table.ajax.reload();
            });

            // Reset Filter Button
            $('#resetFilter').on('click', function() {
                $('#filterForm')[0].reset();
                table.ajax.reload();
            });
            $(document).on('click', '.show', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/product-order-payment/details/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataShowModal').modal('show');
                    }
                })
            });

        });
    </script>

    @if (request()->has('added-successfully'))
        <script>
            $(document).ready(function() {
                Swal.fire({
                    icon: 'success',
                    title: "{{ request('added-successfully') }}",
                    toast: true, // Toast style
                    position: 'top-end', // Right top
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    background: '#28a745', // Custom green background
                    color: '#fff' // Text color white
                });

                // Clear the query parameter from the URL
                const url = new URL(window.location.href);
                url.searchParams.delete('added-successfully');
                window.history.replaceState(null, '', url);
            });
        </script>
    @endif

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });

        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif
    </script>
@endpush
