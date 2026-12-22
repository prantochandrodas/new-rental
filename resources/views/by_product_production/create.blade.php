<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <!-- Modal Header -->
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    উপজাত পণ্য উৎপাদন</h6>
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
                        <!-- used_item -->
                        <div class="col-md-6 mb-3">
                            <label for="used_item" class="form-label fw-bold text-dark">ব্যবহৃত আইটেম: <span
                                    class="text-danger">*</span></label>
                            <select name="used_item_id" id="used_item_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($productItems as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                            <input type="number" id="used_quantity" name="used_quantity" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="produced_item_id" class="form-label fw-bold text-dark">উৎপাদিত আইটেম: <span
                                    class="text-danger">*</span></label>
                            <select name="produced_item_id" id="produced_item_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($productItems as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback used-item-error"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark">উৎপাদন পরিমাণ:</label>
                            <input type="number" id="production_quantity" name="production_quantity"
                                placeholder="উৎপাদন পরিমাণ" class="form-control">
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

<script>
    $(document).ready(function() {
        $("#dataCreateModalForm").on("submit", function(e) {
            e.preventDefault();

            // Get available stock and used quantity
            let availableStock = parseFloat($('#available_stock').val()) || 0;
            let usedQuantity = parseFloat($('#used_quantity').val()) || 0;

            // Check if used quantity exceeds available stock
            if (usedQuantity > availableStock) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    text: 'ব্যবহৃত পরিমাণ স্টকের চেয়ে বেশি হতে পারবে না!',
                });
                return false; // Form submission blocked
            }

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('by-product-production.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".invalid-feedback").text("").hide(); // Clear previous errors
                },
                success: function(response) {
                    if (response.success) {
                        $("#dataCreateModalForm")[0].reset();
                        $("#dataCreateModal").modal("hide");

                        window.location.href =
                            "{{ route('by-product-production.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.name) {
                            $(".name-error").text(errors.name[0]).show();
                        }
                        setTimeout(function() {
                            $(".invalid-feedback").fadeOut();
                        }, 3000);
                    } else {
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

        $(document).ready(function() {

            // On item change
            $('#used_item_id').change(function() {
                var itemId = $(this).val();

                if (itemId) {
                    $.ajax({
                        url: '/get-item-stock/' + itemId,
                        type: 'GET',
                        success: function(data) {
                            $('#available_stock').val(data.stock); // show stock
                        },
                        error: function() {
                            $('#available_stock').val(0); // error হলে 0 দেখাবে
                        }
                    });
                } else {
                    $('#available_stock').val(0); // blank select হলে 0
                }
            });

        });


    });
</script>
