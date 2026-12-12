@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Guests Directory</h1>
        <p class="text-sm text-slate-500 mt-1">Register new guests and manage existing guest profiles</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Add Guest Form --}}
        <div class="bg-white p-5 rounded-lg shadow border border-slate-200 h-fit">
            <h2 class="text-lg font-semibold mb-4">Add New Guest</h2>
            <form action="{{ route('guests.store') }}" method="POST" class="space-y-3.5 text-sm">
                @csrf

                <div>
                    <label class="block font-medium mb-1">Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">ID / Passport #</label>
                    <input type="text" name="id_number" value="{{ old('id_number') }}" class="w-full border rounded px-3 py-2">
                </div>

                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-medium py-2 rounded">
                    Save Guest
                </button>
            </form>
        </div>

        {{-- Guests Table --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow border border-slate-200 overflow-x-auto h-fit">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="p-3.5">Name</th>
                        <th class="p-3.5">Phone</th>
                        <th class="p-3.5">Email</th>
                        <th class="p-3.5">ID / Passport</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($guests as $guest)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3.5 font-semibold text-slate-900">{{ $guest->full_name }}</td>
                            <td class="p-3.5">{{ $guest->phone ?? '-' }}</td>
                            <td class="p-3.5">{{ $guest->email ?? '-' }}</td>
                            <td class="p-3.5">{{ $guest->id_number ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-slate-500">No guests registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection