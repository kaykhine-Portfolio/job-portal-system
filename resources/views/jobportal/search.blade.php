@extends('jobportal.layout')
@section('content')
<div class="search">
<form action="{{route('search')}}" method="get">
<div class="col-xl-9 col-lg-9 col-md-8" >
                        <!-- Featured_job_start -->
                        @if($jobs->count() > 0)
        <section class="featured-job-area">
            <div class="container">
                <!-- Count of Job list Start -->
                <div class="searchrow">
                    <div class="col-lg-12">
                        <div class="count-job mb-35">
                            <span>Jobs found: {{ $jobs->total() }}</span>
                        </div>
                    </div>
                </div>
                <!-- Count of Job list End -->

                <!-- Single job content -->
                @foreach($jobs as $job)
                    <div class="single-job-items mb-30" style="width:850px;">
                        <div class="job-items">
                            <div class="company-img">
                                <a href="#"><img src="/img/{{$job['img']}}" alt="" style="width:100px; height:100px;"></a>
                            </div>
                            <div class="job-tittle job-tittle2">
                                <a href="#">
                                    <h4>{{ $job->title }}</h4>
                                </a>
                                <ul>
                                    <li>{{ $job->company_name }}</li>
                                    <li><i class="fas fa-map-marker-alt"></i> {{ $job->location }}</li>
                                    <li>{{ $job->job_type }}</li>
                                </ul>
                            </div>
                        </div>
                        <div class="items-link items-link2 f-right">
                            <a href="{{route('detail', $job->id)}}">View</a>
                            <span>{{ $job->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination Start -->
                <div class="pagination-area pb-115 text-center">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="single-wrap d-flex justify-content-center">
                                    {{ $jobs->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Pagination End -->

            </div>
        </section>
    @else
    <div class="searchrow">
        <p>No Jobs Found <i class="fa fa-search"></i></p>
        </div>
    @endif
                 
    </div>
        </form>
         </div>
@endsection