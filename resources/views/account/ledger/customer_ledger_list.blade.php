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
                <h5><strong> ক্রেতা রিপোর্ট</strong></h5>
                <h6>{{ date('d/m/Y', strtotime($start_date)) }} - {{ date('d/m/Y', strtotime($end_date)) }}</h6>
            </div>
        </div>
        {{-- @if (auth()->user()->role == 'SuperAdmin' || auth()->user()->role == 'Admin') --}}
        <div class="row" style="margin-top: 20px">
            <div class="col-sm-6 p-4">
                <table class="table" style="margin-right: 60px">
                    <thead class="">
                        <tr style="border: none">
                            <th colspan="4" class="text-center">Cash-in Flow (Income)</th>
                            {{-- <th colspan="2" class="text-center">Cash-out Flow (Expense)</th> --}}
                        </tr>
                    </thead>
                    <tbody style="border: 1px solid #d3d3d3">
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
                        <tr style="background: #d3d3d3; height: 34px;">
                            <td>
                                <strong style="font-size: 14px">Description</strong>
                            </td>
                            <td>
                                <strong>Rate</strong>
                            </td>
                            <td>
                                <strong>Quantity</strong>
                            </td>

                            <td class="text-right"><strong>Amount</strong> </td>

                        </tr>
                        @if ($prev_balance > 0)
                            <tr>
                                <td>
                                    <strong style="font-size: 14px">Previous Due Amount</strong>
                                </td>
                                <td></td>
                                <td></td>
                                <td class="text-right">{{ $prev_balance }}</td>
                                @php

                                    $total += $prev_balance;
                                    $total_receive += $prev_balance;
                                @endphp
                            </tr>
                        @endif

                        @if (count($sale_incomes) != 0)
                            @foreach ($sale_incomes as $item)
                                <tr>
                                    <td><strong>{{ $item->date }} - Sale to {{ $item->customer->name }}</strong>
                                    </td>
                                    <td>{{ $item->customer->distributionParty->price }}</td>

                                    <td> {{ $item->getsaleInfo->quantity }}</td>
                                    <td class="text-right">
                                        {{ $item->total_price }}
                                    </td>
                                    @php
                                        $total += $item->total_price;
                                        $total_receive += $item->total_price;
                                    @endphp
                                </tr>
                            @endforeach

                        @endif

                        @if (count($cattelSaleIncomes) != 0)
                            @foreach ($cattelSaleIncomes as $item)
                                <tr>
                                    <td><strong>Cattel Sale - {{ $item->date }} - ({{ $item->qunick_no }}) </strong>
                                    </td>
                                    <td></td>

                                    <td></td>
                                    <td class="text-right">
                                        {{ $item->total_amount }}
                                    </td>
                                    @php
                                        $total += $item->total_amount;
                                        $total_receive += $item->total_amount;
                                    @endphp
                                </tr>
                            @endforeach

                        @endif


                        <tr style="margin:10px 0px;">
                            <td>
                                <p style="border-bottom:1px solid black!important;"></p>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>
                                <strong style="font-size: 14px">Current Due</strong>
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-right">{{ $total }}</td>
                        </tr>

                    </tbody>

                </table>





            </div>
            <div class="col-sm-6 p-4">

                <table class="table">
                    <thead class="">
                        <tr>
                            <th colspan="2" class="text-center">Cash-out Flow (Expense)</th>
                        </tr>
                    </thead>
                    <tbody style="border: 1px solid #d3d3d3">

                        <tr style="background: #d3d3d3; height: 34px;">
                            <td>
                                <strong style="font-size: 14px">Description</strong>
                            </td>
                            <td><strong style="font-size: 14px">Date</strong></td>
                            <td class="text-right"> <strong style="font-size: 14px">Amount</strong> </td>

                        </tr>
                        <tr>
                            <td style="border: none"><strong>Due Payment Description :</strong> </td>
                        </tr>

                        @if ($cattelSalePayments)


                            @foreach ($cattelSalePayments as $item)
                                <tr>
                                    <td style="border: none">
                                        <strong>Cattel Sale Payment
                                            ({{ $item->receipt_no }})
                                        </strong>
                                    </td>
                                    <td style="border: none">{{ $item->date }}</td>
                                    <td style="border: none" class="text-right">{{ $item->amount }}</td>
                                    @php
                                        $total -= $item->amount;
                                        $total_expense += $item->amount;
                                    @endphp
                                </tr>
                            @endforeach
                        @endif
                        @if ($sale_payment)


                            @foreach ($sale_payment as $item)
                                <tr>
                                    <td style="border: none">
                                        <strong> Payment Received from {{ $item->customer->name }}</strong>
                                    </td>
                                    <td style="border: none">{{ $item->payment_date }}</td>
                                    <td style="border: none" class="text-right">{{ $item->amount }}</td>
                                    @php
                                        $total -= $item->amount;
                                        $total_expense += $item->amount;
                                    @endphp
                                </tr>
                            @endforeach
                        @endif
                        @php
                            $adjust_amount = \App\Models\SalesPayment::where('status', '!=', 3)->sum('adjust_amount');
                        @endphp
                        @if ($adjust_amount > 0)


                            @foreach ($sale_payment as $item)
                                <tr>
                                    <td style="border: none">
                                        <strong>Discount for Damaged Goods Adjustment</strong>
                                    </td>
                                    <td style="border: none">{{ $item->payment_date }}</td>
                                    <td style="border: none" class="text-right">{{ $item->adjust_amount }}</td>
                                    @php
                                        $total -= $item->adjust_amount;
                                        $total_expense += $item->adjust_amount;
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
                            <td>
                                <strong style="font-size: 14px">Due Payment Amount</strong>
                            </td>
                            <td></td>
                            <td class="text-right">{{ $total_receive }}</td>
                        </tr>
                        <tr>
                            <td style="border: none"><strong>Total Recived Payment</strong></td>
                            <td></td>
                            <td style="border: none;" class="text-right">{{ $total_expense }}</td>
                        </tr>
                        <tr style="margin:10px 0px;">
                            <td>
                                <p style="border-bottom:1px solid black!important;"></p>
                            </td>
                            <td></td>
                        </tr>
                        <tr style="height: 34px">
                            <td>
                                <strong style="font-size: 14px">Current Due</strong>
                            </td>

                            <td></td>
                            <td class="text-right">{{ $total }}</td>
                        </tr>

                    </tbody>

                </table>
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
