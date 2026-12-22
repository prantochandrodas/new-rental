@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                গর্ভধারণ নিশ্চিত তালিকা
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
                                <label for="filter_cattel_id" class="form-label mb-1">গবাদি পশু</label>
                                <select id="filter_cattel_id" name="cattel_id" class="form-control form-select-sm">
                                    <option value=""> Select One</option>
                                    @foreach ($cattels as $item)
                                        <option value="{{ $item->id }}">{{ $item->code }}</option>
                                    @endforeach
                                </select>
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
                                        <th>ক্র/নং</th>
                                        <th>গবাদি পশু</th>
                                        <th>ষাঁড়ের নাম</th>
                                        <th>বীজের নাম</th>
                                        <th>বীজ তারিখ</th>
                                        <th>সম্ভাব্য ডেলিভারি তারিখ</th>
                                        <th>ডেলিভারি তারিখ</th>
                                        <th>স্ট্যাটাস</th>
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
                    url: '{{ route('pregnancy-confirmed.getdata') }}',
                    data: function(d) {
                        d.cattel_id = $('#filter_cattel_id').val();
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
                        data: 'status',
                        name: 'status'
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
        });
    </script>
@endpush
