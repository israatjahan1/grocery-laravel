@extends('layouts.app')

@section('title', 'Product Management')

@section('content')
<div class="flex min-h-screen">
    @include('admin.partials.sidebar')

    <main class="flex-1 p-8 bg-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Product Management</h2>
            <button onclick="document.getElementById('addProductModal').classList.remove('hidden')" 
                    class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg transition">
                <i class="fas fa-plus mr-2"></i>Add Product
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Product</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Category</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Price Range</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $product)
                    @php
                        $prices = $product->prices;
                        $minPrice = $prices->min(fn($p) => $p->offer_price ?? $p->regular_price);
                        $maxPrice = $prices->max('regular_price');
                    @endphp
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $product->image ?? 'https://via.placeholder.com/48' }}" 
                                     class="w-12 h-12 rounded-lg object-cover"
                                     onerror="this.src='https://via.placeholder.com/48'">
                                <span class="font-semibold">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $product->category }}</td>
                        <td class="px-6 py-4">
                            @if($prices->count() > 0)
                            ৳{{ number_format($minPrice, 0) }} - ৳{{ number_format($maxPrice, 0) }}
                            @else
                            No prices
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md">
        <h3 class="text-2xl font-bold mb-6">Add New Product</h3>
        <form action="{{ route('admin.products.create') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                <input type="text" name="name" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="Rice & Dal">Rice & Dal</option>
                    <option value="Dairy">Dairy</option>
                    <option value="Vegetables">Vegetables</option>
                    <option value="Meat">Meat</option>
                    <option value="Fish">Fish</option>
                    <option value="Snacks">Snacks</option>
                    <option value="Beverages">Beverages</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                <input type="text" name="unit" value="kg" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Image URL (optional)</label>
                <input type="url" name="image" placeholder="https://..."
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="flex gap-4">
                <button type="button" onclick="document.getElementById('addProductModal').classList.add('hidden')"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-lg transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg transition">
                    Add Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
