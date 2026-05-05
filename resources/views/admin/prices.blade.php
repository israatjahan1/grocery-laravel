@extends('layouts.app')

@section('title', 'Price Management')

@section('content')
<div class="flex min-h-screen">
    @include('admin.partials.sidebar')

    <main class="flex-1 p-8 bg-gray-100">
        <h2 class="text-2xl font-bold mb-6">Price Management</h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ $product->image ?? 'https://via.placeholder.com/64' }}" 
                         class="w-16 h-16 rounded-lg object-cover"
                         onerror="this.src='https://via.placeholder.com/64'">
                    <div>
                        <h3 class="text-xl font-bold">{{ $product->name }}</h3>
                        <p class="text-gray-500">{{ $product->category }}</p>
                    </div>
                </div>
                <div class="space-y-3">
                    @foreach($product->prices as $price)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-3">
                                <img src="{{ $price->supermarket->logo ?? 'https://via.placeholder.com/40' }}" class="w-10 h-10 rounded">
                                <div>
                                    <p class="font-semibold">{{ $price->supermarket->name }}</p>
                                    <p class="text-lg font-bold text-purple-600">৳{{ number_format($price->offer_price ?? $price->regular_price, 0) }}</p>
                                    @if($price->offer_price)
                                    <p class="text-sm line-through text-gray-400">৳{{ number_format($price->regular_price, 0) }}</p>
                                    @endif
                                </div>
                            </div>
                            <button onclick="openEditModal({{ $price->id }}, {{ $price->regular_price }}, {{ $price->offer_price ?? 'null' }})" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </main>
</div>

<!-- Edit Price Modal -->
<div id="editPriceModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md">
        <h3 class="text-2xl font-bold mb-6">Edit Price</h3>
        <form id="editPriceForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Regular Price (৳)</label>
                <input type="number" name="regular_price" id="editRegularPrice" required step="0.01"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Offer Price (৳) - Optional</label>
                <input type="number" name="offer_price" id="editOfferPrice" step="0.01"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="flex gap-4">
                <button type="button" onclick="document.getElementById('editPriceModal').classList.add('hidden')"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-lg transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg transition">
                    Update Price
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(priceId, regularPrice, offerPrice) {
    document.getElementById('editPriceForm').action = '/admin/prices/' + priceId;
    document.getElementById('editRegularPrice').value = regularPrice;
    document.getElementById('editOfferPrice').value = offerPrice || '';
    document.getElementById('editPriceModal').classList.remove('hidden');
}
</script>
@endsection
