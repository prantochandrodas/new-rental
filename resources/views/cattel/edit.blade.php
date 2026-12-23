@php
    $payment = $cattel->payment;
    $isFarmBorn = !empty($cattel->created_form_id) && empty($cattel->supplier_id); // ফার্মে জন্ম হলে true
    $chequeDate =
        $payment && $payment->cheque_issue_date
            ? \Carbon\Carbon::parse($payment->cheque_issue_date)->format('Y-m-d')
            : '';
@endphp

<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">গবাদি পশু ক্রয় এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">সরবরাহকারী: <span class="text-danger">*</span></label>
                <select name="supplier_id" class="form-control">
                    <option value="">একটি নির্বাচন করুন</option>
                    @foreach ($suppliers as $item)
                        <option value="{{ $item->id }}" {{ $cattel->supplier_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">পশুর কোড: <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="code" placeholder="পশুর কোড"
                    value="{{ $cattel->code }}">
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">পশুর বিবরণ: </label>
                <textarea name="details" placeholder="পশুর বিবরণ" rows="2" class="form-control">{{ $cattel->details }}</textarea>
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">মায়ের বিবরণ: </label>
                <textarea name="mother_details" placeholder="মায়ের বিবরণ" rows="2" class="form-control">{{ $cattel->mother_details }}</textarea>
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">পশুর দাঁত: </label>
                <input type="text" name="animal_teeth" class="form-control" value="{{ $cattel->animal_teeth }}">
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">জন্ম তারিখ: </label>
                <input type="date" class="form-control" name="birth_date" value="{{ $cattel->date_of_birth }}">
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">
                    ওজন <span class="badge bg-secondary ms-1">kg</span> : <span class="text-danger">*</span>
                </label>
                <input type="number" class="form-control" name="weight" value="{{ $cattel->weight }}"
                    placeholder="ওজন">
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">পশুর রং : <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="color" placeholder="পশুর রং"
                    value="{{ $cattel->color }}">
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">পশুর লিঙ্গ/প্রকারভেদ: <span
                        class="text-danger">*</span></label>
                <select name="category_id" id="edit_category_id" class="form-control">
                    <option value="">একটি নির্বাচন করুন</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item->id }}" {{ $cattel->category_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">পশুর জাত: <span class="text-danger">*</span></label>
                <select name="breed_id" class="form-control">
                    <option value="">একটি নির্বাচন করুন</option>
                    @foreach ($breeds as $item)
                        <option value="{{ $item->id }}" {{ $cattel->breed_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">মূল্য: <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="price" placeholder="মূল্য"
                    value="{{ $cattel->price }}">
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">ক্রয় তারিখ: </label>
                <input type="date" class="form-control" name="purchase_date"
                    value="{{ $cattel->purchase_date }}">
                <div class="invalid-feedback"></div>
            </div>

            {{-- ফার্মে জন্ম হলে ফান্ড/পেমেন্ট সংক্রান্ত কিছুই দেখানো হবে না --}}
            @unless ($isFarmBorn)

                {{-- ===== Fund ===== --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">তহবিল <span class="text-danger">*</span></label>
                    <select name="fund_id" id="edit_fund_id" class="form-control" onchange="editCheckPaymentType();">
                        <option value="">একটি নির্বাচন করুন</option>
                        @foreach ($fund_data as $v_fund)
                            <option value="{{ $v_fund->id }}"
                                {{ $payment && $payment->fund_id == $v_fund->id ? 'selected' : '' }}>
                                {{ $v_fund->name }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">পেমেন্টের ধরন <span class="text-danger">*</span></label>
                    <select name="payment_type" class="form-control" id="edit_payment_type">
                        <option value="">একটি নির্বাচন করুন</option>
                        @foreach (['Cash', 'Cheque', 'Others'] as $type)
                            <option value="{{ $type }}"
                                {{ $payment && $payment->payment_type == $type ? 'selected' : '' }}>{{ $type }}
                            </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback"></div>
                </div>

                {{-- ===== Bank (optional) + Account (bank select korle required) ===== --}}
                @if ($banks->count() > 0)
                    <div class="col-md-6 mb-3 edit-bank">
                        <label class="form-label fw-bold text-dark">ব্যাংকের নাম
                            <small class="text-muted">(ঐচ্ছিক)</small></label>
                        <select name="bank_id" id="edit_bank_id" class="form-control">
                            <option value="">একটি নির্বাচন করুন</option>
                            @foreach ($banks as $bank)
                                <option value="{{ $bank->id }}" {{ $selectedBankId == $bank->id ? 'selected' : '' }}>
                                    {{ $bank->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="col-md-6 mb-3 edit-bank">
                        <label class="form-label fw-bold text-dark">ব্যাংক অ্যাকাউন্ট
                            <span class="text-danger d-none" id="edit_account_star">*</span>
                            <small class="text-muted" id="edit_account_optional">(ঐচ্ছিক)</small></label>
                        <select name="account_id" id="edit_account_id" class="form-control"
                            data-selected="{{ $selectedAccountId }}">
                            <option value="">আগে ব্যাংক নির্বাচন করুন</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                @endif

                {{-- ===== Cheque fields ===== --}}
                <div class="col-md-6 mb-3 edit-cheque">
                    <label class="form-label fw-bold text-dark">চেক নম্বর </label>
                    <input type="text" name="cheque_no" class="form-control"
                        value="{{ $payment->cheque_no ?? '' }}">
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-6 mb-3 edit-cheque">
                    <label class="form-label fw-bold text-dark">চেক ইস্যুর তারিখ </label>
                    <input type="date" name="cheque_issue_date" class="form-control" value="{{ $chequeDate }}">
                    <div class="invalid-feedback"></div>
                </div>

            @endunless

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">নোট: </label>
                <textarea name="note" placeholder="নোট" rows="2" class="form-control">{{ $cattel->note }}</textarea>
                <div class="invalid-feedback"></div>
            </div>
        </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold text-dark">ছবি <small class="text-muted">(সর্বোচ্চ 2MB)</small></label>
                @if ($cattel->image)
                    <img src="{{ asset('uploads/cattel/' . $cattel->image) }}" alt="বর্তমান ছবি" class="img-thumbnail mb-1 d-block" style="height:80px">
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control-file">
                <div class="invalid-feedback"></div>
            </div>

        <div class="col-md-12 mb-3">
            <label class="form-label fw-bold text-dark">স্ট্যাটাস:</label><br>
            <label class="switch">
                <input type="checkbox" id="status" name="status" value="1"
                    {{ isset($cattel->status) && $cattel->status == 1 ? 'checked' : '' }}>
                <span class="slider round"></span>
            </label>
            <div class="invalid-feedback"></div>
        </div>

        <input type="hidden" value="{{ $cattel->id }}" id="slider_id">

        <div class="text-end">
            <button type="submit" class="btn submit-btn btn-primary">আপডেট</button>
        </div>
    </form>
</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>

<style>
    #dataEditModal .modal-dialog {
        max-width: 900px;
    }

    #dataEditModal .modal-content {
        border-radius: 6px;
        font-size: 13px;
    }

    #dataEditModal .modal-header {
        padding: 8px 15px;
    }

    #dataEditModal .modal-title {
        font-size: 14px;
        font-weight: 600;
    }

    #dataEditModal .modal-body {
        padding: 12px 15px;
    }

    #dataEditModal label {
        font-size: 12px;
        margin-bottom: 2px;
    }

    #dataEditModal .form-control,
    #dataEditModal .form-select {
        font-size: 12px;
        padding: 4px 8px;
        height: 32px;
    }

    #dataEditModal textarea.form-control {
        height: auto;
        padding: 6px 8px;
    }

    #dataEditModal .mb-3 {
        margin-bottom: 8px !important;
    }

    #dataEditModal .invalid-feedback {
        font-size: 11px;
        margin-top: 2px;
    }

    #dataEditModal .modal-footer {
        padding: 8px 15px;
    }

    #dataEditModal .btn {
        font-size: 12px;
        padding: 5px 12px;
    }

    #dataEditModal .submit-btn {
        min-width: 90px;
    }

    #dataEditModal .close {
        font-size: 18px;
        padding: 0;
        margin: 0;
    }
