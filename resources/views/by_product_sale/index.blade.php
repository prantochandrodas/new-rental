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
                                উপজাত পণ্য অর্ডার তালিকা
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

                            <div class="col-md-3">
                                <label for="customer_id" class="form-label mb-1">ক্রেতা</label>
                                <select id="filter_customer_id" name="customer_id" class="form-control form-select-sm">
                                    <option value=""> Select One</option>
                                    @foreach ($customer as $item)
                                        <option value="{{ $item->id }}"> {{ $item->name }} </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="status" class="form-label mb-1">Status</label>
                                <select id="filter_status" name="status" class="form-control form-select-sm">
                                    <option value=""> Select One</option>
                                    <option value="1">Pending</option>
                                    <option value="2">Delivered</option>
                                    <option value="3">Cancelled</option>
                                </select>
                            </div>
                            <!-- From Date -->
                            <div class="col-md-2">
                                <label for="from_date" class="form-label mb-1"> শুরুর তারিখ </label>
                                <input type="date" id="from_date" name="from_date" class="form-control form-control-sm">
                            </div>

                            <!-- To Date -->
                            <div class="col-md-2">
                                <label for="to_date" class="form-label mb-1">শেষ তারিখ</label>
                                <input type="date" id="to_date" name="to_date" class="form-control form-control-sm">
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
                                        <th>অর্ডার তারিখ</th>
                                        <th>ডেলিভারির তারিখ</th>
                                        <th>ক্রেতা</th>
                                        <th>মোট মূল্য</th>
                                        <th>বকেয়া মূল্য</th>
                                        <th>পরিশোধিত মূল্য</th>
                                        <th>অর্ডার স্ট্যাটাস</th>
                                        <th>স্ট্যাটাস পরিবর্তন</th>
                                        <th>অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <!-- DataTable will populate this dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="dataShowModal" tabindex="-1" aria-labelledby="dataShowModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow"
                style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">

            </div>
        </div>
    </div>
    <div class="modal fade" id="dataPaymentModal" tabindex="-1" aria-labelledby="dataPaymentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalPaymentShow"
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
                    url: '{{ route('product-order.getdata') }}',
                    data: function(d) {
                        d.status = $('#filter_status').val();
                        d.customer_id = $('#filter_customer_id').val();
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                    }
                },

                columns: [{
                        data: null, // Use null to signify that this column does not map directly to any data source
                        name: 'serial_number',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart +
                                1; // Calculate the serial number
                        },
                        orderable: false,
                        searchable: false
                    }, // Index column
                    {
                        data: 'order_number',
                        name: 'order_number'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'delivery_date',
                        name: 'delivery_date'
                    },
                    {
                        data: 'customer',
                        name: 'customer'
                    },

                    {
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'due_amount',
                        name: 'due_amount'
                    },
                    {
                        data: 'paid_amount',
                        name: 'paid_amount'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    }, // Status column
                    {
                        data: 'id',
                        name: 'change_status',
                        orderable: false,
                        searchable: false,
                        render: function(id, type, row) {

                            return `
                                <select class="form-control change-status" data-id="${id}">
                                    <option value="">-- Select --</option>
                                    <option value="1" ${row.status_value == 1 ? 'selected' : ''}>Pending</option>
                                    <option value="2" ${row.status_value == 2 ? 'selected' : ''}>Delivered</option>
                                    <option value="3" ${row.status_value == 3 ? 'selected' : ''}>Cancelled</option>
                                </select>
                            `;
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    } // Actions (Edit/Delete)
                ]
            });

            $('#applyFilter').on('click', function() {
                table.ajax.reload();
            });

            // Reset Filter Button
            $('#resetFilter').on('click', function() {
                $('#filterForm')[0].reset();
                table.ajax.reload();
            });
            $(document).on('click', '.payment-btn', function() {
                var orderId = $(this).data('id');
                var url = '/product-order-payment/form/' + orderId; // route to get payment form

                $('#paymentModalBody').html(
                    '<div class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>'
                );
                $('#paymentModal').modal('show');

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        $('#paymentModalBody').html(response); // load form into modal
                    },
                    error: function() {
                        $('#paymentModalBody').html(
                            '<div class="alert alert-danger">Form loading failed. Try again.</div>'
                        );
                    }
                });
            });

            $(document).on('click', '.payment-btn', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/product-order-payment/form/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalPaymentShow').html(response);
                        $('#dataPaymentModal').modal('show');
                    }
                })
            });
            $(document).on('click', '.show', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/product-order/details/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataShowModal').modal('show');
                    }
                })
            });

            $(document).on('click', '.delete', function(event) {
                event.preventDefault(); // Prevent the default form submission
                let form = $(this).closest('form'); // Get the closest form element
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // Submit the form if confirmed
                    }
                });
            });

            $(document).on('change', '.change-status', function() {

                let selectBox = $(this);
                let oldStatus = selectBox.find('option:selected').data('old'); // fallback
                let applicationId = selectBox.data('id');
                let status = selectBox.val();

                if (!status) return;

                $.ajax({
                    url: "{{ route('product-order.status-update') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: applicationId,
                        status: status
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'সফল!',
                            text: 'স্ট্যাটাস সফলভাবে আপডেট হয়েছে',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {

                        let res = xhr.responseJSON;

                        // ❌ Error alert
                        Swal.fire({
                            icon: 'error',
                            title: 'দুঃখিত!',
                            text: res.message ?? 'কিছু একটা সমস্যা হয়েছে'
                        });

                        // 🔁 dropdown reset
                        if (res.previous_status !== undefined) {
                            selectBox.val(res.previous_status);
                        }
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
@endpush
