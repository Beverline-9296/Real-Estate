<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = auth()->user()->transactions()
            ->latest()
            ->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'transaction_hash' => 'required|string',
            'amount' => 'required|numeric',
        ]);

        $order = Auth::user()->orders()->findOrFail($validated['order_id']);

        if ($order->status !== 'customer_signed') {
            return back()->with('error', 'Order must be signed before payment');
        }

        Transaction::create([
            'user_id' => Auth::id(),
            'order_id' => $validated['order_id'],
            'transaction_hash' => $validated['transaction_hash'],
            'amount' => $validated['amount'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Payment transaction recorded');
    }

    public function adminIndex()
    {
        $transactions = Transaction::latest()->paginate(10);
        return view('admin.transactions', compact('transactions'));
    }
}