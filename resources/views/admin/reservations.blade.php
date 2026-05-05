@extends('layouts.app')

@section('title', 'Reservation Management')

@section('content')
<div class="flex min-h-screen">
    @include('admin.partials.sidebar')

    <main class="flex-1 p-8 bg-gray-100">
        <h2 class="text-2xl font-bold mb-6">Reservation Management</h2>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Code</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Product</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">User</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Supermarket</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reservations as $reservation)
                    <tr>
                        <td class="px-6 py-4 font-mono font-bold">{{ $reservation->code }}</td>
                        <td class="px-6 py-4">{{ $reservation->product->name }}</td>
                        <td class="px-6 py-4">{{ $reservation->user->name }}</td>
                        <td class="px-6 py-4">{{ $reservation->supermarket->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-sm 
                                {{ $reservation->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $reservation->status === 'delivered' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $reservation->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ ucfirst($reservation->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($reservation->status === 'active')
                            <form action="{{ route('admin.reservations.delivered', $reservation->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                                    Mark Delivered
                                </button>
                            </form>
                            @else
                            -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-gray-500">
                            No reservations found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>
@endsection
