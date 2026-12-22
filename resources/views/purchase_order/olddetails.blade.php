<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">ক্রয় আদেশ তথ্য</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">

    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <fieldset>
                    <legend>ক্রয় আদেশ তথ্য</legend>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-style">
                                <tr>
                                    <th style="width: 40%">রিকুইজিশন নম্বর </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ $data->requisition->ref_no ?? '' }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">ক্রয় আদেশ নম্বর </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ $data->qunick_no ?? '' }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">তারিখ </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%">
                                        {{ \Carbon\Carbon::parse($data->requisition_date)->format('d/m/Y') }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">মোট পরিমাণ </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ floatval($data->total_quantity) }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">গ্রহণকৃত পরিমাণ</th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ floatval($data->total_received_quantity) }} </td>
                                </tr>
                                <tr>
                                    <th style="width: 40%">সরবরাহকারী </th>
                                    <td style="width: 10%"> : </td>
                                    <td style="width: 50%"> {{ $data->supplier->name ?? '' }} </td>
                                </tr>


                            </table>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            @if ($data->details->count() > 0)
                                <fieldset>
                                    <legend>ক্রয় আদেশ বিবরণ</legend>
                                    <table class="table table-style table-striped">
                                        <thead>
                                            <tr>
                                                <th width="10%" class="text-center"> ক্র/নং </th>
                                                <th width="15%" class="text-center">আইটেম নাম </th>
                                                <th width="20%" class="text-center">রিকুইজিশন পরিমাণ </th>
                                                <th width="20%" class="text-center">গ্রহণকৃত পরিমাণ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data->details as $item)
                                                <tr>
                                                    <td class="text-center"> {{ $loop->iteration }} </td>
                                                    <td class="text-center"> {{ $item->item->name }} </td>
                                                    <td class="text-center"> {{ $item->quantity ? $item->quantity : 0 }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $item->receive_quantity ? $item->receive_quantity : 0 }}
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
