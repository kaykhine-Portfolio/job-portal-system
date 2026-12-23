@extends('jobportal.layout')
@section('content')


<div class="register">
    <div class="register-container m-auto">
        <div class="register-form">
            <h2>Register to JobHub</h2>
            @if($errors->any())

<div class="alert alert-warning text-danger">
<ul>

@foreach($errors->all() as $error)
<li>{{$error}}</li>

@endforeach
</ul>
</div>
@endif
            <form method="POST" action="{{ route('userregister') }}">
                @csrf

                <div class="form-group">
                    <label for="type">Register as</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="job_seeker">Job Seeker</option>
                        <option value="employer">Employer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" type="text" class="form-control" name="name" required>
                </div>

                <div class="form-group hidden" id="company_name_group">
                    <label for="company_name">Company Name</label>
                    <input id="company_name" type="text" class="form-control" name="company_name">
                </div>

                <div class="form-group hidden" id="education_group">
                    <label for="education">Education Background</label>
                    <input id="education" type="text" class="form-control" name="education">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" class="form-control" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" class="form-control" name="password" required>
                </div>

                <div class="form-group">
                    <label for="password-confirm">Confirm Password</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                </div>

                <button type="submit" class="register-btn1">Register</button>
                <button type="reset" class="register-btn">Cancel</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('type').addEventListener('change', function() {
        var userType = this.value;
        var companyNameGroup = document.getElementById('company_name_group');
        var educationGroup = document.getElementById('education_group');
        
        if (userType === 'employer') {
            companyNameGroup.classList.remove('hidden');
            educationGroup.classList.add('hidden');
        } else if (userType === 'job_seeker') {
            educationGroup.classList.remove('hidden');
            companyNameGroup.classList.add('hidden');
        } else {
            companyNameGroup.classList.add('hidden');
            educationGroup.classList.add('hidden');
        }
    });
</script>

@endsection
