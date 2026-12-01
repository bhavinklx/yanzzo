<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel | Yanzzo')</title>

    <!-- Meta -->
    <meta name="description" content="Yanzzo Industrial Machinery Marketplace Admin Panel">
    <meta name="robots" content="noindex, nofollow">
    <link rel="shortcut icon" href="{{ asset('image/favicon.png') }}">

    <!-- Admin CSS & Head Scripts -->
    @include('admin.layouts.styles')
    @yield('page-css')
</head>

<body>
    <!-- Loading starts (hidden until triggered by AJAX forms) -->
    <div id="loading-wrapper" style="display: none;">
        <div class='spin-wrapper'>
            <div class='spin'><div class='inner'></div></div>
            <div class='spin'><div class='inner'></div></div>
            <div class='spin'><div class='inner'></div></div>
            <div class='spin'><div class='inner'></div></div>
            <div class='spin'><div class='inner'></div></div>
            <div class='spin'><div class='inner'></div></div>
        </div>
    </div>
    <!-- Loading ends -->

    <!-- Page wrapper starts -->
    <div class="page-wrapper">
        @include('admin.layouts.header')
        <!-- Main container starts -->
        <div class="main-container">
            @include('admin.layouts.left')
            <!-- App container starts -->
            <div class="app-container">
                @yield('content')
                @include('admin.layouts.footer')
            </div>
            <!-- App container ends -->
        </div>
        <!-- Main container ends -->
    </div>
    <!-- Page wrapper ends -->

    <!-- Core & Page Scripts -->
    @include('admin.layouts.scripts')
    @yield('page-js')
</body>
</html>
