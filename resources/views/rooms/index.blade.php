@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Rooms Overview</h1>
        <p class="text-sm text-slate-500 mt-1">Real-time room availability, pricing, and housekeeping status</p>
    </div>

    <div class="bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="p-3.5">Room #</th>
                    <th class="p-3.5">Type</th>
                    <th class="p-3.5">Floor</th>
                    <th class="p-3.5">Base Price / Night</th>
                    <th class="p-3.5">Max Guests</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5">Housekeeping</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($rooms as $room)
                    <tr class="hover:bg-slate-50">
                        <td class="p-3.5 font-semibold text-slate-900">{{ $room->room_number }}</td>
                        <td class="p-3.5">{{ $room->roomType?->name ?? '-' }}</td>
                        <td class="p-3.5">{{ $room->floor ?? '-' }}</td>
                        <td class="p-3.5">${{ number_format((float) ($room->roomType?->base_price ?? 0), 2) }}</td>
                        <td class="p-3.5">{{ $room->roomType?->max_guests ?? '-' }}</td>
                        <td class="p-3.5">
                            @php
                                $badgeClass = match($room->status) {
                                    'available' => 'bg-emerald-100 text-emerald-800',
                                    'occupied' => 'bg-rose-100 text-rose-800',
                                    'cleaning' => 'bg-amber-100 text-amber-800',
                                    default => 'bg-slate-200 text-slate-800',
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $badgeClass }}">
                                {{ $room->status }}
                            </span>
                        </td>
                        <td class="p-3.5">
                            @if ($room->status === 'cleaning' && in_array(auth()->user()?->role, ['admin', 'housekeeping'], true))
                                <form action="{{ route('rooms.available', $room) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded text-xs font-medium">
                                        Mark as Available
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-slate-500">No rooms found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection