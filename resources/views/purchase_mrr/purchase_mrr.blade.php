@extends('layouts.app')

@section('content')
    <style>
        #purchaseTable th {
            white-space: nowrap;
            vertical-align: middle;
            text-align: center;
            background: #f4f6f9;
        }

        #purchaseTable td {
            vertical-align: middle;
        }

        #purchaseTable .purchase_qty {
            min-width: 110px;
        }

        #purchaseTable .price {
            min-width: 130px;
        }

        #purchaseTable .row-total {
            min-width: 110px;
            text-align: right;
            white-space: nowrap;
        }

        .section-box {
            position: relative;
            margin-bottom: 30px !important;
        }

        .section-box legend {
            position: absolute;
            top: -20px;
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

        /* error message input er niche dekhano */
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

    <div class="container-fluid mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header">
                        <h3 class="card-title"> পণ্য গ্রহণ করুন</h3>
                    </div>

                    <div class="card-body p-3">
                        <form method="POST" action="{{ route('purchase.mrr.store') }}" id="mrrForm">
                            @csrf

                            <input type="hidden" name="po_id" value="{{ $data->id }}">
                            <input type="hidden" name="supplier_id" value="{{ $data->supplier_id }}">
                            <input type="hidden" name="total_amount" id="totalAmount" value="0">
                            <input type="hidden" name="total_purchase_qty" id="totalPurchaseQty" value="0">

                            {{-- ================= Items + Summary (same row) ================= --}}
                            <div class="row">

                                {{-- Items Section --}}
                                <div class="col-md-9">
                                    <fieldset class="section-box">
                                        <legend>পণ্য গ্রহণ করুন</legend>
                                        <br>

                                        {{-- PO No, Supplier, Date --}}
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">ক্রয় আদেশ নম্বর</label>
                                                <input type="text" class="form-control" value="{{ $data->qunick_no }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label">সরবরাহকারী</label>
                                                <select class="form-control" disabled>
                                                    <option value="">-- সরবরাহকারী নির্বাচন --</option>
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
                                                    value="{{ date('Y-m-d') }}" required>
                                            </div>
                                        </div>

                                        {{-- Table --}}
                                        <div class="table-responsive">
                                            <table class="table table-bordered" id="purchaseTable">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 40px;"><input type="checkbox" id="checkAll">
                                                        </th>
                                                        <th style="width: 50px;">ক্র/নং</th>
                                                        <th>আইটেম ক্যাটাগরি</th>
                                                        <th>আইটেম</th>
                                                        <th>ক্রয় আদেশ পরিমাণ</th>
                                                        <th>পণ্য গ্রহণ পরিমাণ</th>
                                                        <th>গ্রহণযোগ্য পরিমাণ</th>
                                                        <th>গ্রহণ পরিমাণ</th>
                                                        <th>মূল্য</th>
                                                        <th>মোট মূল্য</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($data->details as $key => $detail)
                                                        @php
                                                            $remainingQty =
                                                                $detail->quantity - $detail->receive_quantity;
                                                        @endphp
                                                        @if ($remainingQty > 0)
                                                            <tr>
                                                                <td class="text-center">
                                                                    <input type="checkbox" class="row-check"
                                                                        data-price="{{ $detail->item->purchase_price ?? 0 }}">
                                                                </td>
                                                                <td class="text-center">{{ $key + 1 }}</td>
                                                                <td>{{ $detail->item->category->name ?? '' }}</td>
                                                                <td>
                                                                    <input type="hidden" name="item_id[]"
                                                                        value="{{ $detail->item_id }}">
                                                                    <input type="hidden" name="details_id[]"
                                                                        value="{{ $detail->id }}">
                                                                    {{ $detail->item->name ?? '' }}
                                                                </td>
                                                                <td class="text-center">{{ $detail->quantity }}</td>
                                                                <td class="text-center">{{ $detail->receive_quantity }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $remainingQty }}
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="purchase_qty[]"
                                                                        class="form-control purchase_qty" min="0"
                                                                        max="{{ $remainingQty }}"
                                                                        data-max="{{ $remainingQty }}" step="any"
                                                                        disabled>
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
                                                        <th colspan="9" class="text-end">মোট</th>
                                                        <th id="grandTotal" class="text-end">0.00</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </fieldset>
                                </div>

                                {{-- Summary --}}
                                <div class="col-md-3">
                                    <fieldset class="section-box">
                                        <legend>পণ্য গ্রহণ বিবরণ</legend>
                                        <br>
                                        <div class="row">
                                            <div class="col-lg-12 mt-2">
                                                <label class="form-label fw-bold text-dark">মোট ক্রয় পরিমাণ</label>
                                                <input type="text" class="form-control" id="total_purchase_qty_show"
                                                    placeholder="মোট ক্রয় পরিমাণ" readonly>
                                            </div>
                                            <div class="col-lg-12 mt-2">
                                                <label class="form-label fw-bold text-dark">মোট ক্রয় মূল্য</label>
                                                {{-- name remove kora hoyeche, karon hidden #totalAmount e already name="total_amount" ache --}}
                                                <input type="text" class="form-control" id="total_amount"
                                                    placeholder="মোট ক্রয় মূল্য" readonly>
                                            </div>
                                            {{-- Payment amount field (commented)
                                            <div class="col-lg-12 mt-2 mb-3">
                                                <label class="form-label fw-bold text-dark">পেমেন্ট পরিমাণ</label>
                                                <input type="text" name="total_payment_amount" class="form-control"
                                                    id="total_payment_amount" placeholder="পেমেন্ট পরিমাণ" readonly>
                                            </div>
                                            --}}
                                        </div>
                                    </fieldset>
                                </div>

                            </div>

                            {{-- ================= Payment section (commented) =================
                            <div class="row">
                                <div class="col-md-12">
                                    <fieldset class="section-box">
                                        <legend>পেমেন্ট</legend>
                                        <br>

                                        Payment list
                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-3">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>তারিখ</th>
                                                        <th>তহবিল</th>
                                                        <th>ব্যাংক</th>
                                                        <th>অ্যাকাউন্ট</th>
                                                        <th>চেক নম্বর</th>
                                                        <th>পরিমাণ</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="paymentTableBody">
                                                    <!-- dynamic rows -->
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="5" class="text-end">মোট পেমেন্ট</th>
                                                        <th id="paymentGrandTotal">0.00</th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                        Payment inputs
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="fund_id" class="form-label fw-bold text-dark">তহবিল</label>
                                                <select id="fund_id" class="form-control"
                                                    onchange="checkPaymentType();">
                                                    <option value="">একটি নির্বাচন করুন</option>
                                                    <option value="1">Bank</option>
                                                    <option value="2" selected>Cash</option>
                                                </select>
                                                <div class="invalid-feedback fund-id-error"></div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-bold text-dark" for="payment_type">পেমেন্টের
                                                    ধরন</label>
                                                <select class="form-control" id="payment_type">
                                                    <option value="">একটি নির্বাচন করুন</option>
                                                    <option value="Cash" selected>Cash</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="Bank">Bank</option>
                                                    <option value="Others">Others</option>
                                                </select>
                                                <div class="invalid-feedback payment-type-error"></div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="payment_date" class="form-label fw-bold text-dark">পেমেন্ট
                                                    তারিখ</label>
                                                <input type="date" id="payment_date" value="{{ date('Y-m-d') }}"
                                                    class="form-control" />
                                            </div>

                                            <div class="col-md-6 mb-3 bank">
                                                <label for="bank_id">ব্যাংক <i class="text-danger">*</i></label>
                                                <select id="bank_id" class="form-control form-select"
                                                    onchange="filterAccount()">
                                                    <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                                    @foreach ($banks as $bank)
                                                        <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback bank_id_error"></div>
                                            </div>

                                            <div class="col-md-6 mb-3 bank">
                                                <label for="account">ব্যাংক অ্যাকাউন্ট <i
                                                        class="text-danger">*</i></label>
                                                <select id="account" class="form-control form-select">
                                                    <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন
                                                    </option>
                                                    @foreach ($accounts as $account)
                                                        <option value="{{ $account->id }}">{{ $account->account_no }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback account_id_error"></div>
                                            </div>

                                            <div class="col-md-6 mb-3 cheque" id="cheque1">
                                                <label for="cheque_no">চেক নম্বর <i class="text-danger">*</i></label>
                                                <input type="text" name="bank_check_no" class="form-control" />
                                                <div class="invalid-feedback cheque_no_error"></div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold text-dark">পেমেন্ট পরিমাণ</label>
                                                <input type="number" name="payment_amount" class="form-control"
                                                    placeholder="পেমেন্ট পরিমাণ" />
                                            </div>
                                        </div>

                                        <button type="button" class="btn btn-success"
                                            onclick="addPaymentRow()">Add</button>
                                    </fieldset>
                                </div>
                            </div>
                            --}}

                            <div class="d-flex" style="align-items: center; justify-content: center">
                                <button class="btn btn-success" type="submit">সেভ</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script_js')
    {{-- ================= Payment JS (commented) ================= --}}
    <script>
        /*
                                    function addPaymentRow() {

                                        let fundText = $('#fund_id option:selected').text();
                                        let fundId = $('#fund_id').val();

                                        let bankId = $('#bank_id').val();
                                        let bankText = bankId ? $('#bank_id option:selected').text() : '';

                                        let accountId = $('#account').val();
                                        let accountText = accountId ? $('#account option:selected').text() : '';

                                        let amount = $('input[name="payment_amount"]').val();
                                        let checkNo = $('input[name="bank_check_no"]').val();
                                        if (!checkNo) {
                                            checkNo = null;
                                        }
                                        let paymentDate = $('#payment_date').val();
                                        // simple validation
                                        if (!fundId || !amount || !paymentDate) {
                                            alert('তহবিল,পরিমাণ  এবং পেমেন্ট তারিখ আবশ্যক');
                                            return;
                                        }

                                        let row = `
                    <tr>
                        <td>
                            ${paymentDate}
                            <input type="hidden" name="payment_date[]" value="${paymentDate}">
                        </td>
                        <td>
                            ${fundText}
                            <input type="hidden" name="fund_id[]" value="${fundId}">
                        </td>
                        <td>
                            ${bankText ?? ''}
                            <input type="hidden" name="bank_id[]" value="${bankId}">
                        </td>
                        <td>
                            ${accountText ?? ''}
                            <input type="hidden" name="account_id[]" value="${accountId}">
                        </td>
                    <td>
                            ${checkNo ?? ''}
                            <input type="hidden" name="check_no[]" value="${checkNo ?? ''}">
                        </td>
                        <td class="payment-amount-text">${parseFloat(amount).toFixed(2)}
                            <input type="hidden" name="amount[]" value="${amount}">
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button>
                        </td>
                    </tr>
                `;

                                        $('#paymentTableBody').append(row);
                                        calculatePaymentTotal();
                                        // reset fields

                                        $('#fund_id').val('').trigger('change');
                                        $('#payment_type').val('');
                                        $('#bank_id').val('');
                                        $('#account').val('');
                                        $('input[name="cheque_no"]').val('');
                                        $('input[name="payment_amount"]').val('');
                                        let today = new Date().toISOString().split('T')[0];
                                        $('#payment_date').val(today);
                                    }

                                    function calculatePaymentTotal() {
                                        let total = 0;

                                        $('#paymentTableBody tr').each(function() {
                                            let amount = parseFloat($(this).find('.payment-amount-text').text()) || 0;
                                            total += amount;
                                        });

                                        // footer
                                        $('#paymentGrandTotal').text(total.toFixed(2));

                                        // input field
                                        $('#total_payment_amount').val(total.toFixed(2));
                                    }

                                    function removeRow(btn) {
                                        $(btn).closest('tr').remove();
                                        calculatePaymentTotal();
                                    }
                                    */
    </script>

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
                $(this).trigger('blur');
            });

            // ---------- Keyboard: e, E, +, - block ----------
            $(document).on('keydown', '.purchase_qty', function(e) {
                if (['e', 'E', '+', '-'].includes(e.key)) {
                    e.preventDefault();
                }
            });

            // ---------- Qty validation (max = গ্রহণযোগ্য পরিমাণ) ----------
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

            // ---------- Form submit validation ----------
            $('#mrrForm').on('submit', function(e) {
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
                            showQtyError(qtyInput, 'গ্রহণ পরিমাণ দিন');
                            hasError = true;
                        } else if (val > max) {
                            showQtyError(qtyInput, 'সর্বোচ্চ ' + max + ' পরিমাণ গ্রহণ করা যাবে');
                            hasError = true;
                        } else {
                            clearQtyError(qtyInput);
                        }

                        if (qtyInput.hasClass('is-invalid') && !firstErrorInput) {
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
                let remainingQty = parseFloat(row.find('td').eq(6).text()) || 0;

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

            // ---------- Qty / Price calculation on input ----------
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

    {{-- ================= Payment type / bank / cheque toggle JS (commented) ================= --}}
    <script>
        /*
                                    $(document).ready(function() {
                                        $('.bank').hide();
                                        $('.cheque').hide();
                                        $('.headAdd').hide();
                                        $('#advance-expense').hide();
                                        $('#advance-cheque').hide();

                                        console.log("ready!");
                                    });

                                    function checkPaymentType() {
                                        let fund_id = document.getElementById('fund_id').value;

                                        if (fund_id === '') {
                                            $('#fund_id').val('2'); // Cash set হবে
                                            fund_id = '2';
                                        }
                                        if (fund_id == 2) {

                                            $('.bank').hide().removeAttr('required', true);
                                            $('.cheque').hide();

                                        }
                                        if (fund_id == 1) {
                                            $('#payment_type').val('Bank').trigger('change');
                                            $('.bank').show().prop('required', true);

                                        }

                                    }
                                    $(document).ready(function() {

                                        function toggleCheque() {
                                            let payment_type = $('#payment_type').val();
                                            let fund_id = $('#fund_id').val();

                                            // cheque only when payment_type = Cheque AND fund_id = 1
                                            if (payment_type === 'Cheque' && fund_id == 1) {
                                                $('#cheque1').slideDown();
                                            } else {
                                                $('#cheque1').slideUp();
                                            }
                                        }

                                        // payment type change
                                        $('#payment_type').on('change', function() {
                                            toggleCheque();
                                        });

                                        // fund id change
                                        $('#fund_id').on('change', function() {
                                            toggleCheque();
                                        });

                                    });
                                    */
    </script>
@endpush
