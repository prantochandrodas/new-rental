@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">গবাদি পশু বিক্রয় লিস্ট</h3>
                            <div>
                                <a href="{{ route('cattel-sale.payment') }}" class="btn btn-success">বিক্রয় পেমেন্ট গ্রহণ</a>
                                <button class="btn btn-success" onclick="window.history.back();">পিছনে</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="saleTable">
                                <thead>
                                    <tr class="bg-info text-center">
                                        <th>ক্র/নং</th>
                                        <th>ইনভয়েস নং</th>
                                        <th>তারিখ</th>
                                        <th>অগ্রিম রিসিট</th>
                                        <th>মোট মূল্য</th>
                                        <th>পরিশোধিত</th>
                                        <th>বাকি</th>
                                        <th>পেমেন্ট স্ট্যাটাস</th>
                                        <th>স্ট্যাটাস</th>
                                        <th>অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center"></tbody>
                                <tfoot>
                                    <tr class="bg-light">
                                        <th colspan="4" class="text-right">এই পেজের মোট</th>
                                        <th id="page-total-amount" class="text-center">0.00</th>
                                        <th id="page-paid-amount" class="text-center">0.00</th>
                                        <th id="page-due-amount" class="text-center">0.00</th>
                                        <th colspan="3"></th>
                                    </tr>
                                    <tr class="bg-light">
                                        <th colspan="4" class="text-right">সব পেজের মোট</th>
                                        <th id="all-total-amount" class="text-center">0.00</th>
                                        <th id="all-paid-amount" class="text-center">0.00</th>
                                        <th id="all-due-amount" class="text-center">0.00</th>
                                        <th colspan="3"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script_js')
    <script>
        $(document).ready(function() {

            let table = $('#saleTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('cattel-sale.getdata') }}',
                columns: [{
                        data: null,
                        name: 'serial_number',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'qunick_no',
                        name: 'qunick_no'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'advance_receipt',
                        name: 'advance_receipt',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'paid_amount',
                        name: 'paid_amount'
                    },
                    {
                        data: 'due_amount',
                        name: 'due_amount'
                    },
                    {
                        data: 'payment_status',
                        name: 'payment_status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],

                // ---------- Footer total (current page + all pages) ----------
                footerCallback: function() {
                    const api = this.api();
                    const fmt = n => Number(n || 0).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                    const num = v => parseFloat(String(v).replace(/[^0-9.\-]/g, '')) || 0;

                    // current page total (column index: 4 = total, 5 = paid, 6 = due)
                    const pageSum = idx => api.column(idx, {
                            page: 'current'
                        }).data()
                        .reduce((a, b) => a + num(b), 0);

                    $('#page-total-amount').text(fmt(pageSum(4)));
                    $('#page-paid-amount').text(fmt(pageSum(5)));
                    $('#page-due-amount').text(fmt(pageSum(6)));

                    // all pages total (server theke ashe)
                    const totals = (api.ajax.json() || {}).totals || {};
                    $('#all-total-amount').text(fmt(totals.total_amount));
                    $('#all-paid-amount').text(fmt(totals.paid_amount));
                    $('#all-due-amount').text(fmt(totals.due_amount));
                }
            });

            // ---------- Confirm sale ----------
            $(document).on('click', '.confirm-sale', function() {
                let id = $(this).data('id');

                Swal.fire({
                    title: 'বিক্রয় কনফার্ম করবেন?',
                    text: 'গবাদি পশু বিক্রিত হিসেবে চিহ্নিত হবে এবং অগ্রিম পেমেন্ট অনুমোদিত হবে।',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'হ্যাঁ, কনফার্ম',
                    cancelButtonText: 'না'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.post('/cattel-sale/confirm/' + id, {
                            _token: '{{ csrf_token() }}'
                        })
                        .done(function(res) {
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: res.message,
                                timer: 1800,
                                showConfirmButton: false
                            });
                        })
                        .fail(function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'ত্রুটি',
                                text: xhr.responseJSON?.message || 'কিছু ভুল হয়েছে'
                            });
                        });
                });
            });

            // ---------- Reject sale (reason soho) ----------
            $(document).on('click', '.reject-sale', function() {
                let id = $(this).data('id');

                Swal.fire({
                    title: 'বিক্রয় বাতিল করবেন?',
                    input: 'textarea',
                    inputLabel: 'বাতিলের কারণ',
                    inputPlaceholder: 'কারণ লিখুন...',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'হ্যাঁ, বাতিল',
                    cancelButtonText: 'না',
                    inputValidator: (value) => {
                        if (!value || !value.trim()) return 'বাতিলের কারণ দিন';
                    }
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.post('/cattel-sale/reject/' + id, {
                            _token: '{{ csrf_token() }}',
                            reason: result.value
                        })
                        .done(function(res) {
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: res.message,
                                timer: 1800,
                                showConfirmButton: false
                            });
                        })
                        .fail(function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'ত্রুটি',
                                text: xhr.responseJSON?.message || 'কিছু ভুল হয়েছে'
                            });
                        });
                });
            });
        });
    </script>

    @if (request()->has('added-successfully'))
        <script>
            $(document).ready(function() {
                Swal.fire({
                    icon: 'success',
                    title: "{{ request('added-successfully') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    background: '#28a745',
                    color: '#fff'
                });

                const url = new URL(window.location.href);
                url.searchParams.delete('added-successfully');
                window.history.replaceState(null, '', url);
            });
        </script>
    @endif
@endpush
