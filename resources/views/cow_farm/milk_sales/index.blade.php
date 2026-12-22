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
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <a href="{{ route('milk_sales.create') }}" class="btn btn-success pull-right"><i class="fa fa-plus"
                                aria-hidden="true"></i> যোগ করুন</a>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                সেল লিস্ট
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

                        <div class="row p-3">

                            <div class="col-lg-3  my-2">
                                <label class="" for="party_type">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                                <select class="form-control" name="party_type" id="party_type">
                                    <option value="">ডিস্ট্রিবিউশন পার্টি টাইপ নির্বাচন করুন</option>
                                    @foreach ($distribution_parties as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('party_type', request('party_type')) == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 my-2">
                                <label class="" for="customer_id">ক্রেতা</label>
                                <select class="form-control " name="customer_id" id="customer_id">
                                    <option value="">একটি নির্বাচন করুন</option>

                                </select>
                            </div>

                            <div class="col-lg-3  my-2">
                                <label class="" for="start_date">শুরুর তারিখ</label>
                                <input value="{{ old('start_date', request('start_date')) }}" type="date" id="start_date"
                                    class="form-control" name="start_date" />

                            </div>
                            <div class="col-lg-3  my-2">
                                <label class="" for="end_date">শেষ তারিখ</label>
                                <input value="{{ old('end_date', request('end_date')) }}" type="date" id="end_date"
                                    class="form-control" name="end_date" />
                            </div>


                            <div class="col-lg-1 mb-3 d-flex align-items-end">
                                <button class="btn btn-success btn-block" id="filter">
                                    <i class="fa fa-search"></i> সার্চ
                                </button>
                            </div>
                            <div class="col-lg-2 mb-3 d-flex align-items-end">
                                <a href="{{ url('sale-list-print?party_type=' . request()->get('party_type') . '&customer_id=' . request()->get('customer_id') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                    target="_blank" class="btn btn-warning float-end ">
                                    <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                </a>
                            </div>

                        </div>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('danger'))
                            <div class="alert alert-danger">{{ session('danger') }}</div>
                        @endif
                        <div class="table-responsive">
                            <table id="milkSalesTable" class="table table-bordered table-striped">
                                <thead class="bg-secondary text-white text-center">
                                    <tr>
                                        <th>ক্র/নং</th>
                                        <th>ইনভয়েস</th>
                                        <th>পার্টি টাইপ</th>
                                        <th>বিক্রয় তারিখ</th>
                                        <th>ক্রেতা</th>
                                        <th>বিক্রয় পরিমাণ</th>
                                        <th>মোট মূল্য</th>
                                        <th>অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <!-- DataTable will populate this dynamically -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="5" class="text-end" style="text-align: right">সর্বমোট:</th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Modal -->
    <div class="modal fade" id="viewModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow">

            </div>
        </div>
    </div>
@endsection

@push('style_css')
    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
@endpush

