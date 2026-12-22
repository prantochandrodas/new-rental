@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <button class="btn  btn-success pull-right" data-bs-toggle="modal" data-bs-target="#dataCreateModal">
                            <i class="fa fa-plus" aria-hidden="true"></i> মৃত্যু তথ্য যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                গবাদি পশু মৃত্যু তালিকা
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
                                        <th>গবাদি পশু</th>
                                        <th> মৃত্যু তারিখ</th>
                                        <th> মৃত্যু কারণ</th>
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



    @include('cattel_death_list.create')
    <div class="modal fade" id="dataEditModal" tabindex="-1" aria-labelledby="dataEditModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow"
                style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">

            </div>
        </div>
    </div>
@endsection

@push('style_css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('script_js')



    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script>
        $('#dataCreateModal').on('shown.bs.modal', function() {
            $('#cattel_id').select2({
                placeholder: "Select One",
                allowClear: true,
                width: '100%',
                dropdownParent: $('#dataCreateModal')
            });
        });
        $(document).ready(function() {
            $('#milkEntriesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('cattel-death-list.getdata') }}',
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
                        data: 'cattel',
                        name: 'cattel'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'reason',
                        name: 'reason'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                rowCallback: function(row, data, index) {
                    if (parseInt(data.current_stock) < parseInt(data.minimum_stock)) {
                        $(row).css('background-color', '#f8d7da'); // light red
                    }
                }
            });


            $(document).on('click', '.edit', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/cattel-death-list/edit/' + dataId,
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
