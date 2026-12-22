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
                                গবাদি পশুর বীজ প্রদান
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
                                <label for="cattel_id" class="form-label mb-1">
                                    গবাদি পশু</label>
                                <select id="filter_cattel_id" name="cattel_id" class="form-control form-select-sm">
                                    <option value=""> Select One</option>
                                    @foreach ($cattels as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('cattel_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- <div class="col-md-3">
                                <label for="status" class="form-label mb-1">Status</label>
                                <select id="filter_status" name="status" class="form-control form-select-sm">
                                    <option value=""> Select One</option>
                                    <option value="1">Pending</option>
                                    <option value="2">Pregnancy Confirmed</option>
                                    <option value="3">Miscarriage</option>
                                    <option value="4">Delivered</option>
                                </select>
                            </div> --}}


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
                                        <th>গবাদি পশু</th>
                                        <th>ষাঁড়ের নাম</th>
                                        <th>বীজের নাম</th>
                                        <th>হিট নং</th>
                                        <th>বীজ প্রদান নং</th>
                                        <th>বীজ তারিখ</th>
                                        <th>সম্ভাব্য ডেলিভারি তারিখ</th>
                                        <th>ডেলিভারি তারিখ</th>
                                        <th>গর্ভপাত তারিখ</th>
                                        <th>গর্ভপাতের কারণ</th>
                                        <th>স্ট্যাটাস</th>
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



    @include('insemination.create')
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
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Select2 JS (create/edit modal-er inline script-er age load hobe) -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script>
        $(document).on('click', '.add-delivery-date', function() {
            let id = $(this).data('id');
            let minDate = $(this).data('min');

            Swal.fire({
                title: 'সম্ভাব্য ডেলিভারি তারিখ',
                input: 'date',
                inputAttributes: {
                    min: minDate
                },
                showCancelButton: true,
                confirmButtonText: 'সংরক্ষণ করুন',
                cancelButtonText: 'বাতিল',
                inputValidator: (value) => {
                    if (!value) {
                        return 'তারিখ নির্বাচন করুন';
                    }
                }
            }).then((result) => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: "{{ route('insemination.addDeliveryDate') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        possible_delivery_date: result.value
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#milkEntriesTable').DataTable().ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message ||
                            (xhr.responseJSON?.errors ? Object.values(xhr.responseJSON.errors)[
                                0][0] : 'Something went wrong!');
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: msg
                        });
                    }
                });
            });
        });
    </script>
    <script>
        var table;
        $(document).ready(function() {
            table = $('#milkEntriesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('insemination.getdata') }}',
                    data: function(d) {
                        d.status = $('#filter_status').val();
                        d.cattel_id = $('#filter_cattel_id').val();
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
                        data: 'cattel',
                        name: 'cattel'
                    },
                    {
                        data: 'bull_name',
                        name: 'bull_name'
                    },
                    {
                        data: 'insemination_name',
                        name: 'insemination_name'
                    },
                    {
                        data: 'heat_no',
                        name: 'heat_no'
                    },
                    {
                        data: 'qunick_no',
                        name: 'qunick_no'
                    },
                    {
                        data: 'date',
                        name: 'date',
                        render: function(data) {
                            if (!data) return '';

                            // "2026-01-11 10:51:00" → Date object
                            let dateObj = new Date(data.replace(' ', 'T'));

                            let day = dateObj.getDate();
                            let month = dateObj.getMonth() + 1;
                            let year = dateObj.getFullYear();

                            let hours = dateObj.getHours();
                            let minutes = dateObj.getMinutes().toString().padStart(2, '0');
                            let ampm = hours >= 12 ? 'PM' : 'AM';
                            hours = hours % 12 || 12;

                            return `${day}/${month}/${year} (${hours}:${minutes} ${ampm})`;
                        }
                    },
                    {
                        data: 'possible_delivery_date',
                        name: 'possible_delivery_date'
                    },
                    {
                        data: 'delivery_date',
                        name: 'delivery_date'
                    },
                    {
                        data: 'miscarriage_date',
                        name: 'miscarriage_date'
                    },
                    {
                        data: 'miscarriage_note',
                        name: 'miscarriage_note'
                    },
                    {
                        data: 'status',
                        name: 'status'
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




            $(document).on('click', '.edit', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/insemination/edit/' + dataId,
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


        });
    </script>

    <script>
        $(document).on('click', '.close-insemination', function() {
            let id = $(this).data('id');

            if (!confirm('Are you sure you want to close insemination?')) {
                return;
            }

            $.ajax({
                url: "{{ route('insemination.close') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#milkEntriesTable').DataTable().ajax.reload();
                    }
                }
            });
        });
        $(document).on('click', '.open-insemination', function() {
            let id = $(this).data('id');

            if (!confirm('Are you sure you want to open insemination?')) {
                return;
            }

            $.ajax({
                url: "{{ route('insemination.open') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#milkEntriesTable').DataTable().ajax.reload();
                    }
                }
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
