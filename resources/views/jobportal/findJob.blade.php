@extends('jobportal.layout')
@section('content')

<div class="container-fluid">

    <div class="row px-xl-5">
        <div class="col-12">
            
            <nav class="breadcrumb mb-30">
                <a class="breadcrumb-item" href="#">Home</a>
                <span class="breadcrumb-item active">Find Jobs</span>
            </nav>
        </div>
    </div>

        <!-- Job List Area Start -->
        <div class="job-listing-area pt-120 pb-120">
        @if($errors->any())
            <div class="alert alert-warning text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="container">
                <div class="row">
                    <!-- Left content -->
                    <div class="col-xl-3 col-lg-3 col-md-4">
                        <div class="row">
                            <div class="col-12">
                                    <div class="small-section-tittle2 mb-45">
                                    <div class="ion"> <svg 
                                        xmlns="http://www.w3.org/2000/svg"
                                        xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="20px" height="12px">
                                    <path fill-rule="evenodd"  fill="rgb(27, 207, 107)"
                                        d="M7.778,12.000 L12.222,12.000 L12.222,10.000 L7.778,10.000 L7.778,12.000 ZM-0.000,-0.000 L-0.000,2.000 L20.000,2.000 L20.000,-0.000 L-0.000,-0.000 ZM3.333,7.000 L16.667,7.000 L16.667,5.000 L3.333,5.000 L3.333,7.000 Z"/>
                                    </svg>
                                    </div>
                                    <h4>Filter Jobs</h4>
                                </div>
                            </div>
                        </div>
                        <!-- Job Category Listing start -->
                        <div class="job-category-listing mb-50">
    <!-- single one -->
    <div class="single-listing">
        <!-- Form for filtering jobs -->
        <form method="GET" action="{{ route('job.list') }}">
            <!-- Job Type -->
            <div class="select-Categories pt-80 pb-50">
                <div class="small-section-tittle2">
                    <h4>Job Type</h4>
                </div>
                <label class="container">Full Time
                    <input type="radio" name="job_type" value="Full Time">
                    <span class="checkmark"></span>
                </label>
                <label class="container">Part Time
                    <input type="radio" name="job_type" value="Part Time">
                    <span class="checkmark"></span>
                </label>
                <label class="container">Remote
                    <input type="radio" name="job_type" value="Remote">
                    <span class="checkmark"></span>
                </label>
                <label class="container">Freelance
                    <input type="radio" name="job_type" value="Freelance">
                    <span class="checkmark"></span>
                </label>
            </div>
            
            <!-- Submit Button -->
            <div class="single-listing">
                <button type="submit">Filter</button>
            </div>
        </form>
    </div>
</div>
                        <!-- Job Category Listing End -->
                    </div>
                    
                    <!-- Right content -->
                    <div class="col-xl-9 col-lg-9 col-md-8">
                        <!-- Featured_job_start -->
                        <section class="featured-job-area">
                            <div class="container">
                                <!-- Count of Job list Start -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="count-job mb-35">
                                            <span>{{ $jobs->total() }} Jobs found</span>
                                            
                                        </div>
                                    </div>
                                </div>
                                <!-- Count of Job list End -->
                                <!-- single-job-content -->
                                @foreach ($jobs as $job)
                                <div class="single-job-items mb-30" style="width:890px;">
    <div class="job-items" style="width:600px;">
        <div class="company-img">
            <a href="#"><img src="/img/{{$job['img']}}" alt="" style="width:100px; height:100px;"></a>
        </div>
        <div class="job-tittle job-tittle2">
            <a href="#">
                <h4>{{ $job->title }}</h4>
            </a>
            <ul>
                <li>{{ $job->company }}</li>
                <li><i class="fas fa-map-marker-alt"></i>{{ $job->location }}</li>
                <li>{{ $job->job_type }}</li>
                
            </ul>
        </div>
    </div>

    @if (session()->get('user'))
    @if (session()->get('user')->type === 'job_seeker')
    <div class="items-link items-link2 f-right">
        <div class="button-container">
            <a href="{{ route('detail', $job->id) }}" class="btn-view">View</a>

            <!-- Save Button with Form -->
            <form action="{{ route('save.job') }}" method="POST" style="display: inline;">
                @csrf
                <input type="hidden" name="job_id" value="{{ $job->id }}">
                <button type="submit" class="btn-save"><i class="fas fa-save"></i></button>
            </form>
        </div>
        <span>{{ $job->created_at->diffForHumans() }}</span>
    </div>
    @elseif (session()->get('user')->type === 'employer')
    <div class="items-link items-link2 f-right">
        <div class="button-container">
            <a href="{{ route('detail', $job->id) }}" class="btn-view">View</a>

            
        </div>
        <span>{{ $job->created_at->diffForHumans() }}</span>
    </div>
    @endif
    @else
    <div class="items-link items-link2 f-right">
        <div class="button-container" >
            <a href="{{ route('detail', $job->id) }}" class="btn-view">View</a>

            <!-- Save Button with Form -->
            <form action="{{ route('save.job') }}" method="POST" style="display: inline;">
                @csrf
                <input type="hidden" name="job_id" value="{{ $job->id }}">
                <button type="submit" class="btn-save"><i class="fas fa-save"></i></button>
            </form>
        </div>
        <span>{{ $job->created_at->diffForHumans() }}</span>
    </div>
    @endif


</div>
@endforeach

                            <!-- Pagination Start -->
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



                            <!-- Pagination End -->

                        </div>
                    </section>
                    <!-- Featured_job_end -->
                </div>
            </div>
        </div>
    </div>
    <!-- Job List Area End -->
    

@endsection