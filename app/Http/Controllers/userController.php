<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Jobposts;
use App\Models\CV;
use App\Models\save;
use App\Models\contactApplicant;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Hash;
use DB;
use Auth;

class userController extends Controller
{
    
    public function About(){
        return view('jobportal.about');
    }
    public function Testimonials(){
        return view('jobportal.testimonials');
    }
    public function Contact() {
        if (session()->has('user')) {
            return view('jobportal.contact');
        } else {
            return redirect()->route('login')->withErrors(['errors'=>"You need to login first!"]); 
        }
    }
    
    public function contactMessage(Request $request) {
        $request->validate([
            'message' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|email',
        ]);
    
        $data = new Contact();
        $data->user_id = session()->get('user')->id;
        $data->msg = $request->message;
        $data->save();
    
        return back()->withErrors(['errors'=>"Successful!Message has been sent"]);
    }
    
    public function FAQ(){
        return view('jobportal.faq');
    }
    public function privacy(){
        return view('jobportal.privacy&policy');
    }
   
    public function Login(){
        return view('jobportal.login');
    }
    public function userLogin(Request $request)
{
    // Validate request data
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
        'type' => 'required|in:job_seeker,employer',
    ]);

    // Extract credentials and type from request
    $credentials = $request->only('email', 'password');
    $type = $request->input('type');

    // Check if user exists with the given email and type
    $user = User::where('email', $request->email)
                ->where('type', $type)
                ->first();

    if (!$user) {
        return back()->withErrors(['errors' => 'Email does not exist or type does not match.']);
    }

    // Attempt authentication with the given credentials
    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        session()->put('user', $user);

        
        return redirect('/jobportal');
    } else {
        // Authentication failed
        return back()->withErrors(['errors' => 'Invalid email or password.']);
    }
}


public function logout(){
    session()->forget('user');
    return view('jobportal.login');
}





    public function Register(){
        return view('jobportal.register');
    }
    public function userRegister(Request $request)
{
    
    $request->validate([
        'type' => 'required|in:job_seeker,employer',
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|confirmed',
    ]);

    
    if ($request->type === 'employer') {
        $request->validate([
            'company_name' => 'required',
        ]);
    } elseif ($request->type === 'job_seeker') {
        $request->validate([
            'education' => 'required',
        ]);
    }

   
    $data = $request->only(['type', 'name', 'email']);
    $data['company_name'] = $request->type === 'employer' ? $request->company_name : null;
    $data['education'] = $request->type === 'job_seeker' ? $request->education : null;
    $data['password'] = ($request->password);

    
    $user = User::create($data);

    if ($user) {
        return view('jobportal.login');
    } else {
        return back()->withErrors(['error' => 'Registration failed! Please try again.']);
    }
}


public function manageJobs()
{
    
    $jobs = Jobposts::where('user_id', auth()->id())->get();
    return view('jobportal.manageJob', compact('jobs'));
}
public function editJob($id)
{
    $job = Jobposts::findOrFail($id);
    return view('jobportal.editJob', compact('job'));
}

public function updateJob(Request $request, $id)
{
    $job = Jobposts::findOrFail($id);
    
    $request->validate([
        'title' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'job_type' => 'required|string|max:255',
        'salary' => 'required|numeric',
        'deadline'=>'required'
    ]);

    $job->update($request->all());

    return redirect()->route('manageJobs')->withErrors(['error' => 'Update Successfully.']);
}

public function deleteJob($id){
    Jobposts::where('id',$id)->delete();
    return back();
}




public function jobApplications() {
    $userId = Auth::id();

    // Fetch job applications for the logged-in employer
    $applications = CV::join('jobposts', 'c_v_s.job_id', '=', 'jobposts.id')
                      ->join('users', 'c_v_s.user_id', '=', 'users.id')
                      ->where('jobposts.user_id', $userId)
                      ->select('c_v_s.id', 'users.name', 'jobposts.title', 'c_v_s.created_at', 'c_v_s.status')
                      ->get();

    return view('jobportal.jobApplications', ['applications' => $applications]);
}

public function showApplicationDetails($id)
{
    // Fetch application details along with related job and user data
    $application = DB::table('c_v_s')
        ->join('users', 'c_v_s.user_id', '=', 'users.id')
        ->join('jobposts', 'c_v_s.job_id', '=', 'jobposts.id')
        ->where('c_v_s.id', $id)
        ->select(
            'c_v_s.id', // Include the application ID
            'users.name as applicant_name',
            'users.email',
            'c_v_s.phone',
            'jobposts.title as job_title',
            'jobposts.location',
            'jobposts.description',
            'c_v_s.resume',
            'c_v_s.cer1',
            'c_v_s.cer2',
            'c_v_s.created_at as date_applied',
            'c_v_s.status'
        )
        ->first();

    if (!$application) {
        return redirect()->back()->with('error', 'Application not found.');
    }

    return view('jobportal.applicationDetail', compact('application'));
}

