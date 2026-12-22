@extends('layouts.app')

@section('content')
    <style>
        :root {
            --yellow: yellow;
            --green: green;
            --blue: #007bff;
            --indigo: #6610f2;
            --purple: #6f42c1;
            --pink: #e83e8c;
            --red: #dc3545;
            --orange: #fd7e14;
            --yellow: #ffc107;
            --green: #28a745;
            --teal: #20c997;
            --cyan: #17a2b8;
            --white: #ffffff;
            --gray: #6c757d;
            --gray-dark: #343a40;
            --primary: #007bff;
            --secondary: #6c757d;
            --success: #28a745;
            --info: #17a2b8;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --breakpoint-xs: 0;
            --breakpoint-sm: 576px;
            --breakpoint-md: 768px;
            --breakpoint-lg: 992px;
            --breakpoint-xl: 1200px;
            --font-family-sans-serif: "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
            --font-family-monospace: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }

        /* number input er up/down arrow lukano (optional) */
        input[type=number].purchase_qty::-webkit-outer-spin-button,
        input[type=number].purchase_qty::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number].purchase_qty {
            -moz-appearance: textfield;
        }

        /* error message ke input er niche dekhano */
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
                        <h3 class="card-title">ক্রয় আদেশ তৈরি করুন</h3>
                    </div>

                    <div class="card-body p-3">
                        <form method="POST" action="{{ route('purchase.order.store') }}" id="purchaseForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-7">
                                    <fieldset style="position: relative; margin-bottom:30px!important;">
                                        <legend style="position: absolute; top:-20px">
                                            ক্রয় তথ্য
                                        </legend>
                                        <br>
                                        {{-- Requisition Info --}}
                                        <div class="mb-3 row ">
                                            <div class="col-md-6">
                                                <p><strong>রেফ. নং:</strong> {{ $data->ref_no }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>রিকুইজিশন তারিখ:</strong> {{ $data->requisition_date }}</p>
                                            </div>
                                        </div>

                                        <input type="hidden" name="requisition_id" value="{{ $data->id }}">
                                        <input type="hidden" name="total_amount" id="totalAmount" value="0">
                                        <input type="hidden" name="total_purchase_qty" id="totalPurchaseQty"
                                            value="0">

                                        {{-- Supplier & Purchase Date --}}
                                        <div class="mb-3 row">
                                            <div class="col-md-6">
                                                <label class="form-label">সরবরাহকারী নির্বাচন করুন</label>
                                                <select name="supplier_id" class="form-control">
                                                    <option value="">-- সরবরাহকারী নির্বাচন --</option>
                                                    @foreach ($suppliers as $supplier)
                                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">ক্রয় তারিখ</label>
                                                <input type="date" name="purchase_date" class="form-control"
                                                    value="{{ date('Y-m-d') }}" required>
                                            </div>
                                        </div>

                                        {{-- Table --}}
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
                                                @foreach ($data->details as $key => $detail)
                                                    @php
                                                        $remainingQty = $detail->quantity - $detail->receive_quantity;
                                                    @endphp
                                                    @if ($remainingQty > 0)
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" class="row-check"
                                                                    data-price="{{ $detail->item->purchase_price ?? 0 }}">
                                                            </td>
                                                            <td>{{ $key + 1 }}</td>
                                                            <td>{{ $detail->item->category->name ?? '' }}</td>
                                                            <td>
                                                                <input type="hidden" name="item_id[]"
                                                                    value="{{ $detail->item_id }}">
                                                                <input type="hidden" name="details_id[]"
                                                                    value="{{ $detail->id }}">
                                                                {{ $detail->item->name ?? '' }}
                                                            </td>
                                                            <td>{{ $remainingQty }}</td>
                                                            <td>
                                                                <input type="number" name="purchase_qty[]"
                                                                    class="form-control purchase_qty" min="0"
                                                                    max="{{ $remainingQty }}"
                                                                    data-max="{{ $remainingQty }}" disabled>
                                                                <div class="qty-error"></div>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="price[]"
                                                                    class="form-control price" readonly>
                                                            </td>
                                                            <td class="row-total">0.00</td>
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
                                        <legend style="position: absolute; top:-20px">
                                            ক্রয় বিবরণ
                                        </legend>
                                        <br>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <label for="total_purchase_price" class="form-label fw-bold text-dark">
                                                    মোট ক্রয় মূল্য
                                                </label>
                                                {{-- name remove kora hoyeche, karon hidden #totalAmount e already name="total_amount" ache --}}
                                                <input type="text" class="form-control" id="total_amount"
                                                    placeholder="মোট ক্রয় মূল্য" readonly>
                                            </div>

                                        </div>
                                        <div class="col-lg-12 mt-2">
                                            <label class="form-label fw-bold text-dark">মোট ক্রয় পরিমাণ</label>
                                            <input type="text" class="form-control" id="total_purchase_qty_show"
                                                placeholder="মোট ক্রয় পরিমাণ" readonly>
                                        </div>
                                    </fieldset>

                                </div>
                            </div>
                            <div class="d-flex" style="align-items: center; justify-content: center">
                                <button class="btn btn-success " type="submit">সেভ</button>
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

            // ---------- Mouse wheel e number change hobe na ----------
            $(document).on('wheel', 'input[type=number]', function() {
                // focus thakle blur kore dei, tahole scroll e value change hoy na
                // ebong page normally scroll korte pare
                $(this).trigger('blur');
            });

            // ---------- Keyboard: e, E, +, - block ----------
            $(document).on('keydown', '.purchase_qty', function(e) {
                if (['e', 'E', '+', '-'].includes(e.key)) {
                    e.preventDefault();
                }
            });

            // ---------- Purchase qty validation (max = remaining qty) ----------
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
                    // beshi dile max e set kore error dekhabe
                    input.val(max);
                    showQtyError(input, 'সর্বোচ্চ ' + max + ' পরিমাণ দেওয়া যাবে');
                } else {
                    clearQtyError(input);
                }
            });

            // ---------- Form submit validation ----------
            $('#purchaseForm').on('submit', function(e) {
                let hasError = false;
                let hasChecked = false;
                let firstErrorInput = null;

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
                    if (firstErrorInput) {
                        firstErrorInput.trigger('focus');
                    }
                    return false;
                }

                // Validation pass hole: unchecked row er input disable, checked row er enable
                $('#purchaseTable tbody tr').each(function() {
                    let row = $(this);
                    if (!row.find('.row-check').is(':checked')) {
                        row.find('input').prop('disabled', true);
                    } else {
                        row.find('input').prop('disabled', false);
                    }
                });
            });

            // ---------- Check All ----------
            $('#checkAll').on('change', function() {
                $('.row-check').prop('checked', this.checked).trigger('change');
            });

            // ---------- Single row enable / disable + auto set price + qty ----------
            $('.row-check').on('change', function() {
                let row = $(this).closest('tr');
                let priceInput = row.find('.price');
                let qtyInput = row.find('.purchase_qty');

                let purchasePrice = parseFloat($(this).data('price')) || 0;
                let requisitionQty = parseFloat(row.find('td').eq(4).text()) || 0;

                if ($(this).is(':checked')) {
                    row.find('.purchase_qty, .price, input[name^="item_id"], input[name^="details_id"]')
                        .prop('disabled', false);
                    priceInput.val(purchasePrice.toFixed(2));
                    qtyInput.val(requisitionQty);
                    clearQtyError(qtyInput);
                } else {
                    row.find('.purchase_qty, .price').prop('disabled', true).val('');
                    row.find('.row-total').text('0.00');
                    row.find('input[name^="item_id"], input[name^="details_id"]').prop('disabled', true);
                    clearQtyError(qtyInput);
                }

                updateRowTotal(row);
            });

            // ---------- Qty / Price calculation on input ----------
            // (upore validation handler age run hoy, tai value already clamp hoye jay)
            $(document).on('input', '.purchase_qty, .price', function() {
                let row = $(this).closest('tr');
                updateRowTotal(row);
            });

            // ---------- Row total ----------
            function updateRowTotal(row) {
                let qty = parseFloat(row.find('.purchase_qty').val()) || 0;
                let price = parseFloat(row.find('.price').val()) || 0;
                let total = qty * price;
                row.find('.row-total').text(total.toFixed(2));
                calculateGrandTotal();
            }

            // ---------- Grand Total & Total Purchase Quantity ----------
            function calculateGrandTotal() {
                let grandTotal = 0;
                let totalQty = 0;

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

        });
    </script>
@endpush
