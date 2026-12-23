@extends('jobportal.layout')
@section('content')

<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            
            <nav class="breadcrumb mb-30">
                <a class="breadcrumb-item" href="#">Home</a>
                <span class="breadcrumb-item active">FAQ</span>
            </nav>
        </div>
    </div>
</div>
<div class="faq-page">

        
        <div class="faq-content">
            
    <h1>Frequently Asked Questions</h1>

    <div class="faq-item">
        <h2>What is JobHub?</h2>
        <p>JobHub is a comprehensive job portal designed to connect job seekers with employers. Our platform provides a variety of features to help you navigate the job market effectively. Job seekers can browse job listings, upload and manage their resumes, and track their applications. Employers can post job openings, search for qualified candidates, and manage their recruitment process.</p>
        <p>Our goal is to make the job search process easier and more efficient for both job seekers and employers. We offer advanced search filters, personalized job recommendations, and tools to help you manage your job search or recruitment efforts effectively.</p>
    </div>

    <div class="faq-item">
        <h2>How do I create an account?</h2>
        <p>Creating an account on JobHub is simple and quick. Follow these steps to get started:</p>
        <ol>
            <li>Click the "Sign Up" button located at the top right corner of the homepage.</li>
            <li>Choose whether you are signing up as a job seeker or an employer.</li>
            <li>Fill in the required details such as your email address, a secure password, and basic personal information.</li>
            <li>Verify your email address by clicking on the verification link sent to your inbox.</li>
            <li>Once verified, log in to your account and complete your profile by adding additional information like your resume, skills, and work experience (for job seekers) or company details and job preferences (for employers).</li>
        </ol>
        <p>If you encounter any issues during the registration process, please contact our support team for assistance.</p>
    </div>

    <div class="faq-item">
        <h2>How can I apply for a job?</h2>
        <p>Applying for a job on JobHub is straightforward. Here’s how you can apply for a job listing:</p>
        <ol>
            <li>Log in to your JobHub account.</li>
            <li>Use the search bar or browse through the categories to find job listings that match your interests and qualifications.</li>
            <li>Click on the job title to view the full job description and requirements.</li>
            <li>If you meet the qualifications and are interested in the position, click the "Apply" button.</li>
            <li>Upload your resume and any additional documents required by the employer. You may also be asked to fill out a short application form.</li>
            <li>Submit your application and wait for a response from the employer. You can track the status of your application through your JobHub account.</li>
        </ol>
        <p>Make sure your resume and cover letter are tailored to the job you’re applying for to increase your chances of being noticed.</p>
    </div>

    <div class="faq-item">
        <h2>How does JobHub protect my data?</h2>
        <p>At JobHub, we take your privacy and security very seriously. We implement robust security measures to protect your personal and sensitive information. Here’s how we safeguard your data:</p>
        <ul>
            <li><strong>Encryption:</strong> We use encryption technologies to secure your data during transmission and storage.</li>
            <li><strong>Secure Servers:</strong> Our servers are protected by advanced security protocols and firewalls to prevent unauthorized access.</li>
            <li><strong>Privacy Policies:</strong> We adhere to strict privacy policies and only collect data necessary for providing our services. We do not share your personal information with third parties without your consent.</li>
            <li><strong>Regular Audits:</strong> We conduct regular security audits and updates to ensure our systems remain secure against emerging threats.</li>
        </ul>
        <p>For more detailed information about how we handle your data, please review our <a href="privacy-policy.html">Privacy Policy</a>. If you have any concerns or questions about your data, please contact our support team.</p>
    </div>
</div>
</div>


@endsection