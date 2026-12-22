<div class="cl-wrap">
    {{-- ═══════════ BUTTONS ═══════════ --}}
    <div class="cl-btns d-print-none">

        <button onclick="window.print()" class="cl-btn cl-btn-print d-print-none">
            <i class="fas fa-print"></i> প্রিন্ট
        </button>
    </div>
    {{-- ═══════════ HEADER ═══════════ --}}
    <div class="cl-header">
        <div class="co-name">{{ $company_name }}</div>
        <div class="doc-title">গবাদি পশু লেজার</div>
        <div class="meta">
            পশুর কোড : <strong>{{ $cattel->code ?? '' }}</strong>
            @if ($cattel->name)
                &nbsp;|&nbsp; নাম : <strong>{{ $cattel->name }}</strong>
            @endif
            @if (!empty($cattel->breed))
                &nbsp;|&nbsp; জাত : {{ $cattel->breed->name ?? '' }}
            @endif
        </div>
        <div class="meta">
            তারিখ : <strong>{{ date('d-M-Y', strtotime($from_date)) }}</strong>
            থেকে <strong>{{ date('d-M-Y', strtotime($to_date)) }}</strong>
        </div>
    </div>
    <hr class="cl-divider">

    {{-- ═══════════ LEDGER TABLE ═══════════ --}}
    @php
        $expenseRows = [];
        $sl = 1;

        $expenseRows[] = ['type' => 'section', 'desc' => 'পশু ক্রয় মূল্য'];
        $expenseRows[] = [
            'type' => 'purchasePrice',
            'date' => $cattel->purchase_date ? date('d-M-Y', strtotime($cattel->purchase_date)) : '—',
            'desc' => 'ক্রয় মূল্য',
            'net' => number_format($cattelPurchaseExpenses, 2),
        ];

        if (count($feedSummary) > 0) {
            $expenseRows[] = ['type' => 'section', 'desc' => 'খাদ্য ব্যয় (Feed Expense)'];
            foreach ($feedSummary as $f) {
                $expenseRows[] = [
                    'type' => 'item',
                    'sl' => $sl++,
                    'desc' => $f['item_name'],
                    'qty' => number_format($f['total_quantity'], 2),
                    'unit' => $f['unit_name'],
                    'rate' => number_format($f['unit_price'], 2),
                    'value' => number_format($f['total_cost'], 2),
                ];
            }
            $expenseRows[] = [
                'type' => 'subtotal',
                'desc' => 'মোট খাদ্য ব্যয়',
                'total' => number_format($totalFeedCost, 2),
            ];
        }

        if (count($vaccineSummary) > 0) {
            $expenseRows[] = ['type' => 'section', 'desc' => 'ভ্যাকসিন / ওষুধ (Vaccine & Medicine)'];
            foreach ($vaccineSummary as $v) {
                $expenseRows[] = [
                    'type' => 'item',
                    'sl' => $sl++,
                    'desc' => $v['item_name'],
                    'qty' => number_format($v['total_quantity'], 2),
                    'unit' => $v['unit_name'],
                    'rate' => number_format($v['unit_price'], 2),
                    'value' => number_format($v['total_cost'], 2),
                ];
            }
            $expenseRows[] = [
                'type' => 'subtotal',
                'desc' => 'মোট ভ্যাকসিন ব্যয়',
                'total' => number_format($totalVaccineCost, 2),
            ];
        }

        $incomeRows = [];

        if ($cattelSaleIncome > 0) {
            $incomeRows[] = [
                'type' => 'item',
                'date' => '20-Jun-2026',
                'desc' => 'পশু বিক্রয় আয়',
                'payment' => 'Cash',
                'amount' => number_format($cattelSaleIncome, 2),
            ];
        } else {
            $incomeRows[] = ['type' => 'section', 'desc' => 'পশু মূল্য'];
            $incomeRows[] = [
                'type' => 'purchasePrice',
                'date' => $cattel->purchase_date ? date('d-M-Y', strtotime($cattel->purchase_date)) : '—',
                'desc' => 'ক্রয় মূল্য',
                'net' => number_format($cattelPurchaseExpenses, 2),
            ];
        }

        // if ($milkRows->count() > 0) {
        //     $incomeRows[] = ['type' => 'section', 'desc' => 'দুধ উৎপাদন আয় (Milk Production Income)'];
        //     foreach ($milkRows as $row) {
        //         $dayTotal =
        //             ($row->morning_production ?? 0) + ($row->afternoon_production ?? 0) + ($row->night_production ?? 0);
        //         $dayIncome = $dayTotal * $row->milk_sale_rate;
        //         $incomeRows[] = [
        //             'type' => 'item',
        //             'date' => date('d-M-Y', strtotime($row->date)),
        //             'desc' => $dayTotal . ' লি. × ৳' . $row->milk_sale_rate,
        //             'payment' => 'Cash',
        //             'amount' => number_format($dayIncome, 2),
        //         ];
        //     }
        //     $incomeRows[] = [
        //         'type' => 'subtotal',
        //         'desc' => 'মোট দুধ আয়',
        //         'amount' => number_format($milkSaleIncome, 2),
        //     ];
        // }

        // dd($milkRows);
        if ($milkRows->count() > 0) {
            $incomeRows[] = [
                'type' => 'section',
                'desc' => 'দুধ উৎপাদন আয় (Milk Production Income)',
            ];

            // মোট দুধের পরিমাণ
            $totalMilk = $milkRows->sum('total_milk');

            // মোট দুধের আয়
            $totalMilkIncome = $milkRows->sum('income');

            // গড় দুধের রেট
            $averageMilkRate = $totalMilk > 0 ? $totalMilkIncome / $totalMilk : 0;

            $incomeRows[] = [
                'type' => 'item',
                'date' => '',
                'desc' => number_format($totalMilk, 2) . ' লি. × ৳' . number_format($averageMilkRate, 2),
                'payment' => 'Cash',
                'amount' => number_format($totalMilkIncome, 2),
            ];
        }

        $maxRows = max(count($expenseRows), count($incomeRows));
        while (count($expenseRows) < $maxRows) {
            $expenseRows[] = ['type' => 'empty'];
        }
        while (count($incomeRows) < $maxRows) {
            $incomeRows[] = ['type' => 'empty'];
        }
        $maxRows = max(count($expenseRows), count($incomeRows));
        while (count($expenseRows) < $maxRows) {
            $expenseRows[] = ['type' => 'empty'];
        }
        while (count($incomeRows) < $maxRows) {
            $incomeRows[] = ['type' => 'empty'];
        }
    @endphp

    <table class="cl-table">
        <thead>
            <tr>
                <th rowspan="2" style="width:4%">ক্র.<br>নং</th>
                <th colspan="3">আয়ের বিবরণ (Income Details)</th>
                <th colspan="6">ব্যয়ের বিবরণ (Expense Details)</th>
            </tr>
            <tr>
                <th style="width:8%">তারিখ</th>
                <th style="width:18%">বিবরণ</th>
                <th style="width:8%">প্রাপ্তি (৳)</th>
                <th style="width:8%">তারিখ</th>
                <th style="width:18%">বিবরণ</th>
                <th style="width:6%">পরিমাণ</th>
                <th style="width:6%">একক</th>
                <th style="width:7%">হার</th>
                <th style="width:7%">মোট (৳)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="ob-row">
                <td class="t-center">—</td>
                <td colspan="3" class="t-right t-bold">Opening Balance</td>
                <td colspan="6" class="t-right t-bold">
                    {{ $openingBalance < 0 ? '(' : '' }}৳
                    {{ number_format(abs($openingBalance), 2) }}{{ $openingBalance < 0 ? ')' : '' }}
                </td>
            </tr>

            @for ($i = 0; $i < $maxRows; $i++)
                @php
                    $e = $expenseRows[$i] ?? ['type' => 'empty'];
                    $inc = $incomeRows[$i] ?? ['type' => 'empty'];
                @endphp

                <tr
                    class="{{ ($e['type'] ?? '') === 'subtotal' || ($inc['type'] ?? '') === 'subtotal' ? 'cl-subtotal' : '' }}">

                    <td class="t-center">
                        {{ ($inc['type'] ?? '') === 'item' ? $i + 1 : '' }}
                    </td>

                    {{-- INCOME SIDE --}}
                    @if (($inc['type'] ?? '') === 'section')
                        <td colspan="3" class="cl-sec-inc">{{ $inc['desc'] ?? '' }}</td>
                    @elseif(($inc['type'] ?? '') === 'purchasePrice')
                        <td class="t-center">{{ $inc['date'] ?? '' }}</td>
                        <td class="t-bold">পশুর মূল্য</td>
                        <td class="t-right t-bold">{{ $inc['net'] ?? 0 }}</td>
                    @elseif(($inc['type'] ?? '') === 'item')
                        <td class="t-center">{{ $inc['date'] ?? '' }}</td>
                        <td>{{ $inc['desc'] ?? '' }}</td>
                        <td class="t-right">{{ $inc['amount'] ?? 0 }}</td>
                    @elseif(($inc['type'] ?? '') === 'subtotal')
                        <td colspan="2" class="t-right t-bold">{{ $inc['desc'] ?? '' }}</td>
                        <td class="t-right t-bold">{{ $inc['amount'] ?? 0 }}</td>
                    @else
                        <td colspan="3"></td>
                    @endif

                    {{-- EXPENSE SIDE --}}
                    @if (($e['type'] ?? '') === 'section')
                        <td colspan="6" class="cl-sec-exp">{{ $e['desc'] ?? '' }}</td>
                    @elseif(($e['type'] ?? '') === 'purchasePrice')
                        <td class="t-center">{{ $e['date'] ?? '' }}</td>
                        <td colspan="3" class="t-bold">ক্রয় মূল্য</td>
                        <td class="t-right">—</td>
                        <td class="t-right t-bold">{{ $e['net'] ?? 0 }}</td>
                    @elseif(($e['type'] ?? '') === 'item')
                        <td class="t-center">{{ $e['date'] ?? '' }}</td>
                        <td>{{ $e['desc'] ?? '' }}</td>
                        <td class="t-center">{{ $e['qty'] ?? 0 }}</td>
                        <td class="t-center">{{ $e['unit'] ?? '' }}</td>
                        <td class="t-right">{{ $e['rate'] ?? 0 }}</td>
                        <td class="t-right">{{ $e['value'] ?? 0 }}</td>
                    @elseif(($e['type'] ?? '') === 'subtotal')
                        <td colspan="5" class="t-right t-bold">{{ $e['desc'] ?? '' }}</td>
                        <td class="t-right t-bold">{{ $e['total'] ?? 0 }}</td>
                    @else
                        <td colspan="6"></td>
                    @endif
                </tr>
            @endfor

            <tr class="cl-total">
                <td colspan="4" class="t-right">মোট আয়: ৳ {{ number_format($totalIncome ?? 0, 2) }}</td>
                <td colspan="6" class="t-right">মোট ব্যয়: ৳ {{ number_format($totalExpense ?? 0, 2) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- ═══════════ SUMMARY BOX ═══════════ --}}
    <table class="cl-summary">
        <tr style="background:#e8f4e8;">
            <td style="color:#155724;">Opening Balance</td>
            <td class="t-right t-bold" style="color:#155724;">
                {{ $openingBalance < 0 ? '(' : '' }}৳
                {{ number_format(abs($openingBalance), 2) }}{{ $openingBalance < 0 ? ')' : '' }}
            </td>
        </tr>
        <tr class="s-exp">
            <td>মোট ব্যয়</td>
            <td class="t-right t-bold">৳ {{ number_format($totalExpense, 2) }}</td>
        </tr>
        <tr class="s-inc">
            <td>মোট আয়</td>
            <td class="t-right t-bold">৳ {{ number_format($totalIncome, 2) }}</td>
        </tr>
        <tr class="{{ $netBalance >= 0 ? 's-profit' : 's-loss' }}">
            <td class="t-bold">{{ $netBalance >= 0 ? 'নিট মুনাফা' : 'নিট ক্ষতি' }}</td>
            <td class="t-right t-bold">
                {{ $netBalance < 0 ? '(' : '' }}৳
                {{ number_format(abs($netBalance), 2) }}{{ $netBalance < 0 ? ')' : '' }}
            </td>
        </tr>
    </table>
    <div class="clearfix"></div>

    {{-- ═══════════ SIGNATURES ═══════════ --}}
    <div class="cl-sigs">
        <div class="cl-sig">প্রস্তুতকারী</div>
        <div class="cl-sig">যাচাইকারী</div>
        <div class="cl-sig">অনুমোদনকারী</div>
    </div>


