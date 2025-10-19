<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventPayment;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use App\Models\students;
use Illuminate\Support\Facades\DB;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;

class PublicController extends Controller
{
    public function batchwise_chart()
    {
        $result = DB::select(DB::raw("SELECT Batch,count(*) as Total from students where students.status = 1 group by Batch ORDER BY Batch DESC "));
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
        $events = Event::orderByDesc('sequence')->whereIsViewOnWeb(true)->paginate(5)->onEachSide(1);
        return view('event.index', compact('events'));
    }

    public function event($id)
    {
        $event = Event::whereIsViewOnWeb(true)->findOrFail($id);
        return view('event.single', compact('event'));
    }

    public function register($id)
    {
        $event = Event::whereIsViewOnWeb(true)->findOrFail($id);
        $sizes = ['M', 'L', 'XL', 'XXL'];
        return view('event.register', compact('event', 'sizes'));
    }

    public function search(Request $request, $id)
    {
        $request->validate([
            'mobile' => 'required|numeric|digits:11',
        ]);
        $event = Event::whereIsViewOnWeb(true)->findOrFail($id);
        $student = students::whereStatus(true)->where('PhoneNumber', $request->get('mobile'))->first();
        if (!$student) {
            $request->session()->forget('student_id');
            return redirect()->back()->with(['success' => 'please complete your membership registration']);
        }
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
        $sizes = ['M', 'L', 'XL', 'XXL'];
        return view('event.register', compact('event', 'sizes'));
    }

    public function payment(Request $request, $id)
    {
        
        $event = Event::whereIsViewOnWeb(true)->findOrFail($id);
        $request->validate([
            'student_id' => 'nullable|numeric',
            'registration_fee' => 'required|numeric|min:0',
            'size' => ['required_if:is_view_on_size,' . $event->is_view_on_size, 'nullable', 'string', 'min:1'],
            'remark' => 'nullable|string|min:0',
        ]);

        $student = students::whereStatus(true)->whereId($request->post('student_id'))->first();
        if (!$student) {
            return redirect()->back()->with(['success' => 'Student not found! please register as a student']);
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
            // 'value1' => $student->PhoneNumber,
            'value1' => $request->post('size'),
            'value2' => 'Event',
            'value3' => $id,
            'value4' => $request->post('remark'),
        );
        $shurjopay_service = new ShurjopayController();
        return $shurjopay_service->checkout($info);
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
            $student = students::where('UserId', '=', $info[0]->customer_order_id)->first();

            if ($info[0]->transaction_status == "Complete" || $info[0]->sp_massage == "Success") {
                EventRegistration::create([
                    'event_id' => $event->id,
                    'student_id' => $student->id,
                    'size' => $info[0]->value1,
                    'remark' => $info[0]->value4,
                ]);

                EventPayment::create([
                    'event_id' => $event->id,
                    'student_id' => $student->id,
                    'order_id' => $info[0]->order_id,
                    'amount' => $info[0]->amount,
                    'payment_status' => 'paid'
                ]);
                request()->session()->forget('student_id');
                $this->send_sms($student, $event);
                return view('success_page');
            } else {
                return redirect()->back()->with(['success' => 'Payment Not Done Yeat! Please register again']);
            }
        }
    }

    private function send_sms($student, $event)
    {
        $url = "http://bulksmsbd.net/api/smsapi";
        $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
        $senderid = "8809601004500";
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
}
