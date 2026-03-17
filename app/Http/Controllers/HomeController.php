<?php
// OPcache refresh: 20260304150000

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Donation;
use App\Models\Advertisement;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\students;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function Index()
    {
        // Cache homepage stats for 10 minutes
        $result = Cache::remember('home_batch_stats', 600, function () {
            return DB::select("SELECT Batch, count(*) as Total FROM students WHERE students.status = 1 GROUP BY Batch ORDER BY Batch ASC");
        });
        
        $stats = Cache::remember('home_stats', 600, function () {
            return [
                'totalMembers' => students::where('status', 1)->count(),
                'totalEvents' => Event::count(),
                'totalDonations' => Donation::where('payment_status', 1)->sum('donation_amount') ?: 0,
            ];
        });
        $totalMembers = $stats['totalMembers'];
        $totalEvents = $stats['totalEvents'];
        $totalDonations = $stats['totalDonations'];
        
        // Get active advertisements for homepage slider
        $advertisements = Advertisement::active()->ordered()->get();
        
        // Get ALL active events that should be displayed on homepage buttons
        $activeViewEvents = Event::where('is_active', true)->where('is_view_on_web', true)->get();
        
        // Legacy: keep $event for backward compatibility (first active event)
        $event = $activeViewEvents->first();
        $events = [];
        if ($event && $event->id > 0) {
            $events = DB::table('event_registrations as er')
                ->select([
                    'er.id',
                    's.Batch',
                    DB::raw('COUNT(s.Batch) as total_registration')
                ])
                ->leftJoin('events as e', 'e.id', '=', 'er.event_id')
                ->leftJoin('students as s', 's.id', '=', 'er.student_id')
                ->groupBy('s.Batch')
                ->get();
        }

        // Active events with batch-wise registration counts for homepage chart
        // Include ALL active events, even those with 0 registrations
        $activeEvents = Event::where('is_active', true)->get();
        $eventChartData = [];
        foreach ($activeEvents as $ae) {
            $batchData = DB::table('event_registrations as er')
                ->select('s.Batch', DB::raw('COUNT(*) as total'))
                ->leftJoin('students as s', 's.id', '=', 'er.student_id')
                ->where('er.event_id', $ae->id)
                ->whereNotNull('s.Batch')
                ->groupBy('s.Batch')
                ->orderBy('s.Batch')
                ->get();
            
            // Get total guest count for this event
            $guestCount = DB::table('event_registrations')
                ->where('event_id', $ae->id)
                ->sum('guest_count') ?: 0;
            
            // Get total teacher count for this event
            $teacherCount = DB::table('event_registrations')
                ->where('event_id', $ae->id)
                ->sum('teacher_count') ?: 0;
            
            // Get total donation amount for this event
            $donationAmount = DB::table('event_registrations')
                ->where('event_id', $ae->id)
                ->sum('donation_amount') ?: 0;
            
            // Include event even with 0 registrations
            $eventChartData[] = [
                'id' => $ae->id,
                'title' => $ae->title,
                'total' => (int) $batchData->sum('total'),
                'guest_count' => (int) $guestCount,
                'teacher_count' => (int) $teacherCount,
                'donation_amount' => (float) $donationAmount,
                'batches' => $batchData->count() > 0 
                    ? $batchData->map(function ($b) {
                        return ['Batch' => $b->Batch, 'total' => (int) $b->total];
                    })->values() 
                    : collect([]),
            ];
        }

        // Get site settings for pricing section
        $siteSettings = [
            'registration_enabled' => Setting::get('registration_enabled', true),
            'registration_amount' => Setting::get('registration_amount', 100),
            'registration_product' => Setting::get('registration_product', 'ID Card'),
            'gateway_charge' => Setting::get('gateway_charge', 2.5),
        ];
        
        // Check if user is logged in and get their event registrations
        $loggedInUser = null;
        $userEventRegistrations = collect();
        
        if (session()->has('Userlog')) {
            $loggedInUser = \App\Models\students::find(session('Userlog'));
            if ($loggedInUser) {
                // Get all event registrations for this user for active events
                $activeEventIds = $activeViewEvents->pluck('id')->toArray();
                $userEventRegistrations = \App\Models\EventRegistration::where('student_id', $loggedInUser->id)
                    ->whereIn('event_id', $activeEventIds)
                    ->get()
                    ->keyBy('event_id');
            }
        }
        
        return view('Home.Index', compact('result', 'event', 'events', 'totalMembers', 'totalEvents', 'totalDonations', 'advertisements', 'eventChartData', 'siteSettings', 'activeViewEvents', 'loggedInUser', 'userEventRegistrations'));
    }
}
