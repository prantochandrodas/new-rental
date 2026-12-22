<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">পেমেন্টের বিবরণ</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <div class="container">
        <h5 class="mb-4 text-center">পেমেন্টের বিবরণ</h5>
        <ul class="row ">

            <li class="col-md-6 list-group-item"><strong>পেমেন্টের তারিখ:</strong>
                {{ \Carbon\Carbon::parse($data->date)->format('d F Y') }}</li>
            <li class="col-md-6 list-group-item"><strong>পেমেন্টের তহবিল:</strong>
                {{ $data->fund->name ?? '' }}</li>
            @if ($data->bank_name)
                <li class="col-md-6 list-group-item"><strong>ব্যাংকের নাম:</strong>
                    {{ $data->bank_name ?? '' }}</li>
            @endif

            @if ($data->account_no)
                <li class="col-md-6 list-group-item"><strong>ব্যাংক অ্যাকাউন্ট নম্বর:</strong>
                    {{ $data->account_no ?? '' }}</li>
            @endif
            @if ($data->cheque_no)
                <li class="col-md-6 list-group-item"><strong>চেক নম্বর:</strong>
                    {{ $data->cheque_no ?? '' }}</li>
            @endif

            @php
                $total_amount = $data->amount;
            @endphp
            <li class="col-md-6 list-group-item"><strong>পরিমাণ:</strong> {{ $total_amount }} Tk.</li>
            @if ($data->order)
                <li class="col-md-6 list-group-item"><strong>অর্ডার নং:</strong>
                    {{ $data->order->order_number ?? '' }}</li>
                <li class="col-md-6 list-group-item"><strong>গ্রাহকের নাম:</strong>
                    {{ $data->order->customer->name ?? '' }}</li>
            @endif

        </ul>


        <table id="due-table" style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
                <tr>
                    <th style="border:1px solid #dee2e6; padding:8px; background:#f8f9fa; text-align:center;">
                        ক্র/নং
                    </th>
                    <th style="border:1px solid #dee2e6; padding:8px; background:#f8f9fa; text-align:center;">
                        মোট বিল
                    </th>
                    <th style="border:1px solid #dee2e6; padding:8px; background:#f8f9fa; text-align:center;">
                        আগের বকেয়া
                    </th>
                    <th style="border:1px solid #dee2e6; padding:8px; background:#f8f9fa; text-align:center;">
                        এই পেমেন্ট
                    </th>
                    <th style="border:1px solid #dee2e6; padding:8px; background:#f8f9fa; text-align:center;">
                        নতুন বকেয়া
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border:1px solid #dee2e6; padding:8px; text-align:center;">1</td>
                    <td style="border:1px solid #dee2e6; padding:8px; text-align:right;">
                        {{ $data->order->total_amount ?? '' }}
                    </td>
                    <td style="border:1px solid #dee2e6; padding:8px; text-align:right;">
                        {{ ($data->order->due_amount ?? 0) + $data->amount }}
                    </td>
                    <td style="border:1px solid #dee2e6; padding:8px; text-align:right;">
                        {{ $data->amount ?? '' }}
                    </td>
                    <td
                        style="border:1px solid #dee2e6; padding:8px; text-align:right; font-weight:bold; color:#dc3545;">
                        {{ $data->order->due_amount ?? '' }}
                    </td>
                </tr>
            </tbody>
        </table>


    </div>
</div>



</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>
<style>
    .table-light tbody+tbody,
    .table-light td,
    .table-light th,
    .table-light thead th {
        border-color: #dee2e6 !important;
    }
</style>
