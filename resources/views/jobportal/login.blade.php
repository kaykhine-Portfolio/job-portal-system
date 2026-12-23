@extends('jobportal.layout')

@section('content')


<div class="login">
<div class="login-container m-auto">
    <div class="login-form">
        <h2>Login to JobHub</h2>

        @if($errors->any())
            <div class="alert alert-warning text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        <form method="post" action="{{ route('userlogin') }}">
            @csrf
            <div class="loginform-group">
            <select id="type" name="type" class="form-select" >
            <option>Select Type</option>
            <option value="employer">Employer</option>
            <option value="job_seeker">Job Seeker</option>
            
            </select>
            </div>
            <div class="loginform-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                
            </div>
            <div class="loginform-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                
            </div>
            <button type="submit" class="log-btn">Login</button>
            <button type="reset" class="cancel-btn">Cancel</button>
        </form>
        <div class="extra-links">
            
            <a href="{{route('register')}}">Don't have an account? Register</a>
        </div>
    </div>
</div>
</div>
@endsection
