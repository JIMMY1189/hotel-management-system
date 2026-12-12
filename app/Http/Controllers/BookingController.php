<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(): JsonResponse
    {
        $bookings = Booking::with(['room.roomType', 'guest', 'invoice'])
            ->latest()
            ->get();

        return response()->json([
            'data' => $bookings,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'guest_id' => ['required', 'exists:guests,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
        ]);

        // ရွေးထားတဲ့ ရက်အတွင်း အခန်း booking ရှိမရှိ စစ်ဆေးခြင်း
        $hasOverlap = Booking::where('room_id', $validated['room_id'])
            ->whereIn('status', ['reserved', 'checked_in'])
            ->where('check_in_date', '<', $validated['check_out_date'])
            ->where('check_out_date', '>', $validated['check_in_date'])
            ->exists();

        if ($hasOverlap) {
            return response()->json([
                'message' => 'Selected room is already booked for these dates.',
            ], 422);
        }

        $booking = DB::transaction(function () use ($validated) {
            $room = Room::with('roomType')->findOrFail($validated['room_id']);

            $nights = max(
                1,
                Carbon::parse($validated['check_in_date'])->diffInDays(Carbon::parse($validated['check_out_date']))
            );

            $roomCharge = $nights * (float) $room->roomType->base_price;

            $createdBooking = Booking::create([
                'room_id' => $room->id,
                'guest_id' => $validated['guest_id'],
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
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

        return response()->json([
            'message' => 'Booking created successfully.',
            'data' => $booking,
        ], 201);
    }
}