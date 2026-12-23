@extends('jobportal.layout')

@section('content')

<div class="content-section">
@if($errors->any())
            <div class="alert alert-warning text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
            @endif
    <h2>Application Details</h2>
    <div class="applicant-info">
        <h3>Applicant Information</h3>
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
        <p><strong>Description:</strong> {{ $application->description }}</p>
    </div>
    <div class="application-info">
        <h3>Application Information</h3>
        <p><strong>Date Applied:</strong> {{ \Carbon\Carbon::parse($application->date_applied)->format('d M Y') }}</p>
        <p><strong>Status:</strong> {{ $application->status }}</p>
    </div>
 
    <form action="{{ route('updateApplicationStatus', $application->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-status">
        <label for="status">Change Status:</label>
        <select name="status" id="status" class="form-control">
            <option value="Under Review" {{ $application->status == 'Under Review' ? 'selected' : '' }}>Under Review</option>
            <option value="Accepted" {{ $application->status == 'Accepted' ? 'selected' : '' }}>Accepted</option>
            <option value="Rejected" {{ $application->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        <button type="submit" class="appbtn btn-primary">Update</button>
    </div>
</form>
<div class="actions">
        <a href="{{ route('message',['cv_id' => $application->id]) }}" class="appbtn btn-primary">Contact Applicant</a>
        <a href="#" class="appbtn1 btn-secondary">Cancel</a>
    </div>
</div>

@endsection
