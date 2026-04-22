@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Add New Room</h2>
    <form action="{{ route('rooms.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Room Number</label>
            <input type="text" name="room_number" class="w-full px-3 py-2 border rounded-lg" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Monthly Rental Fee (₱)</label>
            <input type="number" name="monthly_rental_fee" step="0.01" class="w-full px-3 py-2 border rounded-lg" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Capacity</label>
            <input type="number" name="capacity" class="w-full px-3 py-2 border rounded-lg" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Status</label>
            <select name="availability_status" class="w-full px-3 py-2 border rounded-lg">
                <option value="available">Available</option>
                <option value="occupied">Occupied</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Save Room</button>
        <a href="{{ route('rooms.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </form>
</div>
@endsection