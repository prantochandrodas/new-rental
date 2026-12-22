<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">ক্রয় বিল তথ্য</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">

    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <fieldset>
                    <legend>ক্রয় বিল তথ্য</legend>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-style">
                                <tr>
                                    <th style="width: 40%">ক্রয় আদেশ নম্বর </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ $data->purchaseOrder->qunick_no ?? '' }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">বিল নম্বর </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ $data->bill_no }} </td>
                                </tr>

                                <tr>
                                    <th style="width: 40%">মোট পরিমাণ </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ floatval($data->total_amount) }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">পরিশোধের পরিমাণ </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ floatval($data->paid_amount) }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">বকেয়া পরিমাণ</th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ floatval($data->due_amount) }} </td>
                                </tr>



                            </table>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            @if ($data->payment->count() > 0)
                                <fieldset>
                                    <legend>বিল পেমেন্ট বিবরণ</legend>
                                    <table class="table table-style table-striped">
                                        <thead>
                                            <tr>
                                                <th class="text-center"> ক্র/নং </th>
                                                <th class="text-center"> তারিখ </th>
                                                <th class="text-center"> তহবিল </th>
                                                <th class="text-center"> ব্যাংক </th>
                                                <th class="text-center"> অ্যাকাউন্ট </th>
                                                <th class="text-center"> চেক নম্বর </th>
                                                <th class="text-center"> পরিমাণ </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data->payment as $item)
                                                <tr>
                                                    <td class="text-center"> {{ $loop->iteration }} </td>
                                                    <td class="text-center"> {{ $item->date }} </td>
                                                    <td class="text-center"> {{ $item->fund->name ?? '' }} </td>
                                                    <td class="text-center"> {{ $item->bank->name ?? '' }} </td>
                                                    <td class="text-center"> {{ $item->account->account_no ?? '' }}
                                                    </td>
                                                    <td class="text-center"> {{ $item->check_no ?? '' }} </td>
                                                    <td class="text-center"> {{ $item->amount ?? '' }} </td>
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
