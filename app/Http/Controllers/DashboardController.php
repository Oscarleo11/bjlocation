<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Favorite;

class DashboardController extends Controller
{
    public function ownerDashboard()
    {
        $user = auth()->user();
        
        $properties_count = $user->properties()->count();
        $available_count = $user->properties()->where('is_available', true)->count();
        $unavailable_count = $user->properties()->where('is_available', false)->count();
        $views_count = 0; // TODO: Implement view tracking
        
        return view('owner.dashboard', compact(
            'properties_count',
            'available_count', 
            'unavailable_count',
            'views_count'
        ));
    }
    
    public function tenantDashboard()
    {
        $user = auth()->user();
        
        $favorites_count = $user->favorites()->count();
        $contacts_revealed = 0; // TODO: Implement contact tracking
        $recent_searches = 0; // TODO: Implement search history
        
        return view('tenant.dashboard', compact(
            'favorites_count',
            'contacts_revealed',
            'recent_searches'
        ));
    }
}
