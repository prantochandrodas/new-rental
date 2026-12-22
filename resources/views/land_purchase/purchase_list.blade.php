@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            Land Purchase List
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">
                        {{-- <form action="{{ route('purchase') }}" method="get">
                    <div class="row pb-3">
                        <div class="col-lg-3">
                            <label for="Project">Project</label>
                            <select name="project_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($project_data as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label for="Project">Supplier</label>
                            <select name="supplier_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($supplier_data as $item)
                                    <option value="{{$item->id}}">{{$item->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label for="start_date">Start Date</label>
                            <input type="date" class="form-control" name="start_date"/>
                        </div>
                        <div class="col-lg-2">
                            <label for="start_date">End Date</label>
                            <input type="date" class="form-control" name="end_date"/>
                        </div>

                        <div class="col-lg-2">
                            <label for="action">Action</label> <br/>
                            <button class="btn btn-success btn-block">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                    </form> --}}

                        {{-- <div class="row">
                        <div class="col-12 text-right">
                            <a href="{{url('purchase-print?supplier_id='.request()->get('supplier_id').'&project_id='.request()->get('project_id').'&start_date='.request()->get('start_date').'&end_date='.request()->get('end_date'))}}" target="_blank" class="btn btn-warning float-end m-2">
                                <i class="fa fa-print" aria-hidden="true"></i> Print
                            </a>
                            <a href="{{url('purchase-pdf?supplier_id='.request()->get('supplier_id').'&project_id='.request()->get('project_id').'&start_date='.request()->get('start_date').'&end_date='.request()->get('end_date'))}}" target="_blank" class="btn  btn-danger float-end m-2">
                                <i class="fas fa-file-pdf" aria-hidden="true"></i> Pdf
                            </a>
                        </div>
                    </div> --}}

                        <table class="table table-bordered">
                            <thead class="bg-info">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Project</th>
                                    <th>Total Land(শতক)</th>
                                    <th>Total Amount</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($landPurchase as $item)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $item->projectInformation->name??''}}</td>
                                        <td>{{ date('d/m/Y', strtotime($item->purchase_date)) }}</td>
                                        <td>{{ $item->total_purchase_land }} (শতক)</td>
                                        <td>{{ $item->total_amount }}</td>

                                        <td class="text-center">
                                            <a data-toggle="modal" data-target=".view-modal-{{ $item->id }}"><i
                                                    class="fa fa-eye pr-2 pl-2" style="color: rgb(78, 151, 78)"></i></a>
                                            <a href=""><i class="fa fa-edit" style="color: rgb(28, 145,199)"></i></a>
                                            <a href=""
                                                onclick="return confirm('Are you sure you want to delete this item?');"><i
                                                    class="fa fa-trash text-danger" style=""></i></a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                        <div class="row pt-3">
                            <div class="col-lg-12">
                                {{ $landPurchase->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- View Modal -->
    @foreach ($landPurchase as $item)
        <div class="modal fade view-modal-{{ $item->id }}" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-center d-flex justify-content-between align-items-center">
                        <h5>Land Purchase Details</h5>
                        <div>
                            <button type="button"
                                class="btn btn-secondary"onclick="printPage({{ $item->id }}, '{{ Session::get('company_name') }}')">
                                <i class="fa fa-print"></i> Print
                            </button>
                            <button type="button" class="close ml-2" data-dismiss="modal">&times;</button>
                        </div>
                    </div>
                    <div class="modal-body" id="print_body_{{ $item->id }}">
                        <div class="row">
                            <table class="table table-sm" >
                                <thead>
                                    <tr>
                                        <th colspan="6" style="text-align: center; color: green;">
                                            Land Purchase Details <br>
                                            Date : {{ date('d/m/Y', strtotime($item->purchase_date)) }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th width="30%">Project: </th>
                                        <td>{{ $item->projectInformation->name ?? '' }}</td>

                                        <th width="30%">Total Land (Sotok): </th>
                                        <td>{{ $item->total_purchase_land ?? '' }} (Sotok)</td>
                                        <th width="30%">Total Amount: </th>
                                        <td>{{ $item->total_amount ?? '' }}</td>
                                    </tr> <br> <br>
                                    <hr>

                                    @foreach ($item->landPurchaseDetails as $detail)
                                        <tr style="height: 70px;">
                                            <th width="30%">Dolil No: </th>
                                            <td>{{ $detail->dolil_no ?? '' }}</td>

                                            <th width="30%">Rs Dag No: </th>
                                            <td>{{ $detail->rs_dag_no ?? '' }}</td>

                                            <th width="30%">Khatian No: </th>
                                            <td>{{ $detail->khatian_no ?? '' }}</td>
                                        </tr> <br> <br>
                                    @endforeach

                                    {{-- <tr>
                                        <th width="20%">NID: </th>
                                        <td class="text-center">
                                            @if ($item->nid)
                                                @php
                                                    $filePath = 'upload_images/land_sale_employee_nid/' . $item->nid;
                                                    $extension = pathinfo($filePath, PATHINFO_EXTENSION);
                                                @endphp

                                                @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                                                    <img src="{{ asset($filePath) }}" height="100px" width="100px" />
                                                @elseif ($extension == 'pdf')
                                                    <embed src="{{ asset($filePath) }}" type="application/pdf"
                                                        width="100px" height="100px" />
                                                    <p><a href="{{ asset($filePath) }}" target="_blank">View PDF</a></p>
                                                @elseif (in_array($extension, ['doc', 'docx']))
                                                    <p><a href="{{ asset($filePath) }}" target="_blank">Download Word
                                                            Document</a></p>
                                                @else
                                                    <p><a href="{{ asset($filePath) }}" target="_blank">Download File</a>
                                                    </p>
                                                @endif
                                            @endif
                                        </td>

                                        <th width="20%">Employee Photo: </th>
                                        <td class="text-center">
                                            <img src="{{ asset('/upload_images/employee_photo/' . $item->employee_photo) }}"
                                                height="80px" width="100px" />
                                        </td>
                                    </tr> --}}

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <!-- /.modal -->




    <script>
        function view_invoice(purchase_id) {
            url = '{{ route('purchaseInvoice', ':purchase_id') }}';
            url = url.replace(':purchase_id', purchase_id);
            //alert(url);
            $.ajax({
                cache: false,
                type: "GET",
                error: function(xhr) {
                    alert("An error occurred: " + xhr.status + " " + xhr.statusText);
                },
                url: url,
                success: function(response) {
                    $('#invoice_details').html(response);
                }
            })
        }

        function generatePayment(purchase_id) {
            url = '{{ route('generatePayment', ':purchase_id') }}';
            url = url.replace(':purchase_id', purchase_id);
            //alert(url);
            $.ajax({
                cache: false,
                type: "GET",
                error: function(xhr) {
                    alert("An error occurred: " + xhr.status + " " + xhr.statusText);
                },
                url: url,
                success: function(response) {
                    $('#payment_create').html(response);
                }
            })
        }

        function viewPaymentDetails(purchase_id) {
            url = '{{ route('payment-details-view', ':purchase_id') }}';
            url = url.replace(':purchase_id', purchase_id);
            //alert(url);
            $.ajax({
                cache: false,
                type: "GET",
                error: function(xhr) {
                    alert("An error occurred: " + xhr.status + " " + xhr.statusText);
                },
                url: url,
                success: function(response) {
                    $('#payment_details').html(response);
                }
            })
        }
    </script>
@endsection
