<style>
    .sl-wrap {
        background: #fff;
        padding: 20px 22px;
        margin-top: 12px;
    }

    .sl-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .sl-table th,
    .sl-table td {
        border: 1px solid #9fb3c8;
        padding: 5px 8px;
    }

    .sl-head {
        background: #1a3a5c;
        color: #fff;
        text-align: center;
    }

    .sl-subhead {
        background: #2c5282;
        color: #fff;
        text-align: center;
    }

    .sl-open {
        background: #e8f5e9;
        color: #1b5e20;
        font-weight: bold;
    }

    .sl-total {
        background: #e6edf5;
        font-weight: bold;
    }

    .sl-grand {
        background: #1a3a5c;
        color: #fff;
        font-weight: bold;
    }

    .sl-r {
        text-align: right;
    }

    .sl-c {
        text-align: center;
    }

    .sl-summary {
        width: 320px;
        margin-left: auto;
        margin-top: 16px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .sl-summary td {
        border: 1px solid #9fb3c8;
        padding: 6px 10px;
    }

    .sl-sign {
        display: flex;
        gap: 20px;
        margin-top: 70px;
    }

    .sl-sign div {
        flex: 1;
        text-align: center;
        border-top: 1px solid #555;
        padding-top: 4px;
        font-size: 13px;
    }

    @media print {

        .sl-head,
        .sl-subhead,
        .sl-open,
        .sl-total,
        .sl-grand {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="container">
    <div class="sl-wrap">
        <div class="text-right mb-2">
            <button class="btn btn-secondary btn-sm" onclick="printArea('ledgerPrintArea')">
                <i class="fa fa-print"></i> প্রিন্ট
            </button>
        </div>

        <div id="ledgerPrintArea">
            <div class="text-center mb-3">
                <h4 class="mb-1"><b>{{ $company_name }}</b></h4>
                <h5 class="d-inline-block pb-1" style="border-bottom:2px solid #1a3a5c;">সাপ্লায়ার লেজার</h5>
                <div class="mt-2" style="font-size:13px;">
                    সাপ্লায়ার : <b>{{ $supplier->name ?? '-' }}</b>
                </div>
                <div style="font-size:13px;">
                    তারিখ : <b>{{ date('d-M-Y', strtotime($from_date)) }}</b> থেকে
                    <b>{{ date('d-M-Y', strtotime($to_date)) }}</b>
                </div>
                <hr style="border-top:1px solid #1a3a5c;">
            </div>

            @if ($supplier)
                @php $rowCount = max($paymentRows->count(), $purchaseRows->count()); @endphp

                <table class="sl-table">
                    <thead>
                        <tr class="sl-head">
                            <th rowspan="2" style="width:50px;">ক্র.<br>নং</th>
                            <th colspan="3">আয়ের বিবরণ (পরিশোধ / Payment)</th>
                            <th colspan="3">ব্যয়ের বিবরণ (ক্রয় / Purchase)</th>
                        </tr>
                        <tr class="sl-subhead">
                            <th style="width:100px;">তারিখ</th>
                            <th>বিবরণ</th>
                            <th style="width:110px;">প্রাপ্তি (৳)</th>
                            <th style="width:100px;">তারিখ</th>
                            <th>বিবরণ</th>
                            <th style="width:110px;">মোট (৳)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="sl-open">
                            <td class="sl-c">—</td>
                            <td colspan="3" class="sl-c">Opening Balance</td>
                            <td colspan="3" class="sl-r">৳ {{ number_format($openingBalance, 2) }}</td>
                        </tr>

                        @for ($i = 0; $i < $rowCount; $i++)
                            @php
                                $pay = $paymentRows[$i] ?? null;
                                $pur = $purchaseRows[$i] ?? null;
                            @endphp
                            <tr>
                                <td class="sl-c">{{ $i + 1 }}</td>
                                <td>{{ $pay ? date('d-M-Y', strtotime($pay->date)) : '' }}</td>
                                <td>{{ $pay->description ?? '' }}</td>
                                <td class="sl-r">{{ $pay ? number_format($pay->amount, 2) : '' }}</td>
                                <td>{{ $pur ? date('d-M-Y', strtotime($pur->date)) : '' }}</td>
                                <td>{{ $pur->description ?? '' }}</td>
                                <td class="sl-r">{{ $pur ? number_format($pur->amount, 2) : '' }}</td>
                            </tr>
                        @endfor

                        @if ($rowCount == 0)
                            <tr>
                                <td colspan="7" class="sl-c text-muted">এই সময়ে কোনো লেনদেন নেই</td>
                            </tr>
                        @endif

                        <tr class="sl-total">
                            <td></td>
                            <td colspan="2" class="sl-r">মোট পরিশোধ</td>
                            <td class="sl-r">{{ number_format($totalPayment, 2) }}</td>
                            <td colspan="2" class="sl-r">মোট ক্রয়</td>
                            <td class="sl-r">{{ number_format($totalPurchase, 2) }}</td>
                        </tr>
                        <tr class="sl-grand">
                            <td colspan="4" class="sl-r">মোট আয়: ৳ {{ number_format($totalPayment, 2) }}</td>
                            <td colspan="3" class="sl-r">মোট ব্যয়: ৳ {{ number_format($totalPurchase, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                <table class="sl-summary">
                    <tr style="background:#e8f5e9;">
                        <td>Opening Balance</td>
                        <td class="sl-r"><b>৳ {{ number_format($openingBalance, 2) }}</b></td>
                    </tr>
                    <tr style="background:#fde8e8;">
                        <td style="color:#b00020;">মোট ব্যয় (ক্রয়)</td>
                        <td class="sl-r" style="color:#b00020;"><b>৳ {{ number_format($totalPurchase, 2) }}</b></td>
                    </tr>
                    <tr style="background:#e8f5e9;">
                        <td style="color:#1b5e20;">মোট আয় (পরিশোধ)</td>
                        <td class="sl-r" style="color:#1b5e20;"><b>৳ {{ number_format($totalPayment, 2) }}</b></td>
                    </tr>
                    <tr style="background:{{ $netBalance < 0 ? '#b00020' : '#1b5e20' }}; color:#fff;">
                        <td><b>{{ $netBalance < 0 ? 'সাপ্লায়ারকে দিতে হবে' : 'অগ্রিম / পাওনা' }}</b></td>
                        <td class="sl-r"><b>৳ {{ number_format(abs($netBalance), 2) }}</b></td>
                    </tr>
                </table>

                <div class="sl-sign">
                    <div>প্রস্তুতকারী</div>
                    <div>যাচাইকারী</div>
                    <div>অনুমোদনকারী</div>
                </div>
            @else
                <p class="text-center text-danger">সাপ্লায়ার পাওয়া যায়নি।</p>
            @endif
        </div>
    </div>
</div>

<script>
    // Fallback: jodi layout e age thekei printArea() thake, seta-i use hobe
    if (typeof window.printArea === 'undefined') {
        window.printArea = function(id) {
            var content = document.getElementById(id).innerHTML;
            var original = document.body.innerHTML;
            document.body.innerHTML = content;
            window.print();
            document.body.innerHTML = original;
            window.location.reload();
        };
    }
</script>
