<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventField;
use App\Models\EventFieldValue;
use App\Models\EventPayment;
use App\Models\EventRegistration;
use App\Models\PaymentLog;
use App\Services\MetaSoftPaymentFlow;
use App\Services\PaymentGatewaySelector;
use App\Services\ShurjoPayRegistrationService;
use Illuminate\Http\Request;
use App\Models\students;
use Illuminate\Support\Facades\DB;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;

class PublicController extends Controller
{
    public function batchwise_chart()
    {
        $result = DB::select("SELECT Batch, count(*) as Total FROM students WHERE students.status = 1 GROUP BY Batch ORDER BY Batch DESC");
        // $data = "";
        // foreach($result as $val){

        //     $data.= "[".$val->Batch.",".$val->Total."],";
        // }
        // dd($data);
        return view('batchwise_chart', compact('result'));
    }


    public function reg_end()
    {
        return view('reg_end');
    }

    public function events()
    {
        //  $shurjopay_service = new ShurjopayController();
        //  $data = $shurjopay_service->verify('SHS651eb97c7521b');

        //  dd($data);
        $events = Event::orderByDesc('sequence')->where('is_active', 1)->paginate(5)->onEachSide(1);
        $activeViewEvents = Event::where('is_active', true)->where('is_view_on_web', true)->get();
        
        // Check if user is logged in and get their event registrations
        $loggedInUser = null;
        $userEventRegistrations = collect();
        
        if (session()->has('Userlog')) {
            $loggedInUser = students::find(session('Userlog'));
            if ($loggedInUser) {
                // Get all event registrations for this user for active events
                $activeEventIds = $activeViewEvents->pluck('id')->toArray();
                $userEventRegistrations = EventRegistration::where('student_id', $loggedInUser->id)
                    ->whereIn('event_id', $activeEventIds)
                    ->get()
                    ->keyBy('event_id');
            }
        }
        
        return view('event.index', compact('events', 'activeViewEvents', 'loggedInUser', 'userEventRegistrations'));
    }

    public function event($id)
    {
        $event = Event::where('is_active', 1)->findOrFail($id);
        return view('event.single', compact('event'));
    }

    public function register(Request $request, $id)
    {
        // Handle reset query parameter to clear session and search for another member
        if ($request->has('reset')) {
            $request->session()->forget(['student_id', 'custom_fields', 'guest_count', 'donation_amount', 'UserId', 'FilePath', 'FullName', 'PhoneNumber', 'Email', 'Batch', 'existing_registration_id']);
            // Set flag to show search form instead of auto-filling logged-in user
            $request->session()->put('searching_another_member', true);
            return redirect()->route('event.register', $id);
        }

        $event = Event::with('activeFields')->findOrFail($id);
        
        // If user is logged in via session('Userlog'), auto-populate their data
        // But skip if user clicked "Register Another" (searching_another_member flag)
        $loggedInUser = null;
        $existingReg = null;
        $isAddingMore = false;
        $searchingAnother = session('searching_another_member', false);
        
        if (session()->has('Userlog') && !$searchingAnother) {
            $loggedInUser = students::whereStatus(true)->find(session('Userlog'));
            if ($loggedInUser) {
                // Always populate session with logged-in user's data
                session([
                    'event_id' => $id,
                    'student_id' => $loggedInUser->id,
                    'UserId' => $loggedInUser->UserId,
                    'FilePath' => $loggedInUser->FilePath,
                    'FullName' => $loggedInUser->FullName,
                    'PhoneNumber' => $loggedInUser->PhoneNumber,
                    'Email' => $loggedInUser->Email,
                    'Batch' => $loggedInUser->Batch
                ]);
                
                // Check if already registered for this event
                $existingReg = EventRegistration::where('event_id', $id)
                    ->where('student_id', $loggedInUser->id)
                    ->first();
                
                if ($existingReg) {
                    session(['existing_registration_id' => $existingReg->id]);
                    $isAddingMore = ($event->guest_enabled || $event->donation_enabled);
                }
                
                return view('event.register', compact('event', 'existingReg', 'isAddingMore', 'loggedInUser'));
            }
        }
        
        // Check if returning from payment with existing registration (for non-logged-in users)
        $existingRegId = session('existing_registration_id');
        $studentId = session('student_id');
        
        if ($existingRegId && $studentId) {
            $existingReg = EventRegistration::find($existingRegId);
            if ($existingReg && $existingReg->student_id == $studentId && $existingReg->event_id == $id) {
                $isAddingMore = ($event->guest_enabled || $event->donation_enabled);
            } else {
                $existingReg = null;
            }
        }
        
        return view('event.register', compact('event', 'existingReg', 'isAddingMore', 'loggedInUser', 'searchingAnother'));
    }

    public function search(Request $request, $id)
    {
        $request->validate([
            'mobile' => 'required|numeric|digits:11',
        ]);
        $event = Event::with('activeFields')->findOrFail($id);
        $student = students::whereStatus(true)->where('PhoneNumber', $request->get('mobile'))->first();
        if (!$student) {
            $request->session()->forget('student_id');
            return redirect()->back()->with(['success' => 'please complete your membership registration']);
        }
        
        // Clear the searching_another_member flag since member is found
        $request->session()->forget('searching_another_member');
        
        // Check if student is already registered for this event
        $existingReg = EventRegistration::where('event_id', $event->id)->where('student_id', $student->id)->first();
        
        session([
            'event_id' => $id,
            'student_id' => $student->id,
            'UserId' => $student->UserId,
            'FilePath' => $student->FilePath,
            'FullName' => $student->FullName,
            'PhoneNumber' => $student->PhoneNumber,
            'Email' => $student->Email,
            'Batch' => $student->Batch
        ]);
        
        // If already registered, allow adding guests/donation
        if ($existingReg) {
            session(['existing_registration_id' => $existingReg->id]);
            return redirect()->back()->with([
                'already_registered' => true,
                'existing_token' => $existingReg->token,
                'existing_registration' => $existingReg,
                'can_add_more' => ($event->guest_enabled || $event->donation_enabled)
            ]);
        }

        // Store custom field values in session
        if ($request->has('custom_fields')) {
            session(['custom_fields' => $request->input('custom_fields')]);
        }

        $sizes = ['M', 'L', 'XL', 'XXL'];
        return view('event.register', compact('event', 'sizes'));
    }

