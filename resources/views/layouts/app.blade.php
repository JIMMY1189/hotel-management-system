<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hotel PMS — မောင်အောင်သူဟိန်း</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 antialiased min-h-screen flex">
    @php
        $user = auth()->user();
        $role = $user?->role;
    @endphp

    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col shrink-0 min-h-screen border-r border-slate-800">
        <div class="px-5 py-5 border-b border-slate-800 flex items-center gap-3">
            <div class="h-9 w-9 rounded-lg bg-indigo-500 text-white font-bold flex items-center justify-center text-sm shadow-xs">
                AT
            </div>
            <div>
                <div class="font-semibold text-white text-sm tracking-tight">Hotel PMS</div>
                <div class="text-[11px] text-slate-400">ရေးသားသူ - မောင်အောင်သူဟိန်း</div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                လုပ်ငန်းစဉ်များ
            </div>

            <a href="{{ route('rooms.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('rooms.index') ? 'bg-indigo-600 text-white font-medium shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>အခန်းများ ကြည့်ရန်</span>
            </a>

            @if (in_array($role, ['admin', 'receptionist'], true))
                <a href="{{ route('guests.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('guests.*') ? 'bg-indigo-600 text-white font-medium shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>ဧည့်သည်များ</span>
                </a>

                <a href="{{ route('bookings.index') }}#create-booking"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition text-slate-300 hover:bg-slate-800 hover:text-white">
                    <span>ဘွတ်ကင်အသစ်</span>
                    <span class="text-[11px] px-1.5 py-0.5 rounded bg-slate-800 text-indigo-300">+</span>
                </a>

                <a href="{{ route('bookings.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('bookings.*') ? 'bg-indigo-600 text-white font-medium shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>ဘွတ်ကင်နှင့် ဘေလ်များ</span>
                </a>
            @endif

            @if ($role === 'admin')
                <div class="pt-4 mt-3 border-t border-slate-800 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    စီမံခန့်ခွဲမှု
                </div>

                <a href="{{ route('staff.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.*') ? 'bg-indigo-600 text-white font-medium shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>ဝန်ထမ်းနှင့် Role</span>
                </a>

                <a href="{{ route('admin.rooms.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.rooms.*') ? 'bg-indigo-600 text-white font-medium shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>အခန်း ပြင်ဆင်ရန်</span>
                </a>
            @endif
        </nav>

        {{-- Staff Profile, Author Credit & Logout --}}
        <div class="p-3.5 border-t border-slate-800 bg-slate-950/60">
            @if ($user)
                <div class="flex items-center justify-between gap-2 mb-3">
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-white truncate">{{ $user->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ $user->email }}</div>
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/40">
                        {{ $role ?? 'staff' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mb-2.5">
                    @csrf
                    <button type="submit"
                            class="w-full py-1.5 px-3 rounded-lg text-xs font-medium bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white transition cursor-pointer">
                        ထွက်မည်
                    </button>
                </form>
            @endif

            <div class="pt-2 border-t border-slate-800/80 text-[11px] text-slate-400 text-center">
                ရေးသားသူ - <span class="font-semibold text-indigo-300">မောင်အောင်သူဟိန်း</span>
            </div>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0 bg-slate-950">
        <header class="bg-slate-900/90 border-b border-slate-800 px-6 py-3.5 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <span class="font-medium text-slate-200">Hotel PMS</span>
                <span>•</span>
                <span class="text-slate-400">ရေးသားသူ - <strong class="text-indigo-400 font-semibold">မောင်အောင်သူဟိန်း</strong></span>
                <span>/</span>
                <span class="capitalize text-indigo-400 font-semibold">{{ request()->segment(1) ?? 'rooms' }}</span>
            </div>
            <div class="text-xs font-medium text-slate-400">
                {{ now()->format('l, d M Y') }}
            </div>
        </header>

        <main class="flex-1 p-6 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-5 rounded-lg bg-emerald-950/80 border border-emerald-700/60 text-emerald-300 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-lg bg-rose-950/80 border border-rose-700/60 text-rose-300 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-lg bg-rose-950/80 border border-rose-700/60 text-rose-300 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (request()->routeIs('rooms.index'))
                <div class="mb-5" id="vue-room-search"></div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>