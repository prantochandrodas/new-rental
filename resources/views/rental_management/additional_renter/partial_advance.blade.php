@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                আংশিক অগ্রিম প্রদান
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

                    </div> <!-- /.card-body -->
                    <div class="card-body">
                        <form action="{{ route('store_partial_advnce') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">

                                <!-- Resident Information Section -->
                                <div class="section-heading mb-4">
                                    <h4 class="text-center font-weight-bold"> আংশিক অগ্রিম প্রদান</h4>
                                    <hr class="w-25 mx-auto">
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="input-label-div" for="renter_id">বাসিন্দার :-<i
                                                class="text-danger">*</i></label>
                                        <select name="renter_id" id="renter_id"
                                            class="form-control input-div-height form-select" required>
                                            <option value="">একটি নির্বাচন করুন</option>
                                            @foreach ($renter_data as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if (auth()->user()->role == 'SuperAdmin')
                                        <div class="col-lg-6 mb-3 input-parent-div">
                                            <label class="form-label input-label-div">নির্ধারিত অগ্রিম<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" class="form-control input-div-height" name="total_advance"
                                                id="total_advance" placeholder="নির্ধারিত অগ্রিম" required>
                                        </div>
                                    @else
                                        <div class="col-lg-6 mb-3 input-parent-div">
                                            <label class="form-label input-label-div">নির্ধারিত অগ্রিম<i
                                                    class="text-danger">*</i></label>
                                            <input type="number" class="form-control input-div-height" id="total_advance"
                                                placeholder="নির্ধারিত অগ্রিম" disabled>
                                            <input type="hidden" class="form-control input-div-height"
                                                name="hidden_total_advance" id="hidden_total_advance">
                                        </div>
                                    @endif
                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">মোট অগ্রিম বকেয়া<i
                                                class="text-danger">*</i></label>
                                        <input type="number" class="form-control input-div-height" name="total_due"
                                            id="total_due" placeholder="অগ্রিম বকেয়া" disabled>
                                    </div>
                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">অগ্রিম পরিশোধ<i
                                                class="text-danger">*</i></label>
                                        <input type="number" class="form-control input-div-height" name="paid_amount"
                                            id="paid_amount" placeholder="অগ্রিম পরিশোধ">
                                    </div>
                                    <div class="col-lg-6 mb-3 input-parent-div">
                                        <label class="form-label input-label-div">তারিখ<i class="text-danger">*</i></label>
                                        <input type="date" class="form-control input-div-height" name="date"
                                            id="date" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                                    </div>

                                    <!-- Submit Section -->
                                    <div class="col-lg-12 mb-3 text-center">
                                        <button type="submit" class="btn btn-success text-center col-md-12 mb-3">
                                            <i class="fa fa-check"></i> সংরক্ষণ করুন
                                        </button>
                                    </div>
                                </div>
                        </form>

                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script_js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#renter_id').on('change', function() {

            let renterId = $(this).val();

            if (renterId) {
                $.ajax({
                    url: `/get-additional-renter-advance/${renterId}`,
                    type: 'GET',
                    success: function(response) {
                        $('#total_advance').val(response.total_advance);
                        $('#hidden_total_advance').val(response.total_advance);
                        $('#total_due').val(response.due);
                    },
                    error: function() {
                        alert('রেন্ডার ডেটা পাওয়া যায়নি!');
                    }
                });
            } else {
                $('#total_advance').val('');
                $('#hidden_total_advance').val('');
                $('#total_due').val('');
            }
        });
    </script>
@endpush
