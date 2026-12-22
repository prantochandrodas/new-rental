@extends('layouts.app')

@section('content')
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        Customer Types
                        <!-- Add New Customer Type Button -->
                        <button 
                            class="btn btn-sm btn-success pull-right" 
                            data-toggle="modal" 
                            data-target="#modal-add">
                            <i class="fas fa-plus"></i> Add New Customer Type
                        </button>

                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-info text-center">
                                <th>#</th>
                                <th>Party Type</th>
                                <th>Name</th>
                                <th>Number</th>
                                <th>Address</th>
                                <th>Shop Name</th>
                                <th>Shop Address</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customerTypes as $customerType)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $customerType->distributionParty->name }}</td>
                                    <td>{{ $customerType->name }}</td>
                                    <td>{{ $customerType->number }}</td>
                                    <td>{{ $customerType->address }}</td>
                                    <td>{{ $customerType->shop_name }}</td>
                                    <td>{{ $customerType->shop_address }}</td>
                                    <!-- <td>
                                        <button 
                                            class="btn btn-sm {{ $customerType->status ? 'btn-success' : 'btn-danger' }}" 
                                            id="status-btn-{{ $customerType->id }}"
                                            onclick="changeStatus('{{ $customerType->id }}', '{{ $customerType->status }}')">
                                            {{ $customerType->status ? 'Active' : 'Inactive' }}
                                        </button>
                                    </td> -->

                                    <td>
                                        <button 
                                            class="btn btn-sm {{ $customerType->status ? 'btn-success' : 'btn-danger' }}" 
                                            id="status-btn-{{ $customerType->id }}"
                                            onclick="changeStatus('{{ $customerType->id }}', '{{ $customerType->status }}')">
                                            {{ $customerType->status ? 'Active' : 'Inactive' }}
                                        </button>
                                    </td>


                                    <td class="text-center">
                                        <!-- Edit Button -->
                                        <button 
                                            class="btn btn-sm btn-info" 
                                            data-toggle="modal" 
                                            data-target="#modal-edit" 
                                            onclick="loadEditData(
                                                '{{ $customerType->id }}', 
                                                '{{ $customerType->distribution_party_id }}', 
                                                '{{ $customerType->name }}', 
                                                '{{ $customerType->number }}', 
                                                '{{ $customerType->address }}', 
                                                '{{ $customerType->shop_name }}', 
                                                '{{ $customerType->shop_address }}', 
                                                '{{ $customerType->description }}'
                                            )">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>

                                        <!-- Show Button -->
                                        <button 
                                            class="btn btn-sm btn-primary" 
                                            data-toggle="modal" 
                                            data-target="#modal-show" 
                                            onclick="loadShowData(
                                                '{{ $customerType->distributionParty->name }}',
                                                '{{ $customerType->name }}', 
                                                '{{ $customerType->number }}', 
                                                '{{ $customerType->address }}', 
                                                '{{ $customerType->shop_name }}', 
                                                '{{ $customerType->shop_address }}', 
                                                '{{ $customerType->description }}', 
                                                '{{ $customerType->status }}'
                                            )">
                                            <i class="fas fa-eye"></i> View
                                        </button>

                                        <!-- Delete Button -->
                                        <form action="{{ route('customer_types.destroy', $customerType->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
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
                <h4 class="modal-title">Add Customer Type</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('customer_types.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="distribution_party_id" class="form-label">Party Type</label>
                        <select name="distribution_party_id" id="distribution_party_id" class="form-control" required>
                            <option value="" selected disabled>Select Party Type</option>
                            @foreach($distributionParties as $party)
                                @if($party->status == 1) <!-- Check if active -->
                                    <option value="{{ $party->id }}">{{ $party->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Customer name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Number</label>
                        <input type="text" class="form-control" name="number" placeholder="Phone number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" name="address" placeholder="Customer address">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shop Name</label>
                        <input type="text" class="form-control" name="shop_name" placeholder="Shop name" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shop Address</label>
                        <input type="text" class="form-control" name="shop_address" placeholder="Shop address" >
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" placeholder="Description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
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
                <h4 class="modal-title">Edit Customer Type</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('customer_types.update', ':id') }}" method="POST" id="edit-form">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_distribution_party_id" class="form-label">Party Type</label>
                        <select name="distribution_party_id" id="edit_distribution_party_id" class="form-control" required>
                            <option value="" disabled>Select Party Type</option>
                            @foreach($distributionParties as $party)
                                @if($party->status == 1) <!-- Only show active Party Types -->
                                    <option value="{{ $party->id }}" {{ old('distribution_party_id', $customerType->distribution_party_id ?? '') == $party->id ? 'selected' : '' }}>
                                        {{ $party->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Number</label>
                        <input type="text" class="form-control" id="edit_number" name="number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" id="edit_address" name="address" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shop Name</label>
                        <input type="text" class="form-control" id="edit_shop_name" name="shop_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shop Address</label>
                        <input type="text" class="form-control" id="edit_shop_address" name="shop_address" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="edit_description" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Show Modal -->
<div class="modal fade" id="modal-show">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h4 class="modal-title">Customer Type Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Party Type:</strong> <span id="show_party_type"></span></p>
                <p><strong>Name:</strong> <span id="show_name"></span></p>
                <p><strong>Number:</strong> <span id="show_number"></span></p>
                <p><strong>Address:</strong> <span id="show_address"></span></p>
                <p><strong>Shop Name:</strong> <span id="show_shop_name"></span></p>
                <p><strong>Shop Address:</strong> <span id="show_shop_address"></span></p>
                <p><strong>Description:</strong> <span id="show_description"></span></p>
                <p><strong>Status:</strong> <span id="show_status"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>

    function loadEditData(id, party_type, name, number, address, shop_name, shop_address, description) { 
        // Set form action with the customer type ID
        const formAction = "{{ route('customer_types.update', ':id') }}".replace(':id', id);
        document.getElementById('edit-form').action = formAction;

        // Set input fields with data
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_number').value = number;
        document.getElementById('edit_address').value = address;
        document.getElementById('edit_shop_name').value = shop_name;
        document.getElementById('edit_shop_address').value = shop_address;
        document.getElementById('edit_description').value = description;

        // Set the selected option for the dropdown based on party_type
        const distributionPartyDropdown = document.getElementById('edit_distribution_party_id');
        for (let i = 0; i < distributionPartyDropdown.options.length; i++) {
            if (distributionPartyDropdown.options[i].value == party_type) {
                distributionPartyDropdown.options[i].selected = true;
                break;
            }
        }

        // Optional: If you are using a checkbox for status
        document.getElementById('edit_status').checked = status === "1"; // Adjust this based on how status is handled
    }



    // Function to load customer type details in Show Modal
    function loadShowData(party_type, name, number, address, shop_name, shop_address, description, status) {
        document.getElementById('show_party_type').textContent = party_type;
        document.getElementById('show_name').textContent = name;
        document.getElementById('show_number').textContent = number;
        document.getElementById('show_address').textContent = address;
        document.getElementById('show_shop_name').textContent = shop_name;
        document.getElementById('show_shop_address').textContent = shop_address;
        document.getElementById('show_description').textContent = description;
        document.getElementById('show_status').textContent = status === "1" ? "Active" : "Inactive";
    }

    function changeStatus(id, currentStatus) {
        if (confirm('Are you sure you want to change the status?')) {
            fetch(`/customer_types/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const button = document.getElementById(`status-btn-${id}`);
                    if (data.status) {
                        button.innerHTML = 'Active';
                        button.classList.remove('btn-danger');
                        button.classList.add('btn-success');
                    } else {
                        button.innerHTML = 'Inactive';
                        button.classList.remove('btn-success');
                        button.classList.add('btn-danger');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Something went wrong!');
            });
        }
    }


</script>


@endsection
