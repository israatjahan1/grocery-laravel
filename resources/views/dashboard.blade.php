@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Top Navigation Bar -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="bg-gradient-to-br from-purple-600 to-pink-600 p-2 rounded-xl">
                        <i class="fas fa-shopping-cart text-xl text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">GroceryCompare</h1>
                        <p class="text-xs text-gray-500">Compare. Save. Shop Smart.</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                    <a href="{{ route('reservations') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition flex items-center gap-2" data-testid="my-reservations-link">
                        <i class="fas fa-ticket-alt text-gray-600"></i>
                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                    </a>
                    <a href="{{ route('password.change') }}" class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition" title="Change Password" data-testid="change-password-link">
                        <i class="fas fa-key text-gray-600"></i>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition" data-testid="logout-btn">
                            <i class="fas fa-sign-out-alt text-gray-600"></i>
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-gray-700 font-medium" data-testid="nav-login-btn">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white rounded-lg transition font-medium" data-testid="nav-register-btn">
                        <i class="fas fa-user-plus mr-1"></i> Register
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Search -->
    <div class="bg-gradient-to-r from-purple-600 via-pink-500 to-orange-400 text-white">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="text-center mb-8">
                <h2 class="text-4xl font-bold mb-3">Find the Best Grocery Prices</h2>
                <p class="text-lg opacity-90">Compare prices from Bangladesh's top supermarkets instantly</p>
            </div>

            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto">
                <form method="GET" action="{{ route('dashboard') }}" class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search for products... (e.g., rice, milk, eggs)"
                           class="w-full pl-12 pr-4 py-4 text-lg border-0 rounded-xl shadow-lg text-gray-900">
                </form>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 text-center">
                    <i class="fas fa-box text-2xl mb-2"></i>
                    <div class="text-2xl font-bold">{{ $products->count() }}+</div>
                    <div class="text-sm opacity-90">Products Available</div>
                </div>
                <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 text-center">
                    <i class="fas fa-star text-2xl mb-2"></i>
                    <div class="text-2xl font-bold">{{ $supermarkets->count() }}</div>
                    <div class="text-sm opacity-90">Trusted Supermarkets</div>
                </div>
                <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 text-center">
                    <i class="fas fa-chart-line text-2xl mb-2"></i>
                    <div class="text-2xl font-bold">Save up to 30%</div>
                    <div class="text-sm opacity-90">By Comparing Prices</div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Category Filter -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-4">
                <i class="fas fa-filter text-gray-600"></i>
                <h3 class="text-lg font-semibold text-gray-900">Filter by Category</h3>
            </div>
            <div class="flex gap-2 overflow-x-auto pb-2">
                <a href="{{ route('dashboard') }}" 
                   class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all {{ !request('category') ? 'bg-purple-600 text-white shadow-md' : 'bg-white text-gray-700 border border-gray-300 hover:border-purple-600' }}">
                    All
                </a>
                @foreach($categories as $category)
                <a href="{{ route('dashboard', ['category' => $category]) }}" 
                   class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all {{ request('category') == $category ? 'bg-purple-600 text-white shadow-md' : 'bg-white text-gray-700 border border-gray-300 hover:border-purple-600' }}">
                    {{ $category }}
                </a>
                @endforeach
            </div>
        </div>

        <!-- Results Header -->
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900">
                {{ $products->count() }} Products Found
                @if(request('category'))
                in {{ request('category') }}
                @endif
            </h3>
            <div class="text-sm text-gray-600">Updated today</div>
        </div>

        <!-- Products Grid -->
        @if($products->count() == 0)
        <div class="text-center py-12">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
            <p class="text-gray-600">Try adjusting your search or category filter</p>
        </div>
        @else
        <div class="space-y-6">
            @foreach($products as $product)
            @php
                $productPrices = $product->prices;
                $bestPrice = $productPrices->sortBy(function($p) {
                    return $p->offer_price ?? $p->regular_price;
                })->first();
                
                $savings = 0;
                if($productPrices->count() > 0) {
                    $priceValues = $productPrices->map(fn($p) => $p->offer_price ?? $p->regular_price);
                    $savings = $priceValues->max() - $priceValues->min();
                }
            @endphp
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all overflow-hidden border border-gray-100">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                    <!-- Product Image & Info -->
                    <div class="lg:col-span-3 p-6 border-r border-gray-100">
                        <div class="w-full h-48 bg-gray-50 rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                            <img src="{{ $product->image ?? 'https://images.unsplash.com/photo-1588964895597-cfccd6e2dbf9?w=400' }}" 
                                 alt="{{ $product->name }}"
                                 class="max-w-full max-h-full object-contain"
                                 onerror="this.src='https://images.unsplash.com/photo-1588964895597-cfccd6e2dbf9?w=400'">
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                        <span class="inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-semibold mb-2">
                            {{ $product->category }}
                        </span>
                        @if($savings > 0)
                        <div class="mt-4 bg-green-50 border border-green-200 rounded-lg p-3">
                            <div class="flex items-center gap-2 text-green-700">
                                <i class="fas fa-award"></i>
                                <span class="text-sm font-semibold">Save up to ৳{{ number_format($savings, 0) }}</span>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Price Comparison -->
                    <div class="lg:col-span-9 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h4 class="text-lg font-bold text-gray-900">Price Comparison</h4>
                            <span class="text-sm text-gray-500">Per {{ $product->unit }}</span>
                        </div>

                        @if($productPrices->count() == 0)
                        <div class="text-center py-8 bg-gray-50 rounded-xl">
                            <i class="fas fa-box text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500 font-medium">No prices available yet</p>
                            <p class="text-sm text-gray-400 mt-1">Prices will be updated soon</p>
                        </div>
                        @else
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($productPrices as $price)
                            @php
                                $hasOffer = $price->offer_price !== null;
                                $finalPrice = $hasOffer ? $price->offer_price : $price->regular_price;
                                $isBestPrice = $bestPrice && $price->id === $bestPrice->id;
                            @endphp
                            <div class="relative bg-gray-50 rounded-xl p-5 border-2 transition-all hover:shadow-md {{ $isBestPrice ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                                @if($isBestPrice)
                                <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                                    <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1">
                                        <i class="fas fa-award text-xs"></i>
                                        Best Price
                                    </span>
                                </div>
                                @endif

                                <!-- Supermarket Logo & Name -->
                                <div class="flex items-center gap-3 mb-4">
                                    @if($price->supermarket->logo)
                                    <img src="{{ $price->supermarket->logo }}" 
                                         alt="{{ $price->supermarket->name }}"
                                         class="w-12 h-12 object-cover rounded-lg border border-gray-200">
                                    @else
                                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-store text-purple-600"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <h5 class="font-bold text-gray-900">{{ $price->supermarket->name }}</h5>
                                        @if($hasOffer)
                                        <span class="inline-block bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">
                                            Special Offer
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Pricing -->
                                <div class="mb-4">
                                    @if($hasOffer)
                                    <div class="text-sm text-gray-500 line-through">৳{{ number_format($price->regular_price, 0) }}</div>
                                    <div class="text-3xl font-bold text-green-600">৳{{ number_format($price->offer_price, 0) }}</div>
                                    @else
                                    <div class="text-3xl font-bold text-gray-900">৳{{ number_format($price->regular_price, 0) }}</div>
                                    @endif
                                </div>

                                <!-- Reserve Button -->
                                @auth
                                <form action="{{ route('reservation.create') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="supermarket_id" value="{{ $price->supermarket_id }}">
                                    <button type="submit" data-testid="reserve-btn-{{ $product->id }}-{{ $price->supermarket_id }}" class="w-full py-2 rounded-lg text-white font-medium transition flex items-center justify-center gap-2 {{ $isBestPrice ? 'bg-green-600 hover:bg-green-700' : 'bg-purple-600 hover:bg-purple-700' }}">
                                        Reserve Now
                                        <i class="fas fa-chevron-right text-sm"></i>
                                    </button>
                                </form>
                                @else
                                <button type="button" onclick="document.getElementById('guestLoginModal').classList.remove('hidden')"
                                        data-testid="guest-reserve-btn-{{ $product->id }}-{{ $price->supermarket_id }}"
                                        class="w-full py-2 rounded-lg text-white font-medium transition flex items-center justify-center gap-2 {{ $isBestPrice ? 'bg-green-600 hover:bg-green-700' : 'bg-purple-600 hover:bg-purple-700' }}">
                                    <i class="fas fa-lock text-xs"></i>
                                    Login to Reserve
                                </button>
                                @endauth
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@guest
<!-- Guest Login Prompt Modal -->
<div id="guestLoginModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-2xl">
        <div class="text-center mb-6">
            <div class="inline-flex bg-gradient-to-br from-purple-600 to-pink-600 p-3 rounded-2xl mb-3">
                <i class="fas fa-lock text-2xl text-white"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Login Required</h3>
            <p class="text-gray-600">You need an account to reserve products. It only takes a moment!</p>
        </div>
        <div class="space-y-3">
            <a href="{{ route('login') }}" data-testid="modal-login-btn" class="block w-full text-center py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-lg transition">
                <i class="fas fa-sign-in-alt mr-2"></i> Login to Existing Account
            </a>
            <a href="{{ route('register') }}" data-testid="modal-register-btn" class="block w-full text-center py-3 border-2 border-purple-600 text-purple-600 hover:bg-purple-50 font-semibold rounded-lg transition">
                <i class="fas fa-user-plus mr-2"></i> Create New Account
            </a>
            <button type="button" onclick="document.getElementById('guestLoginModal').classList.add('hidden')" class="block w-full text-center py-2 text-gray-500 hover:text-gray-700 text-sm">
                Continue browsing
            </button>
        </div>
    </div>
</div>
@endguest
@endsection
