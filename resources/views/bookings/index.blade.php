@extends('layouts.app')

@section('content')
    @php
        $totalCount = $bookings->count();
        $reservedCount = $bookings->where('status', 'reserved')->count();
        $checkedInCount = $bookings->where('status', 'checked_in')->count();
        $paidTotal = $bookings->sum(fn ($b) => $b->invoice?->payment_status === 'paid' ? (float) $b->invoice->total_amount : 0);
    @endphp

    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Bookings & Billing</h1>
            <p class="text-xs text-slate-500 mt-0.5">Reservations, guest check-in/out workflow, cancellations, and invoice settlements</p>
        </div>
    </div>

    {{-- Compact KPI Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs">
            <div class="text-xs font-medium text-slate-500">Filtered Bookings</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalCount }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs">
            <div class="text-xs font-medium text-slate-500">Reserved</div>
            <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $reservedCount }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs">
            <div class="text-xs font-medium text-slate-500">Checked In</div>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $checkedInCount }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs">
            <div class="text-xs font-medium text-slate-500">Paid Revenue</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">${{ number_format($paidTotal, 2) }}</div>
        </div>
    </div>

    {{-- Create Booking Card --}}
    <div id="create-booking" class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-2xs mb-6">
        <h2 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-4">Create New Reservation</h2>
        <form action="{{ route('bookings.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3.5 text-sm items-end">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Guest</label>
                <select name="guest_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 bg-white text-slate-800 focus:border-indigo-500 focus:outline-none" required>
                    <option value="">Select guest</option>
                    @foreach ($guests as $guest)
                        <option value="{{ $guest->id }}" @selected(old('guest_id') == $guest->id)>
                            {{ $guest->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Room</label>
                <select name="room_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 bg-white text-slate-800 focus:border-indigo-500 focus:outline-none" required>
                    <option value="">Select room</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                            #{{ $room->room_number }} · {{ $room->roomType?->name ?? 'Standard' }} (${{ number_format((float) ($room->roomType?->base_price ?? 0), 2) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Check-in Date</label>
                <input type="date" name="check_in_date" value="{{ old('check_in_date') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-indigo-500 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Check-out Date</label>
                <input type="date" name="check_out_date" value="{{ old('check_out_date') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-indigo-500 focus:outline-none" required>
            </div>

            <div>
                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 transition cursor-pointer">
                    Book Room
                </button>
            </div>
        </form>
    </div>

    {{-- Search & Filter Bar --}}
    <div class="bg-white rounded-xl border border-slate-200/90 p-3.5 shadow-2xs mb-5">
        <form action="{{ route('bookings.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 text-sm">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search by guest name or room number..."
                   class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-indigo-500 focus:outline-none">

            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 bg-white text-slate-800 sm:w-44 focus:border-indigo-500 focus:outline-none">
                <option value="">All Statuses</option>
                <option value="reserved" @selected(request('status') === 'reserved')>Reserved</option>
                <option value="checked_in" @selected(request('status') === 'checked_in')>Checked In</option>
                <option value="checked_out" @selected(request('status') === 'checked_out')>Checked Out</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
            </select>

            <button type="submit" class="rounded-lg bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 font-medium transition cursor-pointer">
                Apply
            </button>

            @if (request()->filled('search') || request()->filled('status'))
                <a href="{{ route('bookings.index') }}" class="rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 px-4 py-2 font-medium text-center transition">
                    Clear
                </a>
            @endif
        </form>
    </div>

    {{-- Bookings Table --}}
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-slate-50/90 border-b border-slate-200 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                <tr>
                    <th class="px-4 py-3">Guest</th>
                    <th class="px-4 py-3">Room</th>
                    <th class="px-4 py-3">Stay Window</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Billing</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/80">
                @forelse ($bookings as $booking)
                    @php
                        $statusBadge = match($booking->status) {
                            'reserved' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'checked_in' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'checked_out' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/70 align-top transition">
                        <td class="px-4 py-3.5 font-medium text-slate-900">
                            {{ $booking->guest?->full_name ?? '-' }}
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold text-slate-900">#{{ $booking->room?->room_number ?? '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $booking->room?->roomType?->name ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-slate-600 space-y-0.5">
                            <div><span class="text-slate-400">In:</span> <span class="font-medium text-slate-800">{{ $booking->check_in_date }}</span></div>
                            <div><span class="text-slate-400">Out:</span> <span class="font-medium text-slate-800">{{ $booking->check_out_date }}</span></div>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusBadge }}">
                                {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            @if ($booking->invoice)
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-slate-900">${{ number_format((float) $booking->invoice->total_amount, 2) }}</span>
                                    <span class="px-1.5 py-0.5 rounded text-[11px] font-medium capitalize {{ $booking->invoice->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($booking->invoice->payment_status === 'partial' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                        {{ $booking->invoice->payment_status }}
                                    </span>
                                </div>
                                <form action="{{ route('invoices.pay', $booking->invoice) }}" method="POST" class="mt-2 flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="extra_charge"
                                           value="{{ $booking->invoice->extra_charge }}"
                                           class="w-20 rounded border border-slate-300 px-2 py-1 text-xs text-slate-800"
                                           title="Extra charge">
                                    <select name="payment_status" class="rounded border border-slate-300 px-2 py-1 text-xs bg-white text-slate-800">
                                        <option value="unpaid" @selected($booking->invoice->payment_status === 'unpaid')>unpaid</option>
                                        <option value="partial" @selected($booking->invoice->payment_status === 'partial')>partial</option>
                                        <option value="paid" @selected($booking->invoice->payment_status === 'paid')>paid</option>
                                    </select>
                                    <button type="submit" class="rounded bg-slate-800 hover:bg-slate-900 text-white px-2.5 py-1 text-xs font-medium cursor-pointer">
                                        Save
                                    </button>
                                </form>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="inline-flex flex-col gap-1.5 min-w-[110px]">
                                @if ($booking->status === 'reserved')
                                    <form action="{{ route('bookings.checkin', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                            Check In
                                        </button>
                                    </form>
                                @endif

                                @if ($booking->status === 'checked_in')
                                    <form action="{{ route('bookings.checkout', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                            Check Out
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($booking->status, ['reserved', 'checked_in'], true))
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this booking?');">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                            Cancel
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($booking->status, ['checked_out', 'cancelled'], true))
                                    <span class="text-xs text-slate-400">Completed</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No bookings match the current filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection