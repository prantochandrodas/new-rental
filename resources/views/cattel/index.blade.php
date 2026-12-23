@extends('layouts.app')

@section('content')
    <style>
        #milkEntriesTable {
            table-layout: fixed;
            width: 100% !important;
            min-width: 900px;
            font-size: 13px;
        }

        #milkEntriesTable th,
        #milkEntriesTable td {
            padding: 6px 5px;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        #milkEntriesTable thead th {
            padding-right: 16px;
        }

        #milkEntriesTable .sub {
            display: block;
            color: #6c757d;
            font-size: 12px;
        }

        #milkEntriesTable .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 4px;
        }

        #milkEntriesTable .actions .btn {
            margin: 0;
            padding: 3px 7px;
            font-size: 12px;
        }
    </style>

    <div class="container mt-2" style="max-width:100%!important;">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <a href="{{ route('cattel.create') }}" class="btn btn-success pull-right">
                            <i class="fa fa-plus" aria-hidden="true"></i> গবাদি পশু ক্রয়
                        </a>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">গবাদি পশু লিস্ট</h3>
                            <button class="btn btn-success" onclick="window.history.back();">
                                <i class="fa fa-arrow-left"></i> পিছনে
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="filterForm" class="row g-2 align-items-end pb-3">
                            <div class="col-md-2">
                                <label for="cattel_name" class="form-label mb-1">গবাদি পশু কোড</label>
                                <input type="text" id="cattel_name" class="form-control" placeholder="পশু কোড">
                            </div>
                            <div class="col-md-2">
                                <label for="filter_status" class="form-label mb-1">স্ট্যাটাস</label>
                                <select id="filter_status" name="status" class="form-control" autocomplete="off">
                                    <option value="">সব</option>
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                    <option value="3">Sold</option>
                                    <option value="4">Death</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="from_date" class="form-label mb-1">শুরুর তারিখ</label>
                                <input type="date" id="from_date" name="from_date" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="to_date" class="form-label mb-1">শেষ তারিখ</label>
                                <input type="date" id="to_date" name="to_date" class="form-control">
                            </div>
                            <div class="col-md-4 text-end">
                                <button type="button" id="applyFilter" class="btn btn-primary">
                                    <i class="bi bi-search me-1"></i> সার্চ
                                </button>
                                <button type="button" id="resetFilter" class="btn btn-secondary">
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
                                        <th style="width:5%">ক্র/নং</th>
                                        <th style="width:11%">কোড</th>
                                        <th style="width:10%">ক্রয় / জন্ম</th>
                                        <th style="width:14%">বিবরণ</th>
                                        <th style="width:12%">জাত ও ধরন</th>
                                        <th style="width:8%">ওজন / দাঁত</th>
                                        <th style="width:12%">সরবরাহকারী / ফান্ড</th>
                                        <th style="width:9%">মূল্য</th>
                                        <th style="width:9%">স্ট্যাটাস</th>
                                        <th style="width:10%">অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center"></tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end flex-wrap fw-bold mt-2">
                            <div class="bg-light border p-2 px-3">এই পেজের মোট: <span id="pageTotal">0.00</span></div>
                            <div class="bg-warning p-2 px-3">সর্বমোট: <span id="grandTotal">0.00</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="dataEditModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow"
                style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;"></div>
        </div>
    </div>

    <div class="modal fade" id="paymentAcceptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="paymentAcceptForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Payment Accept</h5>
                        <button type="button" class="close" data-bs-dismiss="modal"
                            aria-label="Close">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p>আপনি কি নিশ্চিত যে এই গবাদি পশুর পেমেন্ট গ্রহণ করতে চান?</p>
                        <ul class="list-group mb-3">
                            <li class="list-group-item"><strong>Code:</strong> <span id="modal_code"></span></li>
                            <li class="list-group-item"><strong>Details:</strong> <span id="modal_details"></span></li>
                            <li class="list-group-item"><strong>Weight:</strong> <span id="modal_weight"></span></li>
                            <li class="list-group-item"><strong>Supplier:</strong> <span id="modal_supplier"></span></li>
                            <li class="list-group-item"><strong>Price:</strong> <span id="modal_price"></span></li>
                            <li class="list-group-item"><strong>Purchase Date:</strong> <span
                                    id="modal_purchase_date"></span></li>
                        </ul>
                        <input type="hidden" name="cattel_id" id="cattel_id">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Accept Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var table;
        $(document).ready(function() {
            // main value er niche choto kore baki value gulo
            function stack(main, ...subs) {
                return (main ?? '') + subs.filter(Boolean).map(s => '<span class="sub">' + s + '</span>').join('');
            }

            function column(name, render) {
                let col = {
                    data: name,
                    name: name,
                    defaultContent: ''
                };
                if (render) {
                    col.render = (data, type, row) => type === 'display' ? render(row) : data;
                }
                return col;
            }

            table = $('#milkEntriesTable').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                order: [], // server er "newest first" order thakbe
                ajax: {
                    url: '{{ route('cattel.getdata') }}',
                    data: function(d) {
                        d.status = $('#filter_status').val();
                        d.cattel_name = $('#cattel_name').val();
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                    },
                    dataSrc: function(json) {
                        $('#grandTotal').text(json.grand_total ?? '0.00');
                        return json.data;
                    }
                },
                drawCallback: function() {
                    let api = this.api();
                    let pageTotal = 0;

                    api.rows({
                        page: 'current'
                    }).every(function() {
                        let d = this.data();
                        pageTotal += parseFloat(d.price) || 0;
                        if (d.bank_details) {
                            this.child(d.bank_details).show();
                        }
                    });

                    $('#pageTotal').text(pageTotal.toFixed(2));
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
                    },
                    {
                        data: 'code',
                        name: 'code',
                        render: (data, type, row) => type === 'display' && row.image ? '<img src="{{ asset('uploads/cattel') }}/' + row.image + '" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:6px;display:block;margin:0 auto 4px">' + data : data
                    },
                    column('purchase_date', r => stack(r.purchase_date, r.date_of_birth && 'জন্ম: ' + r
                        .date_of_birth)),
                    column('details', r => stack(r.details,
                        r.mother_details && 'মা: ' + r.mother_details,
                        r.note && 'নোট: ' + r.note)),
                    column('breed', r => stack(r.breed, r.category, r.color && 'রং: ' + r.color)),
                    column('weight', r => stack(r.weight, r.animal_teeth && 'দাঁত: ' + r.animal_teeth)),
                    column('supplier', r => stack(r.supplier, r.fund_name)),
                    column('price'),
                    column('status', r => stack(r.status, r.payment_status)),
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#applyFilter').on('click', function() {
                table.ajax.reload();
            });

            // Enter chaple page reload na hoye search hobe
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                table.ajax.reload();
            });
            $('#cattel_name').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    table.ajax.reload();
                }
            });

            // reset korle status abar Active hobe
            $('#resetFilter').on('click', function() {
                $('#filterForm')[0].reset();
                table.ajax.reload();
            });

            $(document).on('click', '.payment-accept', function() {
                $('#cattel_id').val($(this).data('id'));
                $('#modal_code').text($(this).data('code'));
                $('#modal_details').text($(this).data('details'));
                $('#modal_weight').text($(this).data('weight'));
                $('#modal_supplier').text($(this).data('supplier'));
                $('#modal_price').text($(this).data('price'));
                $('#modal_purchase_date').text($(this).data('purchase-date'));
                $('#paymentAcceptModal').modal('show');
            });

            $('#paymentAcceptForm').submit(function(e) {
                e.preventDefault();

                $.ajax({
                    url: '{{ route('cattel.acceptPayment') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        cattel_id: $('#cattel_id').val()
                    },
                    success: function(response) {
                        $('#paymentAcceptModal').modal('hide');
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message || 'Payment accepted successfully',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseJSON?.message ||
                                'Failed to accept payment!'
                        });
                    }
                });
            });

            $(document).on('click', '.edit', function() {
                $.ajax({
                    url: '/cattel/edit/' + $(this).data('id'),
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataEditModal').modal('show');
                    }
                });
            });

            $(document).on('click', '.toggle-status', function() {
                $.ajax({
                    url: '{{ route('cattel.toggleStatus') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: $(this).data('id')
                    },
                    success: function(response) {
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message || 'Status updated successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseJSON?.message ||
                                'Failed to toggle status!'
                        });
                    }
                });
            });
        });
    </script>

    @if (request()->has('added-successfully'))
        <script>
            $(document).ready(function() {
                Swal.fire({
                    icon: 'success',
                    title: @json(request('added-successfully')),
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    background: '#28a745',
                    color: '#fff'
                });

                const url = new URL(window.location.href);
                url.searchParams.delete('added-successfully');
                window.history.replaceState(null, '', url);
            });
        </script>
    @endif
@endpush
