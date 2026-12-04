<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create($bookingId)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->where('id', $bookingId)
            ->with('room')
            ->firstOrFail();

        return view('reviews.create', compact('booking'));
    }

    public function store(Request $request, $bookingId)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->where('id', $bookingId)
            ->firstOrFail();

        $request->validate([
            'text' => 'required|string|min:10',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'text' => $request->text,
        ]);

        return redirect()->route('dashboard')->with('success', 'Отзыв успешно добавлен!');
    }
}