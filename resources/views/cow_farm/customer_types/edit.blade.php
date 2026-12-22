<div class="modal-header bg-info">
    <h6 class="modal-title">ডিস্ট্রিবিউশন পার্টি টাইপ</h6>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <form action="{{ route('customer_types.update', $customerType->id) }}" method="POST" id="edit-form">
        @csrf
        @method('PUT')
        <input type="hidden" name="id" id="edit_id">
        <div class="modal-body">
            <div class="mb-3">
                <label for="edit_distribution_party_id" class="form-label">ডিস্ট্রিবিউশন পার্টি টাইপ</label>
                <select name="distribution_party_id" id="edit_distribution_party_id" class="form-control" required>
                    <option value="" disabled>একটি নির্বাচন করুন</option>
                    @foreach ($distributionParties as $party)
                        @if ($party->status == 1)
                            <option value="{{ $party->id }}"
                                {{ old('distribution_party_id', $customerType->distribution_party_id ?? '') == $party->id ? 'selected' : '' }}>
                                {{ $party->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">নাম</label>
                <input type="text" class="form-control" value="{{ $customerType->name ? $customerType->name : '' }}"
                    id="edit_name" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ফোন নম্বর</label>
                <input type="text" class="form-control"
                    value="{{ $customerType->number ? $customerType->number : '' }}" id="edit_number" name="number"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label">ঠিকানা </label>
                <input type="text" value="{{ $customerType->address ? $customerType->address : '' }}"
                    class="form-control" id="edit_address" name="address" required>
            </div>
            <div class="mb-3 daily_milk_amount" style="display: none;">
                <label class="form-label">দৈনিক ডেলিভারির পরিমাণ</label>
                <input type="number" class="form-control" id="edit_daily_milk_amount" name="daily_milk_amount"
                    value="{{ $customerType->daily_delivery_amount ? $customerType->daily_delivery_amount : 0 }}">
            </div>

            <!-- Shop Name and Address fields (hidden by default) -->
            <div class="mb-3 edit-shop-fields" style="display: none;">
                <label class="form-label">দোকানের নাম</label>
                <input type="text" class="form-control" id="edit_shop_name" name="shop_name"
                    value="{{ $customerType->shop_name ? $customerType->shop_name : '' }}">
            </div>
            <div class="mb-3 edit-shop-fields" style="display: none;">
                <label class="form-label">দোকানের ঠিকানা</label>
                <input type="text" class="form-control" id="edit_shop_address" name="shop_address"
                    value="{{ $customerType->shop_address ? $customerType->shop_address : '' }}">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-bs-dismiss="modal">বন্ধ করুন</button>
            <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
        </div>
    </form>
</div>

<!-- jQuery and Bootstrap JS (order matters) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- For Bootstrap 4: -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- Or for Bootstrap 5 with jQuery support if available -->

<script>
    $(document).ready(function() {
        const shopFields = $('.edit-shop-fields');

        function toggleShopFields() {
            let selectedPartyType = $('#edit_distribution_party_id').val();
            console.log("Selected Party Type:", selectedPartyType);

            if (selectedPartyType == 3) {
                shopFields.show();
            } else {
                shopFields.hide();
            }

            if (selectedPartyType == 6) {
                $('.daily_milk_amount').show();
                $('.daily_milk_amount input').prop('required', true)
            } else {
                $('.daily_milk_amount').hide();
                $('.daily_milk_amount input').prop('required', false);
            }
        }

        // Run when the page loads (in case the field has a pre-selected value)
        toggleShopFields();

        // Run when the select box value changes
        $('#edit_distribution_party_id').on('change', function() {
            toggleShopFields();
        });
    });
</script>
