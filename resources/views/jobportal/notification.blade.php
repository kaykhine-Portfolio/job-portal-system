@extends('jobportal.layout')

@section('content')
<div class="notification-container">
    <h2>Notifications</h2>
    <div class="notification-list">
        @if($notifications->isEmpty())
            <div class="notification-item">
                <div class="notification-body">
                    <p>No notifications available at the moment.</p>
                </div>
            </div>
        @else
            @foreach($notifications as $notification)
            <div class="notification-item">
                <div class="notification-header">
                    <h3>Interview Invitation</h3>
                    <span class="notification-date">{{ \Carbon\Carbon::parse($notification->created_at)->format('d M Y') }}</span>
                </div>
                <div class="notification-body">
                    <p><strong>From:</strong> {{ $notification->company_name }}</p>
                    <p><strong>Message:</strong> {{ $notification->message }}</p>
                    <ul>
                        <li><strong>Date:</strong> {{ \Carbon\Carbon::parse($notification->interview_date)->format('d M Y') }}</li>
                        <li><strong>Time:</strong> {{ \Carbon\Carbon::parse($notification->interview_time)->format('h:i A') }}</li>
                        <li><strong>Location:</strong> {{ $notification->interview_location }}</li>
                    </ul>
                    <p><strong>If you want to know anything else, you can contact us via email:</strong> {{ $notification->email }}</p>
                    <p>Looking forward to meeting you!</p>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
