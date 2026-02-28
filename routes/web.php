<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\IdCardGeneratorController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ManageController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'Index'])->name('home');

Route::get('/grafik/transaksi/status', [PublicController::class, 'transaksi_status'])->name('transaksi.status');
//Route::get('/', 'App\Http\Controllers\HomeController@Index');
Route::get('/Home', 'App\Http\Controllers\HomeController@Index');
//Route::get('/Registration', 'App\Http\Controllers\StudentRegistrationController@create');
//Route::POST('/addStudent', 'App\Http\Controllers\StudentRegistrationController@store');


// Route::get('/', [HomeController::class, 'Index']);
// Route::get('/Home', [HomeController::class, 'Index']);

/*Route::get('/Registration', [StudentRegistrationController::class, 'create'])->name('registration_page'); */

Route::get('/Membership-form', [StudentRegistrationController::class, 'data_entry'])->name('data_entry');
Route::POST('/DataEntrySubmit', [StudentRegistrationController::class, 'data_submit'])->name('data_submit');

Route::get('/Registration', [PublicController::class, 'reg_end'])->name('registration_page');

//registration end page

/*Route::get('/reg-end', [StudentRegistrationController::class, 'create'])->name('registration_page');*/


Route::POST('/addStudent', [StudentRegistrationController::class, 'store']);
Route::POST('/LoginSubmit', [StudentRegistrationController::class, 'LoginSubmit']);

Route::POST('/destroy', [StudentRegistrationController::class, 'destroy']);
Route::POST('/ProfileCall', [StudentRegistrationController::class, 'ProfileCall']);
Route::POST('/SearchBy', [StudentRegistrationController::class, 'showSearchList']);

//User profile show
// Route::get('/')

//Route::post('payment-gateway','App\Http\Controllers\PaymentGatewayController@initiatePayment');
Route::get('/success-url', [StudentRegistrationController::class, 'verifyPayment']);
//Route::get('success-url', 'App\Http\Controllers\StudentRegistrationController@verifyPayment');
Route::POST('/updateStudent', [StudentRegistrationController::class, 'edit']);
//***
//Teacher Registration form view
Route::get('/teacher-registration', [TeacherController::class, 'create_form'])->name('teacher_form');
//teacher registration form submit
Route::post('/confirm-registration', [TeacherController::class, 'teacher_create'])->name('teacher_create');


//success page for teacher
Route::get('/registration-confirmation', [TeacherController::class, 'success_message'])->name('success_message');
//Teacher public view
Route::get('/public/teacher/view', [TeacherController::class, 'public_teacher'])->name('public_teacher');


//Admin Dashboard view
Route::get('/admin', [AdminController::class, 'dashboard_index'])->name('dashboard_index');
//Student registration report
Route::get('/Registration-report', [AdminController::class, 'registration_report'])->name('registration_report');
//Edit registered student
Route::get('/registered-student-edit/{id}', [AdminController::class, 'student_edit'])->name('student_edit');
//Student detail for making BR
Route::get('/registered-student-detail-for-BR', [AdminController::class, 'student_detail'])->name('student_detail');
//Edit br status
Route::get('/edit-br-status/{id}', [AdminController::class, 'edit_br_status'])->name('edit_br_status');
//update status
Route::post('/br-status-update', [AdminController::class, 'br_status_update'])->name('br_status_update');
//Edit registered student
Route::get('/registered-student-edit/{id}', [AdminController::class, 'student_edit'])->name('student_edit');
//Update registered student info
Route::post('/registered-student-update', [AdminController::class, 'registered_student_update'])->name('registered_student_update');

//Teachers infor view
Route::get('/techers-information', [AdminController::class, 'teachers_info'])->name('teachers_info');
//Teacher delete
Route::get('/teacher/delete/{Id}', [AdminController::class, 'teacher_delete'])->name('teacher_delete');

