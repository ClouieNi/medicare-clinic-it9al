<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    private array $types    = ['Consultation', 'Dental', 'Laboratory', 'Procedure', 'Emergency'];
    private array $statuses = ['Available', 'Occupied', 'Maintenance'];

    public function index()
    {
        $rooms = Room::withCount([
            'appointments' => fn($q) => $q->today()->whereNotIn('status', ['Cancelled', 'Completed'])
        ])->get();

        return view('rooms.index', compact('rooms'))
            ->with('types', $this->types)
            ->with('statuses', $this->statuses);
    }

    public function create()
    {
        return view('rooms.create')
            ->with('types', $this->types)
            ->with('statuses', $this->statuses);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'type'        => 'required|in:Consultation,Dental,Laboratory,Procedure,Emergency',
            'status'      => 'required|in:Available,Occupied,Maintenance',
            'description' => 'nullable|string',
            'capacity'    => 'required|integer|min:1',
        ]);

        $room = Room::create($validated);

        return redirect()->route('rooms.index')->with('success', "Room '{$room->name}' added.");
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'))
            ->with('types', $this->types)
            ->with('statuses', $this->statuses);
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'type'        => 'required|in:Consultation,Dental,Laboratory,Procedure,Emergency',
            'status'      => 'required|in:Available,Occupied,Maintenance',
            'description' => 'nullable|string',
            'capacity'    => 'required|integer|min:1',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')->with('success', "Room '{$room->name}' updated.");
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room removed.');
    }
}
