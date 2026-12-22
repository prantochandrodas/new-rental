<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">ক্রয় তথ্য</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <fieldset>
                    <legend>ক্রয় তথ্য</legend>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-style">
                                <tr>
                                    <th style="width: 40%">ইনভয়েস নম্বর </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ $data->invoice_no }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">তারিখ </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%">
                                        {{ \Carbon\Carbon::parse($data->purchase_date)->format('d/m/Y') }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">মোট পরিমাণ </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ floatval($data->total_quantity) }} </td>
                                </tr>

                                <tr>
                                    <th style="width: 40%">মোট মূল্য </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ number_format($data->total_amount, 2) }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">পরিশোধিত মূল্য </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ number_format($data->paid_amount, 2) }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">বকেয়া মূল্য</th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ number_format($data->due_amount, 2) }} </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <fieldset>
                                <legend>সরবরাহকারী তথ্য </legend>
                                <table class="table table-style">
                                    <tr>
                                        <th style="width: 40%"> নাম </th>
                                        <td style="width: 10%"> : </td>
                                        <td style="width: 50%">
                                            {{ $data->supplier ? $data->supplier->name : '' }} </td>
                                    </tr>
                                    <tr>
                                        <th style="width: 40%"> যোগাযোগ নম্বর</th>
                                        <td style="width: 10%"> : </td>
                                        <td style="width: 50%">
                                            {{ $data->supplier ? $data->supplier->contact_number : '' }} </td>
                                    </tr>
                                    <tr>
                                        <th style="width: 40%"> ইমেইল </th>
                                        <td style="width: 10%"> : </td>
                                        <td style="width: 50%">
                                            {{ $data->supplier ? $data->supplier->email : '' }} </td>
                                    </tr>
                                    <tr>
                                        <th style="width: 40%"> ঠিকানা </th>
                                        <td style="width: 10%"> : </td>
                                        <td style="width: 50%">
                                            {{ $data->supplier ? $data->supplier->address : '' }} </td>
                                    </tr>
                                </table>
                            </fieldset>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            @if ($data->purchase_details->count() > 0)
                                <fieldset>
                                    <legend>ক্রয় বিবরণ</legend>
                                    <table class="table table-style table-striped">
                                        <thead>
                                            <tr>
                                                <th width="10%" class="text-center"> ক্র/নং </th>
                                                <th width="15%" class="text-center">আইটেম নাম </th>
                                                <th width="20%" class="text-center">পরিমাণ </th>
                                                <th width="20%" class="text-center">রেট </th>
                                                <th width="20%" class="text-center">মূল্য </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data->purchase_details as $item)
                                                <tr>
                                                    <td class="text-center"> {{ $loop->iteration }} </td>
                                                    <td class="text-center"> {{ $item->item->name }} </td>
                                                    <td class="text-center"> {{ $item->quantity }} </td>
                                                    <td class="text-center"> {{ number_format($item->price, 2) }}
                                                    </td>
                                                    <td class="text-center"> {{ number_format($item->total_price, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </fieldset>
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if ($data->payment_details->count() > 0)
                                <fieldset>
                                    <legend>পেমেন্ট বিবরণ</legend>
                                    <table class="table table-style table-striped">
                                        <thead>
                                            <tr>
                                                <th>তারিখ</th>
                                                <th>তহবিল</th>
                                                <th>ব্যাংক</th>
                                                <th>অ্যাকাউন্ট</th>
                                                <th>চেক নম্বর</th>
                                                <th>পরিমাণ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data->payment_details as $item)
                                                <tr>
                                                    <td class="text-center"> {{ $item->date }} </td>
                                                    <td class="text-center"> {{ $item->fund->name ?? '' }} </td>
                                                    <td class="text-center"> {{ $item->bank->name ?? '' }} </td>
                                                    <td class="text-center"> {{ $item->account->account_no ?? '' }}
                                                    </td>
                                                    <td class="text-center"> {{ $item->check_no ?? '' }} </td>
                                                    <td class="text-center"> {{ number_format($item->amount, 2) }}
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </fieldset>
                            @endif
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>
</div>



</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>