</div>

<style>
    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0
    }

    .cl-wrap {
        font-family: 'Noto Sans Bengali', 'SolaimanLipi', Arial, sans-serif;
        font-size: 14px;
        color: #1a1a2e;
        padding: 24px 28px;
        background: #fff;
        max-width: 1200px;
        margin: auto;
    }

    /* Header */
    .cl-header {
        text-align: center;
        margin-bottom: 18px
    }

    .cl-header .co-name {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e
    }

    .cl-header .doc-title {
        display: inline-block;
        font-size: 16px;
        font-weight: 700;
        color: #1a5fa8;
        border-bottom: 2.5px solid #1a5fa8;
        padding-bottom: 3px;
        margin: 6px 0 8px;
    }

    .cl-header .meta {
        font-size: 13px;
        color: #444;
        line-height: 2
    }

    .cl-header .meta strong {
        color: #1a1a2e
    }

    .cl-divider {
        border: none;
        border-top: 2px solid #1a5fa8;
        margin: 12px 0 16px
    }

    /* Table */
    .cl-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px
    }

    .cl-table th,
    .cl-table td {
        border: 1px solid #b0bec5;
        padding: 7px 9px;
        vertical-align: middle
    }

    .cl-table thead tr:first-child th {
        background: #1a3a5c;
        color: #fff;
        text-align: center;
        font-size: 13px;
        font-weight: 700
    }

    .cl-table thead tr:last-child th {
        background: #2c5f8a;
        color: #ddeeff;
        text-align: center;
        font-size: 12px;
        font-weight: 500
    }

    .cl-sec-exp {
        background: #fff3cd;
        color: #6a4000;
        font-weight: 700;
        text-align: center;
        font-size: 13px
    }

    .cl-sec-inc {
        background: #cde8f5;
        color: #0a4a6e;
        font-weight: 700;
        text-align: center;
        font-size: 13px
    }

    .ob-row td {
        background: #e8f4e8;
        color: #155724;
        font-weight: 700
    }

    .cl-subtotal td {
        background: #e8eef6;
        font-weight: 700;
        font-size: 13px
    }

    .cl-total td {
        background: #1a3a5c;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        border-color: #2c5f8a
    }

    .t-right {
        text-align: right
    }

    .t-center {
        text-align: center
    }

    .t-bold {
        font-weight: 700
    }

    /* Summary */
    .cl-summary {
        float: right;
        width: 320px;
        border-collapse: collapse;
        font-size: 14px;
        margin-top: 14px;
        border: 1px solid #b0bec5
    }

    .cl-summary td {
        border: 1px solid #b0bec5;
        padding: 9px 14px
    }

    .cl-summary .s-exp td {
        background: #fde8e8;
        color: #7a0000
    }

    .cl-summary .s-inc td {
        background: #e6f4ea;
        color: #155724
    }

    .cl-summary .s-profit td {
        background: #155724;
        color: #fff;
        font-weight: 700
    }

    .cl-summary .s-loss td {
        background: #c0392b;
        color: #fff;
        font-weight: 700
    }

    .clearfix::after {
        content: "";
        display: table;
        clear: both
    }

    /* Signatures */
    .cl-sigs {
        display: flex;
        gap: 24px;
        margin-top: 48px;
        clear: both
    }

    .cl-sig {
        flex: 1;
        text-align: center;
        padding-top: 8px;
        border-top: 1.5px solid #888;
        font-size: 13px;
        color: #444
    }

    /* Buttons */
    .cl-btns {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 16px
    }

    .cl-btn {
        font-size: 13px;
        padding: 8px 18px;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: inherit;
        text-decoration: none
    }

    .cl-btn-pdf {
        background: #c0392b;
        color: #fff
    }

    .cl-btn-print {
        background: #5a6474;
        color: #fff
    }

    .cl-btn:hover {
        opacity: .88
    }

    @media print {

        body * {
            visibility: hidden;
        }

        .cl-wrap,
        .cl-wrap * {
            visibility: visible;
        }

        .cl-wrap {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 100%;
            padding: 10px;
            margin: 0;
        }

        .d-print-none {
            display: none !important;
        }
    }
</style>

<script>
    function printDiv(className) {

        let content = document.querySelector('.' + className).innerHTML;

        let printWindow = window.open('', '', 'width=1200,height=800');

        printWindow.document.write(`
            <html>
            <head>
                <title>Print</title>

                <!-- যদি Bootstrap ব্যবহার করেন -->
                <link rel="stylesheet"
                    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

                <style>
                    ${document.querySelector('style').innerHTML}
                </style>
            </head>

            <body>
                <div class="cl-wrap">
                    ${content}
                </div>
            </body>
            </html>
        `);

        printWindow.document.close();

        printWindow.onload = function() {
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        };
    }
</script>
