<?php
use App\Http\Controllers\userController;

$count = userController::countItem();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('home/assets/css/job.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <!-- Header Start -->
    <div class="header-area header-transparrent">
        <div class="headder-top header-sticky">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-2">
                        <!-- Logo -->
                        <div class="logo">
                            <a href="{{ route('home') }}"><img src="/img/logo.jpeg" alt=""></a>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-9">
                        <div class="menu-wrapper">
                            <!-- Main-menu -->
                            <div class="main-menu">
                                <nav class="d-none d-lg-block">
                                    <ul id="navigation">
                                        @if (session()->has('user'))
                                            @if (session()->get('user')->type === 'job_seeker')
                                                <li><a href="{{ route('home') }}">Home</a></li>
                                                <li><a href="{{ route('find') }}">Job Lists</a></li>
                                                <li><a href="{{ route('about') }}">About</a></li>
                                                <li><a href="#">Page</a>
                                                    <ul class="submenu">
                                                        <li><a href="{{ route('pnp') }}">Privacy&Policy</a></li>
                                                        <li><a href="{{ route('faq') }}">FAQs</a></li>
                                                        
                                                    </ul>
                                                </li>
                                                <li><a href="{{ route('contact') }}">Contact</a></li>
                                            @elseif (session()->get('user')->type === 'employer')
                                                <li><a href="{{ route('home') }}">Home</a></li>
                                                <li><a href="{{ route('find') }}">Job Lists</a></li>
                                                <li><a href="{{ route('about') }}">About</a></li>
                                                <li><a href="#">Page</a>
                                                    <ul class="submenu">
                                                        
                                                        <li><a href="{{ route('pnp') }}">Privacy&Policy</a></li>
                                                        <li><a href="{{ route('faq') }}">FAQs</a></li>
                                                        
                                                    </ul>
                                                </li>
                                                <li><a href="{{ route('contact') }}">Contact</a></li>
                                            @endif
                                        @else
                                            <li><a href="{{ route('home') }}">Home</a></li>
                                            <li><a href="{{ route('find') }}">Job Lists</a></li>
                                            <li><a href="{{ route('about') }}">About</a></li>
                                            <li><a href="#">Page</a>
                                                <ul class="submenu">
                                                      
                                                    <li><a href="{{ route('pnp') }}">Privacy&Policy</a></li>
                                                    <li><a href="{{ route('faq') }}">FAQs</a></li>
                                                    
                                                </ul>
                                            </li>
                                            <li><a href="{{ route('contact') }}">Contact</a></li>
                                        @endif
                                    </ul>
                                </nav>
                            </div>          
                            <!-- Header-btn -->
                            <div class="header-btn d-none f-right d-lg-block">
                                @if (session()->get('user'))
                                    <div class="dropdown">
                                        <a href="#" class="dropbtn">{{ session()->get('user')->name }}</a>
                                        <div class="dropdown-content">
                                            <!-- Profile Link Based on User Type -->
                                            @if (session()->get('user')->type === 'job_seeker')
                                                <a href="{{ route('jobseeker_profile') }}">Profile</a>
                                            @elseif (session()->get('user')->type === 'employer')
                                                <a href="{{ route('employer_profile') }}">Profile</a>
                                            @endif
                                            <a href="{{ route('logOut') }}">Log Out</a>
                                        </div>
                                    </div>

                                    @if (session()->get('user')->type === 'job_seeker')
                                    <a href="{{ route('noti') }}" class="notification-icon">
    <i class="fa-solid fa-bell"></i>
    @if ($count > 0)
        <sup style="vertical-align: super; font-size:smaller; padding-left: 3px; color: red;">{{ $count }}</sup>
    @endif
</a>

                                    @elseif (session()->get('user')->type === 'employer')
                                        <a href="{{ route('post') }}" class="btn head-btn2">Post A Job</a>

                                        <a href="{{ route('em.noti') }}" class="notification-icon" id="notificationBell">
    <i class="fa-solid fa-bell"></i>
    <sup id="notificationCount" style="vertical-align: super; font-size:smaller; padding-left: 3px; color: red;"></sup>
</a>

                                    @endif

                                @else
                                    <a href="{{ route('login') }}" class="btn head-btn1">Login</a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mobile_menu_icon d-block d-lg-none">
                        <i class="fa fa-bars" style="font-size: 24px;"></i>
                    </div>
                    <!-- Mobile Menu -->
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
    <div class="mobile_menu d-block d-lg-none">
        
    <nav>
        
        <ul id="mobile-navigation">
            
        <li><a href="{{ route('home') }}">Home</a></li>
                                            <li><a href="{{ route('find') }}">Job Lists</a></li>
                                            <li><a href="{{ route('about') }}">About</a></li>
                                            <li><a href="{{ route('pnp') }}">Privacy&Policy</a></li>
                                            <li><a href="{{ route('faq') }}">FAQs</a></li>
                                            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </nav>
</div>
</body>
</html>
<script>
    $(document).ready(function() {
    function checkNotifications() {
        $.ajax({
            url: '{{ route("check_notifications") }}',
            method: 'GET',
            success: function(data) {
                if (data.count > 0) {
                    $('.notification-icon sup').text(data.count).show();
                } else {
                    $('.notification-icon sup').hide();
                }
            }
        });
    }

    // Check notifications every 60 seconds
    setInterval(checkNotifications, 60000);
});

</script>
<script>
    $(document).ready(function () {
    // Fetch unseen notifications count every 30 seconds
    setInterval(fetchNotificationsCount, 30000);

    // Fetch notifications count on page load
    fetchNotificationsCount();

    function fetchNotificationsCount() {
        $.ajax({
            url: '{{ route("em.notifications.count") }}',
            method: 'GET',
            success: function (data) {
                if (data.count > 0) {
                    $('#notificationCount').text(data.count); // Show the count
                } else {
                    $('#notificationCount').text(''); // Hide the count if there are no new notifications
                }
            }
        });
    }

    // Mark notifications as viewed when the bell icon is clicked
    $('#notificationBell').click(function () {
        $.ajax({
            url: '{{ route("em.notifications.markViewed") }}',
            method: 'GET',
            success: function () {
                $('#notificationCount').text(''); // Remove the count when notifications are viewed
            }
        });
    });
});

</script>
<script>
    $(document).ready(function() {
    // Hide the mobile menu initially
    $('.mobile_menu').hide();

    // Toggle the mobile menu when the mobile_menu_icon is clicked
    $('.mobile_menu_icon').click(function() {
        $('.mobile_menu').toggle();
    });
});


</script>