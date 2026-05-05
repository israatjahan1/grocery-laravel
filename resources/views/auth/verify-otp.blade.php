@extends('layouts.app')

@section('title', 'Verify OTP')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-4 py-12">
    <div class="w-full max-w-md">
        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
            <div class="mb-8 text-center">
                <div class="inline-flex bg-gradient-to-br from-purple-600 to-pink-600 p-3 rounded-2xl mb-4">
                    <i class="fas fa-shield-alt text-2xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Enter OTP</h2>
                <p class="text-gray-600">We sent a 6-digit code to <strong>{{ $email }}</strong></p>
            </div>

            @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                {{ session('success') }}
            </div>
            @endif

            <form method="POST" action="{{ route('password.verify-otp.submit') }}" class="space-y-6">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">6-Digit OTP</label>
                    <input type="text" name="otp" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required
                           class="w-full px-4 py-3 text-center text-2xl tracking-widest font-bold border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0"
                           placeholder="••••••" autofocus>
                    <p class="text-xs text-gray-500 mt-2">OTP expires in 10 minutes.</p>
                </div>

                <button type="submit" data-testid="verify-otp-btn" class="w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg transition flex items-center justify-center gap-2">
                    Verify OTP
                    <i class="fas fa-check"></i>
                </button>
            </form>

            <p class="mt-6 text-center text-gray-600 text-sm">
                Didn't receive code? <a href="{{ route('password.forgot') }}" class="text-purple-600 font-semibold hover:underline">Resend</a>
            </p>
        </div>
    </div>
</div>
@endsection
