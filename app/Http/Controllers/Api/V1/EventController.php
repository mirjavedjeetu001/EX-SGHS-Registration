<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventField;
use App\Models\EventFieldValue;
use App\Models\EventRegistration;
use App\Models\students;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::where('is_active', true)->where('is_view_on_web', true);

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $events = $query->orderByDesc('sequence')->orderByDesc('id')->paginate(10);

        $events->getCollection()->transform(function ($event) {
            return $this->formatEvent($event);
        });

        return response()->json([
            'success' => true,
            'events' => $events,
        ]);
    }

    public function show($id)
    {
        $event = Event::with('activeFields')->where('is_active', true)->where('is_view_on_web', true)->findOrFail($id);

        return response()->json([
            'success' => true,
            'event' => $this->formatEventDetail($event),
        ]);
    }

    public function myRegistrations(Request $request)
    {
        $student = $request->user('sanctum');

        $registrations = EventRegistration::with(['event', 'fieldValues.field'])
            ->where('student_id', $student->id)
            ->orderByDesc('created_at')
            ->get();

        $data = $registrations->map(function ($reg) {
            return [
                'id' => $reg->id,
                'event_id' => $reg->event_id,
                'event_title' => $reg->event->title ?? 'Unknown',
                'event_image' => $reg->event ? $this->getEventImageUrl($reg->event) : null,
                'token' => $reg->token,
                'guest_count' => $reg->guest_count,
                'teacher_count' => $reg->teacher_count,
                'total_amount' => (float) $reg->total_amount,
                'donation_amount' => (float) ($reg->donation_amount ?? 0),
                'payment_status' => $reg->payment_status,
                'remark' => $reg->remark,
                'created_at' => $reg->created_at,
            ];
        });

        return response()->json([
            'success' => true,
            'registrations' => $data,
        ]);
    }

    public function register(Request $request, $id)
    {
        $student = $request->user('sanctum');

        $event = Event::with('activeFields')->where('is_active', true)->where('is_view_on_web', true)->findOrFail($id);

        $existingReg = EventRegistration::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingReg) {
            return response()->json([
                'success' => false,
                'message' => 'You have already registered for this event!',
                'existing_registration' => [
                    'id' => $existingReg->id,
                    'token' => $existingReg->token,
                    'payment_status' => $existingReg->payment_status,
                ],
            ], 409);
        }

        $request->validate([
            'guest_count' => 'nullable|integer|min:0',
            'donation_amount' => 'nullable|numeric|min:0',
            'remark' => 'nullable|string',
            'custom_fields' => 'nullable|array',
        ]);

        $guestCount = intval($request->input('guest_count', 0));
        $donationAmount = floatval($request->input('donation_amount', 0));

        if (!$event->is_payment_required) {
            $registration = EventRegistration::create([
                'event_id' => $event->id,
                'student_id' => $student->id,
                'remark' => $request->input('remark'),
                'guest_count' => $guestCount,
                'donation_amount' => 0,
                'total_amount' => 0,
                'payment_status' => 'free',
            ]);

            $this->saveCustomFields($request, $registration);

            return response()->json([
                'success' => true,
                'message' => 'Registration successful!',
                'registration' => [
                    'id' => $registration->id,
                    'token' => $registration->token,
                    'payment_status' => 'free',
                ],
            ]);
        }

        $registrationFee = floatval($event->registration_fee);
        $guestFee = floatval($event->guest_fee ?? 0);
        $totalAmount = $registrationFee + ($guestCount * $guestFee) + $donationAmount;

        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'remark' => $request->input('remark'),
            'guest_count' => $guestCount,
            'donation_amount' => $donationAmount,
            'total_amount' => $totalAmount,
            'payment_status' => 'pending',
        ]);

        $this->saveCustomFields($request, $registration);

        return response()->json([
            'success' => true,
            'message' => 'Registration created. Please complete the payment.',
            'registration' => [
                'id' => $registration->id,
                'token' => $registration->token,
                'payment_status' => 'pending',
                'total_amount' => $totalAmount,
            ],
            'payment_required' => true,
            'payment_info' => [
                'amount' => $totalAmount,
                'customer_name' => $student->FullName,
                'customer_phone' => $student->PhoneNumber,
                'customer_email' => $student->Email,
                'order_id' => $student->UserId,
                'event_id' => $event->id,
                'event_title' => $event->title,
            ],
        ]);
    }

    public function addGuests(Request $request, $id)
    {
        $student = $request->user('sanctum');

        $event = Event::where('is_active', true)->findOrFail($id);

        if (!$event->guest_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'Guest registration is not enabled for this event.',
            ], 400);
        }

        $request->validate([
            'additional_guests' => 'required|integer|min:1',
        ]);

        $existingReg = EventRegistration::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->first();

        if (!$existingReg) {
            return response()->json([
                'success' => false,
                'message' => 'You have not registered for this event yet.',
            ], 404);
        }

        $additionalGuests = $request->additional_guests;
        $guestFee = floatval($event->guest_fee ?? 0);
        $additionalAmount = $additionalGuests * $guestFee;

        $newGuestCount = $existingReg->guest_count + $additionalGuests;
        $newTotal = $existingReg->total_amount + $additionalAmount;

        $existingReg->update([
            'guest_count' => $newGuestCount,
            'total_amount' => $newTotal,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Added {$additionalGuests} guest(s). Please complete payment.",
            'registration' => [
                'id' => $existingReg->id,
                'token' => $existingReg->token,
                'guest_count' => $newGuestCount,
                'total_amount' => $newTotal,
                'additional_amount' => $additionalAmount,
            ],
            'payment_required' => $additionalAmount > 0,
            'payment_info' => [
                'amount' => $additionalAmount,
                'customer_name' => $student->FullName,
                'customer_phone' => $student->PhoneNumber,
                'customer_email' => $student->Email,
                'order_id' => $student->UserId,
                'event_id' => $event->id,
                'event_title' => $event->title,
            ],
        ]);
    }

    private function saveCustomFields(Request $request, $registration)
    {
        $customFields = $request->input('custom_fields', []);
        if (!empty($customFields) && $registration) {
            foreach ($customFields as $fieldId => $value) {
                if ($value !== null && $value !== '') {
                    EventFieldValue::create([
                        'event_registration_id' => $registration->id,
                        'event_field_id' => $fieldId,
                        'value' => is_array($value) ? implode(', ', $value) : $value,
                    ]);
                }
            }
        }
    }

    private function formatEvent($event)
    {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'category' => $event->category,
            'place' => $event->place,
            'from_date' => $event->from_date,
            'from_time' => $event->from_time,
            'to_date' => $event->to_date,
            'to_time' => $event->to_time,
            'image_url' => $this->getEventImageUrl($event),
            'registration_fee' => (float) $event->registration_fee,
            'is_payment_required' => (bool) $event->is_payment_required,
            'guest_enabled' => (bool) $event->guest_enabled,
            'guest_fee' => (float) ($event->guest_fee ?? 0),
            'max_guests' => $event->max_guests,
            'donation_enabled' => (bool) $event->donation_enabled,
            'donation_title' => $event->donation_title,
            'total_view' => $event->total_view,
            'total_like' => $event->total_like,
            'is_active' => (bool) $event->is_active,
        ];
    }

    private function formatEventDetail($event)
    {
        $data = $this->formatEvent($event);
        $data['description'] = $event->description;
        $data['guest_label'] = $event->guest_label;
        $data['fields'] = $event->activeFields->map(function ($field) {
            return [
                'id' => $field->id,
                'label' => $field->label,
                'type' => $field->type,
                'options' => $field->options,
                'placeholder' => $field->placeholder,
                'is_required' => $field->is_required,
                'sort_order' => $field->sort_order,
            ];
        });
        return $data;
    }

    private function getEventImageUrl($event)
    {
        if ($event->image) {
            $paths = [
                storage_path('app/public/event/' . $event->image),
                base_path('storage/event/' . $event->image),
            ];
            foreach ($paths as $path) {
                if (file_exists($path)) {
                    return url('storage/event/' . $event->image);
                }
            }
        }
        return null;
    }
}
