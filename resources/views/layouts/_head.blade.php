<head>
    {{-- Tambahkan baris ini --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MyPayroll Apps</title>

    <meta charset="utf-8" />
    <meta name="description" content="MyPayroll adalah aplikasi pencatatan dan pengelolaan gaji karyawan yang membantu perusahaan menghitung payroll, potongan, dan tunjangan secara akurat, cepat, dan aman." />
    <meta name="keywords" content="mypayroll, aplikasi payroll, sistem penggajian, pencatatan gaji, slip gaji online, payroll karyawan, manajemen gaji, aplikasi HR, penggajian digital" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <meta property="og:locale" content="id_ID" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="MyPayroll — Aplikasi Pencatatan & Pengelolaan Gaji Karyawan" />

    <meta name="theme-color" content="#009ef7">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="MyPayroll">
    <meta name="mobile-web-app-capable" content="yes">

      <!-- ✅ CSRF Token Meta Tag -->
    <!-- Apple Touch Icons -->
    <link rel="apple-touch-icon" href="{{ asset('assets/media/Haadhir.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/media/Haadhir.png') }}">
    
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:site_name" content="{{ config('app.name') }}" />

    <link rel="shortcut icon" href="{{ asset('assets/media/Haadhir.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset('assets/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />

    {{-- Global Corporate Toast Design (Metronic Toastr + Standard Toastr + SweetAlert2 Toast) --}}
    <style>
        #toastr-container,
        #toast-container {
            position: fixed !important;
            z-index: 10999 !important;
            pointer-events: none !important;
        }
        #toastr-container.toastr-top-right,
        #toastr-container.toast-top-right,
        #toast-container.toast-top-right,
        #toast-container.toastr-top-right {
            top: 18px !important;
            right: 18px !important;
            left: auto !important;
        }
        #toastr-container > div,
        #toast-container > div {
            position: relative !important;
            pointer-events: auto !important;
            width: 340px !important;
            max-width: calc(100vw - 32px) !important;
            padding: 13px 38px 13px 44px !important;
            margin: 0 0 10px 0 !important;
            background-color: #ffffff !important;
            color: #111827 !important;
            border: 1px solid #dde2e8 !important;
            border-left-width: 4px !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12), 0 2px 6px rgba(15, 23, 42, 0.06) !important;
            opacity: 1 !important;
            background-position: 14px center !important;
            background-size: 18px 18px !important;
            background-repeat: no-repeat !important;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
            overflow: hidden !important;
        }
        #toastr-container > div:hover,
        #toast-container > div:hover {
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16) !important;
            opacity: 1 !important;
        }
        #toastr-container > .toastr-success,
        #toast-container > .toast-success {
            background-color: #ffffff !important;
            color: #111827 !important;
            border-left-color: #116329 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23116329'%3E%3Cpath fill-rule='evenodd' d='M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
        }
        #toastr-container > .toastr-error,
        #toast-container > .toast-error {
            background-color: #ffffff !important;
            color: #111827 !important;
            border-left-color: #b42318 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23b42318'%3E%3Cpath fill-rule='evenodd' d='M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
        }
        #toastr-container > .toastr-warning,
        #toast-container > .toast-warning {
            background-color: #ffffff !important;
            color: #111827 !important;
            border-left-color: #9a6700 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%239a6700'%3E%3Cpath fill-rule='evenodd' d='M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
        }
        #toastr-container > .toastr-info,
        #toast-container > .toast-info {
            background-color: #ffffff !important;
            color: #111827 !important;
            border-left-color: #1b3a5c !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%231b3a5c'%3E%3Cpath fill-rule='evenodd' d='M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
        }
        #toastr-container .toastr-title,
        #toast-container .toast-title {
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #111827 !important;
            margin-bottom: 2px !important;
            line-height: 1.35 !important;
        }
        #toastr-container .toastr-message,
        #toast-container .toast-message {
            font-size: 12.5px !important;
            font-weight: 500 !important;
            color: #334155 !important;
            line-height: 1.45 !important;
            word-wrap: break-word !important;
        }
        #toastr-container .toastr .toastr-close-button,
        #toastr-container .toastr-close-button,
        #toast-container .toast-close-button {
            position: absolute !important;
            top: 9px !important;
            right: 10px !important;
            float: none !important;
            width: 22px !important;
            height: 22px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: transparent !important;
            background-color: transparent !important;
            -webkit-mask-image: none !important;
            mask-image: none !important;
            color: #94a3b8 !important;
            text-shadow: none !important;
            font-size: 18px !important;
            font-weight: 500 !important;
            line-height: 1 !important;
            opacity: 1 !important;
            padding: 0 !important;
            border: 0 !important;
            border-radius: 4px !important;
        }
        #toastr-container .toastr .toastr-close-button:hover,
        #toastr-container .toastr-close-button:hover,
        #toast-container .toast-close-button:hover {
            color: #111827 !important;
            background-color: #f1f5f9 !important;
            opacity: 1 !important;
        }
        #toastr-container .toastr-progress,
        #toast-container .toast-progress {
            height: 2.5px !important;
            opacity: 0.75 !important;
            bottom: 0 !important;
            left: 0 !important;
        }
        #toastr-container > .toastr-success .toastr-progress,
        #toast-container > .toast-success .toast-progress { background-color: #116329 !important; }
        #toastr-container > .toastr-error .toastr-progress,
        #toast-container > .toast-error .toast-progress   { background-color: #b42318 !important; }
        #toastr-container > .toastr-warning .toastr-progress,
        #toast-container > .toast-warning .toast-progress { background-color: #9a6700 !important; }
        #toastr-container > .toastr-info .toastr-progress,
        #toast-container > .toast-info .toast-progress    { background-color: #1b3a5c !important; }

        /* SweetAlert2 Toast alignment */
        .swal2-popup.swal2-toast {
            background: #ffffff !important;
            border: 1px solid #dde2e8 !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12) !important;
            padding: 10px 14px !important;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
        }
        .swal2-popup.swal2-toast .swal2-title {
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #111827 !important;
        }
    </style>

    @stack('css')

</head>