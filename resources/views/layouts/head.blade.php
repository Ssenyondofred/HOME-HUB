<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content>
<meta name="author" content>
<!-- Favicon -->
<!-- favicon -->
    <link rel="shortcut icon" href="/assets/images/home-short.png">
<!-- Bootstrap CSS (RTL version) -->
<link href="{{ asset('assets/css/bootstrap.rtl.css') }}" rel="stylesheet" type="text/css">

<!-- App CSS (RTL version) -->
<link href="{{ asset('assets/css/app.rtl.css') }}" rel="stylesheet" type="text/css">

<!-- Custom Admin CSS -->
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">


<!-- Admin Bundle JS (module type) -->
<script type="module"  src="{{ asset('assets/admin.bundle-CEbNEZ37.js') }}"></script>
<script type="module" src="{{ asset('assets/signin-basic.init-CarhJS1N.js') }}"></script>


<!-- Additional dashboard script (if not using Vite, keep as static) -->
<script type="module" src="{{ asset('assets/js/src/dashboard-agents.js') }}"></script>

<!-- Preload links for performance (use asset() for correct URLs) -->
<link rel="modulepreload" href="{{ asset('assets/admin.bundle-CEbNEZ37.js') }}">
<link rel="modulepreload" href="{{ asset('assets/apexcharts.esm-B_m6KPN7.js') }}">
<link rel="modulepreload" href="{{ asset('assets/main-O_SKZbQk.js') }}">
<!-- Custom Admin CSS -->
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">

@stack('styles')

