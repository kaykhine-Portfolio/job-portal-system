@extends('jobportal.layout')
@section('content')
<div class="container mt-5">
    <h2 class="section-title mb-4">Notifications</h2>

    @foreach ($bannedJobs as $job)
        <div class="notification-item1 mb-4">
            <div class="notification-header">
                <h5 class="text-danger">
                    <i class="fas fa-ban"></i> Job Post Banned
                </h5>
            </div>
            <div class="notification-body1">
                <p>Your job post "<strong>{{ $job->title }}</strong>" has been banned by the admin due to policy violations.</p>
                <p><strong>Reason:</strong> Violated job posting policy</p> 
                <p><strong>Banned on:</strong> {{ $job->updated_at->format('d M Y') }}</p>
            </div>
        </div>
    @endforeach
</div>
@endsection
