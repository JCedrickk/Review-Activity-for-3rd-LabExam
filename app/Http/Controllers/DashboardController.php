<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('availability_status', 'available')->count();
        $occupiedRooms = Room::where('availability_status', 'occupied')->count();
        $totalReservations = Reservation::count();
        $activeReservations = Reservation::whereIn('status', ['reserved', 'occupied'])->count();
        $totalPayments = Payment::where('payment_status', 'paid')->sum('amount');
        
        return view('dashboard', compact(
            'totalRooms', 'availableRooms', 'occupiedRooms',
            'totalReservations', 'activeReservations', 'totalPayments'
        ));
    }
}