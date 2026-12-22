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

    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header justify-content-center" style="background-color: #f8d7da;">
                    <h5 class="modal-title text-center" id="errorModalLabel" style="font-weight: bold; color: #721c24;">
                        Error!
                    </h5>
                </div>
                <div class="modal-body text-center" style="font-size: 1.2rem; font-weight: bold; color: #721c24;">
                    {{ session('modal_error_message') }}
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
                        <button class="btn  btn-success pull-right" data-toggle="modal" data-target="#modal-add">
                            <i class="fa fa-plus" aria-hidden="true"></i> তথ্য যোগ করুন
                        </button>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                দুধ উৎপাদনের তথ্য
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
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="milkEntriesTable">
                                <thead>
                                    <tr class="bg-info text-center">
                                        <th>ক্র/নং</th>
                                        <th>উৎপাদনের সময়সূচী</th>
                                        <th>তারিখ</th>
                                        <th>লিটার</th>
                                        <th>স্ট্যাটাস</th>
                                        <th>অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <!-- DataTable will populate this dynamically -->
                                </tbody>
                            </table>
                        </div>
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
                    <h6 class="modal-title">দুধ উৎপাদনের তথ্য যোগ করুন</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('milk-production-entries.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        {{-- <div class="mb-3">
                            <label for="dailymilk_id" class="form-label">উৎপাদনের সময়সূচী</label>
                            <select name="dailymilk_id" id="dailymilk_id" class="form-control" required>
                                <option value="" selected disabled>একটি নির্বাচন করুন</option>
                                @foreach ($dailyMilks as $dailyMilk)
                                    <option value="{{ $dailyMilk->id }}">{{ $dailyMilk->name }}</option>
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="mb-3">
                            <label class="form-label">তারিখ</label>
                            @php
                                $today = date('Y-m-d');
                            @endphp
                            <input type="date" class="form-control" value="{{ $today }}" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">সকালের উৎপাদন</label>
                            <input type="number" class="form-control" name="morning_liter" step="0.1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">দুপুরের উৎপাদন</label>
                            <input type="number" class="form-control" name="afternoon_liter" step="0.1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">রাতের উৎপাদন</label>
                            <input type="number" class="form-control" name="night_liter" step="0.1">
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
                    <h4 class="modal-title">দুধ উৎপাদনের তথ্য</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST" id="edit-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_dailymilk_id" class="form-label">উৎপাদনের সময়সূচী</label>
                            <select name="dailymilk_id" id="edit_dailymilk_id" class="form-control" required>
                                <option value="" disabled>একটি নির্বাচন করুন</option>
                                @foreach ($dailyMilks as $dailyMilk)
                                    <option value="{{ $dailyMilk->id }}">{{ $dailyMilk->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">তারিখ</label>
                            <input type="date" class="form-control" id="edit_date" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">লিটার</label>
                            <input type="number" class="form-control" id="edit_liter" name="liter" step="0.1"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>






    <script>
        $(document).ready(function() {
            $('#milkEntriesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('milk-production-entries.index') }}', // Set the AJAX URL to the index route
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    }, // Index column
                    {
                        data: 'dailyMilk',
                        name: 'dailyMilk'
                    }, // Daily Milk Name
                    {
                        data: 'date',
                        name: 'date'
                    }, // Milk Entry Date
                    {
                        data: 'liter',
                        name: 'liter'
                    }, // Liters of milk
                    {
                        data: 'status',
                        name: 'status'
                    }, // Status column
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    } // Actions (Edit/Delete)
                ]
            });
        });





        function loadEditBody(id, name, date, liter) {
            // Set the modal fields with the respective values
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_date').value = date;
            document.getElementById('edit_liter').value = liter;

            // Select the correct dailyMilk option
            const dailyMilkDropdown = document.getElementById('edit_dailymilk_id');
            for (let i = 0; i < dailyMilkDropdown.options.length; i++) {
                if (dailyMilkDropdown.options[i].text === name) {
                    dailyMilkDropdown.options[i].selected = true;
                    break;
                }
            }
            // Update the form action URL dynamically
            const formAction = `/milk-production-entries/${id}`;
            document.getElementById('edit-form').action = formAction;

            // Open the modal (Bootstrap 5)
            var modal = new bootstrap.Modal(document.getElementById('modal-edit'));
            modal.show();
        }


        function changeStatus(id, currentStatus) {
            if (confirm('Are you sure you want to change the status?')) {
                fetch(`/milk-production-entries/${id}/status`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            $('#milkEntriesTable').DataTable().ajax.reload(); // Reload the DataTable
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('modal_error_message'))
                var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                errorModal.show();
            @endif
        });
    </script>
@endpush
