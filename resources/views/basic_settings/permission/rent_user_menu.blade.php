{{-- <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
    <input type="checkbox" class="custom-control-input"
        {{ array_search('voucher_management', array_column($menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
        value="voucher_management" name="menu[]" id="voucher_management" style="cursor: pointer !important">
    <label class="custom-control-label" for="voucher_management">
        ভাউচার
    </label>
</div> --}}


{{-- বিতরণ  তথ্য --}}
<div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
    <input type="checkbox" class="custom-control-input"
        {{ array_search('voucher_management', array_column($menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
        value="voucher_management" name="menu[]" id="customSwitchcVoucherManagement" style="cursor: pointer !important">
    <label class="custom-control-label" for="customSwitchcVoucherManagement">ভাউচার</label>
</div>
<div class="row">
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rental-income', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="voucher_management|rental-income" class="submenu-voucher-management" name="sub_menu[]">
            <label>অন্যান্য আয়</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rental-expense', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="voucher_management|rental-expense" class="submenu-voucher-management" name="sub_menu[]">
            <label>ব্যয়</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rental-bill', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="voucher_management|rental-bill" class="submenu-voucher-management" name="sub_menu[]">
            <label>বিল তৈরি</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent-bill-collect', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="voucher_management|rent-bill-collect" class="submenu-voucher-management" name="sub_menu[]">
            <label>বিল গ্রহণ</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rental-pendding-bill', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="voucher_management|rental-pendding-bill" class="submenu-voucher-management" name="sub_menu[]">
            <label>অপেক্ষমান বিল</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('greetings', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="voucher_management|greetings" class="submenu-voucher-management" name="sub_menu[]">
            <label>বার্তা</label>
        </div>
    </div>

</div>


{{-- reports  --}}
<div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
    <input type="checkbox" class="custom-control-input"
        {{ array_search('report_management', array_column($menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
        value="report_management" name="menu[]" id="customSwitchcReportManagement" style="cursor: pointer !important">
    <label class="custom-control-label" for="customSwitchcReportManagement">রিপোর্টস</label>
</div>
<div class="row">
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent-daily-ledger', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="report_management|rent-daily-ledger" class="submenu-report-management" name="sub_menu[]">
            <label>আয় ব্যয় রিপোর্ট</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent-due-report', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="report_management|rent-due-report" class="submenu-report-management" name="sub_menu[]">
            <label>বকেয়া রিপোর্ট</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent-bill-list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="report_management|rent-bill-list" class="submenu-report-management" name="sub_menu[]">
            <label>বিল লিস্ট</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent-cash-accpetance', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="report_management|rent-cash-accpetance" class="submenu-report-management" name="sub_menu[]">
            <label>নগদ গ্রহণ রিপোর্ট</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent-payment-details', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="report_management|rent-payment-details" class="submenu-report-management" name="sub_menu[]">
            <label>পেমেন্টের রিপোর্ট</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent-renter-ledger', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="report_management|rent-renter-ledger" class="submenu-report-management" name="sub_menu[]">
            <label>বাসিন্দা রিপোর্ট</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent-advance-report', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="report_management|rent-advance-report" class="submenu-report-management" name="sub_menu[]">
            <label>অগ্রিম রিপোর্ট</label>
        </div>
    </div>


</div>

{{-- reports  --}}
<div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
    <input type="checkbox" class="custom-control-input"
        {{ array_search('renter_setting', array_column($menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
        value="renter_setting" name="menu[]" id="customSwitchcRenterSettings" style="cursor: pointer !important">
    <label class="custom-control-label" for="customSwitchcRenterSettings"> বাসিন্দা সেটিংস</label>
</div>
<div class="row">
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('leave-details', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="renter_setting|leave-details" class="submenu-renter-setting" name="sub_menu[]">
            <label> বাসিন্দার প্রস্থান</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('additional_renter_entry', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="renter_setting|additional_renter_entry" class="submenu-renter-setting" name="sub_menu[]">
            <label> ভাড়াটিয়া সংযোজন</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('additional_renter_list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="renter_setting|additional_renter_list" class="submenu-renter-setting" name="sub_menu[]">
            <label> ভাড়াটিয়া সংযোজন লিস্ট</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('partial_advance', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="renter_setting|partial_advance" class="submenu-renter-setting" name="sub_menu[]">
            <label> আংশিক অগ্রিম প্রদান</label>
        </div>
    </div>
</div>


<div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
    <input type="checkbox" class="custom-control-input"
        {{ array_search('property-setting', array_column($menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
        value="property-setting" name="menu[]" id="customSwitchcPropertySettings"
        style="cursor: pointer !important">
    <label class="custom-control-label" for="customSwitchcPropertySettings"> প্রপার্টি সেটিং</label>
</div>
<div class="row">
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('property', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="property-setting|property" class="submenu-property-setting" name="sub_menu[]">
            <label>সম্পত্তি</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('floor', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="property-setting|floor" class="submenu-property-setting" name="sub_menu[]">
            <label>ফ্লোর</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('meter', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="property-setting|meter" class="submenu-property-setting" name="sub_menu[]">
            <label>মিটার</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('unit_create', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="property-setting|unit_create" class="submenu-property-setting" name="sub_menu[]">
            <label> ইউনিট এন্ট্রি</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('unit_list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="property-setting|unit_list" class="submenu-property-setting" name="sub_menu[]">
            <label> ইউনিট লিস্ট</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('renter_entry', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="property-setting|renter_entry" class="submenu-property-setting" name="sub_menu[]">
            <label> বাসিন্দা এন্ট্রি</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('renter_list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="property-setting|renter_list" class="submenu-property-setting" name="sub_menu[]">
            <label> বাসিন্দার লিস্ট</label>
        </div>
    </div>

</div>

<div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
    <input type="checkbox" class="custom-control-input"
        {{ array_search('account-setting', array_column($menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
        value="account-setting" name="menu[]" id="customSwitchcAccountSettings" style="cursor: pointer !important">
    <label class="custom-control-label" for="customSwitchcAccountSettings"> অ্যাকাউন্ট সেটিং</label>
</div>
<div class="row">
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('account-category', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|account-category" class="submenu-account-setting" name="sub_menu[]">
            <label>ক্যাটাগরি এন্ট্রি</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('account-head', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|account-head" class="submenu-account-setting" name="sub_menu[]">
            <label>হেড এন্ট্রি</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('fund-list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|fund-list" class="submenu-account-setting" name="sub_menu[]">
            <label>তহবিলের ধরণ</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('fund-balance', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|fund-balance" class="submenu-account-setting" name="sub_menu[]">
            <label>ওপেনিং ব্যালেন্স</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('balance-list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|balance-list" class="submenu-account-setting" name="sub_menu[]">
            <label>তহবিলের বর্তমান ব্যালেন্স</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('transfer_entry', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|transfer_entry" class="submenu-account-setting" name="sub_menu[]">
            <label>তহবিল স্থানান্তর</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('transfer-log', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|transfer-log" class="submenu-account-setting" name="sub_menu[]">
            <label>স্থানান্তর লগ</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('bank_list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|bank_list" class="submenu-account-setting" name="sub_menu[]">
            <label>ব্যাংক</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('account_list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="account-setting|account_list" class="submenu-account-setting" name="sub_menu[]">
            <label>ব্যাংক হিসাব</label>
        </div>
    </div>


</div>


<div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
    <input type="checkbox" class="custom-control-input"
        {{ array_search('software-setting', array_column($menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
        value="software-setting" name="menu[]" id="customSwitchcSoftwareSettings"
        style="cursor: pointer !important">
    <label class="custom-control-label" for="customSwitchcSoftwareSettings"> সফটওয়্যার সেটিংস</label>
</div>
<div class="row">
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent_setting', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="software-setting|rent_setting" class="submenu-software-setting" name="sub_menu[]">
            <label>সেটিংস</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent_user', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="software-setting|rent_user" class="submenu-software-setting" name="sub_menu[]">
            <label>ব্যবহারকারী</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent_user_permission', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="software-setting|rent_user_permission" class="submenu-software-setting" name="sub_menu[]">
            <label>ব্যবহারকারীদের অনুমতি</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent_company_list', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="software-setting|rent_company_list" class="submenu-software-setting" name="sub_menu[]">
            <label>কোম্পানি</label>
        </div>
    </div>
    <div class="col-12 pl-5">
        <div class="custom-control custom-checkbox">
            <input type="checkbox"
                {{ array_search('rent_system_settings', array_column($sub_menu_permission, 'menu_slug')) !== false ? "checked=''" : '' }}
                value="software-setting|rent_system_settings" class="submenu-software-setting" name="sub_menu[]">
            <label>সিস্টেম সেটিংস</label>
        </div>
    </div>



</div>




<script>
    $('#customSwitchcVoucherManagement').click(function(event) {

        if (this.checked) {
            // Iterate each checkbox
            $('.submenu-voucher-management:checkbox').each(function() {
                this.checked = true;
            });
        } else {
            $('.submenu-voucher-management:checkbox').each(function() {
                this.checked = false;
            });
        }
    });
    $('#customSwitchcReportManagement').click(function(event) {

        if (this.checked) {
            // Iterate each checkbox
            $('.submenu-report-management:checkbox').each(function() {
                this.checked = true;
            });
        } else {
            $('.submenu-report-management:checkbox').each(function() {
                this.checked = false;
            });
        }
    });
    $('#customSwitchcRenterSettings').click(function(event) {

        if (this.checked) {
            // Iterate each checkbox
            $('.submenu-renter-setting:checkbox').each(function() {
                this.checked = true;
            });
        } else {
            $('.submenu-renter-setting:checkbox').each(function() {
                this.checked = false;
            });
        }
    });
    $('#customSwitchcPropertySettings').click(function(event) {

        if (this.checked) {
            // Iterate each checkbox
            $('.submenu-property-setting:checkbox').each(function() {
                this.checked = true;
            });
        } else {
            $('.submenu-property-setting:checkbox').each(function() {
                this.checked = false;
            });
        }
    });
    $('#customSwitchcAccountSettings').click(function(event) {

        if (this.checked) {
            // Iterate each checkbox
            $('.submenu-account-setting:checkbox').each(function() {
                this.checked = true;
            });
        } else {
            $('.submenu-account-setting:checkbox').each(function() {
                this.checked = false;
            });
        }
    });
    $('#customSwitchcSoftwareSettings').click(function(event) {

        if (this.checked) {
            // Iterate each checkbox
            $('.submenu-software-setting:checkbox').each(function() {
                this.checked = true;
            });
        } else {
            $('.submenu-software-setting:checkbox').each(function() {
                this.checked = false;
            });
        }
    });
</script>
