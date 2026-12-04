<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create($roomId)
    {
        $room = Room::findOrFail($roomId);
        return view('bookings.create', compact('room'));
    }

    public function store(Request $request, $roomId)
    {
        $room = Room::findOrFail($roomId);

        $request->validate([
            'start_time' => 'required|date|after_or_equal:now',
            'payment_method' => 'required|in:Наличные,Карта,Безналичный расчет',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'start_time' => $request->start_time,
            'payment_method' => $request->payment_method,
            'status' => 'Новая',
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка на бронирование успешно создана!');
    }
}