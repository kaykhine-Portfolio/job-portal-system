@extends('jobportal.layout')
@section('content')

<!-- Post a Job Start-->
<div class="post-job-area section-padding2">
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            
            <nav class="breadcrumb mb-30">
                <a class="breadcrumb-item" href="#">Home</a>
                <span class="breadcrumb-item active">Post A Job</span>
            </nav>
        </div>
    </div>
    <div class="postcontainer">
        <div class="postrow">
            <div class="col-lg-12">
                <div class="section-tittle text-center">
                    <h2>Post a Job</h2>
                </div>
            </div>
        </div>
        @if($errors->any())

<div class="alert alert-warning text-danger">
<ul>

@foreach($errors->all() as $error)
<li>{{$error}}</li>

@endforeach
</ul>
</div>
@endif
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form action="{{route('jobs.post')}}" method="POST" class="post-job-form" enctype="multipart/form-data">
                    @csrf
                    
                    
                    <div class="postform-group">
                        <label class="form-label">Image Preview</label>
                        <img src="" id="imgPreview" alt="Image Preview" style="width:100px; height:100px; display:none;">
                        <p id="noImage" style="display:block;">No image selected</p>
                    </div>
                    <div class="postform-group">
                        <label for="imgInput" class="custom-file-upload">Choose File</label>
                        <input type="file" class="form-control" name="img" id="imgInput">
                    </div>

                    <div class="postform-group">
                        <label for="job-title">Job Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="postform-group">
                        <label for="company-name">Company Name</label>
                        <input type="text" class="form-control"  name="company" required>
                    </div>
                    <div class="postform-group">
                        <label for="location">Location</label>
                        <input type="text" class="form-control"  name="location" required>
                    </div>
                    <div class="postform-group">
                        <label for="vacancy">Vacancy</label>
                        <input type="text" class="form-control" name="vacancy" required>
                    </div>
                    <div class="postform-group">
                        <label for="job_type">Job Type</label>
                        <input type="text" class="form-control" name="job_type" required>
                    </div>
                    <div class="postform-group">
                        <label for="job-description">Job Description</label>
                        <textarea class="form-control" name="description" rows="5" required></textarea>
                    </div>
                    <div class="postform-group">
                        <label for="job-description">Requirements</label>
                        <textarea class="form-control" name="requirements" rows="5" required></textarea>
                    </div>
                    <div class="postform-group">
                        <label for="salary">Salary</label>
                        <input type="text" class="form-control" name="salary" required>
                    </div>
                    
                    <div class="postform-group">
                        <label for="application-deadline">Application Deadline</label>
                        <input type="date" class="form-control" id="application-deadline" name="deadline" required>
                    </div>
                    <div class="postform-group">
                <button type="submit" class="post-job-btn">Post Job</button>
            </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Post a Job End-->
<script>
  document.getElementById('imgInput').addEventListener('change', function(event) {
    const [file] = event.target.files;
    const imgPreview = document.getElementById('imgPreview');
    const noImage = document.getElementById('noImage');

    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        imgPreview.src = e.target.result;
        imgPreview.style.display = 'block';
        noImage.style.display = 'none';
      }
      reader.readAsDataURL(file);
    } else {
      imgPreview.style.display = 'none';
      noImage.style.display = 'block';
    }
  });
</script>

@endsection
