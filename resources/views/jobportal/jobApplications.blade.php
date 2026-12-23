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
        <div id="applications" class="content-section" style="width:850px;">
            <h2>Job Applications</h2>

            @if($applications->isEmpty())
                <p class="no-applications-message">No applications found.</p>
            @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Applicant Name</th>
                        <th>Job Title</th>
                        <th>Date Applied</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $application)
                    <tr>
                        <td>{{ $application->name }}</td>
                        <td>{{ $application->title }}</td>
                        <td>{{ \Carbon\Carbon::parse($application->created_at)->format('d M Y') }}</td>
                        <td>{{ $application->status }}</td>
                        <td>
                            <a href="{{ route('app.detail', $application->id) }}" class="ebtn btn-info btn-sm">View</a>
                            <form action="{{ route('app.de', $application->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-de">Remove</button>
    </form>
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
