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
                            <i class="fa fa-plus" aria-hidden="true"></i> যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                পণ্য তালিকা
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
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="bg-info text-center">
                                    <th>ক্র/নং</th>
                                    <th>নাম</th>
                                    <th>পণ্যের আইডি</th>
                                    <th>ইউনিট</th>
                                    <th>মূল্য(প্রতি ইউনিট)</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @foreach ($productItems as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->product_sku }}</td>
                                        <td>{{ $item->Productunit->name ?? '' }}</td>
                                        <td>{{ $item->price }}</td>
                                        <td>
                                            <button class="btn btn-sm {{ $item->status ? 'btn-success' : 'btn-danger' }}"
                                                id="status-btn-{{ $item->id }}"
                                                onclick="changeStatus('{{ $item->id }}', '{{ $item->status }}')">
                                                {{ $item->status ? 'Active' : 'Inactive' }}
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-info" data-toggle="modal"
                                                data-target="#modal-edit"
                                                onclick="loadEditBody('{{ $item->id }}', '{{ $item->name }}', '{{ $item->product_sku }}', '{{ $item->price }}','{{ $item->status }}','{{ $item->unit }}','{{ $item->unit_id }}')">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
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
                    <h4 class="modal-title">পণ্যের তথ্য</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('product-items.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ইউনিট</label>
                            <select name="unit" id="unit" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($units as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">নাম</label>
                            <input type="text" class="form-control" name="name" placeholder="পণ্যের নাম" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">পণ্যের আইডি</label>
                            <input type="text" class="form-control" name="product_sku" placeholder="পণ্যের আইডি"
                                value="{{ $code }}" readonly>
                        </div>
                        {{-- <div class="form-group">
                            <label for="unit">ইউনিট</label>
                            <input type="text" name="unit" class="form-control" id="edit_unit" required>
                        </div> --}}
                        <div class="mb-3">
                            <label class="form-label">মূল্য</label>
                            <input type="text" class="form-control" name="price" placeholder="মূল্য" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">স্ট্যাটাস</label>
                            <select class="form-control" name="status" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title">পণ্যের তথ্য</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('product-items.update', ':id') }}" method="POST" id="edit-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">ইউনিট</label>
                            <select name="edit_unit_id" id="edit_unit_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($units as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">নাম</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">পণ্যের আইডি</label>
                            <input type="text" class="form-control" id="edit_product_sku" name="product_sku">
                        </div>
                        {{-- <div class="form-group">
                            <label for="unit">ইউনিট</label>
                            <input type="text" name="unit" class="form-control" id="edit_unit" required>
                        </div> --}}
                        <div class="mb-3">
                            <label class="form-label">মূল্য</label>
                            <input type="text" class="form-control" id="edit_price" name="price">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">স্ট্যাটাস</label>
                            <select class="form-control" id="edit_status" name="status" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function loadEditBody(id, name, product_sku, price, status, unit, unit_id) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_product_sku').value = product_sku;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_status').value = status;
            // document.getElementById('edit_unit').value = unit;
            document.getElementById('edit_unit_id').value = unit_id;
            const formAction = `/product-items/${id}`;
            document.getElementById('edit-form').action = formAction;
        }

        // function changeStatus(id, currentStatus) {
        //     if (confirm('Are you sure you want to change the status?')) {
        //         fetch(`/product-items/${id}/status`, {
        //             method: 'PATCH',
        //             headers: {
        //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        //                 'Accept': 'application/json',
        //             },
        //         })
        //         .then(response => response.json())
        //         .then(data => {
        //             if (data.success) {
        //                 const button = document.getElementById(`status-btn-${id}`);
        //                 if (data.status) {
        //                     button.innerHTML = 'Active';
        //                     button.classList.remove('btn-danger');
        //                     button.classList.add('btn-success');
        //                 } else {
        //                     button.innerHTML = 'Inactive';
        //                     button.classList.remove('btn-success');
        //                     button.classList.add('btn-danger');
        //                 }
        //             }
        //         })
        //         .catch(error => {
        //             console.error('Error:', error);
        //             alert('Something went wrong!');
        //         });
        //     }
        // }
    </script>
@endsection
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
