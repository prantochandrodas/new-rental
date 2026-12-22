<div class="modal-header bg-info">
    <h6 class="modal-title">অগ্রিম ফেরত</h6>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <form action="{{ route('save-advance-report') }}" method="POST" id="edit-form">
        @csrf
        <input type="hidden" name="id" value="{{ $renterInfo->id }}">
        <div class="modal-body">
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label">অগ্রিম পরিমাণ</label>
                    <input type="text" class="form-control"
                        value="{{ $renterInfo->advance_left ? $renterInfo->advance_left : '' }}" id="advance_left"
                        name="advance_left" readonly>
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label">ফেরতের পরিমাণ</label>
                    <input type="number" class="form-control" id="return_amount" name="return_amount"
                        placeholder="Enter Return Amount" required>
                </div>
                @php
                    $defaultDate = now()->format('Y-m-d');
                @endphp
                <div class="col-lg-6  my-3">
                    <label for="date">
                        তারিখ</label>
                    <input type="date" id="payment_date" name="payment_date" class="form-control"
                        value="{{ $defaultDate }}" required>
                    <div class="invalid-feedback payment_date_error"></div>
                </div>
                <div class="my-3 col-md-6">
                    <label for="Fund">তহবিল</label>
                    <select name="fund_id" id="fund_id" class="form-control"
                        onchange="checkPaymentType(); checkType()" required>
                        <option value="">একটি নির্বাচন করুন</option>
                        <option value="1">Bank</option>
                        <option value="2" selected>Cash</option>
                    </select>
                    <div class="invalid-feedback fund_id_error"></div>
                </div>
                <div class="my-3 col-md-6">
                    <label for="Fund">পেমেন্টের ধরন</label>
                    <select name="payment_type" class="form-control" id="payment_type" required>
                        <option value="">একটি নির্বাচন করুন</option>
                        <option value="Cash" selected>Cash</option>
                        <option value="Cheque">Cheque</option>
                        <option value="Bank">Bank</option>
                        <option value="Others">Others</option>
                    </select>
                    <div class="invalid-feedback payment_type_error"></div>
                </div>
                <div class="col-md-12 mt-3 bank">
                    <h6 class="text-center text-bold">ব্যাংক তথ্য</h6>

                </div>

                <hr>
                <div class="bank my-3 col-md-6">
                    <label for="back_no">ব্যাংক <i class="text-danger">*</i></label>
                    <select name="bank_id" id="bank_id" class="form-control bank form-select"
                        onchange="filterAccount()">
                        <option value="" selected>ব্যাংক নির্বাচন করুন</option>
                        @foreach ($banks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback bank_id_error"></div>
                </div>

                <div class="bank my-3 col-md-6">
                    <label for="sfjsdlf_no">ব্যাংক অ্যাকাউন্ট<i class="text-danger">*</i></label>
                    <select name="account_id" id="account" class="form-control bank form-select">
                        <option value="" selected>একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন
                        </option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->account_no }}
                            </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback account_id_error"></div>
                </div>
                <div class="mobile my-3 col-md-6">
                    <label for="mobile_no">মোবাইল নম্বর<i class="text-danger">*</i></label>
                    <input type="text" name="mobile_no" class="form-control  " />
                    <div class="invalid-feedback mobile_no_error"></div>
                </div>
                <div class=" my-3 cheque col-md-6" id="cheque1">
                    <label for="cheque_no">চেক নম্বর <i class="text-danger">*</i></label>
                    <input type="text" name="cheque_no" class="form-control " />
                    <div class="invalid-feedback cheque_no_error"></div>
                </div>
                <div class=" my-3 cheque col-md-6" id="cheque2">
                    <label for="cheque_issue_date">চেক ইস্যু তারিখ <i class="text-danger">*</i></label>
                    <input type="date" name="cheque_issue_date" class="form-control" />
                    <div class="invalid-feedback cheque_issue_date_error"></div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn" data-bs-dismiss="modal">বন্ধ করুন</button>
            <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
        </div>


    </form>
</div>

<!-- jQuery and Bootstrap JS (order matters) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.bank').hide();
        $('.cheque').hide();
        $('.mobile').hide();
        $('.headAdd').hide();
        $('#advance-expense').hide();
        $('#advance-cheque').hide();
        checkPaymentType(); // Ensure function runs when the page loads
    });

    function checkPaymentType() {
        var fund_id = document.getElementById('fund_id').value;
        if (fund_id == 2) {
            $('.bank').hide().removeAttr('required');
            $('.cheque').hide();
            $('.mobile').hide();
        }
        if (fund_id == 1) {
            $('.bank').show().prop('required', true);
            $('.cheque').show();
            $('.mobile').hide();
        }
    }

    function checkType() {
        var fundSelect = document.getElementById("fund_id");
        var paymentTypeSelect = document.getElementById("payment_type");
        var selectedFundId = fundSelect.value;
        var paymentTypeOption = paymentTypeSelect.querySelector("option[value='Bank']");

        if (selectedFundId === "1") {
            paymentTypeOption.selected = true;
        }
    }
</script>