    public function payment(Request $request, $id)
    {
        
        $event = Event::with('activeFields')->whereIsViewOnWeb(true)->findOrFail($id);

        // If payment is not required, redirect to free registration
        if (!$event->is_payment_required) {
            return $this->freeRegister($request, $id);
        }

        $request->validate([
            'student_id' => 'nullable|numeric',
            'registration_fee' => 'required|numeric|min:0',
            'guest_count' => 'nullable|integer|min:0',
            'donation_amount' => 'nullable|numeric|min:0',
            'remark' => 'nullable|string|min:0',
        ]);

        // Store custom field values and guest count in session for after payment
        if ($request->has('custom_fields')) {
            session(['custom_fields' => $request->input('custom_fields')]);
        }
        
        // Store guest count in session
        $guestCount = intval($request->input('guest_count', 0));
        session(['guest_count' => $guestCount]);
        
        // Store donation amount in session
        $donationAmount = floatval($request->input('donation_amount', 0));
        session(['donation_amount' => $donationAmount]);

        $student = students::whereStatus(true)->whereId($request->post('student_id'))->first();
        if (!$student) {
            return redirect()->back()->with(['success' => 'Student not found! please register as a student']);
        }

        // Check for existing registration - allow updating if adding guests/donation
        $existingReg = EventRegistration::where('event_id', $event->id)->where('student_id', $student->id)->first();
        if ($existingReg) {
            // Check if this is an "add more" request
            $isAddMore = session('existing_registration_id') == $existingReg->id;
            if (!$isAddMore) {
                return redirect()->back()->with(['error' => 'You have already registered for this event! Token: ' . ($existingReg->token ?? 'N/A')]);
            }
            
            // Calculate additional amount only
            $additionalGuests = max(0, $guestCount - $existingReg->guest_count);
            $additionalDonation = max(0, $donationAmount - $existingReg->donation_amount);
            $additionalAmount = ($additionalGuests * ($event->guest_fee ?? 0)) + $additionalDonation;
            
            if ($additionalAmount <= 0) {
                return redirect()->back()->with(['error' => 'No additional amount to pay. Please add more guests or donation.']);
            }
            
            // Store that this is an update
            session(['is_update_registration' => true]);
            session(['new_guest_count' => $guestCount]);
            session(['new_donation_amount' => $donationAmount]);
            
            $info = array(
                'currency' => "BDT",
                'amount' => $additionalAmount,
                'order_id' => $student->UserId,
                'discsount_amount' => 0,
                'disc_percent' => 0,
                'client_ip' => "reg.ex-students-sghs.org",
                'customer_name' => $student->FullName,
                'customer_phone' => $student->PhoneNumber,
                'customer_email' => $student->Email,
                'customer_address' => "Dhaka",
                'customer_city' => "Dhaka",
                'customer_state' => "Dhaka",
                'customer_postcode' => "1212",
                'customer_country' => "BD",
                'value1' => 'update',
                'value2' => 'Event',
                'value3' => $id,
                'value4' => $request->post('remark'),
            );
            // Log payment initiation before redirecting to ShurjoPay
            try {
                PaymentLog::create([
                    'student_id' => $student->id,
                    'order_id' => 'INITIATED-' . $student->UserId . '-' . time(),
                    'full_name' => $student->FullName,
                    'phone_number' => $student->PhoneNumber,
                    'email' => $student->Email,
                    'batch' => $student->Batch,
                    'amount' => $additionalAmount,
                    'payment_status' => 'initiated',
                    'payment_type' => 'event',
                    'event_id' => $id,
                    'registration_created' => false,
                ]);
            } catch (\Exception $e) {
                \Log::warning('Pre-checkout log failed: ' . $e->getMessage());
            }

            return $this->startEventCheckout($request, $student, $event, $additionalAmount, $info, [
                'mode' => 'update',
                'existing_registration_id' => $existingReg->id,
                'guest_count' => $guestCount,
                'donation_amount' => $donationAmount,
                'remark' => $request->post('remark'),
                'custom_fields' => $request->input('custom_fields', session('custom_fields', [])),
            ]);
        }

        $info = array(
            'currency' => "BDT",
            'amount' => $request->post('registration_fee'),
            'order_id' => $student->UserId,
            'discsount_amount' => 0,
            'disc_percent' => 0,
            'client_ip' => "reg.ex-students-sghs.org",
            'customer_name' => $student->FullName,
            'customer_phone' => $student->PhoneNumber,
            'customer_email' => $student->Email,
            'customer_address' => "Dhaka",
            'customer_city' => "Dhaka",
            'customer_state' => "Dhaka",
            'customer_postcode' => "1212",
            'customer_country' => "BD",
            'value1' => null,
            'value2' => 'Event',
            'value3' => $id,
            'value4' => $request->post('remark'),
        );
        // Log payment initiation before redirecting to ShurjoPay
        try {
            PaymentLog::create([
                'student_id' => $student->id,
                'order_id' => 'INITIATED-' . $student->UserId . '-' . time(),
                'full_name' => $student->FullName,
                'phone_number' => $student->PhoneNumber,
                'email' => $student->Email,
                'batch' => $student->Batch,
                'amount' => $request->post('registration_fee'),
                'payment_status' => 'initiated',
                'payment_type' => 'event',
                'event_id' => $id,
                'registration_created' => false,
            ]);
        } catch (\Exception $e) {
            \Log::warning('Pre-checkout log failed: ' . $e->getMessage());
        }

        return $this->startEventCheckout($request, $student, $event, (float) $request->post('registration_fee'), $info, [
            'mode' => 'single',
            'guest_count' => $guestCount,
            'donation_amount' => $donationAmount,
            'remark' => $request->post('remark'),
            'custom_fields' => $request->input('custom_fields', session('custom_fields', [])),
        ]);
    }

    private function startEventCheckout(Request $request, students $payer, Event $event, float $amount, array $info, array $context)
    {
        $gateway = app(PaymentGatewaySelector::class)->current();
        if ($gateway === null) {
            return redirect()->route('payment_error_page', [
                'error_title' => 'Payment gateway unavailable',
                'error_message' => 'No online payment gateway is enabled. Please contact the administrator.',
            ]);
        }

        if ($gateway === 'metasoft') {
            try {
                return app(MetaSoftPaymentFlow::class)->start(
                    'event',
                    $amount,
                    ['name' => $payer->FullName, 'email' => $payer->Email, 'phone' => $payer->PhoneNumber],
                    array_merge($context, ['event_id' => $event->id, 'student_id' => $payer->id]),
                    'EX-SGHS event registration: '.$event->title,
                    'metasoft.membership.return'
                );
            } catch (\Throwable $exception) {
                \Log::error('MetaSoft event checkout failed', ['event_id' => $event->id, 'student_id' => $payer->id, 'error' => $exception->getMessage()]);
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
            \Log::error('ShurjoPay event checkout failed', ['event_id' => $event->id, 'student_id' => $payer->id, 'error' => $exception->getMessage()]);
            return redirect()->route('payment_error_page', [
                'error_title' => 'Payment gateway unavailable',
                'error_message' => $exception->getMessage(),
            ]);
        }
    }

    public function freeRegister(Request $request, $id)
    {
        $event = Event::with('activeFields')->whereIsViewOnWeb(true)->findOrFail($id);
        $request->validate([
            'student_id' => 'required|numeric',
            'remark' => 'nullable|string|min:0',
        ]);

        $student = students::whereStatus(true)->whereId($request->post('student_id'))->first();
        if (!$student) {
            return redirect()->back()->with(['success' => 'Student not found! please register as a student']);
        }

        // Check for duplicate registration
        $existingReg = EventRegistration::where('event_id', $event->id)->where('student_id', $student->id)->first();
        if ($existingReg) {
            return redirect()->back()->with(['success' => 'You have already registered for this event!']);
        }

        // Get guest count and donation amount
        $guestCount = intval($request->input('guest_count', 0));
        $donationAmount = floatval($request->input('donation_amount', 0));
        
        // For free events with donation, redirect to payment
        if ($donationAmount > 0) {
            session(['custom_fields' => $request->input('custom_fields', [])]);
            session(['guest_count' => $guestCount]);
            session(['donation_amount' => $donationAmount]);
            return $this->payment($request, $id);
        }
        
        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'remark' => $request->post('remark'),
            'guest_count' => $guestCount,
            'donation_amount' => 0,
            'total_amount' => 0, // Free event
            'payment_status' => 'free',
        ]);

        // Save custom field values
        $customFields = $request->input('custom_fields', []);
        if (empty($customFields)) {
            $customFields = session('custom_fields', []);
        }
        if (!empty($customFields) && $registration) {
            foreach ($customFields as $fieldId => $value) {
                if ($value !== null && $value !== '') {
                    EventFieldValue::create([
                        'event_registration_id' => $registration->id,
                        'event_field_id'        => $fieldId,
                        'value'                 => is_array($value) ? implode(', ', $value) : $value,
                    ]);
                }
            }
        }

        request()->session()->forget(['student_id', 'custom_fields', 'guest_count', 'donation_amount']);
        $this->send_sms($student, $event, $registration);
        return view('success_page', [
            'type' => 'free', 
            'event_title' => $event->title,
            'registration' => $registration,
            'student' => $student,
            'event' => $event,
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $order_id = $request->order_id;
        $shurjopay_service = new ShurjopayController();
        $data = $shurjopay_service->verify($order_id);
        $info = json_decode($data);
        if ($info[0]->value2 != 'Event') {
            return redirect()->route('home');
        } else {
            $event = Event::whereIsViewOnWeb(true)->findOrFail($info[0]->value3);
            
            // Check if this is a bulk registration
            $isBulk = $info[0]->value1 === 'bulk';

            if ($info[0]->transaction_status == "Complete" || $info[0]->sp_massage == "Success") {
                
                if ($isBulk) {
                    // Handle bulk payment
                    $bulkData = session('bulk_registration');
                    if (!$bulkData || $bulkData['event_id'] != $event->id) {
                        return redirect()->route('events')->with(['success' => 'Bulk registration session expired. Please try again.']);
                    }

                    $members = $bulkData['members'];
                    $registeredBy = $bulkData['registered_by'];
                    $totalAmount = floatval($info[0]->amount);
                    
                    $successCount = 0;
                    $registrations = [];
                    $registeredByUser = students::find($registeredBy);

                    foreach ($members as $memberData) {
                        $student = students::find($memberData['id']);
                        if (!$student) continue;

                        // Check for duplicate
                        $existing = EventRegistration::where('event_id', $event->id)
                            ->where('student_id', $student->id)
                            ->first();
                        if ($existing) continue;

                        $guestCount = intval($memberData['guest_count'] ?? 0);
                        $memberAmount = $event->registration_fee + ($guestCount * ($event->guest_fee ?? 0));
                        
                        $registration = EventRegistration::create([
                            'event_id' => $event->id,
                            'student_id' => $student->id,
                            'guest_count' => $guestCount,
                            'total_amount' => $memberAmount,
                            'payment_status' => 'paid',
                            'created_by' => $registeredBy,
                        ]);

                        if ($registration) {
                            $successCount++;
                            $registrations[] = $registration;
                            // Send SMS/Email
                            $this->send_sms($student, $event, $registration);
                        }
                    }

                    // Create single payment record for bulk
                    EventPayment::create([
                        'event_id' => $event->id,
                        'student_id' => $registeredBy,
                        'order_id' => $info[0]->order_id,
                        'amount' => $info[0]->amount,
                        'payment_status' => 'paid'
                    ]);

                    // Clear bulk session
                    session()->forget('bulk_registration');

                    return view('success_page', [
                        'type' => 'bulk_paid',
                        'event_title' => $event->title,
                        'success_count' => $successCount,
                        'total_amount' => $totalAmount,
                        'registered_by' => $registeredByUser ? $registeredByUser->FullName : 'Unknown',
                        'event' => $event,
                    ]);
                }
                
                // Single registration payment
                $student = students::where('UserId', '=', $info[0]->customer_order_id)->first();
                
                // Check if this is an update to existing registration
                $isUpdate = $info[0]->value1 === 'update' || session('is_update_registration');
                
                // Get guest count and donation amount from session
                $newGuestCount = intval(session('new_guest_count', session('guest_count', 0)));
                $newDonationAmount = floatval(session('new_donation_amount', session('donation_amount', 0)));
                $paymentAmount = floatval($info[0]->amount);
                
                // Check for existing registration
                $existingReg = EventRegistration::where('event_id', $event->id)->where('student_id', $student->id)->first();
                if ($existingReg) {
                    // This is an update - add to existing totals
                    $newTotalAmount = $existingReg->total_amount + $paymentAmount;
                    $oldGuestCount = $existingReg->guest_count;
                    $finalGuestCount = $newGuestCount ?: $existingReg->guest_count;
                    
                    $existingReg->update([
                        'guest_count' => $finalGuestCount,
                        'donation_amount' => $newDonationAmount ?: $existingReg->donation_amount,
                        'total_amount' => $newTotalAmount,
                        'payment_status' => 'paid',
                        'remark' => $info[0]->value4 ?? $existingReg->remark,
                    ]);
                    
                    // Create payment record
                    EventPayment::create([
                        'event_id' => $event->id,
                        'student_id' => $student->id,
                        'order_id' => $info[0]->order_id,
                        'amount' => $paymentAmount,
                        'payment_status' => 'paid'
                    ]);
                    
                    request()->session()->forget(['student_id', 'custom_fields', 'guest_count', 'donation_amount', 'existing_registration_id', 'is_update_registration', 'new_guest_count', 'new_donation_amount']);
                    
                    // Send appropriate SMS
                    if ($finalGuestCount > $oldGuestCount) {
                        $addedGuests = $finalGuestCount - $oldGuestCount;
                        $this->send_guest_update_sms($student, $event, $existingReg, $addedGuests);
                    } else {
                        $this->send_sms($student, $event, $existingReg);
                    }
                    
                    return view('success_page', [
                        'type' => $isUpdate ? 'updated' : 'paid', 
                        'event_title' => $event->title,
                        'registration' => $existingReg,
                        'student' => $student,
                        'event' => $event,
                        'additional_amount' => $paymentAmount,
                    ]);
                }
                
                // New registration
                $guestCount = intval(session('guest_count', 0));
                $donationAmount = floatval(session('donation_amount', 0));
                $totalAmount = $paymentAmount;
                
                $registration = EventRegistration::create([
                    'event_id' => $event->id,
                    'student_id' => $student->id,
                    'remark' => $info[0]->value4,
                    'guest_count' => $guestCount,
                    'donation_amount' => $donationAmount,
                    'total_amount' => $totalAmount,
                    'payment_status' => 'paid',
                ]);

                // Save custom field values
                $customFields = session('custom_fields', []);
                if (!empty($customFields) && $registration) {
                    foreach ($customFields as $fieldId => $value) {
                        if ($value !== null && $value !== '') {
                            EventFieldValue::create([
                                'event_registration_id' => $registration->id,
                                'event_field_id'        => $fieldId,
                                'value'                 => is_array($value) ? implode(', ', $value) : $value,
                            ]);
                        }
                    }
                }

                EventPayment::create([
                    'event_id' => $event->id,
                    'student_id' => $student->id,
                    'order_id' => $info[0]->order_id,
                    'amount' => $info[0]->amount,
                    'payment_status' => 'paid'
                ]);
                request()->session()->forget(['student_id', 'custom_fields', 'guest_count', 'donation_amount']);
                $this->send_sms($student, $event, $registration);
                return view('success_page', [
                    'type' => 'paid', 
                    'event_title' => $event->title,
                    'registration' => $registration,
                    'student' => $student,
                    'event' => $event,
                ]);
            } else {
                return redirect()->back()->with(['success' => 'Payment Not Done Yeat! Please register again']);
            }
        }
    }

    private function send_sms($student, $event, $registration = null)
    {
        // Simple SMS: success + event name + token (if applicable)
        if ($registration && $registration->token && $event->category == 1) {
            $message = "Success! " . $event->title . "\nToken: " . $registration->token . "\n-EXSGHS";
        } else {
            $message = "Success! Registered for " . $event->title . "\n-EXSGHS";
        }

        $this->dispatch_sms($student->PhoneNumber, $message);
        
        // Send email with token if available
        if ($registration && $registration->token && $student->Email && $event->category == 1) {
            $this->sendTokenEmail($student, $event, $registration);
        }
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
        $senderid = "8809601004500";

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
     * Send Token via Email
     */
    private function sendTokenEmail($student, $event, $registration)
    {
        try {
            $eventDate = $event->from_date ? \Carbon\Carbon::parse($event->from_date)->format('d M Y, h:i A') : 'TBA';
            $verifyUrl = route('verify.token', ['token' => $registration->token]);
            
            $emailContent = "Dear {$student->FullName},\n\n";
            $emailContent .= "Congratulations! You have been successfully registered for {$event->title}.\n\n";
            $emailContent .= "=== YOUR EVENT TOKEN ===\n";
            $emailContent .= "Token: {$registration->token}\n";
            $emailContent .= "========================\n\n";
            $emailContent .= "Event Details:\n";
            $emailContent .= "- Event: {$event->title}\n";
            $emailContent .= "- Date: {$eventDate}\n";
            if ($event->place) {
                $emailContent .= "- Venue: {$event->place}\n";
            }
            if ($registration->guest_count > 0) {
                $guestLabel = $event->guest_label ?? 'Extra Guests';
                $emailContent .= "- {$guestLabel}: +{$registration->guest_count}\n";
            }
            if ($registration->total_amount > 0) {
                $emailContent .= "- Amount Paid: BDT " . number_format($registration->total_amount, 0) . "\n";
            }
            if ($registration->donation_amount > 0) {
                $donationTitle = $event->donation_title ?? 'Donation';
                $emailContent .= "- {$donationTitle}: BDT " . number_format($registration->donation_amount, 0) . "\n";
            }
            $emailContent .= "\nPlease bring this token or show the QR code at the event venue.\n";
            $emailContent .= "You can verify your registration anytime at: {$verifyUrl}\n\n";
            $emailContent .= "Best regards,\nEX-SGHS";
            
            \Mail::raw($emailContent, function($message) use ($student, $event) {
                $message->to($student->Email, $student->FullName)
                    ->subject("Your Event Token - {$event->title} | EX-SGHS");
            });
            
            // Update token_sent_at
            $registration->update(['token_sent_at' => now()]);
        } catch (\Exception $e) {
            \Log::error('Failed to send token email: ' . $e->getMessage());
        }
    }

    /**
     * Bulk Registration - Get Members for BR/Admin
     */
    public function bulkGetMembers(Request $request, $id)
    {
        $loggeduserinfo = students::where('id', '=', session('Userlog'))->first();
        if (!$loggeduserinfo || !in_array($loggeduserinfo->br_status, [1, 2])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $event = Event::findOrFail($id);
        
        // Only allow bulk registration for category 1 events (not ID Card)
        if ($event->category != '1') {
            return response()->json(['error' => 'Bulk registration is only available for Event type'], 403);
        }
        
        $keyword = $request->get('keyword');
        $isAdmin = $loggeduserinfo->br_status == 2;
        
        // Both BR and Admin see their own batch by default
        // Admin can optionally override with a specific batch from request
        $userBatch = $loggeduserinfo->Batch;
        $batch = $request->get('batch') ?: $userBatch;

        // Get already registered students for this event (with their tokens)
        $registeredData = EventRegistration::where('event_id', $id)
            ->pluck('token', 'student_id')
            ->toArray();
        $registeredIds = array_keys($registeredData);

        // Build query for members - ALWAYS filter by batch
        $query = students::where('Status', 1)->where('Batch', $batch);
        
        // Apply keyword search if provided
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('FullName', 'like', "%$keyword%")
                  ->orWhere('PhoneNumber', 'like', "%$keyword%")
                  ->orWhere('UserId', 'like', "%$keyword%");
            });
        }
        
        $members = $query->orderBy('FullName', 'asc')
            ->get(['id', 'FullName', 'Batch', 'UserId', 'PhoneNumber', 'FilePath']);

        // Add is_registered flag to each member
        $members = $members->map(function($member) use ($registeredIds, $registeredData) {
            $member->is_registered = in_array($member->id, $registeredIds);
            $member->token = $registeredData[$member->id] ?? null;
            return $member;
        });

        // Count registered members for this specific batch/query
        $registeredCount = $members->where('is_registered', true)->count();

        return response()->json([
            'members' => $members,
            'is_admin' => $isAdmin,
            'user_batch' => $userBatch,
            'registered_count' => $registeredCount,
        ]);
    }

    /**
     * Bulk Payment for BR/Admin
     */
    public function bulkPayment(Request $request, $id)
    {
        $loggeduserinfo = students::where('id', '=', session('Userlog'))->first();
        if (!$loggeduserinfo || !in_array($loggeduserinfo->br_status, [1, 2])) {
            return redirect()->back()->with(['success' => 'Unauthorized access']);
        }

        $event = Event::with('activeFields')->findOrFail($id);

        // Only allow bulk registration for category 1 events (not ID Card)
        if ($event->category != '1') {
            return redirect()->back()->with(['success' => 'Bulk registration is only available for Event type']);
        }

        // If payment is not required, redirect to free bulk registration
        if (!$event->is_payment_required) {
            return $this->bulkFreeRegister($request, $id);
        }

        $request->validate([
            'members' => 'required|array|min:1',
            'members.*.id' => 'required|integer',
            'members.*.guest_count' => 'nullable|integer|min:0',
            'total_amount' => 'required|numeric|min:1',
        ]);

        $members = $request->input('members');
        
        // Store bulk registration data in session
        session([
            'bulk_registration' => [
                'event_id' => $id,
                'members' => $members,
                'registered_by' => $loggeduserinfo->id,
                'total_amount' => $request->input('total_amount'),
            ]
        ]);

        // Use the first member as the payer for payment gateway display
        $firstMemberId = $members[0]['id'];
        $payer = students::findOrFail($firstMemberId);

        $info = array(
            'currency' => "BDT",
            'amount' => $request->input('total_amount'),
            'order_id' => 'BULK-' . $loggeduserinfo->UserId . '-' . time(),
            'discsount_amount' => 0,
            'disc_percent' => 0,
            'client_ip' => "reg.ex-students-sghs.org",
            'customer_name' => $loggeduserinfo->FullName,
            'customer_phone' => $loggeduserinfo->PhoneNumber,
            'customer_email' => $loggeduserinfo->Email ?? 'bulk@ex-students-sghs.org',
            'customer_address' => "Dhaka",
            'customer_city' => "Dhaka",
            'customer_state' => "Dhaka",
            'customer_postcode' => "1212",
            'customer_country' => "BD",
            'value1' => 'bulk',
            'value2' => 'Event',
            'value3' => $id,
            'value4' => 'Bulk registration by ' . $loggeduserinfo->FullName,
        );
        
        // Log payment initiation before redirecting to ShurjoPay
        try {
            PaymentLog::create([
                'student_id' => $loggeduserinfo->id,
                'order_id' => 'INITIATED-BULK-' . $loggeduserinfo->UserId . '-' . time(),
                'full_name' => $loggeduserinfo->FullName,
                'phone_number' => $loggeduserinfo->PhoneNumber,
                'email' => $loggeduserinfo->Email,
                'batch' => $loggeduserinfo->Batch,
                'amount' => $request->input('total_amount'),
                'payment_status' => 'initiated',
                'payment_type' => 'event',
                'event_id' => $id,
                'registration_created' => false,
            ]);
        } catch (\Exception $e) {
            \Log::warning('Pre-checkout log failed: ' . $e->getMessage());
        }

        $bulkPayer = $loggeduserinfo;
        return $this->startEventCheckout($request, $bulkPayer, $event, (float) $request->input('total_amount'), $info, [
            'mode' => 'bulk',
            'registered_by' => $loggeduserinfo->id,
            'members' => $members,
        ]);
    }

    /**
     * Bulk Free Registration for BR/Admin
     */
    public function bulkFreeRegister(Request $request, $id)
    {
        $loggeduserinfo = students::where('id', '=', session('Userlog'))->first();
        if (!$loggeduserinfo || !in_array($loggeduserinfo->br_status, [1, 2])) {
            return redirect()->back()->with(['success' => 'Unauthorized access']);
        }

        $event = Event::with('activeFields')->findOrFail($id);

        // Only allow bulk registration for category 1 events (not ID Card)
        if ($event->category != '1') {
            return redirect()->back()->with(['success' => 'Bulk registration is only available for Event type']);
        }

        $request->validate([
            'members' => 'required|array|min:1',
            'members.*.id' => 'required|integer',
            'members.*.guest_count' => 'nullable|integer|min:0',
        ]);

        $members = $request->input('members');
        $successCount = 0;
        $failedCount = 0;
        $failedNames = [];

        foreach ($members as $memberData) {
            $student = students::find($memberData['id']);
            if (!$student) {
                $failedCount++;
                continue;
            }

            // Check for duplicate registration
            $existing = EventRegistration::where('event_id', $event->id)
                ->where('student_id', $student->id)
                ->first();
            if ($existing) {
                $failedCount++;
                $failedNames[] = $student->FullName . ' (already registered)';
                continue;
            }

            $guestCount = intval($memberData['guest_count'] ?? 0);
            
            $registration = EventRegistration::create([
                'event_id' => $event->id,
                'student_id' => $student->id,
                'guest_count' => $guestCount,
                'total_amount' => 0,
                'payment_status' => 'free',
                'created_by' => $loggeduserinfo->id,
            ]);

            if ($registration) {
                $successCount++;
                // Send SMS/Email to each registered member
                $this->send_sms($student, $event, $registration);
            } else {
                $failedCount++;
                $failedNames[] = $student->FullName;
            }
        }

        return view('success_page', [
            'type' => 'bulk_free',
            'event_title' => $event->title,
            'success_count' => $successCount,
            'failed_count' => $failedCount,
            'failed_names' => $failedNames,
            'registered_by' => $loggeduserinfo->FullName,
            'event' => $event,
        ]);
    }

    /**
     * Process Bulk Payment Callback (called from verifyPayment)
     */
    public function processBulkPayment($event, $info, $loggeduserinfo)
    {
        $bulkData = session('bulk_registration');
        if (!$bulkData || $bulkData['event_id'] != $event->id) {
            return null;
        }

        $members = $bulkData['members'];
        $registeredBy = $bulkData['registered_by'];
        $totalAmount = floatval($info[0]->amount);
        $amountPerMember = count($members) > 0 ? $totalAmount / count($members) : 0;
        
        $successCount = 0;
        $registrations = [];

        foreach ($members as $memberData) {
            $student = students::find($memberData['id']);
            if (!$student) continue;

            // Check for duplicate
            $existing = EventRegistration::where('event_id', $event->id)
                ->where('student_id', $student->id)
                ->first();
            if ($existing) continue;

            $guestCount = intval($memberData['guest_count'] ?? 0);
            $memberAmount = $event->registration_fee + ($guestCount * ($event->guest_fee ?? 0));
            
            $registration = EventRegistration::create([
                'event_id' => $event->id,
                'student_id' => $student->id,
                'guest_count' => $guestCount,
                'total_amount' => $memberAmount,
                'payment_status' => 'paid',
                'created_by' => $registeredBy,
            ]);

            if ($registration) {
                $successCount++;
                $registrations[] = $registration;
                // Send SMS/Email
                $this->send_sms($student, $event, $registration);
            }
        }

        // Clear bulk session
        session()->forget('bulk_registration');

        return [
            'success_count' => $successCount,
            'registrations' => $registrations,
        ];
    }

    /**
     * Verify Registration Portal - Main Page
     */
    public function verifyRegistrationPage()
    {
        // If user is logged in, show their tokens directly without OTP
        $loggedInUserId = session('Userlog');
        if ($loggedInUserId) {
            $student = students::find($loggedInUserId);
            if ($student) {
                $registrations = EventRegistration::with(['event'])
                    ->where('student_id', $loggedInUserId)
                    ->whereNotNull('token')
                    ->where('token', '!=', '')
                    ->whereHas('event', function($query) {
                        $query->where('category', 1)
                              ->where('is_active', true);
                    })
                    ->orderBy('created_at', 'desc')
                    ->get();

                // Store verified session for viewing/downloading tokens
                session(['verified_student_id' => $loggedInUserId]);

                return view('verify_registration', [
                    'loggedInStudent' => [
                        'name' => $student->FullName,
                        'phone' => $student->PhoneNumber,
                        'batch' => $student->Batch ?? 'N/A',
                    ],
                    'loggedInRegistrations' => $registrations->map(function($reg) {
                        return [
                            'id' => $reg->id,
                            'token' => $reg->token,
                            'event_title' => $reg->event->title ?? 'Unknown Event',
                            'event_date' => $reg->event ? \Carbon\Carbon::parse($reg->event->from_date)->format('d M Y, h:i A') : null,
                            'event_place' => $reg->event->place ?? null,
                            'guest_count' => $reg->guest_count ?? 0,
                            'total_amount' => $reg->total_amount ?? 0,
                            'payment_status' => ucfirst($reg->payment_status ?? 'N/A'),
                            'registered_at' => $reg->created_at->format('d M Y'),
                            'token_downloaded' => !empty($reg->token_downloaded_at),
                        ];
                    })->toArray(),
                ]);
            }
        }

        return view('verify_registration');
    }

