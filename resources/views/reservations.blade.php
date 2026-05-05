@extends('layouts.app')

@section('title', 'My Reservations')

@section('content')
<!-- Header -->
<header class="bg-gradient-to-r from-purple-600 via-pink-500 to-orange-400 text-white shadow-lg">
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-white p-2 rounded-xl">
                    <i class="fas fa-shopping-cart text-xl text-purple-600"></i>
                </div>
                <h1 class="text-2xl font-bold">GroceryCompare</h1>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm">Welcome, {{ auth()->user()->name }}</span>
                <a href="{{ route('dashboard') }}" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
                <a href="{{ route('password.change') }}" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg transition" data-testid="change-password-link-reservations">
                    <i class="fas fa-key mr-2"></i>Change Password
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<section class="container mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold mb-6">My Reservations</h2>
    
    @if($reservations->isEmpty())
    <div class="bg-white rounded-2xl shadow-md p-16 text-center">
        <i class="fas fa-ticket-alt text-6xl text-gray-300 mb-4"></i>
        <p class="text-xl text-gray-500 mb-4">No reservations yet</p>
        <a href="{{ route('dashboard') }}" class="inline-block bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg">
            Browse Products
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($reservations as $reservation)
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex justify-between items-start mb-4">
                <span class="px-3 py-1 rounded-full text-sm font-semibold 
                    {{ $reservation->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $reservation->status === 'delivered' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $reservation->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                    {{ ucfirst($reservation->status) }}
                </span>
                <span class="text-sm text-gray-500">{{ $reservation->created_at->format('M d, Y') }}</span>
            </div>
            <h3 class="text-xl font-bold mb-2">{{ $reservation->product->name ?? 'Unknown Product' }}</h3>
            <p class="text-gray-500 mb-2">{{ $reservation->supermarket->name ?? 'Unknown Supermarket' }}</p>
            <p class="text-2xl font-bold text-purple-600 mb-4">৳{{ number_format($reservation->price, 0) }}</p>

            @if($reservation->status === 'cancelled' && $reservation->cancellation_reason)
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg" data-testid="cancellation-reason-{{ $reservation->id }}">
                <div class="flex items-start gap-2">
                    <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-red-700 uppercase tracking-wide">Cancellation Reason</p>
                        <p class="text-sm text-red-700 font-medium">{{ $reservation->cancellation_reason }}</p>
                        @if($reservation->cancelled_by && $reservation->cancelled_by !== 'user')
                        <p class="text-xs text-red-600 mt-1">Cancelled by: {{ str_replace('_', ' ', ucwords($reservation->cancelled_by, '_')) }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            <div class="bg-gray-50 p-4 rounded-xl text-center mb-4">
                <p class="text-sm text-gray-500 mb-2">Reservation Code</p>
                <p class="text-xl font-mono font-bold text-purple-600 mb-3">{{ $reservation->code }}</p>
                <!-- QR Code -->
                <div id="qr-{{ $reservation->id }}" data-qr-code="{{ $reservation->code }}" data-qr-size="120" class="flex justify-center"></div>
                <p class="text-xs text-gray-400 mt-2">Show this code at store</p>
            </div>
            @if($reservation->status === 'active')
            <form action="{{ route('reservation.cancel', $reservation->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg transition cursor-pointer"
                        onclick="return confirm('Are you sure you want to cancel this reservation?')">
                    Cancel Reservation
                </button>
            </form>
            @endif
        </div>
        @endforeach
    </div>
    @endif
</section>
@endsection
