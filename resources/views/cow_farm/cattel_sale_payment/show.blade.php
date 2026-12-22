<div class="modal-header">
    <h5 class="modal-title">পেমেন্ট বিস্তারিত - {{ $payment->receipt_no }}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="row mb-3">
        <div class="col-md-6"><strong>কাস্টমার:</strong> {{ $payment->customer?->name }}</div>
        <div class="col-md-6"><strong>তারিখ:</strong> {{ \Carbon\Carbon::parse($payment->date)->format('d M Y') }}</div>
        <div class="col-md-6"><strong>তহবিল:</strong> {{ $payment->payment_type }}</div>
        <div class="col-md-6"><strong>ধরন:</strong> {{ $payment->is_advance ? 'অগ্রিম' : 'বকেয়া আদায়' }}</div>
        @if ($payment->fund_id == 1)
            <div class="col-md-6"><strong>ব্যাংক:</strong> {{ $payment->bank_name }}</div>
            <div class="col-md-6"><strong>অ্যাকাউন্ট:</strong> {{ $payment->account_no }}</div>
            <div class="col-md-6"><strong>চেক নম্বর:</strong> {{ $payment->cheque_no }}</div>
            <div class="col-md-6"><strong>চেক ইস্যুর তারিখ:</strong> {{ $payment->cheque_issue_date }}</div>
        @endif
    </div>

    <table class="table table-bordered text-center">
        <thead>
            <tr class="bg-info">
                <th>ক্র/নং</th>
                <th>বিক্রয় নম্বর</th>
                <th>পরিশোধ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payment->details as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->sale?->qunick_no }}</td>
                    <td>{{ number_format($d->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">মোট</th>
                <th>{{ number_format($payment->amount, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>

<div class="modal-footer">
    @if ($payment->status == 0 && auth()->user()->role == 'SuperAdmin')
        <button class="btn btn-success payment-action" data-id="{{ $payment->id }}" data-status="1">
            <i class="fa fa-check"></i> Approve
        </button>
        <button class="btn btn-danger payment-action" data-id="{{ $payment->id }}" data-status="2">
            <i class="fa fa-times"></i> Reject
        </button>
    @endif
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
</div>
