<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\students;
use App\Models\Donation;
use App\Models\EventRegistration;
use App\Models\IdCardApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Helpers\ImageCompressor;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $student = $request->user('sanctum');

        return response()->json([
            'success' => true,
            'user' => $this->formatUser($student),
        ]);
    }

    public function update(Request $request)
    {
        $student = $request->user('sanctum');

        $request->validate([
            'FullName' => 'sometimes|string|min:2|max:200',
            'Profession' => 'sometimes|string',
            'ProfessionDetails' => 'sometimes|string|max:250',
            'BloodGroup' => 'sometimes|string',
            'DoB' => 'sometimes|date',
            'PresentAddress' => 'sometimes|string',
            'ParmanentAddress' => 'sometimes|string',
            'Email' => 'sometimes|email',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:4024',
        ]);

        $fillable = ['FullName', 'Profession', 'ProfessionDetails', 'BloodGroup', 'DoB', 'PresentAddress', 'ParmanentAddress', 'Email'];
        foreach ($fillable as $field) {
            if ($request->has($field)) {
                $student->$field = $request->$field;
            }
        }

        if ($request->hasFile('photo')) {
            if ($student->FilePath) {
                $oldPhoto = 'Uploads/' . $student->FilePath;
                if (File::exists($oldPhoto)) {
                    File::delete($oldPhoto);
                }
            }
            $file = $request->file('photo');
            $ext = Str::lower($file->getClientOriginalExtension());
            $filename = $student->PhoneNumber . '.' . $ext;
            ImageCompressor::compressAndMove($file, 'Uploads/', $filename);
            $student->FilePath = $filename;
        }

        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $this->formatUser($student),
        ]);
    }

    public function dashboard(Request $request)
    {
        $student = $request->user('sanctum');

        $donations = Donation::where('payment_status', 1)
            ->where('phone', $student->PhoneNumber)
            ->get();

        $eventRegistrations = EventRegistration::with('event')
            ->where('student_id', $student->id)
            ->where('payment_status', '!=', 'pending')
            ->get();

        $paymentHistory = collect();

        if ($student->Amount > 0) {
            $paymentHistory->push([
                'type' => 'registration',
                'title' => 'Registration Fee',
                'amount' => (float) $student->Amount,
                'date' => $student->created_at,
                'status' => 'paid',
            ]);
        }

        if ($student->AmountExt > 0) {
            $paymentHistory->push([
                'type' => 'registration_donation',
                'title' => 'Registration Donation',
                'amount' => (float) $student->AmountExt,
                'date' => $student->created_at,
                'status' => 'paid',
            ]);
        }

        foreach ($donations as $donation) {
            $paymentHistory->push([
                'type' => 'donation',
                'title' => $donation->category,
                'amount' => (float) $donation->donation_amount,
                'date' => $donation->created_at,
                'status' => 'paid',
                'purpose' => $donation->purpose,
            ]);
        }

        foreach ($eventRegistrations as $eventReg) {
            $paymentHistory->push([
                'type' => 'event',
                'title' => $eventReg->event->title ?? 'Event Registration',
                'amount' => (float) ($eventReg->total_amount ?? 0),
                'date' => $eventReg->created_at,
                'status' => $eventReg->payment_status,
                'donation_amount' => (float) ($eventReg->donation_amount ?? 0),
                'token' => $eventReg->token,
            ]);
        }

        $idcardApplications = IdCardApplication::where('student_id', $student->id)
            ->where('payment_status', 'paid')
            ->get();
        foreach ($idcardApplications as $app) {
            $paymentHistory->push([
                'type' => 'idcard_reapply',
                'title' => 'ID Card Reapply',
                'amount' => (float) $app->amount,
                'date' => $app->created_at,
                'status' => $app->application_status == 'generated' ? 'completed' : 'pending',
            ]);
        }

        $paymentHistory = $paymentHistory->sortByDesc('date')->values();

        $idCardUrl = $this->findIdCardUrl($student->UserId);

        $stats = [
            'total_donations' => $donations->sum('donation_amount'),
            'total_events' => $eventRegistrations->count(),
            'total_payments' => $paymentHistory->count(),
            'member_id' => $student->UserId,
            'batch' => $student->Batch,
            'br_status' => $student->br_status,
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'payment_history' => $paymentHistory,
            'id_card_url' => $idCardUrl,
        ]);
    }

    public function idCard(Request $request)
    {
        $student = $request->user('sanctum');
        $idCardUrl = $this->findIdCardUrl($student->UserId);

        if (!$idCardUrl) {
            return response()->json([
                'success' => false,
                'message' => 'ID card not found. Please contact admin to generate your ID card.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'id_card_url' => $idCardUrl,
        ]);
    }

    private function findIdCardUrl($userId)
    {
        $idCardDir = public_path('idcard');
        if (File::isDirectory($idCardDir)) {
            $folders = File::directories($idCardDir);
            foreach ($folders as $folder) {
                $cardPath = $folder . '/' . $userId . '.jpg';
                if (File::exists($cardPath)) {
                    $folderName = basename($folder);
                    return url('idcard/' . $folderName . '/' . $userId . '.jpg');
                }
            }
        }
        return null;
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
            'Amount' => (float) $student->Amount,
            'AmountExt' => (float) $student->AmountExt,
            'br_status' => $student->br_status,
            'status' => $student->status,
            'photo_url' => $photoUrl,
            'created_at' => $student->created_at,
        ];
    }
}
