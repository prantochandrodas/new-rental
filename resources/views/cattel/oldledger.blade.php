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
                            <div class="col-md-3">
                                <label for="cattel_id" class="form-label mb-1">
                                    গবাদি পশু</label>
                                <select id="cattel_id" name="cattel_id" class="form-control form-select-sm">
                                    <option value=""> Select One</option>
                                    @foreach ($cattels as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('cattel_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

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
        var cattel_id = document.getElementById('cattel_id').value;
        var url = "{{ route('cattel-ledger-list') }}"

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                cattel_id,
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
