<style>
    .table thead th {
        border: none !important;
    }

    .table td {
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

        <div class="row" style="margin-top: 20px">
            <div class="col-sm-12 p-4">
                <div class="d-flex">

                    {{-- ===================== CASH-IN FLOW ===================== --}}
                    <table class="table" style="margin-right: 60px">
                        <thead>
                            <tr style="border: none">
                                <th colspan="2" class="text-center">Cash-in Flow (Income)</th>
                            </tr>
                        </thead>
                        <tbody style="border: 1px solid #d3d3d3">
                            @php
                                $total = 0;
                                $income_subtotal = 0;
                                $total_expense = 0;
                                $total_receive = 0;
                                $asset_total = 0;
                                $cattel_sale_total = 0;

                                $saleGroups = [
                                    'Fram Cash Sale Retail' => $framCashSaleretail,
                                    'Farm Cash Sale Bulk' => $farmCashSaleBulk,
                                    'Shop Cash Sale' => $shopCashSale,
                                    'Whole sale cash' => $wholeSaleCash,
                                    'Credit Sale Shop due received' => $creditSaleShop,
                                    'Whole Sales due received' => $wholeSales,
                                    'Daily home delivery due received' => $dailyhomedelivery,
                                ];
                            @endphp

                            <tr style="background: #d3d3d3">
                                <td><strong style="font-size: 14px">GL Account Head</strong></td>
                                <td class="text-right"><strong>Amount</strong></td>
                            </tr>
                            <tr>
                                <td><strong style="font-size: 14px">Opening Balance</strong></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="border: none"><strong style="font-size: 14px">Cash in hand</strong></td>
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
                                <td style="border: none"><strong style="font-size: 14px">Total Opening Balance</strong>
                                </td>
                                <td class="text-right" style="border: none">{{ $prev_balance }}</td>
                                @php
                                    $total += $prev_balance;
                                    $total_receive += $prev_balance;
                                @endphp
                            </tr>
                            <tr>
                                <td style="border: none"><strong style="font-size: 14px">Revenue</strong></td>
                                <td style="border: none"></td>
                            </tr>

                            {{-- Sales --}}
                            @foreach ($saleGroups as $label => $collection)
                                @if (count($collection) !== 0)
                                    @php $sale_sum = $collection->sum('amount'); @endphp
                                    <tr>
                                        <td style="border: none"><strong>{{ $label }}</strong></td>
                                        <td style="border: none" class="text-right">{{ $sale_sum }}</td>
                                        @php
                                            $total += $sale_sum;
                                            $total_receive += $sale_sum;
                                            $income_subtotal += $sale_sum;
                                        @endphp
                                    </tr>
                                @endif
                            @endforeach

                            {{-- General Incomes --}}
                            @if ($incomes)
                                @php
                                    $grouped_incomes = $incomes
                                        ->where('status', 1)
                                        ->where('income_type', 'general')
                                        ->groupBy('head_id');
                                @endphp
                                @foreach ($grouped_incomes as $head_id => $group)
                                    @php $income_sum = $group->sum('amount'); @endphp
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

                            {{-- Cattle Sale Income (cattel_sales, status = 1) --}}
                            {{-- @if (count($cattelSales) !== 0)
                                <tr>
                                    <td style="border: none"><strong>Cattle Sale</strong></td>
                                    <td style="border: none"></td>
                                </tr>
                                @foreach ($cattelSales as $sale)
                                    <tr>
                                        <td style="border: none">
                                            {{ date('d/m/Y', strtotime($sale->date)) }} -
                                            {{ $sale->cattel->code ?? $sale->qunick_no }}
                                            @if ($sale->customer)
                                                ({{ $sale->customer->name }})
                                            @endif
                                        </td>
                                        <td style="border: none" class="text-right">{{ $sale->paid_amount }}</td>
                                        @php
                                            $cattel_sale_total += $sale->paid_amount;
                                            $total += $sale->paid_amount;
                                            $total_receive += $sale->paid_amount;
                                            $income_subtotal += $sale->paid_amount;
                                        @endphp
                                    </tr>
                                @endforeach
                                <tr>
                                    <td style="border: none"><strong>Total Cattle Sale</strong></td>
                                    <td style="border: none" class="text-right">{{ $cattel_sale_total }}</td>
                                </tr>
                            @endif --}}
                            @if (count($cattelSalePayments) !== 0)
                                <tr>
                                    <td style="border: none"><strong>Cattle Sale Payments</strong></td>
                                    <td style="border: none"></td>
                                </tr>
                                @foreach ($cattelSalePayments as $sale)
                                    <tr>
                                        <td style="border: none">
                                            {{ date('d/m/Y', strtotime($sale->date)) }} -
                                            {{ $sale->cattel->code ?? $sale->receipt_no }}
                                            @if ($sale->customer)
                                                ({{ $sale->customer->name }})
                                            @endif
                                        </td>
                                        <td style="border: none" class="text-right">{{ $sale->amount }}</td>
                                        @php
                                            $cattel_sale_total += $sale->amount;
                                            $total += $sale->amount;
                                            $total_receive += $sale->amount;
                                            $income_subtotal += $sale->amount;
                                        @endphp
                                    </tr>
                                @endforeach
                                <tr>
                                    <td style="border: none"><strong>Total Cattle Sale</strong></td>
                                    <td style="border: none" class="text-right">{{ $cattel_sale_total }}</td>
                                </tr>
                            @endif

                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important;"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>
                            <tr>
                                <td style="border: none"><strong style="font-size: 14px">Income Subtotal</strong></td>
                                <td style="border: none" class="text-right">{{ $income_subtotal }}</td>
                            </tr>

                            {{-- Asset: Cattle Purchase --}}
                            @if (count($cattels) !== 0)
                                <tr>
                                    <td style="border: none"><strong style="font-size: 14px">Asset (Cattle
                                            Purchase)</strong></td>
                                    <td style="border: none"></td>
                                </tr>
                                @foreach ($cattels as $cattel)
                                    <tr>
                                        <td style="border: none">
                                            {{ date('d/m/Y', strtotime($cattel->purchase_date)) }} -
                                            {{ $cattel->code }}
                                        </td>
                                        <td style="border: none" class="text-right">{{ $cattel->price }}</td>
                                        @php
                                            $asset_total += $cattel->price;
                                            $total += $cattel->price;
                                            $total_receive += $cattel->price;
                                        @endphp
                                    </tr>
                                @endforeach
                                <tr>
                                    <td style="border: none"><strong>Total Asset</strong></td>
                                    <td style="border: none" class="text-right">{{ $asset_total }}</td>
                                </tr>
                            @endif

                            <tr>
                                <td style="border: none"><strong style="font-size: 14px">Total Income</strong></td>
                                <td style="border: none" class="text-right">{{ $total_receive }}</td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- ===================== CASH-OUT FLOW ===================== --}}
                    <table class="table">
                        <thead>
                            <tr>
                                <th colspan="2" class="text-center">Cash-out Flow (Expense)</th>
                            </tr>
                        </thead>
                        <tbody style="border: 1px solid #d3d3d3">
                            <tr style="background: #d3d3d3">
                                <td><strong style="font-size: 14px">GL Account Head</strong></td>
                                <td class="text-right"><strong>Amount</strong></td>
                            </tr>
                            <tr>
                                <td style="border: none"><strong>Expense Description</strong></td>
                                <td style="border: none"></td>
                            </tr>

                            @if ($expenses)
                                @php $grouped_expenses = $expenses->where('status', 1)->groupBy('head_id'); @endphp
                                @foreach ($grouped_expenses as $head_id => $group)
                                    @php $expense_sum = $group->sum('amount'); @endphp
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

                            {{-- Cattle Purchase Payments (status = 1) --}}
                            @foreach ($cattelPayments as $payment)
                                <tr>
                                    <td style="border: none">
                                        <strong>Cattle Purchase</strong>
                                        ({{ date('d/m/Y', strtotime($payment->date)) }})
                                    </td>
                                    <td style="border: none" class="text-right">{{ $payment->amount }}</td>
                                    @php
                                        $total -= $payment->amount;
                                        $total_expense += $payment->amount;
                                    @endphp
                                </tr>
                            @endforeach

                            {{-- Purchase Bill Payments (status = 1) --}}
                            @foreach ($billPayments as $bp)
                                <tr>
                                    <td style="border: none">
                                        <strong>Purchase Bill Payment</strong>
                                        ({{ date('d/m/Y', strtotime($bp->date)) }})
                                        @if ($bp->qunick_no)
                                            - {{ $bp->qunick_no }}
                                        @endif
                                    </td>
                                    <td style="border: none" class="text-right">{{ $bp->amount }}</td>
                                    @php
                                        $total -= $bp->amount;
                                        $total_expense += $bp->amount;
                                    @endphp
                                </tr>
                            @endforeach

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
                                <td style="border: none"><strong>Current Cash/Bank Balance</strong></td>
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
                                <td style="border: none" class="text-right">{{ $total }}</td>
                            </tr>
                        </thead>
                    </table>
                    <table class="table" style="margin-top: 40px">
                        <thead>
                            <tr>
                                <td style="border: none"><strong>Total Balance</strong></td>
                                <td style="border: none" class="text-right">{{ $total }}</td>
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
