<?php

namespace App\Http\Controllers;

use App\Models\Room;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')->orderBy('room_number')->get();

        if (request()->wantsJson()) {
            return response()->json(['data' => $rooms]);
        }

        return view('rooms.index', compact('rooms'));
    }
}