//user info view for Admin
Route::get('/user-info', [AdminController::class, 'user_info'])->name('user_info');
//Add new user form view
Route::get('/create-user-form', [AdminController::class, 'add_newUser_form'])->name('add_newUser_form');
//Create new user
Route::post('/create-newUser', [AdminController::class, 'create_user'])->name('create_user');
//Edit User
Route::get('/user/edit/{id}', [AdminController::class, 'user_edit'])->name('user_edit');
//Update user info
Route::post('/user/update', [AdminController::class, 'user_update'])->name('user_update');
//User delete
Route::get('/user/delete/{id}', [AdminController::class, 'user_delete'])->name('user_delete');

//Donation report view
Route::get('/donation-report', [AdminController::class, 'donation_report'])->name('donation_report');

// Advertisement Management Routes
Route::get('/admin/advertisements', [AdminController::class, 'advertisement_list'])->name('advertisement_list');
Route::get('/admin/advertisement/create', [AdminController::class, 'advertisement_create'])->name('advertisement_create');
Route::post('/admin/advertisement/store', [AdminController::class, 'advertisement_store'])->name('advertisement_store');
Route::get('/admin/advertisement/edit/{id}', [AdminController::class, 'advertisement_edit'])->name('advertisement_edit');
Route::post('/admin/advertisement/update', [AdminController::class, 'advertisement_update'])->name('advertisement_update');
Route::get('/admin/advertisement/delete/{id}', [AdminController::class, 'advertisement_delete'])->name('advertisement_delete');
Route::get('/admin/advertisement/toggle/{id}', [AdminController::class, 'advertisement_toggle'])->name('advertisement_toggle');


Route::get('/Member-login', [StudentRegistrationController::class, 'Login'])->name('member_login');

//User check
Route::post('/login/check', [StudentRegistrationController::class, 'user_check'])->name('user_check');
Route::get('/auth/logout', [StudentRegistrationController::class, 'user_logout'])->name('user_logout');
Route::group(['middleware' => ['AuthCheck']], function () {
    Route::get('/user-dashboard', [StudentRegistrationController::class, 'user_dashboard'])->name('user_dashboard');
    //BR panel
    Route::get('/BR-Dashboard', [StudentRegistrationController::class, 'br_panel'])->name('br_panel');
    //edit student info by BR
    Route::get('/student-info/edit/{id}', [StudentRegistrationController::class, 'student_info_edit_by_br'])->name('student_info_edit_by_br');
    //Update Student info by BR
    Route::post('/br-update-student-info', [StudentRegistrationController::class, 'student_info_update_by_br'])->name('student_info_update_by_br');
    //Br list view
    Route::get('/Br-List', [StudentRegistrationController::class, 'br_list'])->name('br_list');
    //admin list view
    Route::get('/admin-List', [StudentRegistrationController::class, 'admin_list'])->name('admin_list');
    //Member list view
    Route::get('/Member-List', [StudentRegistrationController::class, 'member_list'])->name('member_list');
    //Batchmates view
    Route::get('/batchmates', [StudentRegistrationController::class, 'batchmates'])->name('batchmates');
    //Registration Copy view
    Route::get('/registration-copy', [StudentRegistrationController::class, 'registration_copy'])->name('registration_copy');

    //Manage member info view
    Route::get('/manage-member', [ManageController::class, 'manage_member_view'])->name('manage_member_view');
    //Member status edit
    Route::get('/member/edit/{id}', [ManageController::class, 'edit_member_status'])->name('edit_member_status');
    //Member ststus update
    Route::post('/member-status/update', [ManageController::class, 'member_status_update'])->name('member_status_update');
    //Donation report view for admin
    Route::get('/admin/donation-report', [ManageController::class, 'amdin_donation_report'])->name('amdin_donation_report');

    //SGHS Donation
    Route::get('/sghs-donation', [StudentRegistrationController::class, 'sghs_donation'])->name('sghs_donation');
});

//Public BR List
Route::get('/public/BR', [StudentRegistrationController::class, 'public_br'])->name('public_br');


//Public Admin&Modetarator List
Route::get('/public/admin', [StudentRegistrationController::class, 'public_admin'])->name('public_admin');


