<?php

namespace App\Http\Controllers;
use App\Models\jobposts;
use App\Models\CV;
use DB;
use Auth;
use Illuminate\Http\Request;

class jobsController extends Controller
{
    public function Post(){
        return view('jobportal.post');
    }
   
    public function jobPost(Request $request)
    {
        // Validate the request
        $request->validate([
            'img' => 'required',
            'title' => 'required',
            'company' => 'required',
            'location' => 'required',
            'vacancy' => 'required',
            'job_type' => 'required',
            'description' => 'required',
            'requirements' => 'required',
            'salary' => 'required',
            'deadline' => 'required',
        ]);
        
        


        $data = new Jobposts();
        $data->user_id = session()->get('user')->id;
        if(
            $image=$request->hasFile('img')){
            $file=$request->file('img');
            $fileName=$file->getClientOriginalName();
            $request->img->move(public_path('img'),$fileName);
            $data->img=$fileName;
        }
        $data->title = $request->title;
        $data->company = $request->company;
        $data->location = $request->location;
        $data->vacancy = $request->vacancy;
        $data->job_type = $request->job_type;
        $data->description = $request->description;
        $data->requirements = $request->requirements;
        $data->salary = $request->salary;
        $data->deadline = $request->deadline;
        $data->save();

        // Redirect or show a success message
        return redirect()->route('post')->withErrors(['errors'=>"Job Posted Successfully"]);
    }
    public function upload(Request $request) {
        if($request->hasFile('img_name'))
        $image=$request->files('img_name');
        $image->store('/image','public');
        return back()->withInput(['image_name'=>$image]);
    
       } 
       public function showJobList()
       {
           
           $jobs = Jobposts::where('status', '!=', 'banned')->paginate(4);
           return view('jobportal.findJob', ['jobs' => $jobs]);
       }
       

    public function filterJobs(Request $request)
{
    // Get the selected job type from the request
    $jobType = $request->input('job_type');
    
    // Query jobs based on the selected job type
    $query = Jobposts::query();
    
    if ($jobType) {
        $query->where('job_type', $jobType);
    }
    
    // Fetch the jobs with pagination
    $jobs = $query->paginate(10);

    return view('jobportal.findJob', compact('jobs'));
}
public function jobListingByTitle(Request $request, $job_title)
{
    $query = Jobposts::query();
    $query->where('title', 'LIKE', '%' . $job_title . '%');
    $jobs = $query->paginate(10); 
    return view('jobportal.findJob', ['jobs' => $jobs]);
}





    
       public function jobDetail($id){
        
        $jobs = DB::table('jobposts')
            ->join('users', 'jobposts.user_id', '=', 'users.id')
            ->where('jobposts.id', $id)
            ->select('jobposts.*', 'users.company_name','users.email')
            ->get();
        
        return view('jobportal.jobdetail',['jobs'=>$jobs]);
    }
    public function CV($job_id)
    {
        if (session()->has('user') ) {
            // Store job_id in session for later use
            session()->put('job_id', $job_id);
            return view('jobportal.cvform');
        } else {
            return redirect()->route('login')->withErrors(['errors' => "You need to login first!"]);
        }
    }
    
    public function uploadCV(Request $request)
    {
       
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cer1' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'cer2' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);
    
       
        $job_id = session()->get('job_id');
    
        $cv = new CV();
        $cv->user_id = session()->get('user')->id; 
        $cv->job_id = $job_id; 
    
        
        if ($request->hasFile('resume')) {
            $resume = $request->file('resume');
            $resumeName = time() . '-' . $resume->getClientOriginalName();
            $resume->move(public_path('cv'), $resumeName);
            $cv->resume = $resumeName;
        }
    
        if ($request->hasFile('cer1')) {
            $cer1 = $request->file('cer1');
            $cer1Name = time() . '-' . $cer1->getClientOriginalName();
            $cer1->move(public_path('certificates'), $cer1Name);
            $cv->cer1 = $cer1Name;
        }
    
        if ($request->hasFile('cer2')) {
            $cer2 = $request->file('cer2');
            $cer2Name = time() . '-' . $cer2->getClientOriginalName();
            $cer2->move(public_path('certificates'), $cer2Name);
            $cv->cer2 = $cer2Name;
        }
        $cv->status='under review';
        $cv->phone = $request->phone;
        $cv->save();
    
        // Redirect or show a success message
        return back()->withErrors(['errors' => "Upload Successfully!"]);
    }
    
    public function searchJobs(Request $request) {
        $request->validate([
            'query' => 'required',
            'location' => 'required'
        ]);
    
        $query = $request->input('query');
        $location = $request->input('location');
    
        // Build the query
        $jobs = Jobposts::query();
    
        // Check if the user provided a job title/keyword
        if ($query) {
            $jobs->where('title', 'like', "%$query%");
        }
    
        // Check if the user provided a location
        if ($location) {
            if ($location == 'Others') {
                // Check for jobs with locations outside the predefined options
                $myanmarLocations = [
                    'Yangon,Myanmar', 'Mandalay,Myanmar', 'Ayeyarwaddy,Myanmar', 
                    'Naypyidaw,Myanmar', 'Sagaing,Myanmar', 'Bago,Myanmar', 
                    'TaninTharyi,Myanmar', 'Magway,Myanmar', 'Shan State,Myanmar',
                    'Chin State,Myanmar', 'Kachin State,Myanmar', 'Mon State,Myanmar',
                    'Rakhine State,Myanmar', 'Kayah State,Myanmar', 'Kayin,Myanmar'
                ];
                $jobs->whereNotIn('location', $myanmarLocations);
            } else {
                // Check for jobs within the selected location
                $jobs->where('location', 'like', "%$location%");
            }
        }
    
        // Execute the query and paginate the results
        $jobs = $jobs->paginate(10);
    
        // Return the search results view with the job listings
        return view('jobportal.search', [
            'jobs' => $jobs,
        ]);
    }
    


    
    


   
}
