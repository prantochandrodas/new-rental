@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            রাখালের তালিকা
                            <button class="btn btn-sm btn-success pull-right" data-toggle="modal" data-target="#modal-add">
                                <i class="fa fa-plus" aria-hidden="true"></i> রাখাল যোগ করুন
                            </button>
                        </h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="bg-info text-center">
                                    <th>ক্র/নং</th>
                                    <th>নাম</th>
                                    <th>বেতন</th>
                                    <th>কাজ শুরুর তারিখ</th>
                                    <th>বিবরণ</th>
                                    <th>ডকুমেন্ট</th>
                                    {{-- <th>অবস্থা</th> --}}
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cattleman_data as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ number_format($item->salary, 2) }}</td>
                                        <td>{{ $item->work_start_date->format('d-m-Y') }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($item->description, 50) }}</td>
                                        <td class="text-center">
                                            @if ($item->document)
                                                @php
                                                    $docUrl = asset('upload_documents/cattleman/' . $item->document);
                                                    $isPdf =
                                                        strtolower(pathinfo($item->document, PATHINFO_EXTENSION)) ===
                                                        'pdf';
                                                @endphp
                                                @if ($isPdf)
                                                    <a href="{{ $docUrl }}" target="_blank"
                                                        class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-file-pdf"></i> পিডিএফ দেখুন
                                                    </a>
                                                @else
                                                    <a href="{{ $docUrl }}" target="_blank">
                                                        <img src="{{ $docUrl }}" width="80px" alt="document">
                                                    </a>
                                                @endif
                                            @else
                                                <span class="text-muted">কোনো ফাইল নেই</span>
                                            @endif
                                        </td>
                                        {{-- <td>
                                            @if ($item->status == '1')
                                                <a href="{{ route('change-cattleman-status', ['0', $item->id]) }}"
                                                    class="text-success text-bold">Active</a>
                                            @else
                                                <a href="{{ route('change-cattleman-status', ['1', $item->id]) }}"
                                                    class="text-danger text-bold">Inactive</a>
                                            @endif
                                        </td> --}}
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-info btn-edit" data-toggle="modal"
                                                data-target="#modal-edit" data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}" data-salary="{{ $item->salary }}"
                                                data-date="{{ $item->work_start_date->format('Y-m-d') }}"
                                                data-description="{{ $item->description }}">
                                                <i class="fas fa-edit"></i> এডিট
                                            </button>

                                            <form action="{{ route('delete-cattleman', $item->id) }}" method="post"
                                                class="d-inline"
                                                onsubmit="return confirm('আপনি কি নিশ্চিত যে এই রাখালকে মুছে ফেলতে চান?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> মুছুন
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title">রাখাল যোগ করুন</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save-cattleman') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">নাম</label>
                                <input type="text" class="form-control" name="name" placeholder="রাখালের নাম"
                                    required>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">বেতন</label>
                                <input type="number" step="0.01" min="0" class="form-control" name="salary"
                                    placeholder="বেতন" required>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">কাজ শুরুর তারিখ</label>
                                <input type="date" class="form-control" name="work_start_date" required>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">বিবরণ</label>
                                <textarea class="form-control" name="description" rows="3" placeholder="বিবরণ"></textarea>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">ডকুমেন্ট (পিডিএফ / ছবি, সর্বোচ্চ ৫ এমবি)</label>
                                <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title">রাখালের তথ্য আপডেট</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('update-cattleman') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">নাম</label>
                                <input type="text" id="edit_name" class="form-control" name="name" required>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">বেতন</label>
                                <input type="number" step="0.01" min="0" id="edit_salary"
                                    class="form-control" name="salary" required>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">কাজ শুরুর তারিখ</label>
                                <input type="date" id="edit_date" class="form-control" name="work_start_date"
                                    required>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">বিবরণ</label>
                                <textarea id="edit_description" class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">ডকুমেন্ট (নতুন ফাইল দিলে পুরনোটি বদলে যাবে)</label>
                                <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).on('click', '.btn-edit', function() {
            var b = $(this);
            $('#edit_id').val(b.data('id'));
            $('#edit_name').val(b.data('name'));
            $('#edit_salary').val(b.data('salary'));
            $('#edit_date').val(b.data('date'));
            $('#edit_description').val(b.data('description'));
        });
    </script>
@endsection
