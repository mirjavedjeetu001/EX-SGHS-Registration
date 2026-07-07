<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\students;
use Illuminate\Http\Request;

class BatchmateController extends Controller
{
    public function search(Request $request)
    {
        $student = $request->user('sanctum');

        $request->validate([
            'batch' => 'nullable|integer',
            'name' => 'nullable|string|min:1',
            'phone' => 'nullable|string',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = students::where('status', 1)->whereNotNull('UserId')->where('UserId', '!=', 'n/a');

        if ($request->has('batch')) {
            $query->where('Batch', $request->batch);
        }

        if ($request->has('name')) {
            $query->where('FullName', 'LIKE', '%' . $request->name . '%');
        }

        if ($request->has('phone')) {
            $query->where('PhoneNumber', 'LIKE', '%' . $request->phone . '%');
        }

        $perPage = $request->input('per_page', 20);
        $members = $query->orderBy('Batch')->orderBy('FullName')->paginate($perPage);

        $members->getCollection()->transform(function ($member) use ($student) {
            return $this->formatMember($member, $member->id === $student->id);
        });

        return response()->json([
            'success' => true,
            'members' => $members,
        ]);
    }

    public function myBatch(Request $request)
    {
        $student = $request->user('sanctum');

        $members = students::where('status', 1)
            ->where('Batch', $student->Batch)
            ->whereNotNull('UserId')
            ->where('UserId', '!=', 'n/a')
            ->orderBy('FullName')
            ->get();

        $data = $members->map(function ($member) use ($student) {
            return $this->formatMember($member, $member->id === $student->id);
        });

        return response()->json([
            'success' => true,
            'batch' => $student->Batch,
            'members' => $data,
        ]);
    }

    public function batches(Request $request)
    {
        $batches = students::where('status', 1)
            ->whereNotNull('UserId')
            ->where('UserId', '!=', 'n/a')
            ->select('Batch')
            ->distinct()
            ->orderBy('Batch')
            ->pluck('Batch');

        return response()->json([
            'success' => true,
            'batches' => $batches,
        ]);
    }

    public function memberDetail($id)
    {
        $member = students::where('status', 1)->findOrFail($id);

        return response()->json([
            'success' => true,
            'member' => $this->formatMember($member, false, true),
        ]);
    }

    private function formatMember($member, $isMe = false, $detailed = false)
    {
        $photoUrl = null;
        if ($member->FilePath) {
            $photoUrl = url('Uploads/' . $member->FilePath);
        }

        $data = [
            'id' => $member->id,
            'UserId' => $member->UserId,
            'FullName' => $member->FullName,
            'Batch' => $member->Batch,
            'shift' => $member->shift,
            'photo_url' => $photoUrl,
            'is_me' => $isMe,
        ];

        if ($detailed) {
            $data['Profession'] = $member->Profession;
            $data['ProfessionDetails'] = $member->ProfessionDetails;
            $data['BloodGroup'] = $member->BloodGroup;
            $data['DoB'] = $member->DoB;
            $data['PresentAddress'] = $member->PresentAddress;
            $data['ParmanentAddress'] = $member->ParmanentAddress;
            $data['PhoneNumber'] = $member->PhoneNumber;
            $data['Email'] = $member->Email;
        }

        return $data;
    }
}
