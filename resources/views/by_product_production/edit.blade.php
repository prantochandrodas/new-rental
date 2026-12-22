<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;"> আইটেম ইউনিট এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="used_item" class="form-label fw-bold text-dark">ব্যবহৃত আইটেম: <span
                        class="text-danger">*</span></label>
                <select name="used_item_id" id="used_item_id" class="form-control">
                    <option value="">Select One</option>
                    @foreach ($productItems as $item)
                        <option value="{{ $item->id }}" {{ $data->used_item_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback used-item-error"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">উপলব্ধ স্টক:</label>
                <input type="text" id="available_stock" class="form-control" readonly value="0">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold text-dark">ব্যবহৃত পরিমাণ:</label>
                <input type="number" id="used_quantity" name="used_quantity" class="form-control"
                    value="{{ $data->used_quantity }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="produced_item_id" class="form-label fw-bold text-dark">উৎপাদিত আইটেম: <span
                        class="text-danger">*</span></label>
                <select name="produced_item_id" id="produced_item_id" class="form-control">
                    <option value="">Select One</option>
                    @foreach ($productItems as $item)
                        <option value="{{ $item->id }}"
                            {{ $data->produced_item_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback used-item-error"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">উৎপাদন পরিমাণ:</label>
                <input type="number" id="production_quantity" name="production_quantity" placeholder="উৎপাদন পরিমাণ"
                    class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">উৎপাদন তারিখ:</label>
                <input type="date" id="production_date" name="production_date" placeholder="উৎপাদন তারিখ"
                    class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">উৎপাদন খরচ:</label>
                <input type="number" id="production_cost" name="production_cost" placeholder="উৎপাদন খরচ"
                    class="form-control">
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

<script>
    $(document).ready(function() {

        $("#dataEditModalForm").on("submit", function(e) {


            e.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);
            let sliderId = $("#slider_id").val();

            $.ajax({
                url: "{{ route('item-unit.update', ':id') }}".replace(':id', sliderId),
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
                            "{{ route('item-unit.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Display validation errors
                        if (errors.name) {
                            $(".name-error").text(errors.name[0]).show();
                        }

                        // Auto-hide error messages after 3 seconds
                        setTimeout(function() {
                            $(".invalid-feedback").fadeOut();
                        }, 3000);
                    } else {
                        // Other errors (server/network)
                        $("#dataEditModal").modal("hide"); // Close modal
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
