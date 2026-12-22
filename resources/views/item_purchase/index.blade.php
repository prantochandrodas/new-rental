@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        {{-- <button class="btn  btn-success pull-right" data-bs-toggle="modal" data-bs-target="#dataCreateModal">
                            <i class="fa fa-plus" aria-hidden="true"></i> যোগ করুন
                        </button> --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                ক্রয় লিস্ট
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
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="milkEntriesTable">
                                <thead>
                                    <tr class="bg-info text-center">
                                        <th>ক্র/নং</th>
                                        <th>ইনভয়েস নম্বর</th>
                                        <th>তারিখ</th>
                                        <th>সরবরাহকারী</th>
                                        <th>মোট পরিমাণ</th>
                                        <th>মোট মূল্য</th>
                                        <th>পরিশোধিত মূল্য</th>
                                        <th>বকেয়া মূল্য</th>
                                        <th>অ্যাকশান</th>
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
@endsection


@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#milkEntriesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('purchase.getdata') }}', // Set the AJAX URL to the index route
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
                        data: 'invoice_no',
                        name: 'invoice_no'
                    },
                    {
                        data: 'purchase_date',
                        name: 'purchase_date'
                    },
                    {
                        data: 'supplier',
                        name: 'supplier'
                    },
                    {
                        data: 'total_quantity',
                        name: 'total_quantity'
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'paid_amount',
                        name: 'paid_amount'
                    },
                    {
                        data: 'due_amount',
                        name: 'due_amount'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ]
            });
            $(document).on('click', '.show', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/purchase/details/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataShowModal').modal('show');
                    }
                })
            });
            // $(document).on('click', '.reject', function() {
            //     let id = $(this).data('id');

            //     Swal.fire({
            //         title: 'Are you sure?',
            //         text: "You want to reject this requisition!",
            //         icon: 'warning',
            //         showCancelButton: true,
            //         confirmButtonColor: '#d33',
            //         cancelButtonColor: '#3085d6',
            //         confirmButtonText: 'Yes, reject it!',
            //         cancelButtonText: 'Cancel'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             $.ajax({
            //                 url: "{{ route('purchase_requisition.reject') }}",
            //                 type: "POST",
            //                 data: {
            //                     _token: "{{ csrf_token() }}",
            //                     id: id
            //                 },
            //                 success: function(response) {
            //                     Swal.fire(
            //                         'Rejected!',
            //                         response.success,
            //                         'success'
            //                     );
            //                     $('#milkEntriesTable').DataTable().ajax
            //                         .reload(); // reload datatable
            //                 },
            //                 error: function(xhr) {
            //                     Swal.fire(
            //                         'Error!',
            //                         'Something went wrong!',
            //                         'error'
            //                     );
            //                 }
            //             });
            //         }
            //     });
            // });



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
