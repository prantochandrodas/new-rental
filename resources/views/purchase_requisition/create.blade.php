@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            ক্রয় রিকুইজিশন
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">
                        <form action="{{ route('item-purchase-requisition.store') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4">
                                    <label for="date">রিকুইজিশন তারিখ</label>
                                    <input type="date" name="date" required class="form-control"
                                        value="{{ date('Y-m-d') }}">
                                </div>


                                <div class="col-lg-12 pt-3">
                                    <table class="table table-bordered">
                                        <thead class="bg-info">
                                            <tr>
                                                <th width="15%">আইটেম ক্যাটাগরি</th>
                                                <th width="15%">আইটেম</th>
                                                <th width="10%">পরিমাণ</th>
                                                <th width="5%">অ্যাকশন</th>
                                                {{-- <th width="10%">Note</th>
                                                --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr id="row_1" class="row_tr">

                                                <td>
                                                    <select name="item_category_id[]"
                                                        class="form-control item-category-dropdown" required>
                                                        <option value="">একটি নির্বাচন করুন</option>
                                                        @foreach ($item_category_data as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="item_id[]" class="form-control item-dropdown" required>
                                                        <option value="">একটি নির্বাচন করুন</option>
                                                        @foreach ($item_data as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ $item->name . ' (' . $item->unit->name . ')' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="text" name="qty[]" class="form-control qty"
                                                        onkeyup="calculateRowTotal(this);" required></td>

                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="removeRow(this)">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <input class="form-control" id="total_qty" type="hidden" value=""
                                            name="total_qty">

                                        {{-- <tfoot>
                                            <tr>
                                                <th colspan="3" style="text-align: right">Total Amount</th>
                                                <th>

                                                    <input class="form-control" id="total_amount" type="number"
                                                        value="" name="total" readonly>
                                                </th>
                                            </tr>
                                        </tfoot> --}}
                                    </table>

                                </div>

                                <div class="col-lg-6 pt-3">
                                    <button type="button" class="btn btn-success" onclick="add_more()"><i
                                            class="fa fa-plus"></i>যোগ করুন</button>
                                </div>
                                <div class="col-lg-6 pt-3 text-right">
                                    <button class="btn btn-success"><i class="fa fa-check"></i> সেভ</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        function add_more() {
            var row_data = $('.row_tr:first').clone(); // প্রথম row কপি করা হলো
            row_data.find('input').val(''); // পুরনো ইনপুট ক্লিয়ার করা
            row_data.find('select').val(''); // select ক্লিয়ার
            $("table tbody").append(row_data);
        }

        function removeRow(button) {
            const totalRows = document.querySelectorAll('.row_tr').length;
            if (totalRows > 1) {
                $(button).closest('tr').remove();

                calculateTotalQty();
            } else {
                alert("At least one row is required!");
            }
        }


        function calculateRowTotal(element) {
            var rent = 0;
            const row = element.closest('tr');
            const qty = row.querySelector('.qty').value;


            calculateTotalQty();
        }

        function calculateTotalQty() {
            let totalQty = 0;
            document.querySelectorAll('.qty').forEach(function(input) {
                totalQty += parseFloat(input.value) || 0;
            });
            console.log(totalQty);
            document.getElementById('total_qty').value = totalQty;
        }

        // function calculateTotalAmount() {
        //     let totalAmount = 0;
        //     document.querySelectorAll('.total_price').forEach(function(input) {
        //         totalAmount += parseFloat(input.value) || 0;
        //     });
        //     document.getElementById('total_amount').value = totalAmount.toFixed(2);
        // }

        const items = @json($item_data);

        $(document).on('change', '.item-category-dropdown', function() {
            let categoryId = $(this).val();
            let row = $(this).closest('tr');
            let itemDropdown = row.find('.item-dropdown');

            itemDropdown.html('<option value="">একটি নির্বাচন করুন</option>');

            if (categoryId) {
                items.forEach(function(item) {
                    if (item.category_id == categoryId) {
                        itemDropdown.append(
                            `<option value="${item.id}">
                            ${item.name} (${item.unit.name})
                        </option>`
                        );
                    }
                });
            }
        });
    </script>
@endsection
