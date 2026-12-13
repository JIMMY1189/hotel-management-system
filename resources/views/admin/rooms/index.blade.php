@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Room Types & Rooms Setup</h1>
        <p class="text-sm text-slate-500 mt-1">Manage room categories, nightly rates, room statuses, and hotel rooms</p>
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

    {{-- Room Types Pricing & Delete Table --}}
    <div class="bg-white p-5 rounded-lg shadow border border-slate-200 mb-8">
        <h2 class="text-lg font-semibold mb-4">Room Types & Nightly Rates</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="p-3">Type</th>
                        <th class="p-3">Rate / Night ($)</th>
                        <th class="p-3">Max Guests</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($roomTypes as $type)
                        <tr>
                            <td class="p-3 font-medium text-slate-900">{{ $type->name }}</td>
                            <td class="p-3" colspan="3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <form action="{{ route('admin.room-types.update', $type) }}" method="POST" class="flex flex-wrap items-center gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" step="0.01" min="0" name="base_price" value="{{ $type->base_price }}" class="border rounded px-2 py-1 w-28">
                                        <input type="number" min="1" name="max_guests" value="{{ $type->max_guests }}" class="border rounded px-2 py-1 w-20">
                                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1 rounded text-xs">
                                            Update Rate
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.room-types.destroy', $type) }}" method="POST" onsubmit="return confirm('Delete room type {{ $type->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1 rounded text-xs">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-slate-500">No room types found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Rooms Edit, Status & Delete Table --}}
    <div class="bg-white p-5 rounded-lg shadow border border-slate-200">
        <h2 class="text-lg font-semibold mb-4">All Rooms (Edit / Status / Delete)</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="p-3">Room #</th>
                        <th class="p-3">Type</th>
                        <th class="p-3">Floor</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($rooms as $room)
                        <tr>
                            <td class="p-3 font-semibold text-slate-900">{{ $room->room_number }}</td>
                            <td class="p-3" colspan="4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="room_number" value="{{ $room->room_number }}" class="border rounded px-2 py-1 w-24 text-xs" required>
                                        <select name="room_type_id" class="border rounded px-2 py-1 text-xs bg-white" required>
                                            @foreach ($roomTypes as $type)
                                                <option value="{{ $type->id }}" @selected($room->room_type_id == $type->id)>
                                                    {{ $type->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="floor" value="{{ $room->floor }}" placeholder="Floor" class="border rounded px-2 py-1 w-28 text-xs">
                                        <select name="status" class="border rounded px-2 py-1 text-xs bg-white" required>
                                            <option value="available" @selected($room->status === 'available')>available</option>
                                            <option value="occupied" @selected($room->status === 'occupied')>occupied</option>
                                            <option value="cleaning" @selected($room->status === 'cleaning')>cleaning</option>
                                            <option value="maintenance" @selected($room->status === 'maintenance')>maintenance</option>
                                        </select>
                                        <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white px-2.5 py-1 rounded text-xs">
                                            Save
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Delete room {{ $room->room_number }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-2.5 py-1 rounded text-xs">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-slate-500">No rooms found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection