<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">গবাদি পশু ক্রয় করুন</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="dataCreateModalForm" action="javascript:void(0)" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="supplier_id" class="form-label fw-bold text-dark">সরবরাহকারী: <span
                                    class="text-danger">*</span></label>
                            <select name="supplier_id" id="supplier_id" class="form-control">
                                <option value="">একটি নির্বাচন করুন</option>
                                @foreach ($suppliers as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label fw-bold text-dark">পশুর কোড: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code"
                                value="{{ $cattel_code }}" placeholder="পশুর কোড" readonly>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="details" class="form-label fw-bold text-dark">পশুর বিবরণ: </label>
                            <textarea name="details" id="details" placeholder="পশুর বিবরণ" rows="2" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="mother_details" class="form-label fw-bold text-dark">মায়ের বিবরণ: </label>
                            <textarea name="mother_details" id="mother_details" placeholder="মায়ের বিবরণ" rows="2" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="animal_teeth" class="form-label fw-bold text-dark">পশুর দাঁত: </label>
                            <input type="text" name="animal_teeth" id="animal_teeth" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="birth_date" class="form-label fw-bold text-dark">জন্ম তারিখ: <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="birth_date" name="birth_date" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="weight" class="form-label fw-bold text-dark">
                                ওজন <span class="badge bg-secondary ms-1">kg</span> : <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="weight" name="weight" placeholder="ওজন">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label fw-bold text-dark">পশুর রং : <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="color" name="color"
                                placeholder="পশুর রং">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label fw-bold text-dark">পশুর লিঙ্গ/প্রকারভেদ: <span
                                    class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="">একটি নির্বাচন করুন</option>
                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="breed_id" class="form-label fw-bold text-dark">পশুর জাত: <span
                                    class="text-danger">*</span></label>
                            <select name="breed_id" id="breed_id" class="form-control">
                                <option value="">একটি নির্বাচন করুন</option>
                                @foreach ($breeds as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label fw-bold text-dark">মূল্য: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="price" name="price"
                                placeholder="মূল্য">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="purchase_date" class="form-label fw-bold text-dark">ক্রয় তারিখ: </label>
                            <input type="date" class="form-control" value="{{ date('Y-m-d') }}"
                                id="purchase_date" name="purchase_date" readonly>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- ===== Fund (default: fund_id 2) ===== --}}
                        <div class="col-md-6 mb-3">
                            <label for="fund_id" class="form-label fw-bold text-dark">তহবিল <span
                                    class="text-danger">*</span></label>
                            <select name="fund_id" id="fund_id" class="form-control"
                                onchange="checkPaymentType(); checkType();">
                                <option value="">একটি নির্বাচন করুন</option>
                                @foreach ($fund_data as $v_fund)
                                    <option value="{{ $v_fund->id }}" {{ $v_fund->id == 2 ? 'selected' : '' }}>
                                        {{ $v_fund->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- ===== Payment type (default: Cash) ===== --}}
                        <div class="col-md-6 mb-3">
                            <label for="payment_type" class="form-label fw-bold text-dark">পেমেন্টের ধরন <span
                                    class="text-danger">*</span></label>
                            <select name="payment_type" class="form-control" id="payment_type">
                                <option value="">একটি নির্বাচন করুন</option>
                                <option value="Cash" selected>Cash</option>
                                <option value="Cheque">Cheque</option>
                                <option value="Others">Others</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- ===== Bank (optional) + Account (bank select korle required) ===== --}}
                        @if ($banks->count() > 0)
                            <div class="col-md-6 mb-3 bank">
                                <label for="bank_id" class="form-label fw-bold text-dark">ব্যাংকের নাম
                                    <small class="text-muted">(ঐচ্ছিক)</small></label>
                                <select name="bank_id" id="bank_id" class="form-control">
                                    <option value="">একটি নির্বাচন করুন</option>
                                    @foreach ($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6 mb-3 bank">
                                <label for="account_id" class="form-label fw-bold text-dark">ব্যাংক অ্যাকাউন্ট
                                    <span class="text-danger d-none" id="account_star">*</span>
                                    <small class="text-muted" id="account_optional">(ঐচ্ছিক)</small></label>
                                <select name="account_id" id="account_id" class="form-control">
                                    <option value="">আগে ব্যাংক নির্বাচন করুন</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        @endif

                        {{-- ===== Cheque fields ===== --}}
                        <div class="col-md-6 mb-3 cheque">
                            <label for="cheque_no" class="form-label fw-bold text-dark">চেক নম্বর </label>
                            <input type="text" name="cheque_no" id="cheque_no" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3 cheque">
                            <label for="cheque_issue_date" class="form-label fw-bold text-dark">চেক ইস্যুর তারিখ
                            </label>
                            <input type="date" name="cheque_issue_date" id="cheque_issue_date"
                                class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="note" class="form-label fw-bold text-dark">নোট: </label>
                            <textarea name="note" id="note" placeholder="নোট" rows="2" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn submit-btn btn-primary">যোগ করুন</button>
                    </div>
                </form>
            </div>

            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
            </div>
        </div>
    </div>
</div>

<style>
    #dataCreateModal .modal-dialog {
        max-width: 900px;
    }

    #dataCreateModal .modal-content {
        border-radius: 6px;
        font-size: 13px;
    }

    #dataCreateModal .modal-header {
        padding: 8px 15px;
    }

    #dataCreateModal .modal-title {
        font-size: 14px;
        font-weight: 600;
    }

    #dataCreateModal .modal-body {
        padding: 12px 15px;
    }

    #dataCreateModal label {
        font-size: 12px;
        margin-bottom: 2px;
    }

    #dataCreateModal .form-control,
    #dataCreateModal .form-select {
        font-size: 12px;
        padding: 4px 8px;
        height: 32px;
    }

    #dataCreateModal textarea.form-control {
        height: auto;
        padding: 6px 8px;
    }

    #dataCreateModal .mb-3 {
        margin-bottom: 8px !important;
    }

    #dataCreateModal .invalid-feedback {
        font-size: 11px;
        margin-top: 2px;
    }

    #dataCreateModal .modal-footer {
        padding: 8px 15px;
    }

    #dataCreateModal .btn {
        font-size: 12px;
        padding: 5px 12px;
    }

    #dataCreateModal .submit-btn {
        min-width: 90px;
    }

    #dataCreateModal .close {
        font-size: 18px;
        padding: 0;
        margin: 0;
    }
