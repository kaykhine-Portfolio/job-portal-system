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
        <div id="company-info" class="content-section">
        @if($errors->any())
            <div class="alert alert-warning text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <h2>Company Information</h2>
           
            <form action="{{ route('updateCompanyInfo') }}" method="POST">
                @csrf
                <div class="employer-form-group">
                    <label for="name">User Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}" required>
                </div>
                <div class="employer-form-group">
                    <label for="company-name">Company Name</label>
                    <input type="text" id="company-name" name="company_name" class="form-control" value="{{ $user->company_name }}" required>
                </div>
                <div class="employer-form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>
                <button type="submit" class="ebtn btn-primary">Edit Info</button>
            </form>
        </div>
    </div>
</div>
@endsection
