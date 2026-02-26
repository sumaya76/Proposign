<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ getSetting('app-name')->value }} | @yield('title')</title>

    {{-- ICON --}}
    <link rel="shortcut icon" type="image/jpg"
        href="{{ getSetting('app-favicon') != null ? asset(getSetting('app-favicon')->value) : asset('images/icon.png') }}" />

    <!-- Font Awesome UI KIT-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css" rel="stylesheet" />

    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    @livewireStyles
    <script src="{{ asset('admin/vendor/loader/dist/main.js') }}" type="text/javascript"></script>
    <link href="{{ asset('admin/vendor/loader/dist/main.css') }}" type="text/css" rel="stylesheet" />
    <!-- Styles for this template-->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/vendor/cropper/cropper.css') }}" rel="stylesheet">
    @yield('css')
    <style>
        .preview {
            overflow: hidden;
            width: 160px;
            height: 160px;
            margin: 10px;
            border: 1px solid red;
        }

        #preloader {
            background-color: #fff;
            height: 100%;
            margin-top: 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 9999;
        }

        #preloader .loader .loader-container {
            border: 3px solid #e6eeff;
        }

        #preloader .loader .loader-container,
        #preloader .loader .loader-container:before {
            border-radius: 50%;
            height: 100px;
            left: 50%;
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 100px;
        }

        #preloader .loader .loader-container:before {
            animation: loaderspin .8s ease-in-out infinite;
            -webkit-animation: loaderspin .8s ease-in-out infinite;
            border-top: 3px solid #2f047a;
            content: "";
            display: block;
        }

        #preloader .loader .loader-icon {
            left: 50%;
            position: absolute;
            text-align: center;
            top: 50%;
            transform: translate(-50%, -50%);
            /* width: 80px; */
        }

        #preloader .loader .loader-icon img {
            animation: loaderpulse .5s infinite alternate;
            width: 40px;
            -webkit-animation: loaderpulse .5s infinite alternate;
        }

        @keyframes loaderspin {
            0% {
                transform: translate(-50%, -50%) rotate(0deg)
            }

            to {
                transform: translate(-50%, -50%) rotate(1turn)
            }
        }

        @keyframes loaderpulse {
            0% {
                transform: scale(1)
            }

            to {
                transform: scale(1.2)
            }
        }
    </style>
</head>