</style>

<script>
    // ---------- Account required state (Fund Bank + Bank selected hole) ----------
    function isAccountRequired() {
        return $('#fund_id').val() == 1 && !!$('#bank_id').val();
    }

    function updateAccountRequired() {
        if (isAccountRequired()) {
            $('#account_star').removeClass('d-none');
            $('#account_optional').addClass('d-none');
            $('#account_id').attr('required', true);
        } else {
            $('#account_star').addClass('d-none');
            $('#account_optional').removeClass('d-none');
            $('#account_id').removeAttr('required');
        }
    }

    // ---------- Fund / Payment type (default: fund 2 + Cash) ----------
    $(document).ready(function() {
        $('.bank').hide();
        $('.cheque').hide();

        $('#payment_type').on('change', toggleCheque);

        // Bank select korle oi bank er account load hobe + account required hobe
        $('#bank_id').on('change', function() {
            loadBankAccounts($(this).val());
            updateAccountRequired();
        });

        checkPaymentType();
    });

    function loadBankAccounts(bankId) {
        const $account = $('#account_id');

        if (!bankId) {
            $account.html('<option value="">আগে ব্যাংক নির্বাচন করুন</option>');
            return;
        }

        $account.html('<option value="">Loading...</option>');

        const url = "{{ route('cattel.bank.accounts', ':id') }}".replace(':id', bankId);

        $.get(url, function(accounts) {
            if (accounts.length === 0) {
                $account.html('<option value="">কোনো অ্যাকাউন্ট পাওয়া যায়নি</option>');
                return;
            }

            let options = '<option value="">একটি নির্বাচন করুন</option>';
            accounts.forEach(function(acc) {
                let label = acc.account_no;
                if (acc.account_holder_name) label += ' - ' + acc.account_holder_name;
                if (acc.branch) label += ' (' + acc.branch + ')';
                options += '<option value="' + acc.id + '">' + label + '</option>';
            });
            $account.html(options);
        }).fail(function() {
            $account.html('<option value="">লোড করতে সমস্যা হয়েছে</option>');
        });
    }

    function resetBankFields() {
        $('#bank_id').val('');
        $('#account_id').html('<option value="">আগে ব্যাংক নির্বাচন করুন</option>');
        updateAccountRequired();
    }

    function toggleCheque() {
        const fundId = $('#fund_id').val();
        const type = $('#payment_type').val();

        if (fundId == 1 && type === 'Cheque') {
            $('.cheque').show();
        } else {
            $('.cheque').hide();
        }
    }

    function checkPaymentType() {
        const fundId = $('#fund_id').val();

        if (fundId == 1) { // Bank fund
            $('.bank').show();
        } else {
            $('.bank').hide();
            $('.cheque').hide();
            resetBankFields(); // onno fund e gele bank/account clear
        }
        toggleCheque();
        updateAccountRequired();
    }

    function checkType() {
        // Bank fund (1) hole auto Cheque, na hole Cash
        if ($('#fund_id').val() === '1') {
            $('#payment_type').val('Cheque');
        } else {
            $('#payment_type').val('Cash');
        }
        toggleCheque();
    }

    // ---------- Submit ----------
    $(document).ready(function() {
        $("#dataCreateModalForm").on("submit", function(e) {
            e.preventDefault();

            // Client side check: Fund Bank + Bank selected hole account must
            if (isAccountRequired() && !$('#account_id').val()) {
                $('#account_id').closest('div').find('.invalid-feedback').first()
                    .text('ব্যাংক নির্বাচন করলে অ্যাকাউন্ট নির্বাচন করতে হবে।').show();
                $('#account_id').focus();

                setTimeout(function() {
                    $(".invalid-feedback").fadeOut();
                }, 4000);
                return;
            }

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('cattel.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".invalid-feedback").text("").hide();
                },
                success: function(response) {
                    if (response.success) {
                        $("#dataCreateModalForm")[0].reset();
                        $("#dataCreateModal").modal("hide");
                        window.location.href =
                            "{{ route('cattel.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(field, messages) {
                            $('#dataCreateModalForm [name="' + field + '"]')
                                .closest('div')
                                .find('.invalid-feedback').first()
                                .text(messages[0]).show();
                        });

                        setTimeout(function() {
                            $(".invalid-feedback").fadeOut();
                        }, 4000);
                    } else {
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

        // Modal bondho hole form reset + bank fields clear
        $('#dataCreateModal').on('hidden.bs.modal', function() {
            $('#dataCreateModalForm')[0].reset();
            resetBankFields();
            checkPaymentType();
        });
    });
</script>
