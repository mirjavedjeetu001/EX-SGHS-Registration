<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\students;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Helpers\ImageCompressor;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'PhoneNumber' => 'required',
            'password' => 'required',
        ]);

        $student = students::where('PhoneNumber', $request->PhoneNumber)->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'We do not recognize your phone number',
            ], 404);
        }

        if ($request->password != $student->password) {
            return response()->json([
                'success' => false,
                'message' => 'Incorrect password',
            ], 401);
        }

        if ($student->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Your registration is not complete. Please complete your payment first.',
            ], 403);
        }

        $token = $student->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $this->formatUser($student),
        ]);
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'PhoneNumber' => 'required|string|min:11',
        ]);

        $student = students::where('PhoneNumber', $request->PhoneNumber)->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'We do not recognize your phone number',
            ], 404);
        }

        if ($student->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Your registration is not complete. Please complete your payment first.',
            ], 403);
        }

        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(5);

        DB::table('otp_verifications')->where('phone', $request->PhoneNumber)->delete();

        DB::table('otp_verifications')->insert([
            'phone' => $request->PhoneNumber,
            'otp_code' => $otpCode,
            'expires_at' => $expiresAt,
            'is_verified' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $smsEnabled = Setting::get('sms_enabled', true);
        if (!$smsEnabled) {
            return response()->json([
                'success' => false,
                'message' => 'SMS service is currently disabled. Please contact admin.',
            ], 503);
        }

        $apiKey = Setting::get('sms_api_key', '7Jq0TiUNZ7N4kEaaXLCy');
        $senderId = Setting::get('sms_sender_id', '8809617612499');
        $message = "Your EX-SGHS verification code is: {$otpCode}. Valid for 5 minutes. Do not share this code with anyone.";

        try {
            Http::asForm()->post('http://bulksmsbd.net/api/smsapi', [
                'api_key' => $apiKey,
                'senderid' => $senderId,
                'number' => $request->PhoneNumber,
                'message' => $message,
                'type' => 'text',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'OTP sent to your phone number.',
                'expires_in' => 300,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again later.',
            ], 500);
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'PhoneNumber' => 'required|string|min:11',
            'otp' => 'required|string|size:6',
        ]);

        $otpRecord = DB::table('otp_verifications')
            ->where('phone', $request->PhoneNumber)
            ->where('otp_code', $request->otp)
            ->where('is_verified', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otpRecord) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP. Please request a new one.',
            ], 401);
        }

        DB::table('otp_verifications')
            ->where('id', $otpRecord->id)
            ->update(['is_verified' => true, 'updated_at' => now()]);

        $student = students::where('PhoneNumber', $request->PhoneNumber)->first();

        if (!$student || $student->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Account not found or not active.',
            ], 404);
        }

        $token = $student->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $this->formatUser($student),
        ]);
    }

    public function register(Request $request)
    {
        $registrationEnabled = Setting::get('registration_enabled', true);
        if (!$registrationEnabled) {
            return response()->json([
                'success' => false,
                'message' => 'Membership registration is currently closed.',
            ], 403);
        }

        $request->validate([
            'FullName' => 'required|string|min:2|max:200',
            'Batch' => 'required|integer',
            'shift' => 'required|string',
            'PhoneNumber' => 'required|string|min:11',
            'Email' => 'required|email',
            'Profession' => 'required|string',
            'ProfessionDetails' => 'required|string|max:250',
            'BloodGroup' => 'required|string',
            'DoB' => 'required|date',
            'PresentAddress' => 'required|string',
            'ParmanentAddress' => 'required|string',
            'Amount' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:4024',
        ]);

        $existingCompleted = students::where('PhoneNumber', $request->PhoneNumber)
            ->where('status', 1)
            ->first();
        if ($existingCompleted) {
            return response()->json([
                'success' => false,
                'message' => 'This phone number is already registered with a completed membership!',
            ], 409);
        }

        $existingIncomplete = students::where('PhoneNumber', $request->PhoneNumber)
            ->where('status', 0)
            ->first();
        if ($existingIncomplete) {
            if ($existingIncomplete->FilePath) {
                $oldPhoto = 'Uploads/' . $existingIncomplete->FilePath;
                if (File::exists($oldPhoto)) {
                    File::delete($oldPhoto);
                }
            }
            $existingIncomplete->delete();
        }

        $batchcount = students::where('Batch', $request->Batch)->max('sl') + 1;

        $student = new students();
        $student->Batch = $request->Batch;
        $student->shift = $request->shift;
        $student->FullName = $request->FullName;
        $student->PhoneNumber = $request->PhoneNumber;
        $student->Email = $request->Email;
        $student->Profession = $request->Profession;
        $student->ProfessionDetails = $request->ProfessionDetails;
        $student->BloodGroup = $request->BloodGroup;
        $student->DoB = $request->DoB;
        $student->PresentAddress = $request->PresentAddress;
        $student->ParmanentAddress = $request->ParmanentAddress;
        $student->Product = Setting::get('registration_product', 'ID Card');
        $student->Size = 'n/a';
        $student->Amount = $request->Amount;
        $student->Notes = 'n/a';
        $student->AmountExt = 0;
        $student->status = 0;
        $student->sl = $batchcount;
        $student->UserId = 'n/a';
        $student->password = 'n/a';

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $ext = Str::lower($file->getClientOriginalExtension());
            $filename = $request->PhoneNumber . '.' . $ext;
            ImageCompressor::compressAndMove($file, 'Uploads/', $filename);
            $student->FilePath = $filename;
        }

        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Registration submitted. Please complete the payment to activate your membership.',
            'student_id' => $student->id,
            'amount' => $student->Amount,
            'payment_required' => true,
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'PhoneNumber' => 'required',
        ]);

        $student = students::where('PhoneNumber', $request->PhoneNumber)->first();

        if (!$student || $student->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Phone number not valid!',
            ], 404);
        }

        $smsEnabled = Setting::get('sms_enabled', true);
        if (!$smsEnabled) {
            return response()->json([
                'success' => false,
                'message' => 'SMS service is currently disabled. Please contact admin.',
            ], 503);
        }

        $apiKey = Setting::get('sms_api_key', '7Jq0TiUNZ7N4kEaaXLCy');
        $senderId = Setting::get('sms_sender_id', '8809617612499');
        $message = "Dear, " . $student->FullName . "\nYour login information is.\nUser ID: " . $student->PhoneNumber . "\nYour Password is: " . $student->password;

        try {
            $response = Http::asForm()->post('http://bulksmsbd.net/api/smsapi', [
                'api_key' => $apiKey,
                'senderid' => $senderId,
                'number' => $student->PhoneNumber,
                'message' => $message,
                'type' => 'text',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password sent to your phone via SMS!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send SMS. Please try again later.',
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        $request->user('sanctum')->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);
    }

    public function me(Request $request)
    {
        $student = $request->user('sanctum');

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'user' => $this->formatUser($student),
        ]);
    }

    private function formatUser($student)
    {
        $photoUrl = null;
        if ($student->FilePath) {
            $photoUrl = url('Uploads/' . $student->FilePath);
        }

        return [
            'id' => $student->id,
            'UserId' => $student->UserId,
            'FullName' => $student->FullName,
            'Batch' => $student->Batch,
            'shift' => $student->shift,
            'PhoneNumber' => $student->PhoneNumber,
            'Email' => $student->Email,
            'Profession' => $student->Profession,
            'ProfessionDetails' => $student->ProfessionDetails,
            'BloodGroup' => $student->BloodGroup,
            'DoB' => $student->DoB,
            'PresentAddress' => $student->PresentAddress,
            'ParmanentAddress' => $student->ParmanentAddress,
            'Product' => $student->Product,
            'Size' => $student->Size,
            'Amount' => $student->Amount,
            'AmountExt' => $student->AmountExt,
            'br_status' => $student->br_status,
            'status' => $student->status,
            'photo_url' => $photoUrl,
            'created_at' => $student->created_at,
        ];
    }
}