</style>

{{-- ========== Fund / Bank / Payment scripts (ফার্মে জন্ম হলে লোডই হবে না) ========== --}}
@unless ($isFarmBorn)
    <script>
        // ---------- Account required state (Fund Bank + Bank selected hole) ----------
        function isAccountRequired() {
            return $('#edit_fund_id').val() == 1 && !!$('#edit_bank_id').val();
        }

        function updateAccountRequired() {
            if (isAccountRequired()) {
                $('#edit_account_star').removeClass('d-none');
                $('#edit_account_optional').addClass('d-none');
                $('#edit_account_id').attr('required', true);
            } else {
                $('#edit_account_star').addClass('d-none');
                $('#edit_account_optional').removeClass('d-none');
                $('#edit_account_id').removeAttr('required');
            }
        }

        // ---------- Bank account load (selectedId thakle pre-select hobe) ----------
        function editLoadBankAccounts(bankId, selectedId) {
            const $account = $('#edit_account_id');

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
                    const sel = (selectedId && selectedId == acc.id) ? ' selected' : '';
                    options += '<option value="' + acc.id + '"' + sel + '>' + label + '</option>';
                });
                $account.html(options);
            }).fail(function() {
                $account.html('<option value="">লোড করতে সমস্যা হয়েছে</option>');
            });
        }

        function editResetBankFields() {
            $('#edit_bank_id').val('');
            $('#edit_account_id').html('<option value="">আগে ব্যাংক নির্বাচন করুন</option>');
            updateAccountRequired();
        }

        // ---------- Fund / Payment type ----------
        function toggleEditFields() {
            const fundId = $('#edit_fund_id').val();
            const type = $('#edit_payment_type').val();

            if (fundId == 1) {
                $('.edit-bank').show();
            } else {
                $('.edit-bank').hide();
            }

            if (fundId == 1 && type === 'Cheque') {
                $('.edit-cheque').show();
            } else {
                $('.edit-cheque').hide();
            }

            updateAccountRequired();
        }

        // user fund change korle
        function editCheckPaymentType() {
            const fundId = $('#edit_fund_id').val();

            if (fundId == 1) {
                $('#edit_payment_type').val('Cheque'); // Bank hole auto Cheque
            } else {
                if (fundId == 2) {
                    $('#edit_payment_type').val('Cash'); // Cash hole auto Cash
                }
                editResetBankFields(); // Bank fund chara onno fund e gele bank/account clear
            }
            toggleEditFields();
        }

        $(document).ready(function() {
            $('#edit_payment_type').on('change', toggleEditFields);

            // Bank select korle oi bank er account load hobe + account required hobe
            $('#edit_bank_id').on('change', function() {
                editLoadBankAccounts($(this).val(), null);
                updateAccountRequired();
            });

            // Modal open hole age save kora bank thakle tar account load + pre-select
            const savedBankId = $('#edit_bank_id').val();
            const savedAccountId = $('#edit_account_id').data('selected');
            if (savedBankId) {
                editLoadBankAccounts(savedBankId, savedAccountId);
            }

            toggleEditFields();
        });
    </script>
