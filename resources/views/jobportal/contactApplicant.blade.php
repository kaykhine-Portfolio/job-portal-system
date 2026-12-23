@extends('jobportal.layout')
@section('content')
<div class="contactApplicant">
<div class="em-content-section">
@if($errors->any())
            <div class="alert alert-warning text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
            @endif
    <h2>Contact Applicant</h2>
    <form action="{{ route('contact.applicant') }}" method="POST">
        @csrf
        <div class="em-form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" class="emform-control" rows="6" required></textarea>
        </div>
        <div class="em-form-group">
            <label for="interview-date">Interview Date</label>
            <input type="date" id="interview-date" name="interview_date" class="emform-control" required>
        </div>
        <div class="em-form-group">
            <label for="interview-time">Interview Time</label>
            <input type="time" id="interview-time" name="interview_time" class="emform-control" required>
        </div>
        <div class="em-form-group">
            <label for="interview-location">Interview Location</label>
            <input type="text" id="interview-location" name="interview_location" class="emform-control" required>
        </div>
        <button type="submit" class="embtn">Send Message</button>
    </form>
</div>
</div>
@endsection
