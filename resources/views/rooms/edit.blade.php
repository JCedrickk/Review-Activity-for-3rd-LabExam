@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Edit Room</h2>
        <a href="{{ route('rooms.index') }}" class="text-gray-600 hover:text-gray-900">← Back</a>
    </div>

    <form action="{{ route('rooms.update', $room) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Room Number</label>
                <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('room_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Monthly Rental Fee (₱)</label>
                <input type="number" name="monthly_rental_fee" step="0.01" value="{{ old('monthly_rental_fee', $room->monthly_rental_fee) }}" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('monthly_rental_fee')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Capacity</label>
                <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('capacity')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Availability Status</label>
                <select name="availability_status" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                    <option value="available" {{ old('availability_status', $room->availability_status) == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="occupied" {{ old('availability_status', $room->availability_status) == 'occupied' ? 'selected' : '' }}>Occupied</option>
                    <option value="maintenance" {{ old('availability_status', $room->availability_status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
                @error('availability_status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Update Room
            </button>
            <a href="{{ route('rooms.index') }}" class="ml-2 text-gray-600 px-6 py-2 rounded-lg hover:text-gray-900">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection