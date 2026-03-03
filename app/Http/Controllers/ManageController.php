<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMail;
use App\Models\students;
use App\Models\User;
use App\Models\Donation;
use Illuminate\Support\Facades\Mail;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;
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
    function amdin_donation_report(){
        $total_donation = Donation::where('payment_status', '=', 1)->sum('donation_amount');
        $all_donation = Donation::where('payment_status', '=', 1)->paginate(50);
        $loginginfo = students::where( 'id', '=', session('Userlog'))->first();
        return view('StudentRegistration.Manage.donation_view', compact('total_donation', 'all_donation','loginginfo'));
    }
}
