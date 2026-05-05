<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Price;
use App\Models\Supermarket;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Public dashboard — accessible by guests AND logged-in users.
     * Guests can browse products & prices, but reserving requires login.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user && ($user->role === 'super_admin' || $user->role === 'shop_admin')) {
            return redirect()->route('admin.dashboard');
        }

        $query = Product::with(['prices.supermarket']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->get();
        $supermarkets = Supermarket::all();
        $categories = Product::distinct()->pluck('category');
        $reservationCount = $user ? Reservation::where('user_id', $user->id)->count() : 0;

        return view('dashboard', compact('products', 'supermarkets', 'categories', 'reservationCount'));
    }

    public function makeReservation(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to make a reservation.');
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supermarket_id' => 'required|exists:supermarkets,id'
        ]);

        $price = Price::where('product_id', $validated['product_id'])
                      ->where('supermarket_id', $validated['supermarket_id'])
                      ->first();

        if (!$price) {
            return back()->with('error', 'Price not found for this product.');
        }

        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'product_id' => $validated['product_id'],
            'supermarket_id' => $validated['supermarket_id'],
            'code' => 'RES-' . strtoupper(Str::random(8)),
            'price' => $price->offer_price ?? $price->regular_price,
            'status' => 'active'
        ]);

        return redirect()->route('reservations')->with('success', 'Reservation created successfully! Code: ' . $reservation->code);
    }

    public function myReservations()
    {
        $reservations = Reservation::with(['product', 'supermarket'])
                                   ->where('user_id', Auth::id())
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        return view('reservations', compact('reservations'));
    }

    public function cancelReservation($id)
    {
        $reservation = Reservation::where('id', $id)
                                  ->where('user_id', Auth::id())
                                  ->firstOrFail();

        $reservation->update([
            'status' => 'cancelled',
            'cancelled_by' => 'user',
            'cancellation_reason' => 'Cancelled by customer',
        ]);

        return back()->with('success', 'Reservation cancelled successfully.');
    }
}
