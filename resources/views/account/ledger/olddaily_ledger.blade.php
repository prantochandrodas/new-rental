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
                            <div class="col-lg-3 input-parent-div">
                                <label class="input-label-div" for="start_date"> ফান্ড</label>
                                <select name="fund_id" id="fund_id" class="form-control input-div-height">
                                    <option value="">ফান্ড নির্বাচন করুন</option>
                                    @foreach ($fund_data as $data)
                                        <option value="{{ $data->id }}">{{ $data->name }}</option>
                                    @endforeach
                                </select>
                            </div>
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
                            <div class="col-lg-2  mb-3 d-flex align-items-end">
                                @php $date = date('d/m/Y'); @endphp
                                <button
                                    class="mt-2  btn btn-warning "onClick="document.title = '{{ $company_name }}-Daily Ledger-{{ $date }}'; printArea('printableArea');"><i
                                        class="fa fa-print" aria-hidden="true"></i> প্রিন্ট</button>
                            </div>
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
    <div id="printableArea">
        <div class="container" style="margin-top: 80px" id="main-table">
            <div class="row text-center">
                <div class="col-sm-12">
                    <h2>{{ $company_name }}</h2>
                    <h5><strong>আয় ব্যয় রিপোর্ট</strong></h5>
                    <h6>{{ $date }}</h6>
                </div>
            </div>
            <div class="row" style="margin-top: 20px">
                <div class="col-sm-12">
                    <table class="table table-bordered">
                        <thead class="">
                            <tr>
                                <th>তারিখ</th>
                                <th>বিবরণ</th>
                                <th>গ্রহণ</th>
                                <th>ভাউচার নং</th>
                                <th>পেমেন্ট</th>
                                <th>ভাউচার নং</th>
                                <th>ব্যালেন্স </th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                                $total_expense = 0;
                                $total_receive = 0;
                                $final_total = 0;
                                $advanceTotal = 0;
                            @endphp
                            @if ($prev_balance)
                                <tr>
                                    <td>{{ date('d/m/Y', strtotime(date('Y-m-d'))) }}</td>
                                    <td>Cash From {{ date('d/m/Y', strtotime($formattedPreviousDate)) }}</td>
                                    <td class="text-right">{{ $prev_balance }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-right">@php
                                        $total += $prev_balance;
                                        $total_receive += $prev_balance;
                                    @endphp {{ $total }}</td>
                                </tr>
                            @endif
                            {{-- @dd($rental_incomes) --}}
                            @if ($rental_incomes)
                                @foreach ($rental_incomes as $income)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime(date('Y-m-d'))) }}</td>
                                        @if ($income->advance_deduction > 0)
                                            <td>
                                                {{ $income->renter ? $income->renter->name : '' }}
                                                অগ্রিম কর্তন
                                            </td>
                                        @else
                                            <td>
                                                {{ $income->renter ? $income->renter->name : '' }}
                                                ভাড়া বিল গ্রহণ
                                            </td>
                                        @endif
                                        @if ($income->advance_deduction == 0)
                                            <td class="text-right">{{ $income->amount }}</td>
                                            <td>
                                                @if ($income->bill)
                                                    {{ $income->bill->invoice_no }}
                                                @endif
                                            </td>
                                        @else
                                            <td></td>
                                            <td></td>
                                        @endif

                                        @if ($income->advance_deduction !== 0)
                                            <td class="text-right">{{ $income->advance_deduction }}</td>
                                            <td>
                                                @if ($income->bill)
                                                    {{ $income->bill->invoice_no }}
                                                @endif
                                            </td>
                                        @else
                                            <td></td>
                                            <td></td>
                                        @endif
                                        <td class="text-right">
                                            @if ($income->advance_deduction > 0)
                                                @php
                                                    $total -= $income->advance_deduction;
                                                    $total_receive -= $income->advance_deduction;
                                                @endphp
                                            @else
                                                @php
                                                    $total += $income->amount;
                                                    $total_receive += $income->amount;
                                                @endphp
                                            @endif {{ $total }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif

                            @if ($incomes)
                                @foreach ($incomes as $income)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime(date('Y-m-d'))) }}</td>
                                        <td>{{ $income->head ? $income->head->head_name : '' }}</td>
                                        <td class="text-right">{{ $income->amount }}</td>
                                        <td>
                                            @if ($income->voucher_no)
                                                {{ $income->voucher_no }}
                                            @endif
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">@php
                                            $total += $income->amount;
                                            $total_receive += $income->amount;
                                        @endphp {{ $total }}</td>
                                    </tr>
                                @endforeach
                            @endif
                            @if ($land_sale)
                                @foreach ($land_sale as $v_land_payment)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime(date('Y-m-d'))) }}</td>
                                        <td>{{ $v_land_payment->remarks }}</td>
                                        <td class="text-right">{{ $v_land_payment->amount }}</td>
                                        <td>
                                            @if ($v_land_payment->voucher_no)
                                                {{ $v_land_payment->voucher_no }}
                                            @endif
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">@php
                                            $total += $v_land_payment->amount;
                                            $total_receive += $v_land_payment->amount;
                                        @endphp {{ $total }}</td>
                                    </tr>
                                @endforeach
                            @endif
                            @if ($fund_transfer)
                                @foreach ($fund_transfer as $transfer)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($transfer->transaction_date)) }}</td>
                                        <td>{{ $transfer->particulars }}</td>
                                        <td class="text-right">{{ $transfer->transaction_amount }}</td>
                                        <td class="text-right">{{ $transfer->voucher_no }}</td>
                                        <td></td>
                                        <td></td>
                                        @php
                                            $total += $transfer->transaction_amount;
                                            $total_receive += $transfer->transaction_amount;
                                        @endphp
                                        <td class="text-right">{{ $total }}</td>
                                    </tr>
                                @endforeach
                            @endif
                            @if ($debit_fund_transfer)
                                @foreach ($debit_fund_transfer as $debit)
                                    <tr>
                                        <td>
                                            {{ date('d/m/Y', strtotime($debit->transaction_date)) }}
                                        </td>
                                        <td>
                                            {{ $debit->particulars }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">

                                            {{ $debit->transaction_amount }}
                                            @php
                                                $total -= $debit->transaction_amount;
                                                $total_expense += $debit->transaction_amount;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $debit->voucher_no }}
                                        </td>
                                        <td class="text-right">
                                            {{ $total }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            @if ($expenses)
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td>
                                            {{ date('d/m/Y', strtotime($expense->payment_date)) }}
                                        </td>
                                        <td>
                                            {{ $expense->head ? $expense->head->head_name : '' }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">

                                            {{ $expense->amount }}
                                            @php
                                                $total -= $expense->amount;
                                                $total_expense += $expense->amount;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $expense->voucher_no }}
                                        </td>
                                        <td class="text-right">
                                            {{ $total }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif

                            @if ($payments)
                                @foreach ($payments as $v_payment)
                                    <tr>
                                        <td>
                                            {{ date('d/m/Y', strtotime($v_payment->payment_date)) }}
                                        </td>
                                        <td>
                                            {{ $v_payment->remarks }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">

                                            {{ $v_payment->amount }}
                                            @php
                                                $total -= $v_payment->amount;
                                                $total_expense += $v_payment->amount;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $v_payment->voucher_no }}
                                        </td>
                                        <td class="text-right">
                                            {{ $total }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            {{-- @if ($bank_income)
                    @foreach ($bank_income as $v_income)
                        <tr>
                            <td>{{date('d/m/Y',strtotime(date('Y-m-d')))}}</td>
                            <td>{{$v_income->remarks}}</td>
                            <td class="text-right">{{$v_income->amount}}</td>
                            <td>@if ($v_income->voucher_no){{$v_income->voucher_no}}@endif</td>
                            <td></td>
                            <td></td>
                            <td class="text-right"></td>
                        </tr>
                    @endforeach
                    @endif
                    @if ($bank_fund_transfer)
                    @foreach ($bank_fund_transfer as $v_bank_trnasfer)
                        <tr>
                            <td>{{date('d/m/Y',strtotime($v_bank_trnasfer->transaction_date))}}</td>
                            <td>{{$v_bank_trnasfer->particulars}}</td>
                            <td></td>
                            <td></td>
                            <td class="text-right">{{$transfer->transaction_amount}}</td>
                            <td class="text-right">{{$transfer->voucher_no}}</td>

                            <td class="text-right"></td>
                        </tr>
                    @endforeach
                @endif
                    @if ($bank_expense)
                        @foreach ($bank_expense as $v_expense)
                        <tr>
                            <td>
                                {{date('d/m/Y',strtotime($v_expense->payment_date))}}
                            </td>
                            <td>
                                {{$v_expense->remarks}}
                            </td>
                            <td></td>
                            <td></td>
                            <td  class="text-right">
                                {{$v_expense->amount}}

                            </td>
                            <td  class="text-right">
                                {{$v_expense->voucher_no}}
                            </td>
                            <td  class="text-right">

                            </td>
                            </tr>
                        @endforeach
                    @endif --}}

                        </tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th></th>
                                <th class="text-right">{{ $total_receive }}</th>
                                <th></th>
                                <th class="text-right">{{ $total_expense }}</th>
                                <th></th>
                                <th class="text-right">{{ $total }}</th>
                            </tr>
                        </tfoot>
                    </table>
                    <table class="table table-bordered col-sm-6"
                        style="margin-top: 50px; margin-bottom:10px;margin-left:50%;">
                        <thead>
                            <tr>
                                <th colspan="2" class="text-right">মোট প্রাপ্তি</th>
                                <th class="text-right">{{ $total_receive }}</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-right">মোট পেমেন্ট</th>
                                <th class="text-right">{{ $total_expense }}</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-right">ক্যাশ ইন হ্যান্ড</th>
                                <th class="text-right">{{ $total }}</th>
                            </tr>
                            {{-- <tr>
                            <th colspan="2" class="text-right">Payment For Advance</th>
                            <th class="text-right">@if ($advanceexpense) @php $advanceTotal += $advanceexpense;  @endphp {{$advanceexpense}} @endif </th>
                        </tr>
                        <tr>
                            <th colspan="2" class="text-right">Cash in Hand Actual</th>
                            <th class="text-right">@php $final_total = $total - $advanceTotal  @endphp {{$final_total}}</th>
                        </tr> --}}
                        </thead>
                    </table>

                </div>
            </div>

            <div class="row mt-5">
                <div class="col-sm-4">
                    <p>প্রস্তুত করেছেন</p>
                </div>
                <div class="col-sm-4">
                    <p>পরীক্ষা করেছেন</p>
                </div>
                <div class="col-sm-4">
                    <p>অনুমোদন করেছেন</p>
                </div>
            </div>
        </div>
    </div>


@endsection

<script>
    function viewLedger() {
        $('#main-table').hide();
        $('.btn-warning').hide();
        var fund_id = document.getElementById('fund_id').value;
        var start_date = document.getElementById('start_date').value;
        var end_date = document.getElementById('end_date').value;
        var url = "{{ route('ledger-list') }}"

        $.ajax({
            type: 'GET',
            url: url,
            data: {
                start_date,
                end_date,
                fund_id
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
