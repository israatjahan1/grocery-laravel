<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Price;
use App\Models\Supermarket;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Returns the supermarket_id this admin is allowed to operate on,
     * or null if super_admin (no scoping).
     */
    private function scopedShopId(): ?int
    {
        $user = Auth::user();
        return $user->role === 'shop_admin' ? (int) $user->shop_id : null;
    }

    public function dashboard()
    {
        $user = Auth::user();
        $shopId = $this->scopedShopId();

        if ($shopId !== null) {
            // Shop admin sees only their own shop
            $stats = [
                'products' => Product::whereHas('prices', fn($q) => $q->where('supermarket_id', $shopId))->count(),
                'supermarkets' => 1,
                'reservations' => Reservation::where('supermarket_id', $shopId)->count(),
                'users' => Reservation::where('supermarket_id', $shopId)->distinct('user_id')->count('user_id'),
            ];
            $supermarkets = Supermarket::where('id', $shopId)->withCount(['prices' => fn($q) => $q->where('supermarket_id', $shopId)])->get();
            $products = Product::with(['prices' => fn($q) => $q->where('supermarket_id', $shopId)->with('supermarket')])
                ->whereHas('prices', fn($q) => $q->where('supermarket_id', $shopId))
                ->get();
            $reservations = Reservation::with(['user', 'product', 'supermarket'])
                ->where('supermarket_id', $shopId)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            // Super admin sees everything
            $stats = [
                'products' => Product::count(),
                'supermarkets' => Supermarket::count(),
                'reservations' => Reservation::count(),
                'users' => User::where('role', 'user')->count(),
            ];
            $supermarkets = Supermarket::withCount('prices')->get();
            $products = Product::with(['prices.supermarket'])->get();
            $reservations = Reservation::with(['user', 'product', 'supermarket'])->orderBy('created_at', 'desc')->get();
        }

        return view('admin.dashboard', compact('stats', 'supermarkets', 'products', 'reservations'));
    }

    // ==================== SUPERMARKETS (Super Admin only) ====================

    public function createSupermarket(Request $request)
    {
        $this->abortIfShopAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|string',
            'color' => 'nullable|string|max:20'
        ]);
        Supermarket::create($validated);
        return redirect()->route('admin.dashboard', ['tab' => 'supermarkets'])->with('success', 'Supermarket created successfully!');
    }

    public function updateSupermarket(Request $request, $id)
    {
        $this->ensureCanAccessShop($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|string',
            'color' => 'nullable|string|max:20'
        ]);
        $supermarket = Supermarket::findOrFail($id);
        $supermarket->update($validated);
        return redirect()->route('admin.dashboard', ['tab' => 'supermarkets'])->with('success', 'Supermarket updated successfully!');
    }

    public function deleteSupermarket($id)
    {
        $this->abortIfShopAdmin();
        $supermarket = Supermarket::findOrFail($id);
        $supermarket->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'supermarkets'])->with('success', 'Supermarket deleted successfully!');
    }

    // ==================== PRODUCTS ====================

    public function createProduct(Request $request)
    {
        $this->abortIfShopAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'image' => 'nullable|string'
        ]);

        $product = Product::create($validated);

        $supermarkets = Supermarket::all();
        foreach ($supermarkets as $supermarket) {
            Price::create([
                'product_id' => $product->id,
                'supermarket_id' => $supermarket->id,
                'regular_price' => rand(50, 300),
                'offer_price' => null
            ]);
        }

        return redirect()->route('admin.dashboard', ['tab' => 'products'])->with('success', 'Product created successfully!');
    }

    public function updateProduct(Request $request, $id)
    {
        $this->abortIfShopAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'image' => 'nullable|string'
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);
        return redirect()->route('admin.dashboard', ['tab' => 'products'])->with('success', 'Product updated successfully!');
    }

    public function deleteProduct($id)
    {
        $this->abortIfShopAdmin();
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'products'])->with('success', 'Product deleted successfully!');
    }

    // ==================== PRICES ====================

    public function updatePrice(Request $request, $id)
    {
        $price = Price::findOrFail($id);
        $this->ensureCanAccessShop($price->supermarket_id);

        $validated = $request->validate([
            'regular_price' => 'required|numeric|min:0',
            'offer_price' => 'nullable|numeric|min:0'
        ]);

        $price->update($validated);
        return redirect()->route('admin.dashboard', ['tab' => 'prices'])->with('success', 'Price updated successfully!');
    }

    // ==================== RESERVATIONS ====================

    public function markDelivered($id)
    {
        $reservation = Reservation::findOrFail($id);
        $this->ensureCanAccessShop($reservation->supermarket_id);
        $reservation->update(['status' => 'delivered']);
        return redirect()->route('admin.dashboard', ['tab' => 'reservations'])->with('success', 'Reservation marked as delivered!');
    }

    public function cancelReservation(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $this->ensureCanAccessShop($reservation->supermarket_id);

        $allowedReasons = ['Out of stock', 'Product problem', 'Price Problem', 'Others issues'];
        $validated = $request->validate([
            'cancellation_reason' => 'required|string|in:' . implode(',', $allowedReasons),
        ]);

        $reservation->update([
            'status' => 'cancelled',
            'cancellation_reason' => $validated['cancellation_reason'],
            'cancelled_by' => Auth::user()->role,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'reservations'])->with('success', 'Reservation cancelled with reason: ' . $validated['cancellation_reason']);
    }

    public function deleteReservation($id)
    {
        $reservation = Reservation::findOrFail($id);
        $this->ensureCanAccessShop($reservation->supermarket_id);
        $reservation->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'reservations'])->with('success', 'Reservation deleted successfully!');
    }

    // ==================== HELPERS ====================

    private function abortIfShopAdmin(): void
    {
        if (Auth::user()->role === 'shop_admin') {
            abort(403, 'Shop admins cannot perform this action.');
        }
    }

    private function ensureCanAccessShop($supermarketId): void
    {
        $user = Auth::user();
        if ($user->role === 'shop_admin' && (int) $user->shop_id !== (int) $supermarketId) {
            abort(403, 'You can only manage data for your own shop.');
        }
    }
}