@push('script_js')

    <script>
        window.onload = function() {
            load_data();
        };

        // function load_data(party_type = "", customer_id = "", start_date = "", end_date = "") {
        //     var table = $('#milkSalesTable').DataTable({
        //         language: {
        //             processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> '
        //         },
        //         searching: false,
        //         ordering: false,
        //         serverSide: true,
        //         pageLength: showAll ? -1 : 2,
        //         ajax: {
        //             url: '{!! route('milk_sales.index') !!}',
        //             data: {
        //                 party_type: party_type,
        //                 customer_id: customer_id,
        //                 start_date: start_date,
        //                 end_date: end_date,

        //             }
        //         },
        //         columns: [{
        //                 data: null, // Use null to signify that this column does not map directly to any data source
        //                 name: 'serial_number',
        //                 render: function(data, type, row, meta) {
        //                     return meta.row + meta.settings._iDisplayStart +
        //                         1; // Calculate the serial number
        //                 },
        //                 orderable: false,
        //                 searchable: false
        //             }, {
        //                 data: 'invoice_number',
        //                 name: 'invoice_number',
        //                 render: function(data, type, row) {
        //                     let url = 'milk-sales/invoice/' + row
        //                         .id; // Adjust based on your route
        //                     return `<a href="{{ url('${url}') }}" target="_blank" class="btn btn-link btn-sm">${row.invoice_number}</a>`;
        //                 }
        //             },
        //             {
        //                 data: 'party_type',
        //                 name: 'party_type',

        //             },
        //             {
        //                 data: 'date',
        //                 name: 'date',

        //             },
        //             {
        //                 data: 'customer',
        //                 name: 'customer'
        //             },
        //             {
        //                 data: 'quantity',
        //                 name: 'quantity'
        //             },
        //             {
        //                 data: 'total_price',
        //                 name: 'total_price',
        //                 render: function(data, type, row) {
        //                     return parseInt(data);
        //                 }
        //             },
        //             {
        //                 data: 'actions',
        //                 name: 'actions',
        //                 orderable: false,
        //                 searchable: false
        //             }
        //         ],
        //         footerCallback: function(row, data, start, end, display) {
        //             let api = this.api();
        //             let totalQuantity = api
        //                 .column(5, {
        //                     page: 'current'
        //                 }) // Column index 4 is 'total_price'
        //                 .data()
        //                 .reduce((a, b) => parseFloat(a) + parseFloat(b), 0);
        //             let total = api
        //                 .column(6, {
        //                     page: 'current'
        //                 }) // Column index 4 is 'total_price'
        //                 .data()
        //                 .reduce((a, b) => parseFloat(a) + parseFloat(b), 0);

        //             $(api.column(5).footer()).html(
        //                 `<strong>${totalQuantity}</strong>`);
        //             $(api.column(6).footer()).html(`<strong>${total}</strong>`);
        //         }
        //     });

        // }
        function load_data(party_type = "", customer_id = "", start_date = "", end_date = "", showAll = false) {

            table = $('#milkSalesTable').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                ordering: false,

                pageLength: showAll ? -1 : 50, // 🔥 important

                lengthMenu: [
                    [50, 100, 500, -1],
                    [50, 100, 500, "All"]
                ],

                ajax: {
                    url: '{!! route('milk_sales.index') !!}',
                    data: function(d) {
                        d.party_type = party_type;
                        d.customer_id = customer_id;
                        d.start_date = start_date;
                        d.end_date = end_date;
                        d.show_all = showAll; // send flag
                    }
                },

                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'invoice_number'
                    },
                    {
                        data: 'party_type'
                    },
                    {
                        data: 'date'
                    },
                    {
                        data: 'customer'
                    },
                    {
                        data: 'quantity'
                    },
                    {
                        data: 'total_price'
                    },
                    {
                        data: 'actions'
                    }
                ]
            });
        }
        $('#filter').click(function() {

            var party_type = $('#party_type').val();
            var customer_id = $('#customer_id').val();
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();

            console.log(party_type, customer_id, start_date, end_date);
            $('#milkSalesTable').DataTable().destroy();
            load_data(party_type, customer_id, start_date, end_date, true);
        });




        $(document).on('click', '.btn-view', function() {
            var saleId = $(this).data('id');
            $.ajax({
                url: `/milk_sales/${saleId}`,
                type: 'GET',
                success: function(response) {
                    $('#modalShow').html(response);
                    $('#viewModal').modal('show');

                }
            })
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#party_type').on('change', function() {
                let partyType = $(this).val();
                let selectedCustomerId =
                    "{{ old('customer_id', request('customer_id')) }}"; // Preselected value for floor


                if (partyType) {
                    $.ajax({
                        url: '/get-milk-customer/' + partyType,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#customer_id').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.customers, function(key, value) {
                                let isSelected = selectedCustomerId == value.id ?
                                    'selected' : '';
                                $('#customer_id').append('<option value="' + value.id +
                                    '" ' + isSelected + '>' + value.name +
                                    '</option>');
                            });
                            // Optional: Trigger change if needed
                        }
                    });
                } else {
                    $('#customer_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });
            if ($('#party_type').val()) {
                $('#party_type').trigger('change');
            }



        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_message'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });
    </script>
    @if (request()->has('modal_message'))
        <script>
            $(document).ready(function() {
                // Show the success modal
                $('#successModal .modal-body').text("{{ request('modal_message') }}");
                $('#successModal').modal('show');

                // Clear the query parameter from the URL
                const url = new URL(window.location.href);
                url.searchParams.delete('modal_message');
                window.history.replaceState(null, '', url);
            });
        </script>
    @endif

@endpush
