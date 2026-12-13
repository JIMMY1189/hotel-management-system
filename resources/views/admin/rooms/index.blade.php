@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Room Types & Rooms Setup</h1>
        <p class="text-sm text-slate-500 mt-1">Manage room categories, nightly rates, and hotel rooms</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Add Room Type --}}
        <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
            <h2 class="text-lg font-semibold mb-4">Add Room Type</h2>
            <form action="{{ route('admin.room-types.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf

                <div>
                    <label class="block font-medium mb-1">Type Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Deluxe Suite" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium mb-1">Base Price / Night ($)</label>
                        <input type="number" step="0.01" min="0" name="base_price" value="{{ old('base_price') }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Max Guests</label>
                        <input type="number" min="1" name="max_guests" value="{{ old('max_guests', 2) }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-medium py-2 rounded">
                    Save Room Type
                </button>
            </form>
        </div>

        {{-- Add Room --}}
        <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
            <h2 class="text-lg font-semibold mb-4">Add Room</h2>
            <form action="{{ route('admin.rooms.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium mb-1">Room Number</label>
                        <input type="text" name="room_number" value="{{ old('room_number') }}" placeholder="e.g. 101" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Floor</label>
                        <input type="text" name="floor" value="{{ old('floor') }}" placeholder="e.g. 1st Floor" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium mb-1">Room Type</label>
                        <select name="room_type_id" class="w-full border rounded px-3 py-2 bg-white" required>
                            <option value="">-- Select Type --</option>
                            @foreach ($roomTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('room_type_id') == $type->id)>
                                    {{ $type->name }} (${{ number_format((float) $type->base_price, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Initial Status</label>
                        <select name="status" class="w-full border rounded px-3 py-2 bg-white" required>
                            <option value="available">available</option>
                            <option value="cleaning">cleaning</option>
                            <option value="occupied">occupied</option>
                            <option value="maintenance">maintenance</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 rounded">
                    Save Room
                </button>
            </form>
        </div>
    </div>

    {{-- Room Types Pricing Table --}}
    <div class="bg-white p-5 rounded-lg shadow border border-slate-200 mb-6">
        <h2 class="text-lg font-semibold mb-4">Room Types & Nightly Rates</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="p-3">Type</th>
                        <th class="p-3">Rate / Night ($)</th>
                        <th class="p-3">Max Guests</th>
                        <th class="p-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($roomTypes as $type)
                        <tr>
                            <form action="{{ route('admin.room-types.update', $type) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <td class="p-3 font-medium text-slate-900">{{ $type->name }}</td>
                                <td class="p-3">
                                    <input type="number" step="0.01" min="0" name="base_price" value="{{ $type->base_price }}" class="border rounded px-2 py-1 w-28">
                                </td>
                                <td class="p-3">
                                    <input type="number" min="1" name="max_guests" value="{{ $type->max_guests }}" class="border rounded px-2 py-1 w-20">
                                </td>
                                <td class="p-3">
                                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1 rounded text-xs">
                                        Update Rate
                                    </button>
                                </td>
                            </form>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection