<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FcmToken;
use Illuminate\Http\Request;

class FcmController extends Controller
{
    public function storeToken(Request $request)
    {
        $student = $request->user('sanctum');

        $request->validate([
            'token' => 'required|string|min:10',
            'device_type' => 'nullable|in:android,ios',
        ]);

        FcmToken::updateOrCreate(
            ['token' => $request->token],
            [
                'student_id' => $student->id,
                'device_type' => $request->input('device_type', 'android'),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'FCM token registered',
        ]);
    }

    public function removeToken(Request $request)
    {
        $student = $request->user('sanctum');

        $request->validate([
            'token' => 'required|string',
        ]);

        FcmToken::where('student_id', $student->id)
            ->where('token', $request->token)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'FCM token removed',
        ]);
    }
}
