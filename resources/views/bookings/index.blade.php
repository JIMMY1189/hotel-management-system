@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Bookings & Billing</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Create Booking Form --}}
        <div id="create-booking" class="bg-white p-5 rounded-lg shadow border border-slate-200 h-fit">
            <h2 class="text-lg font-semibold mb-4">Create Booking</h2>
            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4 text-sm">
                @csrf

                <div>
                    <label class="block font-medium mb-1">Room</label>
                    <select name="room_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Select Room --</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                                Room {{ $room->room_number }} ({{ $room->roomType?->name }} - ${{ $room->roomType?->base_price }}/night)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-1">Guest</label>
                    <select name="guest_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Select Guest --</option>
                        @foreach ($guests as $guest)
                            <option value="{{ $guest->id }}" @selected(old('guest_id') == $guest->id)>
                                {{ $guest->full_name }} ({{ $guest->phone }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-1">Check-in Date</label>
                    <input type="date" name="check_in_date" value="{{ old('check_in_date') }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium mb-1">Check-out Date</label>
                    <input type="date" name="check_out_date" value="{{ old('check_out_date') }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 rounded">
                    Save Booking
                </button>
            </form>
        </div>

        {{-- Bookings List --}}
        <div class="lg:col-span-2 space-y-4">
            @forelse ($bookings as $booking)
                <div class="bg-white p-5 rounded-lg shadow border border-slate-200 text-sm space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b pb-3">
                        <div>
                            <div class="font-bold text-base">
                                Booking #{{ $booking->id }} — Room {{ $booking->room?->room_number }} ({{ $booking->room?->roomType?->name }})
                            </div>
                            <div class="text-slate-600">
                                Guest: {{ $booking->guest?->full_name }} |
                                {{ $booking->check_in_date?->format('Y-m-d') }} → {{ $booking->check_out_date?->format('Y-m-d') }}
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded text-xs font-semibold bg-sky-100 text-sky-800">
                            {{ $booking->status }}
                        </span>
                    </div>

                    {{-- Check-in / Check-out Buttons --}}
                    <div class="flex flex-wrap gap-2">
                        @if ($booking->status === 'reserved')
                            <form action="{{ route('bookings.checkin', $booking) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded text-xs">
                                    Check-in
                                </button>
                            </form>
                        @endif

                        @if ($booking->status === 'checked_in')
                            <form action="{{ route('bookings.checkout', $booking) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded text-xs">
                                    Check-out
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- Invoice & Payment Form --}}
                    @if ($booking->invoice)
                        <form action="{{ route('invoices.pay', $booking->invoice) }}" method="POST" class="bg-slate-50 p-3 rounded flex flex-wrap items-end gap-3">
                            @csrf
                            @method('PATCH')

                            <div>
                                <div class="text-xs text-slate-500">Room Charge</div>
                                <div class="font-semibold">${{ number_format((float) $booking->invoice->room_charge, 2) }}</div>
                            </div>

                            <div>
                                <label class="block text-xs text-slate-600 mb-1">Extra Charge ($)</label>
                                <input type="number" step="0.01" min="0" name="extra_charge"
                                    value="{{ $booking->invoice->extra_charge }}"
                                    class="border rounded px-2 py-1 w-28 bg-white">
                            </div>

                            <div>
                                <div class="text-xs text-slate-500">Total</div>
                                <div class="font-bold">${{ number_format((float) $booking->invoice->total_amount, 2) }}</div>
                            </div>

                            <div>
                                <label class="block text-xs text-slate-600 mb-1">Payment Status</label>
                                <select name="payment_status" class="border rounded px-2 py-1 bg-white">
                                    <option value="unpaid" @selected($booking->invoice->payment_status === 'unpaid')>unpaid</option>
                                    <option value="partial" @selected($booking->invoice->payment_status === 'partial')>partial</option>
                                    <option value="paid" @selected($booking->invoice->payment_status === 'paid')>paid</option>
                                </select>
                            </div>

                            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded text-xs">
                                Update Invoice
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="bg-white p-6 rounded-lg shadow border border-slate-200 text-center text-slate-500">
                    No bookings yet.
                </div>
            @endforelse
        </div>
    </div>
@endsection