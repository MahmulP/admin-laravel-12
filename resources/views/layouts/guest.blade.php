<!doctype html>
<html lang="en">

<head>
        
        <meta charset="utf-8" />
        <title>Admin Laravel 12 - Autentikasi</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('assets/dashboard/images/favicon.ico') }}">

        <!-- Bootstrap Css -->
        <link href="{{ asset('assets/dashboard/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{ asset('assets/dashboard/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{ asset('assets/dashboard/css/app.min.css') }}" rel="stylesheet" type="text/css" />
        <script src="{{ asset('assets/dashboard/js/app.js') }}"></script>

    </head>

    <body>
        {{ $slot }}

        <script src="{{ asset('assets/dashboard/libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/dashboard/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/dashboard/libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('assets/dashboard/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/dashboard/libs/node-waves/waves.min.js') }}"></script>
    
    </body>

</html>
