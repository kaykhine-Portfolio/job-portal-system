@extends('admin.layout')

@section('content')
<div class="settings-page">

    <div class="page-header">
        <h1>Settings</h1>
    </div>

    <div class="settings-container">

        @if($errors->any())
            <div class="alert alert-warning text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="setting-section">
            <h2>Account Information</h2>
            <form action="{{ route('updateInfo') }}" method="POST">
                @csrf
                <div class="s-form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ auth('admin')->user()->name }}">
                </div>
                <div class="s-form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ auth('admin')->user()->email }}">
                </div>
                <div class="button-up">
                    <button type="submit" class="up">Save Change</button>
                </div>
            </form>
        </div>

        <div class="setting-section">
            <h2>Change Password</h2>
            <form action="{{ route('admin.updatePassword') }}" method="POST">
                @csrf
                <div class="s-form-group">
                    <label for="current-password">Current Password</label>
                    <input type="password" id="current-password" name="current_password">
                </div>
                <div class="s-form-group">
                    <label for="new-password">New Password</label>
                    <input type="password" id="new-password" name="new_password">
                </div>
                <div class="s-form-group">
                    <label for="confirm-password">Confirm New Password</label>
                    <input type="password" id="confirm-password" name="new_password_confirmation">
                </div>
                <div class="button-up">
                    <button type="submit" class="up">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
