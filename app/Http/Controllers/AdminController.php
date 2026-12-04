<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Доступ запрещен');
        }

        $bookings = Booking::with(['user', 'room'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Доступ запрещен');
        }

        $request->validate([
            'status' => 'required|in:Новая,Мероприятие назначено,Мероприятие завершено',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Статус заявки обновлен!');
    }
}