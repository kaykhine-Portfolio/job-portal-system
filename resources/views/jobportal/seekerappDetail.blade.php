@extends('jobportal.layout')

@section('content')

<div class="content-section">
    <h2>Application Details</h2>
    <div class="applicant-info">
        <h3>Your Information</h3>
        <p><strong>Name:</strong> {{ $application->applicant_name }}</p>
        <p><strong>Email:</strong> {{ $application->email }}</p>
        <p><strong>Phone:</strong> {{ $application->phone }}</p>
        <p><strong>CV Form:</strong> 
        <a href="{{ route('downloadCV', $application->resume) }}" class="btn-download">Download</a>
        </p>
        <p><strong>Certificate 1:</strong> 
            <a href="{{ route('downloadCertificate', $application->cer1) }}" class="btn-download">Download</a>
        </p>
        <p><strong>Certificate 2:</strong> 
            <a href="{{ route('downloadCertificate', $application->cer2) }}" class="btn-download">Download</a>
        </p>
    </div>
    <div class="job-info">
        <h3>Job Information</h3>
        <p><strong>Job Title:</strong> {{ $application->job_title }}</p>
        <p><strong>Location:</strong> {{ $application->location }}</p>
        <p><strong>Description:</strong>{{ $application->description }} </p>
    </div>
    <div class="application-info">
        <h3>Application Information</h3>
        <p><strong>Date Applied:</strong>{{ \Carbon\Carbon::parse($application->date_applied)->format('d M Y') }} </p>
        <p><strong>Status:</strong>{{ $application->status }} </p>
    </div>
 
    
<div class="actions">
        <a href="{{ route('seeker.app') }}" class="seekerappbtn">Cancel</a>
    </div>
</div>

@endsection
