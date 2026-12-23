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
        <div id="applications" class="content-section">
            <h2>Applications</h2>

            @if($applications->isEmpty())
                <p class="no-applications-message">No applications found.</p>
            @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Date Applied</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $application)
                    <tr>
                        <td>{{ $application->title }}</td>
                        <td>{{ $application->company }}</td>
                        <td>{{ \Carbon\Carbon::parse($application->created_at)->format('d M Y') }}</td>
                        <td>{{ $application->status }}</td>
                        <td>
                            <a href="{{route('seeker.detail', $application->id)}}" class="user-btn btn-info btn-sm">View</a>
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
