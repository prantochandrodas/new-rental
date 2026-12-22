<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base_url" content="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title> {{ Session::get('company_name') }} </title>

    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('plugins/toastr/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_css/style.css') }}">
    <!-- DataTables CSS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">



    @stack('style_css')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Mukta+Vaani:wght@200;300;400;500;600;700;800&display=swap');

        body {
            font-family: "Mukta Vaani", serif;
        }


        .input-parent-div {
            position: relative;
            width: 100%;
            margin-bottom: 1.5rem;
        }

        .input-label-div,
        .input-label-div-filter {
            position: absolute;
            top: 30%;
            left: 1rem;
            transform: translateY(-130%);
            background: #fff !important;
            color: #6c757d;
            padding: 0 0.4rem;
            font-size: 0.95rem;
            line-height: 1;
            z-index: 1;
            pointer-events: none;
            transition: all 0.3s ease;
        }

        .input-div-height {
            height: 3.25rem !important;
            border: 1px solid #6c757d;
            width: 100%;
            padding: 0.5rem 1rem;
            font-size: 1rem;
            border-radius: 0.375rem;
            box-sizing: border-box;
        }

        /* Adjustments for tablets */
        @media (max-width: 768px) {

            .input-label-div,
            .input-label-div-filter {
                font-size: 0.85rem;
                transform: translateY(-125%);
            }

            .input-div-height {
                height: 3rem !important;
                font-size: 0.95rem;
            }
        }

        /* Adjustments for small devices */
        @media (max-width: 576px) {

            .input-label-div,
            .input-label-div-filter {
                font-size: 0.8rem;
                transform: translateY(-120%);
            }

            .input-div-height {
                height: 2.8rem !important;
                font-size: 0.9rem;
            }
        }

        /* Adjustments for extra small devices */
        @media (max-width: 400px) {

            .input-label-div,
            .input-label-div-filter {
                font-size: 0.75rem;
                transform: translateY(-115%);
            }

            .input-div-height {
                height: 2.6rem !important;
                font-size: 0.85rem;
            }
        }

        .form-btn-color {
            background-color: #6c757d;
            color: white;
        }

        /* .btn-success {
            background-color: #6c757d !important;
            color: white !important;
            border: none;
        } */

        /* .bg-info {
            background-color: #6c757d !important;
            color: white !important;
        } */

        #loadingOverlay {
            display: none;
            /* Hidden by default */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            /* Semi-transparent background */
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            /* Ensures it stays on top */
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 5px solid #fff;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
    <style>
        .table-wrapper {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 25px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 28px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            background-color: #ccc;
            border-radius: 34px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            transition: 0.4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #2196F3;
            /* Blue when active */
        }

        input:checked+.slider:before {
            transform: translateX(22px);
        }

        .slider.round {
            border-radius: 34px;
        }
    </style>
    {{-- <style>
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap');

        body {
            font-family: "Hind Siliguri", serif;

        }
    </style> --}}
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>

<body class="hold-transition sidebar-mini {{ isset($collapse) ? $collapse : '' }}">
    <div class="wrapper">

        @include('layouts.admin_header')

        @include('layouts.admin_user_sidebar')

        {{-- @if (auth()->guard('admin')->user()->type == 1)
            @include('layouts.admin_layout.admin_user_sidebar')
        @elseif(auth()->guard('admin')->user()->type == 2 )
            @include('layouts.admin_layout.admin_user_sidebar')
        @else
            @include('layouts.admin_layout.admin_user_sidebar')
        @endif --}}

        <div class="content-wrapper">
            @include('layouts.admin_session_alert')
            @yield('content')

        </div>
        @include('layouts.admin_footer')
    </div>
    {{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script> --}}
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
    {{-- <script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script> --}}
    <script src="{{ asset('plugins/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('js/admin_js/adminlte.min.js') }}"></script>
    <script src="{{ asset('js/admin_js/main.js') }}"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Include Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery first -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script> <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"></script>


    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>


    @stack('script_js')

    @if (session()->has('message'))
        <script>
            @if (session('type') == 'success')
                toastr.success('{{ session('message') }}', '', 10000);
            @endif

            @if (session('type') == 'danger')
                toastr.error('{{ session('message') }}', '', 10000);
            @endif
        </script>
    @endif
    @include('sweetalert::alert')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
