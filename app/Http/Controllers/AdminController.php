<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\students;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Donation;
use App\Models\Advertisement;
use App\Models\IdCard;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Setting;
use App\Models\PaymentLog;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ImageCompressor;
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
        
        // Today's registrations data
        $todayRegistrations = students::where('status', '=', 1)
            ->whereDate('created_at', Carbon::today())
            ->orderBy('created_at', 'DESC')
            ->get();
        
        // Recent registrations (last 10)
        $recentRegistrations = students::where('status', '=', 1)
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get();
        
        // Active events (visible on web)
        $activeEvents = Event::where('is_view_on_web', true)
            ->orderBy('created_at', 'DESC')
            ->get();
        
        // Get active event IDs
        $activeEventIds = $activeEvents->pluck('id')->toArray();
        
        // Today's event registrations count
        $todayEventRegCount = EventRegistration::whereIn('event_id', $activeEventIds)
            ->where('payment_status', 1)
            ->whereDate('created_at', Carbon::today())
            ->count();
        
        // Today's event registrations with student and event data
        $todayEventRegistrations = EventRegistration::whereIn('event_id', $activeEventIds)
            ->where('payment_status', 1)
            ->whereDate('created_at', Carbon::today())
            ->with(['student', 'event'])
            ->orderBy('created_at', 'DESC')
            ->get();
        
        // Recent event registrations (last 7)
        $recentEventRegistrations = EventRegistration::whereIn('event_id', $activeEventIds)
            ->where('payment_status', 1)
            ->with(['student', 'event'])
            ->orderBy('created_at', 'DESC')
            ->limit(7)
            ->get();
        
        // Today's donations
        $todayDonations = Donation::where('payment_status', 1)
            ->whereDate('created_at', Carbon::today())
            ->orderBy('created_at', 'DESC')
            ->get();
        
        $todayDonationsCount = $todayDonations->count();
        $todayDonationsAmount = $todayDonations->sum('donation_amount');
        
        return view('Admin.index', compact(
            'total_registration', 'todayRegCount', 'todayRegistrations', 'recentRegistrations', 'activeEvents',
            'todayEventRegCount', 'todayEventRegistrations', 'recentEventRegistrations',
            'todayDonations', 'todayDonationsCount', 'todayDonationsAmount'
        ));
    }
    
    //Registration report
    function registration_report(Request $request){
        $search = $request['search'] ?? "";
        $query = students::where('status', 1);
        
        if($search != ""){
            $query->where(function($q) use ($search) {
                $q->where('Batch', 'LIKE', "%$search%")
                  ->orWhere('BloodGroup', 'LIKE', "%$search%")
                  ->orWhere('FullName', 'LIKE', "%$search%")
                  ->orWhere('PhoneNumber', 'LIKE', "%$search%")
                  ->orWhere('Email', 'LIKE', "%$search%")
                  ->orWhere('Profession', 'LIKE', "%$search%")
                  ->orWhere('UserId', 'LIKE', "%$search%")
                  ->orWhere('PresentAddress', 'LIKE', "%$search%")
                  ->orWhere('ParmanentAddress', 'LIKE', "%$search%");
            });
        }
        
        $all_registration_info = $query->orderBy('Batch', 'ASC')->paginate(50)->appends(['search' => $search]);
        $totalAmount = students::where('status', 1)->sum('Amount');
        $totalDonation = students::where('status', 1)->sum('AmountExt');
        $total = (int)$totalAmount + (int)$totalDonation;
        $totalMembers = students::where('status', 1)->count();
        
        // Check ID card status for each member
        // All registrations before 2025 have ID cards generated
        // Registrations from 2025 onwards are pending
        $cutoffDate = '2025-01-01';
        $idCardStatus = [];
        foreach($all_registration_info as $member) {
            $registrationDate = date('Y-m-d', strtotime($member->created_at));
            $idCardStatus[$member->id] = $registrationDate < $cutoffDate ? 'generated' : 'pending';
        }
        
        return view('Admin.registration_report', compact('all_registration_info','totalAmount','totalDonation','total','search','totalMembers','idCardStatus'));
    }
    //Student detail for making BR
    function student_detail(Request $request)
    {
        $search = $request['search'] ?? "";
        $query = students::where('status', 1);
        
        if($search != ""){
            $query->where('br_status', 'LIKE', "%$search%");
        }
        
        $all_students = $query->orderBy('Batch', 'ASC')->paginate(50)->appends(['search' => $search]);
        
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
            ImageCompressor::compressAndMove($file, 'Uploads/', $filename);
            $single_registered_info->FilePath = $filename;
        }
        $single_registered_info->update();
        return redirect(route('registration_report'))->with('success', 'Student info Updated Successfully!');
    }
    
    // Delete registered student (hard delete)
    function registered_student_delete($id)
    {
        $student = students::findOrFail($id);
        
        // Delete the uploaded photo if exists
        $destination = 'Uploads/' . $student->FilePath;
        if(File::exists($destination) && $student->FilePath){
            File::delete($destination);
        }
        
        // Hard delete the record
        $student->delete();
        
        return redirect(route('registration_report'))->with('success', 'Student record deleted successfully!');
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
        // Regular donations
        $total_donation = Donation::where('payment_status', '=', 1)->sum('donation_amount');
        $all_donation = Donation::where('payment_status', '=', 1)->orderBy('created_at', 'DESC')->paginate(50);
        
        // Event donations
        $event_donations = \DB::table('event_registrations as er')
            ->select(['er.id', 'er.donation_amount', 'er.created_at', 'e.title as event_title', 's.FullName', 's.Batch', 's.PhoneNumber'])
            ->join('events as e', 'e.id', '=', 'er.event_id')
            ->join('students as s', 's.id', '=', 'er.student_id')
            ->where('er.donation_amount', '>', 0)
            ->orderBy('er.created_at', 'desc')
            ->paginate(50, ['*'], 'event_donation_page');
        
        $total_event_donation = \DB::table('event_registrations')
            ->where('donation_amount', '>', 0)
            ->sum('donation_amount');
        
        return view('Admin.donation.donation_report', compact('all_donation', 'total_donation', 'event_donations', 'total_event_donation'));
    }

    // =====================
    // Advertisement Management
    // =====================
    
    // List all advertisements
    function advertisement_list(){
        $advertisements = Advertisement::ordered()->get();
        return view('Admin.advertisement.index', compact('advertisements'));
    }
    
    // Show create form
    function advertisement_create(){
        return view('Admin.advertisement.create');
    }
    
    // Store new advertisement
    function advertisement_store(Request $request){
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'link_url' => 'nullable|url',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
        
        // Handle image upload
        $imagePath = null;
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time() . '_ad_' . $file->getClientOriginalName();
            ImageCompressor::compressAndMove($file, 'Uploads/advertisements/', $filename, 1200);
            $imagePath = 'advertisements/' . $filename;
        }
        
        Advertisement::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
            'link_url' => $request->link_url,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active') ? true : false,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);
        
        return redirect()->route('advertisement_list')->with('success', 'Advertisement created successfully!');
    }
    
    // Show edit form
    function advertisement_edit($id){
        $advertisement = Advertisement::findOrFail($id);
        return view('Admin.advertisement.edit', compact('advertisement'));
    }
    
    // Update advertisement
    function advertisement_update(Request $request){
        $request->validate([
            'id' => 'required|exists:advertisements,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'link_url' => 'nullable|url',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
        
        $advertisement = Advertisement::findOrFail($request->id);
        
        // Handle image upload
        if($request->hasFile('image')){
            // Delete old image
            if($advertisement->image_path && File::exists(public_path('Uploads/' . $advertisement->image_path))){
                File::delete(public_path('Uploads/' . $advertisement->image_path));
            }
            
            $file = $request->file('image');
            $filename = time() . '_ad_' . $file->getClientOriginalName();
            ImageCompressor::compressAndMove($file, 'Uploads/advertisements/', $filename, 1200);
            $advertisement->image_path = 'advertisements/' . $filename;
        }
        
        $advertisement->title = $request->title;
        $advertisement->description = $request->description;
        $advertisement->link_url = $request->link_url;
        $advertisement->order = $request->order ?? 0;
        $advertisement->is_active = $request->has('is_active') ? true : false;
        $advertisement->start_date = $request->start_date;
        $advertisement->end_date = $request->end_date;
        $advertisement->save();
        
        return redirect()->route('advertisement_list')->with('success', 'Advertisement updated successfully!');
    }
    
    // Delete advertisement
    function advertisement_delete($id){
        $advertisement = Advertisement::findOrFail($id);
        
        // Delete image file
        if($advertisement->image_path && File::exists(public_path('Uploads/' . $advertisement->image_path))){
            File::delete(public_path('Uploads/' . $advertisement->image_path));
        }
        
        $advertisement->delete();
        return back()->with('success', 'Advertisement deleted successfully!');
    }
    
    // Toggle advertisement status
    function advertisement_toggle($id){
        $advertisement = Advertisement::findOrFail($id);
        $advertisement->is_active = !$advertisement->is_active;
        $advertisement->save();
        return back()->with('success', 'Advertisement status updated!');
    }

    // =====================
    // Settings Management
    // =====================
    
    /**
     * Show settings page
     */
    function settings_index()
    {
        $settings = [
            // Registration Settings
            'registration_enabled' => Setting::get('registration_enabled', true),
            'registration_amount' => Setting::get('registration_amount', 100),
            'registration_product' => Setting::get('registration_product', 'ID Card'),
            'gateway_charge' => Setting::get('gateway_charge', 2.5),
            
            // Payment Gateway Settings
            'payment_enabled' => Setting::get('payment_enabled', true),
            'payment_username' => Setting::get('payment_username', ''),
            'payment_password' => Setting::get('payment_password', ''),
            'payment_prefix' => Setting::get('payment_prefix', 'SHS'),
            'payment_mode' => Setting::get('payment_mode', 'live'), // live or sandbox
            
            // SMS Gateway Settings
            'sms_enabled' => Setting::get('sms_enabled', false),
            'sms_provider' => Setting::get('sms_provider', 'bulksmsbd'),
            'sms_api_key' => Setting::get('sms_api_key', ''),
            'sms_sender_id' => Setting::get('sms_sender_id', ''),
            'sms_on_registration' => Setting::get('sms_on_registration', false),
            'sms_on_payment' => Setting::get('sms_on_payment', false),
        ];
        
        return view('Admin.settings.index', compact('settings'));
    }
    
    /**
     * Update settings
     */
    function settings_update(Request $request)
    {
        $request->validate([
            'registration_enabled' => 'required|in:0,1',
            'registration_amount' => 'required|numeric|min:0',
            'registration_product' => 'required|string|max:100',
            'gateway_charge' => 'required|numeric|min:0|max:100',
            'payment_enabled' => 'required|in:0,1',
            'payment_username' => 'nullable|string|max:255',
            'payment_password' => 'nullable|string|max:255',
            'payment_prefix' => 'nullable|string|max:10',
            'payment_mode' => 'required|in:live,sandbox',
            'sms_enabled' => 'required|in:0,1',
            'sms_provider' => 'nullable|string|max:50',
            'sms_api_key' => 'nullable|string|max:500',
            'sms_sender_id' => 'nullable|string|max:20',
            'sms_on_registration' => 'nullable|in:0,1',
            'sms_on_payment' => 'nullable|in:0,1',
        ]);
        
        // Registration Settings
        Setting::set('registration_enabled', $request->registration_enabled == '1', 'boolean', 'Enable or disable membership registration');
        Setting::set('registration_amount', $request->registration_amount, 'integer', 'Membership registration fee amount in BDT');
        Setting::set('registration_product', $request->registration_product, 'string', 'Product name for registration');
        Setting::set('gateway_charge', $request->gateway_charge, 'float', 'Payment gateway charge percentage');
        
        // Payment Gateway Settings
        Setting::set('payment_enabled', $request->payment_enabled == '1', 'boolean', 'Enable or disable payment gateway');
        Setting::set('payment_username', $request->payment_username ?? '', 'string', 'ShurjoPay merchant username');
        Setting::set('payment_password', $request->payment_password ?? '', 'string', 'ShurjoPay merchant password');
        Setting::set('payment_prefix', $request->payment_prefix ?? 'SHS', 'string', 'ShurjoPay order prefix');
        Setting::set('payment_mode', $request->payment_mode, 'string', 'Payment gateway mode (live/sandbox)');
        
        // SMS Gateway Settings
        Setting::set('sms_enabled', $request->sms_enabled == '1', 'boolean', 'Enable or disable SMS gateway');
        Setting::set('sms_provider', $request->sms_provider ?? 'bulksmsbd', 'string', 'SMS provider name');
        Setting::set('sms_api_key', $request->sms_api_key ?? '', 'string', 'SMS API key');
        Setting::set('sms_sender_id', $request->sms_sender_id ?? '', 'string', 'SMS sender ID');
        Setting::set('sms_on_registration', ($request->sms_on_registration ?? '0') == '1', 'boolean', 'Send SMS on registration');
        Setting::set('sms_on_payment', ($request->sms_on_payment ?? '0') == '1', 'boolean', 'Send SMS on payment success');
        
        return redirect()->route('admin.settings')->with('success', 'Settings updated successfully!');
    }
    
    /**
     * Toggle registration status via AJAX
     */
    function settings_toggle_registration(Request $request)
    {
        $currentStatus = Setting::get('registration_enabled', true);
        Setting::set('registration_enabled', !$currentStatus, 'boolean', 'Enable or disable membership registration');
        
        return response()->json([
            'success' => true,
            'enabled' => !$currentStatus,
            'message' => !$currentStatus ? 'Registration enabled' : 'Registration disabled'
        ]);
    }
    
    /**
     * Show incomplete/failed registrations (payment not completed)
     */
    function incomplete_registrations(Request $request)
    {
        $search = $request['search'] ?? "";
        $query = students::where('status', 0);
        
        if($search != ""){
            $query->where(function($q) use ($search) {
                $q->where('Batch', 'LIKE', "%$search%")
                  ->orWhere('FullName', 'LIKE', "%$search%")
                  ->orWhere('PhoneNumber', 'LIKE', "%$search%")
                  ->orWhere('Email', 'LIKE', "%$search%");
            });
        }
        
        $incompleteRegistrations = $query->orderBy('created_at', 'DESC')->paginate(50)->appends(['search' => $search]);
        $totalIncomplete = students::where('status', 0)->count();
        $totalAmount = students::where('status', 0)->sum('Amount');
        
        // SMS settings for showing send option
        $smsEnabled = Setting::get('sms_enabled', false);
        $smsApiKey = Setting::get('sms_api_key', '');
        $smsSenderId = Setting::get('sms_sender_id', '');
        $smsProvider = Setting::get('sms_provider', 'bulksmsbd');
        
        return view('Admin.incomplete_registrations', compact(
            'incompleteRegistrations', 
            'totalIncomplete', 
            'totalAmount', 
            'search',
            'smsEnabled',
            'smsApiKey',
            'smsSenderId',
            'smsProvider'
        ));
    }
    
    /**
     * Send SMS reminder to incomplete registration
     */
    function send_sms_reminder(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string|max:500',
        ]);
        
        $smsEnabled = Setting::get('sms_enabled', false);
        $smsApiKey = Setting::get('sms_api_key', '');
        $smsSenderId = Setting::get('sms_sender_id', '');
        $smsProvider = Setting::get('sms_provider', 'bulksmsbd');
        
        if (!$smsEnabled || empty($smsApiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'SMS gateway is not configured. Please configure SMS settings first.'
            ]);
        }
        
        $phone = $request->phone;
        $message = $request->message;
        
        // Send SMS based on provider
        $result = $this->sendSms($phone, $message, $smsProvider, $smsApiKey, $smsSenderId);
        
        // Mark SMS sent time if successful
        if ($result['success']) {
            students::where('PhoneNumber', $phone)->where('status', 0)->update(['sms_sent_at' => now()]);
        }
        
        return response()->json($result);
    }
    
    /**
     * Send bulk SMS reminders to multiple incomplete registrations
     */
    function send_bulk_sms_reminder(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
            'message' => 'required|string|max:500',
        ]);
        
        $smsEnabled = Setting::get('sms_enabled', false);
        $smsApiKey = Setting::get('sms_api_key', '');
        $smsSenderId = Setting::get('sms_sender_id', '');
        $smsProvider = Setting::get('sms_provider', 'bulksmsbd');
        
        if (!$smsEnabled || empty($smsApiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'SMS gateway is not configured. Please configure SMS settings first.'
            ]);
        }
        
        $ids = $request->ids;
        $message = $request->message;
        $students = students::whereIn('id', $ids)->where('status', 0)->get();
        
        $sent = 0;
        $failed = 0;
        
        foreach ($students as $student) {
            $result = $this->sendSms($student->PhoneNumber, $message, $smsProvider, $smsApiKey, $smsSenderId);
            if ($result['success']) {
                $sent++;
                // Mark SMS sent time
                $student->sms_sent_at = now();
                $student->save();
            } else {
                $failed++;
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "SMS sent to {$sent} members. Failed: {$failed}",
            'sent' => $sent,
            'failed' => $failed
        ]);
    }
    
    /**
     * Delete incomplete registration
     */
    function delete_incomplete($id)
    {
        $student = students::where('id', $id)->where('status', 0)->first();
        
        if (!$student) {
            return redirect()->back()->with('error', 'Record not found or already completed.');
        }
        
        // Delete photo if exists
        if ($student->FilePath) {
            $photoPath = 'Uploads/' . $student->FilePath;
            if (File::exists($photoPath)) {
                File::delete($photoPath);
            }
        }
        
        $student->delete();
        
        return redirect()->back()->with('success', 'Incomplete registration deleted successfully.');
    }
    
    /**
     * Send SMS using configured provider
     */
    private function sendSms($phone, $message, $provider, $apiKey, $senderId)
    {
        try {
            // Format phone number (remove any non-digits and ensure it starts with 88 for BD)
            $phone = preg_replace('/[^0-9]/', '', $phone);
            if (strlen($phone) == 11 && substr($phone, 0, 2) == '01') {
                $phone = '88' . $phone;
            } elseif (strlen($phone) == 13 && substr($phone, 0, 2) != '88') {
                $phone = '88' . substr($phone, 2);
            }
            
            $response = null;
            
            switch ($provider) {
                case 'bulksmsbd':
                    // BulkSMS BD API
                    $url = "https://bulksmsbd.net/api/smsapi";
                    $data = [
                        'api_key' => $apiKey,
                        'senderid' => $senderId,
                        'number' => $phone,
                        'message' => $message,
                        'type' => 'text'
                    ];
                    $response = $this->httpPost($url, $data);
                    break;
                    
                case 'smsq':
                    // SMSQ API
                    $url = "https://api.smsq.global/api/v2/SendSMS";
                    $data = [
                        'SenderId' => $senderId,
                        'ApiKey' => $apiKey,
                        'MobileNumbers' => $phone,
                        'Message' => $message,
                        'Is_Unicode' => false,
                        'Is_Flash' => false,
                    ];
                    $response = $this->httpPost($url, $data, true);
                    break;
                    
                case 'greenweb':
                    // GreenWeb BD API
                    $url = "http://api.greenweb.com.bd/api.php";
                    $data = [
                        'token' => $apiKey,
                        'to' => $phone,
                        'message' => $message,
                    ];
                    $response = $this->httpPost($url, $data);
                    break;
                    
                case 'elitbuzz':
                    // Elitbuzz API
                    $url = "https://msg.elitbuzz-bd.com/smsapi";
                    $data = [
                        'api_key' => $apiKey,
                        'contacts' => $phone,
                        'senderid' => $senderId,
                        'msg' => $message,
                        'type' => 'text'
                    ];
                    $response = $this->httpPost($url, $data);
                    break;
                    
                case 'ssl':
                    // SSL Wireless API
                    $url = "https://sms.sslwireless.com/pushapi/dynamic/server.php";
                    $data = [
                        'user' => $senderId,
                        'pass' => $apiKey,
                        'msisdn' => $phone,
                        'sms' => $message,
                        'sid' => $senderId,
                        'csmsid' => uniqid()
                    ];
                    $response = $this->httpPost($url, $data);
                    break;
                    
                default:
                    // Custom API - use POST with standard parameters
                    return ['success' => false, 'message' => 'Unknown SMS provider'];
            }
            
            return ['success' => true, 'message' => 'SMS sent successfully', 'response' => $response];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to send SMS: ' . $e->getMessage()];
        }
    }
    
    /**
     * HTTP POST helper for SMS APIs
     */
    private function httpPost($url, $data, $json = false)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        if ($json) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } else {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }
    
    /**
     * Display payment logs
     */
    public function payment_logs(Request $request)
    {
        $query = PaymentLog::query()->orderBy('created_at', 'desc');
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }
        
        // Filter by payment type
        if ($request->filled('type')) {
            $query->where('payment_type', $request->type);
        }
        
        // Filter by phone
        if ($request->filled('phone')) {
            $query->where('phone_number', 'like', '%' . $request->phone . '%');
        }
        
        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        // Get stats
        $stats = [
            'total' => PaymentLog::count(),
            'success' => PaymentLog::where('payment_status', 'success')->count(),
            'failed' => PaymentLog::where('payment_status', 'failed')->count(),
            'total_amount' => PaymentLog::where('payment_status', 'success')->sum('amount'),
        ];
        
        $logs = $query->paginate(50)->withQueryString();
        
        return view('Admin.payment_logs', compact('logs', 'stats'));
    }
    
    /**
     * Export payment logs to CSV
     */
    public function payment_logs_export(Request $request)
    {
        $query = PaymentLog::query()->orderBy('created_at', 'desc');
        
        // Apply same filters as view
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('payment_type', $request->type);
        }
        if ($request->filled('phone')) {
            $query->where('phone_number', 'like', '%' . $request->phone . '%');
        }
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $logs = $query->get();
        
        $filename = 'payment_logs_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'ID', 'Date', 'Order ID', 'Transaction ID', 'Name', 'Phone', 'Email', 
                'Batch', 'Amount', 'Type', 'Status', 'SP Code', 'SP Message', 
                'Bank Status', 'Card Type', 'Payment Method', 'IP Address'
            ]);
            
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->order_id,
                    $log->transaction_id,
                    $log->full_name,
                    $log->phone_number,
                    $log->email,
                    $log->batch,
                    $log->amount,
                    $log->payment_type,
                    $log->payment_status,
                    $log->sp_code,
                    $log->sp_message,
                    $log->bank_status,
                    $log->card_type,
                    $log->payment_method,
                    $log->ip_address,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Admin Add Donation Form
     */
    public function admin_add_donation()
    {
        $batches = students::where('status', 1)
            ->select('Batch')
            ->distinct()
            ->orderBy('Batch', 'ASC')
            ->pluck('Batch');
        
        return view('Admin.donation.admin_add_donation', compact('batches'));
    }
    
    /**
     * Get members by batch (AJAX)
     */
    public function admin_get_members_by_batch(Request $request)
    {
        $batch = $request->get('batch');
        
        $members = students::where('status', 1)
            ->where('Batch', $batch)
            ->orderBy('FullName', 'ASC')
            ->get(['id', 'FullName', 'PhoneNumber', 'Email']);
        
        return response()->json(['members' => $members]);
    }
    
    /**
     * Submit Admin Donation
     */
    public function admin_donation_submit(Request $request)
    {
        $request->validate([
            'type' => 'required|in:Donation,Sponsorship',
            'batch' => 'required',
            'purpose' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
        ]);
        
        $selectedMembers = $request->members;
        $sendSms = $request->has('send_sms');
        $sendEmail = $request->has('send_email');
        
        // If no specific members selected, get all from batch
        if (empty($selectedMembers) || (count($selectedMembers) == 1 && $selectedMembers[0] == '')) {
            $members = students::where('status', 1)
                ->where('Batch', $request->batch)
                ->get();
        } else {
            $members = students::whereIn('id', $selectedMembers)->get();
        }
        
        if ($members->isEmpty()) {
            return back()->with('error', 'No members found for the selected batch.');
        }
        
        $successCount = 0;
        $smsCount = 0;
        $emailCount = 0;
        
        foreach ($members as $member) {
            // Create donation record
            $donation = Donation::create([
                'batch' => $member->Batch,
                'name' => $member->FullName,
                'phone' => $member->PhoneNumber,
                'email' => $member->Email,
                'category' => $request->type,
                'purpose' => $request->purpose,
                'donation_amount' => $request->amount,
                'remarks' => $request->remarks . ' [Added by Admin]',
                'payment_status' => 1, // Mark as paid
            ]);
            
            $successCount++;
            
            // Send SMS notification
            if ($sendSms && $member->PhoneNumber) {
                try {
                    $this->sendDonationSms($member, $request->type, $request->amount, $request->purpose);
                    $smsCount++;
                } catch (\Exception $e) {
                    // Continue even if SMS fails
                }
            }
            
            // Send Email notification
            if ($sendEmail && $member->Email) {
                try {
                    $this->sendDonationEmail($member, $request->type, $request->amount, $request->purpose);
                    $emailCount++;
                } catch (\Exception $e) {
                    // Continue even if email fails
                }
            }
        }
        
        $message = "Successfully added {$request->type} record for {$successCount} member(s).";
        if ($smsCount > 0) $message .= " SMS sent to {$smsCount}.";
        if ($emailCount > 0) $message .= " Email sent to {$emailCount}.";
        
        return redirect()->route('donation_report')->with('success', $message);
    }
    
    /**
     * Send SMS for donation
     */
    private function sendDonationSms($member, $type, $amount, $purpose)
    {
        $url = "http://bulksmsbd.net/api/smsapi";
        $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
        $senderid = "8809601004500";
        
        $message = "Dear {$member->FullName},\nA {$type} of BDT {$amount} has been recorded for you.\nPurpose: {$purpose}\n\nThank you for your support!\n-EX-SGHS";
        
        $data_sms = [
            "api_key" => $api_key,
            "senderid" => $senderid,
            "number" => $member->PhoneNumber,
            "message" => $message,
            "type" => "text"
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_sms);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }
    
    /**
     * Send Email for donation
     */
    private function sendDonationEmail($member, $type, $amount, $purpose)
    {
        $subject = "{$type} Record - EX-SGHS";
        $body = "
        <html>
        <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 10px 10px 0 0;'>
                    <h2 style='color: white; margin: 0;'>EX-SGHS {$type}</h2>
                </div>
                <div style='background: #f9f9f9; padding: 20px; border-radius: 0 0 10px 10px; border: 1px solid #eee;'>
                    <p>Dear <strong>{$member->FullName}</strong>,</p>
                    <p>A {$type} record has been created for you with the following details:</p>
                    <table style='width: 100%; border-collapse: collapse; margin: 15px 0;'>
                        <tr>
                            <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Type:</strong></td>
                            <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$type}</td>
                        </tr>
                        <tr>
                            <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Amount:</strong></td>
                            <td style='padding: 10px; border-bottom: 1px solid #eee;'>৳{$amount}</td>
                        </tr>
                        <tr>
                            <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Purpose:</strong></td>
                            <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$purpose}</td>
                        </tr>
                    </table>
                    <p>Thank you for your generous support to EX-SGHS!</p>
                    <p style='color: #666; font-size: 12px; margin-top: 20px;'>
                        This record was added by the EX-SGHS administration.
                    </p>
                </div>
            </div>
        </body>
        </html>";
        
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: EX-SGHS <noreply@ex-students-sghs.org>\r\n";
        
        mail($member->Email, $subject, $body, $headers);
    }

    /**
     * Send bulk emails to all active event registrations that haven't received email yet
     */
    public function sendBulkEventEmails(Request $request)
    {
        $eventId = $request->input('event_id');
        $sendToAll = $request->input('send_to_all', false);
        
        // Get active events
        $query = EventRegistration::with(['student', 'event'])
            ->whereHas('event', function($q) {
                $q->where('category', 1)->where('is_active', true);
            })
            ->where('payment_status', 'paid')
            ->whereNotNull('token')
            ->where('token', '!=', '');

        // Filter by specific event if provided
        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        // Filter only those who haven't received email (unless send_to_all is true)
        if (!$sendToAll) {
            $query->whereNull('email_sent_at');
        }

        $registrations = $query->get();
        
        $sent = 0;
        $failed = 0;
        $skipped = 0;

        foreach ($registrations as $registration) {
            $student = $registration->student;
            $event = $registration->event;

            if (empty($student->Email)) {
                $skipped++;
                continue;
            }

            try {
                $data_mail = [
                    'name' => $student->FullName,
                    'user_id' => $student->UserId,
                    'phone' => $student->PhoneNumber,
                    'batch' => $student->Batch ?? 'N/A',
                    'event_title' => $event->title,
                    'event_date' => $event->from_date ? \Carbon\Carbon::parse($event->from_date)->format('d M Y, h:i A') : null,
                    'event_place' => $event->place ?? null,
                    'token' => $registration->token,
                    'registration_fee' => $event->fee ?? 0,
                    'guest_count' => $registration->guest_count ?? 0,
                    'guest_fee' => $event->guest_fee ?? 0,
                    'donation_amount' => $registration->donation_amount ?? 0,
                    'total_amount' => $registration->total_amount ?? 0,
                ];

                \Mail::send('mail_for_event', ["data1" => $data_mail], function ($message) use ($student, $event) {
                    $message->to($student->Email);
                    $message->subject('EX-SGHS: ' . $event->title . ' - Registration Confirmed');
                });

                $registration->email_sent_at = now();
                $registration->save();
                $sent++;
            } catch (\Exception $e) {
                \Log::error('Bulk event email failed for ' . $student->Email . ': ' . $e->getMessage());
                $failed++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Emails sent: {$sent}, Skipped (no email): {$skipped}, Failed: {$failed}",
            'sent' => $sent,
            'skipped' => $skipped,
            'failed' => $failed,
            'total' => $registrations->count()
        ]);
    }

    /**
     * Get pending email count for active events
     */
    public function getPendingEventEmails()
    {
        $events = Event::where('category', 1)->where('is_active', true)->get();
        
        $result = [];
        foreach ($events as $event) {
            $pending = EventRegistration::where('event_id', $event->id)
                ->where('payment_status', 'paid')
                ->whereNotNull('token')
                ->where('token', '!=', '')
                ->whereNull('email_sent_at')
                ->whereHas('student', function($q) {
                    $q->whereNotNull('Email')->where('Email', '!=', '');
                })
                ->count();

            $total = EventRegistration::where('event_id', $event->id)
                ->where('payment_status', 'paid')
                ->whereNotNull('token')
                ->where('token', '!=', '')
                ->count();

            $result[] = [
                'event_id' => $event->id,
                'event_title' => $event->title,
                'pending_emails' => $pending,
                'total_registrations' => $total
            ];
        }

        return response()->json(['events' => $result]);
    }
}