<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard Template Laravel 12</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Laravel 12 Dashboard Template" name="description" />
    <meta content="Machmul Pratama" name="author" />

    <link rel="shortcut icon" href="{{ asset('assets/dashboard/images/favicon.ico') }}">

    <link href="{{ asset('assets/dashboard/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/dashboard/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/dashboard/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body data-sidebar="dark">
    @php
        $navItems = [
            [
                'url' => route('dashboard'),
                'icon' => 'bx bx-home-circle',
                'label' => 'Dashboard',
                'key' => 't-dashboards',
            ],
            [
                'url' => route('user.index'),
                'icon' => 'bx bx-user',
                'label' => 'Users',
                'key' => 't-users',
            ],
        ];
    @endphp
    <div id="layout-wrapper">
        @include('components.header')
        @include('components.sidebar', ['navItems' => $navItems])

        <div class="main-content">
            {{ $slot }}
            @include('components.footer')
        </div>

    </div>
    <div class="rightbar-overlay"></div>

    <script src="{{ asset('assets/dashboard/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/dashboard/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/dashboard/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/dashboard/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/dashboard/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/dashboard/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/dashboard/js/pages/dashboard-blog.init.js') }}"></script>

</body>

</html>
