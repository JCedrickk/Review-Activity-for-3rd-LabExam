@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Edit Reservation</h2>
        <a href="{{ route('reservations.index') }}" class="text-gray-600 hover:text-gray-900">← Back</a>
    </div>

    <form action="{{ route('reservations.update', $reservation) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Select Tenant</label>
                <select name="tenant_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                    <option value="">Select a tenant</option>
                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}" {{ old('tenant_id', $reservation->tenant_id) == $tenant->id ? 'selected' : '' }}>
                            {{ $tenant->name }} - {{ $tenant->email }}
                        </option>
                    @endforeach
                </select>
                @error('tenant_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Select Room</label>
                <select name="room_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                    <option value="">Select a room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id', $reservation->room_id) == $room->id ? 'selected' : '' }}>
                            Room {{ $room->room_number }} - ₱{{ number_format($room->monthly_rental_fee, 2) }} ({{ ucfirst($room->availability_status) }})
                        </option>
                    @endforeach
                </select>
                @error('room_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Move-in Date</label>
                <input type="date" name="move_in_date" value="{{ old('move_in_date', $reservation->move_in_date->format('Y-m-d')) }}" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('move_in_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                    <option value="reserved" {{ old('status', $reservation->status) == 'reserved' ? 'selected' : '' }}>Reserved</option>
                    <option value="occupied" {{ old('status', $reservation->status) == 'occupied' ? 'selected' : '' }}>Occupied</option>
                    <option value="vacated" {{ old('status', $reservation->status) == 'vacated' ? 'selected' : '' }}>Vacated</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Update Reservation
            </button>
            <a href="{{ route('reservations.index') }}" class="ml-2 text-gray-600 px-6 py-2 rounded-lg hover:text-gray-900">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection