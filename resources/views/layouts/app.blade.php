<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hotel Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex">
    @php
        $user = auth()->user();
        $role = $user?->role;
    @endphp

    {{-- Left Sidebar --}}
    <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col shrink-0 min-h-screen">
        <div class="px-6 py-5 border-b border-slate-800">
            <div class="font-bold text-lg text-white tracking-wide">Hotel PMS</div>
            <div class="text-xs text-slate-400 mt-0.5">Front Desk & Operations</div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1.5 text-sm">
            <div class="px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Main Menu
            </div>

            {{-- All authenticated staff can view Rooms Overview --}}
            <a href="{{ route('rooms.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('rooms.index') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                <span>Rooms Overview</span>
            </a>

            {{-- Admin & Receptionist menus --}}
            @if (in_array($role, ['admin', 'receptionist'], true))
                <a href="{{ route('guests.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('guests.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    <span>Guests</span>
                </a>

                <a href="{{ route('bookings.index') }}#create-booking"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-slate-800 hover:text-white">
                    <span>+ New Booking</span>
                </a>

                <a href="{{ route('bookings.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('bookings.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    <span>View Bookings & Billing</span>
                </a>
            @endif

            {{-- Admin only menus --}}
            @if ($role === 'admin')
                <div class="pt-3 mt-3 border-t border-slate-800 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Administration
                </div>

                <a href="{{ route('staff.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('staff.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    <span>Staff</span>
                </a>

                <a href="{{ route('admin.rooms.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.rooms.*') ? 'bg-sky-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' }}">
                    <span>Room Setup</span>
                </a>
            @endif
        </nav>

        {{-- Logged-in Staff Info & Logout --}}
        <div class="p-4 border-t border-slate-800 space-y-3 text-xs">
            @if ($user)
                <div>
                    <div class="text-white font-medium truncate">{{ $user->name }}</div>
                    <div class="mt-1 inline-block px-2 py-0.5 rounded bg-slate-800 text-sky-300 uppercase tracking-wider text-[11px] font-semibold">
                        {{ $role ?? 'staff' }}
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-3 py-2 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white font-medium transition">
                        Log Out
                    </button>
                </form>
            @endif
        </div>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between">
            <div class="text-sm text-slate-500">
                Hotel Management System / <span class="text-slate-800 font-medium capitalize">{{ request()->segment(1) ?? 'Rooms' }}</span>
            </div>
            <div class="text-xs text-slate-500">
                {{ now()->format('D, d M Y') }}
            </div>
        </header>

        <main class="flex-1 p-8 max-w-6xl w-full">
            @if (session('success'))
                <div class="mb-5 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-lg bg-rose-100 border border-rose-300 text-rose-800 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-lg bg-rose-100 border border-rose-300 text-rose-800 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside">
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