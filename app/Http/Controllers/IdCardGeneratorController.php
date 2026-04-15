<?php

namespace App\Http\Controllers;

use App\Models\IdCard;
use App\Models\students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use ZipArchive;
use Illuminate\Support\Facades\DB;

class IdCardGeneratorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['fastBulkGenerate', 'regenerateMissing']);
    }

    function index()
    {
        $batchs = students::select('Batch')->orderByDesc('Batch')->whereStatus(true)->groupBy('Batch')->get();
        $cards = IdCard::with('user')->orderByDesc('id')->paginate(10);
        return view('Admin.id-card.index', compact('batchs', 'cards'));
    }

    function generate(Request $request)
    {
        $data = $request->validate([
            'batch' => 'required|numeric|digits:4'
        ]);
        $path = $request->post('batch') . '_' . time();
        $batchs = students::select('Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath')->orderByDesc('Batch')->whereStatus(true)->where('Batch', '=', $request->post('batch'))->get();
        foreach ($batchs as $student) {
            $snappy = App::make('snappy.image');
            $html = view('Admin.id-card.generator', compact('student'))->render();
            $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
            $nameImage = $idCardName . '.jpg';
            $snappy->generateFromHtml($html, public_path('idcard/' . $path . '/') . $nameImage, [
                'width' => 1280,
                'quality' => 100,
            ]);
        }
        $item = IdCard::create([
            'user_id' => auth()->id(),
            'batch' => $request->post('batch'),
            'folder' => 'idcard',
            'location' => $path,
            'remark' => null,
        ]);
        return redirect()->back()->withErrors(['success' => $item->folder . ' is generate']);
    }

    public function download($id)
    {
        $item = IdCard::findOrFail($id);
        $zip = new ZipArchive;
        // $download_path = 'zip-' . mt_rand(1000, 9999) . '.zip';
        $download_path = $item->location . '.zip';
        if (File::exists(public_path('zip/' . $download_path))) {
            File::delete(public_path('zip/' . $download_path));
        }
        if ($zip->open(public_path('zip/' . $download_path), ZIPARCHIVE::CREATE | ZIPARCHIVE::OVERWRITE)) {
            $files = File::files(public_path('idcard/' . $item->location));
            foreach ($files as $key => $value) {
                $zip->addFile($value, basename($value));
            }
            $zip->close();
        }
        return response()->download(public_path('zip/' . $download_path));
    }

    public function delete($id)
    {
        $item = IdCard::findOrFail($id);
        if (File::exists(public_path('zip/' . $item->location . '.zip'))) {
            File::delete(public_path('zip/' . $item->location . '.zip'));
        }

        if (File::exists(public_path('idcard/' . $item->location))) {
            File::deleteDirectory(public_path('idcard/' . $item->location));
        }
        $item->delete();
        return redirect()->back()->withErrors(['success' => $item->folder . ' is deleted']);
    }
    
    public function search()
    {
        $batchs = students::select('Batch')->orderByDesc('Batch')->whereStatus(true)->groupBy('Batch')->get();
        return view('Admin.id-card.search', compact('batchs'));
    }

    public function result(Request $request)
    {
        $data = $request->validate([
            'from_date' => 'nullable|date|max:50',
            'to_date' => 'nullable|date|max:50',
            'batch' => 'nullable|numeric|digits:4',
            'keyword' => 'nullable|string|min:2'
        ]);

        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $batch = $request->get('batch');
        $keyword = $request->get('keyword');

        $query = students::query();
        $query->select([
            'id', 'FullName', 'Batch', 'PhoneNumber', 'Email', 'Profession', 'FilePath', 'UserId', 'created_at'
        ]);
        $query->when($from_date && $to_date, function ($sql) use ($from_date, $to_date) {
            if ($from_date < $to_date) {
                $sql->whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date]);
            } else {
                $sql->whereDate(DB::raw('DATE(created_at)'), '=', $from_date);
            }
        });
        $query->when(request('batch', false), function ($q, $batch) {
            return $q->where('Batch', $batch);
        });
        $query->when($keyword, function ($sql) use ($keyword) {
            $sql->where(function ($q) use ($keyword) {
                $q->where('FullName', 'like', "%$keyword%")
                    ->orWhere('Profession', 'like', "%$keyword%")
                    ->orWhere('PhoneNumber', '=', $keyword)
                    ->orWhere('UserId', '=', $keyword);
            });
        });

        $students = $query->paginate(20);
        return view('Admin.id-card.result', compact('students'));
    }

    public function single_generator($id)
    {
        $student = students::select([
            'Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath'
        ])->whereStatus(true)->where('id', '=', $id)->first();

        $path = $student->Batch . '_' . time();

        $snappy = App::make('snappy.image');
        $html = view('Admin.id-card.generator', compact('student'))->render();
        $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
        $nameImage = $idCardName . '.jpg';
        $snappy->generateFromHtml($html, public_path('idcard/' . $path . '/') . $nameImage, [
            'width' => 1280,
            'quality' => 100,
        ]);
        return response()->download(public_path('idcard/' . $path . '/' . $student->UserId . '.jpg'));
    }

    public function bulk(Request $request)
    {
        $data = $request->validate([
            'from_date' => 'nullable|date|max:50',
            'to_date' => 'nullable|date|max:50',
            'batch' => 'nullable|numeric|digits:4'
        ]);

        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $batch = $request->get('batch');
        $keyword = $request->get('keyword');

        $path = $request->post('batch') . '_' . time();
        $batchs = students::select('Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath')->orderByDesc('Batch')->whereStatus(true)->where('Batch', '=', $request->post('batch'))->get();

        $query = students::query();
        $query->select([
            'id', 'FullName', 'Batch', 'PhoneNumber', 'Email', 'Profession', 'BloodGroup', 'FilePath', 'UserId', 'created_at'
        ]);
        $query->when($from_date && $to_date, function ($sql) use ($from_date, $to_date) {
            if ($from_date < $to_date) {
                $sql->whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date]);
            } else {
                $sql->whereDate(DB::raw('DATE(created_at)'), '=', $from_date);
            }
        });
        $query->when(request('batch', false), function ($q, $batch) {
            return $q->where('Batch', $batch);
        });
        $query->when($keyword, function ($sql) use ($keyword) {
            $sql->where(function ($q) use ($keyword) {
                $q->where('FullName', 'like', "%$keyword%")
                    ->orWhere('Profession', 'like', "%$keyword%")
                    ->orWhere('PhoneNumber', '=', $keyword)
                    ->orWhere('UserId', '=', $keyword);
            });
        });
        $query->whereStatus(true);

        $batchs = $query->get();

        foreach ($batchs as $student) {
            $snappy = App::make('snappy.image');
            $html = view('Admin.id-card.generator', compact('student'))->render();
            $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
            $nameImage = $idCardName . '.jpg';
            $snappy->generateFromHtml($html, public_path('idcard/' . $path . '/') . $nameImage, [
                'width' => 1280,
                'quality' => 100,
            ]);
        }
        $item = IdCard::create([
            'user_id' => auth()->id(),
            'batch' => $request->post('batch'),
            'folder' => 'idcard',
            'location' => $path,
            'remark' => null,
        ]);
        return redirect()->route('idcard.view')->withErrors(['success' => $item->folder . ' is generate']);
    }

    /**
     * Generate ID Cards from Event Registrations
     * Takes event_id and generates ID cards for all registered members
     */
    public function generateFromEvent(Request $request)
    {
        $request->validate([
            'event_id' => 'required|integer|exists:events,id'
        ]);
        
        $eventId = $request->input('event_id');
        $event = \App\Models\Event::find($eventId);
        
        // Get all event registrations with student data
        $registrations = \App\Models\EventRegistration::where('event_id', $eventId)
            ->with('student')
            ->get();
        
        if ($registrations->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No registrations found for this event.'
            ]);
        }
        
        // Create folder for this event's ID cards
        $path = 'event_' . $eventId . '_' . time();
        $fullPath = public_path('idcard/' . $path);
        
        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0755, true);
        }
        
        $generated = 0;
        $failed = 0;
        $errors = [];
        
        foreach ($registrations as $reg) {
            $student = $reg->student;
            
            if (!$student) {
                $failed++;
                $errors[] = "Registration #{$reg->id}: Student not found";
                continue;
            }
            
            try {
                $snappy = App::make('snappy.image');
                $html = view('Admin.id-card.generator', compact('student'))->render();
                $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
                $nameImage = $idCardName . '.jpg';
                
                $snappy->generateFromHtml($html, $fullPath . '/' . $nameImage, [
                    'width' => 1280,
                    'quality' => 100,
                ]);
                
                $generated++;
            } catch (\Exception $e) {
                $failed++;
                $errors[] = "Registration #{$reg->id} ({$student->UserId}): " . $e->getMessage();
            }
        }
        
        // Create IdCard record
        $item = IdCard::create([
            'user_id' => auth()->id(),
            'batch' => 0, // Event-based, not batch-based
            'folder' => 'idcard',
            'location' => $path,
            'remark' => 'Event: ' . $event->title . ' (' . $registrations->count() . ' registrations)',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => "Generated {$generated} ID cards. Failed: {$failed}",
            'generated' => $generated,
            'failed' => $failed,
            'total' => $registrations->count(),
            'errors' => $errors,
            'id_card_id' => $item->id,
            'download_url' => route('idcard.download', $item->id)
        ]);
    }
    
    /**
     * ID Card Generation Report - shows batch-wise generation status
     * Generated = Before 2025 OR idcard_generated_at is not null
     * Pending = After 2025 AND idcard_generated_at is null
     */
    public function report(Request $request)
    {
        $cutoffDate = '2025-01-01';
        $search = $request->get('search', '');
        $filter = $request->get('filter', 'all'); // all, generated, pending
        
        // Get batch stats - considers both registration date AND manual generation mark
        $batchStats = students::where('status', 1)
            ->selectRaw('Batch, 
                COUNT(*) as total_members,
                SUM(CASE WHEN DATE(created_at) < ? OR idcard_generated_at IS NOT NULL THEN 1 ELSE 0 END) as generated_count,
                SUM(CASE WHEN DATE(created_at) >= ? AND idcard_generated_at IS NULL THEN 1 ELSE 0 END) as pending_count', 
                [$cutoffDate, $cutoffDate])
            ->groupBy('Batch')
            ->orderBy('Batch', 'ASC')
            ->get();

        // Calculate report data
        $reportData = [];
        $totalGenerated = 0;
        $totalPending = 0;

        foreach ($batchStats as $stat) {
            $batch = $stat->Batch;
            $totalMembers = $stat->total_members;
            $generated = (int)$stat->generated_count;
            $pending = (int)$stat->pending_count;
            
            $totalGenerated += $generated;
            $totalPending += $pending;
            
            $reportData[] = [
                'batch' => $batch,
                'total' => $totalMembers,
                'generated' => $generated,
                'pending' => $pending,
                'percentage' => $totalMembers > 0 ? round(($generated / $totalMembers) * 100) : 0
            ];
        }

        $summary = [
            'total_members' => $totalGenerated + $totalPending,
            'total_generated' => $totalGenerated,
            'total_pending' => $totalPending,
            'overall_percentage' => ($totalGenerated + $totalPending) > 0 
                ? round(($totalGenerated / ($totalGenerated + $totalPending)) * 100) 
                : 0
        ];
        
        // Get member list with generation dates
        $membersQuery = students::where('status', 1)
            ->whereNotNull('UserId')
            ->where('UserId', '!=', '');
            
        // Apply search filter
        if ($search) {
            $membersQuery->where(function($q) use ($search) {
                $q->where('FullName', 'LIKE', "%{$search}%")
                  ->orWhere('UserId', 'LIKE', "%{$search}%")
                  ->orWhere('PhoneNumber', 'LIKE', "%{$search}%")
                  ->orWhere('Batch', 'LIKE', "%{$search}%");
            });
        }
        
        // Apply status filter
        if ($filter === 'generated') {
            $membersQuery->where(function($q) use ($cutoffDate) {
                $q->whereDate('created_at', '<', $cutoffDate)
                  ->orWhereNotNull('idcard_generated_at');
            });
        } elseif ($filter === 'pending') {
            $membersQuery->whereDate('created_at', '>=', $cutoffDate)
                ->whereNull('idcard_generated_at');
        }
        
        $members = $membersQuery->orderBy('Batch', 'ASC')
            ->orderBy('FullName', 'ASC')
            ->paginate(50)
            ->appends(['search' => $search, 'filter' => $filter]);
        
        // Check actual ID card file existence for each member
        $idcardPath = public_path('idcard');
        $existingCards = [];
        if (is_dir($idcardPath)) {
            $folders = glob($idcardPath . '/*', GLOB_ONLYDIR);
            foreach ($folders as $folder) {
                $files = glob($folder . '/*.jpg');
                foreach ($files as $file) {
                    $basename = pathinfo($file, PATHINFO_FILENAME);
                    $existingCards[$basename] = [
                        'folder' => basename($folder),
                        'modified' => filemtime($file)
                    ];
                }
            }
        }

        return view('Admin.id-card.report', compact('reportData', 'summary', 'members', 'existingCards', 'search', 'filter', 'cutoffDate'));
    }
    
    /**
     * Download pending ID cards as ZIP
     */
    public function downloadPending()
    {
        set_time_limit(600);
        ini_set('memory_limit', '512M');
        
        $cutoffDate = '2025-01-01';
        
        // Get pending members
        $pendingMembers = students::where('status', 1)
            ->whereNotNull('UserId')
            ->where('UserId', '!=', '')
            ->whereDate('created_at', '>=', $cutoffDate)
            ->whereNull('idcard_generated_at')
            ->get();
        
        if ($pendingMembers->isEmpty()) {
            return back()->with('error', 'No pending ID cards to generate.');
        }
        
        // Generate ID cards
        $path = 'pending_' . date('Ymd_His');
        $fullPath = public_path('idcard/' . $path);
        
        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0755, true);
        }
        
        $generated = 0;
        $errors = [];
        
        foreach ($pendingMembers as $student) {
            try {
                $snappy = App::make('snappy.image');
                $html = view('Admin.id-card.generator', compact('student'))->render();
                $nameImage = $student->UserId . '.jpg';
                
                $snappy->generateFromHtml($html, $fullPath . '/' . $nameImage, [
                    'width' => 1280,
                    'quality' => 100,
                ]);
                
                // Mark as generated
                $student->idcard_generated_at = now();
                $student->save();
                
                $generated++;
            } catch (\Exception $e) {
                $errors[] = "{$student->UserId}: " . substr($e->getMessage(), 0, 50);
            }
        }
        
        // Create ZIP file
        $zipPath = public_path('zip/' . $path . '.zip');
        $zip = new \ZipArchive;
        
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE)) {
            $files = File::files($fullPath);
            foreach ($files as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();
            
            return response()->download($zipPath)->deleteFileAfterSend(false);
        }
        
        return back()->with('success', "Generated {$generated} ID cards. Errors: " . count($errors));
    }
    
    /**
     * Mark batch as incomplete - resets idcard_generated_at so they can be regenerated
     */
    public function markIncomplete(Request $request)
    {
        $request->validate([
            'batch' => 'required|numeric|digits:4'
        ]);
        
        $batch = $request->input('batch');
        
        // Reset idcard_generated_at to NULL for all members of this batch
        $updated = students::where('Batch', $batch)
            ->where('status', 1)
            ->update(['idcard_generated_at' => null]);
        
        // Also delete all ID card image files for this batch (optional - keeps them for backup)
        // We can optionally delete the physical files too
        
        return redirect()->route('idcard.report')->with('success', "Batch {$batch} marked as incomplete. {$updated} members can now be regenerated.");
    }
    
    /**
     * Mark a single member's ID card as incomplete
     */
    public function markMemberIncomplete(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer|exists:students,id'
        ]);
        
        $student = students::findOrFail($request->input('student_id'));
        $student->idcard_generated_at = null;
        $student->save();
        
        return response()->json([
            'success' => true,
            'message' => "ID card for {$student->UserId} marked as incomplete. Can be regenerated now."
        ]);
    }
    
    /**
     * Generate ID cards for ALL active members who don't have ID card files on server
     * Processes in batches for large datasets
     */
    public function regenerateMissing(Request $request)
    {
        set_time_limit(600); // 10 minutes
        
        $batchSize = $request->input('batch_size', 50); // Process 50 at a time
        $offset = $request->input('offset', 0);
        $scanOnly = $request->input('scan_only', false);
        
        $idCardDir = public_path('idcard');
        
        // Get all active members
        $totalMembers = students::where('status', 1)->count();
        
        // Get batch of members
        $members = students::where('status', 1)
            ->select('id', 'Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath')
            ->orderBy('id')
            ->skip($offset)
            ->take($batchSize)
            ->get();
        
        if ($members->isEmpty()) {
            return response()->json([
                'success' => true,
                'completed' => true,
                'total_members' => $totalMembers,
                'offset' => $offset,
                'message' => "All members processed. Total: {$totalMembers}"
            ]);
        }
        
        $missing = [];
        $generated = 0;
        $failed = 0;
        $errors = [];
        $alreadyExist = 0;
        
        // Check all folders once
        $allFolders = [];
        if (File::isDirectory($idCardDir)) {
            $allFolders = File::directories($idCardDir);
        }
        
        foreach ($members as $student) {
            if (empty($student->UserId)) {
                continue;
            }
            
            // Check if ID card file exists in any folder
            $found = false;
            foreach ($allFolders as $folder) {
                $cardPath = $folder . '/' . $student->UserId . '.jpg';
                if (File::exists($cardPath)) {
                    $found = true;
                    $alreadyExist++;
                    break;
                }
            }
            
            if (!$found) {
                $missing[] = $student;
            }
        }
        
        // If scan only, return results without generating
        if ($scanOnly) {
            return response()->json([
                'success' => true,
                'completed' => false,
                'total_members' => $totalMembers,
                'batch_size' => $batchSize,
                'offset' => $offset,
                'next_offset' => $offset + $batchSize,
                'processed' => $members->count(),
                'already_exist' => $alreadyExist,
                'missing_count' => count($missing),
                'missing_ids' => collect($missing)->pluck('UserId')->toArray()
            ]);
        }
        
        // Generate missing ID cards
        if (count($missing) > 0) {
            $path = 'bulk_generated_' . date('Ymd');
            $fullPath = public_path('idcard/' . $path);
            
            if (!file_exists($fullPath)) {
                mkdir($fullPath, 0755, true);
            }
            
            foreach ($missing as $student) {
                try {
                    $snappy = App::make('snappy.image');
                    $html = view('Admin.id-card.generator', compact('student'))->render();
                    $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
                    $nameImage = $idCardName . '.jpg';
                    
                    $snappy->generateFromHtml($html, $fullPath . '/' . $nameImage, [
                        'width' => 1280,
                        'quality' => 100,
                    ]);
                    
                    $generated++;
                } catch (\Exception $e) {
                    $failed++;
                    $errors[] = "{$student->UserId}: " . $e->getMessage();
                }
            }
        }
        
        return response()->json([
            'success' => true,
            'completed' => false,
            'total_members' => $totalMembers,
            'batch_size' => $batchSize,
            'offset' => $offset,
            'next_offset' => $offset + $batchSize,
            'processed' => $members->count(),
            'already_exist' => $alreadyExist,
            'missing_count' => count($missing),
            'generated' => $generated,
            'failed' => $failed,
            'errors' => $errors,
            'message' => "Processed {$members->count()} members. Already exist: {$alreadyExist}, Missing: " . count($missing) . ", Generated: {$generated}, Failed: {$failed}"
        ]);
    }
    
    /**
     * Run full bulk generation - call multiple times with offset
     */
    public function bulkGenerateAll()
    {
        set_time_limit(0); // No time limit
        ini_set('memory_limit', '512M');
        
        $idCardDir = public_path('idcard');
        
        // Get all active members
        $members = students::where('status', 1)
            ->select('id', 'Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath')
            ->get();
        
        // Get all existing ID card folders
        $allFolders = [];
        if (File::isDirectory($idCardDir)) {
            $allFolders = File::directories($idCardDir);
        }
        
        // Build index of existing cards
        $existingCards = [];
        foreach ($allFolders as $folder) {
            $files = File::files($folder);
            foreach ($files as $file) {
                $basename = pathinfo($file, PATHINFO_FILENAME);
                $existingCards[$basename] = true;
            }
        }
        
        // Find missing
        $missing = [];
        foreach ($members as $student) {
            if (!empty($student->UserId) && !isset($existingCards[$student->UserId])) {
                $missing[] = $student;
            }
        }
        
        $generated = 0;
        $failed = 0;
        $errors = [];
        
        if (count($missing) > 0) {
            $path = 'bulk_generated_' . date('Ymd');
            $fullPath = public_path('idcard/' . $path);
            
            if (!file_exists($fullPath)) {
                mkdir($fullPath, 0755, true);
            }
            
            foreach ($missing as $student) {
                try {
                    $snappy = App::make('snappy.image');
                    $html = view('Admin.id-card.generator', compact('student'))->render();
                    $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
                    $nameImage = $idCardName . '.jpg';
                    
                    $snappy->generateFromHtml($html, $fullPath . '/' . $nameImage, [
                        'width' => 1280,
                        'quality' => 100,
                    ]);
                    
                    $generated++;
                    
                    // Update student record
                    $student->idcard_generated_at = now();
                    $student->save();
                    
                } catch (\Exception $e) {
                    $failed++;
                    $errors[] = "{$student->UserId}: " . substr($e->getMessage(), 0, 100);
                    if ($failed > 50) {
                        break; // Stop if too many errors
                    }
                }
            }
            
            // Create IdCard record
            if ($generated > 0) {
                IdCard::create([
                    'user_id' => 1, // Admin
                    'batch' => 0,
                    'folder' => 'idcard',
                    'location' => $path,
                    'remark' => 'Bulk generated ID cards (' . $generated . ' cards)',
                ]);
            }
        }
        
        return response()->json([
            'success' => true,
            'total_members' => $members->count(),
            'existing_cards' => count($existingCards),
            'missing_count' => count($missing),
            'generated' => $generated,
            'failed' => $failed,
            'errors' => array_slice($errors, 0, 20),
            'message' => "Total: {$members->count()} members, Existing: " . count($existingCards) . ", Missing: " . count($missing) . ", Generated: {$generated}, Failed: {$failed}"
        ]);
    }
    
    /**
     * Fast bulk generation - processes many cards quickly
     * No auth required - temporary public route
     */
    public function fastBulkGenerate(Request $request)
    {
        set_time_limit(600); // 10 minutes
        ini_set('memory_limit', '512M');
        
        $limit = $request->get('limit', 100);
        $offset = $request->get('offset', 0);
        
        // Get batch folder
        $path = 'bulk_' . date('Ymd');
        $fullPath = public_path('idcard/' . $path);
        
        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0755, true);
        }
        
        // Get existing cards in this folder and all other folders
        $existingCards = [];
        $idcardPath = public_path('idcard');
        if (is_dir($idcardPath)) {
            $folders = glob($idcardPath . '/*', GLOB_ONLYDIR);
            foreach ($folders as $folder) {
                $files = glob($folder . '/*.jpg');
                foreach ($files as $file) {
                    $basename = pathinfo($file, PATHINFO_FILENAME);
                    $existingCards[$basename] = true;
                }
            }
        }
        
        // Get active members who don't have ID card yet
        $members = students::select([
            'id', 'Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath'
        ])->whereStatus(true)
         ->whereNotNull('UserId')
         ->where('UserId', '!=', '')
         ->orderBy('id')
         ->offset($offset)
         ->limit($limit)
         ->get();
        
        $generated = 0;
        $skipped = 0;
        $failed = 0;
        $errors = [];
        
        foreach ($members as $student) {
            // Skip if already exists
            if (isset($existingCards[$student->UserId])) {
                $skipped++;
                continue;
            }
            
            try {
                $snappy = App::make('snappy.image');
                $html = view('Admin.id-card.generator', compact('student'))->render();
                $nameImage = $student->UserId . '.jpg';
                
                // Generate with lower quality for speed
                $snappy->generateFromHtml($html, $fullPath . '/' . $nameImage, [
                    'width' => 1280,
                    'quality' => 100,
                ]);
                
                $generated++;
                
            } catch (\Exception $e) {
                $failed++;
                $errors[] = "{$student->UserId}: " . substr($e->getMessage(), 0, 50);
            }
        }
        
        // Count total missing
        $totalMembers = students::whereStatus(true)->whereNotNull('UserId')->where('UserId', '!=', '')->count();
        $totalExisting = count($existingCards) + $generated;
        $remaining = $totalMembers - $totalExisting;
        
        return response()->json([
            'success' => true,
            'offset' => $offset,
            'limit' => $limit,
            'processed' => $members->count(),
            'generated' => $generated,
            'skipped' => $skipped,
            'failed' => $failed,
            'total_members' => $totalMembers,
            'total_existing' => $totalExisting,
            'remaining' => max(0, $remaining),
            'next_offset' => $offset + $limit,
            'errors' => array_slice($errors, 0, 10),
        ]);
    }
}
