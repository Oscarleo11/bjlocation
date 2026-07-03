<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Ajouter une propriété aux favoris
     */
    public function store(Request $request, Property $property)
    {
        if (auth()->user()->role === 'owner') {
            abort(403);
        }

        Favorite::firstOrCreate([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
        ]);

        return back()->with('success', 'Ajouté aux favoris !');
    }

    /**
     * Retirer une propriété des favoris
     */
    public function destroy(Property $property)
    {
        if (auth()->user()->role === 'owner') {
            abort(403);
        }

        Favorite::where('user_id', Auth::id())
            ->where('property_id', $property->id)
            ->delete();

        return back()->with('success', 'Supprimé des favoris !');
    }

    /**
     * Afficher les propriétés favorites du locataire
     */
    public function index()
    {
        if (auth()->user()->role === 'owner') {
            abort(403);
        }

        $favorites = Auth::user()
            ->favorites()
            ->with('property')
            ->paginate(12);

        return view('favorites.index', compact('favorites'));
    }

    /**
     * Vérifier si une propriété est favorite
     */
    public function isFavorite(Property $property)
    {
        $isFavorite = Favorite::where('user_id', Auth::id())
            ->where('property_id', $property->id)
            ->exists();

        return response()->json(['is_favorite' => $isFavorite]);
    }
}
