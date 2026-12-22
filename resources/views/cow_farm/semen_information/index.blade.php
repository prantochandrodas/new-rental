@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <button class="btn btn-success pull-right" data-bs-toggle="modal" data-bs-target="#dataCreateModal">
                            <i class="fa fa-plus" aria-hidden="true"></i> যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">বীজের তথ্য</h3>
                            <button class="btn btn-success" onclick="window.history.back();">
                                <svg style="width: 20px;" fill="#ffffff" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21,12H3M6,9,3,12l3,3"
                                        style="fill: none; stroke: #ffffff; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.5;">
                                    </path>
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
                            <table class="table table-bordered table-striped" id="semenTable">
                                <thead>
                                    <tr class="bg-info text-center">
                                        <th>ক্র/নং</th>
                                        <th>কোম্পানির নাম</th>
                                        <th>গবাদি পশুর জাত</th>
                                        <th>বীজের %</th>
                                        <th>স্ট্যাটাস</th>
                                        <th>অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('cow_farm.semen_information.create')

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
        $(document).ready(function() {
            $('#semenTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('semen-information.getdata') }}',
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
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'breed_name',
                        name: 'breed_name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'semen_percentage',
                        name: 'semen_percentage'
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
                    }
                ]
            });

            $(document).on('click', '.edit', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '{{ route('semen-information.edit', ':id') }}'.replace(':id', dataId),
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataEditModal').modal('show');
                    }
                });
            });

            $(document).on('click', '.toggle-status', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: '{{ route('semen-information.toggleStatus') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    success: function(response) {
                        $('#semenTable').DataTable().ajax.reload(null, false);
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
                                'Failed to toggle status!',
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
                    title: "{{ request('added-successfully') }}",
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
