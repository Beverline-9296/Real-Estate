<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the user's favorite properties.
     */
    public function index()
    {
        $favorites = Auth::user()->favorites()->with('images')->paginate(10);
        
        // Add the appropriate price field based on listing_type
        foreach ($favorites as $property) {
            $priceField = $property->listing_type . '_price';
            $property->price = $property->$priceField;
        }
        
        return view('favorites.index', [
            'properties' => $favorites
        ]);
    }

    public function favorite(Property $property)
    {
        \Log::info('Favorite method called', [
            'property_id' => $property->id,
            'user_id' => Auth::id(),
            'request_method' => request()->method(),
            'request_url' => request()->url(),
            'request_route' => request()->route()->getName()
        ]);
        
        try {
            Auth::user()->favorites()->attach($property->id);
            \Log::info('Property successfully added to favorites');
            return redirect()->back()->with('success', 'Property added to favorites.');
        } catch (\Exception $e) {
            \Log::error('Error adding property to favorites', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Failed to add property to favorites.');
        }
    }

    public function unfavorite(Property $property)
    {
        Auth::user()->favorites()->detach($property->id);
        return redirect()->back()->with('success', 'Property removed from favorites.');
    }
}
