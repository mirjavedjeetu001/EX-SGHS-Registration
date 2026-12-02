<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\students;
use App\Models\User;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventPayment;
use App\Models\EventRegistration;
use App\Models\EventField;
use App\Models\EventFieldValue;
use App\Models\Setting;
use App\Models\PaymentLog;
use App\Models\PaymentGatewayIntent;
use App\Services\MetaSoftPaymentFlow;
use App\Services\MetasoftPayService;
use App\Services\PaymentGatewaySelector;
use App\Services\ShurjoPayRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use App\Helpers\ImageCompressor;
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
        // If user is already logged in, redirect to dashboard
        if (session()->has('Userlog')) {
            return redirect()->route('user_dashboard')->with('info', 'You are already a registered member.');
        }
        
        // Check if registration is enabled
        $registrationEnabled = Setting::get('registration_enabled', true);
        if (!$registrationEnabled) {
            return redirect()->route('home')->with('fail', 'Membership registration is currently closed. Please check back later.');
        }

        // Get dynamic settings for the form
        $siteSettings = [
            'registration_amount' => Setting::get('registration_amount', 100),
            'registration_product' => Setting::get('registration_product', 'ID Card'),
        ];

        return view('StudentRegistration.data_entry', compact('siteSettings'));
    }

    public function data_submit(Request $request)
    {
        $selectedGateway = app(PaymentGatewaySelector::class)->current();
        if ($selectedGateway === null) {
            return redirect()->route('data_entry')->with('fail', 'Online registration payment is temporarily unavailable. Please contact the administrator.');
        }

        // Delete any incomplete registration (status=0) with the same phone number
        // This allows users to retry if their previous payment failed
        $existingIncomplete = students::where('PhoneNumber', $request->PhoneNumber)
            ->where('status', 0)
            ->first();
        if ($existingIncomplete) {
            // Delete old photo if exists
            if ($existingIncomplete->FilePath) {
                $oldPhoto = 'Uploads/' . $existingIncomplete->FilePath;
                if (File::exists($oldPhoto)) {
                    File::delete($oldPhoto);
                }
            }
            $existingIncomplete->delete();
        }

        // Check if phone number already exists with completed registration (status=1)
        $existingCompleted = students::where('PhoneNumber', $request->PhoneNumber)
            ->where('status', 1)
            ->first();
        if ($existingCompleted) {
            return redirect()->back()->withInput()->with('fail', 'This phone number is already registered with a completed membership!');
        }

        $request->validate([
            'FilePath' => 'max:800',
            'PhoneNumber' => 'required|min:11',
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
            ImageCompressor::compressAndMove($file, 'Uploads/', $filename);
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
        if ($selectedGateway === 'metasoft') {
            try {
                $orderId = 'EXSGHS-MEMBER-'.$students->id.'-'.bin2hex(random_bytes(8));
                $returnUrl = app(MetasoftPayService::class)->returnUrl('metasoft.membership.return', ['order_id' => $orderId]);
                $checkout = app(MetasoftPayService::class)->createCheckout([
                    'order_id' => $orderId,
                    'amount' => (float) $total_amount,
                    'currency' => 'BDT',
                    'gateway' => Setting::get('metasoft_gateway', 'shurjopay'),
                    'customer' => [
                        'name' => $FullName,
                        'email' => $Email,
                        'phone' => $PhoneNumber,
                    ],
                    'description' => 'EX-SGHS membership registration',
                    'return_url' => $returnUrl,
                ]);

                return redirect()->away($checkout['checkout_url']);
            } catch (\Throwable $exception) {
                \Log::error('MetaSoft membership checkout failed', [
                    'student_id' => $students->id,
                    'error' => $exception->getMessage(),
                ]);
                return redirect()->route('payment_error_page', [
                    'error_title' => 'Payment gateway unavailable',
                    'error_message' => $exception->getMessage(),
                ]);
            }
        }

        try {
            $checkout = app(ShurjoPayRegistrationService::class)->createCheckout($info);
            return redirect()->away($checkout['checkout_url']);
        } catch (\Throwable $exception) {
            \Log::error('ShurjoPay membership checkout failed', [
                'student_id' => $students->id,
                'error' => $exception->getMessage(),
            ]);
            return redirect()->route('payment_error_page', [
                'error_title' => 'ShurjoPay checkout failed',
                'error_message' => 'We could not start your payment. Check the ShurjoPay username, password, and merchant prefix in Admin Settings, then retry.',
            ]);
        }
    }

    /** Verify the MetaSoft Pay return directly with the payment API before activating a member. */
    public function metasoftMembershipReturn(Request $request, MetasoftPayService $metasoftPay)
    {
        $orderId = (string) $request->query('order_id', '');
        $intent = PaymentGatewayIntent::where('order_id', $orderId)->first();
        if ($intent) {
            return $this->metasoftIntentReturn($intent, $metasoftPay, $request);
        }

        if (! preg_match('/^EXSGHS-MEMBER-(\d+)-[a-f0-9]{16}$/', $orderId, $matches)) {
            return redirect()->route('data_entry')->with('fail', 'Payment reference is invalid. Please contact the administrator.');
        }

        try {
            $payment = $metasoftPay->getPayment($orderId);
        } catch (\Throwable $exception) {
            \Log::warning('MetaSoft membership payment verification failed', ['order_id' => $orderId, 'error' => $exception->getMessage()]);
            return redirect()->route('payment_error_page', [
                'error_title' => 'Payment verification pending',
                'error_message' => 'We could not verify your payment yet. Please wait a moment and contact the administrator if the issue continues.',
            ]);
        }

        $student = students::find((int) $matches[1]);
        $paid = strtolower((string) ($payment['status'] ?? '')) === 'paid';
        $amountMatches = $student && abs((float) ($payment['amount'] ?? 0) - (float) $student->Amount) < 0.01;
        if (($payment['order_id'] ?? null) !== $orderId || ! $paid || ! $amountMatches) {
            if ($student && $student->status == 0) {
                return redirect()->route('data_entry')->with('fail', 'Payment is not confirmed yet. If money was deducted, contact the administrator with reference '.$orderId.'.');
            }
            return redirect()->route('data_entry')->with('fail', 'Payment could not be matched to this registration. Please contact the administrator.');
        }

        if ((int) $student->status !== 1) {
            $serial = (int) ($student->sl ?: (students::where('Batch', $student->Batch)->max('sl') + 1));
            $student->UserId = 'EXSGHS'.$student->Batch.$serial;
            $student->password = self::generate_password();
            $student->status = 1;
            $student->save();

            try {
                PaymentLog::updateOrCreate(['order_id' => $orderId], [
                    'student_id' => $student->id,
                    'full_name' => $student->FullName,
                    'phone_number' => $student->PhoneNumber,
                    'email' => $student->Email,
                    'batch' => $student->Batch,
                    'amount' => $payment['amount'],
                    'transaction_id' => $payment['provider_transaction_id'] ?? $payment['payment_id'] ?? null,
                    'gateway_response' => $payment,
                    'payment_status' => 'success',
                    'payment_method' => $payment['payment_method'] ?? 'MetaSoft Pay',
                    'payment_type' => 'membership',
                    'ip_address' => $request->ip(),
                    'registration_created' => true,
                ]);
            } catch (\Throwable $exception) {
                \Log::warning('MetaSoft membership payment log failed', ['order_id' => $orderId, 'error' => $exception->getMessage()]);
            }

            $message = "Dear, {$student->FullName}\nMembership Registration Confirmed.\nMember ID: {$student->UserId}\nUser ID: {$student->PhoneNumber}\nPassword: {$student->password}\nEX SGHS";
            $this->dispatch_sms($student->PhoneNumber, $message);
            if ($student->Email) {
                try {
                    $mailData = ['name' => $student->FullName, 'Amount' => $student->Amount, 'UserId' => $student->UserId, 'password' => $student->password, 'number' => $student->PhoneNumber, 'Donation' => $student->AmountExt];
                    Mail::send('mail', ['data1' => $mailData], function ($message) use ($student) {
                        $message->to($student->Email)->subject('EX-SGHS');
                    });
                } catch (\Throwable $exception) {
                    \Log::warning('MetaSoft membership confirmation email failed', ['student_id' => $student->id, 'error' => $exception->getMessage()]);
                }
            }
        }

        return view('success_page', ['type' => 'registration', 'student' => $student]);
    }

    private function metasoftIntentReturn(PaymentGatewayIntent $intent, MetasoftPayService $metasoftPay, Request $request)
    {
        try {
            $payment = $metasoftPay->getPayment($intent->order_id);
            $paid = strtolower((string) ($payment['status'] ?? '')) === 'paid';
            $matchesOrder = ($payment['order_id'] ?? null) === $intent->order_id;
            $matchesAmount = abs((float) ($payment['amount'] ?? 0) - (float) $intent->amount) < 0.01;

            if (!$paid || !$matchesOrder || !$matchesAmount) {
                $remoteStatus = strtolower((string) ($payment['status'] ?? 'pending'));
                if (in_array($remoteStatus, ['failed', 'cancelled', 'expired'], true)) {
                    $intent->update(['status' => 'failed']);
                }

                return redirect()->route('payment_error_page', [
                    'error_title' => 'Payment not confirmed',
                    'error_message' => 'MetaSoft Pay has not confirmed this payment. If money was deducted, contact the administrator with order ID '.$intent->order_id.'.',
                ]);
            }

            if ($intent->status === 'paid') {
                return redirect()->route('home')->with('success', 'Payment was already confirmed.');
            }

            $context = $intent->context ?? [];
            $result = match ($intent->payment_type) {
                'donation' => $this->completeMetaSoftDonation($intent, $context, $payment, $request),
                'event' => $this->completeMetaSoftEvent($intent, $context, $payment),
                'idcard_reapply' => $this->completeMetaSoftIdCardReapply($intent, $context),
                default => throw new \RuntimeException('Unknown MetaSoft payment type.'),
            };

            $intent->update([
                'status' => 'paid',
                'transaction_id' => $payment['provider_transaction_id'] ?? $payment['payment_id'] ?? null,
                'payment_method' => $payment['payment_method'] ?? 'MetaSoft Pay',
            ]);

            return $result;
        } catch (\Throwable $exception) {
            \Log::warning('MetaSoft payment return failed', ['order_id' => $intent->order_id, 'type' => $intent->payment_type, 'error' => $exception->getMessage()]);

            return redirect()->route('payment_error_page', [
                'error_title' => 'Payment verification pending',
                'error_message' => 'We could not finish verifying this payment. Contact the administrator with order ID '.$intent->order_id.'.',
            ]);
        }
    }

    private function completeMetaSoftDonation(PaymentGatewayIntent $intent, array $context, array $payment, Request $request)
    {
        $donation = Donation::findOrFail((int) ($context['donation_id'] ?? 0));
        if ((float) $donation->donation_amount !== (float) $intent->amount) {
            throw new \RuntimeException('Donation amount does not match the payment intent.');
        }

        $donation->update(['payment_status' => 1]);
        PaymentLog::updateOrCreate(['order_id' => $intent->order_id], [
            'full_name' => $donation->name,
            'phone_number' => $donation->phone,
            'email' => $donation->email,
            'amount' => $intent->amount,
            'transaction_id' => $payment['provider_transaction_id'] ?? $payment['payment_id'] ?? null,
            'gateway_response' => $payment,
            'payment_status' => 'success',
            'payment_method' => $payment['payment_method'] ?? 'MetaSoft Pay',
            'payment_type' => 'donation',
            'ip_address' => $request->ip(),
            'registration_created' => true,
        ]);

        $message = 'Dear '.$donation->name.', your '.$donation->category.' of BDT '.$donation->donation_amount.' has been received. Thank you for supporting EX-SGHS!';
        $this->dispatch_sms($donation->phone, $message);
        if ($donation->email) {
            try {
                Mail::send('mail_for_donation', ['data1' => [
                    'name' => $donation->name,
                    'Amount' => $donation->donation_amount,
                    'Category' => $donation->category,
                    'number' => $donation->phone,
                ]], function ($mail) use ($donation) {
                    $mail->to($donation->email)->subject('EX-SGHS');
                });
            } catch (\Throwable $exception) {
                \Log::warning('MetaSoft donation email failed', ['donation_id' => $donation->id, 'error' => $exception->getMessage()]);
            }
        }

        return view('success_page', ['type' => 'donation', 'donation' => $donation]);
    }

    private function completeMetaSoftIdCardReapply(PaymentGatewayIntent $intent, array $context)
    {
        $application = \App\Models\IdCardApplication::findOrFail((int) ($context['application_id'] ?? 0));
        if ((float) $application->amount !== (float) $intent->amount) {
            throw new \RuntimeException('ID card reapply amount does not match the payment intent.');
        }

        $application->update(['payment_status' => 'paid', 'order_id' => $intent->order_id]);
        $this->dispatch_sms($application->phone, 'Dear '.$application->name.', your ID card reapply request has been submitted successfully. Your new ID card will be generated soon. -EXSGHS');

        $student = students::find($application->student_id);
        if ($student && $student->Email) {
            try {
                Mail::send('mail_idcard_reapply', ['data1' => [
                    'name' => $student->FullName,
                    'user_id' => $student->UserId,
                    'amount' => $intent->amount,
                    'order_id' => $intent->order_id,
                ]], function ($mail) use ($student) {
                    $mail->to($student->Email)->subject('ID Card Reapply - EX-SGHS');
                });
            } catch (\Throwable $exception) {
                \Log::warning('MetaSoft ID card reapply email failed', ['application_id' => $application->id, 'error' => $exception->getMessage()]);
            }
        }

        return redirect()->route('idcard.reapply.success')->with('application_id', $application->id);
    }

    private function completeMetaSoftEvent(PaymentGatewayIntent $intent, array $context, array $payment)
    {
        $event = Event::findOrFail((int) ($context['event_id'] ?? 0));
        $mode = (string) ($context['mode'] ?? 'single');

        if ($mode === 'bulk') {
            $registeredBy = (int) ($context['registered_by'] ?? 0);
            $successCount = 0;
            foreach (($context['members'] ?? []) as $memberData) {
                $student = students::find((int) ($memberData['id'] ?? 0));
                if (!$student || EventRegistration::where('event_id', $event->id)->where('student_id', $student->id)->exists()) {
                    continue;
                }

                $guestCount = (int) ($memberData['guest_count'] ?? 0);
                $registration = EventRegistration::create([
                    'event_id' => $event->id,
                    'student_id' => $student->id,
                    'guest_count' => $guestCount,
                    'total_amount' => (float) $event->registration_fee + ($guestCount * (float) ($event->guest_fee ?? 0)),
                    'payment_status' => 'paid',
                    'created_by' => $registeredBy,
                ]);
                $successCount++;
                $this->send_sms($student, $event, $registration);
            }

            EventPayment::firstOrCreate(['order_id' => $intent->order_id], [
                'event_id' => $event->id,
                'student_id' => $registeredBy,
                'amount' => $intent->amount,
                'payment_status' => 'paid',
            ]);

            return view('success_page', [
                'type' => 'bulk_paid',
                'event_title' => $event->title,
                'success_count' => $successCount,
                'total_amount' => $intent->amount,
                'registered_by' => students::find($registeredBy)?->FullName ?? 'Member',
                'event' => $event,
            ]);
        }

        $student = students::findOrFail((int) ($context['student_id'] ?? 0));
        $existingRegistrationId = (int) ($context['existing_registration_id'] ?? 0);
        $registration = $existingRegistrationId
            ? EventRegistration::where('event_id', $event->id)->findOrFail($existingRegistrationId)
            : EventRegistration::where('event_id', $event->id)->where('student_id', $student->id)->first();
        $isUpdate = (bool) $registration;

        if ($registration) {
            $oldGuests = (int) $registration->guest_count;
            $newGuests = (int) ($context['guest_count'] ?? $oldGuests);
            $registration->update([
                'guest_count' => max($oldGuests, $newGuests),
                'donation_amount' => max((float) $registration->donation_amount, (float) ($context['donation_amount'] ?? 0)),
                'total_amount' => (float) $registration->total_amount + (float) $intent->amount,
                'payment_status' => 'paid',
                'remark' => $context['remark'] ?? $registration->remark,
            ]);
            $addedGuests = max(0, $newGuests - $oldGuests);
            if ($addedGuests > 0) {
                $this->send_guest_update_sms($student, $event, $registration, $addedGuests);
            } else {
                $this->send_sms($student, $event, $registration);
            }
        } else {
            $registration = EventRegistration::create([
                'event_id' => $event->id,
                'student_id' => $student->id,
                'remark' => $context['remark'] ?? null,
                'guest_count' => (int) ($context['guest_count'] ?? 0),
                'donation_amount' => (float) ($context['donation_amount'] ?? 0),
                'total_amount' => (float) $intent->amount,
                'payment_status' => 'paid',
            ]);

            foreach (($context['custom_fields'] ?? []) as $fieldId => $value) {
                if ($value !== null && $value !== '') {
                    EventFieldValue::create([
                        'event_registration_id' => $registration->id,
                        'event_field_id' => $fieldId,
                        'value' => is_array($value) ? implode(', ', $value) : $value,
                    ]);
                }
            }
            $this->send_sms($student, $event, $registration);
        }

        EventPayment::firstOrCreate(['order_id' => $intent->order_id], [
            'event_id' => $event->id,
            'student_id' => $student->id,
            'amount' => $intent->amount,
            'payment_status' => 'paid',
        ]);

        return view('success_page', [
            'type' => $isUpdate ? 'updated' : 'paid',
            'event_title' => $event->title,
            'registration' => $registration,
            'student' => $student,
            'event' => $event,
            'additional_amount' => $intent->amount,
        ]);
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
                ImageCompressor::compressAndMove($file, 'Uploads/', $fileName);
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
            // Only update FilePath if a new file was uploaded
            if ($fileName !== "") {
                $fd->FilePath = $fileName;
            }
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
        $gateway = app(PaymentGatewaySelector::class)->current();
        if ($gateway === null) {
            return redirect()->route('donation_form')->with('fail', 'Online donations are temporarily unavailable. Please contact the administrator.');
        }

        $request->validate([
            'Batch' => 'required',
            'FullName' => 'required',
            'PhoneNumber' => 'required|digits:11',
            'Email' => 'required|email',
            // 'PresentAddress' => 'required',
            'Category' => 'required',
            'Purpose' => 'required',
            'Amount' => 'required|numeric|min:10',
        ], [
            'Amount.min' => 'Minimum donation amount is ৳10 (shurjoPay requirement)',
            'Purpose.required' => 'Please enter the purpose of your donation/sponsorship',
        ]);
        
        // Additional check for minimum payment (shurjoPay requires min 10 BDT)
        if ($request->Amount < 10) {
            return redirect()->route('payment_error_page', [
                'error_title' => 'Minimum Amount Required',
                'error_message' => 'shurjoPay requires a minimum payment of ৳10. Please enter an amount of ৳10 or more.',
                'min_amount' => 10,
                'entered_amount' => $request->Amount,
            ]);
        }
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
        $donation->purpose = $request->Purpose;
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
            'value2' => 'Donation',
        );
        if ($gateway === 'metasoft') {
            try {
                return app(MetaSoftPaymentFlow::class)->start(
                    'donation',
                    (float) $total_donation,
                    ['name' => $FullName, 'email' => $Email, 'phone' => $PhoneNumber],
                    ['donation_id' => $donation->id],
                    'EX-SGHS donation',
                    'metasoft.membership.return'
                );
            } catch (\Throwable $exception) {
                \Log::error('MetaSoft donation checkout failed', ['donation_id' => $donation->id, 'error' => $exception->getMessage()]);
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
            \Log::error('ShurjoPay donation checkout failed', ['donation_id' => $donation->id, 'error' => $exception->getMessage()]);
            return redirect()->route('payment_error_page', [
                'error_title' => 'Payment gateway unavailable',
                'error_message' => $exception->getMessage(),
            ]);
        }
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
        $data = app(ShurjoPayRegistrationService::class)->verify((string) $or_id);
        $data2 = json_decode($data);
        
        // Log the payment attempt immediately (before any processing)
        $paymentType = $data2[0]->value2 ?? 'unknown';
        $eventId = $data2[0]->value3 ?? null;
        $logData = [
            'order_id' => $data2[0]->order_id ?? null,
            'transaction_id' => $data2[0]->id ?? null,
            'phone_number' => $phone,
            'amount' => $data2[0]->amount ?? null,
            'gateway_response' => $data,
            'payment_status' => $data2[0]->sp_massage == "Success" ? 'success' : 'failed',
            'payment_method' => $data2[0]->method ?? null,
            'sp_code' => $data2[0]->sp_code ?? null,
            'sp_message' => $data2[0]->sp_massage ?? null,
            'bank_status' => $data2[0]->bank_status ?? null,
            'card_type' => $data2[0]->card_type ?? null,
            'payment_type' => strtolower($paymentType == 'Membership' ? 'membership' : ($paymentType == 'Event' ? 'event' : 'donation')),
            'ip_address' => $request->ip(),
            'event_id' => $eventId,
            'registration_created' => false,
        ];
        
        // Get student/customer info based on payment type
        if ($paymentType == 'Membership') {
            $tempStudent = students::where('id', '=', (int)$data2[0]->customer_order_id)->first();
            if ($tempStudent) {
                $logData['student_id'] = $tempStudent->id;
                $logData['full_name'] = $tempStudent->FullName;
                $logData['phone_number'] = $tempStudent->PhoneNumber;
                $logData['email'] = $tempStudent->Email;
                $logData['batch'] = $tempStudent->Batch;
            }
        } elseif ($paymentType == 'Event') {
            // Handle bulk order IDs (format: BULK-{UserId}-{timestamp})
            $eventCustomerId = $data2[0]->customer_order_id;
            if (str_starts_with($eventCustomerId, 'BULK-')) {
                $withoutBulk = substr($eventCustomerId, 5);
                $lastDash = strrpos($withoutBulk, '-');
                $eventCustomerId = $lastDash !== false ? substr($withoutBulk, 0, $lastDash) : $withoutBulk;
            }
            $tempStudent = students::where('UserId', '=', $eventCustomerId)->first();
            if ($tempStudent) {
                $logData['student_id'] = $tempStudent->id;
                $logData['full_name'] = $tempStudent->FullName;
                $logData['phone_number'] = $tempStudent->PhoneNumber;
                $logData['email'] = $tempStudent->Email;
                $logData['batch'] = $tempStudent->Batch;
            }
        } else {
            // Donation
            $tempDonation = Donation::where('id', '=', (int)$data2[0]->customer_order_id)->first();
            if ($tempDonation) {
                $logData['full_name'] = $tempDonation->name;
                $logData['phone_number'] = $tempDonation->phone;
                $logData['email'] = $tempDonation->email;
            }
        }
        
        // Create or update payment log entry (prevent duplicates)
        try {
            $existingLog = PaymentLog::where('order_id', $logData['order_id'])->first();
            if ($existingLog) {
                // Update existing log with latest status
                $existingLog->update($logData);
            } else {
                PaymentLog::create($logData);
            }
        } catch (\Exception $e) {
            \Log::warning('PaymentLog failed: ' . $e->getMessage());
        }
        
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
                try {
                    $event = Event::findOrFail($data2[0]->value3);

                    // Handle bulk event registration (value1 = 'bulk', order_id = BULK-{UserId}-{timestamp})
                    if (($data2[0]->value1 ?? '') === 'bulk') {
                        $bulkOrderId = $data2[0]->customer_order_id;
                        $withoutBulk = substr($bulkOrderId, 5); // Remove 'BULK-'
                        $lastDash = strrpos($withoutBulk, '-');
                        $registrarUserId = $lastDash !== false ? substr($withoutBulk, 0, $lastDash) : $withoutBulk;
                        $bulkRegistrar = students::where('UserId', $registrarUserId)->first();

                        // Update payment log with registrar info
                        if ($bulkRegistrar) {
                            PaymentLog::where('order_id', $data2[0]->order_id)->update([
                                'student_id' => $bulkRegistrar->id,
                                'full_name' => $bulkRegistrar->FullName,
                                'phone_number' => $bulkRegistrar->PhoneNumber,
                                'email' => $bulkRegistrar->Email,
                                'batch' => $bulkRegistrar->Batch,
                            ]);
                        }

                        // Process bulk registrations from session
                        $publicController = app(\App\Http\Controllers\PublicController::class);
                        $bulkResult = $publicController->processBulkPayment($event, $data2, $bulkRegistrar);

                        if ($bulkResult && $bulkResult['success_count'] > 0) {
                            PaymentLog::where('order_id', $data2[0]->order_id)->update(['registration_created' => true]);
                        } else {
                            PaymentLog::where('order_id', $data2[0]->order_id)->update([
                                'error_message' => 'Bulk session expired. Payment \u09F3' . $data2[0]->amount . ' received. Use Admin > Payment Logs > Quick Add for manual registration.',
                            ]);
                        }

                        request()->session()->forget('bulk_registration');
                        return view('success_page', [
                            'type' => 'bulk_paid',
                            'event_title' => $event->title,
                            'success_count' => $bulkResult['success_count'] ?? 0,
                            'event' => $event,
                            'registered_by' => $bulkRegistrar ? $bulkRegistrar->FullName : 'Unknown',
                        ]);
                    }

                    $student = students::where('UserId', '=', $data2[0]->customer_order_id)->first();
                    
                    if (!$student) {
                        \Log::error('Event Payment: Student not found', [
                            'user_id' => $data2[0]->customer_order_id,
                            'order_id' => $data2[0]->order_id,
                            'amount' => $data2[0]->amount
                        ]);
                        // Update payment log with error
                        PaymentLog::where('order_id', $data2[0]->order_id)
                            ->update(['error_message' => 'Student not found: ' . $data2[0]->customer_order_id]);
                        return view('success_page', [
                            'type' => 'error',
                            'message' => 'Payment received but student not found. Please contact admin with order ID: ' . $data2[0]->order_id,
                        ]);
                    }

                    // Get guest count and donation from session
                    $isUpdate = ($data2[0]->value1 ?? '') === 'update' || session('is_update_registration');
                    $paymentAmount = floatval($data2[0]->amount);

                    if ($isUpdate) {
                        $guestCount = intval(session('new_guest_count', session('guest_count', 0)));
                        $donationAmount = floatval(session('new_donation_amount', session('donation_amount', 0)));
                    } else {
                        // For new registrations, calculate guest count from payment amount
                        // to avoid stale session data issues
                        $regFee = floatval($event->registration_fee ?? 0);
                        $guestFee = floatval($event->guest_fee ?? $regFee);
                        $sessionGuests = intval(session('guest_count', 0));
                        $donationAmount = floatval(session('donation_amount', 0));
                        
                        // Always recalculate guest count from payment amount to prevent stale session issues
                        if ($guestFee > 0) {
                            $expectedAmount = $regFee + ($sessionGuests * $guestFee) + $donationAmount;
                            if (abs($expectedAmount - $paymentAmount) < 1) {
                                $guestCount = $sessionGuests;
                            } else {
                                // Recalculate from payment amount
                                $remainingAmount = $paymentAmount - $regFee - $donationAmount;
                                $guestCount = max(0, intval(round($remainingAmount / $guestFee)));
                            }
                        } else {
                            $guestCount = $sessionGuests;
                        }
                    }

                    // Check for existing registration
                    $existingReg = EventRegistration::where('event_id', $event->id)
                        ->where('student_id', $student->id)
                        ->first();
                    
                    if ($existingReg) {
                        // Calculate new total: add payment to existing total for updates
                        $newTotalAmount = $isUpdate ? ($existingReg->total_amount + $paymentAmount) : $paymentAmount;
                        $oldGuestCount = $existingReg->guest_count;
                        $newGuestCount = $guestCount ?: $existingReg->guest_count;

                        // Update existing registration with payment
                        $existingReg->update([
                            'payment_status' => 'paid',
                            'total_amount' => $newTotalAmount,
                            'guest_count' => $newGuestCount,
                            'donation_amount' => $donationAmount ?: $existingReg->donation_amount,
                            'remark' => $data2[0]->value4 ?: $existingReg->remark,
                        ]);
                        $registration = $existingReg;
                    } else {
                        $registration = EventRegistration::create([
                            'event_id' => $event->id,
                            'student_id' => $student->id,
                            'size' => $data2[0]->value1,
                            'remark' => $data2[0]->value4,
                            'payment_status' => 'paid',
                            'total_amount' => $paymentAmount,
                            'guest_count' => $guestCount,
                            'donation_amount' => $donationAmount,
                        ]);
                    }

                    EventPayment::create([
                        'event_id' => $event->id,
                        'student_id' => $student->id,
                        'order_id' => $data2[0]->order_id,
                        'amount' => $data2[0]->amount,
                        'payment_status' => 'paid'
                    ]);
                    
                    // Mark payment log as registration created
                    PaymentLog::where('order_id', $data2[0]->order_id)
                        ->update(['registration_created' => true]);
                    
                    // Also mark any 'initiated' pre-checkout log for this student+event as completed
                    $customerOrderId = $data2[0]->customer_order_id ?? null;
                    if ($customerOrderId) {
                        PaymentLog::where('order_id', 'like', 'INITIATED-' . $customerOrderId . '-%')
                            ->where('event_id', $event->id)
                            ->where('payment_status', 'initiated')
                            ->update(['payment_status' => 'completed', 'registration_created' => true]);
                    }
                    
                    request()->session()->forget(['student_id', 'guest_count', 'donation_amount', 'new_guest_count', 'new_donation_amount', 'is_update_registration', 'existing_registration_id']);

                    // Send appropriate SMS
                    if ($isUpdate && isset($oldGuestCount) && $newGuestCount > $oldGuestCount) {
                        $addedGuests = $newGuestCount - $oldGuestCount;
                        $this->send_guest_update_sms($student, $event, $registration, $addedGuests);
                    } else {
                        $this->send_sms($student, $event, $registration);
                    }
                    
                    // Send email with token and invoice
                    $this->send_event_email($student, $event, $registration);
                    
                    // Return success page for event registration
                    return view('success_page', [
                        'type' => 'paid',
                        'event_title' => $event->title,
                        'registration' => $registration,
                        'student' => $student,
                        'event' => $event,
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Event Registration Error', [
                        'error' => $e->getMessage(),
                        'order_id' => $data2[0]->order_id ?? null,
                        'user_id' => $data2[0]->customer_order_id ?? null,
                        'event_id' => $data2[0]->value3 ?? null,
                    ]);
                    // Update payment log with error
                    PaymentLog::where('order_id', $data2[0]->order_id ?? '')
                        ->update(['error_message' => $e->getMessage()]);
                    return view('success_page', [
                        'type' => 'error',
                        'message' => 'Payment received but registration failed. Please contact admin with order ID: ' . ($data2[0]->order_id ?? 'N/A'),
                    ]);
                }
            } else if ($data2[0]->value2 == "IDCardReapply") {
                // Handle ID Card Reapply Payment
                try {
                    $applicationId = $data2[0]->value3;
                    $application = \App\Models\IdCardApplication::find($applicationId);
                    
                    if (!$application) {
                        \Log::error('ID Card Reapply: Application not found', [
                            'application_id' => $applicationId,
                            'order_id' => $data2[0]->order_id,
                        ]);
                        return view('success_page', [
                            'type' => 'error',
                            'message' => 'Application not found. Please contact admin with order ID: ' . $data2[0]->order_id,
                        ]);
                    }
                    
                    // Update application status
                    $application->update([
                        'payment_status' => 'paid',
                        'order_id' => $data2[0]->order_id,
                    ]);
                    
                    // Get student and auto-mark ID card for regeneration
                    $student = students::find($application->student_id);
                    if ($student && $student->idcard_generated_at) {
                        // Mark ID card as incomplete so it will be regenerated
                        $student->update(['idcard_generated_at' => null]);
                    }
                    
                    // Send SMS notification
                    $url = "http://bulksmsbd.net/api/smsapi";
                    $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
                    $senderid = "8809617612499";
                    $message = "Dear " . $application->name . ",\nYour ID Card reapply payment of BDT 100 is successful. Your new ID card will be generated soon.\n\n-EXSGHS";
                    
                    $data_sms = [
                        "api_key" => $api_key,
                        "senderid" => $senderid,
                        "number" => $application->phone,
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
                    
                    // Send email notification
                    if ($student && $student->Email) {
                        try {
                            $data_mail = [
                                'name' => $student->FullName,
                                'user_id' => $student->UserId,
                                'amount' => 100,
                                'order_id' => $data2[0]->order_id,
                            ];
                            Mail::send('mail_idcard_reapply', ["data1" => $data_mail], function ($message) use ($student) {
                                $message->to($student->Email);
                                $message->subject('ID Card Reapply - EX-SGHS');
                            });
                        } catch (\Exception $e) {
                            \Log::warning('ID Card Reapply Email failed: ' . $e->getMessage());
                        }
                    }
                    
                    return view('success_page', [
                        'type' => 'idcard_reapply',
                        'application' => $application,
                        'student' => $student,
                    ]);
                } catch (\Exception $e) {
                    \Log::error('ID Card Reapply Payment Error', [
                        'error' => $e->getMessage(),
                        'order_id' => $data2[0]->order_id ?? null,
                    ]);
                    return view('success_page', [
                        'type' => 'error',
                        'message' => 'Payment received but processing failed. Please contact admin with order ID: ' . ($data2[0]->order_id ?? 'N/A'),
                    ]);
                }
            } else {
                $donation->payment_status = 1;
                $donation->update();
                //sms
                $url = "https://bulksmsbd.net/api/smsapi";
                $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
                $senderid = "8809617612499";
                $number = $donation->phone;
                
                // Use actual category from donation
                $categoryText = $donation->category ?? 'Donation';
                $message = "Dear " . $donation->name . ",\nYour {$categoryText} of BDT " . $donation->donation_amount . " has been received. Thank you for supporting EX-SGHS!\n-EX SGHS";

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
            return view('success_page', ['type' => 'donation', 'donation' => $donation]);
        } elseif ($data2[0]->value2 != "Membership") {
            $donation->delete();
            return redirect(route('donation_form'))->with('fail', 'Payment Not Done Yeat! Please register again');
        } else {
            // Delete incomplete membership registration on payment failure
            $student = students::where('id', '=', (int)$data2[0]->customer_order_id)->first();
            if ($student && $student->status == 0) {
                // Delete photo if exists
                if ($student->FilePath) {
                    $photoPath = 'Uploads/' . $student->FilePath;
                    if (File::exists($photoPath)) {
                        File::delete($photoPath);
                    }
                }
                $student->delete();
            }
            return redirect(route('data_entry'))->with('fail', 'Payment Not Done Yeat! Please register again');
        }
    }


    private function send_sms($student, $event, $registration = null)
    {
        $url = "http://bulksmsbd.net/api/smsapi";
        $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
        $senderid = "8809617612499";
        
        // Build message with token if registration available
        if ($registration && $registration->token) {
            $message = "Success! " . $event->title . "\nToken: " . $registration->token . "\n-EXSGHS";
        } else {
            $message = "Dear, " . $student->FullName . "\nYou are Successfully Registered to " . $event->title . "\n\n-EXSGHS";
        }

        $this->dispatch_sms($student->PhoneNumber, $message);
    }

    private function send_guest_update_sms($student, $event, $registration, $addedGuests)
    {
        $guestWord = $addedGuests == 1 ? 'guest has' : 'guests have';
        $message = "Update! " . $addedGuests . " " . $guestWord . " been added to your registration for " . $event->title . ".";
        $message .= "\nTotal Guests: " . $registration->guest_count;
        $message .= "\nTotal Amount: BDT " . number_format($registration->total_amount, 0);
        if ($registration->token) {
            $message .= "\nToken: " . $registration->token;
        }
        $message .= "\n-EXSGHS";

        $this->dispatch_sms($student->PhoneNumber, $message);
    }

    private function dispatch_sms($phone, $message)
    {
        $url = "http://bulksmsbd.net/api/smsapi";
        $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
        $senderid = "8809617612499";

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
        curl_exec($ch);
        curl_close($ch);
    }

    /**
     * Send event registration email with token and invoice
     */
    private function send_event_email($student, $event, $registration)
    {
        if (empty($student->Email)) {
            return false;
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

            $user_mail = $student->Email;
            Mail::send('mail_for_event', ["data1" => $data_mail], function ($message) use ($user_mail, $event) {
                $message->to($user_mail);
                $message->subject('EX-SGHS: ' . $event->title . ' - Registration Confirmed');
            });

            // Mark email as sent
            $registration->email_sent_at = now();
            $registration->save();

            return true;
        } catch (\Exception $e) {
            \Log::error('Event email failed: ' . $e->getMessage());
            return false;
        }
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
        $users = students::where('status', '=', 1)->paginate(50);
        $stats = students::where('status', 1)->selectRaw('SUM(Amount) as totalAmount, SUM(AmountExt) as totalDonation')->first();
        $totalAmount = $stats->totalAmount;
        $totalDonation = $stats->totalDonation;
        $total = (int)$totalAmount + (int)$totalDonation;
        return view('StudentRegistration.list', compact('users', 'totalAmount', 'totalDonation', 'total'));
    }

    public function showSearchList(Request $request)
    {
        $input = $request->all();

        if ($input['Batch'] == 'All') {
            $users = students::where('status', '=', 1)->paginate(50);
            $stats = students::where('status', 1)->selectRaw('SUM(Amount) as totalAmount, SUM(AmountExt) as totalDonation')->first();
        } else {
            $users = students::where('Batch', '=', $input['Batch'])->where('status', '=', 1)->paginate(50)->appends(['Batch' => $input['Batch']]);
            $stats = students::where('Batch', '=', $input['Batch'])->where('status', 1)->selectRaw('SUM(Amount) as totalAmount, SUM(AmountExt) as totalDonation')->first();
        }
        $totalAmount = $stats->totalAmount;
        $totalDonation = $stats->totalDonation;
        $total = (int)$totalAmount + (int)$totalDonation;

        return view('StudentRegistration.list', compact('users', 'totalAmount', 'totalDonation', 'total'));
    }

    //BR Panel
    function br_panel()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        $all_students_for_br = students::where('Batch', $loginginfo->Batch ?? '')->where('status', 1)->get();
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
            ImageCompressor::compressAndMove($file, 'Uploads/', $filename);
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
                $request->session()->put('UserlogName', $userinfo->FullName);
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
        if (!$loggeduserinfo) {
            session()->forget('Userlog');
            session()->forget('UserlogName');
            return redirect(route('member_login'))->with('fail', 'Session expired. Please login again.');
        }
        
        // Get ALL donations for this user (by phone)
        $donation_info = Donation::where('payment_status', '=', 1)
            ->where('phone', $loggeduserinfo->PhoneNumber)
            ->get();
        
        // Fetch event registrations with payments
        $event_registrations = EventRegistration::with('event')
            ->where('student_id', $loggeduserinfo->id)
            ->where('payment_status', '!=', 'pending')
            ->get();
        
        // Create combined payment history - all sorted by date (newest first)
        $payment_history = collect();
        
        // Add Registration Fee
        if ($loggeduserinfo->Amount > 0) {
            $payment_history->push([
                'type' => 'registration',
                'title' => 'Registration Fee',
                'amount' => $loggeduserinfo->Amount,
                'date' => $loggeduserinfo->created_at,
                'icon' => 'registration',
                'status' => 'paid'
            ]);
        }
        
        // Add Registration Donation (AmountExt)
        if ($loggeduserinfo->AmountExt > 0) {
            $payment_history->push([
                'type' => 'registration_donation',
                'title' => 'Registration Donation',
                'amount' => $loggeduserinfo->AmountExt,
                'date' => $loggeduserinfo->created_at,
                'icon' => 'donation',
                'status' => 'paid'
            ]);
        }
        
        // Add all donations
        foreach ($donation_info as $donation) {
            $payment_history->push([
                'type' => 'donation',
                'title' => $donation->category,
                'amount' => $donation->donation_amount,
                'date' => $donation->created_at,
                'icon' => 'donation',
                'status' => 'paid',
                'purpose' => $donation->purpose
            ]);
        }
        
        // Add event registrations
        foreach ($event_registrations as $event_reg) {
            $payment_history->push([
                'type' => 'event',
                'title' => $event_reg->event->title ?? 'Event Registration',
                'amount' => $event_reg->total_amount ?? 0,
                'date' => $event_reg->created_at,
                'icon' => 'event',
                'status' => $event_reg->payment_status,
                'donation_amount' => $event_reg->donation_amount ?? 0
            ]);
        }
        
        // Add ID Card Reapply applications
        $idcardApplications = \App\Models\IdCardApplication::where('student_id', $loggeduserinfo->id)
            ->where('payment_status', 'paid')
            ->get();
        foreach ($idcardApplications as $app) {
            $payment_history->push([
                'type' => 'idcard_reapply',
                'title' => 'ID Card Reapply',
                'amount' => $app->amount,
                'date' => $app->created_at,
                'icon' => 'idcard',
                'status' => $app->application_status == 'generated' ? 'completed' : 'pending'
            ]);
        }
        
        // Sort by date - newest first
        $payment_history = $payment_history->sortByDesc('date')->values();
        
        // Find user's generated ID card - check ALL folders in idcard directory
        $idCardPath = null;
        $idCardDir = public_path('idcard');
        if (File::isDirectory($idCardDir)) {
            $folders = File::directories($idCardDir);
            foreach ($folders as $folder) {
                $folderName = basename($folder);
                // Check ALL folders for user's ID card
                $cardPath = $folder . '/' . $loggeduserinfo->UserId . '.jpg';
                if (File::exists($cardPath)) {
                    $idCardPath = 'idcard/' . $folderName . '/' . $loggeduserinfo->UserId . '.jpg';
                    break;
                }
            }
        }
        
        return view('StudentRegistration.user_dashboard', compact('loggeduserinfo', 'payment_history', 'idCardPath'));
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
        $query = students::where('status', 1);
        
        if ($search != "") {
            $query->where(function($q) use ($search) {
                $q->where('Batch', 'LIKE', "%$search%")
                  ->orWhere('BloodGroup', 'LIKE', "%$search%")
                  ->orWhere('FullName', 'LIKE', "%$search%")
                  ->orWhere('PhoneNumber', 'LIKE', "%$search%")
                  ->orWhere('Profession', 'LIKE', "%$search%");
            });
        }
        
        $all_member = $query->orderBy('Batch', 'ASC')->paginate(30)->appends(['search' => $search]);
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        $total_registration = students::where('status', '=', 1)->count();

        return view('StudentRegistration.member_list', compact('all_member', 'loginginfo', 'search', 'total_registration'));
    }

    //Batchmates view
    function batchmates()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        $all_batchmates = students::where('Batch', $loginginfo->Batch ?? '')->where('status', 1)->get();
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
        
        // Find user's ID card if generated
        $idCardPath = null;
        if ($loginginfo && $loginginfo->UserId && $loginginfo->Batch) {
            // Look for ID card in any folder (batch, event, or reapply)
            $idCardDir = public_path('idcard');
            if (\File::isDirectory($idCardDir)) {
                $folders = \File::directories($idCardDir);
                foreach ($folders as $folder) {
                    $folderName = basename($folder);
                    // Check ALL folders for user's ID card
                    $cardPath = $folder . '/' . $loginginfo->UserId . '.jpg';
                    if (\File::exists($cardPath)) {
                        $idCardPath = 'idcard/' . $folderName . '/' . $loginginfo->UserId . '.jpg';
                        break;
                    }
                }
            }
        }
        
        return view('StudentRegistration.registration_copy', compact('loginginfo', 'idCardPath'));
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
    
    // Payment Error Page
    public function payment_error_page(Request $request)
    {
        $error_title = $request->get('error_title', 'Payment Error');
        $error_message = $request->get('error_message', 'An error occurred during payment processing.');
        $min_amount = $request->get('min_amount');
        $entered_amount = $request->get('entered_amount');
        
        return view('StudentRegistration.payment_error', compact('error_title', 'error_message', 'min_amount', 'entered_amount'));
    }
    //Donation form submit

    //SGHS Donation
    function sghs_donation()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        return view('StudentRegistration.donation_form_profile', compact('loginginfo'));
    }

    // ---- Member Events ----
    function member_events()
    {
        $loggeduserinfo = students::where('id', '=', session('Userlog'))->first();
        if (!$loggeduserinfo) {
            session()->forget('Userlog');
            return redirect(route('member_login'))->with('fail', 'Session expired. Please login again.');
        }

        // Only BR (1) and Admin (2) can access
        if (!in_array($loggeduserinfo->br_status, [1, 2])) {
            return redirect(route('user_dashboard'));
        }

        // Active events first
        $events = Event::select('id', 'title', 'is_active')
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->get();

        // Batches for filter
        $batchs = students::select('Batch')
            ->orderByDesc('Batch')
            ->whereStatus(true)
            ->groupBy('Batch')
            ->get();

        return view('StudentRegistration.member_events', compact('loggeduserinfo', 'events', 'batchs'));
    }

    function member_events_data(Request $request)
    {
        $loggeduserinfo = students::where('id', '=', session('Userlog'))->first();
        if (!$loggeduserinfo || !in_array($loggeduserinfo->br_status, [1, 2])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $event_id = $request->get('event_id');
        $batch = $request->get('batch');
        $keyword = $request->get('keyword');

        // BR can only see their own batch
        if ($loggeduserinfo->br_status == 1) {
            $batch = $loggeduserinfo->Batch;
        }

        $eventFields = collect();
        if ($event_id) {
            $eventFields = EventField::where('event_id', $event_id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        $registrations = DB::table('event_registrations as er')
            ->select(['er.id', 'er.created_at', 'er.token', 'er.guest_count', 'er.total_amount', 'er.payment_status', 'er.donation_amount', 'e.title', 's.FullName', 's.Batch', 's.PhoneNumber', 's.Email', 's.UserId'])
            ->leftJoin('events as e', 'e.id', '=', 'er.event_id')
            ->leftJoin('students as s', 's.id', '=', 'er.student_id')
            ->when($keyword, function ($sql) use ($keyword) {
                $sql->where(function ($q) use ($keyword) {
                    $q->where('s.FullName', 'like', "%$keyword%")
                        ->orWhere('s.PhoneNumber', '=', $keyword);
                });
            })
            ->when($event_id, function ($sql) use ($event_id) {
                $sql->where('er.event_id', '=', $event_id);
            })
            ->when($batch, function ($sql) use ($batch) {
                $sql->where('s.Batch', '=', $batch);
            })
            ->orderBy('er.id', 'desc')
            ->get();

        // Attach custom field values
        if ($event_id && $eventFields->isNotEmpty()) {
            $regIds = $registrations->pluck('id')->toArray();
            if (!empty($regIds)) {
                $fieldValues = EventFieldValue::whereIn('event_registration_id', $regIds)
                    ->get()
                    ->groupBy('event_registration_id');
                foreach ($registrations as $reg) {
                    $fv = $fieldValues->get($reg->id, collect())->keyBy('event_field_id');
                    $reg->field_values = [];
                    foreach ($eventFields as $field) {
                        $reg->field_values[$field->id] = $fv->has($field->id) ? $fv[$field->id]->value : null;
                    }
                }
            }
        }

        return response()->json([
            'total' => $registrations->count(),
            'fields' => $eventFields->map(fn($f) => ['id' => $f->id, 'label' => $f->label, 'type' => $f->type]),
            'data' => $registrations,
            'event_id' => $event_id,
            'is_admin' => $loggeduserinfo->br_status == 2,
            'user_batch' => $loggeduserinfo->Batch,
        ]);
    }

    function member_events_print(Request $request)
    {
        $loggeduserinfo = students::where('id', '=', session('Userlog'))->first();
        if (!$loggeduserinfo || !in_array($loggeduserinfo->br_status, [1, 2])) {
            return redirect(route('user_dashboard'));
        }

        $event_id = $request->get('event_id');
        $batch = $request->get('batch');
        $keyword = $request->get('keyword');

        if ($loggeduserinfo->br_status == 1) {
            $batch = $loggeduserinfo->Batch;
        }

        $eventFields = collect();
        if ($event_id) {
            $eventFields = EventField::where('event_id', $event_id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        $registrations = DB::table('event_registrations as er')
            ->select(['er.id', 'er.created_at', 'er.token', 'er.guest_count', 'er.total_amount', 'er.payment_status', 'er.donation_amount', 'e.title', 's.FullName', 's.Batch', 's.PhoneNumber', 's.Email', 's.UserId'])
            ->leftJoin('events as e', 'e.id', '=', 'er.event_id')
            ->leftJoin('students as s', 's.id', '=', 'er.student_id')
            ->when($keyword, function ($sql) use ($keyword) {
                $sql->where(function ($q) use ($keyword) {
                    $q->where('s.FullName', 'like', "%$keyword%")
                        ->orWhere('s.PhoneNumber', '=', $keyword);
                });
            })
            ->when($event_id, function ($sql) use ($event_id) {
                $sql->where('er.event_id', '=', $event_id);
            })
            ->when($batch, function ($sql) use ($batch) {
                $sql->where('s.Batch', '=', $batch);
            })
            ->orderBy('er.id', 'desc')
            ->get();

        if ($event_id && $eventFields->isNotEmpty()) {
            $regIds = $registrations->pluck('id')->toArray();
            if (!empty($regIds)) {
                $fieldValues = EventFieldValue::whereIn('event_registration_id', $regIds)
                    ->get()
                    ->groupBy('event_registration_id');
                foreach ($registrations as $reg) {
                    $fv = $fieldValues->get($reg->id, collect())->keyBy('event_field_id');
                    $reg->field_values = [];
                    foreach ($eventFields as $field) {
                        $reg->field_values[$field->id] = $fv->has($field->id) ? $fv[$field->id]->value : null;
                    }
                }
            }
        }

        $eventTitle = $event_id ? Event::find($event_id)?->title : 'All Events';

        return view('StudentRegistration.member_events_print', compact('registrations', 'eventFields', 'event_id', 'eventTitle', 'loggeduserinfo'));
    }

    // Bulk Event Registration for BR/Admin
    function bulk_event_registration()
    {
        $loginginfo = students::where('id', '=', session('Userlog'))->first();
        if (!$loginginfo) {
            session()->forget('Userlog');
            return redirect(route('member_login'))->with('fail', 'Session expired. Please login again.');
        }

        // Only BR (1) and Admin (2) can access
        if (!in_array($loginginfo->br_status, [1, 2])) {
            return redirect(route('user_dashboard'))->with('error', 'You do not have permission to access bulk registration.');
        }

        // Get active events - only category 1 (Event type, not ID Card)
        $events = Event::where('is_active', true)
            ->where('is_view_on_web', true)
            ->where('category', '1')  // Only event category, not ID Card (category 2)
            ->whereDate('to_date', '>=', now())
            ->orderBy('title')
            ->get();

        // Get batchmates - always show user's own batch members
        $batchmates = students::where('Status', 1)
            ->where('Batch', $loginginfo->Batch)
            ->orderBy('FullName')
            ->get(['id', 'FullName', 'Batch', 'UserId', 'PhoneNumber', 'FilePath']);

        return view('StudentRegistration.bulk_event_registration', compact('loginginfo', 'events', 'batchmates'));
    }
}
