@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4">
    <div class="max-w-md mx-auto">
        <div class="mb-6">
            <a href="{{ url()->previous() }}" class="text-purple-600 hover:underline">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>
        </div>
        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Change Password</h2>
                <p class="text-gray-600 text-sm">Update your password securely.</p>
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

            <form method="POST" action="{{ route('password.change.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Current Password</label>
                    <input type="password" name="current_password" required
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">New Password</label>
                    <input type="password" name="new_password" required minlength="6"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0"
                           placeholder="At least 6 characters">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" required minlength="6"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0">
                </div>
                <button type="submit" data-testid="change-password-btn" class="w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg transition">
                    Change Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
