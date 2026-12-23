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
                        <h3 class="card-title">পশুর বাচ্চা যোগ করুন</h3>
                    </div>

                    <div class="card-body p-3">
                        <form action="{{ route('cattel-child.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- Insemination Info (read-only) --}}
                            <div class="mb-4 p-3 border rounded bg-white">
                                <h6 class="fw-bold mb-3 text-secondary">
                                    হিট ও ইনসেমিনেশন তথ্য
                                </h6>

                                <input type="hidden" name="insemination_id" value="{{ $selected->id }}">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <span class="text-muted">হিট নাম্বার:</span>
                                        <span class="fw-semibold ms-1">{{ $selected->heat->heat_no ?? '-' }}</span>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <span class="text-muted">হিট তারিখ:</span>
                                        <span class="fw-semibold ms-1">
                                            {{ $selected->heat && $selected->heat->date ? \Carbon\Carbon::parse($selected->heat->date)->format('d M Y') : '-' }}
                                        </span>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <span class="text-muted">ইনসেমিনেশন নাম্বার:</span>
                                        <span class="fw-semibold ms-1">{{ $selected->qunick_no }}</span>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <span class="text-muted">বুলের নাম:</span>
                                        <span class="fw-semibold ms-1">{{ $selected->bull_name }}</span>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <span class="text-muted">বীজের নাম:</span>
                                        <span class="fw-semibold ms-1">{{ $seed_name ?: '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                {{-- Hidden fields --}}
                                <input type="hidden" name="heat_id" value="{{ $selected->heat_id }}">
                                <input type="hidden" name="cattel_id" value="{{ $selected->cattel_id }}">

                                <div class="col-md-6 mb-3">
                                    <label for="code" class="form-label fw-bold text-dark">পশুর কোড: <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="code" name="code"
                                        value="{{ $cattel_code }}" placeholder="পশুর কোড" readonly>
                                    @error('code')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="child_no" class="form-label fw-bold text-dark">বাচ্চা নম্বর: </label>
                                    <select name="child_no" id="child_no" class="form-control">
                                        <option value="">Select One</option>
                                        @for ($i = 1; $i <= 20; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                    @error('child_no')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label fw-bold text-dark">পশুর লিঙ্গ/প্রকারভেদ:
                                        <span class="text-danger">*</span></label>
                                    <select name="category_id" id="category_id" class="form-control">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($categories as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="details" class="form-label fw-bold text-dark">পশুর বিবরণ: </label>
                                    <textarea name="details" id="details" placeholder="পশুর বিবরণ" cols="10" rows="2" class="form-control"></textarea>
                                    @error('details')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="birth_date" class="form-label fw-bold text-dark">জন্ম তারিখ: </label>
                                    <input type="date" class="form-control" id="birth_date" name="birth_date"
                                        placeholder="জন্ম তারিখ">
                                    @error('birth_date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="weight" class="form-label fw-bold text-dark">
                                        ওজন
                                        <span class="badge bg-secondary ms-1">kg</span>
                                        : <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control" id="weight" name="weight"
                                        placeholder="ওজন">
                                    @error('weight')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">ছবি <small class="text-muted">(সর্বোচ্চ 2MB)</small></label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control-file">
                <div class="invalid-feedback"></div>
            </div>
                                @error('image')
                                    <div class="col-12 text-danger">{{ $message }}</div>
                                @enderror

                                <div class="col-md-6 mb-3">
                                    <label for="color" class="form-label fw-bold text-dark">
                                        পশুর রং
                                        : <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="color" name="color"
                                        placeholder="পশুর রং">
                                    @error('color')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label fw-bold text-dark">মূল্য: <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="price" name="price"
                                        placeholder="মূল্য">
                                    @error('price')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- ===== Fund (dynamic) ===== --}}
                                {{-- <div class="col-md-6 mb-3">
                                    <label for="fund_id" class="form-label fw-bold text-dark">তহবিল <span
                                            class="text-danger">*</span></label>
                                    <select name="fund_id" id="fund_id" class="form-control"
                                        onchange="checkPaymentType();">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        @foreach ($fund_data as $v_fund)
                                            <option value="{{ $v_fund->id }}">{{ $v_fund->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('fund_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="payment_type" class="form-label fw-bold text-dark">পেমেন্টের
                                        ধরন</label>
                                    <select name="payment_type" id="payment_type" class="form-control">
                                        <option value="">একটি নির্বাচন করুন</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Others">Others</option>
                                    </select>
                                    @error('payment_type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div> --}}

                                {{-- ===== Bank fields (fund_id == 1) ===== --}}
                                {{-- <div class="col-md-6 mb-3 bank">
                                    <label for="bank_name" class="form-label fw-bold text-dark">ব্যাংকের নাম</label>
                                    <input type="text" name="bank_name" id="bank_name" class="form-control"
                                        placeholder="Bank Name">
                                </div>

                                <div class="col-md-6 mb-3 bank">
                                    <label for="account_no" class="form-label fw-bold text-dark">ব্যাংক অ্যাকাউন্ট
                                        নম্বর</label>
                                    <input type="text" name="account_no" id="account_no" class="form-control"
                                        placeholder="Account No">
                                </div> --}}

                                {{-- ===== Cheque fields ===== --}}
                                {{-- <div class="col-md-6 mb-3 cheque">
                                    <label for="cheque_no" class="form-label fw-bold text-dark">চেক নম্বর</label>
                                    <input type="text" name="cheque_no" id="cheque_no" class="form-control">
                                </div>

                                <div class="col-md-6 mb-3 cheque">
                                    <label for="cheque_issue_date" class="form-label fw-bold text-dark">চেক ইস্যুর
                                        তারিখ</label>
                                    <input type="date" name="cheque_issue_date" id="cheque_issue_date"
                                        class="form-control">
                                </div> --}}
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-success">
                                    সংরক্ষণ করুন
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const Toast = Swal.mixin({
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

    {{-- Fund / Payment type toggle --}}
    <script>
        $(document).ready(function() {
            $('.bank').hide();
            $('.cheque').hide();
            $('#payment_type').on('change', toggleCheque);
        });

        function toggleCheque() {
            if ($('#fund_id').val() == 1 && $('#payment_type').val() === 'Cheque') {
                $('.cheque').show();
            } else {
                $('.cheque').hide();
            }
        }

        function checkPaymentType() {
            const fundId = $('#fund_id').val();

            if (fundId == 1) {
                $('.bank').show();
                $('#payment_type').val('Cheque'); // Bank hole auto Cheque
            } else {
                $('.bank').hide();
                if (fundId == 2) {
                    $('#payment_type').val('Cash'); // Cash hole auto Cash
                }
            }
            toggleCheque();
        }
    </script>
@endsection
