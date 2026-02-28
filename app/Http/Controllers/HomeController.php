<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Donation;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use App\Models\students;
use Illuminate\Support\Facades\DB;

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
        $result = DB::select("SELECT Batch, count(*) as Total FROM students WHERE students.status = 1 GROUP BY Batch ORDER BY Batch ASC");
        
        // Get statistics
        $totalMembers = students::where('status', 1)->count();
        $totalEvents = Event::count();
        $totalDonations = Donation::where('payment_status', 1)->sum('donation_amount') ?: 0;
        
        // Get active advertisements for homepage slider
        $advertisements = Advertisement::active()->ordered()->get();
        
        $event = Event::whereIsActive(true)->whereIsViewOnWeb(true)->first();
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
        
        return view('Home.Index', compact('result', 'event', 'events', 'totalMembers', 'totalEvents', 'totalDonations', 'advertisements'));
    }
}
