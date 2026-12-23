<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;
use App\Models\Jobposts;
use App\Models\User;
use App\Models\Contact;
use Auth;
use DB;
use Carbon\Carbon;
use Hash;

class AdminController extends Controller
{
    public function index(){
        return view('admin.login');
    }
    public function loginPost(Request $request){
        $request->validate([
            'email'=>'required',
            'password'=>'required',
        ]);
        $admin=Admin::where(['email'=>$request->email])->count();
        if($admin){
            $result=$request->only('email','password');
           
          if(auth('admin')->attempt($result)){
            
            
           return redirect('admin/dashboard');
        }

           return back()->withErrors(['errors'=>'email and password are not match']);

        }
       return back()->withErrors(['errors'=>'email does not exist']);
        }

     public function dashboard(){
        

        $totalJobSeekers = DB::table('users')->where('type', 'job_seeker')->count();

        
        $totalEmployers = DB::table('users')->where('type', 'employer')->count();
    
        
        $totalJobPosts = DB::table('jobposts')->count();
    
       
        $totalMessages = DB::table('contacts')->count();
    
        
        $days = collect([]);
        $postTotals = collect([]);
    
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $days->push($date);
    
            $count = DB::table('jobposts')
                ->whereDate('created_at', $date)
                ->count();
            $postTotals->push($count);
        }
    
        // Pass all the data to the view
        return view('admin.dashboard', compact(
            'totalJobSeekers', 'totalEmployers', 'totalJobPosts', 'totalMessages', 'days', 'postTotals'
        ));

    }
    public function Jobs(){
        $jobs = Jobposts::paginate(6);
        return view('admin.alljob',['jobs' => $jobs]);
    }
    public function deleteJobs($id)
{
    $job = Jobposts::findOrFail($id);
    $job->delete();

    return back()->withErrors(['errors'=>'Delete Sucessfully!']);
}
public function Detail($id){
    $jobs = DB::table('jobposts')
            ->join('users', 'jobposts.user_id', '=', 'users.id')
            ->where('jobposts.id', $id)
            ->select('jobposts.*', 'users.company_name','users.email')
            ->get();
    return view ('admin.detail',['jobs'=>$jobs]);
}

public function Employer(){
   
    $users = User::where('type', 'employer')->paginate(5);

    return view('admin.company',['users'=>$users]);
}
public function ComDe($id)
{
    // Find the user by ID
    $user = User::findOrFail($id);
    
    // Delete the user
    $user->delete();
    
    // Redirect back with a success message
    return redirect('admin/employer');
}
public function Users(){
   
    $users = User::where('type', 'job_seeker')->paginate(5);

    return view('admin.users',['users'=>$users]);
}
public function usersDe($id)
{
    // Find the user by ID
    $user = User::findOrFail($id);
    
    // Delete the user
    $user->delete();
    
    // Redirect back with a success message
    return redirect('admin/users');
}
public function setting(){
    return view('admin.setting');
}
public function update(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required',
    ]);

    
    $admin = Auth::guard('admin')->user();

    
    if (!Hash::check($request->current_password, $admin->password)) {
        return back()->withErrors(['current_password' => 'The current password does not match our records.']);
    }

    // Update the password
    $admin->password = Hash::make($request->new_password);
    $admin->save();

    return redirect()->back()->withErrors(['error' => 'Password Updated Successfully!']);
}
public function updateInformation(Request $request)
{
    // Validate the incoming request data
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required' . Auth::id(),
    ]);

    // Get the currently authenticated admin
    $admin = Auth::guard('admin')->user();

    // Update the admin's information
    $admin->name = $request->name;
    $admin->email = $request->email;
    $admin->save();

    // Redirect back with a success message
    return back()->withErrors(['error' => 'Updated Successfully!']);
}

public function logout(){
    Auth::forgetUser();
    \Session::getHandler()->gc(0);
    return redirect('/admin');
}
public function addAcc(){
    return view('admin.addAcc');
}
public function createAccount(Request $request){
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:admins',
        'password' => 'required',
        'password_confirmation'=> 'required',
    ]);
    $admin=new Admin();
    $admin->name=$request->name;
    $admin->email=$request->email;
    $admin->password=$request->password;
    $admin->save();
    return back()->withErrors(['errors'=>'Create Account successfully!']);

   }
   public function notis(){
    $notis= Contact::join('users','contacts.user_id','=','users.id')
             ->select('users.name','users.email','contacts.*')
             ->orderBy('contacts.created_at', 'desc')
             ->get();
             return view ('admin.noti',['notis'=>$notis]);
   }
   public function messageDelete($msg_id){
    Contact::where('id',$msg_id)->delete();
    return back();
}
public function getUnreadMessageCount()
{
    // Count unread messages
    $unreadCount = Contact::where('is_read', false)->count();
    return response()->json(['count' => $unreadCount]);
}
public function markAllAsRead()
{
    // Update all unread messages to be marked as read
    Contact::where('is_read', false)->update(['is_read' => true]);

    // Return a JSON response to indicate success
    return response()->json(['status' => 'success']);
}


public function banJob($id)
{
   
    $job = Jobposts::findOrFail($id);

    
    $job->status = 'banned';
    $job->save();

    
    return back()->withErrors(['errors'=>'Banned successfully!']);
}

public function searchJobs(Request $request)
{
    $search = $request->input('search');

    // If a search query exists, filter jobs by title, otherwise display all jobs
    $jobs = Jobposts::when($search, function ($query, $search) {
        return $query->where('title', 'LIKE', '%' . $search . '%');
    })->paginate(6);

    return view('admin.search', ['jobs' => $jobs, 'search' => $search]);
}
 

    
}
