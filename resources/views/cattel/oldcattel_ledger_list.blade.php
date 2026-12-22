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
            onClick="document.title = '{{ $company_name }}-Cattel Ledger'; printDiv('printableArea'); "
            style="margin-right:100px"> <i class="fa fa-print"></i> প্রিন্ট </button>
    </div>
</div>

<div id="printableArea">

    <div class="container" style="margin-top: 50px">
        <div class="row text-center">
            <div class="col-sm-12">
                <h2>{{ $company_name }}</h2>
                <h5><strong> {{ $cattel->code }} লেজার</strong></h5>

            </div>
        </div>
        {{-- @if (auth()->user()->role == 'SuperAdmin' || auth()->user()->role == 'Admin') --}}
        <div class="row" style="margin-top: 20px">
            <div class="col-sm-6 ">
                <table class="table" style="margin-right: 60px">

                    <tbody style="border: 1px solid #d3d3d3">
                        @php
                            $total = 0;
                            $income_subtotal = 0;
                            $total_receive = 0;
                            $total_expense = 0;
                        @endphp
                        <tr style="background: #d3d3d3">
                            <td colspan="2" style=" text-align: center">
                                <strong style="font-size: 14px;">Cash-in Flow (Income)</strong>
                            </td>


                        </tr>

                        <tr>
                            <td style="border: none">
                                <strong style="font-size: 16px">Revenue</strong>
                            </td>
                            <td style="border: none"></td>
                        </tr>

                        <tr style="margin:10px 0px;">
                            <td style="border: none">
                                <p style="border-bottom:1px solid black!important;"></p>
                            </td>
                            <td style="border: none"></td>
                        </tr>



                        @if ($cattelSaleIncome)
                            <tr>
                                <td style="border: none; font-size: 13px;"">
                                    <strong>Sale Price </strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $cattelSaleIncome }}</td>
                                @php
                                    $total += $cattelSaleIncome;
                                    $total_receive += $cattelSaleIncome;
                                @endphp
                            </tr>
                        @endif

                        @if ($totalMilkProduction)
                            <tr>
                                <td style="border: none; font-size: 13px;">
                                    <strong>Milk Production ({{ $totalMilkProduction }}) Liters</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $milkSaleIncome }}</td>
                                @php
                                    $total += $milkSaleIncome;
                                    $total_receive += $milkSaleIncome;
                                @endphp
                            </tr>
                        @endif


                        <tr style="margin:10px 0px;">
                            <td style="border: none">
                                <p style="border-bottom:1px solid black!important;"></p>
                            </td>
                            <td style="border: none"></td>
                        </tr>
                        <tr>
                            <td style="border: none">
                                <strong style="font-size: 16px">Total Income</strong>
                            </td>
                            <td style="border: none" class="text-right">{{ $total_receive }}</td>
                        </tr>

                    </tbody>

                </table>





            </div>
            <div class="col-md-6">
                <table class="table">

                    <tbody style="border: 1px solid #d3d3d3">

                        <tr style="background: #d3d3d3">
                            <td colspan="2" class="text-center">
                                <strong style="font-size: 14px">Cash-out Flow (Expense)</strong>
                            </td>


                        </tr>
                        <tr>
                            <td style="border: none; font-size: 16px"><strong>Expense Description</strong> </td>
                        </tr>


                        <tr style="margin:10px 0px;">
                            <td style="border: none">
                                <p style="border-bottom:1px solid black!important;"></p>
                            </td>
                            <td style="border: none"></td>
                        </tr>
                        @if ($cattelPurchaseExpenses)
                            <tr>
                                <td style="border: none">
                                    <strong style="font-size: 13px">Purchase Price</strong>
                                </td>
                                <td style="border: none" class="text-right">{{ $cattelPurchaseExpenses }}</td>
                                @php
                                    $total -= $cattelPurchaseExpenses;
                                    $total_expense += $cattelPurchaseExpenses;
                                @endphp
                            </tr>
                        @endif

                        @if (!empty($feedSummary))
                            <tr>
                                <td style="border: none; font-size: 16px"><strong>Food expenses</strong> </td>
                            </tr>

                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important;"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>

                            @foreach ($feedSummary as $data)
                                <tr>
                                    <td style="border: none">
                                        <strong style="font-size: 13px">{{ $data['item_name'] ?? '' }}
                                            ({{ $data['total_quantity'] }} {{ $data['unit_name'] }})
                                        </strong>
                                    </td>
                                    <td style="border: none" class="text-right">{{ $data['total_cost'] ?? 0 }}
                                    </td>

                                    @php
                                        $total -= $data['total_cost'];
                                        $total_expense += $data['total_cost'];
                                    @endphp
                                </tr>
                            @endforeach

                        @endif

                        @if (!empty($vaccineSummary))
                            <tr>
                                <td style="border: none; font-size: 16px"><strong>Vaccine expenses</strong> </td>
                            </tr>

                            <tr style="margin:10px 0px;">
                                <td style="border: none">
                                    <p style="border-bottom:1px solid black!important;"></p>
                                </td>
                                <td style="border: none"></td>
                            </tr>

                            @foreach ($vaccineSummary as $data)
                                <tr>
                                    <td style="border: none">
                                        <strong style="font-size: 13px">{{ $data['item_name'] ?? '' }}
                                            ({{ $data['total_quantity'] }} {{ $data['unit_name'] }})
                                        </strong>
                                    </td>
                                    <td style="border: none" class="text-right">{{ $data['total_cost'] ?? 0 }}
                                    </td>

                                    @php
                                        $total -= $data['total_cost'];
                                        $total_expense += $data['total_cost'];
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


                    </tbody>

                </table>

            </div>

        </div>
        <div class="row mt-4">
            <div class="col-md-6 offset-md-3">
                <table class="table">
                    <tbody style="border: 1px solid #d3d3d3">
                        <tr style="background: #f0f0f0">
                            <td colspan="2" class="text-center">
                                <strong style="font-size:16px">Summary (সারসংক্ষেপ)</strong>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Total Income (মোট আয়)</strong></td>
                            <td class="text-right">{{ $total_receive }}</td>
                        </tr>

                        <tr>
                            <td><strong>Total Expense (মোট ব্যয়)</strong></td>
                            <td class="text-right">{{ $total_expense }}</td>
                        </tr>

                        <tr>
                            <td>
                                <strong>
                                    @if ($total >= 0)
                                        Net Profit (নিট লাভ)
                                    @else
                                        Net Loss (নিট লোকসান)
                                    @endif
                                </strong>
                            </td>
                            <td class="text-right">
                                <strong>{{ abs($total) }}</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
<style>
    @media print {
        body {
            margin: 0;
            padding: 0;
        }

        #printableArea {
            padding: 40px 50px;
            /* top-bottom | left-right */
        }

        @page {
            size: A4;
            margin: 20mm;
            /* page side margin */
        }
    }
</style>

<script>
    function printDiv(divId) {
        var printContents = document.getElementById(divId).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
