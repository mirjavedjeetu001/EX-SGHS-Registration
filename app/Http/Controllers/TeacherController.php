<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Teacher;
use App\Helpers\ImageCompressor;


class TeacherController extends Controller
{
    function create_form()
    {
        return view('teacher.create');
    }

    //Teacher create
    function teacher_create(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|digits:11',
            'email' => 'required|email',
            'gender' => 'required',
            'present_address' => 'required|max:255',
            'permanent_address' => 'required|max:255',
            'position' => 'required',
            'teaching_years' => 'required',
            'status' => 'required',
            'sghs' => 'required',
            // 'batch' => $request->batch,
            'photo' => 'required|image|max:1024',
        ]);
        
            $teacher = new Teacher;
            $no = $request->phone;
            $teacher->name = $request->name;
            $teacher->phone = $request->phone;
            $teacher->email = $request->email;
            $teacher->gender =$request->gender;
            $teacher->present_address = $request->present_address;
            $teacher->permanent_address = $request->permanent_address;
            $teacher->position = $request->position;
            $teacher->teaching_years = $request->teaching_years;
            $teacher->status = $request->status;
            $teacher->sghs_status = $request->sghs;
            $teacher->batch = $request->batch;
            
            if($request->hasfile('photo')){
                $file = $request->file('photo');
                $extention = $file->getClientOriginalExtension();
                $filename = $no.'.'.$extention;
                ImageCompressor::compressAndMove($file, 'Uploads/teachers/', $filename);
                $teacher->picture = $filename;
            }
        $teacher->save();
        $last_inserted_phone = $teacher->phone;
        $last_inserted_name = $teacher->name;
        // $all_info = Teacher::all();

        if($last_inserted_phone != 0){

            
            //sms
            $url = "http://bulksmsbd.net/api/smsapi";
            $api_key = "7Jq0TiUNZ7N4kEaaXLCy";
            $senderid = "8809617612499";
            $number = $last_inserted_phone;
            $message = "Dear ".$last_inserted_name."\nYour data has been stored to our database. Thank you.\nTeacher List: https://reg.ex-students-sghs.org/public/teacher/view\n-EX SGHS";
        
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
        return redirect(route('public_teacher'));
    }

    function success_message()
    {
        return view('teacher.success');
    }
    
    //public teacher view
    function public_teacher(){
        $all_teachers = Teacher::orderBy('status', 'ASC')->get();
        return view('teacher.public_teacher_view', compact('all_teachers'));
        
    }
    
}
