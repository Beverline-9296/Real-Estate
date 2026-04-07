<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    // List all customers (for admin.customers.index)
    public function index()
    {
        // Get all users who are not admins, including the count of their orders
        $customers = User::where('role', '!=', 'admin')
                         ->withCount('orders')
                         ->latest()
                         ->paginate(10);

        return view('admin.users.index', compact('customers'));
    }

    // Show customer details (for admin.customers.show)
    public function show(User $user)
    {
        // Load orders along with property details for the customer
        $user->load('orders.property'); // This will load orders with associated properties

        return view('admin.customers.show', compact('user'));
    }

    // Block a customer (for admin.customers.block)
    public function block(Request $request, User $user)
    {
        // Prevent blocking an admin
        if ($user->is_admin) {
            abort(403); // Block if user is an admin
        }

        $user->update(['is_blocked' => true]);
        return redirect()->route('admin.dashboard')->with('success', 'Customer blocked successfully.');
    }

    // Unblock a customer (for admin.customers.unblock)
    public function unblock(Request $request, User $user)
    {
        // Prevent unblocking an admin
        if ($user->is_admin) {
            abort(403); // Block if user is an admin
        }

        $user->update(['is_blocked' => false]);
        return redirect()->route('admin.dashboard')->with('success', 'Customer unblocked successfully.');
    }

    // Delete a customer (for admin.customers.destroy)
    public function destroy(User $user)
    {
        // Prevent deleting an admin
        if ($user->is_admin) {
            abort(403); // Block if user is an admin
        }

        $user->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Customer deleted successfully.');
    }

    // Edit user details (for admin.users.edit)
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Update user details (for admin.users.update)
    public function update(Request $request, User $user)
    {
        // Handle block/unblock actions
        if ($request->has('action')) {
            if ($request->action === 'block') {
                $user->update(['is_blocked' => true]);
                return redirect()->route('admin.users.index')->with('success', 'User blocked successfully.');
            } elseif ($request->action === 'unblock') {
                $user->update(['is_blocked' => false]);
                return redirect()->route('admin.users.index')->with('success', 'User unblocked successfully.');
            }
        }

        // Handle profile update
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'role' => 'required|in:admin,customer',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }
}
