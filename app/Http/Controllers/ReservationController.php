<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('tenant', 'room')->latest()->paginate(10);
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $tenants = User::where('user_type', 'tenant')->get();
        $rooms = Room::where('availability_status', 'available')->get();
        return view('reservations.create', compact('tenants', 'rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'move_in_date' => 'required|date',
            'status' => 'required|in:reserved,occupied,vacated',
        ]);

        $reservation = Reservation::create($validated);
        
        $room = Room::find($validated['room_id']);
        $room->update(['availability_status' => 'occupied']);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function edit(Reservation $reservation)
    {
        $tenants = User::where('user_type', 'tenant')->get();
        $rooms = Room::all();
        return view('reservations.edit', compact('reservation', 'tenants', 'rooms'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'move_in_date' => 'required|date',
            'status' => 'required|in:reserved,occupied,vacated',
        ]);

        $reservation->update($validated);
        
        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $room = $reservation->room;
        if ($room->availability_status === 'occupied') {
            $room->update(['availability_status' => 'available']);
        }
        
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully.');
    }
}