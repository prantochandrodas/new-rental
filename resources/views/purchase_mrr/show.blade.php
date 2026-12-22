<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">পণ্য ক্রয় বিল তথ্য</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <div class="mrr-view">

        {{-- Header --}}
        <div class="mv-header">
            <div>
                <h2>{{ Session::get('company_name') }}</h2>
                <div class="mv-sub">পণ্য বিল রশিদ </div>
            </div>
            <div class="mv-date">
                <strong>তারিখ:</strong>
                {{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}<br>
                <strong>রেফ. নং:</strong> {{ $data->qunick_no ?? '' }}
            </div>
        </div>

        {{-- Info --}}
        <div class="mv-info">
            <div class="mv-info-box">
                <h4>বিল তথ্য</h4>
                <div><strong>রেফ. নং:</strong> {{ $data->qunick_no ?? '' }}</div>
                <div><strong>ক্রয় আদেশ নং:</strong> {{ $data->purchaseOrder->qunick_no ?? '' }}</div>
                <div><strong>তারিখ:</strong> {{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}</div>
            </div>

            <div class="mv-info-box">
                <h4>সরবরাহকারী তথ্য</h4>
                <div><strong>নাম:</strong> {{ $data->supplier->name ?? '' }}</div>
                <div><strong>ফোন:</strong> {{ $data->supplier->contact_number ?? '' }}</div>
                <div><strong>ইমেইল:</strong> {{ $data->supplier->email ?? '' }}</div>
                <div><strong>ঠিকানা:</strong> {{ $data->supplier->address ?? '' }}</div>
            </div>
        </div>

        {{-- Items --}}
        <div class="mv-table-wrap">
            <table class="mv-items">
                <thead>
                    <tr>
                        <th style="width: 8%;">ক্র/নং</th>
                        <th style="width: 37%;">আইটেম নাম</th>
                        <th style="width: 15%;">পরিমাণ</th>
                        <th style="width: 20%;">মূল্য</th>
                        <th style="width: 20%;">মোট মূল্য</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data->details as $item)
                        <tr>
                            <td class="c">{{ $loop->iteration }}</td>
                            <td>{{ $item->item->name ?? '' }}</td>
                            <td class="c">{{ $item->quantity ?? 0 }}</td>
                            <td class="r">{{ number_format($item->price ?? 0, 2) }}</td>
                            <td class="r">{{ number_format($item->total_price ?? 0, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="r">মোট</td>
                        <td class="c">{{ $data->details->sum('quantity') }}</td>
                        <td></td>
                        <td class="r">{{ number_format($data->details->sum('total_price'), 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Signature --}}
        <div class="mv-signatures">
            <div class="mv-sign">প্রস্তুতকারী</div>
            <div class="mv-sign">গ্রহণকারী</div>
            <div class="mv-sign">অনুমোদনকারী</div>
        </div>

        <div class="mv-footer-note">
            এই বিল Invoice সিস্টেম দ্বারা প্রস্তুতকৃত
        </div>

    </div>
</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>

<style>
    .mrr-view,
    .mrr-view * {
        box-sizing: border-box;
        color: #000;
    }

    .mrr-view {
        font-family: "Noto Sans Bengali", "SolaimanLipi", "Kalpurush", Arial, sans-serif;
        font-size: 13px;
        background: #fff;
        padding: 10px 15px;
    }

    /* ---------- Header ---------- */
    .mrr-view .mv-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }

    .mrr-view .mv-header h2 {
        margin: 0 0 4px;
        font-size: 22px;
    }

    .mrr-view .mv-sub {
        font-size: 13px;
    }

    .mrr-view .mv-date {
        text-align: right;
        line-height: 1.6;
    }

    /* ---------- Info boxes ---------- */
    .mrr-view .mv-info {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
    }

    .mrr-view .mv-info-box {
        width: 50%;
        border: 1px solid #000;
        padding: 8px 12px;
        line-height: 1.7;
        background: #fff;
    }

    .mrr-view .mv-info-box h4 {
        margin: 0 0 4px;
        padding-bottom: 4px;
        font-size: 14px;
        border-bottom: 1px dashed #000;
    }

    /* ---------- Items table ---------- */
    .mrr-view .mv-table-wrap {
        overflow-x: auto;
    }

    .mrr-view table.mv-items {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
        background: #fff;
    }

    .mrr-view table.mv-items th,
    .mrr-view table.mv-items td {
        border: 1px solid #000;
        padding: 7px 8px;
        background: #fff;
    }

    .mrr-view table.mv-items thead th {
        text-align: center;
        font-weight: bold;
    }

    .mrr-view table.mv-items td.c {
        text-align: center;
    }

    .mrr-view table.mv-items td.r {
        text-align: right;
    }

    .mrr-view table.mv-items tfoot td {
        font-weight: bold;
    }

    /* ---------- Signature ---------- */
    .mrr-view .mv-signatures {
        display: flex;
        justify-content: space-between;
        margin-top: 70px;
    }

    .mrr-view .mv-sign {
        width: 28%;
        text-align: center;
        border-top: 1px solid #000;
        padding-top: 5px;
        font-size: 13px;
    }

    .mrr-view .mv-footer-note {
        margin-top: 30px;
        text-align: center;
        font-size: 11px;
        border-top: 1px solid #000;
        padding-top: 6px;
    }
</style>
