@extends('jobportal.layout')
@section('content')

<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            
            <nav class="breadcrumb mb-30">
                <a class="breadcrumb-item" href="#">Home</a>
                <span class="breadcrumb-item active">Privacy&Policy</span>
            </nav>
        </div>
    </div>
</div>

<div class="privacy-page">
        <div class="privacy-content">
            <div class="privacy-image">
                <img src="/img/p1.jpg" alt="Privacy Image">
            </div>
            <h1>Privacy Policy</h1>
            <div class="privacy-item">
                <h2>Introduction</h2>
                <p>Welcome to JobHub. We are committed to protecting your privacy and ensuring that your personal information is handled in a safe and responsible manner.</p>
                <p>This Privacy Policy outlines how we collect, use, and protect your information when you use our website and services.</p>
            </div>
            <div class="privacy-item">
                <h2>Information We Collect</h2>
                <p>We may collect the following types of information:</p>
                <ul>
                    <li><strong>Personal Information:</strong> Information that identifies you personally, such as your name, email address, phone number, and resume details.</li>
                    <li><strong>Usage Information:</strong> Information about how you use our website, such as your search queries, job applications, and preferences.</li>
                    <li><strong>Technical Information:</strong> Information about your device and internet connection, including your IP address, browser type, and operating system.</li>
                </ul>
            </div>
            <div class="privacy-item">
                <h2>How We Use Your Information</h2>
                <p>We use the information we collect for the following purposes:</p>
                <ul>
                    <li>To provide and improve our services.</li>
                    <li>To personalize your experience on our website.</li>
                    <li>To communicate with you about your account, job applications, and other updates.</li>
                    <li>To protect the security and integrity of our website.</li>
                    <li>To comply with legal obligations and enforce our policies.</li>
                </ul>
            </div>
            <div class="privacy-item">
                <h2>How We Protect Your Information</h2>
                <p>We implement a variety of security measures to protect your personal information:</p>
                <ul>
                    <li><strong>Encryption:</strong> We use encryption technologies to secure your data during transmission and storage.</li>
                    <li><strong>Access Controls:</strong> We limit access to your information to authorized personnel only.</li>
                    <li><strong>Regular Audits:</strong> We conduct regular security audits and updates to ensure our systems remain secure against emerging threats.</li>
                </ul>
            </div>
            <div class="privacy-item">
                <h2>Your Rights</h2>
                <p>You have the right to:</p>
                <ul>
                    <li>Access and update your personal information.</li>
                    <li>Request the deletion of your personal information.</li>
                    <li>Object to the processing of your personal information.</li>
                    <li>Request the transfer of your personal information to another service provider.</li>
                </ul>
                <p>To exercise these rights, please contact our support team.</p>
            </div>
            <div class="privacy-item1">
                <h2>Contact Us</h2>
                <h5>If you have any questions or concerns about our Privacy Policy, please contact us at:</h5>
                <p>Email: jobhub@gmail.com</p>
                <p>Address: Yangon,Myanmar (OR) </p>
                <div class="link"><a href="{{route('contact')}}"><p>Click Here</p></a></div>
                
            </div>
        </div>
</div>
@endsection