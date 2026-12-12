<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\RedirectResponse;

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

    public function markAvailable(Room $room): RedirectResponse
    {
        if ($room->status !== 'cleaning') {
            return back()->with('error', 'Cleaning အခြေအနေရှိ အခန်းများကိုသာ Available ပြန်ပြောင်းနိုင်ပါသည်။');
        }

        $room->update([
            'status' => 'available',
        ]);

        return back()->with('success', "Room {$room->room_number} ကို available ပြန်ပြောင်းလဲပြီးပါပြီ။");
    }
}