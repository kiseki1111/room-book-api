<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return response()->json($rooms);
    }

    public function show(Room $room)
    {
        return response()->json($room);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:rooms',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
        ]);

        $room = Room::create($validatedData);

        return response()->json($room, 201);
    }

    public function update(Request $request, Room $room)
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:rooms,name,' . $room->id,
            'description' => 'sometimes|nullable|string',
            'capacity' => 'sometimes|required|integer|min:1',
        ]);

        $room->update($validatedData);

        return response()->json($room);
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return response()->json(null, 204);
    }
}
