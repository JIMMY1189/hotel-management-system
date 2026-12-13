@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white tracking-tight">အခန်းအမျိုးအစားနှင့် အခန်းများ စီမံခန့်ခွဲမှု</h1>
        <p class="text-xs text-slate-400 mt-0.5">အခန်းအမျိုးအစားများ၊ တစ်ညတာ ဈေးနှုန်းများ၊ အခန်းအခြေအနေများနှင့် ဟိုတယ်အခန်းများကို စီမံရန်</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Add Room Type --}}
        <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 shadow-sm">
            <h2 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">အခန်းအမျိုးအစား အသစ်ထည့်ရန်</h2>
            <form action="{{ route('admin.room-types.store') }}" method="POST" class="space-y-3.5 text-sm">
                @csrf

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">အမျိုးအစား အမည်</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="ဥပမာ - Deluxe Suite"
                           class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                           required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">တစ်ညတာ ဈေးနှုန်း ($)</label>
                        <input type="number"
                               lang="en"
                               step="0.01"
                               min="0"
                               name="base_price"
                               value="{{ old('base_price') }}"
                               placeholder="120.00"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                               required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">အများဆုံး ဧည့်သည်ဦးရေ</label>
                        <input type="number"
                               lang="en"
                               min="1"
                               name="max_guests"
                               value="{{ old('max_guests', 2) }}"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                               required>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 px-4 transition cursor-pointer">
                    အခန်းအမျိုးအစား သိမ်းမည်
                </button>
            </form>
        </div>

        {{-- Add Room --}}
        <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 shadow-sm">
            <h2 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">အခန်းအသစ် ထည့်ရန်</h2>
            <form action="{{ route('admin.rooms.store') }}" method="POST" class="space-y-3.5 text-sm">
                @csrf

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">အခန်းနံပါတ်</label>
                        <input type="text"
                               name="room_number"
                               value="{{ old('room_number') }}"
                               placeholder="ဥပမာ - 101"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                               required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">အထပ်</label>
                        <input type="text"
                               name="floor"
                               value="{{ old('floor') }}"
                               placeholder="ဥပမာ - ပထမထပ်"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">အခန်းအမျိုးအစား</label>
                        <select name="room_type_id"
                                class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                                required>
                            <option value="">-- အမျိုးအစား ရွေးပါ --</option>
                            @foreach ($roomTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('room_type_id') == $type->id)>
                                    {{ $type->name }} (${{ number_format((float) $type->base_price, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">စတင် အခြေအနေ</label>
                        <select name="status"
                                class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                                required>
                            <option value="available">ရရှိနိုင်သည် (available)</option>
                            <option value="cleaning">သန့်ရှင်းနေသည် (cleaning)</option>
                            <option value="occupied">ဧည့်သည်ရှိသည် (occupied)</option>
                            <option value="maintenance">ပြင်ဆင်နေသည် (maintenance)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2 px-4 transition cursor-pointer">
                    အခန်း သိမ်းမည်
                </button>
            </form>
        </div>
    </div>

    {{-- Room Types Pricing & Delete Table --}}
    <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 shadow-sm mb-8">
        <h2 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">အခန်းအမျိုးအစားများနှင့် တစ်ညတာ ဈေးနှုန်းများ</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-800/80 border-b border-slate-800 text-slate-300 uppercase text-xs font-semibold">
                    <tr>
                        <th class="p-3">အမျိုးအစား</th>
                        <th class="p-3">တစ်ည ဈေးနှုန်း ($) နှင့် အများဆုံး ဧည့်သည်</th>
                        <th class="p-3">လုပ်ဆောင်ချက်</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse ($roomTypes as $type)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-3 font-semibold text-white">{{ $type->name }}</td>
                            <td class="p-3">
                                <form id="room-type-form-{{ $type->id }}"
                                      action="{{ route('admin.room-types.update', $type) }}"
                                      method="POST"
                                      class="flex flex-wrap items-center gap-2.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number"
                                           lang="en"
                                           step="0.01"
                                           min="0"
                                           name="base_price"
                                           value="{{ $type->base_price }}"
                                           class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-2.5 py-1.5 w-28 text-xs focus:border-indigo-500 focus:outline-none">
                                    <input type="number"
                                           lang="en"
                                           min="1"
                                           name="max_guests"
                                           value="{{ $type->max_guests }}"
                                           class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-2.5 py-1.5 w-20 text-xs focus:border-indigo-500 focus:outline-none">
                                    <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                        ဈေးနှုန်း ပြင်မည်
                                    </button>
                                </form>
                            </td>
                            <td class="p-3">
                                <form action="{{ route('admin.room-types.destroy', $type) }}"
                                      method="POST"
                                      onsubmit="return confirm('{{ $type->name }} အခန်းအမျိုးအစားကို ဖျက်မှာ သေချာပါသလား?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-rose-600 hover:bg-rose-500 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                        ဖျက်မည်
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center text-slate-400">အခန်းအမျိုးအစား မရှိသေးပါ။</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Rooms Edit, Status & Delete Table --}}
    <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 shadow-sm">
        <h2 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">အခန်းအားလုံး (ပြင်ဆင်ရန် / အခြေအနေ / ဖျက်ရန်)</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-800/80 border-b border-slate-800 text-slate-300 uppercase text-xs font-semibold">
                    <tr>
                        <th class="p-3">အခန်းနံပါတ်</th>
                        <th class="p-3">အခန်းအချက်အလက်နှင့် အခြေအနေ</th>
                        <th class="p-3">လုပ်ဆောင်ချက်</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse ($rooms as $room)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-3 font-semibold text-white">{{ $room->room_number }}</td>
                            <td class="p-3">
                                <form action="{{ route('admin.rooms.update', $room) }}"
                                      method="POST"
                                      class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text"
                                           name="room_number"
                                           value="{{ $room->room_number }}"
                                           class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-2.5 py-1.5 w-24 text-xs focus:border-indigo-500 focus:outline-none"
                                           required>
                                    <select name="room_type_id"
                                            class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-2.5 py-1.5 text-xs focus:border-indigo-500 focus:outline-none"
                                            required>
                                        @foreach ($roomTypes as $type)
                                            <option value="{{ $type->id }}" @selected($room->room_type_id == $type->id)>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="text"
                                           name="floor"
                                           value="{{ $room->floor }}"
                                           placeholder="အထပ်"
                                           class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-2.5 py-1.5 w-28 text-xs focus:border-indigo-500 focus:outline-none">
                                    <select name="status"
                                            class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-2.5 py-1.5 text-xs focus:border-indigo-500 focus:outline-none"
                                            required>
                                        <option value="available" @selected($room->status === 'available')>ရရှိနိုင်သည်</option>
                                        <option value="occupied" @selected($room->status === 'occupied')>ဧည့်သည်ရှိသည်</option>
                                        <option value="cleaning" @selected($room->status === 'cleaning')>သန့်ရှင်းနေသည်</option>
                                        <option value="maintenance" @selected($room->status === 'maintenance')>ပြင်ဆင်နေသည်</option>
                                    </select>
                                    <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                        သိမ်းမည်
                                    </button>
                                </form>
                            </td>
                            <td class="p-3">
                                <form action="{{ route('admin.rooms.destroy', $room) }}"
                                      method="POST"
                                      onsubmit="return confirm('အခန်း {{ $room->room_number }} ကို ဖျက်မှာ သေချာပါသလား?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-rose-600 hover:bg-rose-500 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                        ဖျက်မည်
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center text-slate-400">အခန်းစာရင်း မရှိသေးပါ။</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection