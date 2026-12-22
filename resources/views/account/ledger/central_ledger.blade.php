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
                            {{-- <div class="col-lg-3 input-parent-div">
                                <label class="input-label-div" for="start_date"> ফান্ড</label>
                                <select name="fund_id" id="fund_id" class="form-control input-div-height">
                                    <option value="">ফান্ড নির্বাচন করুন</option>
                                    @foreach ($fund_data as $data)
                                        <option value="{{ $data->id }}">{{ $data->name }}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                            <div class="col-lg-3 input-parent-div">
                                <label class="input-label-div" for="start_date">শুরুর তারিখ</label>
                                <input type="date" class="form-control input-div-height" name="start_date"
                                    id="start_date" value="@php echo date('Y-m-d') @endphp" />
                            </div>
                            <div class="col-lg-3 input-parent-div">
                                <label class="input-label-div" for="end_date">শেষ তারিখ</label>
                                <input type="date" class="form-control input-div-height" name="end_date" id="end_date"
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

<script>
    function viewLedger() {
        $('#main-table').hide();
        $('.btn-warning').hide();
        // var fund_id = document.getElementById('fund_id').value;
        var start_date = document.getElementById('start_date').value;
        var end_date = document.getElementById('end_date').value;
        var url = "{{ route('central-ledger-list') }}"

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                start_date,
                end_date,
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
