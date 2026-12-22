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
    </style>
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header">
                        <h3 class="card-title">ক্রয় আদেশ তৈরি করুন</h3>
                    </div>

                    <div class="card-body p-3">
                        <form method="POST" action="{{ route('purchase.order.store') }}">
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
                                                            <td>{{ $detail->quantity - $detail->receive_quantity }}</td>
                                                            <td>
                                                                <input type="number" name="purchase_qty[]"
                                                                    class="form-control purchase_qty" disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number" name="price[]"
                                                                    class="form-control price" disabled>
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
                                                <label for="total_purchase_price" class="form-label fw-bold text-dark">মোট
                                                    ক্রয় মূল্য
                                                </label>
                                                <input type="text" name="total_amount" class="form-control"
                                                    id="total_amount" placeholder="মোট ক্রয় মূল্য" readonly>
                                            </div>
                                            <div class="col-lg-12">
                                                <label for="total_purchase_price"
                                                    class="form-label fw-bold text-dark">পেমেন্ট পরিমাণ
                                                </label>
                                                <input type="text" name="total_payment_amount" class="form-control"
                                                    id="total_payment_amount" placeholder="পেমেন্ট পরিমাণ" readonly>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <fieldset style="position: relative; margin-bottom:30px!important;">
                                        <legend style="position: absolute; top:-20px">
                                            পেমেন্ট
                                        </legend>
                                        <br>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <table class="table table-bordered mb-4">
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
                                                            <th colspan="4" class="text-end">মোট পেমেন্ট</th>
                                                            <th id="paymentGrandTotal">0.00</th>
                                                            <th></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="Fund" class="form-label fw-bold text-dark">তহবিল</label>
                                                <select id="fund_id" class="form-control" onchange="checkPaymentType();">
                                                    <option value="">একটি নির্বাচন করুন</option>
                                                    <option value="1">Bank</option>
                                                    <option value="2" selected>Cash</option>
                                                </select>
                                                <div class="invalid-feedback fund-id-error"></div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label class="form-label fw-bold text-dark" for="Fund">পেমেন্টের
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
                                            <div class=" col-lg-6 bank mt-3">
                                                <label for="back_no">ব্যাংক <i class="text-danger">*</i></label>
                                                <select id="bank_id" class="form-control  form-select"
                                                    onchange="filterAccount()">
                                                    <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                                    @foreach ($banks as $bank)
                                                        <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback bank_id_error"></div>
                                            </div>

                                            <div class=" col-lg-6 bank mt-3">
                                                <label for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট<i
                                                        class="text-danger">*</i></label>
                                                <select id="account" class="form-control  form-select">
                                                    <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন
                                                    </option>
                                                    @foreach ($accounts as $account)
                                                        <option value="{{ $account->id }}">{{ $account->account_no }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback account_id_error"></div>
                                            </div>

                                            <div class="col-lg-12 mt-3 cheque" id="cheque1">
                                                <label for="cheque_no">চেক নম্বর <i class="text-danger">*</i></label>
                                                <input type="text" name="bank_check_no" class="form-control " />
                                                <div class="invalid-feedback cheque_no_error"></div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="note" class="form-label fw-bold text-dark">পেমেন্ট পরিমাণ:
                                                </label>
                                                <input type="number" name="payment_amount" class="form-control"
                                                    placeholder="পেমেন্ট পরিমাণ" />

                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="date" class="form-label fw-bold text-dark">পেমেন্ট তারিখ:
                                                </label>
                                                <input type="date" id="payment_date" value="{{ date('Y-m-d') }}"
                                                    class="form-control" />

                                            </div>

                                            {{-- <div class="col-md-6 mb-3">
                                                <label for="note" class="form-label fw-bold text-dark">নোট: </label>
                                                <textarea name="note" id="note" placeholder="নোট" cols="10" rows="2" class="form-control"></textarea>
                                                <div class="invalid-feedback note-error"></div>
                                            </div> --}}

                                        </div>
                                        <button type="button" class="btn btn-success"
                                            onclick="addPaymentRow()">Add</button>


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
    </script>

    <script>
        $(document).ready(function() {
            $('form').on('submit', function() {
                $('#purchaseTable tbody tr').each(function() {
                    let row = $(this);
                    if (!row.find('.row-check').is(':checked')) {
                        // Disable all inputs in unchecked rows of this table only
                        row.find('input').prop('disabled', true);
                    } else {
                        // Enable inputs in checked rows
                        row.find('input').prop('disabled', false);
                    }
                });
            });
            // Check All
            $('#checkAll').on('change', function() {
                $('.row-check').prop('checked', this.checked).trigger('change');
            });

            // Single row enable / disable + auto set price + auto set purchase_qty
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
                } else {
                    row.find('.purchase_qty, .price').prop('disabled', true).val('');
                    row.find('.row-total').text('0.00');
                    row.find('input[name^="item_id"], input[name^="details_id"]').prop('disabled', true);
                }

                updateRowTotal(row);
            });

            // Qty / Price calculation on input
            $(document).on('input', '.purchase_qty, .price', function() {
                let row = $(this).closest('tr');
                updateRowTotal(row);
            });

            // Update row total function
            function updateRowTotal(row) {
                let qty = parseFloat(row.find('.purchase_qty').val()) || 0;
                let price = parseFloat(row.find('.price').val()) || 0;
                let total = qty * price;
                row.find('.row-total').text(total.toFixed(2));
                calculateGrandTotal();
            }

            // Calculate Grand Total & Total Purchase Quantity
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
            }

            // AJAX Submit


        });
    </script>
    <script>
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
    </script>
@endpush
