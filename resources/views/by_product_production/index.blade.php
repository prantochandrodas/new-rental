@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <button class="btn  btn-success pull-right" data-bs-toggle="modal" data-bs-target="#dataCreateModal">
                            <i class="fa fa-plus" aria-hidden="true"></i> যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                উপজাত পণ্য উৎপাদন তালিকা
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
                                <label for="used_item_id" class="form-label mb-1">
                                    ব্যবহৃত আইটেম</label>
                                <select id="filter_used_item_id" name="used_item_id" class="form-control form-select-sm">
                                    <option value=""> Select One</option>
                                    @foreach ($productItems as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('used_item_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="production_item_id" class="form-label mb-1">
                                    উৎপাদিত আইটেম</label>
                                <select id="filter_production_item_id" name="production_item_id"
                                    class="form-control form-select-sm">
                                    <option value=""> Select One</option>
                                    @foreach ($productItems as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('production_item_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- From Date -->
                            <div class="col-md-2">
                                <label for="from_date" class="form-label mb-1">শুরুর তারিখ</label>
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
                                        <th>তারিখ</th>
                                        <th>ব্যবহৃত আইটেম</th>
                                        <th>ব্যবহৃত পরিমাণ</th>
                                        <th>উৎপাদিত আইটেম</th>
                                        <th>উৎপাদন পরিমাণ</th>
                                        <th>উৎপাদন খরচ</th>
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



    @include('by_product_production.create')
    <div class="modal fade" id="dataEditModal" tabindex="-1" aria-labelledby="dataEditModalLabel" aria-hidden="true">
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
        var table;
        $(document).ready(function() {
            table = $('#milkEntriesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('by-product-production.getdata') }}',
                    data: function(d) {
                        d.production_item_id = $('#filter_production_item_id').val();
                        d.used_item_id = $('#filter_used_item_id').val();
                        d.customer_id = $('#customer_id').val();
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
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'used_item',
                        name: 'used_item'
                    },
                    {
                        data: 'used_quantity',
                        name: 'used_quantity'
                    },
                    {
                        data: 'production_item',
                        name: 'production_item'
                    },
                    {
                        data: 'production_quantity',
                        name: 'production_quantity'
                    },
                    {
                        data: 'production_cost',
                        name: 'production_cost'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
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

            $(document).on('click', '.edit', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/by-product-production/edit/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataEditModal').modal('show');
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

            // $(document).on('click', '.toggle-status', function() {
            //     var id = $(this).data('id');
            //     $.ajax({
            //         url: '{{ route('item-unit.toggleStatus') }}',
            //         type: 'POST',
            //         data: {
            //             _token: '{{ csrf_token() }}',
            //             id: id
            //         },
            //         success: function(response) {
            //             // Reload DataTable without resetting pagination
            //             $('#milkEntriesTable').DataTable().ajax.reload(null, false);

            //             // Show success message with SweetAlert
            //             Swal.fire({
            //                 icon: 'success',
            //                 title: 'Success!',
            //                 text: response.message || 'Status updated successfully.',
            //                 timer: 2000,
            //                 showConfirmButton: false
            //             });
            //         },
            //         error: function(xhr) {
            //             // Show error message with SweetAlert
            //             Swal.fire({
            //                 icon: 'error',
            //                 title: 'Oops...',
            //                 text: xhr.responseJSON?.message ||
            //                     'Failed to toggle status!',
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
