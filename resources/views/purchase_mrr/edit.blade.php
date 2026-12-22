@extends('layouts.app')

@section('content')
    {{-- create blade er <style> block ekhane paste korun --}}

    <div class="container-fluid mt-2">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">পণ্য গ্রহণ এডিট করুন ({{ $mrr->qunick_no }})</h3>
            </div>

            <div class="card-body p-3">
                <form method="POST" action="{{ route('purchase.mrr.update', $mrr->id) }}" id="mrrForm">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="total_amount" id="totalAmount" value="{{ $mrr->total_amount }}">
                    <input type="hidden" name="total_purchase_qty" id="totalPurchaseQty"
                        value="{{ $mrr->total_quantity }}">

                    <div class="row">
                        <div class="col-md-9">
                            <fieldset class="section-box">
                                <legend>পণ্য গ্রহণ এডিট</legend>
                                <br>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label">ক্রয় আদেশ নম্বর</label>
                                        <input type="text" class="form-control" value="{{ $data->qunick_no }}" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">সরবরাহকারী</label>
                                        <select class="form-control" disabled>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}"
                                                    {{ $data->supplier_id == $supplier->id ? 'selected' : '' }}>
                                                    {{ $supplier->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">তারিখ</label>
                                        <input type="date" name="date" class="form-control"
                                            value="{{ \Carbon\Carbon::parse($mrr->date)->format('Y-m-d') }}" required>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered" id="purchaseTable">
                                        <thead>
                                            <tr>
                                                <th style="width: 40px;"><input type="checkbox" id="checkAll"></th>
                                                <th style="width: 50px;">ক্র/নং</th>
                                                <th>আইটেম ক্যাটাগরি</th>
                                                <th>আইটেম</th>
                                                <th>ক্রয় আদেশ পরিমাণ</th>
                                                <th>অন্যান্য গ্রহণ পরিমাণ</th>
                                                <th>গ্রহণযোগ্য পরিমাণ</th>
                                                <th>গ্রহণ পরিমাণ</th>
                                                <th>মূল্য</th>
                                                <th>মোট মূল্য</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data->details as $key => $detail)
                                                @php
                                                    $old = $oldDetails->get($detail->item_id);
                                                    $oldQty = $old->quantity ?? 0;
                                                    // PO te jotota baki + ei MRR er nijer quantity
                                                    $maxQty = $detail->quantity - $detail->receive_quantity + $oldQty;
                                                    $otherRcv = $detail->receive_quantity - $oldQty;
                                                    $price = $old->price ?? ($detail->item->purchase_price ?? 0);
                                                    $checked = $oldQty > 0;
                                                @endphp
                                                @if ($maxQty > 0)
                                                    <tr>
                                                        <td class="text-center">
                                                            <input type="checkbox" class="row-check"
                                                                data-price="{{ $detail->item->purchase_price ?? 0 }}"
                                                                data-max="{{ $maxQty }}"
                                                                {{ $checked ? 'checked' : '' }}>
                                                        </td>
                                                        <td class="text-center">{{ $key + 1 }}</td>
                                                        <td>{{ $detail->item->category->name ?? '' }}</td>
                                                        <td>
                                                            <input type="hidden" name="item_id[]"
                                                                value="{{ $detail->item_id }}"
                                                                {{ $checked ? '' : 'disabled' }}>
                                                            {{ $detail->item->name ?? '' }}
                                                        </td>
                                                        <td class="text-center">{{ $detail->quantity }}</td>
                                                        <td class="text-center">{{ $otherRcv }}</td>
                                                        <td class="text-center">{{ $maxQty }}</td>
                                                        <td>
                                                            <input type="number" name="purchase_qty[]"
                                                                class="form-control purchase_qty" min="0"
                                                                max="{{ $maxQty }}" data-max="{{ $maxQty }}"
                                                                step="any" value="{{ $checked ? $oldQty : '' }}"
                                                                {{ $checked ? '' : 'disabled' }}>
                                                            <div class="qty-error"></div>
                                                        </td>
                                                        <td>
                                                            <input type="number" name="price[]" class="form-control price"
                                                                readonly
                                                                value="{{ $checked ? number_format($price, 2, '.', '') : '' }}"
                                                                {{ $checked ? '' : 'disabled' }}>
                                                        </td>
                                                        <td class="row-total">0.00</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="9" class="text-end">মোট</th>
                                                <th id="grandTotal" class="text-end">0.00</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </fieldset>
                        </div>

                        <div class="col-md-3">
                            <fieldset class="section-box">
                                <legend>পণ্য গ্রহণ বিবরণ</legend>
                                <br>
                                <div class="row">
                                    <div class="col-lg-12 mt-2">
                                        <label class="form-label fw-bold text-dark">মোট ক্রয় পরিমাণ</label>
                                        <input type="text" class="form-control" id="total_purchase_qty_show" readonly>
                                    </div>
                                    <div class="col-lg-12 mt-2">
                                        <label class="form-label fw-bold text-dark">মোট ক্রয় মূল্য</label>
                                        <input type="text" class="form-control" id="total_amount" readonly>
                                    </div>
                                    <div class="col-lg-12 mt-2">
                                        <label class="form-label fw-bold text-dark">পরিশোধিত</label>
                                        <input type="text" class="form-control"
                                            value="{{ number_format($mrr->paid_amount, 2) }}" readonly>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>

                    <div class="d-flex" style="align-items: center; justify-content: center">
                        <a href="{{ route('purchase.mrr.index') }}" class="btn btn-secondary mr-2">বাতিল</a>
                        <button class="btn btn-success" type="submit">আপডেট</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script_js')
    <script>
        $(document).ready(function() {

            function showQtyError(input, message) {
                input.addClass('is-invalid');
                input.siblings('.qty-error').text(message);
            }

            function clearQtyError(input) {
                input.removeClass('is-invalid');
                input.siblings('.qty-error').text('');
            }

            $(document).on('wheel', 'input[type=number]', function() {
                $(this).trigger('blur');
            });

            $(document).on('keydown', '.purchase_qty', function(e) {
                if (['e', 'E', '+', '-'].includes(e.key)) e.preventDefault();
            });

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
                    showQtyError(input, 'সর্বোচ্চ ' + max + ' পরিমাণ গ্রহণ করা যাবে');
                } else {
                    clearQtyError(input);
                }
            });

            $('#mrrForm').on('submit', function(e) {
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
                            showQtyError(qtyInput, 'গ্রহণ পরিমাণ দিন');
                            hasError = true;
                        } else if (val > max) {
                            showQtyError(qtyInput, 'সর্বোচ্চ ' + max + ' পরিমাণ গ্রহণ করা যাবে');
                            hasError = true;
                        } else {
                            clearQtyError(qtyInput);
                        }
                        if (qtyInput.hasClass('is-invalid') && !firstErrorInput) firstErrorInput =
                            qtyInput;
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

                $('#purchaseTable tbody tr').each(function() {
                    let checked = $(this).find('.row-check').is(':checked');
                    $(this).find('input').not('.row-check').prop('disabled', !checked);
                });
            });

            $('#checkAll').on('change', function() {
                $('.row-check').prop('checked', this.checked).trigger('change');
            });

            $('.row-check').on('change', function() {
                let row = $(this).closest('tr');
                let priceInput = row.find('.price');
                let qtyInput = row.find('.purchase_qty');
                let purchasePrice = parseFloat($(this).data('price')) || 0;
                let maxQty = parseFloat($(this).data('max')) || 0;

                if ($(this).is(':checked')) {
                    row.find('.purchase_qty, .price, input[name^="item_id"]').prop('disabled', false);
                    if (!priceInput.val()) priceInput.val(purchasePrice.toFixed(2));
                    if (!qtyInput.val()) qtyInput.val(maxQty);
                    clearQtyError(qtyInput);
                } else {
                    row.find('.purchase_qty, .price').prop('disabled', true).val('');
                    row.find('input[name^="item_id"]').prop('disabled', true);
                    clearQtyError(qtyInput);
                }
                updateRowTotal(row);
            });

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

            // Page load e prottek row er total hisab
            $('#purchaseTable tbody tr').each(function() {
                updateRowTotal($(this));
            });
        });
    </script>
@endpush
