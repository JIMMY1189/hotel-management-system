@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white tracking-tight">ဧည့်သည်များ စာရင်း</h1>
        <p class="text-xs text-slate-400 mt-0.5">ဧည့်သည်အချက်အလက် အသစ်ထည့်သွင်းခြင်းနှင့် ကြည့်ရှုခြင်း</p>
    </div>

    {{-- Add Guest Form --}}
    <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 shadow-sm mb-6">
        <h2 class="text-sm font-semibold text-white mb-4">ဧည့်သည်အသစ် ထည့်ရန်</h2>
        <form action="{{ route('guests.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3.5 text-sm items-end">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">အမည်အပြည့်အစုံ</label>
                <input type="text"
                       name="full_name"
                       value="{{ old('full_name') }}"
                       placeholder="ဥပမာ - မောင်မောင်"
                       class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                       required>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">ဖုန်းနံပါတ်</label>
                <input type="text"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="09xxxxxxxxx"
                       class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">အီးမေးလ် (သို့) မှတ်ပုံတင်/နိုင်ငံကူးလက်မှတ်</label>
                <input type="text"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="guest@example.com"
                       class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 px-4 transition cursor-pointer">
                    ဧည့်သည် သိမ်းမည်
                </button>
            </div>
        </form>
    </div>

    {{-- Guests Table --}}
    <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-x-auto shadow-sm">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-slate-800/80 border-b border-slate-800 text-slate-300 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3">အမည်</th>
                    <th class="px-4 py-3">ဖုန်းနံပါတ်</th>
                    <th class="px-4 py-3">အီးမေးလ်</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @forelse ($guests as $guest)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-4 py-3.5 font-semibold text-white">{{ $guest->full_name }}</td>
                        <td class="px-4 py-3.5 text-slate-300">{{ $guest->phone ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-slate-300">{{ $guest->email ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-400">ဧည့်သည်စာရင်း မရှိသေးပါ။</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection