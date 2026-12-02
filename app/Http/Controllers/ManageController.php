<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMail;
use App\Models\students;
use App\Models\User;
use App\Models\Donation;
use App\Services\MetaSoftPaymentFlow;
use App\Services\PaymentGatewaySelector;
use App\Services\ShurjoPayRegistrationService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ManageController extends Controller
{
    public function manage_member_view(Request $request)
    {
        $search = $request['search'] ?? "";
        if($search != ""){
            $all_member = students::where(function($q) use ($search) {
                $q->where('Batch', 'LIKE', "%$search%")
                  ->orWhere('BloodGroup', 'LIKE', "%$search%")
                  ->orWhere('FullName', 'LIKE', "%$search%")
                  ->orWhere('PhoneNumber', 'LIKE', "%$search%");
            })->paginate(50)->appends(['search' => $search]);
        }else{
            $all_member = students::orderBy('Batch', 'ASC')->paginate(50);
        }
        $loginginfo = students::where( 'id', '=', session('Userlog'))->first();
        $stats = students::where('status', 1)->selectRaw('COUNT(*) as total_registration, SUM(Amount) as totalAmount, SUM(AmountExt) as totalDonation')->first();
        $total_registration = $stats->total_registration;
        $totalAmount = $stats->totalAmount;
        $totalDonation = $stats->totalDonation;
        $total = (int)$totalAmount + (int)$totalDonation;
        $total_br = students::where('br_status', '=', 1)->count();
        $total_admin = students::where('br_status', '=', 2)->count();
        return view('StudentRegistration.Manage.manage_member', compact('all_member', 'loginginfo', 'total_registration','search', 'totalAmount', 'totalDonation', 'total', 'total_br','total_admin'));
    }
    //Member status edit
    public function edit_member_status($id)
    {
        $single_member_staus = students::findOrFail($id);
        $loginginfo = students::where( 'id', '=', session('Userlog'))->first();
        return view('StudentRegistration.Manage.edit_member_status', compact('single_member_staus','loginginfo'));
    }
    //Member status update
    public function member_status_update(Request $request)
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
            $senderid = "8809601004500";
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
        return redirect(route('manage_member_view'))->with('success', 'Member status updated successfully!');
    }
    
    //DOnation report view
    function amdin_donation_report(Request $request){
        $query = Donation::where('payment_status', '=', 1);
        
        // Apply filters
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('batch')) {
            $query->where('batch', $request->batch);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $total_donation = Donation::where('payment_status', '=', 1)->sum('donation_amount');
        $all_donation = $query->orderBy('created_at', 'DESC')->paginate(50)->withQueryString();
        $loginginfo = students::where( 'id', '=', session('Userlog'))->first();
        
        // Get unique categories and batches for filter dropdowns
        $categories = Donation::where('payment_status', 1)->distinct()->pluck('category');
        $batches = Donation::where('payment_status', 1)->distinct()->orderBy('batch', 'desc')->pluck('batch');
        
        // Event donations - from event_registrations table where donation_amount > 0
        $event_donations = DB::table('event_registrations')
            ->join('students', 'event_registrations.student_id', '=', 'students.id')
            ->join('events', 'event_registrations.event_id', '=', 'events.id')
            ->where('event_registrations.donation_amount', '>', 0)
            ->where('event_registrations.payment_status', 'paid')
            ->select(
                'event_registrations.donation_amount',
                'event_registrations.created_at',
                'students.FullName',
                'students.Batch',
                'students.PhoneNumber',
                'students.Email',
                'events.title as event_title'
            )
            ->orderBy('event_registrations.created_at', 'DESC')
            ->paginate(50);
        
        $total_event_donation = DB::table('event_registrations')
            ->where('donation_amount', '>', 0)
            ->where('payment_status', 'paid')
            ->sum('donation_amount');
        
        return view('StudentRegistration.Manage.donation_view', compact('total_donation', 'all_donation', 'loginginfo', 'event_donations', 'total_event_donation', 'categories', 'batches'));
    }
    
    /**
     * Member Admin Add Donation Form
     */
    public function member_admin_add_donation()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        
        // Check admin permission
        if (!$loginginfo || $loginginfo->br_status != 2) {
            return redirect()->route('user_dashboard')->with('fail', 'Access denied.');
        }
        
        $batches = students::where('status', 1)
            ->select('Batch')
            ->distinct()
            ->orderBy('Batch', 'ASC')
            ->pluck('Batch');
        
        return view('StudentRegistration.Manage.add_donation', compact('loginginfo', 'batches'));
    }
    
    /**
     * Get members by batch (AJAX)
     */
    public function member_admin_get_members(Request $request)
    {
        $batch = $request->get('batch');
        
        $members = students::where('status', 1)
            ->where('Batch', $batch)
            ->orderBy('FullName', 'ASC')
            ->get(['id', 'FullName', 'PhoneNumber', 'Email']);
        
        return response()->json(['members' => $members]);
    }
    
    /**
     * Submit Donation by Member Admin
     */
    public function member_admin_donation_submit(Request $request)
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        
        // Check admin permission
        if (!$loginginfo || $loginginfo->br_status != 2) {
            return redirect()->route('user_dashboard')->with('fail', 'Access denied.');
        }
        
        $request->validate([
            'type' => 'required|in:Donation,Sponsorship',
            'payment_method' => 'required|in:Cash,Online',
            'batch' => 'required',
            'purpose' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
        ]);
        
        $selectedMembers = $request->members;
        $sendSms = $request->has('send_sms');
        $paymentMethod = $request->payment_method;
        
        // ONLINE PAYMENT: Redirect to ShurjoPay
        if ($paymentMethod === 'Online') {
            $gateway = app(PaymentGatewaySelector::class)->current();
            if ($gateway === null) {
                return back()->with('fail', 'Online payment is unavailable. Please enable a payment gateway in Admin Settings.');
            }

            // Online payment requires exactly one member
            if (empty($selectedMembers) || (count($selectedMembers) == 1 && $selectedMembers[0] == '')) {
                return back()->with('fail', 'For online payment, please select a specific member (not batch-wide).');
            }
            
            if (count($selectedMembers) > 1) {
                return back()->with('fail', 'Online payment is only available for single member. Please select one member.');
            }
            
            // Minimum amount for ShurjoPay
            if ($request->amount < 10) {
                return back()->with('fail', 'Minimum amount for online payment is ৳10 (ShurjoPay requirement).');
            }
            
            $member = students::find($selectedMembers[0]);
            if (!$member) {
                return back()->with('fail', 'Selected member not found.');
            }
            
            // Create donation with pending payment status
            $donation = Donation::create([
                'batch' => $member->Batch,
                'name' => $member->FullName,
                'phone' => $member->PhoneNumber,
                'email' => $member->Email,
                'category' => $request->type,
                'purpose' => $request->purpose,
                'donation_amount' => $request->amount,
                'remarks' => $request->remarks . ' [Added by Admin: ' . $loginginfo->FullName . ']',
                'payment_status' => 0, // Pending - will be updated after payment
                'payment_method' => $paymentMethod,
            ]);
            
            // Redirect to ShurjoPay payment gateway
            $info = array(
                'currency' => "BDT",
                'amount' => $donation->donation_amount,
                'order_id' => (string)$donation->id,
                'discsount_amount' => 0,
                'disc_percent' => 0,
                'client_ip' => "reg.ex-students-sghs.org",
                'customer_name' => $donation->name,
                'customer_phone' => $donation->phone,
                'customer_email' => $donation->email,
                'customer_address' => "Dhaka",
                'customer_city' => "Dhaka",
                'customer_state' => "Dhaka",
                'customer_postcode' => "1212",
                'customer_country' => "BD",
                'value1' => $donation->phone,
                'value2' => 'Donation',
            );
            
            if ($gateway === 'metasoft') {
                try {
                    return app(MetaSoftPaymentFlow::class)->start(
                        'donation',
                        (float) $donation->donation_amount,
                        ['name' => $donation->name, 'email' => $donation->email, 'phone' => $donation->phone],
                        ['donation_id' => $donation->id],
                        'EX-SGHS donation added by member admin',
                        'metasoft.membership.return'
                    );
                } catch (\Throwable $exception) {
                    \Log::error('MetaSoft member-admin donation checkout failed', ['donation_id' => $donation->id, 'error' => $exception->getMessage()]);
                    return redirect()->route('payment_error_page', [
                        'error_title' => 'Payment gateway unavailable',
                        'error_message' => $exception->getMessage(),
                    ]);
                }
            }

            try {
                $checkout = app(ShurjoPayRegistrationService::class)->createCheckout($info, route('success-url'), route('payment_error_page'));
                return redirect()->away($checkout['checkout_url']);
            } catch (\Throwable $exception) {
                \Log::error('ShurjoPay member-admin donation checkout failed', ['donation_id' => $donation->id, 'error' => $exception->getMessage()]);
                return redirect()->route('payment_error_page', [
                    'error_title' => 'Payment gateway unavailable',
                    'error_message' => $exception->getMessage(),
                ]);
            }
        }
        
        // CASH PAYMENT: Save directly
        // If no specific members selected, get all from batch
        if (empty($selectedMembers) || (count($selectedMembers) == 1 && $selectedMembers[0] == '')) {
            $members = students::where('status', 1)
                ->where('Batch', $request->batch)
                ->get();
        } else {
            $members = students::whereIn('id', $selectedMembers)->get();
        }
        
        if ($members->isEmpty()) {
            return back()->with('fail', 'No members found for the selected batch.');
        }
        
        $successCount = 0;
        $smsCount = 0;
        
        foreach ($members as $member) {
            // Create donation record
            Donation::create([
                'batch' => $member->Batch,
                'name' => $member->FullName,
                'phone' => $member->PhoneNumber,
                'email' => $member->Email,
                'category' => $request->type,
                'purpose' => $request->purpose,
                'donation_amount' => $request->amount,
                'remarks' => $request->remarks . ' [Added by Admin: ' . $loginginfo->FullName . ']',
                'payment_status' => 1,
                'payment_method' => $paymentMethod,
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
        }
        
        $message = "Successfully added {$request->type} record for {$successCount} member(s).";
        if ($smsCount > 0) $message .= " SMS sent to {$smsCount}.";
        
        return redirect()->route('amdin_donation_report')->with('success', $message);
    }
    
    /**
     * Send SMS for donation
     */
    private function sendDonationSms($member, $type, $amount, $purpose)
    {
        $url = "http://bulksmsbd.net/api/smsapi";
        $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
        $senderid = "8809601004500";
        
        // Format phone number - ensure it has 88 prefix
        $phone = $member->PhoneNumber;
        $phone = preg_replace('/[^0-9]/', '', $phone); // Remove non-numeric chars
        if (strlen($phone) == 11 && substr($phone, 0, 2) == '01') {
            $phone = '88' . $phone;
        }
        
        $message = "Dear {$member->FullName},\nA {$type} of BDT {$amount} has been recorded for you.\nPurpose: {$purpose}\n\nThank you!\n-EX-SGHS";
        
        $data_sms = [
            "api_key" => $api_key,
            "senderid" => $senderid,
            "number" => $phone,
            "message" => $message,
            "type" => "text"
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_sms);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }
}
