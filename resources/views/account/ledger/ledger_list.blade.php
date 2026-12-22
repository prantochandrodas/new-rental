{{-- <style>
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
</style> --}}
<style>
    .table thead th {
        /* padding: 5px; */
        border: none !important;
    }

    .table td {
        /* padding: 5px; */
        border: none !important;
    }
</style>
<div class="row">
    @php $date = date('d/m/Y'); @endphp
    <div class="col-md-12 text-right">
        <button class="mt-2 col-sm-1 btn btn-warning"
            onClick="document.title = '{{ $company_name }}-Daily Ledger-{{ $date }}'; printDiv('printableArea'); "
            style="margin-right:100px"> <i class="fa fa-print"></i> প্রিন্ট </button>
    </div>
</div>

<div id="printableArea">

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
            <div class="col-sm-12 p-4">
                <div class="d-flex">
                    <table class="table" style="margin-right: 60px">
                        <thead class="">
                            <tr style="border: none">
                                <th colspan="2" class="text-center">Cash-in Flow (Income)</th>
                                {{-- <th colspan="2" class="text-center">Cash-out Flow (Expense)</th> --}}
                            </tr>
                        </thead>
                        <tbody style="border: 1px solid #d3d3d3">
                            @php
                                $total = 0;
                                $income_subtotal = 0;
                                $total_expense = 0;
                                $total_receive = 0;
                                $final_total = 0;
                                $advanceTotal = 0;
                                $bank_payment = 0;
                                $bank_receive = 0;
                                $bank_total = 0;
                            @endphp
                            <tr style="background: #d3d3d3">
                                <td>
                                    <strong style="font-size: 14px">GL Account Head</strong>
                                </td>
                                <td class="text-right"><strong>Amount</strong> </td>

                            </tr>
                            <tr>
                                <td>
                                    <strong style="font-size: 14px">Opening Balance</strong>
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="border: none">
                                    <strong style="font-size: 14px">Cash in hand</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $prev_balance }}</td>
                            </tr>
                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important;"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none"></td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">
                                    <strong style="font-size: 14px">Total Opening Balance</strong>
                                </td>
                                <td class="text-right" style="border: none">{{ $prev_balance }}</td>
                                @php
                                    $total += $prev_balance;
                                    $total_receive += $prev_balance;
                                @endphp
                            </tr>
                            <tr>
                                <td style="border: none">
                                    <strong style="font-size: 14px">Revenue</strong>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            @if (count($rental_incomes) != 0)
                                @php
                                    $rent_advance_incomes_sum = $rental_incomes
                                        ->where('payment_status', 1)
                                        ->sum('advance_deduction');
                                @endphp
                                @if ($rent_advance_incomes_sum > 0)
                                    <tr>
                                        <td style="border: none"><strong>Rent Adjusted from Advance</strong></td>
                                        <td style="border: none" class="text-right">{{ $rent_advance_incomes_sum }}</td>
                                        @php
                                            $total += $rent_advance_incomes_sum;
                                            $total_receive += $rent_advance_incomes_sum;
                                            $income_subtotal += $rent_advance_incomes_sum;
                                        @endphp
                                    </tr>
                                @endif

                            @endif
                            @if (count($rental_incomes) != 0)
                                @php
                                    $rent_incomes_sum = $rental_incomes->where('payment_status', 1)->sum('amount');
                                @endphp
                                <tr>
                                    <td style="border: none"><strong>Rent</strong></td>
                                    <td style="border: none" class="text-right">{{ $rent_incomes_sum }}</td>
                                    @php
                                        $total += $rent_incomes_sum;
                                        $total_receive += $rent_incomes_sum;
                                        $income_subtotal += $rent_incomes_sum;
                                    @endphp
                                </tr>
                            @endif
                            @if (count($incomes) != 0)
                                @php
                                    $grouped_incomes = $incomes
                                        ->where('status', 1)
                                        ->where('income_type', 'general')
                                        ->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_incomes as $head_id => $group)
                                    @php
                                        $income_sum = $group->sum('amount');
                                    @endphp
                                    <tr>
                                        <td style="border: none">
                                            <strong>{{ $group->first()->head->head_name ?? 'Unknown' }}</strong>
                                        </td>
                                        <td style="border: none" class="text-right">{{ $income_sum }}</td>
                                        @php
                                            $total += $income_sum;
                                            $total_receive += $income_sum;
                                            $income_subtotal += $income_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if (count($incomes) != 0)
                                @php
                                    $grouped_incomes = $incomes
                                        ->where('status', 1)
                                        ->where('income_type', 'opening_balance')
                                        ->groupBy('income_type');
                                @endphp

                                @foreach ($grouped_incomes as $head_id => $group)
                                    @php
                                        $income_sum = $group->sum('amount');
                                    @endphp
                                    <tr>
                                        <td style="border: none">
                                            <strong>Opening Balance</strong>
                                        </td>
                                        <td style="border: none" class="text-right">{{ $income_sum }}</td>
                                        @php
                                            $total += $income_sum;
                                            $total_receive += $income_sum;
                                            $income_subtotal += $income_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif

                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important;"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none">
                                    <strong style="font-size: 14px">Income Subtotal</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $income_subtotal }}</td>
                            </tr>
                            <tr>
                                <td style="border: none">
                                    <strong style="font-size: 14px">Total Income</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $total_receive }}</td>
                            </tr>

                        </tbody>

                    </table>
                    <table class="table">
                        <thead class="">
                            <tr>
                                {{-- <th colspan="2" class="text-center">Cash-in Flow (Income)</th> --}}
                                <th colspan="2" class="text-center">Cash-out Flow (Expense)</th>
                            </tr>
                        </thead>
                        <tbody style="border: 1px solid #d3d3d3">

                            <tr style="background: #d3d3d3">
                                <td>
                                    <strong style="font-size: 14px">GL Account Head</strong>
                                </td>
                                <td class="text-right"> <strong>Amount</strong> </td>

                            </tr>
                            <tr>
                                <td style="border: none"><strong>Expense Description</strong> </td>
                            </tr>
                            @php
                                $rent_incomes_sum = $rental_incomes
                                    ->where('payment_status', 1)
                                    ->sum('advance_deduction');
                            @endphp
                            @if ($rent_incomes_sum > 0)
                                @php
                                    $rent_incomes_sum = $rental_incomes
                                        ->where('payment_status', 1)
                                        ->sum('advance_deduction');
                                @endphp
                                <tr>
                                    <td style="border: none"><strong>অগ্রিম কর্তন</strong></td>
                                    <td style="border: none" class="text-right">{{ $rent_incomes_sum }}</td>
                                    @php
                                        $total -= $rent_incomes_sum;
                                        $total_expense += $rent_incomes_sum;
                                    @endphp
                                </tr>
                            @endif
                            @if ($expenses)
                                @php
                                    $grouped_expenses = $expenses->where('status', 1)->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_expenses as $head_id => $group)
                                    @php
                                        $expense_sum = $group->sum('amount');
                                    @endphp
                                    <tr>
                                        <td style="border: none">
                                            <strong>{{ $group->first()->head->head_name ?? 'Unknown' }}</strong>
                                        </td>
                                        <td style="border: none" class="text-right">{{ $expense_sum }}</td>
                                        @php
                                            $total -= $expense_sum;
                                            $total_expense += $expense_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important;"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none"><strong>Total Expense</strong></td>
                                <td style="border: none;" class="text-right">{{ $total_expense }}</td>
                            </tr>
                            <tr>
                                <td style="border: none"> <strong>Current Cash/Bank Balance</strong> </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none"><strong>Cash In hand</strong></td>
                                <td style="border: none" class="text-right">{{ $total }}</td>
                            </tr>
                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important;"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none"><strong>Total Cash/Bank</strong></td>
                                <td style="border: none" class="text-right">{{ $total }}</td>
                            </tr>
                        </tbody>

                    </table>
                </div>
                <div class="d-flex">
                    <table class="table" style="margin-top: 40px; margin-right: 60px">
                        <thead>
                            <tr>
                                <td style="border: none"><strong>Total Balance</strong></td>
                                <td style="border: none" class="text-right"
                                    style="margin-right: 60px; border-bottom:1px solid #d3d3d3">
                                    {{ $total }}
                                </td>
                            </tr>
                        </thead>
                    </table>
                    <table class="table" style="margin-top: 40px">
                        <thead>
                            <tr>
                                <td style="border: none"><strong>Total Balance</strong></td>
                                <td style="border: none" class="text-right"
                                    style="margin-right: 60px; border-bottom:1px solid #d3d3d3">
                                    {{ $total }}
                                </td>
                            </tr>
                        </thead>
                    </table>
                </div>


                {{-- <table class="table table-bordered col-sm-6"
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
                        <tr>
                            <th colspan="2" class="text-right">Payment For Advance</th>
                            <th class="text-right">
                                @if ($advanceexpense)
                                    @php $advanceTotal += $advanceexpense;  @endphp {{ $advanceexpense }}
                                @endif
                            </th>
                        </tr>
                        <tr>
                            <th colspan="2" class="text-right">Cash in Hand Actual</th>
                            <th class="text-right">@php $final_total = $total - $advanceTotal  @endphp {{ $final_total }}</th>
                        </tr>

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
                </table> --}}

            </div>
        </div>

        {{-- @endif --}}
        <div class="d-flex justify-content-between mt-5">
            <div>
                <p>Manager</p>
            </div>
            <div>
                <p>Finance/Secretary/Treasurer</p>
            </div>
            <div>
                <p>Secretary</p>
            </div>
            <div>
                <p>President</p>
            </div>
        </div>
    </div>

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
