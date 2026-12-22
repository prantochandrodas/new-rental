<style>
    .table>tbody>tr>td,
    .table>tbody>tr>th,
    .table>tfoot>tr>td,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>thead>tr>th {
        padding: 5px;
        line-height: 1.42857143;
        vertical-align: top;
        border-top: 0px solid #ddd;
        text-align: left !important;
        font-size: 18px;
    }
</style>
<div class="row">
    @php $date = date('d/m/Y'); @endphp
    <div class="col-md-12 text-right">
        <button class="mt-2 col-sm-1 btn btn-warning"
            onClick="document.title = '{{ $company_name }}-Daily Ledger-{{ $date }}'; printDiv('printableArea'); "
            style="margin-right:100px"> <i class="fa fa-print"></i> Print </button>
    </div>
</div>

<div id="printableArea">

    @if ($fund_id != null)
        <div class="container" style="margin-top: 50px">
            <div class="row text-center">
                <div class="col-sm-12">
                    <h2>{{ $company_name }}</h2>
                    <h5><strong> {{ $fund_name }} Ledger Report</strong></h5>
                    <h6>{{ date('d/m/Y', strtotime($start_date)) }} - {{ date('d/m/Y', strtotime($end_date)) }}</h6>
                </div>
            </div>
            {{-- @if (auth()->user()->role == 'SuperAdmin' || auth()->user()->role == 'Admin') --}}
            <div class="row" style="margin-top: 20px">
                <div class="col-sm-12">
                    <table class="table table-bordered">
                        <thead class="">
                            <tr>
                                <th>Date</th>
                                <th>Particulars</th>
                                <th>Receive</th>
                                <th>V.NO.</th>
                                <th>Payment</th>
                                <th>V.NO.</th>
                                <th>Balance</th>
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
                            @if ($fund_prev_balance)
                                <tr>
                                    <td>{{ date('d/m/Y', strtotime($start_date)) }}</td>
                                    <td>{{ $fund_name }} Balance From
                                        {{ date('d/m/Y', strtotime($formattedPreviousDate)) }}</td>
                                    <td class="text-right">{{ $fund_prev_balance }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-right">@php
                                        $total += $fund_prev_balance;
                                        $total_receive += $fund_prev_balance;
                                    @endphp {{ $total }}</td>
                                </tr>
                            @endif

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
                                        <td>{{ $income->head ? $item->head->name : '' }}</td>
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
                                        <td>{{ date('d/m/Y', strtotime($v_land_payment->pay_date)) }}</td>
                                        <td>{{ $v_land_payment->remarks }}</td>
                                        <td class="text-right">{{ $v_land_payment->amount }}</td>
                                        <td class="text-right">{{ $v_land_payment->voucher_no }}</td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">@php
                                            $total += $v_land_payment->amount;
                                            $total_receive += $v_land_payment->amount;
                                        @endphp {{ $total }}</td>
                                    </tr>
                                @endforeach
                            @endif

                            @if ($credit_fund_transfer)
                                @foreach ($credit_fund_transfer as $transfer)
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
                                @foreach ($debit_fund_transfer as $debit_transfer)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($debit_transfer->transaction_date)) }}</td>
                                        <td>{{ $debit_transfer->particulars }}</td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">{{ $debit_transfer->transaction_amount }}</td>
                                        <td class="text-right">{{ $debit_transfer->voucher_no }}</td>
                                        @php
                                            $total -= $debit_transfer->transaction_amount;
                                            $total_expense += $debit_transfer->transaction_amount;
                                        @endphp
                                        <td class="text-right">{{ $total }}</td>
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
                                            {{ $expense->remarks }}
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
                                <th colspan="2" class="text-right">Total Receive</th>
                                <th class="text-right">{{ $total_receive }}</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-right">Total Payment</th>
                                <th class="text-right">{{ $total_expense }}</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-right">Total Balance</th>
                                <th class="text-right">{{ $total }}</th>
                            </tr>
                            @if ($advanceexpense)
                                <tr>
                                    <th colspan="2" class="text-right">Payment For Advance</th>
                                    <th class="text-right">@php $advanceTotal += $advanceexpense;  @endphp {{ $advanceexpense }} </th>
                                </tr>
                                <tr>
                                    <th colspan="2" class="text-right">Cash in Hand Actual</th>
                                    <th class="text-right">@php $final_total = $total - $advanceTotal  @endphp {{ $final_total }}</th>
                                </tr>
                            @endif

                        </thead>
                    </table>

                </div>
            </div>

            {{-- @endif --}}

            <div class="row mt-5 mb-5">
                <div class="col-sm-4">
                    <p>Prepared By</p>
                </div>
                <div class="col-sm-4">
                    <p>Checked By</p>
                </div>
                <div class="col-sm-4">
                    <p>Approved By</p>
                </div>
            </div>
        </div>
    @else
        <div class="container" style="margin-top: 50px">
            <div class="row text-center">
                <div class="col-sm-12">
                    <h2>{{ $company_name }}</h2>
                    <h5><strong> আয় ব্যয় রিপোর্ট</strong></h5>
                    <h6>{{ date('d/m/Y', strtotime($start_date)) }} - {{ date('d/m/Y', strtotime($end_date)) }}</h6>
                </div>
            </div>
            {{-- @if (auth()->user()->role == 'SuperAdmin' || auth()->user()->role == 'Admin') --}}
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
                                $bank_payment = 0;
                                $bank_receive = 0;
                                $bank_total = 0;
                            @endphp
                            @if ($prev_balance)
                                <tr>
                                    <td>{{ date('d/m/Y', strtotime($start_date)) }}</td>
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
                                        @if ($income->advance_deduction <= 0)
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

                                        @if ($income->advance_deduction > 0)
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
                                            @endif

                                            {{ $total }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            {{-- @dd($incomes) --}}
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
                                        <td>{{ date('d/m/Y', strtotime($v_land_payment->pay_date)) }}</td>
                                        <td>{{ $v_land_payment->remarks }}</td>
                                        <td class="text-right">{{ $v_land_payment->amount }}</td>
                                        <td class="text-right">{{ $v_land_payment->voucher_no }}</td>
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
                            @if ($cash_debit_transfer)
                                @foreach ($cash_debit_transfer as $debit_transfer)
                                    <tr>
                                        <td>
                                            {{ date('d/m/Y', strtotime($debit_transfer->transaction_date)) }}
                                        </td>
                                        <td>
                                            {{ $debit_transfer->particulars }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">
                                            {{ $debit_transfer->transaction_amount }}
                                            @php
                                                $total -= $debit_transfer->transaction_amount;
                                                $total_expense += $debit_transfer->transaction_amount;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $debit_transfer->voucher_no }}
                                        </td>
                                        <td class="text-right">
                                            {{ $total }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            @if ($expenses)
                                @foreach ($expenses as $t_expense)
                                    <tr>
                                        <td>
                                            {{ date('d/m/Y', strtotime($t_expense->payment_date)) }}
                                        </td>
                                        <td>
                                            {{ $t_expense->head ? $t_expense->head->head_name : '' }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">
                                            {{ $t_expense->amount }}
                                            @php
                                                $total -= $t_expense->amount;
                                                $total_expense += $t_expense->amount;
                                            @endphp
                                        </td>
                                        <td class="text-right">
                                            {{ $t_expense->voucher_no }}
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

                            @if ($bank_income)
                                @foreach ($bank_income as $v_income)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($v_income->payment_date)) }}</td>
                                        <td>{{ $v_income->remarks }}</td>
                                        <td class="text-right">{{ $v_income->amount }}</td>
                                        <td>
                                            @if ($v_income->voucher_no)
                                                {{ $v_income->voucher_no }}
                                            @endif
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        @php
                                            $bank_total += $v_income->amount;
                                            $bank_receive += $v_income->amount;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if ($bank_expense)
                                @foreach ($bank_expense as $v_expense)
                                    <tr>
                                        <td>
                                            {{ date('d/m/Y', strtotime($v_expense->payment_date)) }}
                                        </td>
                                        <td>
                                            {{ $v_expense->remarks }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">

                                            {{ $v_expense->amount }}

                                        </td>
                                        <td class="text-right">
                                            {{ $v_expense->voucher_no }}
                                        </td>
                                        <td></td>
                                        @php
                                            $bank_total -= $v_expense->amount;
                                            $bank_payment += $v_expense->amount;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if ($bank_credit_fund_transfer)
                                @foreach ($bank_credit_fund_transfer as $v_cridit_trnasfer)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($v_cridit_trnasfer->transaction_date)) }}</td>
                                        <td>{{ $v_cridit_trnasfer->particulars }}</td>
                                        <td class="text-right">{{ $v_cridit_trnasfer->transaction_amount }}</td>
                                        <td class="text-right">{{ $v_cridit_trnasfer->voucher_no }}</td>
                                        <td></td>
                                        <td></td>
                                        @php
                                            $bank_receive += $v_cridit_trnasfer->transaction_amount;
                                        @endphp ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?>
                                        ?>
                                        ?>
                                        ?>
                                        ?>
                                        ?>
                                        <td class="text-right"></td>
                                    </tr>
                                @endforeach
                            @endif
                            @if ($bank_fund_transfer)
                                @foreach ($bank_fund_transfer as $v_bank_trnasfer)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($v_bank_trnasfer->transaction_date)) }}</td>
                                        <td>{{ $v_bank_trnasfer->particulars }}</td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">{{ $v_bank_trnasfer->transaction_amount }}</td>
                                        <td class="text-right">{{ $v_bank_trnasfer->voucher_no }}</td>
                                        @php
                                            $bank_payment += $v_bank_trnasfer->transaction_amount;
                                        @endphp ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?> ?>
                                        ?>
                                        ?>
                                        ?>
                                        ?>
                                        ?>
                                        ?>

                                        <td class="text-right"></td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="">নগদ - পরিমাণ</th>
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
                                <th class="text-right">
                                    @if ($advanceexpense)
                                        @php $advanceTotal += $advanceexpense;  @endphp {{ $advanceexpense }}
                                    @endif
                                </th>
                            </tr> --}}
                            {{-- <tr>
                                <th colspan="2" class="text-right">Cash in Hand Actual</th>
                                <th class="text-right">@php $final_total = $total - $advanceTotal  @endphp {{ $final_total }}</th>
                            </tr> --}}

                            <tr>
                                <th colspan="2" class="text-right">ব্যাংক থেকে মোট প্রদানের পরিমাণ</th>
                                <th class="text-right"> {{ $bank_payment }}</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-right">ব্যাংকে মোট গ্রহণের পরিমাণ</th>
                                <th class="text-right"> {{ $bank_receive }}</th>
                            </tr>
                            <tr>
                                <th colspan="2" class="text-right">ব্যাংকের বর্তমান ব্যালেন্স</th>
                                <th class="text-right"> {{ $bank_amount }}</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>

            {{-- @endif --}}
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
    @endif

</div>

<script>
    function printDiv(divId) {
        var printContents = document.getElementById(divId).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
