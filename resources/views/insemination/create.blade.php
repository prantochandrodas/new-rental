<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <div class="modal-header bg-info">
                <h6 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    হিট প্রদান তথ্য যোগ করুন</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body">
                <form id="dataCreateModalForm" action="javascript:void(0)" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- গবাদি পশু -->
                        <div class="col-md-12 mb-3">
                            <label for="cattel_id" class="form-label fw-bold text-dark">গবাদি পশু: <span
                                    class="text-danger">*</span></label>
                            <select name="cattel_id" id="cattel_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($cattels as $item)
                                    <option value="{{ $item->id }}">{{ $item->code }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback cattel-error"></div>
                        </div>

                        <!-- হিট নং (auto, change kora jabe na) -->
                        <div class="col-md-12 mb-3">
                            <label for="heat_no_display" class="form-label fw-bold text-dark">হিট নং: <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="heat_no_display" class="form-control" readonly
                                placeholder="গবাদি পশু নির্বাচন করলে পেন্ডিং হিট দেখাবে">
                            <input type="hidden" name="heat_id" id="heat_id">
                            <small class="text-danger d-none" id="heat_warning">এই গবাদি পশুর কোনো পেন্ডিং হিট
                                নেই।</small>
                            <div class="invalid-feedback heat-error"></div>
                        </div>

                        <!-- বীজের নাম (semen_information theke select) -->
                        <div class="col-md-12 mb-3">
                            <label for="semen_information_id" class="form-label fw-bold text-dark">বীজের নাম: <span
                                    class="text-danger">*</span></label>
                            <select name="semen_information_id" id="semen_information_id" class="form-control">
                                <option value="">Select One</option>
                                @foreach ($semens as $semen)
                                    <option value="{{ $semen->id }}" data-breed="{{ $semen->breed->name ?? '' }}"
                                        data-percentage="{{ rtrim(rtrim(number_format($semen->semen_percentage, 2), '0'), '.') }}">
                                        {{ $semen->company_name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback semen-error"></div>
                        </div>

                        <!-- ষাঁড়ের নাম (auto, ষাঁড়ের নাম এর জায়গায়) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark">ষাঁড়ের নাম:</label>
                            <input type="text" id="semen_breed_name" class="form-control" readonly
                                placeholder="ষাঁড়ের নাম">
                        </div>

                        <!-- সিমেন % (auto) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-dark">সিমেন %:</label>
                            <input type="text" id="semen_percentage_show" class="form-control" readonly
                                placeholder="সিমেন %">
                        </div>

                        <!-- বীজ প্রদান তারিখ (default: ekhon) -->
                        <div class="col-md-12 mb-3">
                            <label for="date" class="form-label fw-bold text-dark">বীজ প্রদান তারিখ: <span
                                    class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="date" name="date">
                            <div class="invalid-feedback date-error"></div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn submit-btn btn-primary">যোগ করুন</button>
                    </div>
                </form>
            </div>

            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        // Select2 inside modal
        $('#cattel_id').select2({
            dropdownParent: $('#dataCreateModal'),
            placeholder: "Select Please",
            allowClear: true,
            width: '100%'
        });

        // Modal bondho hole form + select2 reset
        $('#dataCreateModal').on('hidden.bs.modal', function() {
            $("#dataCreateModalForm")[0].reset();
            $('#cattel_id').val('').trigger('change');
            $("#dataCreateModalForm .invalid-feedback").text("").hide();
        });

        function setCurrentDateTime() {
            let now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset()); // local time
            $('#date').val(now.toISOString().slice(0, 16));
        }

        function resetHeat() {
            $('#heat_id').val('');
            $('#heat_no_display').val('');
            $('#heat_warning').addClass('d-none');
        }

        function resetSemenInfo() {
            $('#semen_breed_name').val('');
            $('#semen_percentage_show').val('');
        }

        // page load + modal khulle current date set hobe
        setCurrentDateTime();
        $('#dataCreateModal').on('show.bs.modal', function() {
            setCurrentDateTime();
        });

        // Cattel select -> pending heat auto select
        $('#cattel_id').on('change', function() {
            let cattelId = $(this).val();
            resetHeat();

            if (!cattelId) return;

            $.ajax({
                url: '/get-heat-info/' + cattelId,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    let heats = res.data ||
                []; // controller shudhu status=1 (pending) pathay

                    if (heats.length > 0) {
                        // ekadhik thakle sobcheye notun ta
                        let heat = heats.reduce(function(a, b) {
                            return a.id > b.id ? a : b;
                        });
                        $('#heat_id').val(heat.id);
                        $('#heat_no_display').val(heat.heat_no);
                        $('#heat_warning').addClass('d-none');
                    } else {
                        $('#heat_warning').removeClass('d-none');
                    }
                }
            });
        });

        // Semen select -> breed + % show
        $('#semen_information_id').on('change', function() {
            let opt = $(this).find('option:selected');

            if (!$(this).val()) {
                resetSemenInfo();
                return;
            }

            $('#semen_breed_name').val(opt.data('breed') || '');
            $('#semen_percentage_show').val(opt.attr('data-percentage') + ' %');
        });

        // Submit
        $("#dataCreateModalForm").on("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('insemination.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".invalid-feedback").text("").hide();
                },
                success: function(response) {
                    if (response.success) {
                        $("#dataCreateModalForm")[0].reset();
                        $("#dataCreateModal").modal("hide");

                        window.location.href =
                            "{{ route('insemination.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.cattel_id) {
                            $(".cattel-error").text(errors.cattel_id[0]).show();
                        }
                        if (errors.heat_id) {
                            $(".heat-error").text(errors.heat_id[0]).show();
                        }
                        if (errors.semen_information_id) {
                            $(".semen-error").text(errors.semen_information_id[0]).show();
                        }
                        if (errors.date) {
                            $(".date-error").text(errors.date[0]).show();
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
    });
</script>
