<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get active orders (pending, processing, etc.)
        $activeOrders = Order::whereIn('status', ['pending', 'processing', 'confirmed'])
            ->with(['user', 'property'])
            ->latest()
            ->get();

        // Get unread messages count for the admin
        $unreadMessages = Message::where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->count();

        // Get total properties for stats
        $totalProperties = Property::count();

        // Get total users count (excluding admins)
        $totalUsers = User::where('role', 'customer')->count();

        // Get all properties with pagination
        $allProperties = Property::latest()->paginate(9);

        // Get recent customers with pagination
        $customers = User::where('role', 'customer')
            ->latest()
            ->paginate(6);

        // Get recent orders
        $recentOrders = Order::with(['user', 'property'])
            ->latest()
            ->take(5)
            ->get();

        // Get recent transactions
        $recentTransactions = Transaction::with(['order.user', 'order.property'])
            ->latest()
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'activeOrders',
            'unreadMessages',
            'totalProperties',
            'totalUsers',
            'allProperties',
            'customers',
            'recentOrders',
            'recentTransactions'
        ));
    }
}
