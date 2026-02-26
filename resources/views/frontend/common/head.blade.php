<head>
    <title>{{ getSetting('app-name')->value }} | @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

    <!-- FavIcon CSS -->
    <link rel="icon" type="image/jpg" href="{{ getSetting('app-favicon') != null ? asset(getSetting('app-favicon')->value) : asset('images/icon.png') }}" />

    <!--Google Fonts CSS-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/magnific-popup.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/fontawesome-all.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('frontend/fontawesome-pro/css/all.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('frontend/fontawesome-6.7.2/css/all.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css" /> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.3.0/css/all.min.css" integrity="sha512-UJqci0ZyYcQ0AOJkcIkUCxLS2L6eNcOr7ZiypuInvEhO9uqIDi349MEFrqBzoy1QlfcjfURHl+WTMjEdWcv67A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/backtotop.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/fancy.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pricing.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/default.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('vendor/cookie-consent/css/cookie-consent.css') }}"> --}}

    <!-- Loader css & js  -->
    <script src="{{ asset('admin/vendor/loader/dist/main.js') }}" type="text/javascript"></script>
    <link href="{{ asset('admin/vendor/loader/dist/main.css') }}" type="text/css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('frontend/assets-new/css/responsive.css') }}">

    <!-- Meta Data  -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Page css  -->
    @yield('css')
    <style>
        .bg-theme{
            background-color: #9605FF;
        }
        .text-color-theme{
            color: #9605FF;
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
            width: 80px;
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
        /* .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgb(255, 255, 255);
            /* Slightly transparent background */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            /* visibility: hidden; */
        } */

        .playlist-thumbnail-1 {
            left: 5px;
            top: 5px;
        }

        .playlist-thumbnail-2 {
            left: 10px;
            top: 10px;
        }

        .list-group-item.active-item {
            z-index: 2;
            color: #fff;
            background-color: #4e00009c;
            border-color: #4e00009c
        }

        .header-transparent {
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: #fdfcfd;
        }
    </style>
</head>
