@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            প্রকল্প
                            <button class="btn btn-sm btn-success pull-right" data-toggle="modal" data-target="#modal-add">
                                <i class="fa fa-plus" aria-hidden="true"></i> প্রকল্প যোগ করুন
                            </button>
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 text-right">
                                <a href="{{ url('project-print') }}" target="_blank" class="btn btn-warning float-end m-2">
                                    <i class="fa fa-print" aria-hidden="true"></i> প্রিন্ট
                                </a>
                                <a href="{{ url('project-pdf') }}" target="_blank" class="btn  btn-danger float-end m-2">
                                    <i class="fas fa-file-pdf" aria-hidden="true"></i> পিডিএফ
                                </a>
                            </div>
                        </div>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="bg-info text-center">
                                    <th>ক্র/নং</th>
                                    <th>কোম্পানি</th>
                                    <th>নাম</th>
                                    <th>অবস্থান</th>
                                    <th>বর্ণনা</th>
                                    <th>কর্তৃপক্ষ</th>
                                    <th>শুরুর তারিখ</th>
                                    <th>শেষ তারিখ</th>
                                    <th>প্রকল্পের পরিমাণ</th>
                                    <th>আনুমানিক খরচ</th>
                                    <th>আনুমানিক লাভ</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($project_data as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->company->name }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->location }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td>{{ $item->authority }}</td>
                                        <td>{{ $item->start_date ? date('d/m/Y', strtotime($item->start_date)) : '' }}</td>
                                        <td>{{ $item->end_date ? date('d/m/Y', strtotime($item->end_date)) : '' }}</td>
                                        <td>{{ $item->project_amount }}</td>
                                        <td>{{ $item->estimated_cost }}</td>
                                        <td>{{ $item->estimated_profit }}</td>
                                        <td>
                                            @if ($item->status == '1')
                                                <span class="btn btn-block btn-outline-info">Not Started</span>
                                            @elseif ($item->status == '2')
                                                <span class="btn btn-block btn-outline-primary">In Progress</span>
                                            @elseif ($item->status == '3')
                                                <span class="btn btn-block btn-outline-warning">On Hold</span>
                                            @elseif ($item->status == '4')
                                                <span class="btn btn-block btn-outline-danger">Canceled</span>
                                            @elseif ($item->status == '5')
                                                <span class="btn btn-block btn-outline-success">Completed</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a data-toggle="modal" data-target=".update-modal-{{ $item->id }}"
                                                style="padding:2px; color:white" class="btn btn-xs btn-info  mr-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row pt-3">
                            <div class="col-lg-12">
                                @if ($project_data instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                    {{ $project_data->links() }}
                                @endif
                            </div>
                        </div>
                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title">প্রকল্প যোগ করুন</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('save-project') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">নাম<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" name="name"
                                        placeholder="আপনার প্রকল্পের নাম" required>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">লোকেশান<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" required name="location"
                                        placeholder="আপনার অবস্থান">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">বর্ণনা</label>
                                    <input type="text" class="form-control" name="description"
                                        placeholder="আপনার বর্ণনা">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">কর্তৃপক্ষ<i class="text-danger">*</i></label>
                                    <input type="text" class="form-control" required name="authority"
                                        placeholder="আপনার কর্তৃত্ব">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">শুরুর তারিখ</label>
                                    <input type="date" class="form-control" name="start_date"
                                        placeholder="আপনার শুরুর তারিখ">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">শেষ তারিখ</label>
                                    <input type="date" class="form-control" name="end_date"
                                        placeholder="আপনার শেষ তারিখ">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">প্রকল্পের পরিমাণ</label>
                                    <input type="text" class="form-control" name="project_amount"
                                        placeholder="আপনার প্রকল্পের পরিমাণ">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">আনুমানিক খরচ পরিমাণ</label>
                                    <input type="text" class="form-control" name="estimated_cost"
                                        placeholder="আপনার আনুমানিক খরচ পরিমাণ">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">আনুমানিক লাভ</label>
                                    <input type="text" class="form-control" name="estimated_profit"
                                        placeholder="আপনার আনুমানিক লাভ">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">স্ট্যাটাস<i class="text-danger">*</i></label>
                                    <select name="status" required class="form-control" required>
                                        <option value="">একটি নির্বাচন করুন</option>
                                        <option value="1">শুরু হয়নি</option>
                                        <option value="2">চলছে</option>
                                        <option value="3">অন হোল্ডে</option>
                                        <option value="4">বাতিল</option>
                                        <option value="5">সম্পন্ন</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ</button>
                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->



    <!-- Edit Modal -->
    @foreach ($project_data as $item)
        {{-- @dd($item) --}}
        <div class="modal fade update update-modal-{{ $item->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info">
                        <h4 class="modal-title">প্রকল্প আপডেট করুন</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('update-project', $item->id) }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                {{-- <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Type<i class="text-danger">*</i></label>
                                    <select id="type" class="form-control" name="type">
                                        <option value=""  {{ $item->type === '' ? 'selected' : '' }}>--Select--</option>
                                        <option value="Plot"  {{ $item->type === 'Plot' ? 'selected' : '' }}>Plot</option>
                                        <option value="Flat"  {{ $item->type === 'Flat' ? 'selected' : '' }}>Flat</option>
                                    </select>
                                </div>
                            </div> --}}
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">নাম<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="name"
                                            value="{{ $item->name }}" placeholder="আপনার প্রকল্পের নাম" required
                                            id="name">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">লোকেশান<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="location"
                                            value="{{ $item->location }}" placeholder="আপনার লোকেশান" required
                                            id="location">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">বর্ণনা</label>
                                        <input type="text" class="form-control" name="description"
                                            value="{{ $item->description }}" placeholder="আপনার বর্ণনা"
                                            id="description">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">কর্তৃপক্ষ<i class="text-danger">*</i></label>
                                        <input type="text" class="form-control" name="authority"
                                            value="{{ $item->authority }}" placeholder="আপনার কর্তৃত্ব" required
                                            id="authority">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">শুরুর তারিখ</label>
                                        <input type="date" class="form-control" name="start_date"
                                            value="{{ $item->start_date }}" placeholder="শুরুর তারিখ" id="start_date">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">শেষ তারিখ</label>
                                        <input type="date" class="form-control" name="end_date"
                                            value="{{ $item->end_date }}" placeholder="শেষ তারিখ" id="end_date">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">প্রকল্পের পরিমাণ</label>
                                        <input type="text" class="form-control" name="project_amount"
                                            value="{{ $item->project_amount }}" placeholder="আপনার প্রকল্পের পরিমাণ"
                                            id="project_amount">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">আনুমানিক খরচ পরিমাণ</label>
                                        <input type="text" class="form-control" name="estimated_cost"
                                            value="{{ $item->estimated_cost }}" placeholder="আপনার আনুমানিক খরচ পরিমাণ"
                                            id="estimated_cost">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">আনুমানিক লাভ</label>
                                        <input type="text" class="form-control" name="estimated_profit"
                                            value="{{ $item->estimated_profit }}" placeholder="আপনার আনুমানিক লাভ"
                                            id="estimated_profit">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">স্ট্যাটাস <i class="text-danger">*</i></label>
                                        <select name="status" class="form-control" required id="status">
                                            <option value="" {{ $item->status === null ? 'selected' : '' }}>Select
                                                One</option>
                                            <option value="1" {{ (int) $item->status === 1 ? 'selected' : '' }}>Not
                                                Started</option>
                                            <option value="2" {{ (int) $item->status === 2 ? 'selected' : '' }}>In
                                                Progress</option>
                                            <option value="3" {{ (int) $item->status === 3 ? 'selected' : '' }}>On
                                                Hold</option>
                                            <option value="4" {{ (int) $item->status === 4 ? 'selected' : '' }}>
                                                Canceled</option>
                                            <option value="5" {{ (int) $item->status === 5 ? 'selected' : '' }}>
                                                Completed</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal">বন্ধ</button>
                            <button type="submit" class="btn btn-primary"> আপডেট</button>
                        </div>
                    </form>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
    @endforeach
    <!-- /.modal -->
@endsection
