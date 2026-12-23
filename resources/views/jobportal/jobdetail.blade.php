@extends('jobportal.layout')
@section('content')

<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            
            <nav class="breadcrumb mb-30">
                <a class="breadcrumb-item" href="#">Home</a>
                <span class="breadcrumb-item active">Job Detail</span>
            </nav>
        </div>
    </div>
    @foreach ($jobs as $job)
<div class="job-post-company pt-120 pb-120">
            <div class="container">
                <div class="row justify-content-between">
                    <!-- Left Content -->
                    <div class="col-xl-7 col-lg-8">
                        <!-- job single -->
                        <div class="single-job-items mb-50" style="width:670px;">
                            <div class="job-items">
                                <div class="company-img company-img-details">
                                    <a href="#"><img src="/img/{{$job->img}}" alt=""></a>
                                </div>
                                <div class="job-tittle">
                                    <a href="#">
                                        <h4>{{ $job->title }}</h4>
                                    </a>
                                    <ul>
                                        <li>{{ $job->company }}</li>
                                        <li><i class="fas fa-map-marker-alt"></i>{{ $job->location }}</li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                          <!-- job single End -->
                       
                        <div class="job-post-details">
                            <div class="post-details1 mb-50">
                                <!-- Small Section Tittle -->
                                <div class="small-section-tittle">
                                    <h4>Job Description</h4>
                                    <p>{{ $job->description }}</p>
                                </div>
                                
                            </div>
                            <div class="post-details2  mb-50">
                                 <!-- Small Section Tittle -->
                                <div class="small-section-tittle">
                                    <h4>Required Knowledge, Skills, and Abilities</h4>
                                </div>
                               <ul>
                                   
                               @foreach (explode(',', $job->requirements) as $requirement)
                                    <li>{{ $requirement }}</li>
                                @endforeach
                               </ul>
                            </div>
                        </div>

                    </div>
                    <!-- Right Content -->
                    <div class="col-xl-4 col-lg-4">
                        <div class="post-details3  mb-50">
                            <!-- Small Section Tittle -->
                           <div class="small-section-tittle">
                               <h4>Job Overview</h4>
                           </div>
                          <ul>
                          <ul>
                            <li>Posted date : <span>{{ \Carbon\Carbon::parse($job->created_at)->format('d M Y') }}</span></li>
                            <li>Location : <span>{{ $job->location }}</span></li>
                            <li>Vacancy : <span>{{ $job->vacancy }}</span></li>
                            <li>Job nature : <span>{{ $job->job_type }}</span></li>
                            <li>Salary : <span>{{ $job->salary }}</span></li>
                            <li>Application date : <span>{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</span></li>
                        </ul>
                          </ul>
                          @if (session()->has('user'))
                          @if (session()->get('user')->type === 'job_seeker')
                        <div class="apply-btn2">
                       
                        <a href="{{ route('cv',['job_id' => $job->id])}}">Apply Now</a>
                       
                        </div>
                        @elseif (session()->get('user')->type === 'employer')
                        <div class="apply-btn2">
                       
                       
                       
                        </div>
                        @endif
                        @else
                        <div class="apply-btn2">
                       
                        <a href="{{ route('cv',['job_id' => $job->id])}}">Apply Now</a>
                       
                        </div>
                        @endif

                       
                       </div>
                        <div class="post-details4  mb-50">
                            <!-- Small Section Tittle -->
                           <div class="small-section-tittle">
                               <h4>Company Information</h4>
                           </div>
                           <ul>
                           <li>Name : <span>{{ $job->company_name }}</span></li>
                           <li>Email : <span>{{ $job->email }}</span></li>
                            </ul>
                       </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
@endsection
