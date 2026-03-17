<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventField;
use App\Models\EventFieldValue;
use App\Models\EventPayment;
use App\Models\EventRegistration;
use App\Models\students;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\ImageCompressor;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $status = $request->get('status', 'active');

        $query = Event::query();
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }
        // 'all' shows everything

        $events = $query->orderByDesc('is_active')->orderByDesc('id')->paginate(10)->appends(['status' => $status]);

        $totalEvents = Event::count();
        $activeCount = Event::where('is_active', true)->count();
        $inactiveCount = $totalEvents - $activeCount;
        $total = EventPayment::whereIsActive(true)->count();
        $total_amount = EventPayment::whereIsActive(true)->sum('amount');

        return view('Admin.event.index', compact('events', 'total', 'total_amount', 'totalEvents', 'activeCount', 'inactiveCount', 'status'));
    }

    public function create()
    {
        return view('Admin.event.create');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|min:2|max:200',
            'category' => 'required|numeric|in:1,2',
            'place' => 'required|string|min:2|max:200',
            'from_date' => 'required|date|min:2|max:50',
            'from_time' => 'nullable|date_format:H:i',
            'to_date' => 'required|date|min:2|max:50|after_or_equal:from_date',
            'to_time' => 'nullable|date_format:H:i',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|min:4|max:4024',
            'description' => 'required|string|min:10',
            'registration_fee' => 'nullable|numeric|min:0',
            'is_payment_required' => 'nullable|numeric|in:0,1',
            'guest_enabled' => 'nullable|numeric|in:0,1',
            'guest_fee' => 'nullable|numeric|min:0',
            'max_guests' => 'nullable|integer|min:1|max:50',
            'guest_label' => 'nullable|string|max:100',
            'donation_enabled' => 'nullable|numeric|in:0,1',
            'donation_title' => 'nullable|string|max:200',
            'is_view_on_web' => 'nullable|numeric|in:0,1',
            'sequence' => 'nullable|numeric|min:0',
            'is_active' => 'required|numeric|in:0,1'
        ]);

        $data['is_view_on_size'] = 0;
        $data['size_name'] = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = Str::lower($file->getClientOriginalExtension());
            $data['image'] = Str::lower(uniqid() . rand()) . '.' . $ext;
            ImageCompressor::compressAndMove($file, 'storage/event/', $data['image'], 1200);
        }

        $data['created_by'] = auth()->id();
        $item = Event::create($data);

        // Save dynamic fields
        if ($request->has('fields')) {
            foreach ($request->input('fields', []) as $index => $field) {
                if (empty($field['label'])) continue;
                $options = null;
                $fieldType = !empty($field['type']) ? $field['type'] : 'text';
                
                if (in_array($fieldType, ['select', 'radio', 'checkbox']) && !empty($field['options'])) {
                    $options = array_map('trim', explode(',', $field['options']));
                } elseif ($fieldType === 'guest_counter') {
                    // Store guest counter settings as options array
                    $options = [
                        'fee_per_guest' => (float) ($field['fee_per_guest'] ?? 0),
                        'max_guests' => (int) ($field['max_guests'] ?? 10),
                    ];
                }
                
                EventField::create([
                    'event_id'    => $item->id,
                    'label'       => $field['label'],
                    'type'        => $fieldType,
                    'options'     => $options,
                    'placeholder' => $field['placeholder'] ?? null,
                    'is_required' => isset($field['is_required']) ? true : false,
                    'sort_order'  => $index,
                    'is_active'   => true,
                ]);
            }
        }

        return redirect()
            ->back()
            ->with(['success' => $item->title . ' has been created']);
    }

    public function edit($id)
    {
        $event = Event::with('fields')->findOrFail($id);
        return view('Admin.event.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|string|min:2|max:200',
            'category' => 'required|numeric|in:1,2',
            'place' => 'required|string|min:2|max:200',
            'from_date' => 'required|date|min:2|max:50',
            'from_time' => 'nullable|date_format:H:i',
            'to_date' => 'required|date|min:2|max:50|after_or_equal:from_date',
            'to_time' => 'nullable|date_format:H:i',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|min:4|max:4024',
            'description' => 'required|string|min:10',
            'registration_fee' => 'nullable|numeric|min:0',
            'is_payment_required' => 'nullable|numeric|in:0,1',
            'guest_enabled' => 'nullable|numeric|in:0,1',
            'guest_fee' => 'nullable|numeric|min:0',
            'max_guests' => 'nullable|integer|min:1|max:50',
            'guest_label' => 'nullable|string|max:100',
            'donation_enabled' => 'nullable|numeric|in:0,1',
            'donation_title' => 'nullable|string|max:200',
            'is_view_on_web' => 'nullable|numeric|in:0,1',
            'sequence' => 'nullable|numeric|min:0',
            'is_active' => 'required|numeric|in:0,1',
        ]);

        $data['is_view_on_size'] = 0;
        $data['size_name'] = null;

        $item = Event::findOrFail($id);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = Str::lower($file->getClientOriginalExtension());
            $data['image'] = Str::lower(uniqid() . rand()) . '.' . $ext;
            ImageCompressor::compressAndMove($file, 'storage/event/', $data['image'], 1200);
            // Delete old image
            $oldImagePath = public_path('storage/event/' . $item->image);
            if ($item->image && file_exists($oldImagePath)) {
                @unlink($oldImagePath);
            }
        }

        $data['updated_by'] = auth()->id();
        $item->update($data);

        // Sync dynamic fields
        $existingFieldIds = [];
        if ($request->has('fields')) {
            foreach ($request->input('fields', []) as $index => $field) {
                if (empty($field['label'])) continue;
                $options = null;
                $fieldType = !empty($field['type']) ? $field['type'] : 'text';
                
                if (in_array($fieldType, ['select', 'radio', 'checkbox']) && !empty($field['options'])) {
                    $options = array_map('trim', explode(',', $field['options']));
                } elseif ($fieldType === 'guest_counter') {
                    // Store guest counter settings as options array
                    $options = [
                        'fee_per_guest' => (float) ($field['fee_per_guest'] ?? 0),
                        'max_guests' => (int) ($field['max_guests'] ?? 10),
                    ];
                }
                
                $fieldData = [
                    'event_id'    => $item->id,
                    'label'       => $field['label'],
                    'type'        => $fieldType,
                    'options'     => $options,
                    'placeholder' => $field['placeholder'] ?? null,
                    'is_required' => isset($field['is_required']) ? true : false,
                    'sort_order'  => $index,
                    'is_active'   => true,
                ];
                if (!empty($field['id'])) {
                    $ef = EventField::find($field['id']);
                    if ($ef) { $ef->update($fieldData); $existingFieldIds[] = $ef->id; }
                } else {
                    $ef = EventField::create($fieldData);
                    $existingFieldIds[] = $ef->id;
                }
            }
        }
        // Remove fields that were deleted by user
        EventField::where('event_id', $item->id)
            ->whereNotIn('id', $existingFieldIds)
            ->delete();

        return redirect()
            ->back()
            ->with(['success' => $item->title . ' has been updated']);
    }

    public function view($id)
    {
        $event = Event::with(['creator', 'fields'])->findOrFail($id);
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
                EventField::where('event_id', $item->id)->delete();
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

    // ==============================
    // Manual Registration
    // ==============================

    public function manualRegistration()
    {
        // Show all events for admin manual registration (not just active ones)
        $events = Event::orderByDesc('id')->get();
        return view('Admin.event.manual_registration', compact('events'));
    }

    public function searchMember(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $members = students::where('Status', true)
            ->where(function ($query) use ($q) {
                $query->where('UserId', 'like', "%{$q}%")
                    ->orWhere('FullName', 'like', "%{$q}%")
                    ->orWhere('PhoneNumber', 'like', "%{$q}%");
            })
            ->limit(10)
            ->get(['id', 'UserId', 'FullName', 'PhoneNumber', 'Batch', 'BloodGroup']);

        return response()->json($members);
    }

    public function checkRegistration(Request $request)
    {
        $eventId = $request->get('event_id');
        $studentId = $request->get('student_id');

        if (!$eventId || !$studentId) {
            return response()->json(['registered' => false]);
        }

        $existing = EventRegistration::where('event_id', $eventId)
            ->where('student_id', $studentId)
            ->first();

        if ($existing) {
            return response()->json([
                'registered' => true,
                'token' => $existing->token,
                'guest_count' => (int) $existing->guest_count,
                'donation_amount' => (float) $existing->donation_amount,
                'total_amount' => (float) $existing->total_amount,
                'size' => $existing->size,
            ]);
        }

        return response()->json(['registered' => false]);
    }

    public function manualRegistrationSubmit(Request $request)
    {
        $request->validate([
            'event_id' => 'required|numeric|exists:events,id',
            'student_id' => 'required|numeric|exists:students,id',
            'guest_count' => 'nullable|integer|min:0',
            'teacher_count' => 'nullable|integer|min:0',
            'teacher_phone' => 'nullable|string|max:20',
            'donation_amount' => 'nullable|numeric|min:0',
            'size' => 'nullable|string|max:50',
        ]);

        $event = Event::findOrFail($request->event_id);
        $student = students::findOrFail($request->student_id);

        $guestCount = (int) ($request->guest_count ?? 0);
        $teacherCount = (int) ($request->teacher_count ?? 0);
        $teacherPhone = $request->teacher_phone;
        $donationAmount = (float) ($request->donation_amount ?? 0);

        // Check if already registered
        $existing = EventRegistration::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing) {
            // Update mode: add new guests/teachers/donation on top
            $newGuestCount = $guestCount;
            $newTeacherCount = $teacherCount;
            $newDonation = $donationAmount;

            $additionalAmount = 0;
            if ($event->guest_enabled && $newGuestCount > $existing->guest_count) {
                $extraGuests = $newGuestCount - $existing->guest_count;
                $additionalAmount += $extraGuests * ($event->guest_fee ?? 0);
            }
            // Teachers are FREE - no additional fee
            $existingTeachers = (int) ($existing->teacher_count ?? 0);
            if ($newDonation > $existing->donation_amount) {
                $additionalAmount += ($newDonation - $existing->donation_amount);
            }

            $newTotal = $existing->total_amount + $additionalAmount;

            DB::transaction(function () use ($existing, $event, $student, $newGuestCount, $newTeacherCount, $teacherPhone, $newDonation, $newTotal, $additionalAmount, $request) {
                $existing->update([
                    'guest_count' => $newGuestCount,
                    'teacher_count' => $newTeacherCount,
                    'teacher_phone' => $teacherPhone ?: $existing->teacher_phone,
                    'donation_amount' => $newDonation,
                    'total_amount' => $newTotal,
                    'size' => $request->size ?: $existing->size,
                ]);

                if ($additionalAmount > 0) {
                    EventPayment::create([
                        'event_id' => $event->id,
                        'student_id' => $student->id,
                        'order_id' => 'MANUAL-UPD-' . time() . '-' . $student->id,
                        'amount' => $additionalAmount,
                        'payment_status' => 'paid',
                        'payment_note' => 'Manual update: guest/teacher/donation added by admin',
                    ]);
                }

                // Send SMS to teacher if phone provided
                if ($teacherPhone && $newTeacherCount > 0) {
                    $this->sendTeacherSms($teacherPhone, $event, $existing, $newTeacherCount);
                }
            });

            return redirect()->back()->with('success', $student->FullName . ' — registration updated! Token: ' . $existing->token . ($additionalAmount > 0 ? ' | Additional: ৳' . number_format($additionalAmount) : ''));
        }

        // New registration
        $totalAmount = $event->registration_fee;
        if ($event->guest_enabled && $guestCount > 0) {
            $totalAmount += $guestCount * ($event->guest_fee ?? 0);
        }
        // Teachers are FREE - no fee added
        $totalAmount += $donationAmount;

        $registration = null;
        DB::transaction(function () use ($event, $student, $guestCount, $teacherCount, $teacherPhone, $donationAmount, $totalAmount, $request, &$registration) {
            $registration = EventRegistration::create([
                'event_id' => $event->id,
                'student_id' => $student->id,
                'payment_status' => 'paid',
                'total_amount' => $totalAmount,
                'guest_count' => $guestCount,
                'teacher_count' => $teacherCount,
                'teacher_phone' => $teacherPhone,
                'donation_amount' => $donationAmount,
                'size' => $request->size,
                'remark' => 'manual',
            ]);

            EventPayment::create([
                'event_id' => $event->id,
                'student_id' => $student->id,
                'order_id' => 'MANUAL-' . time() . '-' . $student->id,
                'amount' => $totalAmount,
                'payment_status' => 'paid',
                'payment_note' => 'Manual registration by admin',
            ]);

            // Send SMS to member
            $this->sendManualRegSms($student, $event, $registration);

            // Send SMS to teacher if phone provided
            if ($teacherPhone && $teacherCount > 0) {
                $this->sendTeacherSms($teacherPhone, $event, $registration, $teacherCount);
            }
        });

        return redirect()->back()->with('success', $student->FullName . ' (' . $student->UserId . ') has been registered successfully! SMS sent.');
    }

    private function sendTeacherSms($phone, $event, $registration, $teacherCount)
    {
        try {
            $url = "http://bulksmsbd.net/api/smsapi";
            $message = "Dear Teacher, You're invited to " . $event->title . "!\nToken: " . $registration->token . "\nTeachers: " . $teacherCount . "\n-EXSGHS";
            $data = [
                "api_key" => "7Jq0TiUNZ7N4kEaaXLCy",
                "senderid" => "8809617612499",
                "number" => $phone,
                "message" => $message,
                "type" => "text"
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_exec($ch);
            curl_close($ch);
        } catch (\Exception $e) {
            \Log::error('Teacher SMS failed: ' . $e->getMessage());
        }
    }

    private function sendManualRegSms($student, $event, $registration)
    {
        try {
            $url = "http://bulksmsbd.net/api/smsapi";
            $message = "Success! " . $event->title . "\nToken: " . $registration->token . "\n-EXSGHS";
            $data = [
                "api_key" => "7Jq0TiUNZ7N4kEaaXLCy",
                "senderid" => "8809617612499",
                "number" => $student->PhoneNumber,
                "message" => $message,
                "type" => "text"
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_exec($ch);
            curl_close($ch);
        } catch (\Exception $e) {
            \Log::error('Manual reg SMS failed: ' . $e->getMessage());
        }
    }

    public function report()
    {
        $batchs = students::select('Batch')
            ->orderByDesc('Batch')
            ->whereStatus(true)
            ->groupBy('Batch')
            ->get();

        // Active events first, then by latest
        $events = Event::select('id', 'title', 'is_active')
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->get();

        return view('Admin.event.report.index', compact('batchs', 'events'));
    }

    /**
     * AJAX: Return custom fields for a specific event
     */
    public function reportFields($eventId)
    {
        $fields = EventField::where('event_id', $eventId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'label', 'type', 'options']);

        // Also return event settings
        $event = Event::find($eventId);
        $eventSettings = [
            'guest_enabled' => $event ? (bool)$event->guest_enabled : false,
            'guest_label' => $event ? ($event->guest_label ?? 'Guests') : 'Guests',
            'category' => $event ? $event->category : 1,
        ];

        return response()->json([
            'fields' => $fields,
            'event_settings' => $eventSettings,
        ]);
    }

    public function result(Request $request)
    {
        $request->validate([
            'event_id' => 'nullable|numeric|min:1',
            'batch' => 'nullable|numeric|digits:4',
            'from_date' => 'nullable|date|size:10',
            'to_date' => 'nullable|date|size:10',
            'keyword' => 'nullable|string|min:2',
        ]);

        $event_id = $request->get('event_id');
        $batch = $request->get('batch');
        $start = $request->get('from_date');
        $end = $request->get('to_date');
        $query = $request->get('keyword');
        $customFilters = $request->get('custom_field', []);

        // Load custom fields if specific event selected
        $eventFields = collect();
        if ($event_id) {
            $eventFields = EventField::where('event_id', $event_id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        $registrations = DB::table('event_registrations as er')
            ->select(['er.id', 'er.remark', 'er.guest_count', 'er.donation_amount', 'er.total_amount', 'er.created_at', 'e.title', 'e.place', 'e.image', 'e.registration_fee', 'e.from_date', 'e.to_date', 's.FullName', 's.Batch', 's.PhoneNumber', 's.Email', 's.UserId'])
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
            ->when($start && $end, function ($sql) use ($start, $end) {
                if ($start < $end) {
                    $sql->whereBetween(DB::raw('DATE(er.created_at)'), [$start, $end]);
                } else {
                    $sql->whereDate('er.created_at', '=', $start);
                }
            });

        // Filter by custom field values
        if (is_array($customFilters)) {
            foreach ($customFilters as $fieldId => $value) {
                if (!empty($value)) {
                    $registrations->whereExists(function ($sub) use ($fieldId, $value) {
                        $sub->select(DB::raw(1))
                            ->from('event_field_values as efv')
                            ->whereColumn('efv.event_registration_id', 'er.id')
                            ->where('efv.event_field_id', $fieldId)
                            ->where('efv.value', 'like', "%{$value}%");
                    });
                }
            }
        }

        $registrations = $registrations->orderBy('er.id', 'desc')->paginate(20);

        // Attach custom field values to each registration
        if ($event_id && $eventFields->isNotEmpty()) {
            $regIds = $registrations->pluck('id')->toArray();
            if (!empty($regIds)) {
                $fieldValues = EventFieldValue::whereIn('event_registration_id', $regIds)
                    ->get()
                    ->groupBy('event_registration_id');

                foreach ($registrations as $reg) {
                    $reg->field_values = $fieldValues->get($reg->id, collect())->keyBy('event_field_id');
                }
            }
        }

        return view('Admin.event.report.result', compact('registrations', 'eventFields', 'event_id'));
    }

    /**
     * AJAX: Return report data as JSON for live display
     */
    public function reportData(Request $request)
    {
        $event_id = $request->get('event_id');
        $batch = $request->get('batch');
        $start = $request->get('from_date');
        $end = $request->get('to_date');
        $query = $request->get('keyword');
        $customFilters = $request->get('custom_field', []);

        // Load custom fields if specific event selected
        $eventFields = collect();
        if ($event_id) {
            $eventFields = EventField::where('event_id', $event_id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        // Get event settings for guest info
        $eventSettings = null;
        if ($event_id) {
            $event = Event::find($event_id);
            $eventSettings = [
                'guest_enabled' => $event ? (bool)$event->guest_enabled : false,
                'guest_label' => $event ? ($event->guest_label ?? 'Guests') : 'Guests',
                'donation_enabled' => $event ? (bool)$event->donation_enabled : false,
                'donation_title' => $event ? ($event->donation_title ?? 'Donation') : 'Donation',
                'category' => $event ? $event->category : 1,
            ];
        }

        $registrations = DB::table('event_registrations as er')
            ->select(['er.id', 'er.remark', 'er.created_at', 'er.token', 'er.guest_count', 'er.teacher_count', 'er.donation_amount', 'er.total_amount', 'er.payment_status', 'e.title', 'e.place', 'e.image', 'e.registration_fee', 'e.from_date', 'e.to_date', 'e.guest_enabled', 'e.donation_enabled', 'e.category', 's.FullName', 's.Batch', 's.PhoneNumber', 's.Email', 's.UserId'])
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
            ->when($start && $end, function ($sql) use ($start, $end) {
                if ($start < $end) {
                    $sql->whereBetween(DB::raw('DATE(er.created_at)'), [$start, $end]);
                } else {
                    $sql->whereDate('er.created_at', '=', $start);
                }
            });

        // Filter by custom field values
        if (is_array($customFilters)) {
            foreach ($customFilters as $fieldId => $value) {
                if (!empty($value)) {
                    $registrations->whereExists(function ($sub) use ($fieldId, $value) {
                        $sub->select(DB::raw(1))
                            ->from('event_field_values as efv')
                            ->whereColumn('efv.event_registration_id', 'er.id')
                            ->where('efv.event_field_id', $fieldId)
                            ->where('efv.value', 'like', "%{$value}%");
                    });
                }
            }
        }

        $registrations = $registrations->orderBy('er.id', 'desc')->get();

        // Attach custom field values
        if ($event_id && $eventFields->isNotEmpty()) {
            $regIds = $registrations->pluck('id')->toArray();
            if (!empty($regIds)) {
                $fieldValues = EventFieldValue::whereIn('event_registration_id', $regIds)
                    ->get()
                    ->groupBy('event_registration_id');

                foreach ($registrations as $reg) {
                    $fv = $fieldValues->get($reg->id, collect())->keyBy('event_field_id');
                    $reg->field_values = [];
                    foreach ($eventFields as $field) {
                        $reg->field_values[$field->id] = $fv->has($field->id) ? $fv[$field->id]->value : null;
                    }
                }
            }
        }

        return response()->json([
            'total' => $registrations->count(),
            'fields' => $eventFields->map(fn($f) => ['id' => $f->id, 'label' => $f->label, 'type' => $f->type]),
            'data' => $registrations,
            'event_id' => $event_id,
            'event_settings' => $eventSettings,
        ]);
    }

    public function print(Request $request)
    {
        $request->validate([
            'event_id' => 'nullable|numeric|min:1',
            'batch' => 'nullable|numeric|digits:4',
            'from_date' => 'nullable|date|size:10',
            'to_date' => 'nullable|date|size:10',
            'keyword' => 'nullable|string|min:2',
        ]);

        $event_id = $request->get('event_id');
        $batch = $request->get('batch');
        $start = $request->get('from_date');
        $end = $request->get('to_date');
        $query = $request->get('keyword');
        $customFilters = $request->get('custom_field', []);

        // Load custom fields if specific event selected
        $eventFields = collect();
        if ($event_id) {
            $eventFields = EventField::where('event_id', $event_id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        $registrations = DB::table('event_registrations as er')
            ->select(['er.id', 'er.remark', 'er.token', 'er.guest_count', 'er.teacher_count', 'er.donation_amount', 'er.total_amount', 'er.created_at', 'e.title', 'e.place', 'e.image', 'e.registration_fee', 'e.from_date', 'e.to_date', 'e.guest_enabled', 'e.guest_label', 'e.donation_enabled', 'e.donation_title', 'e.category', 's.FullName', 's.Batch', 's.PhoneNumber', 's.Email', 's.UserId'])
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
            ->when($start && $end, function ($sql) use ($start, $end) {
                if ($start < $end) {
                    $sql->whereBetween(DB::raw('DATE(er.created_at)'), [$start, $end]);
                } else {
                    $sql->whereDate('er.created_at', '=', $start);
                }
            });

        // Filter by custom field values
        if (is_array($customFilters)) {
            foreach ($customFilters as $fieldId => $value) {
                if (!empty($value)) {
                    $registrations->whereExists(function ($sub) use ($fieldId, $value) {
                        $sub->select(DB::raw(1))
                            ->from('event_field_values as efv')
                            ->whereColumn('efv.event_registration_id', 'er.id')
                            ->where('efv.event_field_id', $fieldId)
                            ->where('efv.value', 'like', "%{$value}%");
                    });
                }
            }
        }

        $registrations = $registrations->orderBy('er.id', 'desc')->get();

        // Attach custom field values to each registration
        if ($event_id && $eventFields->isNotEmpty()) {
            $regIds = $registrations->pluck('id')->toArray();
            if (!empty($regIds)) {
                $fieldValues = EventFieldValue::whereIn('event_registration_id', $regIds)
                    ->get()
                    ->groupBy('event_registration_id');

                foreach ($registrations as $reg) {
                    $reg->field_values = $fieldValues->get($reg->id, collect())->keyBy('event_field_id');
                }
            }
        }

        // Get event title for print header
        $eventTitle = $event_id ? Event::find($event_id)?->title : null;
        $event = $event_id ? Event::find($event_id) : null;

        return view('Admin.event.report.print', compact('registrations', 'eventFields', 'event_id', 'eventTitle', 'event'));
    }

    /**
     * Show edit form for a single registration
     */
    public function editRegistration($id)
    {
        $registration = EventRegistration::with(['event.activeFields', 'student', 'fieldValues'])->findOrFail($id);
        $fieldValues = $registration->fieldValues->keyBy('event_field_id');
        return view('Admin.event.report.edit_registration', compact('registration', 'fieldValues'));
    }

    /**
     * Update a registration's custom field values
     */
    public function updateRegistration(Request $request, $id)
    {
        $registration = EventRegistration::with('event.activeFields')->findOrFail($id);

        // Update custom field values
        if ($request->has('fields')) {
            foreach ($request->input('fields', []) as $fieldId => $value) {
                EventFieldValue::updateOrCreate(
                    ['event_registration_id' => $registration->id, 'event_field_id' => $fieldId],
                    ['value' => $value]
                );
            }
        }

        // Update remark
        if ($request->has('remark')) {
            $registration->update(['remark' => $request->input('remark')]);
        }

        return redirect()->back()->with('success', 'Registration updated successfully.');
    }

    /**
     * Delete a registration and its field values
     */
    public function deleteRegistration($id)
    {
        $registration = EventRegistration::findOrFail($id);
        $eventTitle = $registration->event?->title ?? 'Unknown Event';

        DB::transaction(function () use ($registration) {
            EventFieldValue::where('event_registration_id', $registration->id)->delete();
            EventPayment::where('event_id', $registration->event_id)
                ->where('student_id', $registration->student_id)->delete();
            $registration->delete();
        });

        return response()->json(['success' => 'Registration deleted successfully.']);
    }

    /**
     * Print tokens in card format (2 per row for A4)
     */
    public function printTokens(Request $request)
    {
        $request->validate([
            'event_id' => 'required|numeric|min:1',
            'batch' => 'nullable|numeric|digits:4',
            'from_date' => 'nullable|date|size:10',
            'to_date' => 'nullable|date|size:10',
            'keyword' => 'nullable|string|min:2',
        ]);

        $event_id = $request->get('event_id');
        $batch = $request->get('batch');
        $start = $request->get('from_date');
        $end = $request->get('to_date');
        $query = $request->get('keyword');

        $event = Event::findOrFail($event_id);

        $registrations = DB::table('event_registrations as er')
            ->select([
                'er.id', 'er.token', 'er.guest_count', 'er.teacher_count', 'er.total_amount', 'er.payment_status', 'er.created_at', 'er.remark',
                'e.title', 'e.place', 'e.from_date as event_date', 'e.registration_fee',
                's.FullName', 's.Batch', 's.PhoneNumber'
            ])
            ->leftJoin('events as e', 'e.id', '=', 'er.event_id')
            ->leftJoin('students as s', 's.id', '=', 'er.student_id')
            ->where('er.event_id', '=', $event_id)
            ->when($query, function ($sql) use ($query) {
                $sql->where(function ($q) use ($query) {
                    $q->where('s.FullName', 'like', "%$query%")
                        ->orWhere('s.Batch', '=', $query)
                        ->orWhere('s.PhoneNumber', '=', $query);
                });
            })
            ->when($batch, function ($sql) use ($batch) {
                $sql->where('s.Batch', '=', $batch);
            })
            ->when($start && $end, function ($sql) use ($start, $end) {
                if ($start < $end) {
                    $sql->whereBetween(DB::raw('DATE(er.created_at)'), [$start, $end]);
                } else {
                    $sql->whereDate('er.created_at', '=', $start);
                }
            })
            ->orderBy('er.id', 'asc')
            ->get();

        return view('Admin.event.report.print_tokens', compact('registrations', 'event'));
    }
}
