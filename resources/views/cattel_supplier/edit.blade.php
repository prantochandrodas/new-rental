<!-- Modal Header -->
<div class="modal-header btn-info">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;">সরবরাহকারী এডিট</h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">

            <!-- type -->
            <div class="col-md-12 mb-3">
                <label for="type" class="form-label fw-bold text-dark">সরবরাহকারীর ধরণ: <span
                        class="text-danger">*</span></label>
                <select name="type" id="type" class="form-control">
                    <option value="">সরবরাহকারীর ধরণ নির্বাচন করুন</option>
                    @foreach ($type as $item)
                        <option value="{{ $item->id }}" {{ $data->type_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback type-error"></div>
            </div>
            <!-- name -->
            <div class="col-md-12 mb-3">
                <label for="name" class="form-label fw-bold text-dark">নাম: <span
                        class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" placeholder="নাম"
                    value="{{ $data->name }}">
                <div class="invalid-feedback name-error"></div>
                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- email -->
            <div class="col-md-12 mb-3">
                <label for="email" class="form-label fw-bold text-dark">ইমেইল: <span
                        class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" placeholder="ইমেইল"
                    value="{{ $data->email }}">
                <div class="invalid-feedback email-error"></div>
            </div>
            <!-- Contact Number -->
            <div class="col-md-12 mb-3">
                <label for="contact_number" class="form-label fw-bold text-dark">যোগাযোগ নম্বর:
                    <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="contact_number" name="contact_number"
                    placeholder="যোগাযোগ নম্বর" value="{{ $data->contact_number }}">
                <div class="invalid-feedback contact-number-error"></div>
            </div>

            <!-- Address-->
            <div class="col-md-12 mb-3">
                <label for="address" class="form-label fw-bold text-dark">ঠিকানা:</label>
                <textarea name="address" id="address" cols="30" rows="5" class="form-control" placeholder="ঠিকানা">{{ $data->address }}</textarea>
                <div class="invalid-feedback address-error"></div>
            </div>

            <!-- image-->
            {{-- <div class="col-md-12 mb-3">
                <label for="image" class="form-label fw-bold text-dark">ছবি:</label>
                <input type="file" name="image" id="image" class="form-control">
                <div class="invalid-feedback image-error"></div>
                @if ($data->image)
                    <img src="{{ asset('uploads/supplier/' . $data->image) }}" alt="Current Image"
                        style="max-width: 100px; margin-top: 10px;">
                @endif
            </div> --}}

        </div>


        <div class="col-md-12 mb-3">
            <label for="status" class="form-label fw-bold text-dark">স্ট্যাটাস:</label><br>

            <label class="switch">
                <input type="checkbox" id="status" name="status" value="1"
                    {{ isset($data->status) && $data->status == 1 ? 'checked' : '' }}>
                <span class="slider round"></span>
            </label>

            <div class="invalid-feedback status-error"></div>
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
                url: "{{ route('cattel-supplier.update', ':id') }}".replace(':id', sliderId),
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
                            "{{ route('cattel-supplier.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Display validation errors
                        if (errors.type) {
                            $(".type-error").text(errors.type[0]).show();
                        }
                        if (errors.name) {
                            $(".name-error").text(errors.name[0]).show();
                        }
                        if (errors.email) {
                            $(".email-error").text(errors.email[0]).show();
                        }
                        if (errors.contact_number) {
                            $(".contact-number-error").text(errors.contact_number[0])
                                .show();
                        }
                        if (errors.address) {
                            $(".address-error").text(errors.address[0]).show();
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
