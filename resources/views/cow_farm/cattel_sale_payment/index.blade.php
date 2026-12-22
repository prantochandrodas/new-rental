@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">গবাদি পশু বিক্রয় পেমেন্ট লিস্ট</h3>
                            <button class="btn btn-success" onclick="window.history.back();">পিছনে</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="paymentTable">
                                <thead>
                                    <tr class="bg-info text-center">
                                        <th>ক্র/নং</th>
                                        <th>রিসিপ্ট নং</th>
                                        <th>কাস্টমার</th>
                                        {{-- <th>বিক্রয় নম্বর</th> --}}
                                        {{-- <th>ধরন</th> --}}
                                        <th>পেমেন্টের তারিখ</th>
                                        <th>পেমেন্টের পরিমাণ</th>
                                        <th>সংযুক্তি</th>
                                        <th>অ্যাকশান</th>
                                        <th>স্ট্যাটাস</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="dataShowModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalShow"
                style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;"></div>
        </div>
    </div>
@endsection

@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#paymentTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('cattel.sale.payment.getdata') }}',
                order: [],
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
                        data: 'receipt_no',
                        name: 'receipt_no'
                    },
                    {
                        data: 'customer_name',
                        name: 'customer_name',
                        orderable: false,
                        searchable: false
                    },
                    // {
                    //     data: 'sale_nos',
                    //     name: 'sale_nos',
                    //     orderable: false,
                    //     searchable: false
                    // },
                    // {
                    //     data: 'type_label',
                    //     name: 'is_advance',
                    //     orderable: false,
                    //     searchable: false
                    // },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'attachment',
                        name: 'attachment',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status_label',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // View button / Pending click -> modal
            $(document).on('click', '.show-payment', function() {
                var dataId = $(this).data('id');
                $.ajax({
                    url: '{{ url('cattel-sale-payment/details') }}/' + dataId,
                    type: 'GET',
                    success: function(response) {
                        $('#modalShow').html(response);
                        $('#dataShowModal').modal('show');
                    }
                });
            });

            // Approve / Reject
            $(document).on('click', '.payment-action', function() {
                var id = $(this).data('id');
                var status = $(this).data('status');
                var isApprove = status == 1;

                Swal.fire({
                    title: isApprove ? 'পেমেন্ট অনুমোদন করবেন?' : 'পেমেন্ট বাতিল করবেন?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: isApprove ? '#28a745' : '#dc3545',
                    confirmButtonText: isApprove ? 'অনুমোদন' : 'বাতিল',
                    cancelButtonText: 'ফিরে যান'
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: '{{ url('cattel-sale-payment') }}/' + id + '/status',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: status
                        },
                        success: function(res) {
                            $('#dataShowModal').modal('hide');
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: res.message,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000,
                                timerProgressBar: true
                            });
                        },
                        error: function(xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.message) ?
                                xhr.responseJSON.message : 'Something went wrong!';
                            Swal.fire({
                                icon: 'error',
                                title: msg
                            });
                        }
                    });
                });
            });
        });
    </script>
@endpush