public function downloadCV($filename)
{
    $filePath = public_path('cv/' . $filename);
    
    if (file_exists($filePath)) {
        return response()->download($filePath);
    } else {
        return redirect()->back()->withErrors(['error' => 'File not found!']);
    }
}

public function downloadCertificate($fileName)
{
    $filePath = public_path('certificates/' . $fileName);

    if (file_exists($filePath)) {
        return response()->download($filePath);
    } else {
        return redirect()->back()->withErrors(['errors' => 'File not found.']);
    }
}

public function updateApplicationStatus(Request $request, $id)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'status' => 'required|string|in:Under Review,Accepted,Rejected',
    ]);

    // Find the application and update the status
    $application = DB::table('c_v_s')->where('id', $id)->first();
    if (!$application) {
        return redirect()->back()->with('error', 'Application not found.');
    }

    // Update the status
    DB::table('c_v_s')
        ->where('id', $id)
        ->update(['status' => $validatedData['status']]);

    // Redirect back to the application details page with a success message
    return redirect()->route('app.detail', $id)->withErrors(['errors' => "Status Updated Successfully!"]);
}
public function sendMessage($cv_id) {
    session()->put('cv_id', $cv_id);
    return view('jobportal.contactApplicant');
}
public function contactApplicant(Request $request)
{
    // Validate the incoming request data
    $request->validate([
        'message' => 'required|string',
        'interview_date' => 'required|date',
        'interview_time' => 'required|date_format:H:i',
        'interview_location' => 'required|string',
    ]);

    // Retrieve cv_id from session
    $cv_id = session()->get('cv_id');

    if (!$cv_id) {
        return back()->withErrors(['errors' => 'CV ID not found.']);
    }

    // Create a new contact message entry
    $contactMessage = new ContactApplicant();
    $contactMessage->cv_id = $cv_id;
    $contactMessage->user_id = session()->get('user')->id;
    $contactMessage->message = $request->message;
    $contactMessage->interview_date = $request->interview_date;
    $contactMessage->interview_time = $request->interview_time;
    $contactMessage->interview_location = $request->interview_location;
    $contactMessage->save();

    // Redirect back with a success message
    return back()->withErrors(['error' => 'Message sent successfully.']);
}




public function companyInfo() {
    $user = auth()->user(); 
    return view('jobportal.companyInfo', compact('user'));
}
public function updateCompanyInfo(Request $request)
{
    // Get the logged-in user
    $user = auth()->user();

    // Validate the incoming request data
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'company_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
    ]);

    // Update the user's information
    $user->update($validatedData);

    // Redirect back to the company info page with a success message
    return redirect()->route('companyInfo')->withErrors(['error' => 'Company Information is Updated!']);
}
public function seekerInfo() {
    $user = auth()->user(); 
    return view('jobportal.jobseekerInfo',compact('user')); 
}
public function updateProfile(Request $request)
{
    // Get the logged-in user
    $user = auth()->user();

    // Validate the incoming request data
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
    ]);

    // Update the user's information
    $user->update($validatedData);

    // Refresh the user session to reflect the updated data
    auth()->setUser($user);

    // Redirect back to the profile page with a success message
    return redirect()->route('seeker.info')->withErrors(['error' => 'Your Information is Updated!']);
}



public function settings() {
    return view('jobportal.setting'); 
}
public function updatePassword(Request $request)
{
    // Validate the input
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required',
    ]);

    // Check if the current password matches
    if (!Hash::check($request->current_password, Auth::user()->password)) {
        return back()->withErrors(['error' => 'The Current Password is Incorrect.']);
    }

    // Update the password
    $user = Auth::user();
    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->withErrors(['error' => 'Password Updated Successfully!']);
}

public function seekerApplication() {
    $userId = Auth::id();

    // Fetch job applications for the logged-in employer
    $applications = CV::join('jobposts', 'c_v_s.job_id', '=', 'jobposts.id')
                      ->join('users', 'c_v_s.user_id', '=', 'users.id')
                      ->where('c_v_s.user_id', $userId)
                      ->select('c_v_s.id', 'jobposts.company', 'jobposts.title', 'c_v_s.created_at', 'c_v_s.status')
                      ->get();

    return view('jobportal.seekerApp',['applications' => $applications]); 
}
public function seekerAppDetail($id){
    $application = DB::table('c_v_s')
        ->join('users', 'c_v_s.user_id', '=', 'users.id')
        ->join('jobposts', 'c_v_s.job_id', '=', 'jobposts.id')
        ->where('c_v_s.id', $id)
        ->select(
            'c_v_s.id', 
            'users.name as applicant_name',
            'users.email',
            'c_v_s.phone',
            'jobposts.title as job_title',
            'jobposts.location',
            'jobposts.description',
            'c_v_s.resume',
            'c_v_s.cer1',
            'c_v_s.cer2',
            'c_v_s.created_at as date_applied',
            'c_v_s.status'
        )
        ->first();

    if (!$application) {
        return redirect()->back()->with('error', 'Application not found.');
    }

    return view('jobportal.seekerappDetail', compact('application'));


}


