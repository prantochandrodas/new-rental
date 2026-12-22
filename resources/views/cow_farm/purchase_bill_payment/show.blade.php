@php
    $supplierName = $payment->supplier?->name ?? ($payment->details->first()?->mrr?->supplier?->name ?? '');

    $statusMap = [
        1 => ['label' => 'Approved', 'class' => 'pd-status--approved'],
        2 => ['label' => 'Rejected', 'class' => 'pd-status--rejected'],
    ];
    $status = $statusMap[$payment->status] ?? ['label' => 'Pending', 'class' => 'pd-status--pending'];

    $hasBank = $payment->bank_id || $payment->account_id || $payment->check_no;
    $totalMrr = $payment->details->sum(fn($d) => $d->mrr?->total_amount ?? 0);
    $totalPaid = $payment->details->sum('amount');
    $totalDue = $payment->details->sum(fn($d) => $d->mrr?->due_amount ?? 0);
@endphp

<style>
    /* Palette: original #4caf50 green + Bootstrap neutrals */
    .pd {
        --pd-primary: #4caf50;
        --pd-primary-dark: #388e3c;
        --pd-tint: #f1f8f1;
        --pd-ink: #212529;
        --pd-muted: #6c757d;
        --pd-line: #e3e7ea;
        color: var(--pd-ink);
    }

    /* Header: clean white, thin green accent line */
    .pd .modal-header {
        border-bottom: 3px solid var(--pd-primary);
        padding: 1rem 1.5rem;
    }

    .pd .modal-title {
        font-weight: 700;
        color: var(--pd-primary-dark);
    }

    .pd .modal-body {
        padding: 1.5rem;
        background: #fff;
    }

    /* Top row: amount (hero) + status */
    .pd-top {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        padding-bottom: 1.25rem;
        margin-bottom: 1.25rem;
        border-bottom: 1px dashed var(--pd-line);
    }

    .pd-label {
        font-size: .8rem;
        color: var(--pd-muted);
        margin-bottom: .2rem;
    }

    .pd-amount {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.1;
        color: var(--pd-primary-dark);
        font-variant-numeric: tabular-nums;
    }

    .pd-amount small {
        font-size: 1rem;
        font-weight: 600;
        margin-left: .25rem;
    }

    .pd-status {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        font-weight: 700;
        font-size: .9rem;
        padding: .3rem .8rem;
        border-radius: 999px;
    }

    .pd-status::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .pd-status--approved {
        color: #198754;
        background: #e8f5ee;
    }

    .pd-status--rejected {
        color: #dc3545;
        background: #fdecee;
    }

    .pd-status--pending {
        color: #b78103;
        background: #fff6dd;
    }

    /* Info grid: no heavy borders, spacing does the work */
    .pd-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.1rem 2rem;
        margin-bottom: 1.75rem;
    }

    .pd-value {
        font-weight: 600;
        word-break: break-word;
    }

    /* Section heading */
    .pd-heading {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: .75rem;
    }

    /* Table */
    .pd-table-wrap {
        border: 1px solid var(--pd-line);
        border-radius: 10px;
        overflow-x: auto;
    }

    .pd-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        font-size: .9rem;
        white-space: nowrap;
    }

    .pd-table thead th {
        background: var(--pd-primary);
        color: #fff;
        font-weight: 600;
        padding: .75rem .9rem;
        text-align: center;
        border: 0;
    }

    .pd-table tbody td {
        padding: .75rem .9rem;
        text-align: center;
        border-bottom: 1px solid var(--pd-line);
        vertical-align: middle;
    }

    .pd-table tbody tr:nth-child(even) td {
        background: #fafbfa;
    }

    .pd-table tbody tr:hover td {
        background: var(--pd-tint);
    }

    .pd-table .num {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .pd-table .paid {
        color: #198754;
        font-weight: 600;
    }

    .pd-table .due {
        color: #dc3545;
        font-weight: 600;
    }

    .pd-table tfoot td {
        background: var(--pd-tint);
        color: var(--pd-primary-dark);
        font-weight: 700;
        padding: .85rem .9rem;
        border-top: 2px solid var(--pd-primary);
        font-variant-numeric: tabular-nums;
    }

    .pd-empty {
        padding: 2rem 1rem !important;
        color: var(--pd-muted);
    }

    /* Footer */
    .pd .modal-footer {
        padding: .9rem 1.5rem;
        border-top: 1px solid var(--pd-line);
        gap: .5rem;
    }

    .pd .modal-footer .btn {
        border-radius: 8px;
        padding: .5rem 1.4rem;
        font-weight: 500;
    }

    .pd .btn-success {
        background-color: var(--pd-primary);
        border-color: var(--pd-primary);
    }

    .pd .btn-success:hover {
        background-color: var(--pd-primary-dark);
        border-color: var(--pd-primary-dark);
    }

    @media (max-width: 575.98px) {
        .pd-info {
            grid-template-columns: 1fr;
        }

        .pd-amount {
            font-size: 1.6rem;
        }
    }
</style>

<div class="pd">
    <div class="modal-header">
        <h5 class="modal-title w-100 text-center">পেমেন্টের বিবরণ</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        {{-- Amount + status --}}
        <div class="pd-top">
            <div>
                <div class="pd-label">মোট পরিমাণ</div>
                <div class="pd-amount">{{ number_format((float) $payment->amount, 2) }}<small>Tk.</small></div>
            </div>
            <div class="text-end">
                <div class="pd-label">স্ট্যাটাস</div>
                <span class="pd-status {{ $status['class'] }}">{{ $status['label'] }}</span>
            </div>
        </div>

        {{-- Payment info --}}
        <div class="pd-info">
            <div>
                <div class="pd-label">রিসিপ্ট নং</div>
                <div class="pd-value">{{ $payment->qunick_no }}</div>
            </div>
            <div>
                <div class="pd-label">সরবরাহকারী</div>
                <div class="pd-value">{{ $supplierName ?: '—' }}</div>
            </div>
            <div>
                <div class="pd-label">পেমেন্টের তারিখ</div>
                <div class="pd-value">
                    {{ $payment->date ? \Carbon\Carbon::parse($payment->date)->format('d F Y') : '—' }}
                </div>
            </div>
            <div>
                <div class="pd-label">পেমেন্টের তহবিল</div>
                <div class="pd-value">{{ $payment->fund?->name ?: '—' }}</div>
            </div>
            @if ($hasBank)
                <div>
                    <div class="pd-label">ব্যাংক</div>
                    <div class="pd-value">{{ $payment->bank?->name ?: '—' }}</div>
                </div>
                <div>
                    <div class="pd-label">অ্যাকাউন্ট</div>
                    <div class="pd-value">
                        {{ $payment->account?->account_no ?? ($payment->account?->account_number ?: '—') }}
                    </div>
                </div>
                <div>
                    <div class="pd-label">চেক নং</div>
                    <div class="pd-value">{{ $payment->check_no ?: '—' }}</div>
                </div>
            @endif
        </div>

        {{-- MRR wise payment details --}}
        <div class="pd-heading">MRR ভিত্তিক পেমেন্ট</div>
        <div class="pd-table-wrap">
            <table class="pd-table">
                <thead>
                    <tr>
                        <th>ক্র/নং</th>
                        <th>MRR নং</th>
                        <th>ক্রয় আদেশ নং</th>
                        <th>MRR তারিখ</th>
                        <th class="num">MRR মোট মূল্য</th>
                        <th class="num">এই পেমেন্টে পরিশোধ</th>
                        <th class="num">বর্তমান বাকি</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payment->details as $detail)
                        @php $mrr = $detail->mrr; @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $mrr?->qunick_no ?? '' }}</td>
                            <td>{{ $mrr?->purchaseOrder?->qunick_no ?? '' }}</td>
                            <td>{{ $mrr?->date ? \Carbon\Carbon::parse($mrr->date)->format('d M Y') : '' }}</td>
                            <td class="num">{{ number_format((float) ($mrr?->total_amount ?? 0), 2) }}</td>
                            <td class="num paid">{{ number_format((float) $detail->amount, 2) }}</td>
                            <td class="num due">{{ number_format((float) ($mrr?->due_amount ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="pd-empty">কোনো MRR যুক্ত নেই</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($payment->details->count())
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-start">মোট</td>
                            <td class="num">{{ number_format((float) $totalMrr, 2) }}</td>
                            <td class="num">{{ number_format((float) $totalPaid, 2) }}</td>
                            <td class="num">{{ number_format((float) $totalDue, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <div class="modal-footer">
        @if ($payment->status == 0 && auth()->user()->role == 'SuperAdmin')
            <button type="button" class="btn btn-success payment-action" data-id="{{ $payment->id }}"
                data-status="1">অনুমোদন</button>
            <button type="button" class="btn btn-danger payment-action" data-id="{{ $payment->id }}"
                data-status="2">বাতিল</button>
        @endif
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
    </div>
</div>
