<?php

namespace App\Http\Controllers;
use App\Models\Jobposts;

abstract class Controller
{
    public function index() {
        // Fetch latest 4 jobs that are not banned and are unique by title
        $jobs = Jobposts::where('status', '!=', 'banned')
                        ->latest()
                        ->limit(4)
                        ->get()
                        ->unique('title');
    
        return view('jobportal.index', ['jobs' => $jobs]);
    }
    
}
