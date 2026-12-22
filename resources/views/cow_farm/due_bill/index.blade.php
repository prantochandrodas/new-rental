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
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #d4edda;">
                    <h5 class="modal-title text-center" id="errorModalLabel" style="font-weight: bold; color: #721c24;">
                        Error
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #721c24;">
                    {{ session('modal_message_error') }}
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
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
                                বকেয়া বিল প্রিন্ট
                            </h3>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('due-bill-payment-index') }}" class="btn btn-success mr-2">বিল গ্রহণ </a>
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
                        <div class="shadow" style="width: 550px; margin:0px auto; padding:14px;">
                            <form action="{{ route('print-due-bill') }}" method="POST">
                                @csrf
                                <input type="hidden" name="print" value="1">
                                <div class="row pb-3">
                                    <div class="col-lg-6  my-2">
                                        <label class="" for="party_type">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                                        <select class="form-control" name="party_type" id="party_type">
                                            <option value="">ডিস্ট্রিবিউশন পার্টি টাইপ নির্বাচন করুন</option>
                                            <option value="4"
                                                {{ old('party_type', request('party_type')) == 4 ? 'selected' : '' }}>Credit
                                                Sale Shop
                                            </option>
                                            <option value="5"
                                                {{ old('party_type', request('party_type')) == 5 ? 'selected' : '' }}>Credit
                                                Whole Sale
                                            </option>
                                            <option value="6"
                                                {{ old('party_type', request('party_type')) == 6 ? 'selected' : '' }}>Daily
                                                Home
                                                Delivery
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 my-2">
                                        <label class="" for="customer_id">ক্রেতা</label>
                                        <select class="form-control " name="customer_id" id="customer_id">
                                            <option value="">একটি নির্বাচন করুন</option>

                                        </select>
                                    </div>
                                    @php
                                        $defaultStartDate = now()->startOfMonth()->toDateString();
                                        $selectedDate = old('start_date', request('start_date')) ?: $defaultStartDate;
                                        $selectedLastDate =
                                            old('end_date', request('end_date')) ?: now()->toDateString();
                                    @endphp

                                    <div class="col-lg-6 my-2">
                                        <label for="start_date">শুরুর তারিখ</label>
                                        <input value="{{ $selectedDate }}" type="date" class="form-control"
                                            name="start_date" />
                                    </div>


                                    <div class="col-lg-6 my-2">
                                        <label class="" for="end_date">শেষ তারিখ</label>
                                        <input value="{{ $selectedLastDate }}" type="date" class="form-control"
                                            name="end_date" />
                                    </div>



                                </div>
                                <div class="d-flex">
                                    <div>
                                        <button class="btn btn-success " name="action" value="print" type="submit">
                                            <i class="fas fa-print"></i> প্রিন্ট
                                        </button>
                                    </div>
                                    <div class=" mb-3 d-flex align-items-end mx-2">
                                        <button type="submit" class="btn btn-warning " name="action" value="view">
                                            <i class="fa fa-eye"></i> দেখুন
                                        </button>
                                    </div>
                                    <div class=" mb-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-info" name="action" value="message">
                                            <i class="fa fa-eye"></i> বার্তা
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>





                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- View modal start --}}
@endsection

@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $(document).ready(function() {
                $('form').on('submit', function(e) {
                    // Check if the customer is selected
                    if ($('#customer_id').val() === '') {
                        alert('অনুগ্রহ করে একজন গ্রাহক নির্বাচন করুন।');
                        e.preventDefault(); // Prevent form submission if no customer is selected
                        return false; // Ensure it stops here and doesn't proceed further
                    }
                    // Allow the form to submit if the customer is selected
                });
            });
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
        $(document).ready(function() {
            $('#fillter_party_type').on('change', function() {
                let partyType = $(this).val();
                let selectedCustomerId =
                    "{{ old('filter_customer_id', request('filter_customer_id')) }}"; // Preselected value for floor


                if (partyType) {
                    $.ajax({
                        url: '/get-milk-customer/' + partyType,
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
                                    '" ' + isSelected + '>' + value.name +
                                    '</option>');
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_message_error'))
                var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                errorModal.show();
            @endif
        });
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_message'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });
    </script>
@endpush
