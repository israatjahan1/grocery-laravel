@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-4 py-12">
    <div class="w-full max-w-md">
        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
            <div class="mb-8 text-center">
                <div class="inline-flex bg-gradient-to-br from-purple-600 to-pink-600 p-3 rounded-2xl mb-4">
                    <i class="fas fa-key text-2xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Forgot Password?</h2>
                <p class="text-gray-600">Enter your email and we'll send you a 6-digit OTP to reset your password.</p>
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

            <form method="POST" action="{{ route('password.send-otp') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0"
                               placeholder="your@email.com">
                    </div>
                </div>

                <button type="submit" data-testid="send-otp-btn" class="w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg transition flex items-center justify-center gap-2">
                    Send OTP
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>

            <p class="mt-6 text-center text-gray-600">
                <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Login
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
