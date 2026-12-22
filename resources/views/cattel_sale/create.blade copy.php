<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <!-- Modal Header -->
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    বিক্রয় তথ্য যোগ করুন</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button> --}}
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="dataCreateModalForm" action="javascript:void(0)" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- cattel -->
                        <div class="col-md-12 mb-3">
                            <label for="cattel_id" class="form-label fw-bold text-dark">গবাদি পশু: <span
                                    class="text-danger">*</span></label>
                            <select name="cattel_id" id="cattel_id" class="form-control select2">
                                <option value="">Select One</option>
                                @foreach ($cattels as $item)
                                    <option value="{{ $item->id }}">{{ $item->code }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback cattel-error"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="customer_name" class="form-label fw-bold text-dark">গ্রাহকের নাম: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name"
                                placeholder="গ্রাহকের নাম">
                            <div class="invalid-feedback customer-name-error"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="customer_number" class="form-label fw-bold text-dark">গ্রাহকের ফোন
                                নাম্বার:</label>
                            <input type="number" class="form-control" id="customer_number" name="customer_number"
                                placeholder="গ্রাহকের ফোন নাম্বার">
                            <div class="invalid-feedback customer-number-error"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="date" class="form-label fw-bold text-dark">বিক্রয় তারিখ: <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="date" name="date" placeholder="তারিখ"
                                value="{{ date('Y-m-d') }}">
                            <div class="invalid-feedback date-error"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="price" class="form-label fw-bold text-dark">বিক্রয় মূল্য: </label>
                            <input type="text" class="form-control" id="price" name="price"
                                placeholder="মূল্য">
                            <div class="invalid-feedback price-error"></div>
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
                            <label class="form-label fw-bold text-dark" for="Fund">পেমেন্টের ধরন</label>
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
                            <select name="bank_id" id="bank_id" class="form-control  form-select"
                                onchange="filterAccount()">
                                <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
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
                                    <option value="{{ $account->id }}">{{ $account->account_no }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback account_id_error"></div>
                        </div>

                        <div class="col-lg-6  mt-3 cheque" id="cheque1">
                            <label for="cheque_no">চেক নম্বর <i class="text-danger">*</i></label>
                            <input type="text" name="cheque_no" class="form-control " />
                            <div class="invalid-feedback cheque_no_error"></div>
                        </div>



                    </div>



                    <!-- Submit Button -->
                    <div class="text-end mt-2">
                        <button type="submit" class="btn submit-btn  btn-primary">
                            যোগ করুন
                        </button>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ
                    করুন</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("#dataCreateModalForm").on("submit", function(e) {
            e.preventDefault();


            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('cattel-sale.store') }}", // Laravel route for storing data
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
                        $("#dataCreateModalForm")[0].reset();
                        $("#dataCreateModal").modal("hide");


                        window.location.href =
                            "{{ route('cattel-sale.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Display validation errors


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
                        // $('#dataCreateModal').modal('hide');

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
