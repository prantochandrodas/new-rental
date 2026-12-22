<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;"> গবাদি পশুর দুধ উৎপাদন তালিকা এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">


            <div class="col-md-12 mb-3">
                <label for="code" class="form-label fw-bold text-dark">পশুর কোড: <span
                        class="text-danger">*</span></label>
                <input type="text" class="form-control" id="code" code="code" placeholder="পশুর কোড"
                    name="code" value="{{ $data->cattel->code ?? '' }}" readonly>
                <div class="invalid-feedback code-error"></div>
            </div>

            <div class="col-md-12 mb-3">
                <label for="date" class="form-label fw-bold text-dark"> তারিখ: </label>
                <input type="date" class="form-control" id="date" name="date" placeholder="তারিখ"
                    value="{{ $data->date }}">
                <div class="invalid-feedback date-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="morning_production" class="form-label fw-bold text-dark"> সকালের উৎপাদন: </label>
                <input type="number" class="form-control" id="morning_production" name="morning_production"
                    placeholder="সকালের উৎপাদন" value="{{ $data->morning_production }}" step="any">
                <div class="invalid-feedback morning-production-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="afternoon_production" class="form-label fw-bold text-dark">বিকেল উৎপাদন: </label>
                <input type="number" class="form-control" id="afternoon_production" name="afternoon_production"
                    placeholder="বিকেল উৎপাদন" value="{{ $data->afternoon_production }}" step="any">
                <div class="invalid-feedback afternoon-production-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="night_production" class="form-label fw-bold text-dark">রাতের উৎপাদন: </label>
                <input type="number" class="form-control" id="night_production" name="night_production"
                    placeholder="রাতের উৎপাদন" value="{{ $data->night_production }}" step="any">
                <div class="invalid-feedback night-production-error"></div>
            </div>


        </div>



        <input type="hidden" value="{{ $data->id }}" id="slider_id">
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
                url: "{{ route('cattel-milk-production.update', ':id') }}".replace(':id',
                    sliderId),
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
                            "{{ route('cattel-milk-production-list') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.date) {
                            $(".date-error").text(errors.date[0]).show();
                        }
                        if (errors.code) {
                            $(".code-error").text(errors.code[0]).show();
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
