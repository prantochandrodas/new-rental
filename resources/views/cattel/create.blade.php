@extends('layouts.app')

@section('content')
    <style>
        #cattelCreatePage { font-size: 13px; padding: 4px 16px 24px; }
        #cattelCreatePage .card-header { display: flex; align-items: center; padding: 12px 24px; }
        #cattelCreatePage .card-header::after { display: none; } /* button ta kone jabar jonno */
        #cattelCreatePage .card-body { padding: 20px 24px !important; }
        #cattelCreatePage label { margin-bottom: 4px; }
        #cattelCreatePage .form-control { border-radius: 6px; }
        #cattelCreatePage .invalid-feedback { font-size: 11px; }
        #cattelCreatePage .submit-btn { min-width: 140px; }
    </style>

    <div class="container-fluid mt-2" id="cattelCreatePage">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">গবাদি পশু ক্রয় করুন</h3>
                <a href="{{ route('cattel.index') }}" class="btn btn-success ml-auto ms-auto"><i class="fa fa-arrow-left"></i> পিছনে</a>
            </div>
            <div class="card-body">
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

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">ছবি <small class="text-muted">(সর্বোচ্চ 2MB)</small></label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control-file">
                <div class="invalid-feedback"></div>
            </div>
                    </div>

                    {{-- ===== Sather bachcha (optional) ===== --}}
                    <div class="border rounded bg-white p-2 mb-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <strong>সাথের বাচ্চা</strong>
                                <small class="text-muted d-block">পশুর সাথে বাচ্চা কেনা হলে যোগ করুন। বাচ্চার আলাদা দাম দিলে সরবরাহকারীর পাওনায় যোগ হবে, মায়ের দামে ধরা থাকলে খালি রাখুন।</small>
                            </div>
                            <button type="button" class="btn btn-success" id="addChild"><i class="fa fa-plus"></i> বাচ্চা যোগ করুন</button>
                        </div>
                        <div id="childRows"></div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3">
                        <button type="submit" class="btn submit-btn btn-primary">যোগ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<template id="childTemplate">
    <div class="child-row border-top mt-2 pt-2">
        <div class="d-flex justify-content-between">
            <strong class="child-title"></strong>
            <button type="button" class="btn btn-danger remove-child" aria-label="বাচ্চা বাদ দিন"><i class="fa fa-trash"></i></button>
        </div>
        <div class="row">
            <div class="col-md-3 mb-2">
                <label class="form-label fw-bold">বাচ্চা নম্বর <span class="text-danger">*</span></label>
                <select name="children[__i__][child_no]" class="form-control child-no">
                    @for ($i = 1; $i <= 20; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label fw-bold">লিঙ্গ/প্রকারভেদ <span class="text-danger">*</span></label>
                <select name="children[__i__][category_id]" class="form-control">
                    <option value="">একটি নির্বাচন করুন</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label fw-bold">জন্ম তারিখ</label>
                <input type="date" name="children[__i__][birth_date]" class="form-control" max="{{ date('Y-m-d') }}">
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label fw-bold">ওজন (kg) <span class="text-danger">*</span></label>
                <input type="number" name="children[__i__][weight]" class="form-control" min="0" step="0.01">
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label fw-bold">রং</label>
                <input type="text" name="children[__i__][color]" class="form-control" >
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label fw-bold">দাঁত</label>
                <input type="text" name="children[__i__][animal_teeth]" class="form-control" >
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label fw-bold">মূল্য (ঐচ্ছিক)</label>
                <input type="number" name="children[__i__][price]" class="form-control" min="0" step="0.01">
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label fw-bold">বিবরণ</label>
                <input type="text" name="children[__i__][details]" class="form-control" >
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold text-dark">ছবি <small class="text-muted">(সর্বোচ্চ 2MB)</small></label>
                <input type="file" name="children[__i__][image]" accept="image/jpeg,image/png,image/webp" class="form-control-file">
                <div class="invalid-feedback"></div>
            </div>
        </div>
    </div>
</template>
@endsection

@push('script_js')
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
                    $('.submit-btn').prop('disabled', true);
                    $(".invalid-feedback").text("").hide();
                },
                success: function(response) {
                    if (response.success) {
                        window.location.href =
                            "{{ route('cattel.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                complete: function() {
                    $('.submit-btn').prop('disabled', false);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(field, messages) {
                            const name = field.replace(/\.(\w+)/g, '[$1]');
                            $('#dataCreateModalForm [name="' + name + '"]')
                                .closest('div')
                                .find('.invalid-feedback').first()
                                .text(messages[0]).show();
                        });

                        setTimeout(function() {
                            $(".invalid-feedback").fadeOut();
                        }, 4000);

                        Swal.fire({
                            icon: 'error',
                            title: 'ফর্মটি ঠিক করুন',
                            text: Object.values(errors)[0][0],
                        });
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

    // ---------- Sather bachcha ----------
    $(document).ready(function() {
        let childIndex = 0;

        function renumber() {
            $('#childRows .child-title').each(function(i) {
                $(this).text('বাচ্চা ' + (i + 1));
            });
        }

        $('#addChild').on('click', function() {
            const html = $('#childTemplate').html().replace(/__i__/g, childIndex++);
            const $row = $(html);
            $('#childRows').append($row);
            $row.find('.child-no').val($('#childRows .child-row').length);
            renumber();
        });

        $('#childRows').on('click', '.remove-child', function() {
            $(this).closest('.child-row').remove();
            renumber();
        });
    });
</script>
@endpush
