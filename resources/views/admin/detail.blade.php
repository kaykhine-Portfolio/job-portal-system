@extends('admin.layout')

@section('content')
<div class="job-detail-page">
@if($errors->any())
<div class="alert alert-warning text-danger">
  <ul>
   @foreach($errors->all() as $error)
   <li>{{$error}}</li>
   @endforeach
  </ul>
</div>
@endif
@foreach ($jobs as $job)
    <div class="detail.header">
        <h1>{{ $job->title }}</h1>
        <span class="status1 {{ $job->status == 'banned' ? 'banned' : (\Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($job->deadline)) ? 'inactive' : 'active') }}">
                    {{ $job->status == 'banned' ? 'Banned' : (\Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($job->deadline)) ? 'Inactive' : 'Active') }}
                </span>
    </div>
    
    <div class="ad-details">
        <p><strong>Company:</strong> {{ $job->company }}</p>
        <p><strong>Location:</strong>{{ $job->location }} </p>
        <p><strong>Job Type:</strong> {{ $job->job_type }}</p>
        <p><strong>Vacancy:</strong>{{ $job->vacancy }} </p>
        <p><strong>Salary:</strong> {{ $job->salary }}</p>
        <p><strong>Description:</strong> {{ $job->description }}</p>
        <p><strong>Requirements:</strong> {{ $job->requirements }}</p>
        <p><strong>Posted on:</strong>{{ \Carbon\Carbon::parse($job->created_at)->format('d M Y') }} </p>
        <p><strong>Deadline:</strong>{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }} </p>
    </div>


       
    <form action="{{ route('ban.job', $job->id) }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="btn-ban" >Ban Job</button>
</form>


   @endforeach
</div>
@endsection
