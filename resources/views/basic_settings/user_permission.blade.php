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
                                            <input type="checkbox" class="custom-control-input" value="income"
                                                name="menu[]" id="income" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="income">Income</label>
                                        </div>

                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="expense"
                                                name="menu[]" id="expense" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="expense">Expense</label>
                                        </div>

                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="accounts"
                                                name="menu[]" id="customSwitch2" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="customSwitch2">Accounts</label>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 pl-5">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="accounts|report" class="submenu-2"
                                                        name="sub_menu[]">
                                                    <label>Report</label>
                                                </div>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="accounts|account-main-head"
                                                        class="submenu-2" name="sub_menu[]">
                                                    <label>Account Main Head</label>
                                                </div>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="accounts|account-sub-head"
                                                        class="submenu-2" name="sub_menu[]">
                                                    <label>Account Sub Head</label>
                                                </div>

                                            </div>
                                        </div>

                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="fund_transfer"
                                                name="menu[]" id="fund_transfer" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="fund_transfer">Fund Transfer</label>
                                        </div>
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="bank_info"
                                                name="menu[]" id="bank_info" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="bank_info">Bank Inforamtion</label>
                                        </div>
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="fund"
                                                name="menu[]" id="fund" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="fund">Fund Management</label>
                                        </div>
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" value="basic_settings"
                                                name="menu[]" id="basic_settings" style="cursor: pointer !important">
                                            <label class="custom-control-label" for="basic_settings">সফটওয়্যার
                                                সেটিংস</label>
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

        $('#customSwitch2').click(function(event) {
            alert('hi');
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
