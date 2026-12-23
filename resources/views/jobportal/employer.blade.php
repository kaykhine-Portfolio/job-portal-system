@extends('jobportal.layout')
@section('content')

<!-- Employer Dashboard Start -->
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
   

        
        

        
    </div>
</div>
<!-- Employer Dashboard End -->


@endsection
