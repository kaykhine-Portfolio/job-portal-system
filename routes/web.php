<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;
use App\Http\Controllers\jobsController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\Admin;



Route::get('/', function () {
    return view('welcome');
});
//Users
Route::get('/jobportal', [userController::class, 'index'])->name('home');


Route::get('/jobportal/About', [userController::class, 'About'])->name('about');
Route::get('/jobportal/Testimonials', [userController::class, 'Testimonials'])->name('test');
Route::get('/jobportal/FAQ', [userController::class, 'FAQ'])->name('faq');
Route::get('/jobportal/Privacy&Policy', [userController::class, 'privacy'])->name('pnp');

Route::get('/jobportal/contact', [UserController::class, 'Contact'])->name('contact');
Route::post('/jobportal/contact', [UserController::class, 'contactMessage'])->name('contactus');

Route::get('/jobportal/Login', [userController::class, 'Login'])->name('login');
Route::post('/jobportal', [userController::class, 'userLogin'])->name('userlogin');
Route::get('/jobportal/logout', [userController::class, 'logout'])->name('logOut');
Route::get('/jobportal/Register', [userController::class, 'Register'])->name('register');
Route::post('/jobportal/Register', [userController::class, 'userRegister'])->name('userregister');

Route::get('/jobportal/Jobseeker', [userController::class, 'Jobseeker'])->name('jobseeker');
Route::get('/jobportal/Employer', [userController::class, 'Employer'])->name('employer');

Route::get('/jobportal/manage-jobs', [UserController::class, 'manageJobs'])->name('manageJobs');
Route::get('/jobportal/manageJob/edit/{id}', [UserController::class, 'editJob'])->name('editJob');
Route::post('/jobportal/manageJob/update/{id}', [UserController::class, 'updateJob'])->name('updateJob');
Route::get('/jobportal/manageJob/delete/{id}', [UserController::class, 'deleteJob'])->name('deleteJob');


Route::delete('/jobportal/job-applications/{id}', [UserController::class, 'destroy'])->name('app.de');

Route::get('/jobportal/job-applications', [UserController::class, 'jobApplications'])->name('jobApplications');
Route::get('/jobportal/applicationDetail/{id}', [UserController::class, 'showApplicationDetails'])->name('app.detail');
Route::put('/jobportal/application/update-status/{id}', [UserController::class, 'updateApplicationStatus'])->name('updateApplicationStatus');
Route::get('/download/cv/{filename}', [UserController::class, 'downloadCV'])->name('downloadCV');
Route::get('/certificates/download/{fileName}', [UserController::class, 'downloadCertificate'])->name('downloadCertificate');
Route::get('/jobportal/notifications', [UserController::class, 'employer_noti'])->name('em.noti');
Route::get('/employer/notifications/count', [UserController::class, 'emnotiCount'])->name('em.notifications.count');
Route::get('/employer/notifications/mark-viewed', [UserController::class, 'markNotificationsAsViewed'])->name('em.notifications.markViewed');



Route::get('/jobportal/company-info', [UserController::class, 'companyInfo'])->name('companyInfo');
Route::post('/jobportal/company-info/update', [UserController::class, 'updateCompanyInfo'])->name('updateCompanyInfo');
Route::get('/jobportal/settings', [UserController::class, 'settings'])->name('settings');
Route::post('/jobportal/settings', [UserController::class, 'updatePassword'])->name('updatePassword');


Route::get('/jobportal/Jobseeker-Application', [UserController::class, 'seekerApplication'])->name('seeker.app');
Route::get('/jobportal/ApplicationDetail/{id}', [userController::class, 'seekerAppDetail'])->name('seeker.detail');


Route::get('/jobportal/Jobseeker-Information', [UserController::class, 'seekerInfo'])->name('seeker.info');
Route::post('/jobportal/Jobseeker-Information', [UserController::class, 'updateProfile'])->name('update.profile');

Route::get('/jobportal/Save-Jobs', [UserController::class, 'seekerSavejob'])->name('save');
Route::post('/jobportal/FindJobs', [UserController::class, 'saveJob'])->name('save.job');
Route::get('/jobportal/remove-saved-job/{id}', [userController::class, 'removeSavedJob'])->name('remove.saved.job');






