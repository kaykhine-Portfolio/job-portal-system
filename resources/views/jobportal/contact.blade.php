@extends('jobportal.layout')
@section('content')

<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            
            <nav class="breadcrumb mb-30">
                <a class="breadcrumb-item" href="#">Home</a>
                <span class="breadcrumb-item active">Contact Us</span>
            </nav>
        </div>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="contact-container">
                <h2 class="contact-title">Get in Touch</h2>
                <div class="contact-form-wrapper">
                @if($errors->any())
<div class="alert alert-warning text-danger">
  <ul>
   @foreach($errors->all() as $error)
   <li>{{$error}}</li>
   @endforeach
  </ul>
</div>
@endif
                <form class="contact-form" action="{{ route('contactus') }}" method="post" novalidate="novalidate">
    @csrf
    <div class="message-section">
        <div class="form-group">
            <textarea class="form-control" name="message" cols="30" rows="4" placeholder="Enter Message"></textarea>
        </div>
        <div class="form-group">
            <input class="form-control" name="name" type="text" value="{{session()->get('user')->name}}">
        </div>
        <div class="form-group">
            <input class="form-control" name="email" type="email" value="{{session()->get('user')->email}}">
        </div>
        <div class="form-group mt-3">
            <button type="submit" class="button button-contactForm boxed-btn">Send</button>
                </div>
    </div>
                        <div class="address-section">
                            <div class="contact-info">
                                <span class="contact-info__icon"><i class="ti-home"></i></span>
                                <div class="media-body">
                                    <h3>Buttonwood, California.</h3>
                                    <p>Rosemead, CA 91770</p>
                                </div>
                            </div>
                            <div class="contact-info">
                                <span class="contact-info__icon"><i class="ti-tablet"></i></span>
                                <div class="media-body">
                                    <h3>+1 253 565 2365</h3>
                                    <p>Mon to Fri 9am to 6pm</p>
                                </div>
                            </div>
                            <div class="contact-info">
                                <span class="contact-info__icon"><i class="ti-email"></i></span>
                                <div class="media-body">
                                    <h3>support@colorlib.com</h3>
                                    <p>Send us your query anytime!</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
