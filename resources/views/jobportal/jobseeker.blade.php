@extends('jobportal.layout')
@section('content')

<!-- Job Seeker Dashboard Start -->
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
        
    </div>
</div>

<!-- Job Seeker Dashboard End -->



@endsection