@endunless

{{-- ========== Common scripts (সবসময় চলবে) ========== --}}
<script>
    // ---------- Lactation ----------
    $(document).ready(function() {
        function toggleEditLactation() {
            if ($('#edit_category_id').val() == 4) {
                $('#editLactationDiv').removeClass('d-none');
                $('#edit_lactation_status').attr('required', true);
            } else {
                $('#editLactationDiv').addClass('d-none');
                $('#edit_lactation_status').removeAttr('required').val('');
            }
        }
        toggleEditLactation();
        $('#edit_category_id').on('change', toggleEditLactation);
    });

    // ---------- Submit ----------
    $(document).ready(function() {
        $("#dataEditModalForm").on("submit", function(e) {
            e.preventDefault();

            // Client side check: Fund Bank + Bank selected hole account must
            // (ফার্মে জন্ম হলে এই function-ই নেই, তাই guard দেওয়া হয়েছে)
            if (typeof isAccountRequired === 'function' && isAccountRequired() &&
                !$('#edit_account_id').val()) {
                $('#edit_account_id').closest('div').find('.invalid-feedback').first()
                    .text('ব্যাংক নির্বাচন করলে অ্যাকাউন্ট নির্বাচন করতে হবে।').show();
                $('#edit_account_id').focus();

                setTimeout(function() {
                    $("#dataEditModalForm .invalid-feedback").fadeOut();
                }, 4000);
                return;
            }

            let formData = new FormData(this);
            let sliderId = $("#slider_id").val();

            $.ajax({
                url: "{{ route('cattel.update', ':id') }}".replace(':id', sliderId),
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#dataEditModalForm .invalid-feedback").text("").hide();
                },
                success: function(response) {
                    if (response.success) {
                        $("#dataEditModalForm")[0].reset();
                        $("#dataEditModal").modal("hide");
                        window.location.href =
                            "{{ route('cattel.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(field, messages) {
                            $('#dataEditModalForm [name="' + field + '"]')
                                .closest('div')
                                .find('.invalid-feedback').first()
                                .text(messages[0]).show();
                        });

                        setTimeout(function() {
                            $("#dataEditModalForm .invalid-feedback").fadeOut();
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
    });
</script>
