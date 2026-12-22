<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <!-- Modal Header -->
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    গবাদি পশুর বাচ্চা যোগ করুন</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button> --}}
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="dataCreateModalForm" action="javascript:void(0)" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- cattel -->
                        <div class="col-md-6 mb-3">
                            <label for="cattel" class="form-label fw-bold text-dark">গবাদি পশু: <span
                                    class="text-danger">*</span></label>
                            <select name="cattel_id" id="cattel_id" class="form-control">
                                <option value="">একটি নির্বাচন করুন</option>
                                @foreach ($cattels as $item)
                                    <option value="{{ $item->id }}">{{ $item->code }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback cattel-error"></div>
                        </div>
                        <!-- name -->
                        {{-- <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-bold text-dark">পশুর নাম: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="পশুর নাম">
                            <div class="invalid-feedback name-error"></div>
                        </div> --}}
                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label fw-bold text-dark">পশুর কোড: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" code="code"
                                value="{{ $cattel_code }}" placeholder="পশুর কোড" name="code" readonly>
                            <div class="invalid-feedback code-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="details" class="form-label fw-bold text-dark">পশুর বিবরণ: </label>
                            <textarea name="details" id="details" placeholder="পশুর বিবরণ" cols="10" rows="2" class="form-control"></textarea>
                            <div class="invalid-feedback details-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mother_details" class="form-label fw-bold text-dark">মায়ের বিবরণ: </label>
                            <textarea name="mother_details" id="mother_details" placeholder="মায়ের বিবরণ" cols="10" rows="2"
                                class="form-control"></textarea>
                            <div class="invalid-feedback mother_details-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="animal_teeth" class="form-label fw-bold text-dark">পশুর দাঁত: </label>
                            <input type="text" name="animal_teeth" class="form-control">
                            <div class="invalid-feedback animal_teeth-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="birth_date" class="form-label fw-bold text-dark">জন্ম তারিখ: </label>
                            <input type="date" class="form-control" id="birth_date" name="birth_date"
                                placeholder="জন্ম তারিখ">
                            <div class="invalid-feedback birth-date-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="weight" class="form-label fw-bold text-dark">
                                ওজন
                                <span class="badge bg-secondary ms-1">kg</span>
                                : <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="weight" name="weight" placeholder="ওজন">
                            <div class="invalid-feedback weight-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label fw-bold text-dark">
                                পশুর রং
                                : <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="color" name="color"
                                placeholder="পশুর রং">
                            <div class="invalid-feedback color-error"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label fw-bold text-dark">মূল্য: <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="price" name="price"
                                placeholder="মূল্য">
                            <div class="invalid-feedback price-error"></div>
                        </div>


                        {{-- <div class="col-md-6 mb-3">
                            <label for="note" class="form-label fw-bold text-dark">নোট: </label>
                            <textarea name="note" id="note" placeholder="নোট" cols="10" rows="2" class="form-control"></textarea>
                            <div class="invalid-feedback note-error"></div>
                        </div> --}}

                    </div>



                    <!-- Submit Button -->
                    <div class="text-end">
                        <button type="submit" class="btn submit-btn  btn-primary">
                            যোগ করুন
                        </button>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ
                    করুন</button>
            </div>
        </div>
    </div>
</div>
<style>
    /* Modal overall size & look */
    #dataCreateModal .modal-dialog {
        max-width: 900px;
    }

    #dataCreateModal .modal-content {
        border-radius: 6px;
        font-size: 13px;
    }

    /* Header */
    #dataCreateModal .modal-header {
        padding: 8px 15px;
    }

    #dataCreateModal .modal-title {
        font-size: 14px;
        font-weight: 600;
    }

    /* Body spacing */
    #dataCreateModal .modal-body {
        padding: 12px 15px;
    }

    /* Labels */
    #dataCreateModal label {
        font-size: 12px;
        margin-bottom: 2px;
    }

    /* Inputs, selects, textarea */
    #dataCreateModal .form-control,
    #dataCreateModal .form-select {
        font-size: 12px;
        padding: 4px 8px;
        height: 32px;
    }

    #dataCreateModal textarea.form-control {
        height: auto;
        padding: 6px 8px;
    }

    /* Row gap reduce */
    #dataCreateModal .mb-3 {
        margin-bottom: 8px !important;
    }

    #dataCreateModal .mt-3 {
        margin-top: 8px !important;
    }

    /* Error message */
    #dataCreateModal .invalid-feedback {
        font-size: 11px;
        margin-top: 2px;
    }

    /* Footer */
    #dataCreateModal .modal-footer {
        padding: 8px 15px;
    }

    /* Buttons */
    #dataCreateModal .btn {
        font-size: 12px;
        padding: 5px 12px;
    }

    /* Submit button alignment */
    #dataCreateModal .submit-btn {
        min-width: 90px;
    }

    /* Close button */
    #dataCreateModal .close {
        font-size: 18px;
        padding: 0;
        margin: 0;
    }
</style>

<script>
    $(document).ready(function() {
        $("#dataCreateModalForm").on("submit", function(e) {
            e.preventDefault();


            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('cattel-child.store') }}", // Laravel route for storing data
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".invalid-feedback").text("").hide(); // Clear previous errors
                },
                success: function(response) {
                    if (response.success) {
                        // Success message

                        // Reset form and close modal
                        $("#dataCreateModalForm")[0].reset();
                        $("#dataCreateModal").modal("hide");


                        window.location.href =
                            "{{ route('cattel-child.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Display validation errors
                        if (errors.cattel_id) {
                            $(".cattel-error").text(errors.cattel_id[0]).show();
                        }
                        if (errors.code) {
                            $(".code-error").text(errors.code[0]).show();
                        }
                        if (errors.details) {
                            $(".details-error").text(errors.details[0]).show();
                        }
                        if (errors.mother_details) {
                            $(".mother_details-error").text(errors.mother_details[0])
                                .show();
                        }
                        if (errors.birth_date) {
                            $(".birth-date-error").text(errors.birth_date[0])
                                .show();
                        }
                        if (errors.weight) {
                            $(".weight-error").text(errors.weight[0])
                                .show();
                        }
                        if (errors.color) {
                            $(".color-error").text(errors.color[0])
                                .show();
                        }

                        if (errors.price) {
                            $(".price-error").text(errors.price[0])
                                .show();
                        }

                        // Auto-hide error messages after 3 seconds
                        setTimeout(function() {
                            $(".invalid-feedback").fadeOut();
                        }, 3000);
                    } else {
                        // Other errors (server/network)
                        // $('#dataCreateModal').modal('hide');

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseJSON?.message ||
                                'Something went wrong!',
                        });
                    }
                }
            });
        });

    });
</script>
