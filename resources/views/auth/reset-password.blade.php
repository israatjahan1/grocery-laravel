@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-4 py-12">
    <div class="w-full max-w-md">
        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
            <div class="mb-8 text-center">
                <div class="inline-flex bg-gradient-to-br from-purple-600 to-pink-600 p-3 rounded-2xl mb-4">
                    <i class="fas fa-lock text-2xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Set New Password</h2>
                <p class="text-gray-600">Enter your new password below.</p>
            </div>

            @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('password.reset') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="otp" value="{{ $otp }}">

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">New Password</label>
                    <input type="password" name="password" required minlength="6"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0"
                           placeholder="At least 6 characters">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required minlength="6"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0"
                           placeholder="Re-enter new password">
                </div>

                <button type="submit" data-testid="reset-password-btn" class="w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg transition">
                    Reset Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
