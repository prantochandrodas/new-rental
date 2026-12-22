<style>
    .table thead th {
        border: none;
    }

    .table td {
        border: none;
    }

    .table td,
    .table th {
        padding: 0.06rem !important;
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
        <div class="row" style="margin-top: 20px">
            <div class="col-sm-12 p-4">
                <div class="d-flex">
                    {{-- ======================= INCOME TABLE ======================= --}}
                    <table class="table" style="margin-right: 60px">
                        <thead class="">
                            <tr style="border: none">
                                <th colspan="2" class="text-center">Cash-in Flow (Income)</th>
                            </tr>
                        </thead>
                        <tbody style="border: 1px solid #d3d3d3">
                            @php
                                $income_subtotal = 0;
                                $total = 0;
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
                                    <strong style="font-size: 16px">Opening Balance</strong>
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="border: none">
                                    <strong style="font-size: 16px">Cash in hand</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $prev_balance }}</td>
                            </tr>
                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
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
                                    <strong style="font-size: 16px">Total Opening Balance</strong>
                                </td>
                                <td class="text-right" style="border: none">{{ $prev_balance }}</td>
                                @php
                                    $total += $prev_balance;
                                    $total_receive += $prev_balance;
                                    $rentIncomeSubtotal = 0;
                                @endphp
                            </tr>

                            {{-- ======================= RENTAL REVENUE ======================= --}}
                            @if (count($rental_incomes) !== 0 || count($rental_other_incomes) !== 0)
                                <tr style="margin:20px 0px;">
                                    <td style="border: none"></td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr>
                                    <td style="border: none;">
                                        <strong style="font-size: 16px; text-transform: uppercase">Rental Revenue
                                            :-</strong>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:10px 0px;">
                                    <td style="border: none">
                                        <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                            @endif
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
                                            $rentIncomeSubtotal += $rent_advance_incomes_sum;
                                        @endphp
                                    </tr>
                                @endif
                            @endif
                            @if (count($rental_incomes) !== 0)
                                @php
                                    $rent_incomes_sum = $rental_incomes->where('payment_status', 1)->sum('amount');
                                @endphp
                                <tr>
                                    <td style="border: none">Rent</td>
                                    <td style="border: none" class="text-right">{{ $rent_incomes_sum }}</td>
                                    @php
                                        $total += $rent_incomes_sum;
                                        $total_receive += $rent_incomes_sum;
                                        $income_subtotal += $rent_incomes_sum;
                                        $rentIncomeSubtotal += $rent_incomes_sum;
                                    @endphp
                                </tr>
                            @endif

                            @if (count($rental_other_incomes) !== 0)
                                @php
                                    $grouped_incomes = $rental_other_incomes
                                        ->where('status', 1)
                                        ->where('income_type', 'opening_balance')
                                        ->groupBy('income_type');
                                @endphp

                                @foreach ($grouped_incomes as $head_id => $group)
                                    @php $income_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">Opening Balance</td>
                                        <td style="border: none" class="text-right">{{ $income_sum }}</td>
                                        @php
                                            $total += $income_sum;
                                            $total_receive += $income_sum;
                                            $income_subtotal += $income_sum;
                                            $rentIncomeSubtotal += $income_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if (count($rental_other_incomes) !== 0)
                                @php
                                    $grouped_incomes = $rental_other_incomes
                                        ->where('status', 1)
                                        ->where('income_type', 'general')
                                        ->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_incomes as $head_id => $group)
                                    @php $income_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">
                                            {{ $group->first()->head->head_name ?? 'Unknown' }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $income_sum }}</td>
                                        @php
                                            $total += $income_sum;
                                            $total_receive += $income_sum;
                                            $income_subtotal += $income_sum;
                                            $rentIncomeSubtotal += $income_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if (count($rental_incomes) !== 0 || count($rental_other_incomes) !== 0)
                                <tr>
                                    <td style="border: none"></td>
                                    <td style="border: none" class="text-right">
                                        <p
                                            style="border-top:1px solid black!important;  margin-bottom:0px!important; font-weight:bold; font-size:16px;">
                                            {{ $rentIncomeSubtotal }}</p>
                                    </td>
                                </tr>
                            @endif

                            {{-- ======================= COW FARM REVENUE ======================= --}}
                            @php
                                $comFarmIncomeSubtotal = 0;
                                $hasCowFarmIncome =
                                    count($framCashSaleretail) !== 0 ||
                                    count($farmCashSaleBulk) !== 0 ||
                                    count($shopCashSale) !== 0 ||
                                    count($wholeSaleCash) !== 0 ||
                                    count($creditSaleShop) !== 0 ||
                                    count($wholeSales) !== 0 ||
                                    count($dailyhomedelivery) !== 0 ||
                                    count($cowfarm_incomes) !== 0 ||
                                    count($cattels) !== 0 ||
                                    count($cattelSalePayments) !== 0;
                            @endphp

                            @if ($hasCowFarmIncome)
                                <tr style="margin:20px 0px;">
                                    <td style="border: none"></td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:20px 0px;">
                                    <td style="border: none"></td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr>
                                    <td style="border: none;">
                                        <strong style="font-size: 16px; text-transform: uppercase">Cow Farm Revenue
                                            :-</strong>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:10px 0px;">
                                    <td style="border: none">
                                        <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                            @endif

                            @php
                                $cowFarmSales = [
                                    'Fram Cash Sale Retail' => $framCashSaleretail,
                                    'Farm Cash Sale Bulk' => $farmCashSaleBulk,
                                    'Shop Cash Sale' => $shopCashSale,
                                    'Whole Sale Cash' => $wholeSaleCash,
                                    'Credit Sale Shop due received' => $creditSaleShop,
                                    'Whole Sales due received' => $wholeSales,
                                    'Daily home delivery due received' => $dailyhomedelivery,
                                ];
                            @endphp

                            @foreach ($cowFarmSales as $label => $collection)
                                @if (count($collection) !== 0)
                                    @php $sum = $collection->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">{{ $label }}</td>
                                        <td style="border: none" class="text-right">{{ $sum }}</td>
                                        @php
                                            $total += $sum;
                                            $total_receive += $sum;
                                            $income_subtotal += $sum;
                                            $comFarmIncomeSubtotal += $sum;
                                        @endphp
                                    </tr>
                                @endif
                            @endforeach

                            {{-- Cattle Purchase (Asset) --}}
                            @if (count($cattels) !== 0)
                                @php $cattel_asset_sum = $cattels->sum('price'); @endphp
                                <tr>
                                    <td style="border: none">Cattle Purchase (Asset)</td>
                                    <td style="border: none" class="text-right">{{ $cattel_asset_sum }}</td>
                                    @php
                                        $total += $cattel_asset_sum;
                                        $total_receive += $cattel_asset_sum;
                                        $income_subtotal += $cattel_asset_sum;
                                        $comFarmIncomeSubtotal += $cattel_asset_sum;
                                    @endphp
                                </tr>
                            @endif

                            {{-- Cattle Sale --}}
                            @if (count($cattelSalePayments) !== 0)
                                @php $cattel_sale_sum = $cattelSalePayments->sum('amount'); @endphp
                                <tr>
                                    <td style="border: none">Cattle Sale</td>
                                    <td style="border: none" class="text-right">{{ $cattel_sale_sum }}</td>
                                    @php
                                        $total += $cattel_sale_sum;
                                        $total_receive += $cattel_sale_sum;
                                        $income_subtotal += $cattel_sale_sum;
                                        $comFarmIncomeSubtotal += $cattel_sale_sum;
                                    @endphp

                                </tr>
                            @endif

                            @if (count($cowfarm_incomes) !== 0)
                                @php
                                    $grouped_incomes = $cowfarm_incomes->where('status', 1)->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_incomes as $head_id => $group)
                                    @php $income_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">
                                            {{ $group->first()->head->head_name ?? 'Unknown' }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $income_sum }}</td>
                                        @php
                                            $total += $income_sum;
                                            $total_receive += $income_sum;
                                            $income_subtotal += $income_sum;
                                            $comFarmIncomeSubtotal += $income_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif

                            @if ($hasCowFarmIncome)
                                <tr>
                                    <td style="border: none"></td>
                                    <td style="border: none" class="text-right">
                                        <p
                                            style="border-top:1px solid black!important;  margin-bottom:0px!important; font-weight:bold; font-size:16px;">
                                            {{ $comFarmIncomeSubtotal }}</p>
                                    </td>
                                </tr>
                            @endif

                            {{-- ======================= SCHOOL REVENUE ======================= --}}
                            @if (count($school_incomes) !== 0)
                                <tr style="margin:20px 0px;">
                                    <td style="border: none"></td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:20px 0px;">
                                    <td style="border: none"></td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr>
                                    <td style="border: none;">
                                        <strong style="font-size: 16px; text-transform: uppercase">School Revenue
                                            :-</strong>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:10px 0px;">
                                    <td style="border: none">
                                        <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                            @endif
                            @php
                                $schoolIncomeSubtotal = 0;
                            @endphp
                            @if (count($school_incomes) !== 0)
                                @php
                                    $grouped_incomes = $school_incomes->where('status', 1)->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_incomes as $head_id => $group)
                                    @php $income_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">
                                            {{ $group->first()->head->head_name ?? 'Unknown' }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $income_sum }}</td>
                                        @php
                                            $total += $income_sum;
                                            $total_receive += $income_sum;
                                            $income_subtotal += $income_sum;
                                            $schoolIncomeSubtotal += $income_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if (count($school_incomes) !== 0)
                                <tr>
                                    <td style="border: none; height:16px"></td>
                                    <td style="border: none; " class="text-right">
                                        <p
                                            style="border-top:1px solid black!important; margin-bottom:0px!important; font-weight:bold; font-size:16px;">
                                            {{ $schoolIncomeSubtotal }}</p>
                                    </td>
                                </tr>
                            @endif

                            {{-- ======================= MADRASHA REVENUE ======================= --}}
                            @php
                                $madrashaIncomeSubtotal = 0;
                            @endphp
                            @if (count($madrasha_incomes) !== 0)
                                <tr style="margin:20px 0px;">
                                    <td style="border: none"></td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:20px 0px;">
                                    <td style="border: none"></td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr>
                                    <td style="border: none;">
                                        <strong style="font-size: 16px; text-transform: uppercase">Madrasha Revenue
                                            :-</strong>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:10px 0px;">
                                    <td style="border: none">
                                        <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                            @endif

                            @if (count($madrasha_incomes) !== 0)
                                @php
                                    $grouped_incomes = $madrasha_incomes->where('status', 1)->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_incomes as $head_id => $group)
                                    @php $income_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">
                                            {{ $group->first()->head->head_name ?? 'Unknown' }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $income_sum }}</td>
                                        @php
                                            $total += $income_sum;
                                            $total_receive += $income_sum;
                                            $income_subtotal += $income_sum;
                                            $madrashaIncomeSubtotal += $income_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if (count($madrasha_incomes) !== 0)
                                <tr>
                                    <td style="border: none; "></td>
                                    <td style="border: none" class="text-right">
                                        <p
                                            style="border-top:1px solid black!important;  margin-bottom:0px!important; font-weight:bold; font-size:16px;">
                                            {{ $madrashaIncomeSubtotal }}</p>
                                    </td>
                                </tr>
                            @endif

                            <tr style="margin:10px 0px;">
                                <td style="border: none"></td>
                            </tr>
                            <tr style="margin:10px 0px;">
                                <td style="border: none"></td>
                            </tr>
                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none;">
                                    <strong style="font-size: 16px; ">Income Subtotal</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $income_subtotal }}</td>
                            </tr>
                            <tr>
                                <td style="border: none;">
                                    <strong style="font-size: 16px;">Total Income</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $total_receive }}</td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- ======================= EXPENSE TABLE ======================= --}}
                    <table class="table">
                        <thead class="">
                            <tr>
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
                                <td style="border: none"><strong style="font-size: 16px">Expense Description</strong>
                                </td>
                            </tr>
                            @php
                                $rent_incomes_sum = $rental_incomes
                                    ->where('payment_status', 1)
                                    ->sum('advance_deduction');
                            @endphp

                            {{-- ======================= RENTAL EXPENSE ======================= --}}
                            @if (count($rental_expenses) !== 0)
                                <tr>
                                    <td style="border: none;">
                                        <strong style="font-size: 16px; text-transform: uppercase">Rental Expense
                                            :-</strong>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:10px 0px;">
                                    <td style="border: none">
                                        <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                            @endif

                            @php
                                $rentExpenseSubtotal = 0;
                                $cowFarmExpenseSubtotal = 0;
                                $schoolExpenseSubtotal = 0;
                                $madrashaExpenseSubtotal = 0;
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
                                        $rentExpenseSubtotal += $rent_incomes_sum;
                                    @endphp
                                </tr>
                            @endif
                            @if ($rental_expenses)
                                @php
                                    $grouped_expenses = $rental_expenses->where('status', 1)->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_expenses as $head_id => $group)
                                    @php $expense_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">
                                            {{ $group->first()->head->head_name ?? 'Unknown' }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $expense_sum }}</td>
                                        @php
                                            $total -= $expense_sum;
                                            $total_expense += $expense_sum;
                                            $rentExpenseSubtotal += $expense_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif

                            @if (count($rental_expenses) !== 0)
                                <tr>
                                    <td style="border: none"></td>
                                    <td style="border: none" class="text-right">
                                        <p
                                            style="border-top:1px solid black!important;  margin-bottom:0px!important; font-weight:bold; font-size:16px;">
                                            {{ $rentExpenseSubtotal }}</p>
                                    </td>
                                </tr>
                            @endif

                            {{-- ======================= COW FARM EXPENSE ======================= --}}
                            @php
                                $hasCowFarmExpense =
                                    count($cowfarm_expenses) !== 0 ||
                                    count($cattelPayments) !== 0 ||
                                    count($billPayments) !== 0;
                            @endphp

                            @if ($hasCowFarmExpense)
                                <tr>
                                    <td style="border: none;">
                                        <strong style="font-size: 16px; text-transform: uppercase">Cow farm Expense
                                            :-</strong>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:10px 0px;">
                                    <td style="border: none">
                                        <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                            @endif

                            @if ($cowfarm_expenses)
                                @php
                                    $grouped_expenses = $cowfarm_expenses->where('status', 1)->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_expenses as $head_id => $group)
                                    @php $expense_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">
                                            {{ $group->first()->head->head_name ?? 'Unknown' }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $expense_sum }}</td>
                                        @php
                                            $total -= $expense_sum;
                                            $total_expense += $expense_sum;
                                            $cowFarmExpenseSubtotal += $expense_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif

                            {{-- Cattle Purchase Payment --}}
                            @if (count($cattelPayments) !== 0)
                                @php $cattel_payment_sum = $cattelPayments->sum('amount'); @endphp
                                <tr>
                                    <td style="border: none">Cattle Purchase Payment</td>
                                    <td style="border: none" class="text-right">{{ $cattel_payment_sum }}</td>
                                    @php
                                        $total -= $cattel_payment_sum;
                                        $total_expense += $cattel_payment_sum;
                                        $cowFarmExpenseSubtotal += $cattel_payment_sum;
                                    @endphp
                                </tr>
                            @endif

                            {{-- Purchase Bill Payment --}}
                            @if (count($billPayments) !== 0)
                                @php $bill_payment_sum = $billPayments->sum('amount'); @endphp
                                <tr>
                                    <td style="border: none">Purchase Bill Payment</td>
                                    <td style="border: none" class="text-right">{{ $bill_payment_sum }}</td>
                                    @php
                                        $total -= $bill_payment_sum;
                                        $total_expense += $bill_payment_sum;
                                        $cowFarmExpenseSubtotal += $bill_payment_sum;
                                    @endphp
                                </tr>
                            @endif

                            @if ($hasCowFarmExpense)
                                <tr>
                                    <td style="border: none"></td>
                                    <td style="border: none" class="text-right">
                                        <p
                                            style="border-top:1px solid black!important;  margin-bottom:0px!important; font-weight:bold; font-size:16px;">
                                            {{ $cowFarmExpenseSubtotal }}</p>
                                    </td>
                                </tr>
                            @endif

                            {{-- ======================= SCHOOL EXPENSE ======================= --}}
                            @if (count($school_expenses) !== 0)
                                <tr>
                                    <td style="border: none;">
                                        <strong style="font-size: 16px; text-transform: uppercase">School Expense
                                            :-</strong>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:10px 0px;">
                                    <td style="border: none">
                                        <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                            @endif

                            @if ($school_expenses)
                                @php
                                    $grouped_expenses = $school_expenses->where('status', 1)->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_expenses as $head_id => $group)
                                    @php $expense_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">
                                            {{ $group->first()->head->head_name ?? 'Unknown' }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $expense_sum }}</td>
                                        @php
                                            $total -= $expense_sum;
                                            $total_expense += $expense_sum;
                                            $schoolExpenseSubtotal += $expense_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if (count($school_expenses) !== 0)
                                <tr>
                                    <td style="border: none"></td>
                                    <td style="border: none" class="text-right">
                                        <p
                                            style="border-top:1px solid black!important;  margin-bottom:0px!important; font-weight:bold; font-size:16px;">
                                            {{ $schoolExpenseSubtotal }}</p>
                                    </td>
                                </tr>
                            @endif

                            {{-- ======================= MADRASHA EXPENSE ======================= --}}
                            @if (count($madrasha_expenses) !== 0)
                                <tr>
                                    <td style="border: none;">
                                        <strong style="font-size: 16px; text-transform: uppercase">Madrasha Expense
                                            :-</strong>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                                <tr style="margin:10px 0px;">
                                    <td style="border: none">
                                        <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                    </td>
                                    <td style="border: none"></td>
                                </tr>
                            @endif
                            @if ($madrasha_expenses)
                                @php
                                    $grouped_expenses = $madrasha_expenses->where('status', 1)->groupBy('head_id');
                                @endphp

                                @foreach ($grouped_expenses as $head_id => $group)
                                    @php $expense_sum = $group->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none">
                                            {{ $group->first()->head->head_name ?? 'Unknown' }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $expense_sum }}</td>
                                        @php
                                            $total -= $expense_sum;
                                            $total_expense += $expense_sum;
                                            $madrashaExpenseSubtotal += $expense_sum;
                                        @endphp
                                    </tr>
                                @endforeach
                            @endif
                            @if (count($madrasha_expenses) !== 0)
                                <tr>
                                    <td style="border: none"></td>
                                    <td style="border: none" class="text-right">
                                        <p
                                            style="border-top:1px solid black!important;  margin-bottom:0px!important; font-weight:bold; font-size:16px;">
                                            {{ $madrashaExpenseSubtotal }}</p>
                                    </td>
                                </tr>
                            @endif

                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none;">
                                    <strong style="font-size: 16px; ">Total Expense</strong>
                                </td>
                                <td style="border: none;" class="text-right">{{ $total_expense }}</td>
                            </tr>
                            <tr>
                                <td style="border: none;">
                                    <strong style="font-size: 16px; ">Current Cash/Bank Balance</strong>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none;">
                                    <strong style="font-size: 16px; ">Cash In hand</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $total }}</td>
                            </tr>
                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important; margin-bottom: 0px"></p>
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
            </div>
        </div>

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
