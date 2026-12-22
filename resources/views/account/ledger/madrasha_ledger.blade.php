@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                          মাদ্রাসা   আয় ব্যয় রিপোর্ট
                        </h3>
                    </div>

                    <div class="card-body p-3">
                        @php
                            $defaultDate = now()->format('Y-m-d');
                        @endphp
                        <div class="row pb-3">
                            <div class="col-lg-3 input-parent-div">
                                <label class="input-label-div" for="start_date">শুরুর তারিখ</label>
                                <input type="date" class="form-control input-div-height" name="start_date"
                                    id="start_date" value="{{ $defaultDate }}" />
                            </div>
                            <div class="col-lg-3 input-parent-div">
                                <label class="input-label-div" for="end_date">শেষ তারিখ</label>
                                <input type="date" class="form-control input-div-height" name="end_date" id="end_date"
                                    value="{{ $defaultDate }}" />
                            </div>
                            <div class="col-lg-1 mb-3 d-flex align-items-end">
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
        var url = "{{ route('madrasha.ledger.list') }}"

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
