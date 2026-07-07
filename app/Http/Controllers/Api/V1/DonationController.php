<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user('sanctum');

        $donations = Donation::where('phone', $student->PhoneNumber)
            ->orderByDesc('created_at')
            ->paginate(15);

        $donations->getCollection()->transform(function ($donation) {
            return [
                'id' => $donation->id,
                'name' => $donation->name,
                'category' => $donation->category,
                'purpose' => $donation->purpose,
                'donation_amount' => (float) $donation->donation_amount,
                'payment_status' => $donation->payment_status,
                'payment_method' => $donation->payment_method,
                'remarks' => $donation->remarks,
                'created_at' => $donation->created_at,
            ];
        });

        return response()->json([
            'success' => true,
            'donations' => $donations,
        ]);
    }

    public function store(Request $request)
    {
        $student = $request->user('sanctum');

        $request->validate([
            'category' => 'required|string',
            'purpose' => 'nullable|string',
            'donation_amount' => 'required|numeric|min:1',
            'remarks' => 'nullable|string',
        ]);

        $donation = Donation::create([
            'batch' => $student->Batch,
            'name' => $student->FullName,
            'phone' => $student->PhoneNumber,
            'email' => $student->Email,
            'category' => $request->category,
            'purpose' => $request->purpose,
            'donation_amount' => $request->donation_amount,
            'remarks' => $request->remarks,
            'payment_status' => 0,
            'student_id' => $student->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Donation request created. Please complete the payment.',
            'donation' => [
                'id' => $donation->id,
                'amount' => (float) $donation->donation_amount,
            ],
            'payment_required' => true,
            'payment_info' => [
                'amount' => $request->donation_amount,
                'customer_name' => $student->FullName,
                'customer_phone' => $student->PhoneNumber,
                'customer_email' => $student->Email,
                'order_id' => $student->UserId,
            ],
        ]);
    }
}
