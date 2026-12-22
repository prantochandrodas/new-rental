@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            আয় ব্যয় রিপোর্ট
                        </h3>
                    </div> <!-- /.card-body -->

                    <div class="card-body p-3">
                        {{-- <form action="{{ route('ledger-list') }}" method="get"> --}}
                        <div class="row pb-3">
                            <div class="col-lg-3  my-2">
                                <label class="" for="party_type">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                                <select class="form-control" name="party_type" id="party_type">
                                    <option value="">ডিস্ট্রিবিউশন পার্টি টাইপ নির্বাচন করুন</option>
                                    <option value="4"
                                        {{ old('party_type', request('party_type')) == 4 ? 'selected' : '' }}>
                                        Credit
                                        Sale Shop
                                    </option>
                                    <option value="5"
                                        {{ old('party_type', request('party_type')) == 5 ? 'selected' : '' }}>
                                        Credit
                                        Whole Sale
                                    </option>
                                    <option value="6"
                                        {{ old('party_type', request('party_type')) == 6 ? 'selected' : '' }}>
                                        Daily
                                        Home
                                        Delivery
                                    </option>
                                    <option value="100"
                                        {{ old('party_type', request('party_type')) == 100 ? 'selected' : '' }}>
                                        Cow Sale
                                    </option>
                                </select>
                            </div>
                            <div class="col-lg-3 my-2">
                                <label class="" for="customer_id">ক্রেতা</label>
                                <select class="form-control " name="customer_id" id="customer_id">
                                    <option value="">একটি নির্বাচন করুন</option>

                                </select>
                            </div>
                            <div class="col-lg-3 my-2">
                                <label class="" for="start_date">শুরুর তারিখ</label>
                                <input type="date" class="form-control" name="start_date" id="start_date"
                                    value="@php echo date('Y-m-d') @endphp" />
                            </div>
                            <div class="col-lg-3 my-2">
                                <label class="" for="end_date">শেষ তারিখ</label>
                                <input type="date" class="form-control" name="end_date" id="end_date"
                                    value="@php echo date('Y-m-d') @endphp" />
                            </div>
                            <div class="col-lg-1 mb-3 d-flex align-items-end">
                                <button class="btn btn-success btn-block" onclick="viewLedger();">
                                    <i class="fa fa-search"></i> সার্চ
                                </button>
                            </div>
                            {{-- <div class="col-lg-2  mb-3 d-flex align-items-end">
                                @php $date = date('d/m/Y'); @endphp
                                <button
                                    class="mt-2  btn btn-warning "onClick="document.title = '{{ $company_name }}-Daily Ledger-{{ $date }}'; printArea('printableArea');"><i
                                        class="fa fa-print" aria-hidden="true"></i> প্রিন্ট</button>
                            </div> --}}
                        </div>
                        {{-- </form> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="wrapper">

    </div>
    <div class="row">
        <div class="col-md-12 text-right">

        </div>
    </div>
@endsection
@push('script_js')
    <script>
        $(document).ready(function() {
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
                                    '" data-due="' + value.due_amount + '" ' +
                                    isSelected + '>' + value.name + '</option>');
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
@endpush
<script>
    function viewLedger() {
        $('#main-table').hide();
        $('.btn-warning').hide();
        // var fund_id = document.getElementById('fund_id').value;
        var start_date = document.getElementById('start_date').value;
        var end_date = document.getElementById('end_date').value;
        let customerId = document.getElementById('customer_id').value;
        var url = "{{ route('customer.ledger.list') }}"
        if (!customerId) {
            alert('অনুগ্রহ করে ক্রেতা নির্বাচন করুন!');
            return; // Stop execution if no customer is selected
        }
        $.ajax({
            type: 'GET',
            url: url,
            data: {
                start_date,
                end_date,
                customerId
            },
            success: function(data) {
                $('#wrapper').html(data);
            }
        });
    }
</script>

<script>
    function printArea(divId) {
        var printContents = document.getElementById(divId).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;
    }
</script>
