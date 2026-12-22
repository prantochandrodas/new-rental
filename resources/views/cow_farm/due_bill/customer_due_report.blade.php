@extends('layouts.app')
<style>
    .contain {
        max-width: 900px !important;
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        margin: 20px 0;
        font-size: 16px;
        text-align: left;
        background-color: #f9f9f9;
        /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); */
    }

    .styled-table thead tr {
        background-color: #4CAF50;
        color: white;
        text-align: center;
    }

    .styled-table th,
    .styled-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
    }

    .styled-table tbody tr {
        transition: background-color 0.3s ease;
    }

    .styled-table tbody tr:nth-of-type(even) {
        background-color: #f3f3f3;
    }

    .styled-table tbody tr:hover {
        background-color: #f1f1f1;
    }

    .styled-table th {
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .styled-table td {
        text-align: center;
    }

    @media (max-width: 768px) {
        .styled-table {
            font-size: 14px;
        }

        .styled-table th,
        .styled-table td {
            padding: 10px;
        }
    }
</style>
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
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                বকেয়া রিপোর্ট
                            </h3>
                            <div class="d-flex justify-content-between align-items-center">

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

                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">

                        <div class="row" style="margin: 30px">
                            <form action="{{ route('customer.due.report') }}" method="POST">
                                @csrf
                                <div class="row pb-3">

                                    <div class="col-lg-3  my-2">
                                        <label class="" for="fillter_party_type">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                                        <select class="form-control" name="fillter_party_type" id="fillter_party_type">
                                            <option value="">ডিস্ট্রিবিউশন পার্টি টাইপ নির্বাচন করুন</option>
                                            <option value="4"
                                                {{ old('fillter_party_type', request('fillter_party_type')) == 4 ? 'selected' : '' }}>
                                                Credit
                                                Sale Shop
                                            </option>
                                            <option value="5"
                                                {{ old('fillter_party_type', request('fillter_party_type')) == 5 ? 'selected' : '' }}>
                                                Credit
                                                Whole Sale
                                            </option>
                                            <option value="6"
                                                {{ old('fillter_party_type', request('fillter_party_type')) == 6 ? 'selected' : '' }}>
                                                Daily
                                                Home
                                                Delivery
                                            </option>
                                            <option value="100"
                                                {{ old('fillter_party_type', request('fillter_party_type')) == 100 ? 'selected' : '' }}>
                                                Cow Sale
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 my-2">
                                        <label class="" for="filter_customer_id">ক্রেতা</label>
                                        <select class="form-control " name="filter_customer_id" id="filter_customer_id">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                    @php
                                        $defaultDate = now()->format('Y-m-d');
                                    @endphp
                                    <div class="col-lg-3 my-2">
                                        <label for="start_date">শুরুর তারিখ</label>
                                        <input type="date" class="form-control" name="start_date"
                                            value="{{ old('start_date', request('start_date') ?? $defaultDate) }}" />
                                    </div>
                                    <div class="col-lg-3 my-2">
                                        <label for="end_date">শেষ তারিখ</label>
                                        <input value="{{ old('end_date', request('end_date') ?? $defaultDate) }}"
                                            type="date" class="form-control" name="end_date" />
                                    </div>
                                    <div class="col-lg-2 mb-3 d-flex align-items-end">
                                        <button class="btn btn-success btn-block">
                                            <i class="fa fa-search"></i> সার্চ
                                        </button>
                                    </div>
                                    <div class="col-lg-3  mb-3 d-flex align-items-end">
                                        <button
                                            class="mt-2  btn btn-warning "onClick="document.title = '{{ $company_name }}-বর্তমান বকেয়া রিপোর্ট'; printArea('printableArea');"
                                            style="margin-right:100px"><i class="fa fa-print" aria-hidden="true"></i>
                                            প্রিন্ট</button>
                                    </div>
                                    {{-- <div class="col-lg-2 mb-3 d-flex align-items-end">
                                        <a href="{{ url('payment-list-print?customer_id=' . request()->get('customer_id') . '&type=' . request()->get('type') . '&payment_type=' . request()->get('payment_type') . '&status=' . request()->get('status') . '&start_date=' . request()->get('start_date') . '&end_date=' . request()->get('end_date')) }}"
                                            target="_blank" class="btn btn-warning float-end ">
                                            <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                        </a>
                                    </div> --}}
                                </div>
                            </form>
                        </div>
                        <div id="printableArea">

                            @if ($report != null)
                                <div class="row">
                                    <div class="col-sm-12 text-center">
                                        <h2 class="font-weight-bold text-primary">{{ $company_name }}</h2>
                                        <h5 class="text-muted"><strong>বকেয়া রিপোর্ট</strong></h5>
                                        <p class="text-muted">
                                            {{ \Carbon\Carbon::parse($start_date)->format('F j, Y') }} -
                                            {{ \Carbon\Carbon::parse($end_date)->format('F j, Y') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 20px">
                                    <div class="col-sm-12">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">ক্র/নং</th>
                                                    <th class="text-center">ক্রেতা</th>
                                                    <th class="text-center">ডিস্ট্রিবিউশন পার্টি টাইপ</th>
                                                    <th class="text-center">বকেয়া পরিমাণ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $serial = 0;
                                                    $total_paid = 0;
                                                @endphp
                                                @foreach ($report as $p)
                                                    @if ($p->total_due > 0)
                                                        @php
                                                            $total_paid += $p->total_due;
                                                        @endphp
                                                        <tr>
                                                            <td class="text-center">{{ ++$serial }}</td>
                                                            <td class="text-center">{{ $p->name ?? '' }}</td>
                                                            <td class="text-center">{{ $p->distributor_name ?? '' }}</td>
                                                            <td class="text-center">{{ $p->total_due ?? '--' }}</td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                                <tr>
                                                    <th colspan="3" class="text-right">সর্বমোট:</th>
                                                    <th class="text-center">{{ $total_paid }} Tk.</th>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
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
        function printArea(divId) {
            var printContents = document.getElementById(divId).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>
    <script>
        $(document).ready(function() {

            $('#fillter_party_type').on('change', function() {
                let partyType = $(this).val();

                let selectedCustomerId =
                    "{{ old('filter_customer_id', request('filter_customer_id')) }}"; // Preselected value for floor


                if (partyType) {
                    $.ajax({
                        url: '/get-milk-customer-due/' + partyType,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#filter_customer_id').empty().append(
                                '<option value="">একটি নির্বাচন করুন</option>');
                            $.each(data.customers, function(key, value) {
                                let isSelected = selectedCustomerId == value.id ?
                                    'selected' : '';
                                $('#filter_customer_id').append('<option value="' +
                                    value.id +
                                    '" data-due="' + value.due_amount + '" ' +
                                    isSelected + '>' + value.name + '</option>');
                            });
                            // Optional: Trigger change if needed
                        }
                    });
                } else {
                    $('#filter_customer_id').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                }
            });


            if ($('#fillter_party_type').val()) {
                $('#fillter_party_type').trigger('change');
            }


        });
    </script>
@endpush