public function seekerSettings() {
    return view('jobportal.seekerSetting');
}




    
    public function Jobseeker(){
        return view('jobportal.jobseeker');
    }
    public function Employer(){
        return view('jobportal.employer');
    }
    
   
  
    public function noti() {
        $userId = Auth::id();
    
        // Fetch the CV ID(s) associated with the logged-in user
        $cvIds = CV::where('user_id', $userId)->pluck('id');
    
        if ($cvIds->isNotEmpty()) {
            // Mark notifications as viewed
            contactApplicant::whereIn('cv_id', $cvIds)
                ->update(['viewed' => true]);
    
            // Fetch notifications based on the CV ID(s) and join the necessary tables, ordered by latest
            $notifications = DB::table('contact_applicants')
                ->join('c_v_s', 'contact_applicants.cv_id', '=', 'c_v_s.id')
                ->join('jobposts', 'c_v_s.job_id', '=', 'jobposts.id')
                ->join('users', 'jobposts.user_id', '=', 'users.id')
                ->whereIn('contact_applicants.cv_id', $cvIds)
                ->orderBy('contact_applicants.created_at', 'desc')  // Order by the latest notifications
                ->select(
                    'contact_applicants.*',
                    'users.name as employer_name',
                    'users.email',
                    'jobposts.company as company_name'
                )
                ->get();
    
            return view('jobportal.notification', ['notifications' => $notifications]);
        } else {
            return view('jobportal.notification', ['notifications' => []]);
        }
    }
    
    public static function countItem() {
        if (session()->has('user') && session()->get('user')->type === 'job_seeker') {
            $user_id = session()->get('user')->id;
    
            // Fetch all CVs related to the job seeker
            $cv_ids = \App\Models\CV::where('user_id', $user_id)->pluck('id');
    
            // Count notifications related to these CVs that have not been viewed
            return \App\Models\contactApplicant::whereIn('cv_id', $cv_ids)
                ->where('viewed', false)
                ->count();
        }
        return 0; // Return 0 if no user is logged in or the user is not a job seeker
    }
    
    public function checkNotifications() {
        $count = self::countItem();
        return response()->json(['count' => $count]);
    }

    public function saveJob(Request $request)
    {
        // Ensure the user is authenticated
        if (!(session()->has('user'))) {
            return view('jobportal.login')->withErrors(['error' => 'You need to login as a jobseeker!']);
        }
    
        $userId = auth()->id(); // Get the logged-in user ID
        $jobId = $request->input('job_id'); // Get the job ID from the request
    
        // Check if the job is already saved by this user
        $existingSave = Save::where('user_id', $userId)->where('job_id', $jobId)->first();
    
        if (!$existingSave) {
            // Save the job if it's not already saved
            Save::create([
                'user_id' => $userId,
                'job_id' => $jobId,
            ]);
    
            return redirect()->back()->withErrors(['error' => 'Save Successfully!']);
        }
    
        return redirect()->back()->withErrors(['error' => 'Already saved!']);
    }
    
    public function seekerSavejob() {
        $userId = auth()->user()->id; // Get the logged-in user's ID

        $savedJobs = DB::table('saves')
            ->join('users', 'saves.user_id', '=', 'users.id')
            ->join('jobposts', 'saves.job_id', '=', 'jobposts.id')
            ->where('saves.user_id', $userId)
            ->select(
                'saves.id as save_id',
                'jobposts.title as job_title',
                'jobposts.company',
                'jobposts.location',
                'jobposts.salary',
                'jobposts.description',
                'jobposts.created_at as job_created_at',
                'saves.created_at as saved_at'
            )
            ->get();
    
        return view('jobportal.seekerSave', compact('savedJobs'));
    }
    public function removeSavedJob($id)
{
    $savedJob = Save::find($id);

    if ($savedJob && $savedJob->user_id == auth()->user()->id) {
        $savedJob->delete();
    }

    return redirect()->route('save');
}
public function destroy($id)
{
    $application = CV::findOrFail($id);
    $application->delete();

    return redirect()->route('jobApplications');
}

public function employer_noti(){
    $user = Auth::user();

    // Check if the user is an employer
    if ($user->type === 'employer') {
        // Fetch all banned jobs related to the employer
        $bannedJobs = Jobposts::where('user_id', $user->id)
            ->where('status', 'banned')
            ->get();
        
        // Pass the banned jobs to the view
        return view('jobportal.employernoti', ['bannedJobs' => $bannedJobs]);
    }
}

    public function emnotiCount()
    {
        $user = Auth::user();
    
        // Count the number of banned jobs that are not viewed yet
        $unseenNotificationsCount = Jobposts::where('user_id', $user->id)
            ->where('status', 'banned')
            ->where('viewed', false)
            ->count();
    
        return response()->json(['count' => $unseenNotificationsCount]);
    }
    public function markNotificationsAsViewed()
{
    $user = Auth::user();

    // Update the viewed status of all banned jobs for the employer
    Jobposts::where('user_id', $user->id)
        ->where('status', 'banned')
        ->update(['viewed' => true]);

    return redirect()->route('em.noti');
}

    




    
}
