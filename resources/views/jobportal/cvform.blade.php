@extends('jobportal.layout')
@section('content')


<div class="cv">
<div class="cv-container">
        <h1>Upload Your CV</h1>
        @if($errors->any())
<div class="alert alert-warning text-danger">
  <ul>
   @foreach($errors->all() as $error)
   <li>{{$error}}</li>
   @endforeach
  </ul>
</div>
@endif
        <form action="{{ route('cv.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="cv-form-group">
        <label for="name">Full Name</label>
        <input type="text" name="name" class="form-control" value="{{session()->get('user')->name}}" required>
    </div>
    <div class="cv-form-group">
        <label for="email">Email Address</label>
        <input type="email" name="email" class="form-control" value="{{session()->get('user')->email}}" required>
    </div>
    <div class="cv-form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" name="phone" class="form-control" placeholder="123-456-7890" required>
    </div>
    <div class="cv-form-group">
        <label for="resume">Upload Your Resume (CV)</label>
        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
    </div>
    <div class="cv-form-group">
        <label for="cer1">Upload Your Certificates (Optional)</label>
        <input type="file" name="cer1" class="form-control" accept=".pdf,.doc,.docx">
    </div>
    <div class="cv-form-group">
        <label for="cer2">Upload Another Certificate (Optional)</label>
        <input type="file" name="cer2" class="form-control" accept=".pdf,.doc,.docx">
    </div>
    
    <button type="submit" class="cv-btn">Submit</button>
</form>

    </div>
    </div>
@endsection