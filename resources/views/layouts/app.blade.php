<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Aurelia PMS — Hotel Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">
    @php
        $user = auth()->user();
        $role = $user?->role;
    @endphp

    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-950 text-slate-300 flex flex-col shrink-0 min-h-screen border-r border-slate-800/80">
        <div class="px-5 py-5 border-b border-slate-800/80 flex items-center gap-3">
            <div class="h-9 w-9 rounded-lg bg-indigo-600 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                HP
            </div>
            <div>
                <div class="font-semibold text-white text-sm tracking-tight">Hotel PMS</div>
                <div class="text-[11px] text-slate-400">Operations Suite</div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            <div class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                Operations
            </div>

            <a href="{{ route('rooms.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('rooms.index') ? 'bg-indigo-600 text-white font-medium shadow-sm' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                <span>Rooms Overview</span>
            </a>

            @if (in_array($role, ['admin', 'receptionist'], true))
                <a href="{{ route('guests.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('guests.*') ? 'bg-indigo-600 text-white font-medium shadow-sm' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <span>Guests</span>
                </a>

                <a href="{{ route('bookings.index') }}#create-booking"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition text-slate-300 hover:bg-slate-900 hover:text-white">
                    <span>New Booking</span>
                    <span class="text-[11px] px-1.5 py-0.5 rounded bg-slate-800 text-indigo-300">+</span>
                </a>

                <a href="{{ route('bookings.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('bookings.*') ? 'bg-indigo-600 text-white font-medium shadow-sm' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <span>Bookings & Billing</span>
                </a>
            @endif

            @if ($role === 'admin')
                <div class="pt-4 mt-3 border-t border-slate-800/80 px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    Administration
                </div>

                <a href="{{ route('staff.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.*') ? 'bg-indigo-600 text-white font-medium shadow-sm' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <span>Staff & Roles</span>
                </a>

                <a href="{{ route('admin.rooms.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.rooms.*') ? 'bg-indigo-600 text-white font-medium shadow-sm' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <span>Room Setup</span>
                </a>
            @endif
        </nav>

        {{-- Staff Profile & Logout --}}
        <div class="p-3.5 border-t border-slate-800/80 bg-slate-900/40">
            @if ($user)
                <div class="flex items-center justify-between gap-2 mb-3">
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-white truncate">{{ $user->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ $user->email }}</div>
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                        {{ $role ?? 'staff' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-1.5 px-3 rounded-lg text-xs font-medium bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white transition cursor-pointer">
                        Sign Out
                    </button>
                </form>
            @endif
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200/90 px-6 py-3.5 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span class="font-medium text-slate-700">Hotel PMS</span>
                <span>/</span>
                <span class="capitalize text-indigo-600 font-semibold">{{ request()->segment(1) ?? 'rooms' }}</span>
            </div>
            <div class="text-xs font-medium text-slate-500">
                {{ now()->format('l, d M Y') }}
            </div>
        </header>

        <main class="flex-1 p-6 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>