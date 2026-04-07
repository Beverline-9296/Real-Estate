<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;
use App\Models\PropertyImage;
use App\Services\PropertyService;
use App\Http\Requests\CreatePropertyRequest;
use App\Http\Resources\PropertyResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PropertyController extends Controller
{
    protected $propertyService;

    public function __construct(PropertyService $propertyService)
    {
        $this->propertyService = $propertyService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['type', 'listing_type', 'status']);
        $properties = $this->propertyService->getAllProperties($filters);
        
        if ($request->wantsJson()) {
            return PropertyResource::collection($properties);
        }
        
        return view('properties.index', compact('properties'));
    }

    public function adminDashboard()
    {
        $properties = Property::count();
        $revenue = Transaction::where('type', 'released')->sum('amount');
        $totalOrders = Order::count();
        $totalUsers = User::where('role', 'customer')->count();
        $allProperties = Property::latest()->paginate(6);
        $customers = User::where('role', '!=', 'admin')->withCount('orders')->latest()->paginate(6);
        $recentOrders = Order::with(['property', 'user'])->latest()->take(5)->get();
        $recentTransactions = Transaction::with(['order.property', 'order.user'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'properties', 'revenue', 'totalOrders', 'totalUsers',
            'allProperties', 'customers', 'recentOrders', 'recentTransactions'
        ));
    }

    public function adminIndex(Request $request)
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return redirect()->route('properties.index')
                ->with('error', 'You do not have permission to access this page.');
        }

        $currentPage = $request->get('page', 1);
        $cacheKey = 'admin_properties_page_' . $currentPage;

        // Cache the properties query for 5 minutes
        $properties = Cache::remember($cacheKey, 300, function () use ($currentPage) {
            return Property::with(['images' => function($query) {
                    $query->select('id', 'property_id', 'image_path')
                          ->where('is_primary', true);
                }, 'user:id,name'])
                ->select('id', 'title', 'location', 'price', 'status', 'image', 'user_id')
                ->latest()
                ->paginate(3);
        });

        // Get the next property ID without loading the full model
        $nextPropertyId = Property::where('id', '>', $properties->last()->id)
            ->orderBy('id')
            ->value('id');

        $nextProperty = $nextPropertyId ? true : false;

        return view('admin.properties.index', compact('properties', 'nextProperty', 'currentPage'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(CreatePropertyRequest $request)
    {
        \Log::info('Property creation started');
        \Log::info('Files:', ['has_primary' => $request->hasFile('primary_image'), 'files' => $request->allFiles()]);
        
        $data = $request->validated();
        
        // Set the authenticated user's ID
        $data['user_id'] = auth()->id();

        // Create property
        $property = Property::create($data);
        \Log::info('Property created:', ['id' => $property->id]);

        // Handle primary image
        if ($request->hasFile('primary_image')) {
            $path = $request->file('primary_image')->store('properties', 'public');
            \Log::info('Primary image stored:', ['path' => $path]);
            
            $image = $property->images()->create([
                'image_path' => $path,
                'is_primary' => true
            ]);
            \Log::info('Primary image record created:', ['image_id' => $image->id]);
        }

        // Handle secondary images
        if ($request->hasFile('secondary_images')) {
            foreach ($request->file('secondary_images') as $image) {
                $path = $image->store('properties', 'public');
                \Log::info('Secondary image stored:', ['path' => $path]);
                
                $image = $property->images()->create([
                    'image_path' => $path,
                    'is_primary' => false
                ]);
                \Log::info('Secondary image record created:', ['image_id' => $image->id]);
            }
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property created successfully.');
    }

    public function edit(Property $property)
    {
        return view('admin.properties.edit', compact('property'));
    }

    public function update(CreatePropertyRequest $request, Property $property)
    {
        $data = $request->validated();
        
        // Remove image fields from data array since we handle them separately
        unset($data['primary_image']);
        unset($data['secondary_images']);
        unset($data['delete_images']);

        // Handle primary image if provided
        if ($request->hasFile('primary_image')) {
            // Delete old primary image
            $oldPrimaryImage = $property->primaryImage;
            if ($oldPrimaryImage) {
                Storage::disk('public')->delete($oldPrimaryImage->image_path);
                $oldPrimaryImage->delete();
            }

            // Store new primary image
            $path = $request->file('primary_image')->store('properties', 'public');
            $property->images()->create([
                'image_path' => $path,
                'is_primary' => true
            ]);
        }

        // Update property
        $property->update($data);

        // Handle secondary images
        if ($request->hasFile('secondary_images')) {
            foreach ($request->file('secondary_images') as $image) {
                $path = $image->store('properties', 'public');
                $property->images()->create([
                    'image_path' => $path,
                    'is_primary' => false
                ]);
            }
        }

        // Handle image deletions
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = $property->images()->find($imageId);
                if ($image) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                }
            }
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        try {
            $this->propertyService->delete($property);
            
            if (request()->wantsJson()) {
                return response()->json(['message' => 'Property deleted successfully.']);
            }
            
            return redirect()->route('admin.properties.index')
                ->with('success', 'Property deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Property deletion failed: ' . $e->getMessage());
            
            if (request()->wantsJson()) {
                return response()->json(['error' => 'Failed to delete property.'], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Failed to delete property. Please try again.');
        }
    }

    public function show(Property $property, Request $request)
    {
        // Eager load the images relationship
        $property->load(['images' => function($query) {
            $query->whereNull('deleted_at');
        }]);

        if ($request->wantsJson()) {
            return new PropertyResource($property);
        }

        // Get property statistics
        $propertyStats = [
            'total_views' => $property->views()->count() ?? 0,
            'favorite_count' => $property->favoritedBy()->count() ?? 0
        ];

        // Track view if not already viewed in this session
        if (!session()->has('viewed_property_' . $property->id)) {
            $property->views()->create([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            session()->put('viewed_property_' . $property->id, true);
        }

        // Get related properties (same type, excluding current)
        $relatedProperties = Property::where('id', '!=', $property->id)
            ->where('type', $property->type)
            ->with(['primaryImage'])
            ->take(3)
            ->get();

        return view('properties.show', compact('property', 'relatedProperties', 'propertyStats'));
    }

    public function customersIndex()
    {
        $customers = User::where('role', '!=', 'admin')
            ->withCount('orders')
            ->latest()
            ->paginate(10);
        return view('admin.customers.index', compact('customers'));
    }

    public function customerShow(User $customer)
    {
        $customer->load('orders.property');
        return view('admin.customers.show', compact('customer'));
    }

    public function createOrder(Property $property, Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Please log in to submit a property inquiry.');
        }

        if ($property->status !== 'available') {
            return redirect()->route('admin.properties.show', $property)
                ->with('error', 'This property is not available for ordering.');
        }

        $type = $request->query('type', $property->listing_type);

        if ($type === 'purchase') {
            return view('orders.create_purchase', compact('property'));
        }

        switch ($type) {
            case 'booking':
                return view('orders.create_booking', compact('property'));
            case 'rental':
                return view('orders.create_rental', compact('property'));
            default:
                return redirect()->route('admin.properties.show', $property)
                    ->with('error', 'Invalid order type.');
        }
    }

    public function storeOrder(Request $request, Property $property)
    {
        $validated = $request->validate([
            'type' => 'required|in:booking,rental,purchase',
            'start_date' => 'required_if:type,booking|date|after:today',
            'end_date' => 'required_if:type,booking|date|after:start_date',
            'lease_duration' => 'required_if:type,rental|integer|min:1',
            'wallet_address' => 'required_if:type,purchase|string|max:255',
        ]);

        if ($property->status !== 'available') {
            return redirect()->route('admin.properties.show', $property)
                ->with('error', 'This property is no longer available.');
        }

        $total_amount = match ($validated['type']) {
            'booking' => $this->calculateBookingPrice($property, $validated['start_date'], $validated['end_date']),
            'rental' => ($property->rental_price ?? 0) * ($validated['lease_duration'] ?? 1),
            'purchase' => $property->purchase_price ?? 0,
        };

        if ($total_amount === 0) {
            return back()->with('error', 'Price not set for this ' . $validated['type'] . ' type.');
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'property_id' => $property->id,
            'order_type' => $validated['type'],
            'start_date' => $validated['type'] === 'booking' ? $validated['start_date'] : null,
            'end_date' => $validated['type'] === 'booking' ? $validated['end_date'] : null,
            'lease_duration' => $validated['type'] === 'rental' ? $validated['lease_duration'] : null,
            'total_amount' => $total_amount,
            'status' => auth()->user()->isAdmin() ? 'approved' : 'pending',
            'wallet_address' => $validated['type'] === 'purchase' ? $validated['wallet_address'] : null,
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order created successfully. ' . (auth()->user()->isAdmin() ? 'Order approved automatically.' : 'Awaiting admin approval.'));
    }

    private function calculateBookingPrice(Property $property, $start_date, $end_date)
    {
        $days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
        return ($property->booking_price ?? 0) * $days;
    }

    public function search(Request $request)
    {
        $filters = $request->only(['search', 'type', 'listing_type', 'price_min', 'price_max', 'bedrooms', 'bathrooms']);
        $properties = $this->propertyService->getAllProperties($filters);
        
        if ($request->ajax()) {
            return view('partials.property-grid', compact('properties'))->render();
        }
        
        return view('welcome', compact('properties'));
    }

    public function dashboard(Request $request)
    {
        $filters = $request->only(['listing_type', 'type', 'status']);
        if (auth()->check()) {
            $filters['user_id'] = auth()->id();
        }
        
        $properties = $this->propertyService->getAllProperties($filters);
        return view('properties.dashboard', compact('properties'));
    }

    public function prodashboard(Request $request)
    {
        $query = Property::with(['images', 'favoritedBy' => function($q) {
            $q->where('user_id', auth()->id());
        }]);

        // Get the type from the request
        $type = $request->get('type');

        // Apply filters based on type
        if ($type) {
            switch ($type) {
                case 'rental':
                    $query->where('listing_type', 'rental');
                    break;
                case 'purchase':
                    $query->where('listing_type', 'purchase');
                    break;
                case 'short-term':
                    $query->where('listing_type', 'booking');
                    break;
            }
        }

        // Only show available properties
        $query->where('status', 'available');

        // Get the properties with pagination
        $properties = $query->latest()->paginate(9);

        return view('properties.prodashboard', compact('properties', 'type'));
    }

    public function deleteImage(Request $request, PropertyImage $image)
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'You do not have permission to delete property images.'
            ], 403);
        }

        try {
            $this->propertyService->deleteImage($image, auth()->id());
            return response()->json([
                'message' => 'Image deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete image'
            ], 500);
        }
    }

    public function favorite(Property $property)
    {
        if (auth()->user()->is_admin) {
            return redirect()->back()->with('error', 'Admins cannot favorite properties.');
        }

        $user = auth()->user();
        $isFavorited = $user->favorites()->where('properties.id', $property->id)->exists();

        if ($isFavorited) {
            $user->favorites()->detach($property->id);
            $message = 'Property removed from favorites.';
        } else {
            $user->favorites()->attach($property->id);
            $message = 'Property added to favorites.';
        }

        if (request()->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }
}