<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyInquiryController extends Controller
{
    public function store(Request $request, Property $property)
    {
        $validated = $request->validate([
            'message' => 'required|string|min:10',
        ]);

        $inquiry = PropertyInquiry::create([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
            'message' => $validated['message'],
            'status' => 'pending'
        ]);

        return redirect()->route('properties.show', $property)
            ->with('success', 'Your inquiry has been submitted successfully. We will review it and get back to you soon.');
    }

    public function adminIndex()
    {
        $inquiries = PropertyInquiry::with(['user', 'property'])
            ->latest()
            ->paginate(10);
        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function approve(PropertyInquiry $inquiry)
    {
        if ($inquiry->property->status !== 'available') {
            return back()->with('error', 'This property is no longer available.');
        }

        $inquiry->update([
            'status' => 'approved',
            'admin_response' => 'Your inquiry has been approved. You can now proceed with the purchase.'
        ]);

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Inquiry approved successfully.');
    }

    public function reject(Request $request, PropertyInquiry $inquiry)
    {
        $validated = $request->validate([
            'admin_response' => 'required|string|min:10'
        ]);

        $inquiry->update([
            'status' => 'rejected',
            'admin_response' => $validated['admin_response']
        ]);

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Inquiry rejected successfully.');
    }

    public function index()
    {
        $inquiries = PropertyInquiry::with(['property'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('inquiries.index', compact('inquiries'));
    }
} 