Route::get('/jobportal/Jobseeker-settings', [UserController::class, 'seekerSettings'])->name('seeker.setting');



// Route to display the contact applicant form with cv_id
Route::get('/jobportal/contactapplicant/{cv_id}', [userController::class, 'sendMessage'])->name('message');

// Route to handle the contact applicant form submission
Route::post('/jobportal/contactapplicant', [userController::class, 'contactApplicant'])->name('contact.applicant');

Route::get('/jobportal/Notifications', [userController::class, 'noti'])->name('noti');
Route::get('/check-notifications', [userController::class, 'checkNotifications'])->name('check_notifications');

// for type profile
Route::get('/jobportal/jobseeker_profile', [userController::class, 'Jobseeker'])->name('jobseeker_profile');
Route::get('/jobportal/employer_profile', [userController::class, 'Employer'])->name('employer_profile');

//jobs
Route::get('/jobportal/PostAJob', [jobsController::class, 'Post'])->name('post');
Route::post('/jobportal/PostAJob', [jobsController::class, 'jobPost'])->name('jobs.post');
Route::get('/jobportal/FindJobs', [jobsController::class, 'showJobList'])->name('find');
Route::get('/jobportal/JobDetail/{id}', [jobsController::class, 'jobDetail'])->name('detail');
Route::get('/jobs/JobLists', [JobsController::class, 'filterJobs'])->name('job.list');
Route::get('/job-listing-by-title/{job_title}', [JobsController::class, 'jobListingByTitle'])->name('job.title');


Route::get('/jobportal/CVForm/{job_id}', [JobsController::class, 'CV'])->name('cv');
Route::post('/jobportal/CVForm', [JobsController::class, 'uploadCV'])->name('cv.upload');
Route::get('/jobportal/search', [JobsController::class, 'searchJobs'])->name('search');

//Admin
Route::get('/admin', [AdminController::class, 'index'])->name('index');
Route::post('/admin', [AdminController::class, 'loginPost'])->name('loginPost');

Route::middleware([Admin::class])->group(function(){
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin/Alljobs', [AdminController::class, 'Jobs'])->name('jobs');
    Route::delete('/admin/Alljobs/{id}', [AdminController::class, 'deleteJobs'])->name('jobs.de');
    Route::get('/admin/Detail/{id}', [AdminController::class, 'Detail'])->name('admin.detail');
    Route::post('/admin/ban-job/{id}', [AdminController::class, 'banJob'])->name('ban.job');

    Route::get('/admin/employer', [AdminController::class, 'Employer'])->name('admin.company');
    Route::delete('/admin/employer/{id}', [AdminController::class, 'ComDe'])->name('company.delete');
    Route::get('/admin/users', [AdminController::class, 'Users'])->name('admin.users');
    Route::delete('/admin/users/{id}', [AdminController::class, 'usersDe'])->name('users.delete');
    Route::get('/admin/setting', [AdminController::class, 'setting'])->name('setting');
    Route::post('/admin/update-password', [AdminController::class, 'update'])->name('admin.updatePassword');
    Route::post('/admin/update-info', [AdminController::class, 'updateInformation'])->name('updateInfo');
    Route::get('/admin/logout', [AdminController::class, 'logout'])->name('adminlogout');
    Route::get('/admin/AddAccount', [AdminController::class, 'addAcc'])->name('admin.acc');
    Route::post('/admin/AddAccount', [AdminController::class, 'createAccount'])->name('admin.create');
    Route::get('/admin/Notification', [AdminController::class, 'notis'])->name('admin.noti');
    Route::get('/admin/Notification/{msg_id}', [AdminController::class, 'messageDelete'])->name('msg.Delete');
    Route::get('/admin/unread-messages-count', [AdminController::class, 'getUnreadMessageCount'])->name('getUnreadMessageCount');
    Route::post('/admin/mark-all-as-read', [AdminController::class, 'markAllAsRead'])->name('admin.markAllAsRead');
    Route::get('/admin/notifications', [AdminController::class, 'markAllAsRead'])->name('admin.notifications');
    Route::get('/admin/search_jobs', [AdminController::class, 'searchJobs'])->name('admin.search');





});





