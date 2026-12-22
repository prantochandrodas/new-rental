@extends('layouts.app')

@section('content')
    @php
        $isSuperAdmin = $is_super_admin ?? false;
    @endphp

    <style>
        #cattelTable th {
            white-space: nowrap;
            vertical-align: middle;
            text-align: center;
            background: #f4f6f9;
        }

        #cattelTable td {
            vertical-align: middle;
        }

        #cattelTable .sale-price {
            min-width: 140px;
        }

        .section-box {
            position: relative;
            margin-bottom: 30px !important;
        }

        .section-box legend {
            position: absolute;
            top: -20px;
        }

        .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        input[type=number]::-webkit-outer-spin-button,
        input[type=number]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        input[readonly].locked-date {
            background-color: #e9ecef;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>

    <div class="container-fluid mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">

                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">গবাদি পশু বিক্রয়</h3>
                            <a href="{{ route('cattel-sale.index') }}" class="btn btn-success">পিছনে</a>
                        </div>
                    </div>

                    <div class="card-body p-3">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('cattel-sale.store') }}" id="saleForm">
                            @csrf

                            <input type="hidden" name="total_amount" id="totalAmount" value="0">
                            <input type="hidden" name="due_amount" id="dueAmount" value="0">

                            <div class="row">

                                {{-- ================= Left: Customer + Cattel table ================= --}}
                                <div class="col-md-9">
                                    <fieldset class="section-box">
                                        <legend>বিক্রয় তথ্য</legend>
                                        <br>

                                        {{-- Customer + Date --}}
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">গ্রাহক <i class="text-danger">*</i></label>
                                                <select name="customer_id" id="customer_id" class="form-control">
                                                    <option value="">-- গ্রাহক নির্বাচন --</option>
                                                    @foreach ($customers as $customer)
                                                        <option value="{{ $customer->id }}"
                                                            data-number="{{ $customer->number }}"
                                                            data-due="{{ $customer->due_amount ?? 0 }}"
                                                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                            {{ $customer->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">গ্রাহকের ফোন নাম্বার</label>
                                                <input type="text" id="customer_number" class="form-control"
                                                    placeholder="ফোন নাম্বার" readonly>
                                                <small class="text-danger" id="customer_due_text"></small>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">তারিখ <i class="text-danger">*</i></label>
                                                <input type="date" name="date" class="form-control"
                                                    value="{{ old('date', date('Y-m-d')) }}" required>
                                            </div>
                                        </div>

                                        {{-- Cattel select + Add --}}
                                        <div class="row mb-3">
                                            <div class="col-md-8">
                                                <label class="form-label">গবাদি পশু নির্বাচন করুন</label>
                                                <select id="cattel_select" class="form-control">
                                                    <option value="">-- গবাদি পশু নির্বাচন --</option>
                                                    @foreach ($cattels as $cattel)
                                                        <option value="{{ $cattel->id }}"
                                                            data-name="{{ $cattel->code }} ({{ $cattel->color }}, {{ $cattel->weight }} কেজি)"
                                                            data-purchase="{{ $cattel->price ?? 0 }}">
                                                            {{ $cattel->code }} - {{ $cattel->color }}
                                                            ({{ $cattel->weight }} কেজি)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 d-flex align-items-end">
                                                <button type="button" class="btn btn-primary w-100" id="addCattelBtn">
                                                    <i class="fa fa-plus"></i> যোগ করুন
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Cattel Table --}}
                                        <div class="table-responsive">
                                            <table class="table table-bordered" id="cattelTable">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 60px;">ক্র/নং</th>
                                                        <th>গবাদি পশু</th>
                                                        <th>ক্রয় মূল্য</th>
                                                        <th>বিক্রয় মূল্য</th>
                                                        <th style="width: 90px;">অ্যাকশন</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="cattelTableBody">
                                                    <tr class="empty-row">
                                                        <td colspan="5" class="text-center text-muted">
                                                            কোনো গবাদি পশু যোগ করা হয়নি
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="3" class="text-end">মোট বিক্রয় মূল্য</th>
                                                        <th id="cattelGrandTotal" class="text-end">0.00</th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </fieldset>
                                </div>

                                {{-- ================= Right: Summary ================= --}}
                                <div class="col-md-3">
                                    <fieldset class="section-box">
                                        <legend>বিক্রয় বিবরণ</legend>
                                        <br>
                                        <div class="row">
                                            <div class="col-lg-12 mt-2">
                                                <label class="form-label fw-bold text-dark">মোট গবাদি পশু</label>
                                                <input type="text" class="form-control" id="show_total_qty" readonly
                                                    value="0">
                                            </div>
                                            <div class="col-lg-12 mt-2">
                                                <label class="form-label fw-bold text-dark">মোট বিক্রয় মূল্য</label>
                                                <input type="text" class="form-control" id="show_total_amount" readonly
                                                    value="0.00">
                                            </div>
                                            <div class="col-lg-12 mt-2">
                                                <label class="form-label fw-bold text-dark">অগ্রিম পেমেন্ট</label>
                                                <input type="text" class="form-control" id="show_advance" readonly
                                                    value="0.00">
                                            </div>
                                            <div class="col-lg-12 mt-2 mb-2">
                                                <label class="form-label fw-bold text-danger">বাকি (Due)</label>
                                                <input type="text" class="form-control text-danger fw-bold"
                                                    id="show_due" readonly value="0.00">
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>

                            {{-- ================= Advance Payment (single row) ================= --}}
                            <div class="row">
                                <div class="col-md-12">
                                    <fieldset class="section-box">
                                        <legend>অগ্রিম পেমেন্ট (ঐচ্ছিক)</legend>
                                        <br>

                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="fund_id" class="form-label fw-bold text-dark">তহবিল <i
                                                        class="text-danger">*</i></label>
                                                <select name="fund_id" id="fund_id" class="form-control pay-input">
                                                    @foreach ($fund_data as $fund)
                                                        <option value="{{ $fund->id }}"
                                                            {{ old('fund_id', 2) == $fund->id ? 'selected' : '' }}>
                                                            {{ $fund->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="payment_date" class="form-label fw-bold text-dark">পেমেন্টের
                                                    তারিখ <i class="text-danger">*</i></label>
                                                <input type="date" name="payment_date" id="payment_date"
                                                    value="{{ old('payment_date', date('Y-m-d')) }}"
                                                    class="form-control pay-input {{ $isSuperAdmin ? '' : 'locked-date' }}"
                                                    {{ $isSuperAdmin ? '' : 'readonly' }}>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="advance_amount" class="form-label fw-bold text-dark">অগ্রিম
                                                    পরিমাণ</label>
                                                <input type="number" name="advance_amount" id="advance_amount"
                                                    class="form-control" placeholder="0.00" min="0"
                                                    step="any" value="{{ old('advance_amount') }}">
                                            </div>
                                        </div>

                                        {{-- Bank fund (fund_id = 1) hole ei 4 ta field dekhabe (shob optional) --}}
                                        <div class="row bank-field" style="display:none;">
                                            <div class="col-md-6 mb-3">
                                                <label for="bank_name" class="form-label fw-bold text-dark">ব্যাংকের
                                                    নাম</label>
                                                <input type="text" name="bank_name" id="bank_name"
                                                    class="form-control pay-input bank-input" placeholder="Bank Name"
                                                    value="{{ old('bank_name') }}">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="account_no" class="form-label fw-bold text-dark">ব্যাংক
                                                    অ্যাকাউন্ট নম্বর</label>
                                                <input type="text" name="account_no" id="account_no"
                                                    class="form-control pay-input bank-input"
                                                    placeholder="অ্যাকাউন্ট নম্বর" value="{{ old('account_no') }}">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="cheque_no" class="form-label fw-bold text-dark">চেক
                                                    নম্বর</label>
                                                <input type="text" name="cheque_no" id="cheque_no"
                                                    class="form-control pay-input bank-input" placeholder="চেক নম্বর"
                                                    value="{{ old('cheque_no') }}">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="cheque_issue_date" class="form-label fw-bold text-dark">চেক
                                                    ইস্যুর তারিখ</label>
                                                <input type="date" name="cheque_issue_date" id="cheque_issue_date"
                                                    class="form-control pay-input bank-input"
                                                    value="{{ old('cheque_issue_date') }}">
                                            </div>
                                        </div>

                                        <small class="text-muted">অগ্রিম পরিমাণ দিলে তবেই পেমেন্ট সেভ হবে, না দিলে শুধু
                                            বিক্রয় সেভ হবে এবং পুরো টাকা বাকি থাকবে।</small>
                                    </fieldset>
                                </div>
                            </div>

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

@push('style_css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {

            // Bank fund er id (fund table e jeta Bank)
            const BANK_FUND_ID = '1';

            function num(v) {
                return parseFloat(v) || 0;
            }

            // ================= Select2 =================
            $('#cattel_select').select2({
                placeholder: '-- গবাদি পশু নির্বাচন --',
                allowClear: true,
                width: '100%'
            });

            $('#customer_id').select2({
                placeholder: '-- গ্রাহক নির্বাচন --',
                allowClear: true,
                width: '100%'
            });

            // customer select korle phone ar purber baki dekhabe
            $('#customer_id').on('change', function() {
                let opt = $(this).find('option:selected');
                if (!$(this).val()) {
                    $('#customer_number').val('');
                    $('#customer_due_text').text('');
                    return;
                }
                $('#customer_number').val(opt.data('number'));
                let due = num(opt.data('due'));
                $('#customer_due_text').text(due > 0 ? 'পূর্বের বাকি: ' + due.toFixed(2) : '');
            }).trigger('change');

            // ================= Cattel add =================
            $('#addCattelBtn').on('click', function() {
                let opt = $('#cattel_select option:selected');
                let id = opt.val();

                if (!id) {
                    alert('একটি গবাদি পশু নির্বাচন করুন');
                    return;
                }

                let name = opt.data('name');
                let purchase = num(opt.data('purchase')).toFixed(2);

                $('#cattelTableBody .empty-row').remove();

                // ক্রয় মূল্য শুধু reference, submit hobe na
                // বিক্রয় মূল্য faka, user nije boshabe
                let row = `
                    <tr data-id="${id}">
                        <td class="text-center serial"></td>
                        <td>
                            ${name}
                            <input type="hidden" name="cattel_id[]" value="${id}">
                        </td>
                        <td class="text-end text-muted">${purchase}</td>
                        <td>
                            <input type="number" name="price[]" class="form-control sale-price text-end"
                                placeholder="বিক্রয় মূল্য দিন" min="0" step="any">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm remove-cattel">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;

                $('#cattelTableBody').append(row);

                // ekbar add hole dropdown theke disable
                opt.prop('disabled', true);
                $('#cattel_select').val('').trigger('change');

                refreshCattelTable();
            });

            // remove cattel
            $(document).on('click', '.remove-cattel', function() {
                let row = $(this).closest('tr');
                let id = row.data('id');

                $('#cattel_select option[value="' + id + '"]').prop('disabled', false);
                $('#cattel_select').trigger('change.select2');

                row.remove();

                if ($('#cattelTableBody tr').length === 0) {
                    $('#cattelTableBody').append(
                        '<tr class="empty-row"><td colspan="5" class="text-center text-muted">কোনো গবাদি পশু যোগ করা হয়নি</td></tr>'
                    );
                }
                refreshCattelTable();
            });

            // price change
            $(document).on('input', '.sale-price', function() {
                if (num($(this).val()) < 0) $(this).val(0);
                refreshCattelTable();
            });

            // block e, E, +, -
            $(document).on('keydown', 'input[type=number]', function(e) {
                if (['e', 'E', '+', '-'].includes(e.key)) e.preventDefault();
            });

            // mouse wheel e number change na hok
            $(document).on('wheel', 'input[type=number]', function() {
                $(this).trigger('blur');
            });

            function refreshCattelTable() {
                let total = 0;
                let qty = 0;

                $('#cattelTableBody tr').not('.empty-row').each(function(i) {
                    $(this).find('.serial').text(i + 1);
                    total += num($(this).find('.sale-price').val());
                    qty++;
                });

                $('#cattelGrandTotal').text(total.toFixed(2));
                $('#show_total_qty').val(qty);
                $('#show_total_amount').val(total.toFixed(2));
                $('#totalAmount').val(total.toFixed(2));

                calculateSummary();
            }

            // ================= Fund toggle (bank fields) =================
            function toggleBankFields() {
                if ($('#fund_id').val() == BANK_FUND_ID) {
                    $('.bank-field').show();
                } else {
                    $('.bank-field').hide();
                    $('.bank-input').val('');
                }
            }

            $('#fund_id').on('change', toggleBankFields);

            // ================= Advance amount =================
            $('#advance_amount').on('input', function() {
                let total = num($('#totalAmount').val());
                let adv = num($(this).val());

                if (adv < 0) {
                    $(this).val(0);
                } else if (adv > total) {
                    $(this).val(total > 0 ? total : '');
                    alert('অগ্রিম পরিমাণ মোট বিক্রয় মূল্যের চেয়ে বেশি হতে পারবে না');
                }
                calculateSummary();
            });

            // ================= Summary =================
            function calculateSummary() {
                let total = num($('#totalAmount').val());
                let adv = num($('#advance_amount').val());

                // sale price komale advance o adjust hobe
                if (adv > total) {
                    adv = total;
                    $('#advance_amount').val(adv > 0 ? adv : '');
                }

                let due = total - adv;

                $('#show_advance').val(adv.toFixed(2));
                $('#show_due').val(due.toFixed(2));
                $('#dueAmount').val(due.toFixed(2));
            }

            // ================= Submit validation =================
            $('#saleForm').on('submit', function(e) {
                if (!$('#customer_id').val()) {
                    alert('গ্রাহক নির্বাচন করুন');
                    e.preventDefault();
                    return false;
                }

                if ($('#cattelTableBody tr').not('.empty-row').length === 0) {
                    alert('অন্তত একটি গবাদি পশু যোগ করুন');
                    e.preventDefault();
                    return false;
                }

                let invalidPrice = false;
                $('.sale-price').each(function() {
                    if (num($(this).val()) <= 0) invalidPrice = true;
                });
                if (invalidPrice) {
                    alert('প্রতিটি গবাদি পশুর বিক্রয় মূল্য দিন');
                    e.preventDefault();
                    return false;
                }

                let total = num($('#totalAmount').val());
                let adv = num($('#advance_amount').val());

                if (adv > total) {
                    alert('অগ্রিম পরিমাণ মোট বিক্রয় মূল্যের চেয়ে বেশি হতে পারবে না');
                    e.preventDefault();
                    return false;
                }

                if (adv > 0) {
                    // advance dile shudhu fund ar payment date lagbe, bank field gulo optional
                    if (!$('#fund_id').val()) {
                        alert('তহবিল নির্বাচন করুন');
                        e.preventDefault();
                        return false;
                    }
                    if (!$('#payment_date').val()) {
                        alert('পেমেন্টের তারিখ দিন');
                        e.preventDefault();
                        return false;
                    }

                    // bank fund na hole bank field submit hobe na
                    if ($('#fund_id').val() != BANK_FUND_ID) {
                        $('.bank-input').prop('disabled', true);
                    }
                } else {
                    // advance na dile payment field submit hobe na
                    $('.pay-input').prop('disabled', true);
                    $('#advance_amount').prop('disabled', true);
                }
            });

            toggleBankFields();
            calculateSummary();
        });
    </script>
@endpush
