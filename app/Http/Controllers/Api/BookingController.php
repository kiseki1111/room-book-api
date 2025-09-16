<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;


class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_time' => 'required|date|after_or_equal:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        $isConflict = Booking::where('room_id', $validated['room_id'])
            ->where(function($query) use ($validated){
                $query->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);
            })->exists();

        if ($isConflict) {
            return  response()->json(['message' => 'Jadwal sudah terisi di jam ini nam'], 409);
        }

        $booking = Booking::create([
            'room_id' => $validated['room_id'],
            'user_id' => $request->user()->id,
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]);

        return response()->json($booking, 201);
    }

    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with('room')->get();
        return response()->json($bookings);
    }

    public function destroy(Booking $booking)
    {
        $this->authorize('delete', $booking);
        $booking->delete();
        return response()->json(null, 204);
    }
}
