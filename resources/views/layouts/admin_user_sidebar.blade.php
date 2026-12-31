<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('home') }}" class="brand-link text-center">
        <b>{{ Session::get('company_name') }}</b>
    </a>
    @php
        $user = auth()->user()->id;
        $userInstance = App\Models\User::find($user);
    @endphp

    @php

        use App\Models\MenuPermission;
        use App\Models\SubMenuPermission;

        $user = auth()->user()->role;
        $userInstance = App\Models\User::find($user);

        $menu_permission = MenuPermission::where('role', $user)->get()->toArray();

        $sub_menu_permission = SubMenuPermission::where('role', $user)->get()->toArray();

    @endphp

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('image/admin_layout/avatar5.png') }}" class="img-thumbnail elevation-2"
                    alt="Admin Photo">
            </div>

            <div class="info">
                <a href="#" class="d-block">
                    <b class="text-info">{{ auth()->user()->name ? auth()->user()->name : '' }}</b>
                    <br />@<small class="text-success">{{ auth()->user()->role ? auth()->user()->role : '' }}</small>
                </a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('home') }}"
                        class="nav-link {{ isset($main_menu) && $main_menu == 'home' ? 'active' : '' }} ">
                        <i class="fas fa-home fa-lg "></i>
                        <p>
                            হোম
                        </p>
                    </a>
                </li>

                @if (Session::has('company_id'))
                    @if (session('company_id') == 2)
                        @if (array_search('milk-production', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'milk-production' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'milk-production' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-industry"></i>
                                    <p>
                                        উৎপাদন তথ্য
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">

                                    @if (array_search('cattel-milk-production', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-milk-production') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel-milk-production' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> পশুর দুধ উৎপাদন তথ্য এন্ট্রি</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cattel-milk-production-list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-milk-production-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel-milk-production-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>পশুর দুধ উৎপাদন তালিকা</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('by_product_production', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('by-product-production.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'by_product_production' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> উপজাত পণ্য উৎপাদন তালিকা</p>
                                            </a>
                                        </li>
                                    @endif
                                    {{-- @if (array_search('milk-production-entries', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('milk-production-entries.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'milk-production-entries' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> উৎপাদনের এন্ট্রি</p>
                                            </a>
                                        </li>
                                    @endif --}}
                                </ul>
                            </li>
                        @endif
                        @if (array_search('distributabion-info', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'distributabion-info' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'distributabion-info' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-box"></i>
                                    <p>
                                        বিতরণ তথ্য
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('milk_sale', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('milk_sales.create') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'milk_sale' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>সেল অ্যাড</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('milk_sale_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('milk_sales.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'milk_sale_list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>সেল লিস্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a href="{{ route('product-order.create') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'product_order' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>উপজাত পণ্য অর্ডার</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('product-order.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'product_order_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>উপজাত পণ্য অর্ডার তালিকা</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        @if (array_search('stock', array_column($menu_permission, 'menu_slug')) !== false)
                            <li class="nav-item {{ isset($main_menu) && $main_menu == 'stock' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'stock' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-warehouse"></i>
                                    <p>
                                        স্টক
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li>
                                        <a href="{{ route('milk_adjust_entries.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'milkadjustentry' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>স্টক এডজাষ্টমেন্ট এন্ট্রি</p>
                                        </a>
                                    </li>

                                </ul>
                            </li>
                        @endif

                        @php
                            $hasVoucherAccess =
                                in_array('cowfarm_income', array_column($sub_menu_permission, 'menu_slug')) ||
                                in_array('cowfarm_expense', array_column($sub_menu_permission, 'menu_slug')) ||
                                in_array('cowfarm_pendding_bill', array_column($sub_menu_permission, 'menu_slug'));
                        @endphp
                        @if ($hasVoucherAccess)
                            <li class="nav-item {{ isset($main_menu) && $main_menu == 'voucher' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'voucher' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-receipt"></i>
                                    <p>
                                        ভাউচার
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('cowfarm_income', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('income-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'income-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>অন্যান্য আয়</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('cowfarm_expense', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('expense-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'expense-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যয়</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('cowfarm_pendding_bill', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('pendding_bills') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'pendding_bill' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    অপেক্ষমান বিল
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        @if (array_search('cowfarm_bill', array_column($menu_permission, 'menu_slug')) !== false)
                            <li class="nav-item {{ isset($main_menu) && $main_menu == 'bill' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'bill' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-file-invoice"></i>
                                    <p>
                                        বিল
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('opening_due_balance', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('opening-due.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'opening_due_balance' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ওপেনিং বকেয়া ব্যালেন্স এন্ট্রি</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('due_bill_print', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('due-bill-print') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'due_bill_print' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>বকেয়া বিল প্রিন্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('due_bill_payment', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('due-bill-payment-index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'due_bill_payment' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>বকেয়া বিল গ্রহণ</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('bill_payment_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('payment-list.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'payment_list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    বিল গ্রহণ লিস্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a href="{{ route('product-order-payment.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'product_order_payment_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>
                                                অর্ডার পেমেন্ট তালিকা</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif
                        @if (array_search('cattel_management', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'cattel_management' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'cattel_management' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-file-invoice"></i>
                                    <p>
                                        গবাদি পশু ব্যবস্থাপনা
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('cattel', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>গবাদি পশু লিস্ট </p>
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a href="{{ route('lactation-record.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'lactation_record' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>গবাদি পশু ল্যাক্টেশন রেকর্ড</p>
                                        </a>
                                    </li>
                                    {{-- @if (array_search('heat_list', array_column($sub_menu_permission, 'menu_slug')) !== false) --}}
                                    <li>
                                        <a href="{{ route('heat.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'heat_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>গবাদি পশুর হিট রেকর্ড</p>
                                        </a>
                                    </li>
                                    {{-- @endif --}}
                                    {{-- @if (array_search('vaccine_record_list', array_column($sub_menu_permission, 'menu_slug')) !== false) --}}
                                    <li>
                                        <a href="{{ route('insemination.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'insemination_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>গবাদি পশুর বীজ প্রদান রেকর্ড</p>
                                        </a>
                                    </li>
                                    {{-- @endif --}}

                                    <li>
                                        <a href="{{ route('pregnancy-confirmed.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'pregnancy_confirmed_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>গর্ভধারণ নিশ্চিত তালিকা</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pregnancy-miscarriage.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'miscarriage_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>গর্ভপাতের তালিকা</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('delivered-list.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'delivered_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>প্রসব সম্পন্ন তালিকা</p>
                                        </a>
                                    </li>
                                    @if (array_search('cattel_child', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-child.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_child' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>গবাদি পশুর বাচ্চার তালিকা</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cattel_sale', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-sale.create') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_sale_create' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>গবাদি পশু বিক্রয় </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cattel_sale', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-sale.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_sale' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>গবাদি পশু বিক্রয় লিস্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a href="{{ route('cattel.sale.payment.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_sale_payment_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>গবাদি পশু বিক্রয় পেমেন্ট লিস্ট</p>
                                        </a>
                                    </li>
                                    @if (array_search('cattel_death_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-death-list.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_death_list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> গবাদি পশু মৃত্যু তালিকা</p>
                                            </a>
                                        </li>
                                    @endif

                                    <li>
                                        <a href="{{ route('semen-information.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'semen_information' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>গবাদি পশুর বীজের তথ্য</p>
                                        </a>
                                    </li>

                                </ul>
                            </li>
                        @endif
                        @if (array_search('cattel_feed_management', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'animal_feed_management' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'animal_feed_management' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-file-invoice"></i>
                                    <p>
                                        পশু খাদ্য ব্যবস্থাপনা
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('daily_feed_entry', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('daily-feed-entry') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'daily-feed-entry' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> খাদ্য প্রদান </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('food_consume_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('food-consume-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'feed-consume-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>খাদ্য প্রদান তালিকা</p>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        @if (array_search('cattel_vaccine_management', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'cattel_vaccine_management' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'cattel_vaccine_management' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-file-invoice"></i>
                                    <p>
                                        পশু ভ্যাকসিন ব্যবস্থাপনা
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('vaccine_record_entry', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('vaccine-record-entry') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'vaccine_record_entry' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ভ্যাকসিন প্রদান রেকর্ড এন্ট্রি</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('vaccine_record_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('vaccine-record-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'vaccine_record_list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ভ্যাকসিন প্রদান তালিকা</p>
                                            </a>
                                        </li>
                                    @endif

                                </ul>
                            </li>
                        @endif



                        @if (array_search('inventory_management', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'inventory_management' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'inventory_management' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-file-invoice"></i>
                                    <p>
                                        ইনভেনটরি ব্যবস্থাপনা
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('purchase_requsition', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('item-purchase-requisition.create') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'item_purchase_requsition' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ক্রয় রিকুইজিশন</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('requsition_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('purchase-pendding-requisition.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'purchase_pendding_requsition' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>রিকুইজিশন লিস্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a href="{{ route('purchase.order.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'purchase_order_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>ক্রয় আদেশ লিস্ট</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('purchase.mrr.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'purchase_mrr_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>ক্রয় বিল লিস্ট</p>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('purchase.bill.payment.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'purchase_bill_payment_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>ক্রয় বিল পেমেন্ট লিস্ট</p>
                                        </a>
                                    </li>
                                    {{-- <li>
                                        <a href="{{ route('purchase-bill.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'purchase_bill_list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>ক্রয় বিল লিস্ট</p>
                                        </a>
                                    </li> --}}

                                    @if (array_search('item_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('item.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'item' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>আইটেম লিস্ট</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('item_category', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('item-category.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'item_category' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>আইটেম ক্যাটাগরি</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('item_unit', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('item-unit.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'item_unit' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>আইটেম ইউনিট</p>
                                            </a>
                                        </li>
                                    @endif

                                </ul>
                            </li>
                        @endif


                        @if (array_search('cowfarm_report', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'milk_sales_report' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'milk_sales_report' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-chart-line"></i>
                                    <p>
                                        রিপোর্ট
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('cattel_report', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-report') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_report' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> গবাদি পশু প্রোফাইল</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cattel_ledger', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel_ledger') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_ledger' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> গবাদি পশু লেজার</p>
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a href="{{ route('item-stock.report') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'item_stock_report' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p> পণ্য স্টক রিপোর্ট</p>
                                        </a>
                                    </li>
                                    {{-- @if (array_search('production_report', array_column($sub_menu_permission, 'menu_slug')) !== false) --}}
                                    <li>
                                        <a href="{{ route('inventory-stock.report') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'inventory_stock_report' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p> ইনভেনটরি ষ্টক রিপোর্ট</p>
                                        </a>
                                    </li>
                                    {{-- @endif --}}
                                    @if (array_search('production_report', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('milk-production-entries.report') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'milk-production-entries_report' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> উৎপাদন রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('production_and_distributation_report', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('production-sale.report') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'production-sale-report' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> উৎপাদন ও বিতরণ রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('customer_ledger', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('customer.ledger') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'customer-ledger' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ক্রেতা লেজার</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('customer_due_report', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('customer.due.report') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'customer-due-report' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>বকেয়া রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('due_sale_report', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('due-sale.report') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'due-sale-report' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>বকেয়া পণ্য বিক্রয় রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cash_sale_report', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cash-sale.report') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cash-sale-report' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>নগদ বিক্রয় রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('dairy_farm_cash_accaptence', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('dairy-farm-cash-accaptence') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'dairy_farm_accpetance' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>নগদ গ্রহণ রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cow_farm_ledger', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('cow_farm_ledger') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cow-farm-ledger' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>আয় ব্যয় রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    <li class="nav-item">
                                        <a href="{{ route('supplier_ledger') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'supplier_ledger' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>সরবরাহকারী লেজার</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        @if (array_search('cowfarm_account_settings', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'accounts' ? 'menu-open active' : '' }}">
                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'accounts' ? 'active' : '' }} ">
                                    <i class="nav-icon fa fa-dollar-sign"></i>
                                    <p>
                                        অ্যাকাউন্ট সেটিং
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('cowfarm_account_category', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li
                                            class="nav-item {{ request()->is('account-category') ? 'menu-open' : '' }}">
                                            <a href="{{ route('account-category') }}"
                                                class="nav-link {{ request()->is('account-category') ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> ক্যাটাগরি এন্ট্রি</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('cowfarm_account_head', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item {{ request()->is('account-head') ? 'menu-open' : '' }}">
                                            <a href="{{ route('account-head') }}"
                                                class="nav-link {{ request()->is('account-head') ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> হেড এন্ট্রি</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('cowfarm_fund_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('fund-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'fund-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>তহবিলের ধরণ</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cowfarm_opening_balance', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('fund-balance-entry') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'fund-balance' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ওপেনিং ব্যালেন্স </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cowfarm_current_balance', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('balance-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'balance-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>তহবিলের বর্তমান ব্যালেন্স</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cowfarm_fund_trasfer', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('fund-transfer') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'transfer_entry' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>তহবিল স্থানান্তর</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cowfarm_transfer_log', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('transfer-log') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'transfer-log' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>স্থানান্তর লগ</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cowfarm_bank_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('bank-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'bank_list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যাংক</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cowfarm_account_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('account-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'account_list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যাংক হিসাব</p>
                                            </a>
                                        </li>
                                    @endif

                                </ul>
                            </li>
                        @endif

                        @if (array_search('cowfarm_software_settings', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'basic_settings' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'basic_settings' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-cogs"></i>
                                    <p>
                                        সফটওয়্যার সেটিংস
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('production_schedule_add', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('daily_milks.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'daily-milk-production-schedule' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    {{-- দৈনিক দুধ উৎপাদনের সময়সূচী --}}
                                                    উৎপাদন সূচী এড
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('distribution_parties', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('distribution_parties.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'distribution_parties' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p> পার্টি টাইপ এড</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('customer_types', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('customer_types.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'customer_types' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>কাস্টমার এড</p>
                                            </a>
                                        </li>
                                    @endif
                                    {{-- পণ্য ইউনিট ও পণ্য এড মেনু আপাতত বন্ধ
                                    <li>
                                        <a href="{{ route('product-unit.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'product_unit' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>পণ্য ইউনিট</p>
                                        </a>
                                    </li>
                                    @if (array_search('product_items', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('product-items.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'product_items' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>পণ্য এড</p>
                                            </a>
                                        </li>
                                    @endif
                                    --}}

                                    @if (array_search('stock_adjustment_type', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('stock-adjustment-type.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'stock-adjustment-type' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>স্টক টাইপ এড</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('supplier_type', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('supplier-type.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'supplier_type' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>সরবরাহকারীর ধরণ</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cattel_suppliers', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-supplier.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_supplier' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>সরবরাহকারী</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (auth()->user()->role == 'SuperAdmin')

                                        <li>
                                            <a href="{{ route('user-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'user' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যবহারকারী</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('user-permission') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'user-permission' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যবহারকারীদের অনুমতি</p>
                                            </a>
                                        </li>
                                    @else
                                        @if (array_search('cowfarm_user', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                            <li>
                                                <a href="{{ route('user-list') }}"
                                                    class="nav-link {{ isset($child_menu) && $child_menu == 'user' ? 'active' : '' }}">
                                                    <i class="far fa-circle nav-icon"></i>
                                                    <p>ব্যবহারকারী</p>
                                                </a>
                                            </li>
                                        @endif
                                        @if (array_search('cowfarm_user_permission', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                            <li>
                                                <a href="{{ route('user-permission') }}"
                                                    class="nav-link {{ isset($child_menu) && $child_menu == 'user-permission' ? 'active' : '' }}">
                                                    <i class="far fa-circle nav-icon"></i>
                                                    <p>ব্যবহারকারীদের অনুমতি</p>
                                                </a>
                                            </li>
                                        @endif
                                    @endif

                                    @if (array_search('cowfarm_company', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('company-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'company-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>কোম্পানি</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cattel_category', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-category.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_category' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>গবাদি পশু লিঙ্গ/প্রকারভেদ</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('cattel_breed', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('cattel-breed.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cattel_breed' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>গবাদি পশুর জাত</p>
                                            </a>
                                        </li>
                                    @endif
                                    {{-- @if (array_search('cattel_breed', array_column($sub_menu_permission, 'menu_slug')) !== false) --}}
                                    <li>
                                        <a href="{{ route('cattleman-list') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'cattleman-list' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>রাখালের তালিকা
                                            </p>
                                        </a>
                                    </li>
                                    {{-- @endif --}}
                                    @if (array_search('cowfarm_systemsetting', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('systemsetting.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'system_settings' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    {{-- System Setting --}}
                                                    সিস্টেম সেটিং
                                                </p>
                                            </a>
                                        </li>
                                    @endif

                                </ul>
                            </li>
                        @endif
                    @endif
                @endif


                @if (Session::has('company_id'))
                    @if (session('company_id') == 3 || session('company_id') == 4)
                        <li
                            class="nav-item {{ isset($main_menu) && $main_menu == 'accounts' ? 'menu-open active' : '' }}">
                            <a href="#"
                                class="nav-link {{ isset($main_menu) && $main_menu == 'accounts' ? 'active' : '' }} ">
                                <i class="nav-icon fa fa-dollar-sign"></i>
                                <p>
                                    অ্যাকাউন্ট ম্যানেজমেন্ট
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item {{ request()->is('account-category') ? 'menu-open' : '' }}">
                                    <a href="{{ route('account-category') }}"
                                        class="nav-link {{ request()->is('account-category') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>অ্যাকাউন্ট ক্যাটাগরি</p>
                                    </a>
                                </li>

                                <li class="nav-item {{ request()->is('account-head') ? 'menu-open' : '' }}">
                                    <a href="{{ route('account-head') }}"
                                        class="nav-link {{ request()->is('account-head') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>অ্যাকাউন্ট মেইন হেড</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('income-list') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'income-list' ? 'active' : '' }}">
                                        <i class="far fa-dot-circle nav-icon"></i>
                                        <p>অন্যান্য আয়</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('expense-list') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'expense-list' ? 'active' : '' }}">
                                        <i class="far fa-dot-circle nav-icon"></i>
                                        <p>ব্যয়</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- @if (array_search('fund', array_column($menu_permission, 'menu_slug')) !== false) --}}
                        <li class="nav-item {{ isset($main_menu) && $main_menu == 'fund' ? 'menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ isset($main_menu) && $main_menu == 'fund' ? 'active' : '' }} ">
                                <i class="nav-icon fa fa-money-check"></i>
                                <p>
                                    Fund
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">

                                <li>
                                    <a href="{{ route('balance-list') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'balance-list' ? 'active' : '' }}">
                                        <i class="far fa-dot-circle nav-icon"></i>
                                        <p>Fund Current Balance</p>
                                    </a>
                                </li>


                            </ul>
                        </li>
                        {{-- @endif --}}
                        <li class="nav-item {{ isset($main_menu) && $main_menu == 'reports' ? 'menu-open' : '' }}">

                            <a href="#"
                                class="nav-link {{ isset($main_menu) && $main_menu == 'reports' ? 'active' : '' }} ">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>
                                    রিপোর্টস
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('ledger') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'daily-ledger' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>আয় ব্যয় রিপোর্ট</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                @endif



                @if (Session::has('company_id'))
                    @if (session('company_id') == 1)
                        @if (array_search('voucher_management', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'voucher' ? 'menu-open active' : '' }}">
                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'voucher' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-receipt"></i>
                                    <p>
                                        ভাউচার
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('rental-income', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('income-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'income-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>অন্যান্য আয়</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rental-expense', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('expense-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'expense-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যয়</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rental-bill', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('rental_bill_generate') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'rental-bill-generate' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    বিল তৈরি
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent-bill-collect', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('rental-payment') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'rent-payment' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    বিল গ্রহণ
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rental-pendding-bill', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('pendding_bills') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'pendding_bill' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    অপেক্ষমান বিল
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('greetings', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('greetings') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'send_message' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    বার্তা
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif



                        @if (array_search('report_management', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'reports' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'reports' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-chart-line"></i>
                                    <p>
                                        রিপোর্টস
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('rent-daily-ledger', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('ledger') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'daily-ledger' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>আয় ব্যয় রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent-due-report', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('bill-due-report') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'due-report' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>বকেয়া রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent-bill-list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('rental_bill_list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'rental-bill-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    বিল লিস্ট
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent-cash-accpetance', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('cash-accaptence') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'cash_accpetance' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    নগদ গ্রহণ রিপোর্ট
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent-payment-details', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('rental-payment-details') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'rental-payment-details' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    পেমেন্টের রিপোর্ট
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent-renter-ledger', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('renter-ledger') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'renter_ledger' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>বাসিন্দা রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent-advance-report', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('advance-report') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'advance-report' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>অগ্রিম রিপোর্ট</p>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        @if (array_search('renter_setting', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'renter-setting' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'renter-setting' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-user-cog"></i>
                                    <p>
                                        বাসিন্দা সেটিংস
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('leave-details', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('enter-leave-details') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'leave-details' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    {{-- বাসিন্দার প্রস্থান সংক্রান্ত তথ্য --}}
                                                    বাসিন্দার প্রস্থান
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('additional_renter_entry', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('additional_renter_entry') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'add_renter_entery' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    ভাড়াটিয়া সংযোজন
                                                    {{-- নতুন বাসিন্দার এন্ট্রি --}}
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('additional_renter_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('additional_renter_list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'additional_renter' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    ভাড়াটিয়া সংযোজন লিস্ট
                                                    {{-- নতুন বাসিন্দার লিস্ট --}}
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('partial_advance', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('partial_advance') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'partial_advance' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    আংশিক অগ্রিম প্রদান
                                                </p>
                                            </a>
                                        </li>
                                    @endif

                                </ul>
                            </li>
                        @endif

                        @if (array_search('property-setting', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'property-setting' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'property-setting' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-tools"></i>
                                    <p>
                                        প্রপার্টি সেটিং
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">

                                    @if (array_search('property', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('property_list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'property' ? 'active' : '' }}">
                                                {{-- <i class="nav-icon fas fa-building"></i> --}}
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    সম্পত্তি
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('floor', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('floor_list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'floor' ? 'active' : '' }}">
                                                {{-- <i class="nav-icon fas fa-layer-group"></i> --}}
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    ফ্লোর
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('meter', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('meter_list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'meter' ? 'active' : '' }}">
                                                {{-- <i class="nav-icon fas fa-tachometer-alt"></i> --}}
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    মিটার
                                                </p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('unit_create', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('unit_create') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'create-unit' ? 'active' : '' }}">
                                                {{-- <i class="nav-icon fas fa-warehouse"></i> --}}
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    ইউনিট এন্ট্রি
                                                </p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('unit_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('unit_list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'unit' ? 'active' : '' }}">
                                                {{-- <i class="nav-icon fas fa-th-list"></i> --}}
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    ইউনিট লিস্ট
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('renter_entry', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('renter_entry') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'renter_entery' ? 'active' : '' }}">
                                                {{-- <i class="nav-icon fas fa-warehouse"></i> --}}
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    বাসিন্দা এন্ট্রি
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('renter_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('renter_list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'renter' ? 'active' : '' }}">
                                                {{-- <i class="far fa-circle nav-icon"></i> --}}
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    বাসিন্দার লিস্ট
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                        @if (array_search('account-setting', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'accounts' ? 'menu-open active' : '' }}">
                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'accounts' ? 'active' : '' }} ">
                                    <i class="nav-icon fa fa-dollar-sign"></i>
                                    <p>
                                        অ্যাকাউন্ট সেটিং
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('account-category', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li
                                            class="nav-item {{ request()->is('account-category') ? 'menu-open' : '' }}">
                                            <a href="{{ route('account-category') }}"
                                                class="nav-link {{ request()->is('account-category') ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ক্যাটাগরি এন্ট্রি</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('account-head', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item {{ request()->is('account-head') ? 'menu-open' : '' }}">
                                            <a href="{{ route('account-head') }}"
                                                class="nav-link {{ request()->is('account-head') ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>হেড এন্ট্রি</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('fund-list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('fund-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'fund-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>তহবিলের ধরণ</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('fund-balance', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('fund-balance-entry') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'fund-balance' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ওপেনিং ব্যালেন্স </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('balance-list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('balance-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'balance-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>তহবিলের বর্তমান ব্যালেন্স</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('transfer_entry', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('fund-transfer') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'transfer_entry' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>তহবিল স্থানান্তর</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('transfer-log', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('transfer-log') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'transfer-log' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>স্থানান্তর লগ</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if (array_search('bank_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('bank-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'bank_list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যাংক</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('account_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('account-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'account_list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যাংক হিসাব</p>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                        @if (array_search('software-setting', array_column($menu_permission, 'menu_slug')) !== false)
                            <li
                                class="nav-item {{ isset($main_menu) && $main_menu == 'basic_settings' ? 'menu-open' : '' }}">

                                <a href="#"
                                    class="nav-link {{ isset($main_menu) && $main_menu == 'basic_settings' ? 'active' : '' }} ">
                                    <i class="nav-icon fas fa-cogs"></i>
                                    <p>
                                        সফটওয়্যার সেটিংস
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (array_search('rent_setting', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('settings.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'settings' ? 'active' : '' }}">
                                                <i class="nav-icon fas fa-cog"></i>
                                                <p>
                                                    সেটিংস
                                                </p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent_user', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('user-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'user' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যবহারকারী</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent_user_permission', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li>
                                            <a href="{{ route('user-permission') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'user-permission' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>ব্যবহারকারীদের অনুমতি</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent_company_list', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('company-list') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'company-list' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>কোম্পানি</p>
                                            </a>
                                        </li>
                                    @endif
                                    @if (array_search('rent_system_settings', array_column($sub_menu_permission, 'menu_slug')) !== false)
                                        <li class="nav-item">
                                            <a href="{{ route('systemsetting.index') }}"
                                                class="nav-link {{ isset($child_menu) && $child_menu == 'system_settings' ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>
                                                    সিস্টেম সেটিং
                                                </p>
                                            </a>
                                        </li>
                                    @endif

                                </ul>
                            </li>
                        @endif
                    @endif
                @endif

                @if (Session::has('company_id'))
                    @if (session('company_id') == 5)
                        <li class="nav-item {{ isset($main_menu) && $main_menu == 'reports' ? 'menu-open' : '' }}">

                            <a href="#"
                                class="nav-link {{ isset($main_menu) && $main_menu == 'reports' ? 'active' : '' }} ">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>
                                    রিপোর্টস
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('ledger.central') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'central-ledger' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>আয় ব্যয় রিপোর্ট</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('rental.ledger') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'rental-ledger' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>বাড়ি ভাড়া আয় ব্যয় রিপোর্ট</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('cow_farm_ledger') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'cow-farm-ledger' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>খামার আয় ব্যয় রিপোর্ট</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('school.ledger') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'school-ledger' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>স্কুল আয় ব্যয় রিপোর্ট</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('madrasha.ledger') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'madrasha-ledger' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>মাদ্রাসা আয় ব্যয় রিপোর্ট</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('cow_farm_ledger') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'production-sale-report' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>খামার পণ্য উৎপাদন ও বিতরণ রিপোর্ট</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                @endif


                @if (session('company_id') !== 2 && session('company_id') !== 1)
                    <li
                        class="nav-item {{ isset($main_menu) && $main_menu == 'basic_settings' ? 'menu-open' : '' }}">

                        <a href="#"
                            class="nav-link {{ isset($main_menu) && $main_menu == 'basic_settings' ? 'active' : '' }} ">
                            <i class="nav-icon fas fa-cogs"></i>
                            <p>
                                সফটওয়্যার সেটিংস
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if (Session::has('company_id'))

                                @if (session('company_id') == 1)
                                    <li class="nav-item">
                                        <a href="{{ route('settings.index') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'settings' ? 'active' : '' }}">
                                            <i class="nav-icon fas fa-cog"></i>
                                            <p>
                                                সেটিংস
                                            </p>
                                        </a>
                                    </li>
                                @endif
                            @endif

                            {{-- @if (auth()->user()->role == 'SuperAdmin')

                                <li>
                                    <a href="{{ route('user-list') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'user' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>ব্যবহারকারী</p>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('user-permission') }}"
                                        class="nav-link {{ isset($child_menu) && $child_menu == 'user-permission' ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>ব্যবহারকারীদের অনুমতি</p>
                                    </a>
                                </li>
                            @else
                                @if (array_search('basic_settings', array_column($menu_permission, 'menu_slug')) !== false)
                                    <li>
                                        <a href="{{ route('user-list') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'user' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>ব্যবহারকারী</p>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('user-permission') }}"
                                            class="nav-link {{ isset($child_menu) && $child_menu == 'user-permission' ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>ব্যবহারকারীদের অনুমতি</p>
                                        </a>
                                    </li>
                                @endif
                            @endif --}}


                            {{-- @if (array_search('basic_settings', array_column($menu_permission, 'menu_slug')) !== false) --}}
                            <li class="nav-item">
                                <a href="{{ route('company-list') }}"
                                    class="nav-link {{ isset($child_menu) && $child_menu == 'company-list' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>কোম্পানি</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('systemsetting.index') }}"
                                    class="nav-link {{ isset($child_menu) && $child_menu == 'system_settings' ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        {{-- System Setting --}}
                                        সিস্টেম সেটিং
                                    </p>
                                </a>
                            </li>
                            {{-- @endif --}}

                        </ul>
                    </li>
                @endif

                {{-- @endif --}}


                <li class="nav-item" style="margin-top: 20px">
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-primary"> <i class="fas fa-sign-out-alt"></i> লগ
                            আউট</button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</aside>
