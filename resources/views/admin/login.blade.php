@extends('admin.loginLayout')
@section('content')


<div class="login">
<div class="login-container m-auto">
@if($errors->any())
<div class="alert alert-warning text-danger">
  <ul>
   @foreach($errors->all() as $error)
   <li>{{$error}}</li>
   @endforeach
  </ul>
</div>
@endif
    <div class="login-form">
        <h2>Admin Login</h2>

        <form method="post" action="{{route('loginPost')}}">
            @csrf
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
    </div>
</div>
</div>
@endsection