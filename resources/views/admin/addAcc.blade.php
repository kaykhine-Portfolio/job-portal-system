@extends('admin.layout')

@section('content')
<div class="add-account-page">
    <div class="page-header">
        <h1>Add New Admin Account</h1>
    </div>

    <div class="acc-form-container">
    @if($errors->any())
<div class="alert alert-warning text-danger">
  <ul>
   @foreach($errors->all() as $error)
   <li>{{$error}}</li>
   @endforeach
  </ul>
</div>
@endif
        <form action="{{route('admin.create')}}" method="POST">
            @csrf
            <div class="acc-form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" placeholder="Enter full name" required>
            </div>

            <div class="acc-form-group">
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Enter email address" required>
            </div>

            <div class="acc-form-group">
                <label for="password">Password</label>
                <input type="password"  name="password" placeholder="Enter password" required>
            </div>

            <div class="acc-form-group">
                <label for="password-confirm">Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm password" required>
            </div>
            <div class="admin-add">
            <button type="submit" class="btn-acc">Create Account</button>
            </div>
        </form>
    </div>
</div>
@endsection
