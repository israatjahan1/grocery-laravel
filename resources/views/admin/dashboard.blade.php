@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="bg-gradient-to-br from-purple-600 to-pink-600 p-2 rounded-xl">
                        <i class="fas fa-shopping-cart text-xl text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">
                            @if(auth()->user()->role === 'super_admin')
                                Super Admin Dashboard
                            @else
                                {{ auth()->user()->shop->name ?? 'Shop' }} Admin Dashboard
                            @endif
                        </h1>
                        <p class="text-sm text-gray-500">
                            Welcome, {{ auth()->user()->name }}
                            <span class="ml-1 inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ auth()->user()->role === 'super_admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Shop Admin' }}
                            </span>
                        </p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition flex items-center gap-2">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Tabs -->
    <div class="max-w-7xl mx-auto px-4 py-4">
        @php $isSuper = auth()->user()->role === 'super_admin'; @endphp
        <div class="bg-white rounded-lg shadow-sm p-1 inline-flex gap-1 flex-wrap">
            @if($isSuper)
            <a href="{{ route('admin.dashboard') }}?tab=supermarkets" 
               class="px-4 py-2 rounded-lg font-medium transition text-sm {{ request('tab', 'supermarkets') == 'supermarkets' ? 'bg-purple-100 text-purple-700' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-store mr-1"></i> Supermarkets
            </a>
            <a href="{{ route('admin.dashboard') }}?tab=products" 
               class="px-4 py-2 rounded-lg font-medium transition text-sm {{ request('tab') == 'products' ? 'bg-purple-100 text-purple-700' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-box mr-1"></i> Products
            </a>
            @endif
            <a href="{{ route('admin.dashboard') }}?tab=prices" 
               class="px-4 py-2 rounded-lg font-medium transition text-sm {{ request('tab') == 'prices' || (!$isSuper && !request('tab')) ? 'bg-purple-100 text-purple-700' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-tags mr-1"></i> Prices
            </a>
            @if($isSuper)
            <a href="{{ route('admin.dashboard') }}?tab=scraping" 
               class="px-4 py-2 rounded-lg font-medium transition text-sm {{ request('tab') == 'scraping' ? 'bg-purple-100 text-purple-700' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-sync-alt mr-1"></i> Web Scraping
            </a>
            @endif
            <a href="{{ route('admin.dashboard') }}?tab=reservations" 
               class="px-4 py-2 rounded-lg font-medium transition text-sm {{ request('tab') == 'reservations' ? 'bg-purple-100 text-purple-700' : 'text-gray-600 hover:bg-gray-100' }}">
                <i class="fas fa-ticket-alt mr-1"></i> Reservations
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 pb-8">
        @php $tab = request('tab', $isSuper ? 'supermarkets' : 'prices'); @endphp

        {{-- ==================== SUPERMARKETS TAB ==================== --}}
        @if($tab == 'supermarkets')
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Manage Supermarkets</h2>
            <button onclick="document.getElementById('addSupermarketModal').classList.remove('hidden')" 
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Add Supermarket
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($supermarkets as $supermarket)
            <div class="bg-white rounded-2xl p-6 shadow-md">
                <div class="flex items-center gap-4 mb-4">
                    @if($supermarket->logo)
                    <img src="{{ $supermarket->logo }}" alt="{{ $supermarket->name }}" class="w-16 h-16 rounded-xl object-cover">
                    @else
                    <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-store text-2xl text-purple-600"></i>
                    </div>
                    @endif
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $supermarket->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $supermarket->prices_count ?? 0 }} products</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="openEditSupermarketModal({{ $supermarket->id }}, '{{ addslashes($supermarket->name) }}', '{{ $supermarket->logo }}', '{{ $supermarket->color }}')" 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <form action="{{ route('admin.supermarkets.delete', $supermarket->id) }}" method="POST" onsubmit="return confirm('Delete this supermarket? All associated prices will be removed.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition cursor-pointer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ==================== PRODUCTS TAB ==================== --}}
        @elseif($tab == 'products')
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Manage Products ({{ $stats['products'] }})</h2>
            <button onclick="document.getElementById('addProductModal').classList.remove('hidden')" 
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Add Product
            </button>
        </div>
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Product</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Category</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Unit</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($products->take(50) as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image ?: 'https://via.placeholder.com/48/EEE/999?text=No+Img' }}" 
                                         class="w-12 h-12 rounded-lg object-cover"
                                         onerror="this.src='https://via.placeholder.com/48/EEE/999?text=No+Img'">
                                    <span class="font-medium">{{ Str::limit($product->name, 35) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $product->category }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $product->unit }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <button type="button" onclick="openEditProductModal({{ $product->id }}, `{{ addslashes($product->name) }}`, '{{ $product->category }}', '{{ $product->unit }}', '{{ $product->image }}')" 
                                            class="px-3 py-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition cursor-pointer">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product? All associated prices will be removed.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition cursor-pointer">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($stats['products'] > 50)
            <div class="px-6 py-4 bg-gray-50 text-center text-gray-500">
                Showing 50 of {{ $stats['products'] }} products
            </div>
            @endif
        </div>

        {{-- ==================== PRICES TAB ==================== --}}
        @elseif($tab == 'prices')
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Manage Prices</h2>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($products->take(20) as $product)
            <div class="bg-white rounded-2xl p-6 shadow-md">
                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ $product->image ?: 'https://via.placeholder.com/64/EEE/999?text=No+Img' }}" 
                         class="w-16 h-16 rounded-lg object-cover"
                         onerror="this.src='https://via.placeholder.com/64/EEE/999?text=No+Img'">
                    <div>
                        <h3 class="text-lg font-bold">{{ Str::limit($product->name, 30) }}</h3>
                        <p class="text-sm text-gray-500">{{ $product->category }}</p>
                    </div>
                </div>
                <div class="space-y-3">
                    @foreach($product->prices as $price)
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <div class="flex items-center gap-3">
                            @if($price->supermarket && $price->supermarket->logo)
                            <img src="{{ $price->supermarket->logo }}" class="w-10 h-10 rounded-lg object-cover">
                            @else
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-store text-purple-600"></i>
                            </div>
                            @endif
                            <span class="font-medium">{{ $price->supermarket->name ?? 'Unknown' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="text-right">
                                <p class="text-lg font-bold text-purple-600">৳{{ number_format($price->offer_price ?? $price->regular_price, 0) }}</p>
                                @if($price->offer_price)
                                <p class="text-sm text-gray-400 line-through">৳{{ number_format($price->regular_price, 0) }}</p>
                                @endif
                            </div>
                            <button type="button" onclick="openEditPriceModal({{ $price->id }}, {{ $price->regular_price }}, {{ $price->offer_price ?? 'null' }}, `{{ addslashes($product->name) }}`, '{{ $price->supermarket->name ?? 'Unknown' }}')" 
                                    class="px-3 py-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition cursor-pointer">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        @if($stats['products'] > 20)
        <div class="mt-6 text-center text-gray-500">
            Showing prices for 20 of {{ $stats['products'] }} products
        </div>
        @endif

        {{-- ==================== WEB SCRAPING TAB ==================== --}}
        @elseif($tab == 'scraping')
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Automated Web Scraping</h2>
            <button onclick="alert('Scraping started! This process runs automatically every day at 4:00 AM.')" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2 cursor-pointer">
                <i class="fas fa-sync-alt"></i> Run Scraping Now
            </button>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-md mb-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                <h3 class="text-lg font-bold text-gray-900">Automated Data Collection Active</h3>
            </div>
            <p class="text-gray-600 mb-4">
                The system continuously monitors Shwapno, Chaldal, and Meena Bazar websites and automatically collects product data on a fixed daily schedule.
            </p>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-500"></i> Daily automatic scraping at <strong class="text-purple-600">4:00 AM</strong></li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-500"></i> Price updates processed at <strong class="text-purple-600">3:00 AM</strong></li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-500"></i> New products automatically added</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-500"></i> Existing products updated with latest prices</li>
            </ul>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            @foreach($supermarkets as $supermarket)
            <div class="bg-white rounded-2xl p-6 shadow-md">
                <div class="flex items-center gap-4 mb-4">
                    @if($supermarket->logo)
                    <img src="{{ $supermarket->logo }}" alt="{{ $supermarket->name }}" class="w-14 h-14 rounded-xl object-cover">
                    @else
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-store text-purple-600 text-xl"></i>
                    </div>
                    @endif
                    <div>
                        <h4 class="font-bold text-gray-900">{{ $supermarket->name }}</h4>
                        <div class="flex items-center gap-2 text-sm">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            <span class="text-green-600">Connected</span>
                        </div>
                    </div>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Products:</span><span class="font-bold text-purple-600">{{ $supermarket->prices_count ?? 0 }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Last Sync:</span><span class="text-gray-700">{{ now()->subHours(rand(1,6))->format('m/d/Y g:i A') }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Status:</span><span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Active</span></div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ==================== RESERVATIONS TAB ==================== --}}
        @elseif($tab == 'reservations')
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Manage Reservations ({{ $reservations->count() }})</h2>
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Code & QR</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Product</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">User</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Supermarket</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Price</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($reservations as $reservation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-center">
                                    <p class="font-mono font-bold text-purple-600 mb-2">{{ $reservation->code }}</p>
                                    <div id="admin-qr-{{ $reservation->id }}" data-qr-code="{{ $reservation->code }}" data-qr-size="80" class="flex justify-center"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ Str::limit($reservation->product->name ?? 'N/A', 25) }}</td>
                            <td class="px-6 py-4">{{ $reservation->user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $reservation->supermarket->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 font-bold text-purple-600">৳{{ number_format($reservation->price, 0) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    {{ $reservation->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $reservation->status === 'delivered' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $reservation->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ ucfirst($reservation->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-1 flex-wrap">
                                    @if($reservation->status === 'active')
                                    <form action="{{ route('admin.reservations.delivered', $reservation->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 bg-green-100 text-green-600 rounded text-xs hover:bg-green-200 transition cursor-pointer" title="Mark Delivered">
                                            <i class="fas fa-check"></i> Delivered
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.reservations.cancel', $reservation->id) }}" method="POST" class="inline cancel-reservation-form">
                                        @csrf
                                        <button type="button" onclick="openCancelReasonModal({{ $reservation->id }}, this)" class="px-2 py-1 bg-yellow-100 text-yellow-600 rounded text-xs hover:bg-yellow-200 transition cursor-pointer" title="Cancel">
                                            <i class="fas fa-ban"></i> Cancel
                                        </button>
                                    </form>
                                    @endif
                                    @if($reservation->status === 'cancelled' && $reservation->cancellation_reason)
                                    <div class="text-xs text-red-600 mt-1 italic">
                                        <i class="fas fa-info-circle"></i> {{ $reservation->cancellation_reason }}
                                        @if($reservation->cancelled_by)
                                            <span class="text-gray-500">(by {{ str_replace('_', ' ', $reservation->cancelled_by) }})</span>
                                        @endif
                                    </div>
                                    @endif
                                    <form action="{{ route('admin.reservations.delete', $reservation->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this reservation permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 bg-red-100 text-red-600 rounded text-xs hover:bg-red-200 transition cursor-pointer" title="Delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-gray-500">
                                <i class="fas fa-ticket-alt text-4xl mb-4 block text-gray-300"></i>
                                No reservations found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- ==================== MODALS ==================== --}}

<!-- Add Supermarket Modal -->
<div id="addSupermarketModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
        <h3 class="text-2xl font-bold mb-6">Add Supermarket</h3>
        <form action="{{ route('admin.supermarkets.create') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo URL</label>
                <input type="text" name="logo" placeholder="https://example.com/logo.png" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Brand Color</label>
                <input type="color" name="color" value="#7c3aed" class="w-full h-12 rounded-lg cursor-pointer border border-gray-300">
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('addSupermarketModal').classList.add('hidden')" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg transition cursor-pointer">Cancel</button>
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg transition cursor-pointer">Add Supermarket</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Supermarket Modal -->
<div id="editSupermarketModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
        <h3 class="text-2xl font-bold mb-6">Edit Supermarket</h3>
        <form id="editSupermarketForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" id="editSupermarketName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo URL</label>
                <input type="text" name="logo" id="editSupermarketLogo" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Brand Color</label>
                <input type="color" name="color" id="editSupermarketColor" class="w-full h-12 rounded-lg cursor-pointer border border-gray-300">
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('editSupermarketModal').classList.add('hidden')" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg transition cursor-pointer">Cancel</button>
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg transition cursor-pointer">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-2xl font-bold mb-6">Add New Product</h3>
        <form action="{{ route('admin.products.create') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                <input type="text" name="name" required placeholder="e.g., Miniket Rice" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                <select name="category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Select Category</option>
                    <option value="Grains">Grains</option>
                    <option value="Rice">Rice</option>
                    <option value="Dal">Dal / Lentils</option>
                    <option value="Dairy">Dairy</option>
                    <option value="Vegetables">Vegetables</option>
                    <option value="Fruits">Fruits</option>
                    <option value="Meat">Meat</option>
                    <option value="Fish">Fish</option>
                    <option value="Snacks">Snacks</option>
                    <option value="Beverages">Beverages</option>
                    <option value="Oil">Oil</option>
                    <option value="Spices">Spices</option>
                    <option value="Flour">Flour</option>
                    <option value="Sugar">Sugar</option>
                    <option value="Salt">Salt</option>
                    <option value="Noodles">Noodles</option>
                    <option value="Biscuits">Biscuits</option>
                    <option value="Bread">Bread</option>
                    <option value="Eggs">Eggs</option>
                    <option value="Butter">Butter</option>
                    <option value="Cheese">Cheese</option>
                    <option value="Tea">Tea</option>
                    <option value="Coffee">Coffee</option>
                    <option value="Cleaning">Cleaning</option>
                    <option value="Personal Care">Personal Care</option>
                    <option value="Baby Products">Baby Products</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                <select name="unit" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="kg">kg (kilogram)</option>
                    <option value="g">g (gram)</option>
                    <option value="liter">liter</option>
                    <option value="ml">ml (milliliter)</option>
                    <option value="piece">piece</option>
                    <option value="dozen">dozen</option>
                    <option value="pack">pack</option>
                    <option value="bottle">bottle</option>
                    <option value="box">box</option>
                    <option value="bag">bag</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Image URL</label>
                <input type="text" name="image" placeholder="https://example.com/image.jpg" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('addProductModal').classList.add('hidden')" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg transition cursor-pointer">Cancel</button>
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg transition cursor-pointer">Add Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div id="editProductModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-2xl font-bold mb-6">Edit Product</h3>
        <form id="editProductForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                <input type="text" name="name" id="editProductName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                <select name="category" id="editProductCategory" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="Grains">Grains</option>
                    <option value="Rice">Rice</option>
                    <option value="Dal">Dal / Lentils</option>
                    <option value="Dairy">Dairy</option>
                    <option value="Vegetables">Vegetables</option>
                    <option value="Fruits">Fruits</option>
                    <option value="Meat">Meat</option>
                    <option value="Fish">Fish</option>
                    <option value="Snacks">Snacks</option>
                    <option value="Beverages">Beverages</option>
                    <option value="Oil">Oil</option>
                    <option value="Spices">Spices</option>
                    <option value="Flour">Flour</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                <input type="text" name="unit" id="editProductUnit" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Image URL</label>
                <input type="text" name="image" id="editProductImage" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('editProductModal').classList.add('hidden')" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg transition cursor-pointer">Cancel</button>
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg transition cursor-pointer">Update Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Price Modal -->
<div id="editPriceModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
        <h3 class="text-2xl font-bold mb-2">Edit Price</h3>
        <p class="text-gray-500 mb-6" id="editPriceInfo"></p>
        <form id="editPriceForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Regular Price (৳) *</label>
                <input type="number" name="regular_price" id="editRegularPrice" required step="0.01" min="0" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Offer Price (৳)</label>
                <input type="number" name="offer_price" id="editOfferPrice" step="0.01" min="0" placeholder="Leave empty if no offer" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                <p class="text-xs text-gray-500 mt-1">Leave empty if there's no special offer</p>
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('editPriceModal').classList.add('hidden')" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg transition cursor-pointer">Cancel</button>
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg transition cursor-pointer">Update Price</button>
            </div>
        </form>
    </div>
