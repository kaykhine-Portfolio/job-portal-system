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
        <div id="settings" class="content-section">
        @if($errors->any())
            <div class="alert alert-warning text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
            @endif
       
            <h2>Account Settings</h2>
            <form action="{{ route('updatePassword') }}" method="POST">
            @csrf
                <div class="employer-form-group">
                    <label for="current-password">Current Password</label>
                    <input type="password" id="current-password" name="current_password" class="form-control" required>
                </div>
                <!-- New Password -->
                <div class="employer-form-group">
                    <label for="new-password">New Password</label>
                    <input type="password" id="new-password" name="new_password" class="form-control" required>
                </div>
                <!-- Confirm New Password -->
                <div class="employer-form-group">
                    <label for="confirm-password">Confirm New Password</label>
                    <input type="password" id="confirm-password" name="confirm_password" class="form-control" required>
                </div>
                <!-- Submit Button -->
                <button type="submit" class="ebtn btn-primary">Update Password</button>
            </form>
        </div>
    </div>
</div>
    @endsection