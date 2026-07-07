<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Setting;
use App\Models\Event;
use App\Models\students;
use Illuminate\Http\Request;

class MiscController extends Controller
{
    public function advertisements()
    {
        $ads = Advertisement::active()->ordered()->get();

        $data = $ads->map(function ($ad) {
            return [
                'id' => $ad->id,
                'title' => $ad->title,
                'description' => $ad->description,
                'image_url' => $ad->image_path ? url('storage/' . $ad->image_path) : null,
                'link_url' => $ad->link_url,
            ];
        });

        return response()->json([
            'success' => true,
            'advertisements' => $data,
        ]);
    }

    public function settings()
    {
        $settings = [
            'registration_enabled' => Setting::get('registration_enabled', true),
            'registration_amount' => Setting::get('registration_amount', 100),
            'registration_product' => Setting::get('registration_product', 'ID Card'),
            'gateway_charge' => Setting::get('gateway_charge', 2.5),
            'payment_enabled' => Setting::get('payment_enabled', true),
            'sms_enabled' => Setting::get('sms_enabled', true),
        ];

        return response()->json([
            'success' => true,
            'settings' => $settings,
        ]);
    }

    public function batchwiseChart()
    {
        $batches = students::where('status', 1)
            ->whereNotNull('UserId')
            ->where('UserId', '!=', 'n/a')
            ->select('Batch', \DB::raw('count(*) as total'))
            ->groupBy('Batch')
            ->orderBy('Batch')
            ->get();

        return response()->json([
            'success' => true,
            'chart_data' => $batches,
        ]);
    }

    public function brList()
    {
        $brs = students::where('status', 1)
            ->whereIn('br_status', [1, 2])
            ->orderBy('Batch')
            ->get();

        $data = $brs->map(function ($br) {
            return [
                'id' => $br->id,
                'FullName' => $br->FullName,
                'Batch' => $br->Batch,
                'PhoneNumber' => $br->PhoneNumber,
                'br_status' => $br->br_status,
                'br_status_label' => $br->br_status == 2 ? 'Admin' : 'BR',
                'photo_url' => $br->FilePath ? url('Uploads/' . $br->FilePath) : null,
            ];
        });

        return response()->json([
            'success' => true,
            'br_list' => $data,
        ]);
    }
}
