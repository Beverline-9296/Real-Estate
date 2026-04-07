<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get latest orders with property details
        $latestOrders = $user->orders()
            ->with(['property'])
            ->latest()
            ->take(5)
            ->get();

        // Get favorite properties
        $favoriteProperties = $user->favorites()
            ->latest()
            ->take(3)
            ->get();

        // Get recent transactions
        $recentTransactions = $user->transactions()
            ->latest()
            ->take(5)
            ->get();

        // Get unread messages count
        $unreadMessagesCount = $user->getUnreadMessagesCount();

        // Get cart items count
        $cartItemsCount = $user->cart()->count();

        return view('dashboard', compact(
            'latestOrders',
            'favoriteProperties',
            'recentTransactions',
            'unreadMessagesCount',
            'cartItemsCount'
        ));
    }
} 