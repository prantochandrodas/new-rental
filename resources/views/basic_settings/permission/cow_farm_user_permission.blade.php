@extends('layouts.app')

@section('content')
    <div class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            User Permission
                        </h3>
                    </div> <!-- /.card-body -->
                    <div class="card-body p-5">
                        <form action="{{ url('save-permission') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="user">User</label>
                                <select name="role" id="role" class="form-control"
                                    onchange="select_menu(this.value)">
                                    <option value="">Select One</option>
                                    <option value="Admin">Admin</option>
                                    <option value="SuperAdmin">Super Admin</option>
                                    <option value="Accounts">Accounts</option>
                                    <option value="OfficeExecutive">Office Executive</option>
                                    <!--<option value="SiteManager">Site Manager</option>-->
                                </select>
                            </div>

                            <div class="card card-info card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        Select Your Accessable Menu
                                    </h3>
                                </div>
                                <div class="card-body pl-5">
                                    <div class="w-100 text-right">
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="hrm"
                                                name="menu[]" id="select-all" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="select-all">Select All</label>
                                        </div>
                                    </div>


                                    <div id="body" class="w-100">

                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="milk-production"
                                                name="menu[]" id="customSwitchcProductionInfo"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label" for="customSwitchcProductionInfo">উৎপাদন
                                                তথ্য</label>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="milk-production|cattel-milk-production"
                                                        class="submenu-milk-production" name="sub_menu[]">
                                                    <label>পশুর দুধ উৎপাদন তথ্য এন্ট্রি </label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="milk-production|cattel-milk-production-list"
                                                        class="submenu-milk-production" name="sub_menu[]">
                                                    <label>পশুর দুধ উৎপাদন তালিকা</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="milk-production|by_product_production"
                                                        class="submenu-milk-production" name="sub_menu[]">
                                                    <label>উপজাত পণ্য উৎপাদন তালিকা</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="milk-production|milk-production-entries"
                                                        class="submenu-milk-production" name="sub_menu[]">
                                                    <label>উৎপাদনের এন্ট্রি</label>
                                                </div>
                                            </div>


                                        </div>


                                        {{-- বিতরণ তথ্য --}}
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="distributabion-info"
                                                name="menu[]" id="customSwitchcDistributabionInfo"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label" for="customSwitchcDistributabionInfo">বিতরণ
                                                তথ্য</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="distributabion-info|milk_sale"
                                                        class="submenu-distributabion-info" name="sub_menu[]">
                                                    <label>সেল অ্যাড</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="distributabion-info|milk_sale_list"
                                                        class="submenu-distributabion-info" name="sub_menu[]">
                                                    <label>সেল লিস্ট</label>
                                                </div>
                                            </div>


                                        </div>

                                        {{-- স্টক --}}
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="stock"
                                                name="menu[]" id="stock" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="stock">
                                                স্টক
                                            </label>
                                        </div>


                                        {{-- ভাউচার  --}}

                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="cowfarm_voucher"
                                                name="menu[]" id="customSwitchcowfarmVoucher"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label"
                                                for="customSwitchcowfarmVoucher">ভাউচার</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_voucher|cowfarm_income"
                                                        class="submenu-cowfarm-voucher" name="sub_menu[]">
                                                    <label>অন্যান্য আয় </label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_voucher|cowfarm_expense"
                                                        class="submenu-cowfarm-voucher" name="sub_menu[]">
                                                    <label>ব্যয়</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_voucher|cowfarm_pendding_bill"
                                                        class="submenu-cowfarm-voucher" name="sub_menu[]">
                                                    <label>
                                                        অপেক্ষমান বিল
                                                    </label>
                                                </div>
                                            </div>

                                        </div>
                                        {{-- বিল  --}}

                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="cowfarm_bill"
                                                name="menu[]" id="customSwitchcowfarmBill"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label" for="customSwitchcowfarmBill">বিল</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_bill|opening_due_balance"
                                                        class="submenu-cowfarm-bill" name="sub_menu[]">
                                                    <label>ওপেনিং বকেয়া ব্যালেন্স এন্ট্রি</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_bill|due_bill_print"
                                                        class="submenu-cowfarm-bill" name="sub_menu[]">
                                                    <label>বকেয়া বিল প্রিন্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_bill|due_bill_payment"
                                                        class="submenu-cowfarm-bill" name="sub_menu[]">
                                                    <label>বকেয়া বিল গ্রহণ</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_bill|bill_payment_list"
                                                        class="submenu-cowfarm-bill" name="sub_menu[]">
                                                    <label>বিল গ্রহণ লিস্ট</label>
                                                </div>
                                            </div>


                                        </div>



                                        {{-- cow farm management  --}}
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="cattel_management"
                                                name="menu[]" id="customSwitchCatellManagement"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label" for="customSwitchCatellManagement">গবাদি
                                                পশু
                                                ব্যবস্থাপনা</label>
                                        </div>


                                        <div class="row">

                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cattel_management|cattel"
                                                        class="submenu-cattel-management" name="sub_menu[]">
                                                    <label>গবাদি পশু লিস্ট </label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cattel_management|cattel_child"
                                                        class="submenu-cattel-management" name="sub_menu[]">
                                                    <label>গবাদি পশুর বাচ্চার তালিকা</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cattel_management|cattel_sale"
                                                        class="submenu-cattel-management" name="sub_menu[]">
                                                    <label>গবাদি পশু বিক্রয় লিস্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cattel_management|cattel_death_list"
                                                        class="submenu-cattel-management" name="sub_menu[]">
                                                    <label> গবাদি পশু মৃত্যু তালিকা</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cattel_management|cattel_category"
                                                        class="submenu-cattel-management" name="sub_menu[]">
                                                    <label>গবাদি পশু লিঙ্গ/প্রকারভেদ</label>
                                                </div>
                                            </div>

                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cattel_management|cattel_breed"
                                                        class="submenu-cattel-management" name="sub_menu[]">
                                                    <label>গবাদি পশু জাত </label>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- cow farm management  --}}
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input"
                                                value="cattel_feed_management" name="menu[]"
                                                id="customSwitchCatellFeedManagement" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="customSwitchCatellFeedManagement">পশু
                                                খাদ্য ব্যবস্থাপনা</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cattel_feed_management|cattel"
                                                        class="submenu-cattel-feed-management" name="sub_menu[]">
                                                    <label>দৈনিক খাদ্য রেকর্ড</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cattel_feed_management|food_consume_list"
                                                        class="submenu-cattel-feed-management" name="sub_menu[]">
                                                    <label>খাদ্য গ্রহণ তালিকা</label>
                                                </div>
                                            </div>

                                        </div>
                                        {{-- cow vaccine management  --}}
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input"
                                                value="cattel_vaccine_management" name="menu[]"
                                                id="customSwitchCatellVaccineManagement"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label" for="customSwitchCatellVaccineManagement">
                                                পশু ভ্যাকসিন ব্যবস্থাপনা</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cattel_vaccine_management|vaccine_record_entry"
                                                        class="submenu-cattel-vaccine-management" name="sub_menu[]">
                                                    <label>ভ্যাকসিন প্রদান রেকর্ড এন্ট্রি</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cattel_vaccine_management|vaccine_record_list"
                                                        class="submenu-cattel-vaccine-management" name="sub_menu[]">
                                                    <label>ভ্যাকসিন প্রদান তালিকা</label>
                                                </div>
                                            </div>


                                        </div>

                                        {{-- ইনভেনটরি ব্যবস্থাপনা  --}}

                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input"
                                                value="inventory_management" name="menu[]"
                                                id="customSwitchInventoryManagement" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="customSwitchInventoryManagement">
                                                ইনভেনটরি ব্যবস্থাপনা</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="inventory_management|purchase_requsition"
                                                        class="submenu-inventory-management" name="sub_menu[]">
                                                    <label>ক্রয় রিকুইজিশন</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="inventory_management|requsition_list"
                                                        class="submenu-inventory-management" name="sub_menu[]">
                                                    <label>রিকুইজিশন লিস্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="inventory_management|item_list"
                                                        class="submenu-inventory-management" name="sub_menu[]">
                                                    <label>আইটেম লিস্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="inventory_management|item_category"
                                                        class="submenu-inventory-management" name="sub_menu[]">
                                                    <label>আইটেম ক্যাটাগরি</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="inventory_management|item_unit"
                                                        class="submenu-inventory-management" name="sub_menu[]">
                                                    <label>আইটেম ইউনিট</label>
                                                </div>
                                            </div>
                                        </div>


                                        {{--
                                    রিপোর্ট
                                      --}}

                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="cowfarm_report"
                                                name="menu[]" id="customSwitchcowfarmReport"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label"
                                                for="customSwitchcowfarmReport">রিপোর্ট</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_report|cattel_report"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>গবাদি পশু প্রোফাইল</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_report|cattel_ledger"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label> গবাদি পশু লেজার</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_report|production_report"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>উৎপাদন রিপোর্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_report|production_and_distributation_report"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>উৎপাদন ও বিতরণ রিপোর্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_report|customer_ledger"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>ক্রেতা লেজার</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_report|customer_due_report"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>বকেয়া রিপোর্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_report|due_sale_report"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>বকেয়া পণ্য বিক্রয় রিপোর্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_report|cash_sale_report"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>নগদ বিক্রয় রিপোর্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_report|dairy_farm_cash_accaptence"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>নগদ গ্রহণ রিপোর্ট</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_report|cow_farm_ledger"
                                                        class="submenu-cowfarm-report" name="sub_menu[]">
                                                    <label>আয় ব্যয় রিপোর্ট</label>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- অ্যাকাউন্ট সেটিং --}}
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input"
                                                value="cowfarm_account_settings" name="menu[]"
                                                id="customSwitchcowfarmAccountSettings"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label"
                                                for="customSwitchcowfarmAccountSettings">অ্যাকাউন্ট
                                                সেটিং</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_account_category"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label> ক্যাটাগরি এন্ট্রি</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_account_head"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label> হেড এন্ট্রি</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_fund_list"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label> তহবিলের ধরণ</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_opening_balance"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label> ওপেনিং ব্যালেন্স </label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_current_balance"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label> তহবিলের বর্তমান ব্যালেন্স </label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_fund_trasfer"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label> তহবিল স্থানান্তর </label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_transfer_log"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label>স্থানান্তর লগ</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_bank_list"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label>ব্যাংক</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_account_settings|cowfarm_account_list"
                                                        class="submenu-cowfarm-account-settings" name="sub_menu[]">
                                                    <label>ব্যাংক হিসাব</label>
                                                </div>
                                            </div>

                                        </div>


                                        {{-- সফটওয়্যার সেটিংস --}}
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input"
                                                value="cowfarm_software_settings" name="menu[]"
                                                id="customSwitchcowfarmSoftwareSettings"
                                                style="cursor: pointer !important">
                                            <label class="custom-control-label"
                                                for="customSwitchcowfarmSoftwareSettings">সফটওয়্যার সেটিংস</label>
                                        </div>


                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_software_settings|production_schedule_add"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label> উৎপাদন সূচী এড</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_software_settings|distribution_parties"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label> পার্টি টাইপ এড</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_software_settings|customer_types"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>কাস্টমার এড</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_software_settings|product_items"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>পণ্য এড</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_software_settings|stock_adjustment_type"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>স্টক টাইপ এড</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_software_settings|supplier_type"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>সরবরাহকারীর ধরণ</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_software_settings|cattel_suppliers"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>সরবরাহকারী</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="cowfarm_software_settings|cowfarm_user"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>ব্যবহারকারী</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_software_settings|cowfarm_user_permission"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>ব্যবহারকারীদের অনুমতি</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_software_settings|cowfarm_company"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>কোম্পানি</label>
                                                </div>
                                            </div>
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        value="cowfarm_software_settings|cowfarm_systemsetting"
                                                        class="submenu-cowfarm-software-settings" name="sub_menu[]">
                                                    <label>সিস্টেম সেটিং</label>
                                                </div>
                                            </div>



                                        </div>

                                    </div>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary m-5"><i class="fa fa-check"></i>
                                        Submit</button>
                                </div>
                            </div>
                        </form>
                    </div><!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script type="text/javascript">
        function select_menu(role) {
            //alert(user_id);
            url = '{{ url('select-user-menu') }}';
            url = url + '/' + role;
            //alert(url);
            $.ajax({
                cache: false,
                type: "GET",
                error: function(xhr) {
                    alert("An error occurred: " + xhr.status + " " + xhr.statusText);
                },
                url: url,
                success: function(response) {
                    $('#body').html(response);
                }
            })
        }

        $('#select-all').click(function(event) {
            if (this.checked) {
                // Iterate each checkbox
                $(':checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $(':checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchcProductionInfo').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-milk-production:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-milk-production:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchInventoryManagement').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-inventory-management:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-inventory-management:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchCatellVaccineManagement').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-cattel-vaccine-management:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-cattel-vaccine-management:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchCatellFeedManagement').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-cattel-feed-management:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-cattel-feed-management:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitch2').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-2:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-2:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchcowfarmSoftwareSettings').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-cowfarm-software-settings:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-cowfarm-software-settings:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchcowfarmBill').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-cowfarm-bill:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-cowfarm-bill:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchcowfarmAccountSettings').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-cowfarm-account-settings:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-cowfarm-account-settings:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchcowfarmReport').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-cowfarm-report:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-cowfarm-report:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchcDistributabionInfo').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-distributabion-info:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-distributabion-info:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchCatellManagement').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-cattel-management:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-cattel-management:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
        $('#customSwitchcowfarmVoucher').click(function(event) {

            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-cowfarm-voucher').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-cowfarm-voucher').each(function() {
                    this.checked = false;
                });
            }
        });

        $('#site-manager').click(function(event) {
            if (this.checked) {
                // Iterate each checkbox
                $('.submenu-3:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.submenu-3:checkbox').each(function() {
                    this.checked = false;
                });
            }
        });
    </script>
@endsection
