<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;"> গবাদি পশু ক্রয় এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <!-- supplier -->
            <div class="col-md-6 mb-3">
                <label for="cattel" class="form-label fw-bold text-dark">গবাদি পশু: <span
                        class="text-danger">*</span></label>
                <select name="cattel_id" id="cattel_id" class="form-control">
                    <option value="">একটি নির্বাচন করুন</option>
                    @foreach ($cattels as $item)
                        <option value="{{ $item->id }}" {{ $cattel->cattel_id == $item->id ? 'selected' : '' }}>
                            {{ $item->code }}</option>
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
                <input type="text" class="form-control" id="code" code="code" placeholder="পশুর কোড"
                    name="code" value="{{ $cattel->code }}" readonly>
                <div class="invalid-feedback code-error"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="details" class="form-label fw-bold text-dark">পশুর বিবরণ: </label>
                <textarea name="details" id="details" placeholder="পশুর বিবরণ" cols="10" rows="2" class="form-control">{{ $cattel->details }}</textarea>
                <div class="invalid-feedback details-error"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="mother_details" class="form-label fw-bold text-dark">মায়ের বিবরণ: </label>
                <textarea name="mother_details" id="mother_details" placeholder="মায়ের বিবরণ" cols="10" rows="2"
                    class="form-control">{{ $cattel->mother_details }}</textarea>
                <div class="invalid-feedback mother_details-error"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="animal_teeth" class="form-label fw-bold text-dark">পশুর দাঁত: </label>
                <input type="text" name="animal_teeth" class="form-control" value="{{ $cattel->animal_teeth }}">
                <div class="invalid-feedback animal_teeth-error"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="birth_date" class="form-label fw-bold text-dark">জন্ম তারিখ: </label>
                <input type="date" class="form-control" id="birth_date" name="birth_date" placeholder="জন্ম তারিখ"
                    value="{{ $cattel->birth_date }}">
                <div class="invalid-feedback birth-date-error"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="weight" class="form-label fw-bold text-dark">
                    ওজন
                    <span class="badge bg-secondary ms-1">kg</span>
                    : <span class="text-danger">*</span>
                </label>
                <input type="number" class="form-control" id="weight" name="weight" value="{{ $cattel->weight }}"
                    placeholder="ওজন">
                <div class="invalid-feedback weight-error"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="color" class="form-label fw-bold text-dark">
                    পশুর রং
                    : <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="color" name="color" placeholder="পশুর রং"
                    value="{{ $cattel->color }}">
                <div class="invalid-feedback color-error"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label for="price" class="form-label fw-bold text-dark">মূল্য: <span
                        class="text-danger">*</span></label>
                <input type="text" class="form-control" id="price" name="price" placeholder="মূল্য"
                    value="{{ $cattel->price }}">
                <div class="invalid-feedback price-error"></div>
            </div>


            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold text-dark">ছবি <small class="text-muted">(সর্বোচ্চ 2MB)</small></label>
                @if ($cattel->image)
                    <img src="{{ asset('uploads/cattel/' . $cattel->image) }}" alt="বর্তমান ছবি" class="img-thumbnail mb-1 d-block" style="height:80px">
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control-file">
                <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="status" class="form-label fw-bold text-dark">স্ট্যাটাস:</label><br>

                <label class="switch">
                    <input type="checkbox" id="status" name="status" value="1"
                        {{ isset($cattel->status) && $cattel->status == 1 ? 'checked' : '' }}>
                    <span class="slider round"></span>
                </label>

                <div class="invalid-feedback status-error"></div>
            </div>

            <input type="hidden" value="{{ $cattel->id }}" id="slider_id">
            <!-- Submit Button -->
            <div class="text-end">
                <button type="submit" class="btn submit-btn btn-primary">
                    আপডেট
                </button>
            </div>
    </form>
</div>



</div>

<!-- Modal Footer -->
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
</div>
<style>
    /* Modal overall size & look */
    #dataEditModal .modal-dialog {
        max-width: 900px;
    }

    #dataEditModal .modal-content {
        border-radius: 6px;
        font-size: 13px;
    }

    /* Header */
    #dataEditModal .modal-header {
        padding: 8px 15px;
    }

    #dataEditModal .modal-title {
        font-size: 14px;
        font-weight: 600;
    }

    /* Body spacing */
    #dataEditModal .modal-body {
        padding: 12px 15px;
    }

    /* Labels */
    #dataEditModal label {
        font-size: 12px;
        margin-bottom: 2px;
    }

    /* Inputs, selects, textarea */
    #dataEditModal .form-control,
    #dataEditModal .form-select {
        font-size: 12px;
        padding: 4px 8px;
        height: 32px;
    }

    #dataEditModal textarea.form-control {
        height: auto;
        padding: 6px 8px;
    }

    /* Row gap reduce */
    #dataEditModal .mb-3 {
        margin-bottom: 8px !important;
    }

    #dataEditModal .mt-3 {
        margin-top: 8px !important;
    }

    /* Error message */
    #dataEditModal .invalid-feedback {
        font-size: 11px;
        margin-top: 2px;
    }

    /* Footer */
    #dataEditModal .modal-footer {
        padding: 8px 15px;
    }

    /* Buttons */
    #dataEditModal .btn {
        font-size: 12px;
        padding: 5px 12px;
    }

    /* Submit button alignment */
    #dataEditModal .submit-btn {
        min-width: 90px;
    }

    /* Close button */
    #dataEditModal .close {
        font-size: 18px;
        padding: 0;
        margin: 0;
    }
</style>
<script>
    $(document).ready(function() {

        $("#dataEditModalForm").on("submit", function(e) {


            e.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);
            let sliderId = $("#slider_id").val();

            $.ajax({
                url: "{{ route('cattel-child.update', ':id') }}".replace(':id', sliderId),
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
                        $("#dataEditModalForm")[0].reset();
                        $("#dataEditModal").modal("hide");


                        window.location.href =
                            "{{ route('cattel-child.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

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
