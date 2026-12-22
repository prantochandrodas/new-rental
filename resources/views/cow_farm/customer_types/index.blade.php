@extends('layouts.app')

@section('content')
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #d4edda;">
                    <h5 class="modal-title text-center" id="successModalLabel" style="font-weight: bold; color: #155724;">
                        Success!
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #155724;">
                    {{ session('modal_message') }}
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <button class="btn btn-success pull-right" data-toggle="modal" data-target="#modal-add">
                            <i class="fas fa-plus"></i> যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                ক্রেতা যোগ করুন
                            </h3>
                            <button class="btn btn-success" onclick="window.history.back();">
                                <svg style="width: 20px;" fill="#ffffff" viewBox="0 0 24 24" id="left-arrow"
                                    xmlns="http://www.w3.org/2000/svg" class="icon line">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path id="primary" d="M21,12H3M6,9,3,12l3,3"
                                            style="fill: none; stroke: #ffffff; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.5;">
                                        </path>
                                    </g>
                                </svg>
                                পিছনে
                            </button>
                        </div>

                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <table id="customerTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ক্র/নং</th>
                                    <th>ডিস্ট্রিবিউশন পার্টি টাইপ</th>
                                    <th>নাম</th>
                                    <th>ফোন নম্বর</th>
                                    <th>ঠিকানা </th>
                                    <th>দোকানের নাম</th>
                                    <th>দোকানের ঠিকানা</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- DataTable will populate this dynamically -->
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Add Modal -->
    <div class="modal fade" id="modal-add">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h6 class="modal-title">কাস্টমার যোগ করুন</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('customer_types.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="distribution_party_id" class="form-label">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                            <select name="distribution_party_id" id="distribution_party_id" class="form-control" required>
                                <option value="" selected disabled>একটি নির্বাচন করুন</option>
                                @foreach ($distributionParties as $party)
                                    @if ($party->status == 1)
                                        <!-- Check if active -->
                                        <option value="{{ $party->id }}">{{ $party->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">নাম</label>
                            <input type="text" class="form-control" name="name" placeholder="নাম" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ফোন নম্বর</label>
                            <input type="number" class="form-control" name="number" placeholder="ফোন নম্বর" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ঠিকানা </label>
                            <input type="text" class="form-control" name="address" placeholder="ঠিকানা">
                        </div>
                        <div class="mb-3 daily_milk_amount" style="display: none;">
                            <label class="form-label">দৈনিক ডেলিভারির পরিমাণ</label>
                            <input type="number" class="form-control" id="daily_milk_amount" name="daily_milk_amount"
                                step="0.01">
                        </div>
                        <!-- Shop Name and Address (hidden by default) -->
                        <div class="mb-3 shop-fields" style="display: none;">
                            <label class="form-label">দোকানের নাম</label>
                            <input type="text" class="form-control" name="shop_name" placeholder="দোকানের নাম">
                        </div>
                        <div class="mb-3 shop-fields" style="display: none;">
                            <label class="form-label">দোকানের ঠিকানা</label>
                            <input type="text" class="form-control" name="shop_address" placeholder="দোকানের ঠিকানা">
                        </div>

                        <!-- <div class="mb-3">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <label for="description" class="form-label">Description</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <textarea name="description" id="description" class="form-control" placeholder="Description"></textarea>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div> -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Show Modal -->
    <div class="modal fade" id="modal-show">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title">ক্রেতার বিবরণ</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p><strong>ডিস্ট্রিবিউশন পার্টি টাইপ:</strong> <span id="show_party_type"></span></p>
                    <p><strong>নাম:</strong> <span id="show_name"></span></p>
                    <p><strong>ফোন নম্বর:</strong> <span id="show_number"></span></p>
                    <p><strong>ঠিকানা :</strong> <span id="show_address"></span></p>
                    <p><strong>দোকানের নাম:</strong> <span id="show_shop_name"></span></p>
                    <p><strong>দোকানের ঠিকানা :</strong> <span id="show_shop_address"></span></p>
                    {{-- <p><strong>Description:</strong> <span id="show_description"></span></p> --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="customerEditModal">
        <div class="modal-dialog">
            <div class="modal-content" id="modalShow">



            </div>
        </div>
    </div>
@endsection

@push('style_css')
    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
@endpush

@push('script_js')
    <script>
        $(document).ready(function() {
            $('#customerTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('customer_types.index') }}', // AJAX URL
                    type: 'GET'
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'party_type',
                        name: 'party_type'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'number',
                        name: 'number'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'shop_name',
                        name: 'shop_name'
                    },
                    {
                        data: 'shop_address',
                        name: 'shop_address'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });


        $(document).on('click', '.edit', function() {
            var dataId = $(this).data('id');
            $.ajax({
                url: '/customer_types/' + dataId + '/edit',
                type: 'GET',
                success: function(response) {
                    $('#modalShow').html(response);
                    $('#customerEditModal').modal('show');

                }
            })
        });


        function changeStatus(id, currentStatus) {
            if (confirm('Are you sure you want to change the status?')) {
                fetch(`/customer-types/${id}/status`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            status: !
                                currentStatus // Toggle the status (if currentStatus is true, set it to false, and vice versa)
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Reload the DataTable to reflect the updated status
                            $('#customerTable').DataTable().ajax.reload();

                            // Optionally, update the button text and style
                            let button = $('button[data-id="' + id + '"]');
                            if (data.status) {
                                button.removeClass('btn-danger').addClass('btn-success').text('Active');
                            } else {
                                button.removeClass('btn-success').addClass('btn-danger').text('Inactive');
                            }
                        } else {
                            alert('Failed to update status!');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Something went wrong!');
                    });
            }
        }
    </script>

    <script>
        function showCustomerType(id, party_type, name, number, address, shop_name, shop_address, description) {
            document.getElementById('show_party_type').textContent = party_type;
            document.getElementById('show_name').textContent = name;
            document.getElementById('show_number').textContent = number;
            document.getElementById('show_address').textContent = address;
            document.getElementById('show_shop_name').textContent = shop_name;
            document.getElementById('show_shop_address').textContent = shop_address;
            // document.getElementById('show_description').textContent = description;

            // Open the modal
            $('#modal-show').modal('show');
        }
    </script>

    <!-- Show/hide Shop fields based on selected Party Type -->
    <script>
        $(document).ready(function() {
            $('#distribution_party_id').on('change', function() {
                let selectedPartyType = $("#distribution_party_id").val();

                // Show/hide Shop fields based on selected Party Type
                if (selectedPartyType == 3) {
                    $('.shop-fields').show();
                } else {
                    $('.shop-fields').hide();
                }


                if (selectedPartyType == 6) {
                    $('.daily_milk_amount').show();
                    $('.daily_milk_amount input').prop('required', true)
                } else {
                    $('.daily_milk_amount').hide();
                    $('.daily_milk_amount input').prop('required', false);
                }
            });


        });
    </script>
@endpush
@push('script_js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_message'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });
    </script>
@endpush
