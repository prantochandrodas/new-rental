@extends('layouts.app')

@section('content')
    <style>
        .qty-error {
            display: none;
            width: 100%;
            margin-top: .25rem;
            font-size: 80%;
            color: #dc3545;
        }

        .purchase_qty.is-invalid~.qty-error {
            display: block;
        }
    </style>

    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header">
                        <h3 class="card-title">ক্রয় আদেশ এডিট করুন ({{ $po->qunick_no }})</h3>
                    </div>

                    <div class="card-body p-3">
                        <form method="POST" action="{{ route('purchase.order.update', $po->id) }}" id="purchaseForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-7">
                                    <fieldset style="position: relative; margin-bottom:30px!important;">
                                        <legend style="position: absolute; top:-20px">ক্রয় তথ্য</legend>
                                        <br>

                                        <div class="mb-3 row">
                                            <div class="col-md-6">
                                                <p><strong>রেফ. নং:</strong> {{ $requisition->ref_no }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>রিকুইজিশন তারিখ:</strong> {{ $requisition->requisition_date }}
                                                </p>
                                            </div>
                                        </div>

                                        <input type="hidden" name="total_amount" id="totalAmount"
                                            value="{{ $po->total_amount }}">
                                        <input type="hidden" name="total_purchase_qty" id="totalPurchaseQty"
                                            value="{{ $po->total_quantity }}">

                                        <div class="mb-3 row">
                                            <div class="col-md-6">
                                                <label class="form-label">সরবরাহকারী নির্বাচন করুন</label>
                                                <select name="supplier_id" class="form-control" required>
                                                    <option value="">-- সরবরাহকারী নির্বাচন --</option>
                                                    @foreach ($suppliers as $supplier)
                                                        <option value="{{ $supplier->id }}"
                                                            {{ old('supplier_id', $po->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                            {{ $supplier->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">ক্রয় তারিখ</label>
                                                <input type="date" name="purchase_date" class="form-control"
                                                    value="{{ old('purchase_date', \Carbon\Carbon::parse($po->date)->format('Y-m-d')) }}"
                                                    required>
                                            </div>
                                        </div>

                                        <table class="table table-bordered" id="purchaseTable">
                                            <thead>
                                                <tr>
                                                    <th><input type="checkbox" id="checkAll"></th>
                                                    <th>ক্র/নং</th>
                                                    <th>আইটেম ক্যাটাগরি</th>
                                                    <th>আইটেম</th>
                                                    <th>রিকুইজিশন পরিমাণ</th>
                                                    <th>ক্রয় পরিমাণ</th>
                                                    <th>মূল্য</th>
                                                    <th>মোট মূল্য</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($requisition->details as $key => $detail)
                                                    @php
                                                        $ex = $existing[$detail->item_id] ?? null;
                                                        // remaining = unordered qty + qty already given in this PO
                                                        $remainingQty =
                                                            $detail->quantity -
                                                            $detail->receive_quantity +
                                                            ($ex->quantity ?? 0);
                                                        $price = $ex->price ?? ($detail->item->purchase_price ?? 0);
                                                    @endphp
                                                    @if ($remainingQty > 0)
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" class="row-check"
                                                                    data-price="{{ $detail->item->purchase_price ?? 0 }}"
                                                                    {{ $ex ? 'checked' : '' }}>
                                                            </td>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $detail->item->category->name ?? '' }}</td>
                                                            <td>
                                                                <input type="hidden" name="item_id[]"
                                                                    value="{{ $detail->item_id }}"
                                                                    {{ $ex ? '' : 'disabled' }}>
                                                                <input type="hidden" name="details_id[]"
                                                                    value="{{ $detail->id }}"
                                                                    {{ $ex ? '' : 'disabled' }}>
                                                                {{ $detail->item->name ?? '' }}
                                                            </td>
                                                            <td>{{ $remainingQty }}</td>
                                                            <td>
                                                                <input type="number" name="purchase_qty[]"
                                                                    class="form-control purchase_qty" min="1"
                                                                    step="any" max="{{ $remainingQty }}"
                                                                    data-max="{{ $remainingQty }}"
                                                                    value="{{ $ex ? $ex->quantity + 0 : '' }}"
                                                                    {{ $ex ? '' : 'disabled' }}>
                                                                <div class="qty-error"></div>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="price[]"
                                                                    class="form-control price"
                                                                    value="{{ $ex ? number_format($price, 2, '.', '') : '' }}"
                                                                    readonly {{ $ex ? '' : 'disabled' }}>
                                                            </td>
                                                            <td class="row-total">
                                                                {{ $ex ? number_format($ex->quantity * $price, 2, '.', '') : '0.00' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th colspan="7" class="text-end">মোট</th>
                                                    <th id="grandTotal">0.00</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </fieldset>
                                </div>

                                <div class="col-md-5">
                                    <fieldset style="position: relative; margin-bottom:30px!important;">
                                        <legend style="position: absolute; top:-20px">ক্রয় বিবরণ</legend>
                                        <br>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <label class="form-label fw-bold text-dark">মোট ক্রয় মূল্য</label>
                                                <input type="text" class="form-control" id="total_amount" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mt-2">
                                            <label class="form-label fw-bold text-dark">মোট ক্রয় পরিমাণ</label>
                                            <input type="text" class="form-control" id="total_purchase_qty_show"
                                                readonly>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="d-flex" style="align-items: center; justify-content: center">
                                <a href="{{ route('purchase.order.index') }}" class="btn btn-secondary mr-2">বাতিল</a>
                                <button class="btn btn-success" type="submit">আপডেট</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script_js')
    <script>
        $(document).ready(function() {

            // ---------- Error helpers ----------
            function showQtyError(input, message) {
                input.addClass('is-invalid');
                input.siblings('.qty-error').text(message);
            }

            function clearQtyError(input) {
                input.removeClass('is-invalid');
                input.siblings('.qty-error').text('');
            }

            // ---------- Mouse wheel should not change number ----------
            $(document).on('wheel', 'input[type=number]', function() {
                $(this).trigger('blur');
            });

            // ---------- Block e, E, +, - ----------
            $(document).on('keydown', '.purchase_qty', function(e) {
                if (['e', 'E', '+', '-'].includes(e.key)) e.preventDefault();
            });

            // ---------- Qty validation (max = remaining qty) ----------
            $(document).on('input', '.purchase_qty', function() {
                let input = $(this);
                let max = parseFloat(input.data('max')) || 0;
                let valRaw = input.val();
                let val = parseFloat(valRaw);

                if (valRaw === '') {
                    clearQtyError(input);
                } else if (isNaN(val) || val < 0) {
                    input.val(0);
                    showQtyError(input, 'পরিমাণ ০ এর কম হতে পারবে না');
                } else if (val > max) {
                    input.val(max);
                    showQtyError(input, 'সর্বোচ্চ ' + max + ' পরিমাণ দেওয়া যাবে');
                } else {
                    clearQtyError(input);
                }
            });

            // ---------- Form submit validation ----------
            $('#purchaseForm').on('submit', function(e) {
                let hasError = false,
                    hasChecked = false,
                    firstErrorInput = null;

                $('#purchaseTable tbody tr').each(function() {
                    let row = $(this);
                    let qtyInput = row.find('.purchase_qty');

                    if (row.find('.row-check').is(':checked')) {
                        hasChecked = true;
                        let max = parseFloat(qtyInput.data('max')) || 0;
                        let val = parseFloat(qtyInput.val());

                        if (isNaN(val) || val <= 0) {
                            showQtyError(qtyInput, 'ক্রয় পরিমাণ দিন');
                            hasError = true;
                        } else if (val > max) {
                            showQtyError(qtyInput, 'সর্বোচ্চ ' + max + ' পরিমাণ দেওয়া যাবে');
                            hasError = true;
                        } else {
                            clearQtyError(qtyInput);
                        }

                        if (hasError && !firstErrorInput && qtyInput.hasClass('is-invalid')) {
                            firstErrorInput = qtyInput;
                        }
                    }
                });

                if (!hasChecked) {
                    alert('অন্তত একটি আইটেম নির্বাচন করুন');
                    e.preventDefault();
                    return false;
                }

                if (hasError) {
                    e.preventDefault();
                    if (firstErrorInput) firstErrorInput.trigger('focus');
                    return false;
                }

                // Unchecked rows are disabled so they are not submitted
                $('#purchaseTable tbody tr').each(function() {
                    let row = $(this);
                    row.find('input').prop('disabled', !row.find('.row-check').is(':checked'));
                });
            });

            // ---------- Check All ----------
            $('#checkAll').on('change', function() {
                $('.row-check').prop('checked', this.checked).trigger('change');
            });

            // ---------- Single row enable / disable ----------
            $('.row-check').on('change', function() {
                let row = $(this).closest('tr');
                let priceInput = row.find('.price');
                let qtyInput = row.find('.purchase_qty');
                let purchasePrice = parseFloat($(this).data('price')) || 0;
                let remainingQty = parseFloat(qtyInput.data('max')) || 0;

                if ($(this).is(':checked')) {
                    row.find('.purchase_qty, .price, input[name^="item_id"], input[name^="details_id"]')
                        .prop('disabled', false);
                    priceInput.val(purchasePrice.toFixed(2));
                    qtyInput.val(remainingQty);
                    clearQtyError(qtyInput);
                } else {
                    row.find('.purchase_qty, .price').prop('disabled', true).val('');
                    row.find('.row-total').text('0.00');
                    row.find('input[name^="item_id"], input[name^="details_id"]').prop('disabled', true);
                    clearQtyError(qtyInput);
                }

                updateRowTotal(row);
            });

            // ---------- Qty / Price calculation ----------
            $(document).on('input', '.purchase_qty, .price', function() {
                updateRowTotal($(this).closest('tr'));
            });

            function updateRowTotal(row) {
                let qty = parseFloat(row.find('.purchase_qty').val()) || 0;
                let price = parseFloat(row.find('.price').val()) || 0;
                row.find('.row-total').text((qty * price).toFixed(2));
                calculateGrandTotal();
            }

            function calculateGrandTotal() {
                let grandTotal = 0,
                    totalQty = 0;

                $('.row-total').each(function() {
                    grandTotal += parseFloat($(this).text()) || 0;
                });
                $('.purchase_qty').each(function() {
                    totalQty += parseFloat($(this).val()) || 0;
                });

                $('#grandTotal').text(grandTotal.toFixed(2));
                $('#totalAmount').val(grandTotal.toFixed(2));
                $('#totalPurchaseQty').val(totalQty);
                $('#total_amount').val(grandTotal.toFixed(2));
                $('#total_purchase_qty_show').val(totalQty);
            }

            // Calculate totals once on page load from saved values
            calculateGrandTotal();
        });
    </script>
@endpush
