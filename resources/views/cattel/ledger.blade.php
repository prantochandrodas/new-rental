@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            গবাদি পশু লেজার
                        </h3>
                    </div>
                    <div class="card-body p-3">
                        <div class="row pb-3">

                            {{-- Cattle Select --}}
                            <div class="col-md-3">
                                <label for="cattel_id" class="form-label mb-1">গবাদি পশু</label>
                                <select id="cattel_id" name="cattel_id" class="form-control form-select-sm "
                                    onchange="setCattelDates()">
                                    <option value="">Select One</option>
                                    @foreach ($cattels as $item)
                                        <option value="{{ $item->id }}" data-purchase-date="{{ $item->purchase_date }}"
                                            data-dob="{{ $item->date_of_birth }}"
                                            {{ old('cattel_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- From Date --}}
                            <div class="col-md-2">
                                <label for="from_date" class="form-label mb-1">শুরুর তারিখ</label>
                                <input type="date" id="from_date" name="from_date" class="form-control form-control-sm"
                                    value="{{ date('Y-01-01') }}">
                            </div>

                            {{-- To Date --}}
                            <div class="col-md-2">
                                <label for="to_date" class="form-label mb-1">শেষ তারিখ</label>
                                <input type="date" id="to_date" name="to_date" class="form-control form-control-sm"
                                    value="{{ date('Y-m-d') }}">
                            </div>

                            {{-- Search Button --}}
                            <div class="col-lg-1 d-flex align-items-end">
                                <button class="btn btn-success btn-block" onclick="viewLedger();">
                                    <i class="fa fa-search"></i> সার্চ
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="wrapper"></div>
@endsection


@push('script_js')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#cattel_id').select2({
                width: '100%',
                placeholder: 'Select One'
            }).on('change', setCattelDates);
        });
    </script>
    <script>
        function setCattelDates() {
            let select = document.getElementById('cattel_id');
            let option = select.options[select.selectedIndex];

            let purchaseDate = option.getAttribute('data-purchase-date');
            let dob = option.getAttribute('data-dob');

            let fromDate = purchaseDate ? purchaseDate : dob;

            if (fromDate) {
                document.getElementById('from_date').value = fromDate;
            }

            // always set to today's date
            let today = new Date().toISOString().split('T')[0];
            document.getElementById('to_date').value = today;
        }

        function viewLedger() {
            $('#main-table').hide();
            $('.btn-warning').hide();

            var cattel_id = document.getElementById('cattel_id').value;
            var from_date = document.getElementById('from_date').value;
            var to_date = document.getElementById('to_date').value;

            if (!cattel_id) {
                alert('অনুগ্রহ করে একটি গবাদি পশু নির্বাচন করুন।');
                return;
            }

            var url = "{{ route('cattel-ledger-list') }}";

            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    cattel_id: cattel_id,
                    from_date: from_date,
                    to_date: to_date,
                },
                success: function(data) {
                    $('#wrapper').html(data);
                },
                error: function() {
                    $('#wrapper').html(
                        '<div class="alert alert-danger mt-2">ডেটা লোড করতে সমস্যা হয়েছে।</div>');
                }
            });
        }

        function printArea(divId) {
            var printContents = document.getElementById(divId).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }
    </script>
@endpush
