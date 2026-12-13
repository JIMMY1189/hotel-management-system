@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white tracking-tight">ဝန်ထမ်းများနှင့် Role စီမံခန့်ခွဲမှု</h1>
        <p class="text-xs text-slate-400 mt-0.5">ဝန်ထမ်းအကောင့် အသစ်ဖန်တီးခြင်းနှင့် လုပ်ပိုင်ခွင့် (Role) သတ်မှတ်ခြင်း</p>
    </div>

    {{-- Create Staff Form --}}
    <div class="bg-slate-900 p-5 rounded-xl border border-slate-800 shadow-sm mb-6">
        <h2 class="text-sm font-semibold text-white mb-4">ဝန်ထမ်းအကောင့် အသစ်ထည့်ရန်</h2>
        <form action="{{ route('staff.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3.5 text-sm items-end">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">အမည်အပြည့်အစုံ</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="ဝန်ထမ်းအမည်"
                       class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                       required>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">အီးမေးလ်</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="staff@hotel.com"
                       class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                       required>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">Role</label>
                <select name="role" class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none" required>
                    <option value="receptionist" @selected(old('role') === 'receptionist')>Receptionist (ဧည့်ကြို)</option>
                    <option value="housekeeping" @selected(old('role') === 'housekeeping')>Housekeeping (သန့်ရှင်းရေး)</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin (စီမံခန့်ခွဲသူ)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">စကားဝှက်</label>
                <input type="password"
                       name="password"
                       class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                       required>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1">စကားဝှက် အတည်ပြုရန်</label>
                <input type="password"
                       name="password_confirmation"
                       class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                       required>
            </div>

            <div class="md:col-span-2 lg:col-span-5 flex justify-end pt-1">
                <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 px-5 transition cursor-pointer">
                    အကောင့် ဖန်တီးမည်
                </button>
            </div>
        </form>
    </div>

    {{-- Staff List Table --}}
    <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-x-auto shadow-sm">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-slate-800/80 border-b border-slate-800 text-slate-300 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-4 py-3">အမည်</th>
                    <th class="px-4 py-3">အီးမေးလ်</th>
                    <th class="px-4 py-3">Role ပြောင်းရန်</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @forelse ($staffMembers as $member)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-4 py-3.5 font-semibold text-white">{{ $member->name }}</td>
                        <td class="px-4 py-3.5 text-slate-300">{{ $member->email }}</td>
                        <td class="px-4 py-3.5">
                           <form action="{{ route('staff.role', $member) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-1.5 text-xs focus:border-indigo-500 focus:outline-none">
                                    <option value="admin" @selected($member->role === 'admin')>Admin (စီမံခန့်ခွဲသူ)</option>
                                    <option value="receptionist" @selected($member->role === 'receptionist')>Receptionist (ဧည့်ကြို)</option>
                                    <option value="housekeeping" @selected($member->role === 'housekeeping')>Housekeeping (သန့်ရှင်းရေး)</option>
                                </select>
                                <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1.5 text-xs font-medium transition cursor-pointer">
                                    သိမ်းမည်
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-400">ဝန်ထမ်းစာရင်း မရှိသေးပါ။</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection