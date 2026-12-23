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
        <div class="content-section">
            <h2>Edit Job Post</h2>

            <form action="{{ route('updateJob', $job->id) }}" method="POST">
                @csrf
                @method('POST')

                <div class="employer-form-group">
                    <label for="title">Job Title</label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ $job->title }}" required>
                </div>

                <div class="employer-form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" class="form-control" value="{{ $job->location }}" required>
                </div>

                <div class="employer-form-group">
                    <label for="job_type">Job Type</label>
                    <input type="text" id="job_type" name="job_type" class="form-control" value="{{ $job->job_type }}" required>
                </div>

                <div class="employer-form-group">
                    <label for="salary">Salary</label>
                    <input type="number" id="salary" name="salary" class="form-control" value="{{ $job->salary }}" required>
                </div>
                <div class="employer-form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" class="form-control" value="{{ $job->deadline }}" required>
                </div>

                <!-- Add other fields as necessary -->

                <button type="submit" class="ebtn btn-primary">Update Job</button>
            </form>
        </div>
    </div>
</div>
@endsection
