@extends('admin.layout')

@section('content')
<div class="all-jobs-page content">
    <div class="page-header">
        @if($errors->any())
        <div class="alert alert-warning text-danger">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <h1>All Jobs</h1>
    </div>

    <div class="job-cards">
        @foreach($jobs as $job)
        <div class="job-card">
            <div class="job-card-header">
                <h2>{{ $job->title }}</h2>
                <span class="status1 {{ $job->status == 'banned' ? 'banned' : (\Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($job->deadline)) ? 'inactive' : 'active') }}">
                    {{ $job->status == 'banned' ? 'Banned' : (\Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($job->deadline)) ? 'Inactive' : 'Active') }}
                </span>
            </div>
            <div class="job-card-body">
                <p><strong>Company Name:</strong> {{ $job->company }}</p>
                <p><strong>Job Type:</strong> {{ $job->job_type }}</p>
                <p><strong>Post Date:</strong> {{ $job->created_at->format('Y-m-d') }}</p>
                <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</p>
            </div>
            <div class="job-card-footer">
                <a href="{{route('admin.detail',$job->id)}}" class="btn-view">View</a>
                <form action="{{ route('jobs.de', $job->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-de" onclick="return confirm('Are you sure you want to delete this job post?');">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination-area pb-115 text-center">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="single-wrap d-flex justify-content-center">
                        <nav aria-label="Page navigation example">
                            {{ $jobs->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
