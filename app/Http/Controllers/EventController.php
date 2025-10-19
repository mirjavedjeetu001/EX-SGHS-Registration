<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventPayment;
use App\Models\EventRegistration;
use App\Models\students;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $events = Event::paginate(10);
        $total = EventPayment::whereIsActive(true)->count();
        $total_amount = EventPayment::whereIsActive(true)->sum('amount');
        return view('Admin.event.index', compact('events', 'total', 'total_amount'));
    }

    public function create()
    {
        $sizes = $this->getSize();
        return view('Admin.event.create', compact('sizes'));
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|min:2|max:200',
            'place' => 'required|string|min:2|max:200',
            'from_date' => 'required|date|min:2|max:50',
            'to_date' => 'required|date|min:2|max:50|after_or_equal:from_date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|min:4|max:4024',
            'description' => 'required|string|min:10',
            'registration_fee' => 'nullable|numeric|min:0',
            'is_view_on_size' => 'nullable|numeric|in:0,1',
            'size_name' => ['required_if:is_view_on_size,1', 'nullable', 'string', 'min:2'],
            'is_view_on_web' => 'nullable|numeric|in:0,1',
            'sequence' => 'nullable|numeric|min:0',
            'is_active' => 'required|numeric|in:0,1'
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = Str::lower($file->getClientOriginalExtension());
            $data['image'] = Str::lower(uniqid() . rand()) . '.' . $ext;
            $file->storeAs('/public/event/', $data['image']);
        }

        $data['created_by'] = auth()->id();
        $item = Event::create($data);
        return redirect()
            ->back()
            ->with(['success' => $item->title . ' has been created']);
    }

    public function edit($id)
    {
        $sizes = $this->getSize();
        $event = Event::findOrFail($id);
        return view('Admin.event.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|string|min:2|max:200',
            'place' => 'required|string|min:2|max:200',
            'from_date' => 'required|date|min:2|max:50',
            'to_date' => 'required|date|min:2|max:50|after_or_equal:from_date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|min:4|max:4024',
            'description' => 'required|string|min:10',
            'registration_fee' => 'nullable|numeric|min:0',
            'is_view_on_size' => 'nullable|numeric|in:0,1',
            'size_name' => ['required_if:is_view_on_size,1', 'nullable', 'string', 'min:2'],
            'is_view_on_web' => 'nullable|numeric|in:0,1',
            'is_view_on_size' => 'nullable|numeric|in:0,1',
            'sequence' => 'nullable|numeric|min:0',
            'is_active' => 'required|numeric|in:0,1',
        ]);

        $item = Event::findOrFail($id);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = Str::lower($file->getClientOriginalExtension());
            $data['image'] = Str::lower(uniqid() . rand()) . '.' . $ext;
            $file->storeAs('/public/event/', $data['image']);
            if ($item->image) {
                Storage::disk('event')->delete($item->image);
            }
        }

        $data['updated_by'] = auth()->id();
        $item->update($data);
        return redirect()
            ->back()
            ->with(['success' => $item->title . ' has been updated']);
    }

    public function view($id)
    {
        $event = Event::with('creator')->findOrFail($id);
        return view('Admin.event.view', compact('event'));
    }

    public function status(Request $request, $id)
    {
        $request->validate(['is_active' => 'required|numeric|in:0,1']);
        $is_active = $request->post('is_active');
        $item = Event::findOrFail($id);
        $item->update(['is_active' => $is_active]);
        return response()->json([
            'success' => $item->title . ' is now ' . ($is_active ? 'active' : 'inactive'),
        ]);
    }

    public function delete($id)
    {
        $item = Event::findOrFail($id);
        try {
            DB::transaction(function () use (&$item) {
                $item->delete();
                if ($item->image) {
                    Storage::disk('event')->delete($item->image);
                }
            });
            return redirect()
                ->back()
                ->with(['success' => $item->title . ' has been deleted']);
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with(['success' => $item->title . ' cannot be deleted because it is in use']);
        }
    }

    public function report()
    {
        $batchs = students::select('Batch')
            ->orderByDesc('Batch')
            ->whereStatus(true)
            ->groupBy('Batch')
            ->get();
        $events = Event::select('id', 'title')
            ->orderByDesc('id')
            ->get();
        $remarks = $this->getremark();
        $sizes = $this->getSize();
        return view('Admin.event.report.index', compact('batchs', 'events', 'sizes','remarks'));
    }

    public function result(Request $request)
    {
        $request->validate([
            'event_id' => 'nullable|numeric|min:1',
            'batch' => 'nullable|numeric|digits:4',
            'size' => 'nullable|string|min:1',
            'from_date' => 'nullable|date|size:10',
            'to_date' => 'nullable|date|size:10',
            'keyword' => 'nullable|string|min:2',
        ]);

        $event_id = $request->get('event_id');
        $batch = $request->get('batch');
        $size = $request->get('size');
        $remark = $request->get('remark');
        $start = $request->post('from_date');
        $end = $request->post('to_date');
        $query = $request->get('keyword');

        $events = DB::table('event_registrations as er')
            ->select(['er.id', 'er.size','er.remark', 'er.created_at', 'e.title', 'e.place', 'e.image', 'e.registration_fee', 'e.from_date', 'e.to_date', 's.FullName', 's.Batch', 's.Size', 's.PhoneNumber', 's.Email', 's.UserId'])
            ->leftJoin('events as e', 'e.id', '=', 'er.event_id')
            ->leftJoin('students as s', 's.id', '=', 'er.student_id')
            ->when($query, function ($sql) use ($query) {
                $sql->where(function ($q) use ($query) {
                    $q->where('s.FullName', 'like', "%$query%")
                        ->orWhere('s.Batch', '=', $query)
                        ->orWhere('s.PhoneNumber', '=', $query);
                });
            })
            ->when($event_id, function ($sql) use ($event_id) {
                $sql->where('er.event_id', '=', $event_id);
            })
            ->when($batch, function ($sql) use ($batch) {
                $sql->where('s.Batch', '=', $batch);
            })
            ->when($size, function ($sql) use ($size) {
                $sql->where('er.size', '=', $size);
            })
            ->when($remark, function ($sql) use ($remark) {
                $sql->where('er.remark', '=', $remark);
            })
            ->when($start && $end, function ($sql) use ($start, $end) {
                if ($start < $end) {
                    $sql->whereBetween(DB::raw('DATE(er.created_at)'), [$start, $end]);
                } else {
                    $sql->whereDate('er.created_at', '=', $start);
                }
            })
            ->orderBy('er.id', 'desc')
            ->paginate(20);
        return view('Admin.event.report.result', compact('events'));
    }

    public function print(Request $request)
    {
        $request->validate([
            'event_id' => 'nullable|numeric|min:1',
            'batch' => 'nullable|numeric|digits:4',
            'size' => 'nullable|string|min:2',
            'from_date' => 'nullable|date|size:10',
            'to_date' => 'nullable|date|size:10',
            'keyword' => 'nullable|string|min:2',
        ]);

        $event_id = $request->get('event_id');
        $batch = $request->get('batch');
        $size = $request->get('size');
        $remark = $request->get('remark');
        $start = $request->post('from_date');
        $end = $request->post('to_date');
        $query = $request->get('keyword');

        $events = DB::table('event_registrations as er')
            ->select(['er.id', 'er.size','er.remark', 'er.created_at', 'e.title', 'e.place', 'e.image', 'e.registration_fee', 'e.from_date', 'e.to_date', 's.FullName', 's.Batch', 's.Size', 's.PhoneNumber', 's.Email', 's.UserId'])
            ->leftJoin('events as e', 'e.id', '=', 'er.event_id')
            ->leftJoin('students as s', 's.id', '=', 'er.student_id')
            ->when($query, function ($sql) use ($query) {
                $sql->where(function ($q) use ($query) {
                    $q->where('s.FullName', 'like', "%$query%")
                        ->orWhere('s.Batch', '=', $query)
                        ->orWhere('s.PhoneNumber', '=', $query);
                });
            })
            ->when($event_id, function ($sql) use ($event_id) {
                $sql->where('er.event_id', '=', $event_id);
            })
            ->when($batch, function ($sql) use ($batch) {
                $sql->where('s.Batch', '=', $batch);
            })
            ->when($size, function ($sql) use ($size) {
                $sql->where('er.size', '=', $size);
            })
            ->when($remark, function ($sql) use ($remark) {
                $sql->where('er.remark', '=', $remark);
            })
            ->when($start && $end, function ($sql) use ($start, $end) {
                if ($start < $end) {
                    $sql->whereBetween(DB::raw('DATE(er.created_at)'), [$start, $end]);
                } else {
                    $sql->whereDate('er.created_at', '=', $start);
                }
            })
            ->orderBy('er.id', 'desc')
            ->get();
        return view('Admin.event.report.print', compact('events'));
    }

    private function getSize()
    {
        return ['M', 'L', 'XL', 'XXL'];
    }
    private function getremark()
    {
        return ['Satkhira', 'Dhaka'];
    }
}
