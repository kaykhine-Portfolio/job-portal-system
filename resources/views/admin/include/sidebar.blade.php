
    <div class="admin-dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                
                <img src="/img/logo.jpeg" alt="Admin" class="user-img">
                <h2>JobPortal Admin</h2>
            </div>
            <ul class="nav-links">
                <li><a href="{{route('dashboard')}}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="{{route('jobs')}}"><i class="fas fa-briefcase"></i> All Jobs</a></li>
                <li><a href="{{route('admin.company')}}"><i class="fas fa-user-tie"></i> Employers</a></li>
                <li><a href="{{route('admin.users')}}"><i class="fas fa-users"></i> Jobseekers</a></li>
                <li><a href="{{route('admin.acc')}}"><i class="fas fa-user-plus"></i> Add New Account</a></li>
               
                <li><a href="{{route('setting')}}"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="{{route('adminlogout')}}"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
</div>

        <!-- Content Area -->
        <div class="content">
            <!-- Top Bar -->
            <header class="topbar">
            <div class="search-bar">
    <form action="{{ route('admin.search') }}" method="GET">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="search-input">
        <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
        </button>
    </form>
</div>

                <div class="user-info">
                    
                    <span class="user-name">{{auth('admin')->user()->name}}</span>
                    <a href="{{route('admin.noti')}}" class="noti-icon">
    <i class="fa-solid fa-bell"></i>
    <sup id="noti-count" style="vertical-align: super; font-size:smaller; padding-left: 3px; color: red;"></sup>
</a>

                    </div>
            </header>

            @yield('content')
        </div>
       
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
    function fetchUnreadMessages() {
        $.ajax({
            url: '{{ route("getUnreadMessageCount") }}',
            method: 'GET',
            success: function(data) {
                if (data.count > 0) {
                    $('#noti-count').text(data.count).show();
                } else {
                    $('#noti-count').hide();  // Hide the notification count if no unread messages
                }
            }
        });
    }

    // Fetch unread message count every 60 seconds
    setInterval(fetchUnreadMessages, 60000);

    // Initial fetch when the page loads
    fetchUnreadMessages();

    // On clicking the notification icon, mark messages as read
    $('.noti-icon').click(function() {
        $.ajax({
            url: '{{ route("admin.markAllAsRead") }}',  // Update route to point to markAllAsRead
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}' // Ensure CSRF token is sent
            },
            success: function(response) {
                if (response.status === 'success') {
                    $('#noti-count').hide();  // Hide the notification count after messages are marked as read
                }
            }
        });
    });
});

</script>





