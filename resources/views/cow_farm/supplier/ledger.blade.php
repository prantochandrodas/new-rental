@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            সরবরাহকারী লেজার
                        </h3>
                    </div>
                    <div class="card-body p-3">
                        <div class="row pb-3">

                            {{-- Supplier Select --}}
                            <div class="col-md-3">
                                <label for="supplier_id" class="form-label mb-1">সরবরাহকারী</label>
                                <select id="supplier_id" name="supplier_id" class="form-control form-select-sm">
                                    <option value="">Select One</option>
                                    @foreach ($suppliers as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('supplier_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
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

<script>
    function viewLedger() {
        var supplier_id = document.getElementById('supplier_id').value;
        var from_date = document.getElementById('from_date').value;
        var to_date = document.getElementById('to_date').value;

        if (!supplier_id) {
            alert('অনুগ্রহ করে একটি সরবরাহকারী নির্বাচন করুন।');
            return;
        }

        var url = "{{ route('supplier-ledger-list') }}";

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                supplier_id: supplier_id,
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
