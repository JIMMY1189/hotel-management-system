@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white tracking-tight">အခန်းများ ခြုံငုံသုံးသပ်ချက်</h1>
        <p class="text-xs text-slate-400 mt-0.5">အခန်းအခြေအနေ၊ တစ်ညတာ ဈေးနှုန်းနှင့် သန့်ရှင်းရေး အခြေအနေများ</p>
    </div>

    <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-x-auto shadow-sm">
        <table id="rooms-table" class="w-full text-left border-collapse text-sm">
            <thead class="bg-slate-800/80 border-b border-slate-800 text-slate-300 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3">အခန်းနံပါတ်</th>
                    <th class="px-4 py-3">အမျိုးအစား</th>
                    <th class="px-4 py-3">အထပ်</th>
                    <th class="px-4 py-3">တစ်ည ဈေးနှုန်း ($)</th>
                    <th class="px-4 py-3">အများဆုံး ဧည့်သည်</th>
                    <th class="px-4 py-3">အခြေအနေ</th>
                    <th class="px-4 py-3">သန့်ရှင်းရေး</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @forelse ($rooms as $room)
                    @php
                        $statusLabel = match($room->status) {
                            'available' => 'ရရှိနိုင်သည်',
                            'occupied' => 'ဧည့်သည်ရှိသည်',
                            'cleaning' => 'သန့်ရှင်းနေသည်',
                            'maintenance' => 'ပြင်ဆင်နေသည်',
                            default => $room->status,
                        };

                        $badgeClass = match($room->status) {
                            'available' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                            'occupied' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                            'cleaning' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                            'maintenance' => 'bg-purple-500/15 text-purple-300 border-purple-500/30',
                            default => 'bg-slate-800 text-slate-300 border-slate-700',
                        };

                        $searchText = strtolower(implode(' ', [
                            $room->room_number,
                            $room->roomType?->name ?? '',
                            $room->floor ?? '',
                            $statusLabel,
                            $room->status,
                        ]));
                    @endphp
                    <tr data-room-status="{{ $room->status }}"
                        data-room-search="{{ $searchText }}"
                        class="hover:bg-slate-800/40 transition">
                        <td class="px-4 py-3.5 font-semibold text-white">{{ $room->room_number }}</td>
                        <td class="px-4 py-3.5 text-slate-200">{{ $room->roomType?->name ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-slate-300">{{ $room->floor ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-slate-200 font-medium">${{ number_format((float) ($room->roomType?->base_price ?? 0), 2) }}</td>
                        <td class="px-4 py-3.5 text-slate-300">{{ $room->roomType?->max_guests ?? '-' }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5">
                            @if ($room->status === 'cleaning' && in_array(auth()->user()?->role, ['admin', 'housekeeping'], true))
                                <form action="{{ route('rooms.available', $room) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1 text-xs font-medium transition cursor-pointer">
                                        သန့်ရှင်းပြီး (ရရှိနိုင်ပြီ)
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-500">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">အခန်းစာရင်း မရှိသေးပါ။</td>
                    </tr>
                @endforelse

                <tr id="rooms-filter-empty" class="hidden">
                    <td colspan="7" class="px-4 py-8 text-center text-slate-400">ရှာဖွေမှုနှင့် ကိုက်ညီသော အခန်း မရှိပါ။</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection