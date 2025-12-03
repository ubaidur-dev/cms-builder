<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- ALL CSS LIBRARY -->
    <link rel="stylesheet" href="{{ asset('front/css/all.min.css') }}" />

    <!-- CUSTOM STYLESHEET -->
    <link rel="stylesheet" href="{{ asset('front/css/custom.min.css') }}" />

    <!-- RESPONSIVE STYLESHEET -->
    <link rel="stylesheet" href="{{ asset('front/css/responsive.css') }}" />
</head>

<!-- MOUSE CURSOR -->
<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>

@include('front.include.header')

@yield('content')

@include('front.include.footer')

<!-- !FOOTER -->

<!-- ALL JS LIBRARIES -->
<script src="{{ asset('front/js/all.min.js') }}"></script>

<!-- CUSTOM JS -->
<script src="{{ asset('front/js/custom.min.js') }}"></script>

@stack('scripts')

</body>

</html>
