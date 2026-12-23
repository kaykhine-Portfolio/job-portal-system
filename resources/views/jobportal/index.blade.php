@extends('jobportal.layout')
@section('content')
<!-- slider Area Start-->
 <style>
    .search-form1 button:hover {
    background-color:rgb(90, 194, 112);
    box-shadow: 0 0 10px rgba(233, 30, 99, 0.5);   
}

 </style>
 
<div class="slider-area">


    <!-- Mobile Menu -->
    <div class="slide">
        <div class="single-slider slider-height d-flex align-items-center">
            <div class="slider-for">
                <div><img src="/img/bgimg1.jpeg" alt="Slide 1"></div>
                <div><img src="/img/bg1.png" alt="Slide 2"></div>
                <div><img src="/img/bg2.jpg" alt="Slide 3"></div>
                <div><img src="/img/bg3.jpg" alt="Slide 4"></div>
            </div>
            <div class="bgcontainer">
                <div class="bgrow">
                    <div class="caption">
                        <h1>Door To Your Dream Job</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Box -->
    <div class="row1">
  <div class="col-xl-8">
    <!-- form -->
    <form action="{{ route('search') }}" method="GET" class="search-box1" >
      <div class="input-form1">
        <input type="text" name="query" placeholder="Job Title or keyword" value="">
      </div>
      <div class="select-form1">
        <div class="select-itms1">
          <select name="location" value="" >
            <option value="">Select Location</option>
            <option value="Yangon,Myanmar" {{ request()->input('location') == 'Yangon,Myanmar' ? 'selected' : '' }}>Yangon,Myanmar</option>
            <option value="Mandalay,Myanmar" {{ request()->input('location') == 'Mandalay,Myanmar' ? 'selected' : '' }}>Mandalay,Myanmar</option>
            <option value="Ayeyarwaddy,Myanmar" {{ request()->input('location') == 'Ayeyarwaddy,Myanmar' ? 'selected' : '' }}>Ayeyarwaddy,Myanmar</option>
            <option value="Naypyidaw,Myanmar" {{ request()->input('location') == 'Naypyidaw,Myanmar' ? 'selected' : '' }}>Naypyidaw,Myanmar</option>
            <option value="Sagaing,Myanmar" {{ request()->input('location') == 'Sagaing,Myanmar' ? 'selected' : '' }}>Sagaing,Myanmar</option>
            <option value="Bago,Myanmar" {{ request()->input('location') == 'Bago,Myanmar' ? 'selected' : '' }}>Bago,Myanmar</option>
            <option value="TaninTharyi,Myanmar" {{ request()->input('location') == 'TaninTharyi,Myanmar' ? 'selected' : '' }}>TaninTharyi,Myanmar</option>
            <option value="Magway,Myanmar" {{ request()->input('location') == 'Magway,Myanmar' ? 'selected' : '' }}>Magway,Myanmar</option>
            <option value="Shan State,Myanmar" {{ request()->input('location') == 'Shan State,Myanmar' ? 'selected' : '' }}>Shan State,Myanmar</option>
            <option value="Chin State,Myanmar" {{ request()->input('location') == 'Chin State,Myanmar' ? 'selected' : '' }}>Chin State,Myanmar</option>
            <option value="Kachin State,Myanmar" {{ request()->input('location') == 'Kachin State,Myanmar' ? 'selected' : '' }}>Kachin State,Myanmar</option>
            <option value="Mon State,Myanmar" {{ request()->input('location') == 'Mon State,Myanmar' ? 'selected' : '' }}>Mon State,Myanmar</option>
            <option value="Rakhine State,Myanmar" {{ request()->input('location') == 'Rakhine State,Myanmar' ? 'selected' : '' }}>Rakhine State,Myanmar</option>
            <option value="Kayah State,Myanmar" {{ request()->input('location') == 'Kayah State,Myanmar' ? 'selected' : '' }}>Kayah State,Myanmar</option>
            <option value="Kayin,Myanmar" {{ request()->input('location') == 'Kayin,Myanmar' ? 'selected' : '' }}>Kayin,Myanmar</option>
            <option value="Others" {{ request()->input('location') == 'Others' ? 'selected' : '' }}>Others</option>


          </select>
        </div>
      </div>
      <div class="search-form1">
        <button type="submit" style="hover:background-color:green;">Find Job</button>
      </div>
    </form>
  </div>
</div>

        
        
       
        <div class="our-services1 section-pad-t30">
    <div class="container1">
        
        <div class="service_rows">
            <div class="col-lg-12">
                <div class="section-tittle text-center">
                    <h2>Browse Latest Job Titles </h2>
                </div>
            </div>
        </div>
        <div class="rows">
    @foreach($jobs as $job)
    <div class="title">
        <div class="single-services text-center mb-30">
            <div class="services-ion">
                <i class="fa-solid fa-suitcase"></i>
            </div>
            <div class="services-cap1">
                <h5><a href="{{ route('job.title', ['job_title' => $job->title]) }}">{{$job->title}}</a></h5>
            </div>
        </div>
    </div>
    @endforeach
</div>


        <!-- More Btn -->
        <!-- Section Button -->
        <div class="service_rows">
            <div class="col-lg-12">
                <div class="browse-btn1 text-center mt-50">
                    <a href="{{ route('find') }}" class="border-btn2">Browse All Sectors</a>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Our Services End -->
        <!-- How  Apply Process Start-->
        <div class="container" style="margin-top:-100px;">
        <!-- Section Tittle -->
        <div class="row">
            <div class="col-lg-12">
                <div class="new-section-tittle white-text text-center">
                    <span>Apply process</span>
                    <h2> How it works</h2>
                </div>
            </div>
        </div>
        <!-- Apply Process Caption -->
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="new-single-process text-center mb-30">
                    <div class="new-process-ion">
                        <span class="flaticon-search"></span>
                    </div>
                    <div class="new-process-cap">
                    <h5>1. Search for a Job</h5>
                    <p>Browse through thousands of job listings from top companies and find the ones that match your skills and interests.</p>
                </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="new-single-process text-center mb-30">
                    <div class="new-process-ion">
                        <span class="flaticon-curriculum-vitae"></span>
                    </div>
                    <div class="new-process-cap">
                    <h5>2. Apply for the Job</h5>
                    <p>Create a profile, upload your resume, and apply for jobs with just a few clicks. Our system makes it easy and fast.</p>
                </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="new-single-process text-center mb-30">
                    <div class="new-process-ion">
                        <span class="flaticon-tour"></span>
                    </div>
                    <div class="new-process-cap">
                    <h5>3. Get Hired</h5>
                    <p>Receive interview invitations,communicate with employers,and land your dream job. </p>
                </div>
                </div>
            </div>
        </div>
    </div>
    </div>

        <!-- How  Apply Process End-->
        <!-- Include Slick Carousel CSS and JS -->

        <script type="text/javascript">
    $(document).ready(function(){
        $('.slider-for').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            dots: true,
            arrows: false,
            fade: true,
            cssEase: 'linear'
        });
    });
</script>

         
        

@endsection