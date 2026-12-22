@extends('layouts.app')

@section('content')
    <style>
        :root {
            --primary: #007bff;
            --success: #28a745;
            --info: #17a2b8;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
        }
    </style>

    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header">
                        <h3 class="card-title">উপজাত পণ্য অর্ডার এডিট</h3>
                    </div>

                    <div class="card-body p-3">
                        <form action="{{ route('product-order.update', $order->id) }}" method="POST" id="orderForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Left: Product selection -->
                                <div class="col-md-6">
                                    <div class="card border shadow-sm p-3 mb-3">
                                        <div class="row">
                                            <!-- Customer -->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">ক্রেতা</label>
                                                    <select name="customer_id" id="customer_id" class="form-control"
                                                        required>
                                                        <option value="">-- ক্রেতা নির্বাচন করুন --</option>
                                                        @foreach ($customers as $customer)
                                                            <option value="{{ $customer->id }}"
                                                                {{ $order->customer_id == $customer->id ? 'selected' : '' }}>
                                                                {{ $customer->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Order Date -->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">অর্ডার তারিখ</label>
                                                    <input type="date" name="order_date" class="form-control"
                                                        value="{{ $order->date }}" required>
                                                </div>
                                            </div>

                                            <!-- Delivery Date -->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">ডেলিভারির তারিখ</label>
                                                    <input type="date" name="delivery_date" class="form-control"
                                                        value="{{ $order->delivery_date }}" required>
                                                </div>
                                            </div>

                                            <!-- Note -->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">নোট</label>
                                                    <textarea name="note" id="note" class="form-control" cols="30" rows="3" value="{{ $order->note }}"
                                                        placeholder="নোট"></textarea>
                                                </div>
                                            </div>

                                            <!-- Product -->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">পণ্য </label>
                                                    <select id="product_id" class="form-control">
                                                        <option value="">-- পণ্য নির্বাচন করুন --</option>
                                                        @foreach ($products as $product)
                                                            <option value="{{ $product->id }}"
                                                                data-name="{{ $product->name }}"
                                                                data-price="{{ $product->price }}">{{ $product->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Available Stock -->
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label fw-bold text-dark">উপলব্ধ স্টক:</label>
                                                <input type="text" id="available_stock" class="form-control" readonly
                                                    value="0">
                                            </div>

                                            <!-- Quantity -->
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label fw-bold text-dark">পরিমাণ</label>
                                                <input type="number" id="quantity" class="form-control" min="1"
                                                    value="1">
                                            </div>

                                            <!-- Add to Cart Button -->
                                            <div class="col-md-6 mb-3 d-flex align-items-end">
                                                <button type="button" class="btn btn-primary w-100" id="addToCart">
                                                    Add to Cart
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right: Cart Table + Payment -->
                                <div class="col-md-6">
                                    <div class="card border shadow-sm p-3 mb-3">
                                        <h5>Cart Items</h5>
                                        <table class="table table-bordered" id="cartTable">
                                            <thead>
                                                <tr>
                                                    <th>পণ্য</th>
                                                    <th>স্টক</th>
                                                    <th>পরিমাণ</th>
                                                    <th>মূল্য</th>
                                                    <th>মোট মূল্য</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($order->details as $detail)
                                                    <tr>
                                                        <td>
                                                            {{ $detail->item->name ?? '' }}
                                                            <input type="hidden" name="products[]"
                                                                value="{{ $detail->product_id }}">
                                                        </td>

                                                        <td>
                                                            {{ $detail->quantity ?? 0 }}
                                                        </td>

                                                        <td>
                                                            {{ $detail->quantity }}
                                                            <input type="hidden" name="quantities[]"
                                                                value="{{ $detail->quantity }}">
                                                        </td>

                                                        <td>
                                                            {{ number_format($detail->unit_price, 2) }}
                                                            <input type="hidden" name="prices[]"
                                                                value="{{ $detail->unit_price }}">
                                                        </td>

                                                        <td class="rowTotal">
                                                            {{ number_format($detail->unit_price * $detail->quantity, 2) }}
                                                            <input type="hidden" name="row_totals[]"
                                                                value="{{ $detail->unit_price * $detail->quantity }}">
                                                        </td>

                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-sm removeItem">
                                                                Remove
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th colspan="4" class="text-end">Grand Total</th>
                                                    <th id="grandTotal">0</th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>


                                        <!-- Payment Section -->
                                        <div class="mt-3">
                                            <h5>পেমেন্ট তথ্য</h5>

                                            <div class="mb-3 d-flex">
                                                <label class="form-label">মোট মূল্য:</label>
                                                <input type="text" id="totalAmount" name="total_amount"
                                                    class="form-control" readonly value="{{ $order->total_amount }}">
                                            </div>
                                            <div class="mb-3 d-flex">
                                                <label class="form-label">বকেয়া মূল্য:</label>
                                                <input type="text" id="dueAmount" name="due_amount"
                                                    class="form-control" readonly value="{{ $order->due_amount }}">
                                            </div>


                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label for="Fund"
                                                        class="form-label fw-bold text-dark">তহবিল</label>
                                                    <select name="fund_id" id="fund_id" class="form-control"
                                                        onchange="checkPaymentType();">
                                                        <option value="">একটি নির্বাচন করুন</option>
                                                        <option value="1">Bank</option>
                                                        <option value="2" selected>Cash</option>
                                                    </select>
                                                    <div class="invalid-feedback fund-id-error"></div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label class="form-label fw-bold text-dark" for="Fund">পেমেন্টের
                                                        ধরন</label>
                                                    <select name="payment_type" class="form-control" id="payment_type">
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
                                                    <select name="bank_id" id="bank_id"
                                                        class="form-control  form-select" onchange="filterAccount()">
                                                        <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                                        @foreach ($banks as $bank)
                                                            <option value="{{ $bank->id }}">{{ $bank->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="invalid-feedback bank_id_error"></div>
                                                </div>

                                                <div class=" col-lg-6 bank mt-3">
                                                    <label for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট<i
                                                            class="text-danger">*</i></label>
                                                    <select name="account_id" id="account"
                                                        class="form-control  form-select">
                                                        <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন
                                                            করুন
                                                        </option>

                                                    </select>
                                                    <div class="invalid-feedback account_id_error"></div>
                                                </div>

                                                <div class="col-lg-6  mt-3 cheque" id="cheque1">
                                                    <label for="cheque_no">চেক নম্বর <i class="text-danger">*</i></label>
                                                    <input type="text" name="cheque_no" class="form-control " />
                                                    <div class="invalid-feedback cheque_no_error"></div>
                                                </div>
                                                <div class="col-lg-6  mt-3 cheque" id="cheque2">
                                                    <label for="cheque_issue_date">চেক ইস্যু তারিখ <i
                                                            class="text-danger">*</i></label>
                                                    <input type="date" name="cheque_issue_date"
                                                        class="form-control " />
                                                    <div class="invalid-feedback cheque_issue_date_error"></div>
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class=" col-lg-6  mt-3">
                                                    <label class="form-label">পরিশোধিত মূল্য</label>
                                                    <input type="number" name="payment_amount" id="paymentAmount"
                                                        class="form-control" min="0" value="0">
                                                </div>
                                                <div class=" col-lg-6  mt-3">
                                                    <label class="form-label">পেমেন্ট তারিখ</label>
                                                    <input type="date" name="payment_date" id="paymentDate"
                                                        class="form-control" value="{{ date('Y-m-d') }}">
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="text-end mt-3">
                                        <button type="submit" class="btn btn-success">
                                            সংরক্ষণ করুন
                                        </button>
                                    </div>
                                </div>

                                <!-- Submit Button -->


                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('script_js')
        <script>
            $(document).ready(function() {

                // Existing functions (updateGrandTotal, Add to Cart etc.) remain the same

                // Form validation before submit
                $('#orderForm').submit(function(e) {
                    var customer = $('#customer_id').val();
                    var orderDate = $('input[name="order_date"]').val();
                    var deliveryDate = $('input[name="delivery_date"]').val();

                    if (!customer || !orderDate || !deliveryDate) {
                        e.preventDefault(); // prevent form submission

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'দয়া করে ক্রেতা, অর্ডার তারিখ এবং ডেলিভারি তারিখ পূরণ করুন!'
                        });

                        return false;
                    }

                    // Optional: check if cart has at least one item
                    if ($('#cartTable tbody tr').length === 0) {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'কার্টে কমপক্ষে একটি পণ্য যোগ করুন!'
                        });
                        return false;
                    }

                    // If all is good, form will submit
                });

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

            function filterAccount(e) {

                var bank_id = document.getElementById('bank_id').value;
                var url = "{{ route('filter-account') }}";
                $.ajax({
                    type: "GET",
                    url: url,
                    data: {
                        bank_id
                    },
                    success: function(data) {
                        $('#account').empty().append('<option value="">একটি নির্বাচন করুন</option>');
                        $.each(data, function(key, value) {
                            $('#account').append('<option value="' + value.id +
                                '">' + value.account_no + '</option>');
                        });

                    },
                });

            }

            function checkPaymentType() {
                let fund_id = document.getElementById('fund_id').value;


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
        {{-- <script>
            $(document).ready(function() {

                function updateGrandTotal() {
                    let total = 0;
                    $('#cartTable tbody tr').each(function() {
                        var rowTotal = parseFloat($(this).find('.rowTotal').text());
                        total += rowTotal;
                    });
                    $('#grandTotal').text(total.toFixed(2));
                    $('#totalAmount').val(total.toFixed(2));

                    // Update due amount
                    let payment = parseFloat($('#paymentAmount').val() || 0);
                    let due = total - payment;
                    $('#dueAmount').val(due.toFixed(2));
                }

                // Update due amount on payment input
                $('#paymentAmount').on('input', function() {
                    let total = parseFloat($('#totalAmount').val() || 0);
                    let payment = parseFloat($(this).val() || 0);
                    let due = total - payment;
                    $('#dueAmount').val(due.toFixed(2));
                });

                // Update available stock on product change
                $('#product_id').change(function() {
                    var itemId = $(this).val();
                    if (itemId) {
                        $.ajax({
                            url: '/get-item-stock/' + itemId,
                            type: 'GET',
                            success: function(data) {
                                $('#available_stock').val(data.stock);
                            },
                            error: function() {
                                $('#available_stock').val(0);
                            }
                        });
                    } else {
                        $('#available_stock').val(0);
                    }
                });

                // Add to Cart
                $('#addToCart').click(function() {
                    var productId = $('#product_id').val();
                    var productName = $('#product_id option:selected').data('name');
                    var price = parseFloat($('#product_id option:selected').data('price') || 0);
                    var stock = parseInt($('#available_stock').val());
                    var quantity = parseInt($('#quantity').val());

                    if (!productId) {
                        alert('দয়া করে পণ্য নির্বাচন করুন');
                        return;
                    }

                    if (stock <= 0) {
                        alert('এই পণ্যের স্টক নেই');
                        return;
                    }




                    if (quantity > stock || quantity <= 0) {
                        alert('পরিমাণ সঠিক নয়');
                        return;
                    }

                    // Check if product is already in the cart
                    var exists = false;
                    $('#cartTable tbody tr').each(function() {
                        var pid = $(this).find('input[name="products[]"]').val();
                        if (pid == productId) {
                            exists = true;
                            return false;
                        }
                    });

                    if (exists) {
                        alert('এই পণ্যটি ইতিমধ্যে কার্টে আছে। একাধিকবার যোগ করা যাবে না।');
                        return;
                    }

                    var rowTotal = (price * quantity).toFixed(2);

                    // Append to table
                    var row = `
                        <tr>
                            <td>
                                ${productName}
                                <input type="hidden" name="products[]" value="${productId}">
                            </td>
                            <td>${stock}</td>
                            <td>
                                ${quantity}
                                <input type="hidden" name="quantities[]" value="${quantity}">
                            </td>
                            <td>${price.toFixed(2)}
                                    <input type="hidden" name="prices[]" value="${price.toFixed(2)}">
                             </td>
                            <td class="rowTotal">${rowTotal}
                                <input type="hidden" name="row_totals[]" value="${rowTotal}">
                                </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm removeItem">Remove</button>
                            </td>
                        </tr>
                    `;
                    $('#cartTable tbody').append(row);

                    // Update totals
                    updateGrandTotal();

                    // Reset product and quantity
                    $('#product_id').val('');
                    $('#available_stock').val(0);
                    $('#quantity').val(1);
                });

                // Remove cart item
                $(document).on('click', '.removeItem', function() {
                    $(this).closest('tr').remove();
                    updateGrandTotal();
                });

            });
        </script> --}}
        <script>
            $(document).ready(function() {

                /* ================================
                 |  GRAND TOTAL CALCULATION
                 ================================= */
                function updateGrandTotal() {
                    let total = 0;

                    $('#cartTable tbody tr').each(function() {
                        let rowTotal = parseFloat($(this).find('.rowTotal').text()) || 0;
                        total += rowTotal;
                    });

                    $('#grandTotal').text(total.toFixed(2));
                    $('#totalAmount').val(total.toFixed(2));

                    let payment = parseFloat($('#paymentAmount').val() || 0);
                    let due = total - payment;
                    $('#dueAmount').val(due.toFixed(2));
                }

                // 🔥 IMPORTANT: page load এ total calculate
                updateGrandTotal();


                /* ================================
                 |  PAYMENT INPUT CHANGE
                 ================================= */
                $('#paymentAmount').on('input', function() {
                    let total = parseFloat($('#totalAmount').val() || 0);
                    let payment = parseFloat($(this).val() || 0);
                    let due = total - payment;
                    $('#dueAmount').val(due.toFixed(2));
                });


                /* ================================
                 |  PRODUCT CHANGE → STOCK LOAD
                 ================================= */
                $('#product_id').on('change', function() {
                    let itemId = $(this).val();

                    if (itemId) {
                        $.ajax({
                            url: '/get-item-stock/' + itemId,
                            type: 'GET',
                            success: function(data) {
                                $('#available_stock').val(data.stock ?? 0);
                            },
                            error: function() {
                                $('#available_stock').val(0);
                            }
                        });
                    } else {
                        $('#available_stock').val(0);
                    }
                });


                /* ================================
                 |  ADD TO CART
                 ================================= */
                $('#addToCart').on('click', function() {

                    let productId = $('#product_id').val();
                    let productName = $('#product_id option:selected').data('name');
                    let price = parseFloat($('#product_id option:selected').data('price')) || 0;
                    let stock = parseInt($('#available_stock').val()) || 0;
                    let quantity = parseInt($('#quantity').val()) || 0;

                    if (!productId) {
                        alert('দয়া করে পণ্য নির্বাচন করুন');
                        return;
                    }

                    if (stock <= 0) {
                        alert('এই পণ্যের স্টক নেই');
                        return;
                    }

                    if (quantity <= 0 || quantity > stock) {
                        alert('পরিমাণ সঠিক নয়');
                        return;
                    }

                    // Duplicate check
                    let exists = false;
                    $('#cartTable tbody tr').each(function() {
                        let pid = $(this).find('input[name="products[]"]').val();
                        if (pid == productId) {
                            exists = true;
                            return false;
                        }
                    });

                    if (exists) {
                        alert('এই পণ্যটি ইতিমধ্যে কার্টে আছে।');
                        return;
                    }

                    let rowTotal = (price * quantity).toFixed(2);

                    let row = `
                <tr>
                    <td>
                        ${productName}
                        <input type="hidden" name="products[]" value="${productId}">
                    </td>
                    <td>${stock}</td>
                    <td>
                        ${quantity}
                        <input type="hidden" name="quantities[]" value="${quantity}">
                    </td>
                    <td>
                        ${price.toFixed(2)}
                        <input type="hidden" name="prices[]" value="${price.toFixed(2)}">
                    </td>
                    <td class="rowTotal">
                        ${rowTotal}
                        <input type="hidden" name="row_totals[]" value="${rowTotal}">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm removeItem">
                            Remove
                        </button>
                    </td>
                </tr>
            `;

                    $('#cartTable tbody').append(row);

                    updateGrandTotal();

                    // reset
                    $('#product_id').val('');
                    $('#available_stock').val(0);
                    $('#quantity').val(1);
                });


                /* ================================
                 |  REMOVE CART ITEM
                 ================================= */
                $(document).on('click', '.removeItem', function() {
                    $(this).closest('tr').remove();
                    updateGrandTotal();
                });

            });
        </script>
    @endpush

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });

        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif
    </script>
@endsection
