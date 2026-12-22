@extends('layouts.app')
<style>

</style>
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">

                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                তহবিল স্থানান্তর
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
                        </div> <!-- /.card-body -->
                        <div class="card-body p-3">
                            <form action="{{ route('fund-transfer-store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-parent-div my-2 border">
                                            <label class="input-label-div" for="from_fund">তহবিল থেকে</label>
                                            <select name="from_fund_id" id="from_fund" class="form-control input-div-height"
                                                required onchange="showFromBankInfo()">
                                                <option value="">একটি তহবিল নির্বাচন করুন</option>
                                                @foreach ($fund_types as $fund)
                                                    <option value="{{ $fund->id }}">{{ $fund->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-parent-div my-2 border">
                                            <label for="" class="from_bank input-label-div">ব্যাংক</label>
                                            <select name="from_bank_id" id="from_bank_id"
                                                class="input-div-height form-control from_bank" onchange="filterAccount()">
                                                <option value="">একটি ব্যাংক নির্বাচন করুন</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-parent-div my-2 border">
                                            <label for="account" class="from_bank input-label-div">অ্যাকাউন্ট </label>
                                            <select name="from_acc_no" id="from_account_id"
                                                class="input-div-height form-control from_bank">
                                                <option value="">একটি অ্যাকাউন্ট নির্বাচন করুন</option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->account_no }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-parent-div my-3 border">
                                            <label for="" class="input-label-div">তহবিল সংগ্রহ</label>
                                            <select name="to_fund_id" id="to_fund"
                                                class="input-div-height form-control input-div-height" required
                                                onchange="showToBankInfo()">
                                                <option value="">একটি তহবিল নির্বাচন করুন </option>
                                                @foreach ($fund_types as $fund)
                                                    <option value="{{ $fund->id }}">{{ $fund->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-parent-div my-3 border">
                                            <label for="to_bank" class="to_bank input-label-div">ব্যাংক</label>
                                            <select name="to_bank_id" id="to_bank"
                                                class="input-div-height form-control to_bank" onchange="filtertoAccount()">
                                                <option value="">একটি ব্যাংক নির্বাচন করুন</option>
                                                @foreach ($banks as $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-parent-div my-3 border">
                                            <label for="account-to" class="to_bank input-label-div">অ্যাকাউন্ট</label>
                                            <select name="to_acc_no" id="account-to"
                                                class="input-div-height form-control to_bank">
                                                <option value="">একটি অ্যাকাউন্ট নির্বাচন করুন</option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->account_no }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-parent-div my-3 border">
                                            <label for="" class="input-label-div">স্থানান্তরের পরিমাণ</label>
                                            <input type="number" class="input-div-height form-control" name="amount"
                                                placeholder="স্থানান্তরের পরিমাণ লিখুন" required>
                                        </div>
                                        <div class="input-parent-div my-3 border">
                                            <label for="" class="input-label-div"> স্থানান্তরের তারিখ </label>
                                            <input type="date" name="date" class="input-div-height form-control"
                                                value="{{ date('Y-m-d') }}" required>
                                        </div>
                                        <div class="input-parent-div my-3 border">

                                            <label for="" class="input-label-div"> বিশদ বিবরণ </label>
                                            <input type="text" name="particulars" placeholder="বিশদ বিবরণ"
                                                class="input-div-height form-control" value="" required>
                                        </div>
                                        <label for="" class="mt-2"> সংযুক্তি </label>
                                        <input type="file" name="attachment" placeholder="" class="mt-2"
                                            value="" required>
                                    </div>
                                </div>
                                <div class="row text-center mt-4">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success col-sm-3">স্থানান্তর</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @push('script_js')
        <script>
            $(document).ready(function() {
                $('.from_bank').hide();
                $('.to_bank').hide();
            });

            function showFromBankInfo() {
                var fund_id = document.getElementById('from_fund').value;
                console.log(fund_id);
                if (fund_id == 1) {
                    $('.from_bank').show();
                } else {
                    $('.from_bank').hide();
                }

            }

            function showToBankInfo() {
                var fund_id = document.getElementById('to_fund').value;
                if (fund_id == 1) {
                    $('.to_bank').show();

                } else {
                    $('.to_bank').hide();
                }
            }

            function filterAccount() {
                var bank_id = document.getElementById('from_bank_id').value;
                var url = "{{ route('filter-bank-fund') }}";
                $.ajax({
                    type: "GET",
                    url: url,
                    data: {
                        bank_id
                    },
                    success: function(data) {
                        $('#from_account_id').html('<option value="">একটি নির্বাচন করুন</option>');
                        $.each(data, function(key, value) {
                            $('#from_account_id').append('<option value="' + value.id + '">' + value
                                .account_no +
                                '</option>');
                        });
                    },
                });
            }

            function filtertoAccount() {
                var bank_id = document.getElementById('to_bank').value;
                var url = "{{ route('filter-bank-fund') }}";
                $.ajax({
                    type: "GET",
                    url: url,
                    data: {
                        bank_id
                    },
                    success: function(data) {
                        $('#account-to').html('<option value="">একটি নির্বাচন করুন</option>');
                        $.each(data, function(key, value) {
                            $('#account-to').append('<option value="' + value.id + '">' + value.account_no +
                                '</option>');
                        });
                    },
                });
            }
        </script>
    @endpush