//Public Batchwise Registration Chart
Route::get('/batchwise-chart', [PublicController::class, 'batchwise_chart'])->name('batchwise_chart');






//EXSGHS Donation & Sponsorship form view
Route::get('/donation-form', [StudentRegistrationController::class, 'donation_form'])->name('donation_form');
//Donation form submit
Route::post('/donation-form-submit', [StudentRegistrationController::class, 'donation_submit'])->name('donation_submit');
//Verify Donation Payment
Route::get('/verify-donation', [StudentRegistrationController::class, 'verifyDonation'])->name('verifyDonation');
//Donation success page view
Route::get('/donation-success-page', [StudentRegistrationController::class, 'donation_success_page'])->name('donation_success_page');





Route::get('/Admin', function() { return redirect()->route('dashboard_index'); });
Route::POST('/AdminSubmit', function() { return redirect()->route('login'); });

Route::get('/ForgotPasswordView', [StudentRegistrationController::class, 'ForgotPasswordView']);
Route::POST('/ForgotPassword', [StudentRegistrationController::class, 'ForgotPassword']);

Auth::routes();

Route::get('/idcard/generator', [IdCardGeneratorController::class, 'index'])->name('idcard.view');
Route::post('/idcard/generator', [IdCardGeneratorController::class, 'generate'])->name('idcard.generate');
Route::get('/idcard/download/{id}', [IdCardGeneratorController::class, 'download'])->name('idcard.download');
Route::get('/idcard/delete/{id}', [IdCardGeneratorController::class, 'delete'])->name('idcard.delete');

Route::get('/idcard/search', [IdCardGeneratorController::class, 'search'])->name('idcard.search');
Route::get('/idcard/search/result', [IdCardGeneratorController::class, 'result'])->name('idcard.search.result');
Route::get('/idcard/search/result/generator/{id}', [IdCardGeneratorController::class, 'single_generator'])->name('idcard.search.single_generator');
Route::get('/idcard/search/result/bulk', [IdCardGeneratorController::class, 'bulk'])->name('idcard.search.bulk');


// Frontend
Route::get('/events', [PublicController::class, 'events'])->name('events');
Route::get('/events/single/{id}', [PublicController::class, 'event'])->name('event');
Route::get('/events/register/{id}', [PublicController::class, 'register'])->name('event.register');
Route::post('/events/register/{id}', [PublicController::class, 'search'])->name('event.register');
Route::post('/events/register/payment/{id}', [PublicController::class, 'payment'])->name('event.payment');
// Route::get('success-url', [PublicController::class, 'verifyPayment'])->name('event.verify.payment');

Route::get('/admin/events', [EventController::class, 'index'])->name('event.view');
Route::get('/admin/event', [EventController::class, 'create'])->name('event.create');
Route::post('/admin/event', [EventController::class, 'submit'])->name('event.create__submit');
Route::get('/admin/event/{id}', [EventController::class, 'edit'])->name('event.edit');
Route::post('/admin/event/{id}', [EventController::class, 'update'])->name('event.edit__submit');
Route::get('/admin/event/view/{id}', [EventController::class, 'view'])->name('event.view__one');
Route::put('/admin/event/{id}', [EventController::class, 'status'])->name('event.edit__status');
Route::get('/admin/event/delete/{id}', [EventController::class, 'delete'])->name('event.delete');

Route::get('/admin/events/report', [EventController::class, 'report'])->name('event.report.view');
Route::get('/admin/events/report/result', [EventController::class, 'result'])->name('event.report.result');
Route::get('/admin/events/report/print', [EventController::class, 'print'])->name('event.report.print');


Route::get('/clear', function () {
    Artisan::call('optimize:clear');
    return "Clear All";
});

Route::get('/storage-link', function () {
    $target = '/home/exsghs/subdomainmainfile/storage/app/public';
    $shortcut = '/home/exsghs/public_html/reg/storage';
    symlink($target, $shortcut);
    return 'symlink link done';
});
