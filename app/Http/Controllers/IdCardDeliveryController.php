<?php

namespace App\Http\Controllers;

use App\Models\IdCardDelivery;
use App\Models\IdCardDeliveryItem;
use App\Models\students;
use App\Services\SmsGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class IdCardDeliveryController extends Controller
{
    private const STATUSES = ['pending', 'in_process', 'printed', 'ready', 'out_for_delivery', 'delivered', 'returned'];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $availableCards = $this->availableCardFiles();
        $availableIds = array_keys($availableCards);
        $assignedIds = DB::table('id_card_delivery_items')
            ->whereNotIn('status', ['returned', 'delivered'])
            ->pluck('student_id')->unique()->all();

        $studentsQuery = students::query()
            ->where('status', 1)
            ->whereNotNull('UserId')
            ->where('UserId', '!=', '')
            ->whereIn('UserId', $availableIds)
            ->whereNotIn('id', $assignedIds);

        if ($request->filled('batch')) {
            $studentsQuery->where('Batch', $request->input('batch'));
        }
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $studentsQuery->where(function ($query) use ($search) {
                $query->where('FullName', 'like', "%{$search}%")
                    ->orWhere('UserId', 'like', "%{$search}%")
                    ->orWhere('PhoneNumber', 'like', "%{$search}%")
                    ->orWhere('Batch', 'like', "%{$search}%");
            });
        }

        $studentsList = $studentsQuery->orderBy('Batch')->orderBy('FullName')
            ->paginate(40)->withQueryString();
        $studentsList->getCollection()->transform(function ($student) use ($availableCards) {
            $student->delivery_card_path = $availableCards[$student->UserId] ?? null;
            return $student;
        });

        $deliveries = IdCardDelivery::withCount([
            'items',
            'items as delivered_count' => fn ($query) => $query->where('status', 'delivered'),
            'items as active_count' => fn ($query) => $query->whereNotIn('status', ['delivered', 'returned']),
        ])->orderByDesc('delivery_date')->orderByDesc('id')->paginate(15, ['*'], 'deliveries_page');

        $batches = students::where('status', 1)->whereIn('UserId', $availableIds)
            ->select('Batch')->distinct()->orderByDesc('Batch')->pluck('Batch');

        return view('Admin.id-card.deliveries.index', compact('studentsList', 'deliveries', 'batches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:120',
            'delivery_date' => 'required|date',
            'notes' => 'nullable|string|max:2000',
            'student_ids' => 'required|array|min:1|max:500',
            'student_ids.*' => 'integer|distinct|exists:students,id',
        ]);

        $availableCards = $this->availableCardFiles();
        $students = students::where('status', 1)
            ->whereIn('id', $data['student_ids'])
            ->whereIn('UserId', array_keys($availableCards))
            ->get();

        if ($students->isEmpty()) {
            return back()->withInput()->with('error', 'The selected members do not have generated ID card files.');
        }

        $delivery = DB::transaction(function () use ($data, $students) {
            $delivery = IdCardDelivery::create([
                'title' => $data['title'],
                'delivery_date' => $data['delivery_date'],
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);
            foreach ($students as $student) {
                $delivery->items()->firstOrCreate(['student_id' => $student->id], ['status' => 'pending']);
            }
            return $delivery;
        });

        return redirect()->route('admin.idcard_deliveries.show', $delivery)->with('success', "Delivery batch created with {$students->count()} cards.");
    }

    public function show(Request $request, IdCardDelivery $delivery)
    {
        $query = $delivery->items()->with('student')->orderBy('status')->orderBy('id');
        if ($request->filled('status') && in_array($request->input('status'), self::STATUSES, true)) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->whereHas('student', function ($studentQuery) use ($search) {
                $studentQuery->where('FullName', 'like', "%{$search}%")
                    ->orWhere('UserId', 'like', "%{$search}%")
                    ->orWhere('PhoneNumber', 'like', "%{$search}%")
                    ->orWhere('Batch', 'like', "%{$search}%");
            });
        }
        $items = $query->paginate(40)->withQueryString();
        $counts = $delivery->items()->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status');

        return view('Admin.id-card.deliveries.show', compact('delivery', 'items', 'counts'));
    }

    public function update(Request $request, IdCardDelivery $delivery, SmsGatewayService $sms)
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', self::STATUSES),
            'delivery_date' => 'nullable|date',
            'item_ids' => 'required|array|min:1|max:40',
            'item_ids.*' => 'integer|distinct|exists:id_card_delivery_items,id',
        ]);

        if (! empty($data['delivery_date'])) {
            $delivery->update(['delivery_date' => $data['delivery_date']]);
        }

        $items = $delivery->items()->with('student')
            ->whereIn('id', $data['item_ids'])->get();
        $sent = 0;
        $smsFailed = 0;
        $targetStatus = $data['status'];

        set_time_limit(240);
        foreach ($items as $item) {
            $updates = ['status' => $targetStatus];
            if ($targetStatus === 'printed' && ! $item->printed_at) {
                $updates['printed_at'] = now();
            }
            if ($targetStatus === 'out_for_delivery' && $item->status !== 'out_for_delivery') {
                $updates['dispatched_at'] = now();
            }
            if ($targetStatus === 'delivered' && ! $item->delivered_at) {
                $updates['delivered_at'] = now();
            }
            $item->update($updates);

            if ($targetStatus === 'out_for_delivery' && ! $item->sms_sent_at && $item->student) {
                $message = "Dear {$item->student->FullName}, your EX-SGHS ID card is out for delivery on ".$delivery->fresh()->delivery_date->format('d M Y').". Please keep your phone available. -EX SGHS";
                $result = $sms->send($item->student->PhoneNumber, $message);
                if ($result['success']) {
                    $item->update(['sms_sent_at' => now(), 'sms_result' => 'sent']);
                    $sent++;
                } else {
                    $item->update(['sms_result' => mb_substr($result['message'] ?? 'SMS failed', 0, 500)]);
                    $smsFailed++;
                }
            }
        }

        $message = count($items).' card status(s) updated to '.str_replace('_', ' ', $targetStatus).'.';
        if ($targetStatus === 'out_for_delivery') {
            $message .= " SMS sent: {$sent}; SMS failed or unavailable: {$smsFailed}.";
        }

        return redirect()->route('admin.idcard_deliveries.show', $delivery)->with('success', $message);
    }

    public function print(IdCardDelivery $delivery)
    {
        $items = $delivery->items()->with('student')->orderBy('status')->orderBy('id')->get();
        return view('Admin.id-card.deliveries.print', compact('delivery', 'items'));
    }

    private function availableCardFiles(): array
    {
        $root = public_path('idcard');
        if (! File::isDirectory($root)) {
            return [];
        }

        $files = [];
        foreach (File::directories($root) as $directory) {
            foreach (File::files($directory) as $file) {
                if (strtolower($file->getExtension()) === 'jpg') {
                    $files[$file->getFilenameWithoutExtension()] = str_replace(public_path().DIRECTORY_SEPARATOR, '', $file->getPathname());
                }
            }
        }
        return $files;
    }
}
