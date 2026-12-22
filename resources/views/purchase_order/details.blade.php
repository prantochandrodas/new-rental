<!-- Modal Header -->
<div class="modal-header bg-info text-white">
    <h5 class="modal-title">ক্রয় আদেশ ইনভয়েস</h5>
    <button type="button" class="close text-white" data-bs-dismiss="modal">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body p-4" style="background:#f8f9fa;">

    <div class="po-view">

        {{-- Header --}}
        <div class="po-header">
            <div>
                <h2>{{ Session::get('company_name') }}</h2>
                <div class="sub">ক্রয় আদেশ (Purchase Order)</div>
            </div>
            <div class="date">
                <strong>তারিখ:</strong>
                {{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}<br>
                <strong>ক্রয় আদেশ নং:</strong> {{ $data->qunick_no ?? '' }}
            </div>
        </div>

        {{-- Info --}}
        <div class="po-info">
            <div class="po-info-box">
                <h4>আদেশ তথ্য</h4>
                <div><strong>ক্রয় আদেশ নং:</strong> {{ $data->qunick_no ?? '' }}</div>
                <div><strong>রিকুইজিশন নং:</strong> {{ $data->requisition->ref_no ?? '' }}</div>
                <div><strong>তারিখ:</strong> {{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}</div>
            </div>

            <div class="po-info-box">
                <h4>সরবরাহকারী তথ্য</h4>
                <div><strong>নাম:</strong> {{ $data->supplier->name ?? '' }}</div>
                <div><strong>ফোন:</strong> {{ $data->supplier->contact_number ?? '' }}</div>
                <div><strong>ইমেইল:</strong> {{ $data->supplier->email ?? '' }}</div>
                <div><strong>ঠিকানা:</strong> {{ $data->supplier->address ?? '' }}</div>
            </div>
        </div>

        {{-- Items --}}
        <div class="table-responsive">
            <table class="po-items">
                <thead>
                    <tr>
                        <th style="width: 8%;">ক্র/নং</th>
                        <th>আইটেম নাম</th>
                        <th style="width: 25%;">রিকুইজিশন পরিমাণ</th>
                        <th style="width: 25%;">ক্রয় আদেশ পরিমাণ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data->details as $item)
                        <tr>
                            <td class="c">{{ $loop->iteration }}</td>
                            <td>{{ $item->item->name ?? '' }}</td>
                            <td class="c">{{ $item->quantity ?? 0 }}</td>
                            <td class="c">{{ $item->receive_quantity ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="r">মোট</td>
                        <td class="c">{{ $data->details->sum('quantity') }}</td>
                        <td class="c">{{ $data->details->sum('receive_quantity') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Signature --}}
        <div class="po-signatures">
            <div class="po-sign">প্রস্তুতকারী</div>
            <div class="po-sign">যাচাইকারী</div>
            <div class="po-sign">অনুমোদনকারী</div>
        </div>

        <div class="po-footer-note">
            এই ক্রয় আদেশটি সিস্টেম দ্বারা প্রস্তুতকৃত
        </div>

    </div>
</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <a href="{{ route('purchase-order.print', $data->id) }}" target="_blank" class="btn btn-primary">
        <i class="fa fa-print"></i> প্রিন্ট
    </a>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
        বন্ধ করুন
    </button>
</div>

<style>
    .po-view {
        background: #fff;
        color: #000;
        padding: 20px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        font-size: 13px;
    }

    .po-view * {
        color: #000;
    }

    /* Header */
    .po-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }

    .po-header h2 {
        margin: 0 0 4px;
        font-size: 22px;
    }

    .po-header .sub {
        font-size: 13px;
    }

    .po-header .date {
        text-align: right;
        line-height: 1.6;
    }

    /* Info boxes */
    .po-info {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
    }

    .po-info-box {
        width: 50%;
        border: 1px solid #000;
        padding: 8px 12px;
        line-height: 1.7;
        background: #fff;
    }

    .po-info-box h4 {
        margin: 0 0 4px;
        padding-bottom: 4px;
        font-size: 14px;
        border-bottom: 1px dashed #000;
    }

    /* Items table */
    table.po-items {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
        background: #fff;
    }

    table.po-items th,
    table.po-items td {
        border: 1px solid #000;
        padding: 7px 8px;
        background: #fff;
    }

    table.po-items thead th {
        text-align: center;
        font-weight: bold;
    }

    table.po-items td.c {
        text-align: center;
    }

    table.po-items td.r {
        text-align: right;
    }

    table.po-items tfoot td {
        font-weight: bold;
    }

    /* Signature */
    .po-signatures {
        display: flex;
        justify-content: space-between;
        margin-top: 70px;
    }

    .po-sign {
        width: 28%;
        text-align: center;
        border-top: 1px solid #000;
        padding-top: 5px;
        font-size: 13px;
    }

    .po-footer-note {
        margin-top: 30px;
        text-align: center;
        font-size: 11px;
        border-top: 1px solid #000;
        padding-top: 6px;
    }

    @media (max-width: 576px) {
        .po-info {
            flex-direction: column;
        }

        .po-info-box {
            width: 100%;
        }
    }
</style>
