<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\students;
use App\Models\User;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventPayment;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;

class StudentRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return 'Home';
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function ForgotPasswordView()
    {
        return view('StudentRegistration.ForgotPasswordView');
    }


    public function data_entry()
    {
        return view('StudentRegistration.data_entry');
    }

    public function data_submit(Request $request)
    {
        $request->validate([
            'FilePath' => 'max:800',
            'PhoneNumber' => 'required|min:11|unique:students',
            'Batch' => 'required',
            'shift' => 'required',
            'FullName' => 'required',
            'Email' => 'required',
            'Profession' => 'required',
            'ProfessionDetails' => 'required|max:250',
            'BloodGroup' => 'required',
            'DoB' => 'required',
            'PresentAddress' => 'required',
            'ParmanentAddress' => 'required',
        ]);
        $batchcount = students::where('Batch', '=', $request->Batch)->max('sl') + 1;
        $batch = students::where('Batch', '=', $request->Batch)->first();

        $students = new students;
        $students->Batch = $request->Batch;
        $students->shift = $request->shift;
        $students->FullName = $request->FullName;
        $students->PhoneNumber = $request->PhoneNumber;
        $students->Email = $request->Email;
        $students->Profession = $request->Profession;
        $students->ProfessionDetails = $request->ProfessionDetails;
        $students->BloodGroup = $request->BloodGroup;
        $students->DoB = $request->DoB;
        $students->PresentAddress = $request->PresentAddress;
        $students->ParmanentAddress = $request->ParmanentAddress;
        $students->Product = $request->Product;
        $students->Size = 'n/a';
        $students->Amount = $request->Amount;
        $students->Notes = 'n/a';
        $students->AmountExt = 0;
        $students->status = 0;
        $students->sl = $batchcount;
        $students->UserId = 'n/a';
        $students->password = 'n/a';
        if ($request->hasfile('FilePath')) {
            $file = $request->file('FilePath');
            $extention = $file->getClientOriginalExtension();
            $filename = $request->PhoneNumber . '.' . $extention;
            $file->move('Uploads/', $filename);
            $students->FilePath = $filename;
        }
        $students->save();
        $total_amount = $students->Amount;
        $orID = $students->id;
        $FullName = $students->FullName;
        $PhoneNumber = $students->PhoneNumber;
        $Email = $students->Email;
        $info = array(
            'currency' => "BDT",
            'amount' => $total_amount,
            'order_id' => (string)$orID,
            'discsount_amount' => 0,
            'disc_percent' => 0,
            'client_ip' => "reg.ex-students-sghs.org",
            'customer_name' => $FullName,
            'customer_phone' => $PhoneNumber,
            'customer_email' => $Email,
            'customer_address' => "Dhaka",
            'customer_city' => "Dhaka",
            'customer_state' => "Dhaka",
            'customer_postcode' => "1212",
            'customer_country' => "BD",
            'value1' => $PhoneNumber,
            'value2' => 'Membership',
        );
        $shurjopay_service = new ShurjopayController();
        return $shurjopay_service->checkout($info);
    }

    public function ForgotPassword(Request $request)
    {
        $input = $request->all();
        //dd($input);


        $student = students::where('PhoneNumber', '=', $input['PhoneNumber'])->first();
        if ($student != null) {
            if ($student->status == 1) {
                $url = "http://bulksmsbd.net/api/smsapi";
                $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
                $senderid = "8809617612499";
                $number = $student->phoneNumber;
                $message = "Dear, " . $student->FullName . "\nYour login information is. " . "\nUser ID: " . $student['PhoneNumber'] . "\nYour Password is: " . $student->password;

                $data_sms = [
                    "api_key" => $api_key,
                    "senderid" => $senderid,
                    "number" => $student['PhoneNumber'],
                    "message" => $message,
                    "type" => "text"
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
                return redirect(route('member_login'))->with('success', 'Password sent to your phone!');
            } else {
                return redirect(route('member_login'))->with('fail', 'Phone number not valid!');
            }
        } else {
            return redirect(route('member_login'))->with('fail', 'Phone number not valid!');
        }
    }

    public function create()
    {

        return view('StudentRegistration.Create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //             'FilePath' => 'max:800',
    //             'PhoneNumber' =>'required|min:11',
    //             'Batch' => 'required',
    //             'shift' => 'required',
    //             'FullName' => 'required',
    //             'Email' => 'required',
    //             'Profession' => 'required',
    //             'ProfessionDetails' => 'required|max:250',
    //             'BloodGroup' => 'required',
    //             'DoB' => 'required',
    //             'PresentAddress' => 'required',
    //             'ParmanentAddress' => 'required',
    //             'Size' => 'required',
    //         ],[
    //             'FilePath.max' => 'The maximum photo size should be :max kb.',
    //         ]);
    //     $input = $request->all();
    //     //dd($input);
    //     $fd2 = students::where('PhoneNumber','=',$input['PhoneNumber'])->first();


    //     if($fd2!=null){
    //         if($fd2['status']==0){
    //             $fd2->delete();
    //         }
    //     }
    //     $fd = students::where('PhoneNumber','=',$input['PhoneNumber'])->first();
    //     $batchcount = students::where('Batch','=',$input['Batch'])->max('sl')+1;
    //     //dd($fd);
    //     // dd($batchcount);
    //     if($fd==null)
    //     {

    //         $fileName="";
    //         if($request->hasFile('FilePath')){
    //             $fileName = $input['PhoneNumber'].".".$request->file('FilePath')->getClientOriginalExtension();
    //             //dd($fileName);
    //             //echo $request->file('FilePath')->storeAs('Uploads',$fileName);
    //             echo $request->file('FilePath')->storeAs('Uploads',$fileName,'parent_disk');
    //         }
    //         if($input['Email']==null||$input['Email']=="")
    //         {
    //             $input['Email']="";
    //         }

    //         if($input['AmountExt']==0||$input['AmountExt']==""||$input['AmountExt']==null)
    //         {
    //             $input['AmountExt']=0;
    //         }
    //         $input['FilePath'] = $fileName;
    //         $input['status'] = 0;
    //         $input['password'] =self::generate_password();
    //         $input['UserId'] ="";
    //         students::create($input);
    //         $TotalAmount = $input['Amount'] + $input['AmountExt'];
    //         $fd2 = students::where('PhoneNumber','=',$input['PhoneNumber'])->first();
    //         //dd($fd2);
    //         $info = array(
    //             'currency' => "BDT",
    //             'amount' => $TotalAmount,
    //             'order_id' => (string)$fd2['id'],
    //             'discsount_amount' =>0 ,
    //             'disc_percent' =>0 ,
    //             'client_ip' => "reg.ex-students-sghs.org",
    //             'customer_name' => $fd2['FullName'],
    //             'customer_phone' => $input['PhoneNumber'],
    //             'customer_email' => $fd2['Email'],
    //             'customer_address' => $fd2['PresentAddress'],
    //             'customer_city' => "Dhaka",
    //             'customer_state' => "Dhaka",
    //             'customer_postcode' => "1212",
    //             'customer_country' => "BD",
    //             'value1' => $fd2['PhoneNumber'],
    //         );
    //         $shurjopay_service = new ShurjopayController();
    //         return $shurjopay_service->checkout($info);

    //     }
    //     else{
    //         return redirect('Registration')->with('fail', 'Phone No already Used!');
    //     }
    // }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\students  $students
     * @return \Illuminate\Http\Response
     */

    public function Login()
    {
        return view('StudentRegistration.Login');
    }


    public function show($f)
    {
        //
        //dd($f);

        $type = '';
        $profile = students::where('PhoneNumber', '=', $f)->first();

        //dd($profile['FilePath']);
        if ($profile['FilePath'] == null || $profile['FilePath'] == '') {
            $profile['FilePath'] = "https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg";
        } else {
            // $profile['FilePath']=storage_path('app')."\\Uploads\\".$profile['FilePath'];
            //$profile['FilePath']="storage/Uploads/".$profile['FilePath'];
        }
        //dd($profile);
        return redirect(route('user_dashboard'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\students  $students
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $fd = students::where('PhoneNumber', '=', $input['PhoneNumber'])->first();
        if ($fd != null) {
            $fileName = "";
            if ($request->hasFile('FilePath')) {
                $fileName = $input['PhoneNumber'] . "." . $request->file('FilePath')->getClientOriginalExtension();
                //dd($fileName);
                $destinaiton = 'Uploads/' . $fd->FilePath;
                if (File::exists($destinaiton)) {
                    File::delete($destinaiton);
                }
                $file = $request->file('FilePath');
                $file->move('Uploads/', $fileName);
                $fd->FilePath = $fileName;
            }

            $fd->FullName = $input['FullName'];
            $fd->Batch = $input['Batch'];
            $fd->Email = $input['Email'];
            $fd->PhoneNumber = $input['PhoneNumber'];
            $fd->Profession = $input['Profession'];
            $fd->ProfessionDetails = $input['ProfessionDetails'];
            $fd->BloodGroup = $input['BloodGroup'];
            $fd->DoB = $input['DoB'];
            $fd->PresentAddress = $input['PresentAddress'];
            $fd->ParmanentAddress = $input['ParmanentAddress'];
            $fd->FilePath = $fileName;
            $fd->Amount = $fd->Amount;
            $fd->Notes =  $fd->Notes;
            $fd->AmountExt = $fd->AmountExt;
            $fd->status = $fd->status;
            $fd->password = $input['password'];
            $fd->UserId =  $fd->UserId;
            $fd->shift = $input['shift'];
            $fd->update();
        }
        return $this->show($fd['PhoneNumber']);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\students  $students
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, students $students)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\students  $students
     * @return \Illuminate\Http\Response
     */
    public function destroy(request $request)
    {
        //dd($id);
        $input = $request->all();

        $stock = students::where('PhoneNumber', '=', $input['id'])->first();
        $stock->delete(); // Easy right?

        return redirect('List')->with('success', 'Member removed.');  // -> resources/views/stocks/index.blade.php
    }


    // public function verifyPayment(Request $request)
    // {
    //     $order_id = $request->order_id;
    //     $phone = $request->customer_phone;
    //     $shurjopay_service = new ShurjopayController();
    //     $data = $shurjopay_service->verify($order_id);
    //     $data2 = json_decode($data);

    //     $student = students::where('id','=',(integer)$data2[0]->customer_order_id)->first();
    //     $batchcount = students::where('Batch','=',$student->Batch)->max('sl')+1;
    //     $batch = students::where('id','=',(integer)$data2[0]->customer_order_id)->first();
    // if($data2[0]->sp_massage=="Success"){

    //     $student->status = 1;
    //     $student->sl = $batchcount;
    //     $student->UserId ="EXSGHS".(string)$batch->Batch.(string)$batchcount;
    //     $student->update();
    //     //sms
    //     $url = "http://bulksmsbd.net/api/smsapi";
    //     $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
    //     $senderid = "8809601004500";
    //     $number = $student->phoneNumber;
    //     $message = "Dear, ".$student->FullName."\nRegistration Confirmed. Please remember your Member ID.\nMember ID: ".$student->UserId."\nUser ID: ".$student['PhoneNumber']."\nPassword: ".$student->password."\nDetails In you email. Thank you.\nEX SGHS";

    //     $data_sms = [
    //         "api_key" => $api_key,
    //         "senderid" => $senderid,
    //         "number" => $student['PhoneNumber'],
    //         "message" => $message,
    //         "type"=>"text"
    //     ];
    //     //dd($data_sms);
    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_POST, 1);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, $data_sms);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //     $response = curl_exec($ch);
    //     curl_close($ch);
    //     //dd($response);
    //     // $response = Http::get('http://test.com');
    //     //dd($student->Email);
    //     if($student->Email!=""){
    //     $data_mail=['name'=>$student->FullName,'Amount'=>$student->Amount,'UserId'=>$student->UserId,'password'=>$student->password, 'number'=>$student['PhoneNumber'],'Amount'=>$student['Amount'],'Donation'=>$student['AmountExt']];
    //     $user_mail['to']=$student->Email;
    //     Mail::send('mail',["data1"=>$data_mail] ,function($message)use($user_mail){
    //         $message->to($user_mail['to']);
    //         $message->subject('EX-SGHS');
    //     });
    //     }
    //     return view('success_page');

    // }else{
    //     $student->delete();
    //     return redirect('Registration')->with('fail', 'Payment Not Done Yeat! Please register again');
    // }

    // }


    //****Donation form submit ****
    public function donation_submit(Request $request)
    {
        $request->validate([
            'Batch' => 'required',
            'FullName' => 'required',
            'PhoneNumber' => 'required|digits:11',
            'Email' => 'required|email',
            // 'PresentAddress' => 'required',
            'Category' => 'required',
            'Amount' => 'required',
        ]);
        // $Lphone = Donation::where('phone', '=', $request->PhoneNumber)->first();
        // if($Lphone != null){
        //     if($Lphone->payment_status == 0){
        //         $Lphone->delete();
        //     }
        // }
        // if($Lphone == null){
        $donation = new Donation;
        $donation->batch = $request->Batch;
        $donation->name = $request->FullName;
        $donation->phone = $request->PhoneNumber;
        $donation->email = $request->Email;
        // $donation->present_address = $request->PresentAddress;
        $donation->category = $request->Category;
        $donation->donation_amount = $request->Amount;
        $donation->remarks = $request->remarks;
        $donation->payment_status = 0;
        $donation->save();
        $total_donation = $donation->donation_amount;
        $orID = $donation->id;
        $FullName = $donation->name;
        $PhoneNumber = $donation->phone;
        $Email = $donation->email;
        $info = array(
            'currency' => "BDT",
            'amount' => $total_donation,
            'order_id' => (string)$orID,
            'discsount_amount' => 0,
            'disc_percent' => 0,
            'client_ip' => "reg.ex-students-sghs.org",
            'customer_name' => $FullName,
            'customer_phone' => $PhoneNumber,
            'customer_email' => $Email,
            'customer_address' => "Dhaka",
            'customer_city' => "Dhaka",
            'customer_state' => "Dhaka",
            'customer_postcode' => "1212",
            'customer_country' => "BD",
            'value1' => $PhoneNumber,
        );
        $shurjopay_service = new ShurjopayController();
        return $shurjopay_service->checkout($info);
        // }
        // else{
        //     return redirect(route('donation_form'))->with('fail', 'Fail, Please try again');
        // }

    }
    //***Verify Donation***
    public function verifyPayment(Request $request)
    {
        $or_id = $request->order_id;
        $phone = $request->customer_phone;
        $shurjopay_service = new ShurjopayController();
        $data = $shurjopay_service->verify($or_id);
        $data2 = json_decode($data);
        $donation = Donation::where('id', '=', (int)$data2[0]->customer_order_id)->first();
        if ($data2[0]->sp_massage == "Success") {
            if ($data2[0]->value2 == "Membership") {
                $student = students::where('id', '=', (int)$data2[0]->customer_order_id)->first();
                $batchcount = students::where('Batch', '=', $student->Batch)->max('sl') + 1;
                $batch = students::where('id', '=', (int)$data2[0]->customer_order_id)->first();
                $student->UserId = "EXSGHS" . (string)$batch->Batch . (string)$batchcount;
                $student->password = self::generate_password();
                $student->status = 1;
                $student->update();
                //sms
                $url = "http://bulksmsbd.net/api/smsapi";
                $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
                $senderid = "8809617612499";
                $number = $student->phoneNumber;
                $message = "Dear, " . $student->FullName . "\n Membership Registration Confirmed.\nMember ID: " . $student->UserId . "\nUser ID: " . $student['PhoneNumber'] . "\nPassword: " . $student->password . "\nDetails In you email. Thank you.\nEX SGHS";

                $data_sms = [
                    "api_key" => $api_key,
                    "senderid" => $senderid,
                    "number" => $student['PhoneNumber'],
                    "message" => $message,
                    "type" => "text"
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
                //dd($response);
                // $response = Http::get('http://test.com');
                //dd($student->Email);
                if ($student->Email != "") {
                    $data_mail = ['name' => $student->FullName, 'Amount' => $student->Amount, 'UserId' => $student->UserId, 'password' => $student->password, 'number' => $student['PhoneNumber'], 'Amount' => $student['Amount'], 'Donation' => $student['AmountExt']];
                    $user_mail['to'] = $student->Email;
                    Mail::send('mail', ["data1" => $data_mail], function ($message) use ($user_mail) {
                        $message->to($user_mail['to']);
                        $message->subject('EX-SGHS');
                    });
                }
            } else if ($data2[0]->value2 == "Event") {
                $event = Event::whereIsViewOnWeb(true)->findOrFail($data2[0]->value3);
                $student = students::where('UserId', '=', $data2[0]->customer_order_id)->first();

                EventRegistration::create([
                    'event_id' => $event->id,
                    'student_id' => $student->id,
                    'size' => $data2[0]->value1,
                    'remark' => $data2[0]->value4,
                ]);

                EventPayment::create([
                    'event_id' => $event->id,
                    'student_id' => $student->id,
                    'order_id' => $data2[0]->order_id,
                    'amount' => $data2[0]->amount,
                    'payment_status' => 'paid'
                ]);
                request()->session()->forget('student_id');
                $this->send_sms($student, $event);
            } else {
                $donation->payment_status = 1;
                $donation->update();
                //sms
                $url = "https://bulksmsbd.net/api/smsapi";
                $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
                $senderid = "8809617612499";
                $number = $donation->phone;
                $message = "Dear, " . $donation->name . "\nYou have provided জরুরী বন্যা তহবিল BDT. " . $donation->donation_amount . "TK to EX-SGHS. Thank you.\nEX SGHS";

                $data_sms = [
                    "api_key" => $api_key,
                    "senderid" => $senderid,
                    "number" => $number,
                    "message" => $message,
                    "type" => "text"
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


                if ($donation->email != "") {
                    $data_mail = ['name' => $donation->name, 'Amount' => $donation->donation_amount, 'Category' => $donation->category, 'number' => $donation->phone];
                    $user_mail['to'] = $donation->email;
                    Mail::send('mail_for_donation', ["data1" => $data_mail], function ($message) use ($user_mail) {
                        $message->to($user_mail['to']);
                        $message->subject('EX-SGHS');
                    });
                }
            }
            return view('success_page');
        } elseif ($data2[0]->value2 != "Membership") {
            $donation->delete();
            return redirect(route('donation_form'))->with('fail', 'Payment Not Done Yeat! Please register again');
        } else {
            //$student->delete();
            return redirect(route('data_entry'))->with('fail', 'Payment Not Done Yeat! Please register again');
        }
    }


    private function send_sms($student, $event)
    {
        $url = "http://bulksmsbd.net/api/smsapi";
        $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
        $senderid = "8809617612499";
        $message = "Dear, " . $student->FullName . "\nYou are Successfully Registered to " . $event->title . "\n\n-EXSGHS";

        $data_sms = [
            "api_key" => $api_key,
            "senderid" => $senderid,
            "number" => $student->PhoneNumber,
            "message" => $message,
            "type" => "text"
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_sms);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_exec($ch);
        curl_close($ch);
    }

    public function generate_password()
    {
        $length = 5;
        $chars =  'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz' .
            '0123456789';

        $str = '';
        $max = strlen($chars) - 1;

        for ($i = 0; $i < $length; $i++)
            $str .= $chars[random_int(0, $max)];

        return $str;
    }

    public function showList()
    {
        $users = students::where('status', '=', 1)->get();
        $totalAmount = students::where('status', '=', 1)->sum('Amount');
        $totalDonation = students::where('status', '=', 1)->sum('AmountExt');

        $total = (int)$totalAmount + (int)$totalDonation;
        //dd($total);
        //dd($users);
        return view('StudentRegistration.list', compact('users', 'totalAmount', 'totalDonation', 'total'));
    }

    public function showSearchList(Request $request)
    {
        //dd($request);
        $input = $request->all();

        if ($input['Batch'] == 'All') {
            $users = students::where('status', '=', 1)->get();
            $totalAmount = students::where('status', '=', 1)->sum('Amount');
            $totalDonation = students::where('status', '=', 1)->sum('AmountExt');

            $total = (int)$totalAmount + (int)$totalDonation;
            return view('StudentRegistration.list', compact('users', 'totalAmount', 'totalDonation', 'total'));
        }

        $users = students::where('Batch', '=', $input['Batch'])->where('status', '=', 1)->get();
        //dd($users);
        $totalAmount = students::where('Batch', '=', $input['Batch'])->where('status', '=', 1)->sum('Amount');
        $totalDonation = students::where('Batch', '=', $input['Batch'])->where('status', '=', 1)->sum('AmountExt');

        $total = (int)$totalAmount + (int)$totalDonation;

        //dd($users);
        return view('StudentRegistration.list', compact('users', 'totalAmount', 'totalDonation', 'total'));
    }

    //BR Panel
    function br_panel()
    {
        //   $type = 'User';
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        $all_students_for_br = students::all();
        //   $profile_info = students::where('id', $id)->get();
        return view('StudentRegistration.br_panel', compact('all_students_for_br', 'loginginfo'));
    }
    //student info edit by br
    public function student_info_edit_by_br($id)
    {
        $single_student_info = students::findOrFail($id);
        $loggeduserinfo = students::where('id', '=', session('Userlog'))->first();
        return view('BR.edit_student_info', compact('single_student_info', 'loggeduserinfo'));
    }
    //Update student info by BR
    public function student_info_update_by_br(Request $request)
    {
        $request->validate([
            'FilePath' => 'image|max:800'
        ]);
        $single_student = students::findOrFail($request->id);
        // $single_student->Batch = $request->Batch;
        $single_student->shift = $request->shift;
        $single_student->FullName = $request->FullName;
        $single_student->PhoneNumber = $request->PhoneNumber;
        $single_student->Email = $request->Email;
        $single_student->DoB = $request->DoB;
        $single_student->Profession = $request->Profession;
        $single_student->ProfessionDetails = $request->ProfessionDetails;
        $single_student->BloodGroup = $request->BloodGroup;
        $single_student->PresentAddress = $request->PresentAddress;
        $single_student->ParmanentAddress = $request->ParmanentAddress;
        // $single_student->Size = $request->Size;
        if ($request->hasfile('FilePath')) {
            $destinaiton = 'Uploads/' . $single_student->FilePath;
            if (File::exists($destinaiton)) {
                File::delete($destinaiton);
            }
            $file = $request->file('FilePath');
            $extention = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extention;
            $file->move('Uploads/', $filename);
            $single_student->FilePath = $filename;
        }
        $single_student->update();
        return back()->with('success', 'Student info Updated Successfully!');
    }

    //Check user phone and
    function user_check(Request $request)
    {
        //validate request
        $request->validate([
            'PhoneNumber' => 'required',
            'password' => 'required',
        ]);

        $userinfo = students::where('PhoneNumber', '=', $request->PhoneNumber)->first();
        if (!$userinfo) {
            return back()->with('fail', 'We do not recognize you phone number');
        } else {
            if ($request->password == $userinfo->password) {
                $request->session()->put('Userlog', $userinfo->id);
                return redirect(route('user_dashboard'));
            } else {
                return back()->with('fail', 'Incorrect password');
            }
        }
    }

    //user dashboard
    function user_dashboard()
    {
        $loggeduserinfo = students::where('id', '=', session('Userlog'))->first();
        $donation_info = Donation::where('payment_status', '=', 1)->get();
        return view('StudentRegistration.user_dashboard', compact('loggeduserinfo', 'donation_info'));
    }

    //user session destroy
    function user_logout()
    {
        if (session()->has('Userlog')) {
            session()->pull('Userlog');
            return redirect(route('member_login'));
        }
    }

    //Br list show
    function br_list()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        $all_br = students::where('br_status', '=', 1)->where('status', '=', 1)->orderBy('Batch', 'ASC')->get();
        return view('StudentRegistration.br_list', compact('all_br', 'loginginfo'));
    }

    //admin list show
    function admin_list()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        $all_admin = students::where('br_status', '=', 2)->where('status', '=', 1)->orderBy('Batch', 'ASC')->get();
        return view('StudentRegistration.admin_list', compact('all_admin', 'loginginfo'));
    }

    //member list view
    function member_list(Request $request)
    {
        $search = $request['search'] ?? "";
        if ($search != "") {
            $all_member = students::where('Batch', 'LIKE', "%$search%")->orwhere('BloodGroup', 'LIKE', "%$search%")->get();
        } else {
            $all_member = students::orderBy('Batch', 'ASC')->get();
        }
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        $total_registration = students::where('status', '=', 1)->count();

        return view('StudentRegistration.member_list', compact('all_member', 'loginginfo', 'search', 'total_registration'));
    }

    //Batchmates view
    function batchmates()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        $all_batchmates = students::all();
        return view('StudentRegistration.batchmates', compact('all_batchmates', 'loginginfo'));
    }

    //public br list
    function public_br()
    {
        $all_public_br = students::where('br_status', '=', 1)->where('status', '=', 1)->orderBy('Batch', 'ASC')->get();
        return view('public_br_list', compact('all_public_br'));
    }

    //registration copy view
    function registration_copy()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        return view('StudentRegistration.registration_copy', compact('loginginfo'));
    }



    //public admin&Moderator list
    function public_admin()
    {
        $all_public_admin = students::where('br_status', '=', 2)->where('status', '=', 1)->orderBy('Batch', 'ASC')->get();
        return view('public_admin_list', compact('all_public_admin'));
    }

    //****
    //Donation form view
    public function donation_form()
    {
        return view('StudentRegistration.sghs_donation');
    }
    //Donation form submit

    //SGHS Donation
    function sghs_donation()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        return view('StudentRegistration.donation_form_profile', compact('loginginfo'));
    }
}
