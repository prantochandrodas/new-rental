@extends('layouts.app')

@section('content')
<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        Distribution Parties
                        <button class="btn btn-sm btn-success pull-right" data-toggle="modal" data-target="#modal-add">
                            <i class="fa fa-plus" aria-hidden="true"></i> Add New Party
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
                                <th>Name</th>
                                <th>Daily Milk</th>
                                <th>Status</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($distributionParties as $party)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $party->name }}</td>
                                    <td>{{ $party->dailyMilk->name ?? 'N/A' }}</td>
                                    <td>
                                        <button 
                                            class="btn btn-sm btn-warning" 
                                            id="status-btn-{{ $party->id }}"
                                            onclick="changeStatus('{{ $party->id }}', '{{ $party->status }}')">
                                            {{ $party->status ? 'Active' : 'Inactive' }}
                                        </button>
                                    </td>
                                    <td>{{ $party->description ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info" 
                                                data-toggle="modal" 
                                                data-target="#modal-edit" 
                                                onclick="loadEditBody('{{ $party->id }}', '{{ $party->name }}', '{{ $party->description }}', '{{ $party->dailymilk_id }}')">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>

                                        <!-- <form action="{{ route('distribution_parties.destroy', $party->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form> -->
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No distribution parties found.</td>
                                </tr>
                            @endforelse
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
                <h4 class="modal-title">Add New Party</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('distribution_parties.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="dailymilk_id" class="form-label">Daily Milk</label>
                        <select name="dailymilk_id" id="dailymilk_id" class="form-control" required>
                            <option value="" selected disabled>Select Daily Milk</option>
                            @foreach($dailyMilks as $dailyMilk)
                                <option value="{{ $dailyMilk->id }}">{{ $dailyMilk->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Party name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" placeholder="Description"></textarea>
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
                <h4 class="modal-title">Edit Party</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('distribution_parties.update', ':id') }}" method="POST" id="edit-form">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_dailymilk_id" class="form-label">Daily Milk</label>
                        <select name="dailymilk_id" id="edit_dailymilk_id" class="form-control" required>
                            <option value="" disabled>Select Daily Milk</option>
                            @foreach($dailyMilks as $dailyMilk)
                                <option value="{{ $dailyMilk->id }}">
                                    {{ $dailyMilk->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description"></textarea>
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

<script>
    function loadEditBody(id, name, description, dailymilk_id) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_description').value = description;

        // Set the selected Daily Milk
        const dailyMilkDropdown = document.getElementById('edit_dailymilk_id');
        for (let i = 0; i < dailyMilkDropdown.options.length; i++) {
            if (dailyMilkDropdown.options[i].value == dailymilk_id) {
                dailyMilkDropdown.options[i].selected = true;
                break;
            }
        }

        const formAction = `/distribution_parties/${id}`;
        document.getElementById('edit-form').action = formAction;
    }

    function changeStatus(id, currentStatus) {
        if (confirm('Are you sure you want to change the status?')) {
            fetch(`/distribution_parties/${id}/status`, {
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
                    button.innerHTML = data.status ? 'Active' : 'Inactive';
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
