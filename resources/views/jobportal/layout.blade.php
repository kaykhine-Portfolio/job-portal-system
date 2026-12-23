<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Job Hub Job Portal</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    
    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('home/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/price_rangs.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/slicknav.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('home/assets/css/job.css') }}">
    
    
    <!-- JS here -->
    <script src="{{ asset('home/assets/js/vendor/modernizr-3.5.0.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/vendor/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.slicknav.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/price_rangs.js') }}"></script>
    <script src="{{ asset('home/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/animated.headline.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.magnific-popup.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.scrollUp.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('home/assets/js/contact.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.form.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/mail-script.js') }}"></script>
    <script src="{{ asset('home/assets/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('home/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('home/assets/js/main.js') }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>
    @include('jobportal.frontend.header')
    @yield('content')
    
    @include('jobportal.frontend.footer')
</body>
</html>
