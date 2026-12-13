<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['room.roomType', 'guest', 'invoice'])->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->whereHas('guest', fn ($g) => $g->where('full_name', 'like', "%{$search}%"))
                  ->orWhereHas('room', fn ($r) => $r->where('room_number', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status') && in_array($request->string('status'), ['reserved', 'checked_in', 'checked_out', 'cancelled'], true)) {
            $query->where('status', $request->string('status'));
        }

        $bookings = $query->get();
        $rooms = Room::with('roomType')->orderBy('room_number')->get();
        $guests = Guest::orderBy('full_name')->get();

        if ($request->wantsJson()) {
            return response()->json(['data' => $bookings]);
        }

        return view('bookings.index', compact('bookings', 'rooms', 'guests'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'guest_id' => ['required', 'exists:guests,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
        ]);

        $checkIn = Carbon::parse($validated['check_in_date'])->toDateString();
        $checkOut = Carbon::parse($validated['check_out_date'])->toDateString();

        $hasOverlap = Booking::where('room_id', $validated['room_id'])
            ->whereIn('status', ['reserved', 'checked_in'])
            ->where('check_in_date', '<', $checkOut)
            ->where('check_out_date', '>', $checkIn)
            ->exists();

        if ($hasOverlap) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Selected room is already booked for these dates.',
                ], 422);
            }

            return back()
                ->withInput()
                ->with('error', 'ရွေးထားသော ရက်အတွင်း ဤအခန်း booking ရှိနေပါသည်။')
                ->withErrors(['room_id' => 'ရွေးထားသော ရက်အတွင်း ဤအခန်း booking ရှိနေပါသည်။']);
        }

        $booking = DB::transaction(function () use ($validated, $checkIn, $checkOut) {
            $room = Room::with('roomType')->findOrFail($validated['room_id']);

            $nights = max(
                1,
                Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut))
            );

            $basePrice = (float) ($room->roomType?->base_price ?? 0);
            $roomCharge = $nights * $basePrice;

            $createdBooking = Booking::create([
                'room_id' => $room->id,
                'guest_id' => $validated['guest_id'],
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'status' => 'reserved',
            ]);

            Invoice::create([
                'booking_id' => $createdBooking->id,
                'room_charge' => $roomCharge,
                'extra_charge' => 0,
                'total_amount' => $roomCharge,
                'payment_status' => 'unpaid',
            ]);

            return $createdBooking->load(['room.roomType', 'guest', 'invoice']);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Booking created successfully.',
                'data' => $booking,
            ], 201);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking အောင်မြင်စွာ ပြုလုပ်ပြီးပါပြီ။');
    }

    public function checkIn(Booking $booking): RedirectResponse|JsonResponse
    {
        if ($booking->status !== 'reserved') {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Only reserved bookings can be checked in.',
                ], 422);
            }

            return back()->with('error', 'Reserved အခြေအနေရှိ booking များကိုသာ Check-in လုပ်နိုင်ပါသည်။');
        }

        DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'checked_in',
                'checked_in_at' => now(),
            ]);

            $booking->room()->update([
                'status' => 'occupied',
            ]);
        });

        if (request()->wantsJson()) {
            return response()->json([
                'message' => 'Guest checked in successfully.',
                'data' => $booking->fresh(['room.roomType', 'guest', 'invoice']),
            ]);
        }

        return back()->with('success', 'Guest Check-in ဝင်ပြီးပါပြီ၊ Room status ကို occupied ပြောင်းလဲထားပါသည်။');
    }

    public function checkOut(Booking $booking): RedirectResponse|JsonResponse
    {
        if ($booking->status !== 'checked_in') {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'Only checked-in bookings can be checked out.',
                ], 422);
            }

            return back()->with('error', 'Checked-in ဝင်ထားသော booking များကိုသာ Check-out လုပ်နိုင်ပါသည်။');
        }

        DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'checked_out',
                'checked_out_at' => now(),
            ]);

            $booking->room()->update([
                'status' => 'cleaning',
            ]);
        });

        if (request()->wantsJson()) {
            return response()->json([
                'message' => 'Guest checked out successfully.',
                'data' => $booking->fresh(['room.roomType', 'guest', 'invoice']),
            ]);
        }

        return back()->with('success', 'Guest Check-out ထွက်ပြီးပါပြီ၊ Room status ကို cleaning ပြောင်းလဲထားပါသည်။');
    }

    public function cancel(Booking $booking): RedirectResponse|JsonResponse
    {
        if (in_array($booking->status, ['checked_out', 'cancelled'], true)) {
            if (request()->wantsJson()) {
                return response()->json([
                    'message' => 'This booking cannot be cancelled.',
                ], 422);
            }

            return back()->with('error', 'ဤ booking ကို cancel လုပ်၍ မရနိုင်ပါ။');
        }

        DB::transaction(function () use ($booking) {
            $wasCheckedIn = $booking->status === 'checked_in';

            $booking->update([
                'status' => 'cancelled',
            ]);

            if ($wasCheckedIn && $booking->room) {
                $booking->room->update(['status' => 'cleaning']);
            }
        });

        if (request()->wantsJson()) {
            return response()->json([
                'message' => 'Booking cancelled successfully.',
                'data' => $booking->fresh(['room.roomType', 'guest', 'invoice']),
            ]);
        }

        return back()->with('success', 'Booking ကို cancel လုပ်ပြီးပါပြီ။');
    }

    public function payInvoice(Request $request, Invoice $invoice): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'extra_charge' => ['nullable', 'numeric', 'min:0'],
            'payment_status' => ['required', 'in:unpaid,partial,paid'],
        ]);

        $extraCharge = isset($validated['extra_charge'])
            ? (float) $validated['extra_charge']
            : (float) $invoice->extra_charge;

        $totalAmount = (float) $invoice->room_charge + $extraCharge;

        $invoice->update([
            'extra_charge' => $extraCharge,
            'total_amount' => $totalAmount,
            'payment_status' => $validated['payment_status'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Invoice updated successfully.',
                'data' => $invoice->fresh(),
            ]);
        }

        return back()->with('success', 'Invoice payment status ကို update လုပ်ပြီးပါပြီ။');
    }
}