    /**
     * Send OTP for verification
     */
    public function sendVerificationOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:11|max:15',
        ]);

        $phone = $request->input('phone');
        
        // Find student by phone
        $student = students::where('PhoneNumber', 'LIKE', '%' . substr($phone, -11))->first();
        
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'No registration found with this phone number.'
            ]);
        }

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store OTP in session with expiry (5 minutes)
        session([
            'verify_otp' => $otp,
            'verify_phone' => $phone,
            'verify_student_id' => $student->id,
            'verify_otp_expiry' => now()->addMinutes(5),
        ]);

        // Send OTP via SMS
        $this->sendOtpSms($phone, $otp);

        // Send OTP via Email if available
        if ($student->Email) {
            $this->sendOtpEmail($student->Email, $student->FullName, $otp);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to your phone' . ($student->Email ? ' and email' : '') . '.',
            'has_email' => !empty($student->Email),
        ]);
    }

    /**
     * Verify OTP and show registrations
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $inputOtp = $request->input('otp');
        $storedOtp = session('verify_otp');
        $expiry = session('verify_otp_expiry');
        $studentId = session('verify_student_id');

        if (!$storedOtp || !$expiry || !$studentId) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please request a new OTP.'
            ]);
        }

        if (now()->isAfter($expiry)) {
            session()->forget(['verify_otp', 'verify_phone', 'verify_student_id', 'verify_otp_expiry']);
            return response()->json([
                'success' => false,
                'message' => 'OTP has expired. Please request a new one.'
            ]);
        }

        if ($inputOtp !== $storedOtp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP. Please try again.'
            ]);
        }

        // OTP verified - get registrations for ACTIVE events only with valid tokens
        $student = students::find($studentId);
        $registrations = EventRegistration::with(['event'])
            ->where('student_id', $studentId)
            ->whereNotNull('token')
            ->where('token', '!=', '')
            ->whereHas('event', function($query) {
                $query->where('category', 1)  // Only Event category
                      ->where('is_active', true); // Only ACTIVE events
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Clear OTP session
        session()->forget(['verify_otp', 'verify_phone', 'verify_student_id', 'verify_otp_expiry']);
        
        // Store verified session for viewing tokens
        session(['verified_student_id' => $studentId]);

        return response()->json([
            'success' => true,
            'student' => [
                'name' => $student->FullName,
                'phone' => $student->PhoneNumber,
                'batch' => $student->Batch ?? 'N/A',
            ],
            'registrations' => $registrations->map(function($reg) {
                return [
                    'id' => $reg->id,
                    'token' => $reg->token,
                    'event_title' => $reg->event->title ?? 'Unknown Event',
                    'event_date' => $reg->event ? \Carbon\Carbon::parse($reg->event->from_date)->format('d M Y, h:i A') : null,
                    'event_place' => $reg->event->place ?? null,
                    'guest_count' => $reg->guest_count ?? 0,
                    'total_amount' => $reg->total_amount ?? 0,
                    'payment_status' => ucfirst($reg->payment_status ?? 'N/A'),
                    'registered_at' => $reg->created_at->format('d M Y'),
                    'token_downloaded' => !empty($reg->token_downloaded_at),
                ];
            }),
        ]);
    }

    /**
     * Record token download
     */
    public function recordTokenDownload(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|integer',
        ]);

        $studentId = session('verified_student_id');
        if (!$studentId) {
            return response()->json(['success' => false, 'message' => 'Session expired'], 401);
        }

        $registration = EventRegistration::where('id', $request->registration_id)
            ->where('student_id', $studentId)
            ->first();

        if (!$registration) {
            return response()->json(['success' => false, 'message' => 'Registration not found'], 404);
        }

        if (empty($registration->token_downloaded_at)) {
            $registration->token_downloaded_at = now();
            $registration->save();
        }

        return response()->json(['success' => true]);
    }

    /**
     * Verify token directly (from QR code)
     */
    public function verifyToken($token)
    {
        $registration = EventRegistration::with(['event', 'student'])
            ->where('token', $token)
            ->first();

        if (!$registration) {
            return view('verify_token_result', [
                'valid' => false,
                'message' => 'Invalid token. Registration not found.',
            ]);
        }

        return view('verify_token_result', [
            'valid' => true,
            'registration' => $registration,
            'student' => $registration->student,
            'event' => $registration->event,
        ]);
    }

    /**
     * Send OTP via SMS
     */
    private function sendOtpSms($phone, $otp)
    {
        try {
            $url = "http://bulksmsbd.net/api/smsapi";
            $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
            $senderid = "8809617612499";  // Fixed: was using wrong sender ID
            $message = "Your verification code is: " . $otp . "\nValid for 5 minutes.\n\n-EXSGHS";

            // Clean phone number - remove spaces, dashes
            $phone = preg_replace('/[^0-9]/', '', $phone);
            
            \Log::info('OTP SMS attempt - Phone: ' . $phone . ', OTP: ' . $otp);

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
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            \Log::info('OTP SMS Response - HTTP: ' . $httpCode . ', Response: ' . $response . ', Error: ' . $error);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('OTP SMS Exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send OTP via Email
     */
    private function sendOtpEmail($email, $name, $otp)
    {
        try {
            \Mail::raw("Dear {$name},\n\nYour verification code is: {$otp}\n\nThis code is valid for 5 minutes.\n\nBest regards,\nEX-SGHS", function($message) use ($email, $name) {
                $message->to($email, $name)
                    ->subject('Verification Code - EX-SGHS');
            });
        } catch (\Exception $e) {
            // Log error silently
            \Log::error('Failed to send OTP email: ' . $e->getMessage());
        }
    }
    
    /**
     * ID Card Reapply Page
     */
    public function idCardReapplyPage()
    {
        // Check if user is logged in
        $loggedInUser = null;
        if (session()->has('Userlog')) {
            $loggedInUser = students::find(session()->get('Userlog'));
        }
        
        return view('idcard.reapply', compact('loggedInUser'));
    }
    
    /**
     * Verify phone and check membership for ID card reapply
     */
    public function idCardReapplyVerify(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:11|max:15',
        ]);
        
        $phone = $request->input('phone');
        
        // Find student by phone
        $student = students::where('PhoneNumber', 'LIKE', '%' . substr($phone, -11))->first();
        
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'No membership found with this phone number. Only registered members can reapply for ID card.'
            ]);
        }
        
        // Check if student has status = 1 (verified/paid membership)
        if ($student->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Your membership is not active. Please complete your membership registration first.'
            ]);
        }
        
        // Check if there's already a pending application
        $existingApplication = \App\Models\IdCardApplication::where('student_id', $student->id)
            ->where('payment_status', 'paid')
            ->where('application_status', 'pending')
            ->first();
            
        if ($existingApplication) {
            return response()->json([
                'success' => false,
                'message' => 'You already have a pending ID card application. Please wait for it to be processed.'
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Membership verified! You can proceed to payment.',
            'student' => [
                'id' => $student->id,
                'user_id' => $student->UserId,
                'name' => $student->FullName,
                'batch' => $student->Batch,
                'phone' => $student->PhoneNumber,
            ]
        ]);
    }
    
    /**
     * Process ID card reapply payment
     */
    public function idCardReapplyPayment(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer',
        ]);
        
        $student = students::find($request->input('student_id'));
        
        if (!$student) {
            return redirect()->route('idcard.reapply')->with('error', 'Student not found.');
        }
        
        $gateway = app(PaymentGatewaySelector::class)->current();
        if ($gateway === null) {
            return redirect()->route('payment_error_page', [
                'error_title' => 'Payment gateway unavailable',
                'error_message' => 'No online payment gateway is enabled. Please contact the administrator.',
            ]);
        }

        $amount = 100; // Fixed fee for ID card reapply
        
        // Create application record
        $application = \App\Models\IdCardApplication::create([
            'student_id' => $student->id,
            'user_id' => $student->UserId,
            'phone' => $student->PhoneNumber,
            'name' => $student->FullName,
            'amount' => $amount,
            'order_id' => null,
            'payment_status' => 'pending',
            'application_status' => 'pending',
        ]);
        
        $orderId = $gateway === 'metasoft'
            ? 'EXSGHS-IDCARD-'.$application->id.'-'.bin2hex(random_bytes(8))
            : 'IDCARD-'.$student->UserId.'-'.time();
        $application->update(['order_id' => $orderId]);

        $info = array(
            'currency' => "BDT",
            'amount' => $amount,
            'order_id' => $orderId,
            'discsount_amount' => 0,
            'disc_percent' => 0,
            'client_ip' => $request->ip(),
            'customer_name' => $student->FullName,
            'customer_phone' => $student->PhoneNumber,
            'customer_email' => $student->Email ?? 'member@ex-students-sghs.org',
            'customer_address' => $student->PresentAddress ?? 'Satkhira',
            'customer_city' => 'Satkhira',
            'customer_state' => 'Khulna',
            'customer_postcode' => '9400',
            'customer_country' => 'BD',
            'value1' => 'IDCardReapply',
            'value2' => 'IDCardReapply',
            'value3' => $application->id,
            'value4' => $student->UserId,
        );
        
        if ($gateway === 'metasoft') {
            try {
                return app(\App\Services\MetaSoftPaymentFlow::class)->start(
                    'idcard_reapply',
                    (float) $amount,
                    ['name' => $student->FullName, 'email' => $student->Email, 'phone' => $student->PhoneNumber],
                    ['application_id' => $application->id],
                    'EX-SGHS ID card reissue',
                    'metasoft.membership.return',
                    $orderId
                );
            } catch (\Throwable $exception) {
                $application->update(['payment_status' => 'failed', 'remark' => $exception->getMessage()]);
                \Log::error('MetaSoft ID card reapply checkout failed', ['application_id' => $application->id, 'error' => $exception->getMessage()]);

                return redirect()->route('payment_error_page', [
                    'error_title' => 'Payment gateway unavailable',
                    'error_message' => $exception->getMessage(),
                ]);
            }
        }

        try {
            $checkout = app(ShurjoPayRegistrationService::class)->createCheckout(
                $info,
                route('idcard.reapply.callback'),
                route('payment_error_page')
            );

            return redirect()->away($checkout['checkout_url']);
        } catch (\Throwable $exception) {
            $application->update(['payment_status' => 'failed', 'remark' => $exception->getMessage()]);
            \Log::error('ShurjoPay ID card reapply checkout failed', ['application_id' => $application->id, 'error' => $exception->getMessage()]);

            return redirect()->route('payment_error_page', [
                'error_title' => 'Payment gateway unavailable',
                'error_message' => $exception->getMessage(),
            ]);
        }
    }
    
    /**
     * ID Card Reapply Payment Callback
     */
    public function idCardReapplyCallback(Request $request)
    {
        $order_id = $request->input('order_id');
        
        if (!$order_id) {
            return redirect()->route('idcard.reapply')->with('error', 'Invalid payment response.');
        }
        
        try {
            $application = \App\Models\IdCardApplication::where('order_id', $order_id)->first();
            if (!$application) {
                return redirect()->route('idcard.reapply')->with('error', 'Application not found.');
            }

            $verified = json_decode(app(ShurjoPayRegistrationService::class)->verify((string) $order_id), true);
            $payment = $verified[0] ?? [];
            $success = (string) ($payment['sp_code'] ?? '') === '1000'
                || strtolower((string) ($payment['bank_status'] ?? '')) === 'success'
                || strtolower((string) ($payment['sp_massage'] ?? '')) === 'success';

            if ($success) {
                $this->completeIdCardReapplyPayment($application);

                return redirect()->route('idcard.reapply.success')->with('application_id', $application->id);
            }

            $application->update([
                'payment_status' => 'failed',
                'remark' => 'Payment failed: '.($payment['sp_message'] ?? $payment['sp_massage'] ?? 'Unknown error'),
            ]);

            return redirect()->route('idcard.reapply')->with('error', 'Payment failed. Please try again.');
        } catch (\Exception $e) {
            \Log::error('ID Card Reapply Callback Error: ' . $e->getMessage());
        }
        
        return redirect()->route('idcard.reapply')->with('error', 'Payment verification failed.');
    }

    private function completeIdCardReapplyPayment(\App\Models\IdCardApplication $application): void
    {
        if ($application->payment_status !== 'paid') {
            $application->update(['payment_status' => 'paid']);
            $this->sendIdCardReapplySms($application);
        }
    }
    
    /**
     * ID Card Reapply Success Page
     */
    public function idCardReapplySuccess()
    {
        $applicationId = session('application_id');
        $application = null;
        
        if ($applicationId) {
            $application = \App\Models\IdCardApplication::with('student')->find($applicationId);
        }
        
        return view('idcard.reapply_success', compact('application'));
    }
    
    /**
     * Send SMS notification for ID card reapply
     */
    private function sendIdCardReapplySms($application)
    {
        try {
            $url = "http://bulksmsbd.net/api/smsapi";
            $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
            $senderid = "8809617612499";
            
            $message = "Dear " . $application->name . ",\nYour ID Card reapply request has been submitted successfully. Your new ID card will be generated soon.\n\n-EXSGHS";
            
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
        } catch (\Exception $e) {
            \Log::error('ID Card Reapply SMS failed: ' . $e->getMessage());
        }
    }
}
