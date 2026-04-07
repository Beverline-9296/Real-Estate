<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $latestOrders = $user->orders()->latest()->take(5)->get();
        $favoriteProperties = $user->favorites()->get();

        return view('dashboard', compact('latestOrders', 'favoriteProperties'));
    }

    public function orders()
    {
        $orders = auth()->user()->orders()
            ->with('property')
            ->latest()
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function adminOrders()
    {
        $orders = Order::with(['user', 'property'])->latest()->paginate(10);
        return view('admin.orders', compact('orders'));
    }

    public function adminIndex()
    {
        $orders = Order::with(['user', 'property'])
            ->latest()
            ->paginate(10);
            
        return view('admin.orders.index', compact('orders'));
    }

    public function store(Request $request, Property $property)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:booking,rental,purchase',
            'start_date' => 'required_if:order_type,booking|date|after:today',
            'end_date' => 'required_if:order_type,booking|date|after:start_date',
            'lease_duration' => 'required_if:order_type,rental|integer|min:1',
            'wallet_address' => 'required_if:order_type,purchase|string',
        ]);

        DB::transaction(function () use ($property, $validated) {
            $total_amount = match ($validated['order_type']) {
                'booking' => $this->calculateBookingPrice($property, $validated['start_date'], $validated['end_date']),
                'rental' => ($property->rental_price ?? 0) * ($validated['lease_duration'] ?? 1),
                'purchase' => $property->purchase_price ?? 0,
            };

            if ($total_amount === 0) {
                throw new \Exception('Price not set for this ' . $validated['order_type'] . ' type.');
            }

            Order::create([
                'user_id' => Auth::id(),
                'property_id' => $property->id,
                'order_type' => $validated['order_type'],
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'lease_duration' => $validated['lease_duration'] ?? null,
                'status' => 'pending',
                'total_amount' => $total_amount,
                'wallet_address' => $validated['wallet_address'] ?? null,
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Order created successfully');
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'canceled']);
        });

        return back()->with('success', 'Order canceled successfully.');
    }

    public function sign(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->order_type !== 'purchase' || !$order->document || $order->status !== 'approved') {
            return back()->with('error', 'Cannot sign this order yet.');
        }

        $order->update(['customer_signed' => true]);
        return redirect()->route('orders.index')->with('success', 'Agreement signed successfully. Proceed with payment.');
    }

    public function pay(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'approved') {
            return back()->with('error', 'This order is not ready for payment.');
        }

        // Validate transaction hash from MetaMask
        $request->validate([
            'transaction_hash' => 'required|string'
        ]);

        try {
            DB::transaction(function () use ($order, $request) {
                // Create a transaction record
                $order->transactions()->create([
                    'user_id' => auth()->id(),
                    'amount' => $order->total_amount,
                    'type' => 'payment',
                    'blockchain_tx' => $request->transaction_hash
                ]);

                // Update order status
                $order->update(['status' => 'paid']);
            });

            return redirect()->route('orders.index')->with('success', 'Payment successful! Your transaction is being processed on the blockchain.');
        } catch (\Exception $e) {
            \Log::error('Payment error: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while processing your payment. Please try again.');
        }
    }

    public function uploadDocument(Request $request, Order $order)
    {
        if ($order->order_type !== 'purchase' || $order->status !== 'approved') {
            return back()->with('error', 'Cannot upload document at this stage.');
        }

        $request->validate(['document' => 'required|file|mimes:pdf|max:10240']); // 10MB
        $path = $request->file('document')->store('documents', 'public');
        $order->update(['document' => $path]);

        return redirect()->route('admin.orders.index')->with('success', 'Document uploaded. Awaiting customer signature.');
    }

    public function adminSign(Request $request, Order $order)
    {
        if ($order->status !== 'paid' || ($order->order_type === 'purchase' && !$order->customer_signed)) {
            return back()->with('error', 'Cannot sign until payment and customer signature are complete.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['admin_signed' => true, 'status' => 'completed']);
            if ($order->order_type === 'purchase') {
                $order->property->update(['status' => 'sold']);
            } elseif ($order->order_type === 'booking') {
                $order->property->update(['status' => 'booked']);
            } elseif ($order->order_type === 'rental') {
                $order->property->update(['status' => 'rented']);
            }
        });

        return redirect()->route('admin.orders.index')->with('success', 'Agreement signed. Order completed.');
    }

    public function approve(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order cannot be approved.');
        }

        $order->update(['status' => 'approved']);
        $message = $order->order_type === 'purchase' ? 'Order approved. Upload documents.' : 'Order approved. Awaiting payment.';
        return redirect()->route('admin.orders.index')->with('success', $message);
    }

    public function reject(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order cannot be rejected.');
        }

        $order->update(['status' => 'rejected']);
        return redirect()->route('admin.orders.index')->with('success', 'Order rejected.');
    }

    private function calculateBookingPrice(Property $property, $start_date, $end_date)
    {
        $days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
        return ($property->booking_price ?? 0) * $days;
    }
}