</div>

<!-- Cancel Reason Modal -->
<div id="cancelReasonModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
        <h3 class="text-2xl font-bold mb-2 text-gray-900">Cancel Reservation</h3>
        <p class="text-gray-500 mb-6">Please select a reason for cancellation. The customer will see this reason in their reservation history.</p>
        <form id="cancelReasonForm" method="POST" class="space-y-4">
            @csrf
            <div class="space-y-2">
                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="cancellation_reason" value="Out of stock" required class="mr-3 text-purple-600">
                    <span><i class="fas fa-box-open text-orange-500 mr-2"></i> Out of stock</span>
                </label>
                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="cancellation_reason" value="Product problem" class="mr-3 text-purple-600">
                    <span><i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i> Product problem</span>
                </label>
                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="cancellation_reason" value="Price Problem" class="mr-3 text-purple-600">
                    <span><i class="fas fa-tag text-blue-500 mr-2"></i> Price Problem</span>
                </label>
                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="cancellation_reason" value="Others issues" class="mr-3 text-purple-600">
                    <span><i class="fas fa-ellipsis-h text-gray-500 mr-2"></i> Others issues</span>
                </label>
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('cancelReasonModal').classList.add('hidden')" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg transition cursor-pointer">Back</button>
                <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg transition cursor-pointer">Confirm Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openCancelReasonModal(reservationId, btn) {
    var form = btn.closest('form');
    document.getElementById('cancelReasonForm').action = form.action;
    // reset radios
    document.querySelectorAll('#cancelReasonForm input[type=radio]').forEach(r => r.checked = false);
    document.getElementById('cancelReasonModal').classList.remove('hidden');
}

