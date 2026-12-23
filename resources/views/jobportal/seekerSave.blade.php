@extends('jobportal.layout')
@section('content')
<div class="dashboard-container">
    <div class="sidebar">
        <ul>
            <li><a href="{{route('seeker.info')}}">Profile</a></li>
            <li><a href="{{route('seeker.app')}}">Applications</a></li>
            <li><a href="{{route('save')}}">Saved Jobs</a></li>
            <li><a href="{{route('seeker.setting')}}">Settings</a></li>
        </ul>
    </div>
   
    <div class="main-content">
        <div id="saved-jobs" class="content-section">
            <h2>Saved Jobs</h2>

            @if($savedJobs->isEmpty())
                <p class="no-jobs-message">No saved jobs found.</p>
            @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Salary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($savedJobs as $savedJob)
                    <tr>
                        <td>{{ $savedJob->job_title }}</td>
                        <td>{{ $savedJob->company }}</td>
                        <td>{{ $savedJob->location }}</td>
                        <td>{{ $savedJob->salary }}</td>
                        <td>
                            <a href="{{ route('remove.saved.job', $savedJob->save_id) }}" class="user-btn btn-secondary btn-sm">Remove</a>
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
