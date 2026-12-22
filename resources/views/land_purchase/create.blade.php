@extends('layouts.app')
@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            Add Land Purchase
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-3">
                        <form action="{{ route('save-land-purchase') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4">
                                    <label for="Supplier">Project</label>
                                    <select name="project_id" id="project_id" class="form-control" required>
                                        <option value="">Select One</option>
                                        @foreach ($project_data as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-4">
                                    <label for="date">Date</label>
                                    <input type="date" name="purchase_date" required class="form-control">
                                </div>
                                <div class="row">


                                    <div class="row border m-2 p-2" style="border-color: green !important">
                                        <h6 class="col-lg-12 p-2 text-bold bg-success text-center">
                                            Purchase Required Information
                                        </h6>
                                        <div class="col-lg-12">
                                            <label for="project">Donor Number (দাতার সংখ্যা) (Such as : 5)<i class="text-danger">*</i></label>
                                            <input placeholder="Donor No " type="number" id="dataQuantity1" required
                                                class="form-control" onkeyup="add_data_no(1)" />
                                            <div id="data_name1"></div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="Fund">Dolil No (দলিল নং) <i class="text-danger">*</i></label>
                                            <input name="dolil_no[]" placeholder="Dolil No" type="text" required
                                                class="form-control" />
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="Fund">Rs Dag No (আর এস দাগ নং) <i class="text-danger">*</i></label>
                                            <input name="rs_dag_no[]" placeholder="Rs Dag No" type="text" required
                                                class="form-control" />
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="Fund">Khatian No (খতিয়ান নং)<i class="text-danger">*</i></label>
                                            <input name="khatian_no[]" placeholder="Khatian No" type="text" required
                                                class="form-control" />
                                        </div>


                                        <div class="col-lg-4">
                                            <label for="Fund">Khazna No (খাজনা নং) <i class="text-danger">*</i></label>
                                            <input name="khazna_no[]" placeholder="Khazna No" type="text" required
                                                class="form-control" />
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="Fund">Percentage (শতাংশ)<i class="text-danger">*</i></label>
                                            <input oninput="calculateTotal(1)" name="shotangso[]" placeholder="Shotangso"
                                                type="text" required class="form-control" id="shotangso1" />
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="Fund">Amount Per Percentage (প্রতি শতাংশের দাম) <i
                                                    class="text-danger">*</i></label>
                                            <input name="per_shotangso_rate[]" placeholder="Amount Per (Shotangso)"
                                                type="text" oninput="calculateTotal(1)" required class="form-control"
                                                id="per_shotangso_rate1" />
                                        </div>


                                        <div class="col-lg-4">
                                            <label for="Fund">Total Amount <i class="text-danger"></i></label>
                                            <input readonly name="total_amount[]" placeholder="Total Amount" type="text" required
                                                class="form-control" id="total_amount1" />
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="Fund">Middle-man Amount <i class="text-danger">*</i></label>
                                            <input name="medium_amount[]" placeholder="Middle-man Amount" type="text"
                                                required class="form-control" />
                                        </div>
                                        <div class="col-lg-4 ">
                                            <label for="head">Type</label>
                                            <select name="type[]" id="" class="form-control chosen-select"
                                                required>
                                                <option value="">Select Type</option>
                                                <option value="1">Power</option>
                                                <option value="1">Saf Kabala</option>
                                                <option value="1">Namjari</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-12">
                                            <label for="project">Attach File Number (Such as : 5)</label>
                                            <input placeholder="Attach File No" type="number" id="attachFileNo1"
                                                required class="form-control" onkeyup="attachFileNo(1)" />
                                            <div id="attachFileNoDiv1"></div>
                                        </div>
                                        <div class="col-lg-12">
                                            <label for="remarks">Remarks<i class="text-danger">*</i></label>
                                            <input type="text" name="remarks[]" id="remarks" class="form-control"
                                                required />
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="wrapper">

                                </div>
                                <div class="col-lg-6 pt-3">
                                    <button type="button" class="btn btn-success" onclick="add_more()"><i
                                            class="fa fa-plus"></i> Add More</button>
                                </div>

                                <div class="col-lg-6 pt-3 text-right">
                                    <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>
                                        Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script_js')
    <script>
        $(document).ready(function() {
            console.log("ready!");
        });
        var i = 1;

        function add_more() {
            ++i;
            $('#wrapper').append(`
                          <div class="row border m-2 p-2" style="border-color: green !important" id="row-${i}">
            <div class="col-lg-12">
                                            <label for="project">Donor Number (দাতার সংখ্যা) (Such as : 5)<i class="text-danger">*</i></label>
                                            <input placeholder="Donor No " type="number" id="dataQuantity${i}" required
                                                class="form-control" onkeyup="add_data_no(${i})" />
                                            <div id="data_name${i}"></div>
                                        </div>
                                        <div class="col-lg-4">
                                                <label for="Fund">Dolil No (দলিল নং) <i class="text-danger">*</i></label>
                                            <input name="dolil_no[]" placeholder="Dolil No" type="text" required
                                                class="form-control" />
                                        </div>
                                        <div class="col-lg-4">
                                              <label for="Fund">Rs Dag No (আর এস দাগ নং) <i class="text-danger">*</i></label>
                                            <input name="rs_dag_no[]" placeholder="Rs Dag No" type="text" required
                                                class="form-control" />
                                        </div>
                                        <div class="col-lg-4">
                                         <label for="Fund">Khatian No (খতিয়ান নং)<i class="text-danger">*</i></label>
                                            <input name="khatian_no[]" placeholder="Khatian No" type="text" required
                                                class="form-control" />
                                        </div>


                                        <div class="col-lg-4">
                                                 <label for="Fund">Khazna No (খাজনা নং) <i class="text-danger">*</i></label>
                                            <input name="khazna_no[]" placeholder="Khazna No" type="text" required
                                                class="form-control" />
                                        </div>
                                        <div class="col-lg-4">
                                                   <label for="Fund">Percentage (শতাংশ)<i class="text-danger">*</i></label>
                                            <input oninput="calculateTotal(${i})" name="shotangso[]" placeholder="Shotangso" type="text" required
                                                class="form-control" id="shotangso${i}" />
                                        </div>
                                        <div class="col-lg-4">
                                                <label for="Fund">Amount Per Percentage (প্রতি শতাংশের দাম) <i
                                                    class="text-danger">*</i></label>
                                            <input oninput="calculateTotal(${i})" name="per_shotangso_rate[]" placeholder="Amount Per (Shotangso)"
                                                type="text"  required class="form-control" id="per_shotangso_rate${i}" />
                                        </div>


                                        <div class="col-lg-4">
                                            <label for="Fund">Total Amount <i class="text-danger"></i></label>
                                            <input readonly name="total_amount[]" placeholder="Total Amount" type="text" required
                                                class="form-control" id="total_amount${i}" />
                                        </div>
                                        <div class="col-lg-4">
                                            <label for="Fund">Middle-man Amount <i class="text-danger">*</i></label>
                                            <input name="medium_amount[]" placeholder="Middle-man Amount" type="text"
                                                required class="form-control" />
                                        </div>
                                        <div class="col-lg-4 ">
                                            <label for="head">Type</label>
                                            <select name="type[]" id="" class="form-control chosen-select"
                                                required>
                                                <option value="">Select Type</option>
                                                <option value="1">Power</option>
                                                <option value="2">Saf Kabala</option>
                                                <option value="3">Namjari</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-12">
                                            <label for="project">Attach File No (Such as : 5)</label>
                                            <input placeholder="Attach File No" type="number" id="attachFileNo${i}"
                                                required class="form-control" onkeyup="attachFileNo(${i})" />
                                            <div id="attachFileNoDiv${i}"></div>
                                        </div>
                                        <div class="col-lg-12">
                                            <label for="remarks">Remarks<i class="text-danger">*</i></label>
                                            <input type="text" name="remarks[]" id="remarks" class="form-control"
                                                required />
                                        </div>
                                                                        <button type="button" class="remove btn btn-md btn-danger text-center mt-2 ml-2" onclick="removeRow(${i})">
                        <i class="fa fa-minus"></i>
                    </button>
                                        </div>

                                        `);

        }

        function removeRow(rowId) {
            $(`#row-${rowId}`).remove();
        }


        function add_data_no(sl) {
            quantity = parseFloat(document.getElementById("dataQuantity" + sl).value);
            $('#data_name' + sl).html('');
            for (j = 0; j < quantity; j++) {
                $('#data_name' + sl).append(`<input type = "text" name = "donor_name[` + sl + `][` + j +
                    `]" class = "form-control mt-1" placeholder="Write The Donor Name  (Such as: Asraf Mridha)" /> `);
            }
        }

        function attachFileNo(sl) {
            // alert(sl);
            quantity = parseFloat(document.getElementById("attachFileNo" + sl).value);
            $('#attachFileNoDiv' + sl).html('')
            for (n = 0; n < quantity; n++) {
                $('#attachFileNoDiv' + sl).append(`

                <input type = "file" name = "land_documents[` + sl + `][` + n + `]" class = "form-control mt-1"
         required >

                           <input placeholder="Document Name" type = "text" name = "land_documents_type_name[` + sl + `][` + n + `]" class = "form-control mt-1"
           required>


            `);
            }

        }

        function calculateTotal(n) {
            const perShotangsoRate = parseFloat($(`#per_shotangso_rate${n}`).val()) || 0;
            const shotangso = parseFloat($(`#shotangso${n}`).val()) || 0;
            const totalAmount = perShotangsoRate * shotangso;
            $(`#total_amount${n}`).val(totalAmount.toFixed(2));
        };
    </script>
@endpush
