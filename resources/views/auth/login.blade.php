@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex">
    <!-- Left Side - Branding -->
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-purple-600 via-pink-500 to-orange-400 p-12 flex-col justify-between relative overflow-hidden">
        <!-- Decorative circles -->
        <div class="absolute top-20 left-20 w-72 h-72 bg-white opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-white opacity-10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="bg-white p-3 rounded-2xl shadow-lg">
                    <i class="fas fa-shopping-cart text-2xl text-purple-600"></i>
                </div>
                <h1 class="text-3xl font-bold text-white">GroceryCompare</h1>
            </div>
            
            <h2 class="text-4xl font-bold text-white mb-4 leading-tight">
                Compare Prices.<br>
                Save Money.<br>
                Shop Smart.
            </h2>
            <p class="text-white text-lg opacity-90 mb-8">
                Your one-stop platform to compare grocery prices across Bangladesh's leading supermarkets
            </p>

            <!-- Features -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 bg-white bg-opacity-20 backdrop-blur-sm p-4 rounded-xl">
                    <i class="fas fa-chart-line text-white text-xl"></i>
                    <span class="text-white font-semibold">Compare prices from 3+ supermarkets</span>
                </div>
                <div class="flex items-center gap-3 bg-white bg-opacity-20 backdrop-blur-sm p-4 rounded-xl">
                    <i class="fas fa-box text-white text-xl"></i>
                    <span class="text-white font-semibold">Reserve products with QR codes</span>
                </div>
                <div class="flex items-center gap-3 bg-white bg-opacity-20 backdrop-blur-sm p-4 rounded-xl">
                    <i class="fas fa-star text-white text-xl"></i>
                    <span class="text-white font-semibold">Daily updated prices & offers</span>
                </div>
            </div>
        </div>

        <div class="relative z-10 text-white text-sm opacity-75">
            © 2025 GroceryCompare. Smart shopping made easy.
        </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="flex-1 flex items-center justify-center p-8 bg-gray-50">
        <div class="w-full max-w-md">
            <!-- Mobile Logo -->
            <div class="lg:hidden flex items-center justify-center gap-3 mb-8">
                <div class="bg-gradient-to-br from-purple-600 to-pink-600 p-3 rounded-2xl">
                    <i class="fas fa-shopping-cart text-2xl text-white"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">GroceryCompare</h1>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h2>
                    <p class="text-gray-600">Sign in to continue shopping smart</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="email" name="email" value="{{ old('email') }}" 
                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0" 
                                   placeholder="your@email.com" required>
                        </div>
                        @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="password" name="password" 
                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:ring-0" 
                                   placeholder="Enter your password" required>
                        </div>
                        <div class="text-right mt-2">
                            <a href="{{ route('password.forgot') }}" class="text-sm text-purple-600 hover:underline" data-testid="forgot-password-link">Forgot password?</a>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg transition flex items-center justify-center gap-2">
                        Sign In
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="text-purple-600 font-semibold hover:underline">Create Account</a>
                    </p>
                </div>

                <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg border border-purple-200">
                    <p class="text-sm text-gray-700 font-semibold mb-2">Demo Accounts:</p>
                    <div class="space-y-1 text-xs text-gray-600">
                        <p><strong>Super Admin:</strong> admin@test.com / admin123</p>
                        <p><strong>Shop Admin (Meena):</strong> meena@shop.com / @123456</p>
                        <p><strong>Shop Admin (Shwapno):</strong> shwapno@shop.com / @123456</p>
                        <p><strong>Shop Admin (Chaldal):</strong> chaldal@shop.com / @123456</p>
                        <p><strong>Customer:</strong> user@test.com / user123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
