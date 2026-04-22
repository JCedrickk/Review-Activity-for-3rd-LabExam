@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-2">Total Rooms</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $totalRooms }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-2">Available Rooms</h3>
        <p class="text-3xl font-bold text-green-600">{{ $availableRooms }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-2">Occupied Rooms</h3>
        <p class="text-3xl font-bold text-orange-600">{{ $occupiedRooms }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-2">Total Reservations</h3>
        <p class="text-3xl font-bold text-purple-600">{{ $totalReservations }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-2">Active Reservations</h3>
        <p class="text-3xl font-bold text-indigo-600">{{ $activeReservations }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-2">Total Payments</h3>
        <p class="text-3xl font-bold text-green-600">₱{{ number_format($totalPayments, 2) }}</p>
    </div>
</div>
@endsection