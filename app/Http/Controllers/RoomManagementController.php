<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomManagementController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::orderBy('name')->get();
        $rooms = Room::with('roomType')->orderBy('room_number')->get();

        return view('admin.rooms.index', compact('roomTypes', 'rooms'));
    }

    public function storeRoomType(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:room_types,name'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'max_guests' => ['required', 'integer', 'min:1'],
        ]);

        RoomType::create($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Room type added.');
    }

    public function updateRoomTypePrice(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'base_price' => ['required', 'numeric', 'min:0'],
            'max_guests' => ['required', 'integer', 'min:1'],
        ]);

        $roomType->update($validated);

        return redirect()->route('admin.rooms.index')->with('success', "{$roomType->name} pricing updated.");
    }

    public function storeRoom(Request $request)
    {
        $validated = $request->validate([
            'room_number' => ['required', 'string', 'max:30', 'unique:rooms,room_number'],
            'room_type_id' => ['required', 'exists:room_types,id'],
            'floor' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:available,occupied,cleaning,maintenance'],
        ]);

        Room::create($validated);

        return redirect()->route('admin.rooms.index')->with('success', "Room {$validated['room_number']} added.");
    }
}