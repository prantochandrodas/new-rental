<script>
    $('#paymentForm').on('submit', function(e) {
        e.preventDefault();

        var form = $(this);

        $.ajax({
            url: "{{ route('product-order-payment.store') }}",
            type: "POST",
            data: form.serialize(),

            success: function(response) {
                $('#dataPaymentModal').modal('hide');
                $('#milkEntriesTable').DataTable().ajax.reload(null, false);

                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message ?? 'Payment successful'
                });
            },

            error: function(xhr) {
                let message = 'Something went wrong!';

                // Laravel JSON response handle
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    // Validation error (422)
                    else if (xhr.responseJSON.errors) {
                        message = Object.values(xhr.responseJSON.errors)[0][0];
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message
                });
            }
        });
    });
</script>

<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">পেমেন্ট তথ্য</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="paymentForm">
        @csrf
        <div class="row">
            <input type="hidden" name="order_id" value="{{ $order->id }}">
            <div class="col-lg-12">
                <label for="due_payment" class="form-label fw-bold text-dark">বকেয়া পেমেন্ট</label>
                <input type="text" name="due_payment" value="{{ $order->due_amount }}" class="form-control" readonly>
            </div>
            <div class="col-lg-6">
                <label for="Fund" class="form-label fw-bold text-dark">তহবিল</label>
                <select name="fund_id" id="fund_id" class="form-control" onchange="checkPaymentType();">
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
                <select name="bank_id" id="bank_id" class="form-control  form-select" onchange="filterAccount()">
                    <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                    @foreach ($banks as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->name }}
                        </option>
                    @endforeach
                </select>
                <div class="invalid-feedback bank_id_error"></div>
            </div>

            <div class=" col-lg-6 bank mt-3">
                <label for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট<i class="text-danger">*</i></label>
                <select name="account_id" id="account" class="form-control  form-select">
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
                <label for="cheque_issue_date">চেক ইস্যু তারিখ <i class="text-danger">*</i></label>
                <input type="date" name="cheque_issue_date" class="form-control " />
                <div class="invalid-feedback cheque_issue_date_error"></div>
            </div>

        </div>
        <div class="row">
            <div class=" col-lg-6  mt-3">
                <label class="form-label">পরিশোধিত মূল্য</label>
                <input type="number" name="payment_amount" id="paymentAmount" class="form-control" min="0"
                    value="0">
            </div>
            <div class=" col-lg-6  mt-3">
                <label class="form-label">পেমেন্ট তারিখ</label>
                <input type="date" name="payment_date" id="paymentDate" class="form-control"
                    value="{{ date('Y-m-d') }}">
            </div>
        </div>
        <button type="submit" class="btn btn-success">পেমেন্ট করুন</button>
    </form>
</div>



</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>
<style>
    .table-light tbody+tbody,
    .table-light td,
    .table-light th,
    .table-light thead th {
        border-color: #dee2e6 !important;
    }
</style>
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
