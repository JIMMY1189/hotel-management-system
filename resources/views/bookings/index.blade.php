@extends('layouts.app')

@section('content')
    @php
        $totalCount = $bookings->count();
        $reservedCount = $bookings->where('status', 'reserved')->count();
        $checkedInCount = $bookings->where('status', 'checked_in')->count();
        $paidTotal = $bookings->sum(fn ($b) => $b->invoice?->payment_status === 'paid' ? (float) $b->invoice->total_amount : 0);
    @endphp

    <div class="mb-6">
        <h1 class="text-xl font-bold text-white tracking-tight">ဘွတ်ကင်နှင့် ငွေရှင်းစာရင်း</h1>
        <p class="text-xs text-slate-400 mt-0.5">အခန်းကြိုတင်မှာယူမှု၊ ဝင်/ထွက် စာရင်း၊ ပယ်ဖျက်မှုနှင့် ဘေလ်ရှင်းတမ်းများ</p>
    </div>

    {{-- Summary Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-4">
            <div class="text-xs text-slate-400">စုစုပေါင်း ဘွတ်ကင်</div>
            <div class="text-2xl font-bold text-white mt-1">{{ $totalCount }}</div>
        </div>
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-4">
            <div class="text-xs text-slate-400">ကြိုတင်မှာထားဆဲ</div>
            <div class="text-2xl font-bold text-amber-400 mt-1">{{ $reservedCount }}</div>
        </div>
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-4">
            <div class="text-xs text-slate-400">တည်းခိုနေဆဲ</div>
            <div class="text-2xl font-bold text-emerald-400 mt-1">{{ $checkedInCount }}</div>
        </div>
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-4">
            <div class="text-xs text-slate-400">ငွေရှင်းပြီး ပမာဏ</div>
            <div class="text-2xl font-bold text-indigo-400 mt-1">${{ number_format($paidTotal, 2) }}</div>
        </div>
    </div>

    {{-- Create Booking Form --}}
    <div id="create-booking" class="bg-slate-900 rounded-xl border border-slate-800 p-5 mb-6">
        <h2 class="text-sm font-semibold text-white mb-4">ဘွတ်ကင်အသစ် ပြုလုပ်ရန်</h2>
        <form action="{{ route('bookings.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3.5 text-sm items-end">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">ဧည့်သည်</label>
                <select name="guest_id" class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none" required>
                    <option value="">-- ဧည့်သည် ရွေးပါ --</option>
                    @foreach ($guests as $guest)
                        <option value="{{ $guest->id }}" @selected(old('guest_id') == $guest->id)>
                            {{ $guest->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">အခန်း</label>
                <select name="room_id" class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none" required>
                    <option value="">-- အခန်း ရွေးပါ --</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                            အခန်း {{ $room->room_number }} · {{ $room->roomType?->name ?? 'Standard' }} (${{ number_format((float) ($room->roomType?->base_price ?? 0), 2) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Check-in ရက်စွဲ</label>
                <input type="date" name="check_in_date" value="{{ old('check_in_date') }}" class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Check-out ရက်စွဲ</label>
                <input type="date" name="check_out_date" value="{{ old('check_out_date') }}" class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none" required>
            </div>

            <div>
                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 px-4 transition cursor-pointer">
                    ဘွတ်ကင် တင်မည်
                </button>
            </div>
        </form>
    </div>

    {{-- Search & Filter --}}
    <div class="bg-slate-900 rounded-xl border border-slate-800 p-3.5 mb-5">
        <form action="{{ route('bookings.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 text-sm">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="ဧည့်သည်အမည် သို့မဟုတ် အခန်းနံပါတ် ဖြင့် ရှာရန်..."
                   class="flex-1 rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none">

            <select name="status" class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 sm:w-44 focus:border-indigo-500 focus:outline-none">
                <option value="">အခြေအနေ အားလုံး</option>
                <option value="reserved" @selected(request('status') === 'reserved')>ကြိုတင်မှာထားဆဲ</option>
                <option value="checked_in" @selected(request('status') === 'checked_in')>တည်းခိုနေဆဲ</option>
                <option value="checked_out" @selected(request('status') === 'checked_out')>ထွက်ခွာပြီး</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>ပယ်ဖျက်ပြီး</option>
            </select>

            <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 font-medium transition cursor-pointer">
                ရှာဖွေမည်
            </button>

            @if (request()->filled('search') || request()->filled('status'))
                <a href="{{ route('bookings.index') }}" class="rounded-lg border border-slate-700 bg-slate-800 hover:bg-slate-700 text-slate-200 px-4 py-2 font-medium text-center transition">
                    ပြန်ရှင်းမည်
                </a>
            @endif
        </form>
    </div>

    {{-- Bookings Table --}}
    <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-x-auto shadow-sm">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-slate-800/80 border-b border-slate-800 text-slate-300 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3">ဧည့်သည်</th>
                    <th class="px-4 py-3">အခန်း</th>
                    <th class="px-4 py-3">တည်းခိုရက်</th>
                    <th class="px-4 py-3">အခြေအနေ</th>
                    <th class="px-4 py-3">ဘေလ် / ငွေရှင်းမှု</th>
                    <th class="px-4 py-3 text-right">လုပ်ဆောင်ချက်</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @forelse ($bookings as $booking)
                    @php
                        $bookingStatusLabel = match($booking->status) {
                            'reserved' => 'ကြိုတင်မှာထားဆဲ',
                            'checked_in' => 'တည်းခိုနေဆဲ',
                            'checked_out' => 'ထွက်ခွာပြီး',
                            'cancelled' => 'ပယ်ဖျက်ပြီး',
                            default => $booking->status,
                        };

                        $statusBadge = match($booking->status) {
                            'reserved' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                            'checked_in' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                            'checked_out' => 'bg-slate-800 text-slate-300 border-slate-700',
                            'cancelled' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                            default => 'bg-slate-800 text-slate-300 border-slate-700',
                        };

                        $payLabel = match($booking->invoice?->payment_status) {
                            'paid' => 'ရှင်းပြီး',
                            'partial' => 'တစ်စိတ်တစ်ပိုင်း',
                            'unpaid' => 'မရှင်းရသေး',
                            default => '-',
                        };
                    @endphp
                    <tr class="hover:bg-slate-800/40 align-top transition">
                        <td class="px-4 py-3.5 font-semibold text-white">
                            {{ $booking->guest?->full_name ?? '-' }}
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold text-white">အခန်း {{ $booking->room?->room_number ?? '-' }}</div>
                            <div class="text-xs text-slate-400">{{ $booking->room?->roomType?->name ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-slate-300 space-y-0.5">
                            <div><span class="text-slate-500">ဝင်:</span> <span class="font-medium text-white">{{ $booking->check_in_date }}</span></div>
                            <div><span class="text-slate-500">ထွက်:</span> <span class="font-medium text-white">{{ $booking->check_out_date }}</span></div>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusBadge }}">
                                {{ $bookingStatusLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            @if ($booking->invoice)
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-white">စုစုပေါင်း: ${{ number_format((float) $booking->invoice->total_amount, 2) }}</span>
                                    <span class="px-1.5 py-0.5 rounded text-[11px] font-medium {{ $booking->invoice->payment_status === 'paid' ? 'bg-emerald-500/20 text-emerald-300' : ($booking->invoice->payment_status === 'partial' ? 'bg-amber-500/20 text-amber-300' : 'bg-rose-500/20 text-rose-300') }}">
                                        {{ $payLabel }}
                                    </span>
                                </div>
                                <form action="{{ route('invoices.pay', $booking->invoice) }}" method="POST" class="mt-2 flex flex-wrap items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="extra_charge"
                                           value="{{ $booking->invoice->extra_charge }}"
                                           class="w-20 rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-2 py-1 text-xs"
                                           title="ထပ်ဆောင်းကုန်ကျစရိတ်">
                                    <select name="payment_status" class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-2 py-1 text-xs">
                                        <option value="unpaid" @selected($booking->invoice->payment_status === 'unpaid')>မရှင်းရသေး</option>
                                        <option value="partial" @selected($booking->invoice->payment_status === 'partial')>တစ်စိတ်တစ်ပိုင်း</option>
                                        <option value="paid" @selected($booking->invoice->payment_status === 'paid')>ရှင်းပြီး</option>
                                    </select>
                                    <button type="submit" class="rounded-lg bg-slate-700 hover:bg-slate-600 text-white px-2.5 py-1 text-xs font-medium cursor-pointer">
                                        သိမ်းမည်
                                    </button>
                                </form>
                            @else
                                <span class="text-slate-500">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="inline-flex flex-col gap-1.5 min-w-[115px]">
                                @if ($booking->status === 'reserved')
                                    <form action="{{ route('bookings.checkin', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                            Check In ဝင်မည်
                                        </button>
                                    </form>
                                @endif

                                @if ($booking->status === 'checked_in')
                                    <form action="{{ route('bookings.checkout', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg bg-amber-600 hover:bg-amber-500 text-slate-950 font-semibold px-3 py-1.5 text-xs transition cursor-pointer">
                                            Check Out ထွက်မည်
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($booking->status, ['reserved', 'checked_in'], true))
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('ဤဘွတ်ကင်ကို ပယ်ဖျက်မှာ သေချာပါသလား?');">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg bg-rose-600/90 hover:bg-rose-600 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                            ပယ်ဖျက်မည်
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($booking->status, ['checked_out', 'cancelled'], true))
                                    <span class="text-xs text-slate-500">ပြီးစီးပါပြီ</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">သက်ဆိုင်ရာ ဘွတ်ကင် မရှိပါ။</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection