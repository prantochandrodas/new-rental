<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;"> বিক্রয় তথ্য এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <!-- cattel -->
            <div class="col-md-12 mb-3">
                <label for="cattel_id" class="form-label fw-bold text-dark">গবাদি পশু: <span
                        class="text-danger">*</span></label>
                <input type="text" name="cattel_id" id="cattel_id" class="form-control"
                    value="{{ $data->cattel->code ?? '' }}" readonly>
                <div class="invalid-feedback cattel-error"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="customer_name" class="form-label fw-bold text-dark">গ্রাহকের নাম: <span
                        class="text-danger">*</span></label>
                <input type="text" class="form-control" id="customer_name" value="{{ $data->customer_name }}"
                    name="customer_name" placeholder="গ্রাহকের নাম">
                <div class="invalid-feedback customer-name-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="customer_number" class="form-label fw-bold text-dark">গ্রাহকের ফোন
                    নাম্বার:</label>
                <input type="number" class="form-control" value="{{ $data->customer_number }}" id="customer_number"
                    name="customer_number" placeholder="গ্রাহকের ফোন নাম্বার">
                <div class="invalid-feedback customer-number-error"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="date" class="form-label fw-bold text-dark">বিক্রয় তারিখ: <span
                        class="text-danger">*</span></label>
                <input type="date" class="form-control" id="date" name="date" placeholder="তারিখ"
                    value="{{ $data->date ?? date('Y-m-d') }}">
                <div class="invalid-feedback date-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="price" class="form-label fw-bold text-dark">বিক্রয় মূল্য: </label>
                <input type="text" class="form-control" id="price" value="{{ $data->price }}" name="price"
                    placeholder="মূল্য">
                <div class="invalid-feedback price-error"></div>
            </div>

            <div class="col-lg-6">
                <label for="Fund" class="form-label fw-bold text-dark">তহবিল</label>
                <select name="fund_id" id="edit_fund_id" class="form-control" onchange="checkPaymentType();">
                    <option value="">একটি নির্বাচন করুন</option>
                    <option value="1" {{ $data->fund_id == 1 ? 'selected' : '' }}>Bank</option>
                    <option value="2" {{ $data->fund_id == 2 ? 'selected' : '' }}>Cash</option>
                </select>
                <div class="invalid-feedback fund-id-error"></div>
            </div>
            <div class="col-lg-6">
                <label class="form-label fw-bold text-dark" for="Fund">পেমেন্টের ধরন</label>
                <select name="payment_type" class="form-control" id="edit_payment_type">
                    <option value="">একটি নির্বাচন করুন</option>
                    <option value="Cash" {{ $data->payment_type == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="Cheque" {{ $data->payment_type == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                    <option value="Bank" {{ $data->payment_type == 'Bank' ? 'selected' : '' }}>Bank</option>
                    <option value="Others" {{ $data->payment_type == 'Others' ? 'selected' : '' }}>Others</option>
                </select>
                <div class="invalid-feedback payment-type-error"></div>
            </div>



            <div class=" col-lg-6 bank mt-3">
                <label for="back_no">ব্যাংক <i class="text-danger">*</i></label>
                <select name="bank_id" id="bank_id" class="form-control  form-select" onchange="filterAccount()">
                    <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                    @foreach ($banks as $bank)
                        <option value="{{ $bank->id }}" {{ $data->bank_id == $bank->bank_id ? 'selected' : '' }}>
                            {{ $bank->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback bank_id_error"></div>
            </div>

            <div class=" col-lg-6 bank mt-3">
                <label for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট<i class="text-danger">*</i></label>
                <select name="account_id" id="account" class="form-control  form-select">
                    <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন
                    </option>
                    @foreach ($accounts as $account)
                        <option value="{{ $account->id }}"
                            {{ $data->account_id == $account->account_id ? 'selected' : '' }}>
                            {{ $account->account_no }}
                        </option>
                    @endforeach
                </select>
                <div class="invalid-feedback account_id_error"></div>
            </div>

            <div class="col-lg-12  mt-3 cheque" id="edit_cheque1">
                <label for="cheque_no">চেক নম্বর <i class="text-danger">*</i></label>
                <input type="text" name="cheque_no" class="form-control " value="{{ $data->cheque_no }}" />
                <div class="invalid-feedback cheque_no_error"></div>
            </div>

            <input type="hidden" value="{{ $data->id }}" id="slider_id">
            <!-- Submit Button -->
            <div class="text-end mt-2">
                <button type="submit" class="btn submit-btn btn-primary">
                    আপডেট
                </button>
            </div>
    </form>
</div>



</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>

<script>
    $(document).ready(function() {

        $("#dataEditModalForm").on("submit", function(e) {


            e.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);
            let sliderId = $("#slider_id").val();

            $.ajax({
                url: "{{ route('cattel-sale.update', ':id') }}".replace(':id', sliderId),
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".invalid-feedback").text("").hide(); // Clear previous errors
                },
                success: function(response) {
                    if (response.success) {
                        // Success message


                        // Reset form and close modal
                        $("#dataEditModalForm")[0].reset();
                        $("#dataEditModal").modal("hide");


                        window.location.href =
                            "{{ route('cattel-sale.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.cattel_id) {
                            $(".cattel-error").text(errors.cattel_id[0]).show();
                        }
                        if (errors.customer_name) {
                            $(".customer-name-error").text(errors.customer_name[0]).show();
                        }
                        if (errors.customer_number) {
                            $(".customer-number-error").text(errors.customer_number[0])
                                .show();
                        }

                        if (errors.date) {
                            $(".date-error").text(errors.date[0]).show();
                        }
                        if (errors.price) {
                            $(".price-error").text(errors.price[0]).show();
                        }
                        // Auto-hide error messages after 3 seconds
                        setTimeout(function() {
                            $(".invalid-feedback").fadeOut();
                        }, 3000);
                    } else {
                        // Other errors (server/network)
                        $("#dataEditModal").modal("hide"); // Close modal
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseJSON?.message ||
                                'Something went wrong!',
                        });
                    }
                }
            });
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

    function checkPaymentType() {

        let fund_id = document.getElementById('edit_fund_id').value;
        console.log(fund_id);

        if (fund_id == 2) {

            $('.bank').hide().removeAttr('required', true);
            $('.cheque').hide();


        }
        if (fund_id == 1) {
            $('#edit_payment_type').val('Bank').trigger('change');
            $('.bank').show().prop('required', true);


        }

    }
    $(document).ready(function() {

        function toggleCheque() {
            let payment_type = $('#edit_payment_type').val();
            let fund_id = $('#edit_fund_id').val();

            // cheque only when payment_type = Cheque AND fund_id = 1
            if (payment_type === 'Cheque' && fund_id == 1) {
                $('#edit_cheque1').slideDown();
            } else {
                $('#edit_cheque1').slideUp();
            }
        }

        // payment type change
        $('#edit_payment_type').on('change', function() {
            toggleCheque();
        });

        // fund id change
        $('#edit_fund_id').on('change', function() {
            toggleCheque();
        });

    });
</script>
