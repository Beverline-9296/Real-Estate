<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Auth::user()->cart()->with('property')->get();
        $total = $cartItems->sum('total_amount');
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Property $property)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:booking,rental,purchase',
            'start_date' => 'required_if:order_type,booking,rental|date|after:today',
            'end_date' => 'required_if:order_type,booking|date|after:start_date',
            'lease_duration' => 'required_if:order_type,rental|integer|min:1',
        ]);

        // Calculate total amount based on type
        $total_amount = 0;
        switch ($validated['order_type']) {
            case 'booking':
                $days = now()->parse($validated['start_date'])->diffInDays(now()->parse($validated['end_date']));
                $total_amount = $property->booking_price * $days;
                break;
            case 'rental':
                $total_amount = $property->rental_price * $validated['lease_duration'];
                break;
            case 'purchase':
                $total_amount = $property->purchase_price;
                break;
        }

        $cart = Cart::create([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
            'order_type' => $validated['order_type'],
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'lease_duration' => $validated['lease_duration'] ?? null,
            'total_amount' => $total_amount,
        ]);

        return redirect()->route('cart.index')->with('success', 'Property added to cart successfully.');
    }

    public function remove(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();
        return redirect()->route('cart.index')->with('success', 'Property removed from cart.');
    }

    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully.');
    }

    public function checkout()
    {
        $cartItems = Auth::user()->cart()->with('property')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum('total_amount');
        return view('cart.checkout', compact('cartItems', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $cartItems = Auth::user()->cart()->with('property')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Create orders for each cart item
        foreach ($cartItems as $cartItem) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'property_id' => $cartItem->property_id,
                'type' => $cartItem->order_type,
                'start_date' => $cartItem->start_date,
                'end_date' => $cartItem->end_date,
                'lease_duration' => $cartItem->lease_duration,
                'status' => 'pending',
                'total_amount' => $cartItem->total_amount,
            ]);
        }

        // Clear the cart
        $cartItems->each->delete();

        return redirect()->route('orders.index')->with('success', 'Orders placed successfully. Please wait for admin approval.');
    }
} 