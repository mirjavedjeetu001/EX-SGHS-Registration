<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\students;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Donation;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // $this->middleware('check_role');
    }
    
    //Dashboard index view
    function dashboard_index(){
        $total_registration = students::where('status', '=', 1)->count();
        $todayRegCount = students::where('status', '=', 1)->whereDate('created_at', Carbon::today())->count();
        return view('Admin.index', compact('total_registration', 'todayRegCount'));
    }
    
    //Registration report
    function registration_report(Request $request){
        $search = $request['search'] ?? "";
        if($search != ""){
            $all_registration_info = students::where('Batch', 'LIKE', "%$search%")->orwhere('BloodGroup', 'LIKE', "%$search%")->get();
        }else{
            $all_registration_info = students::all();
        }
        $totalAmount=students::where('status','=',1)->sum('Amount');
        $totalDonation=students::where('status','=',1)->sum('AmountExt');

        $total = (int)$totalAmount + (int)$totalDonation;
        return view('Admin.registration_report', compact('all_registration_info','totalAmount','totalDonation','total','search'));
    }
    //Student detail for making BR
    function student_detail(Request $request)
    {
        $search = $request['search'] ?? "";
        if($search != ""){
            $all_students = students::where('br_status', 'LIKE', "%$search%")->get();
        }else{
            $all_students = students::orderBy('Batch', 'ASC')->get();
        }
        
        return view('Admin.student_detail_for_br', compact('all_students', 'search'));
    }
    //edit br status
    function edit_br_status($id)
    {
        $single_br_status = students::findOrFail($id);
        return view('Admin.edit_br_status', compact('single_br_status'));
    }
    // update br status
    function br_status_update(Request $request)
    {
        students::findOrFail($request->id)->update([
            'br_status' => $request->br_status,
        ]);
        $last_inserted_phone = $request->phone;
        $last_inserted_name = $request->name;
        $last_inserted_batch = $request->batch;
        if($last_inserted_phone != 0){

            
            //sms
            $url = "http://bulksmsbd.net/api/smsapi";
            $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
            $senderid = "8809617612499";
            $number = $last_inserted_phone;
            $message = "Dear ".$last_inserted_name."\nYour have selected as a BR for Batch: $last_inserted_batch.\n Thank you.\n-EX-SGHS";
        
            $data_sms = [
                "api_key" => $api_key,
                "senderid" => $senderid,
                "number" => $number,
                "message" => $message,
                "type"=>"text"
            ];
            //dd($data_sms);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_sms);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
        }
        return redirect(route('student_detail'))->with('Maked', 'BR!');
    }
    
    function student_edit($id)
    {
        $single_student_info = students::findOrFail($id);
        return view('Admin.manage.registered_student_edit', compact('single_student_info'));
    }
    //registered student update
    function registered_student_update(Request $request)
    {
        $request->validate([
            'FilePath' => 'image|max:800'
        ]);
        $single_registered_info = students::findOrFail($request->id);
        $single_registered_info->FullName = $request->FullName;
        $single_registered_info->Batch = $request->Batch;
        $single_registered_info->PhoneNumber = $request->PhoneNumber;
        $single_registered_info->Email = $request->Email;
        $single_registered_info->Profession = $request->Profession;
        $single_registered_info->ProfessionDetails = $request->ProfessionDetails;
        $single_registered_info->BloodGroup = $request->BloodGroup;
        $single_registered_info->PresentAddress = $request->PresentAddress;
        $single_registered_info->ParmanentAddress = $request->ParmanentAddress;
        $single_registered_info->Size = $request->Size;
        $single_registered_info->shift = $request->shift;

        if($request->hasfile('FilePath')){
            $destinaiton = 'Uploads/'. $single_registered_info->FilePath;
            if(File::exists($destinaiton)){
                File::delete($destinaiton);
            }
            $file = $request->file('FilePath');
            $extention = $file->getClientOriginalExtension();
            $filename = time().'.'.$extention;
            $file->move('Uploads/', $filename);
            $single_registered_info->FilePath = $filename;
        }
        $single_registered_info->update();
        return redirect(route('registration_report'))->with('success', 'Student info Updated Successfully!');
    }
    
    // teachers info view
    function teachers_info(){
        $all_teachers = Teacher::all();
        return view('Admin.teacher.teacher_info', compact('all_teachers'));
    }
    function teacher_delete($Id){
        $single_teacher = Teacher::findOrFail($Id);
        $destinaiton = 'Uploads/teachers/'. $single_teacher->picture;
            if(File::exists($destinaiton)){
                File::delete($destinaiton);
            }
        $single_teacher->delete();
        return back()->with('success', 'Deleted Successfully!');
    }
    
    //users info view 
    function user_info(){
        $all_user_info = User::all();
        return view('Admin.users.user_info', compact('all_user_info'));
    }
    //add new user form view
    public function add_newUser_form()
    {
        return view('Admin.users.add_new');
    }
    //Create new User
    public function create_user(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8'
        ]);
        User::create([
            'role_id' => $request->role_id,
            'name' =>$request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return back()->with('success', 'New user added successfully!');
    }
    //User edit
    public function user_edit($id)
    {
        $single_user = User::findOrFail($id);
        return view('Admin.users.user_edit', compact('single_user'));
    }
    //Update user info
    public function user_update(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);
        User::findOrFail($request->id)->update([
            'role_id' => $request->role_id,
            'name' =>$request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return back()->with('success', 'User info updated successfully!');
    }
    //User Delete
    public function user_delete($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User Deleted!');
    }
    
    //Donation report view
    function donation_report(){
        $total_donation = Donation::where('payment_status', '=', 1)->sum('donation_amount');
        $all_donation = Donation::where('payment_status', '=', 1)->get();
        return view('Admin.donation.donation_report', compact('all_donation','total_donation'));
    }
}