@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        @if (session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">গবাদি পশু বিক্রয় - বকেয়া আদায়</h3>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('cattel-sale.payment') }}" method="get" id="getSaleForm">
                    <div class="row">
                        <div class="col-lg-4">
                            <label>কাস্টমার</label>
                            <select class="form-control" name="filter_customer_id" id="filter_customer_id">
                                <option value="">কাস্টমার নির্বাচন করুন</option>
                                @foreach ($customers as $c)
                                    <option value="{{ $c->id }}"
                                        {{ request('filter_customer_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 d-flex align-items-end">
                            <button class="btn btn-success btn-block"><i class="fa fa-search"></i> সার্চ</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($sale_data !== null)
            <div class="card card-info card-outline">
                <div class="card-body p-3">
                    @if ($sale_data->isEmpty())
                        <div class="alert alert-info mb-0">এই কাস্টমারের কোনো বকেয়া নেই।</div>
                    @else
                        <form action="{{ route('cattel-sale.payment.store') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="customer_id" value="{{ request('filter_customer_id') }}">

                            <h6>বিক্রয় বকেয়া</h6>
                            <table class="table table-bordered text-center" id="due-table">
                                <thead>
                                    <tr>
                                        <th>ক্র/নং</th>
                                        <th>বিক্রয় নম্বর</th>
                                        <th>বকেয়া</th>
                                        <th>পরিশোধের পরিমান</th>
                                        <th>বর্তমান বকেয়া</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sale_data as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->qunick_no }}</td>
                                            <td class="due-cell" data-due="{{ $item->due_amount }}">
                                                {{ number_format($item->due_amount, 2) }}</td>
                                            <td class="paid-cell">0</td>
                                            <td class="current-cell">{{ number_format($item->due_amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">মোট</th>
                                        <th id="total-due">{{ number_format($sale_data->sum('due_amount'), 2) }}</th>
                                        <th id="total-paid">0</th>
                                        <th id="total-current">{{ number_format($sale_data->sum('due_amount'), 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>

                            <div class="row mt-3">
                                <div class="col-lg-6">
                                    <label>পরিশোধের পরিমান <i class="text-danger">*</i></label>
                                    <input type="number" step="0.01" min="0.01" id="payment_amount"
                                        name="payment_amount" class="form-control" value="{{ old('payment_amount') }}"
                                        max="{{ $sale_data->sum('due_amount') }}" required>
                                </div>

                                <div class="col-lg-6">
                                    <label>তহবিল <i class="text-danger">*</i></label>
                                    <select name="fund_id" id="fund_id" class="form-control" required>
                                        @foreach ($fund_data as $f)
                                            <option value="{{ $f->id }}" {{ $f->id == 2 ? 'selected' : '' }}>
                                                {{ $f->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-6 mt-3 bank-box" style="display:none">
                                    <label>ব্যাংকের নাম</label>
                                    <input type="text" name="bank_name" class="form-control">
                                </div>
                                <div class="col-lg-6 mt-3 bank-box" style="display:none">
                                    <label>অ্যাকাউন্ট নম্বর</label>
                                    <input type="text" name="account_no" class="form-control">
                                </div>
                                <div class="col-lg-6 mt-3 bank-box" style="display:none">
                                    <label>চেক নম্বর</label>
                                    <input type="text" name="cheque_no" class="form-control">
                                </div>
                                <div class="col-lg-6 mt-3 bank-box" style="display:none">
                                    <label>চেক ইস্যুর তারিখ</label>
                                    <input type="date" name="cheque_issue_date" class="form-control">
                                </div>

                                <div class="col-lg-6 mt-3">
                                    <label>পেমেন্টের তারিখ <i class="text-danger">*</i></label>
                                    @if (auth()->user()->role == 'SuperAdmin')
                                        <input type="date" class="form-control" name="date"
                                            value="{{ now()->format('Y-m-d') }}" required>
                                    @else
                                        <input type="date" class="form-control" name="date"
                                            value="{{ now()->format('Y-m-d') }}" readonly>
                                    @endif
                                </div>
                                <div class="col-lg-6 mt-3">
                                    <label for="Supplier">সংযুক্তি</label>
                                    <input type="file" name="attachment" />
                                </div>
                            </div>

                            <button class="btn btn-success mt-3">পরিশোধ</button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection

@push('script_js')
    <script>
        $(function() {
            const fmt = n => n.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            // customer select na kore search dile atkano
            $('#getSaleForm').on('submit', function(e) {
                if (!$('#filter_customer_id').val()) {
                    e.preventDefault();
                    alert('দয়া করে কাস্টমার নির্বাচন করুন।');
                }
            });

            // Bank fund (id = 1) hole bank field dekhabe
            function toggleBank() {
                $('.bank-box').toggle($('#fund_id').val() == 1);
            }
            $('#fund_id').on('change', toggleBank);
            toggleBank();

            // FIFO preview (server o ekei vabe allocate kore)
            function calc() {
                let remaining = parseFloat($('#payment_amount').val()) || 0;
                let totalPaid = 0,
                    totalCurrent = 0;

                $('#due-table tbody tr').each(function() {
                    const due = parseFloat($(this).find('.due-cell').data('due')) || 0;
                    const paid = Math.min(remaining, due);
                    remaining -= paid;

                    $(this).find('.paid-cell').text(fmt(paid));
                    $(this).find('.current-cell').text(fmt(due - paid));
                    totalPaid += paid;
                    totalCurrent += (due - paid);
                });

                $('#total-paid').text(fmt(totalPaid));
                $('#total-current').text(fmt(totalCurrent));
            }
            $('#payment_amount').on('input', calc);
        });
    </script>
@endpush
