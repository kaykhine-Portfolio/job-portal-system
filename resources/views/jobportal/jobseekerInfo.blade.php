@extends('jobportal.layout')
@section('content')
<div class="dashboard-container">
    <div class="sidebar">
        <ul>
            <li><a href="{{ route('seeker.info') }}">Profile</a></li>
            <li><a href="{{ route('seeker.app') }}">Applications</a></li>
            <li><a href="{{ route('save') }}">Saved Jobs</a></li>
            <li><a href="{{ route('seeker.setting') }}">Settings</a></li>
        </ul>
    </div>
    <div class="main-content">
        <div id="profile" class="content-section">
        @if($errors->any())
            <div class="alert alert-warning text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <h2>Profile</h2>
            
         
            <form action="{{ route('update.profile') }}" method="POST">
                @csrf
                <!-- Name -->
                <div class="user-form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}" required>
                </div>
                <!-- Email -->
                <div class="user-form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>
                <!-- Submit Button -->
                <button type="submit" class="user-btn btn-primary">Update Profile</button>
            </form>
        </div>
    </div>
</div>
@endsection
