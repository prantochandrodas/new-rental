@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">গবাদি পশুর দুধ উৎপাদন তালিকা</h3>
                    </div>

                    <div class="card-body p-3">

                        {{-- Filter Form --}}
                        <form method="GET" class="row mb-3">
                            <div class="col-md-2">
                                <label>শুরুর তারিখ</label>
                                <input type="date" name="start_date" class="form-control" value="{{ $start_date }}">
                            </div>
                            <div class="col-md-2">
                                <label>শেষ তারিখ</label>
                                <input type="date" name="end_date" class="form-control" value="{{ $end_date }}">
                            </div>
                            <div class="col-md-3">
                                <label>গরু নির্বাচন</label>
                                <select name="cattel_id" class="form-control">
                                    <option value="">সব গরু</option>
                                    @foreach ($cattels as $cattel)
                                        <option value="{{ $cattel->id }}"
                                            {{ $selected_cattel == $cattel->id ? 'selected' : '' }}>
                                            {{ $cattel->code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-success w-100">সার্চ</button>
                            </div>
                        </form>

                        <div class="d-flex justify-content-end mb-2">
                            <button class="btn btn-warning" onclick="printTable()">প্রিন্ট</button>
                        </div>
                        <div class="text-center mb-3">
                            <h4>গবাদি পশুর দুধ উৎপাদন তালিকা</h4>
                        </div>
                        {{-- Pagination Table --}}
                        <table class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>ক্র/নং</th>
                                    <th>তারিখ</th>
                                    <th>গরুর নাম / কোড</th>
                                    <th>সকালের উৎপাদন</th>
                                    <th>বিকেল উৎপাদন</th>
                                    <th>রাতের উৎপাদন</th>
                                    <th>অ্যাকশান</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $morning_quantity = 0;
                                    $night_quantity = 0;
                                    $afternoon_quantity = 0;
                                @endphp
                                @foreach ($productionRecords as $index => $record)
                                    @php
                                        $morning_quantity += $record->morning_production;
                                        $night_quantity += $record->night_production;
                                        $afternoon_quantity += $record->afternoon_production;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 + ($productionRecords->currentPage() - 1) * $productionRecords->perPage() }}
                                        </td>
                                        <td>{{ date('d-m-Y', strtotime($record->date)) }}</td>
                                        <td>{{ $record->cattel->code ?? '' }}</td>
                                        <td>{{ $record->morning_production }}</td>
                                        <td>{{ $record->afternoon_production }}</td>
                                        <td>{{ $record->night_production }}</td>
                                        <td>
                                            <button data-id="{{ $record->id }}"
                                                class="edit btn btn-sm  btn-success mr-2 rounded"> <i
                                                    class="fas fa-edit"></i></button>
                                            <form action="{{ route('cattel-milk-production.distroy', $record->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete btn btn-danger btn-sm"
                                                    style="padding:8px;">
                                                    <svg viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        style="width: 20px; height: 20px;">
                                                        <path
                                                            d="M6 7V18C6 19.1046 6.89543 20 8 20H16C17.1046 20 18 19.1046 18 18V7M6 7H5M6 7H8M18 7H19M18 7H16M10 11V16M14 11V16M8 7V5C8 3.89543 8.89543 3 10 3H14C15.1046 3 16 3.89543 16 5V7M8 7H16"
                                                            stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($productionRecords->isEmpty())
                                    <tr>
                                        <td colspan="5">কোনো রেকর্ড পাওয়া যায়নি।</td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3">মোট</th>
                                    <th>{{ $morning_quantity }}</th>
                                    <th>{{ $afternoon_quantity }}</th>
                                    <th>{{ $night_quantity }}</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th colspan="3">সর্বমোট</th>
                                    <th>{{ $total_morning_quantity }}</th>
                                    <th>{{ $total_afternoon_quantity }}</th>
                                    <th>{{ $total_night_quantity }}</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>

                        {{ $productionRecords->links() }}

                        {{-- Hidden print table --}}
                        <div id="printArea" style="display:none;">
                            <div class="text-center mb-3">
                                <h2>{{ Session::get('company_name', 'কোম্পানি নাম') }}</h2>
                                <h4>গবাদি পশুর দুধ উৎপাদন তালিকা</h4>
                                @if ($start_date && $end_date)
                                    <p>তারিখ: {{ $start_date }} থেকে {{ $end_date }}</p>
                                @endif

                            </div>
                            <table class="table table-bordered table-striped text-center">
                                <thead>
                                    <tr>
                                        <th>ক্র/নং</th>
                                        <th>তারিখ</th>
                                        <th>গরুর নাম / কোড</th>
                                        <th>সকালের উৎপাদন</th>
                                        <th>বিকেল উৎপাদন</th>
                                        <th>রাতের উৎপাদন</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $morning_quantity = 0;
                                        $night_quantity = 0;
                                        $afternoon_quantity = 0;
                                    @endphp
                                    @foreach ($productionRecordsAll as $index => $record)
                                        @php
                                            $morning_quantity += $record->morning_production;
                                            $night_quantity += $record->night_production;
                                            $afternoon_quantity += $record->afternoon_production;
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ date('d-m-Y', strtotime($record->date)) }}</td>
                                            <td>{{ $record->cattel->code ?? '' }}</td>
                                            <td>{{ $record->morning_production }}</td>
                                            <td>{{ $record->afternoon_production }}</td>
                                            <td>{{ $record->night_production }}</td>
                                        </tr>
                                    @endforeach
                                    @if ($productionRecordsAll->isEmpty())
                                        <tr>
                                            <td colspan="5">কোনো রেকর্ড পাওয়া যায়নি।</td>
                                        </tr>
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">মোট</th>
                                        <th>{{ $night_quantity }}</th>
                                        <th>{{ $afternoon_quantity }}</th>
                                        <th>{{ $night_quantity }}</th>
                                    </tr>
                                    <tr>
                                        <th colspan="3">সর্বমোট</th>
                                        <th>{{ $total_morning_quantity }}</th>
                                        <th>{{ $total_afternoon_quantity }}</th>
                                        <th>{{ $total_night_quantity }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="dataEditModal" tabindex="-1" aria-labelledby="dataEditModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow"
                style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">

            </div>
        </div>
    </div>
    <style>
        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            font-size: 14px;
            text-align: center;
        }

        .styled-table th,
        .styled-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        .styled-table thead tr {
            background-color: #4CAF50;
            color: white;
        }

        .styled-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }

        @media print {
            body {
                font-size: 16px;
                /* ফন্ট একটু বড় হবে */
            }

            #printArea table {
                width: 100%;
                border-collapse: collapse;
            }

            #printArea th,
            #printArea td {
                padding: 12px 8px;
                /* সেলগুলোর মধ্যে space বাড়ানো */
                border: 1px solid #000;
            }

            #printArea thead tr {
                background-color: #4CAF50 !important;
                color: white !important;
            }

            #printArea tbody tr:nth-of-type(even) {
                background-color: #f3f3f3 !important;
            }

            #printArea h2,
            #printArea h4,
            #printArea p {
                text-align: center;
                margin: 0 0 10px 0;
                /* হেডারের নিচে space */
            }
        }
    </style>

    <script>
        function printTable() {
            var printContents = document.getElementById('printArea').innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }
    </script>
@endsection

@push('script_js')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.edit', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '/cattel-milk-production/edit/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataEditModal').modal('show');
                    }
                })
            });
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
