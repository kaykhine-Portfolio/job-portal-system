@extends('admin.layout')
@section('content')
<div class="admin-container mt-5">
    <div class="row">
        <!-- Total Jobseekers -->
        <div class="dashcol">
            <div class="dashcard dashcard-hover jobseekers-card text-white">
                <div class="dashcard-body text-center">
                    <h4>Jobseekers</h4>
                    <h3>{{ $totalJobSeekers }}</h3> 
                </div>
            </div>
        </div>

        <!-- Total Employers -->
        <div class="dashcol">
            <div class="dashcard dashcard-hover employers-card text-white">
                <div class="dashcard-body text-center">
                    <h4>Employers</h4>
                    <h3>{{ $totalEmployers }}</h3> 
                </div>
            </div>
        </div>

        <!-- Total Job Posts -->
        <div class="dashcol">
            <div class="dashcard dashcard-hover jobposts-card text-white">
                <div class="dashcard-body text-center">
                    <h4>Job Posts</h4>
                    <h3>{{ $totalJobPosts }}</h3> 
                </div>
            </div>
        </div>

        <!-- Total Messages -->
        <div class="dashcol">
            <div class="dashcard dashcard-hover messages-card text-white">
                <div class="dashcard-body text-center">
                    <h4>Messages</h4>
                    <h3>{{ $totalMessages }}</h3> 
                </div>
            </div>
        </div>
    </div>

    <!-- Job Posts by Day -->
    <h2 class="mt-5">Job Posts by Day</h2>
    <div style="width: 100%; height: 400px;">
        <canvas id="jobPostsChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctx = document.getElementById('jobPostsChart').getContext('2d');
    var jobPostsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($days),
            datasets: [{
                label: 'Job Posts by Day',
                data: @json($postTotals),
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 2,
                pointBackgroundColor: 'rgba(75, 192, 192, 1)',
                fill: true,
                tension: 0.3,
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1
                }
            },
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
            }
        }
    });
</script>
@endsection