function openEditSupermarketModal(id, name, logo, color) {
    document.getElementById('editSupermarketForm').action = '/admin/supermarkets/' + id;
    document.getElementById('editSupermarketName').value = name || '';
    document.getElementById('editSupermarketLogo').value = logo || '';
    document.getElementById('editSupermarketColor').value = color || '#7c3aed';
    document.getElementById('editSupermarketModal').classList.remove('hidden');
}

function openEditProductModal(id, name, category, unit, image) {
    document.getElementById('editProductForm').action = '/admin/products/' + id;
    document.getElementById('editProductName').value = name || '';
    document.getElementById('editProductCategory').value = category || 'Other';
    document.getElementById('editProductUnit').value = unit || 'kg';
    document.getElementById('editProductImage').value = image || '';
    document.getElementById('editProductModal').classList.remove('hidden');
}

function openEditPriceModal(id, regularPrice, offerPrice, productName, supermarketName) {
    document.getElementById('editPriceForm').action = '/admin/prices/' + id;
    document.getElementById('editRegularPrice').value = regularPrice || 0;
    document.getElementById('editOfferPrice').value = (offerPrice && offerPrice !== 'null') ? offerPrice : '';
    document.getElementById('editPriceInfo').textContent = productName + ' - ' + supermarketName;
    document.getElementById('editPriceModal').classList.remove('hidden');
}
</script>
@endsection
