@extends('jobportal.layout')
@section('content')
<div class="dashboard-container">
    <div class="sidebar">
        <ul>
            <li><a href="{{ route('companyInfo') }}">Company Information</a></li>
            <li><a href="{{ route('manageJobs') }}">Manage Jobs</a></li>
            <li><a href="{{ route('jobApplications') }}">Applications</a></li>
            <li><a href="{{ route('settings') }}">Settings</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div id="manage-jobs" class="content-section">
        @if($errors->any())
<div class="alert alert-warning text-danger">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
            
            <h2>Manage Your Job Posts</h2>
            
            @if($jobs->isEmpty())
                <p class="no-jobs-message">No job posts found.</p>
            @else
            <table class="table" style="width:920px;">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Salary</th>
                        <th>Deadline</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs as $job)
                        <tr>
                            <td>{{ $job->title }}</td>
                            <td>{{ $job->location }}</td>
                            <td>{{ $job->job_type }}</td>
                            <td>{{ $job->salary }}</td>
                            <td>{{ $job->deadline }}</td>
                            <td>
                                <a href="{{ route('editJob', $job->id) }}" class="ebtn btn-secondary btn-sm">Edit</a>
                                <a href="{{ route('deleteJob', $job->id) }}" class="ebtn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection
