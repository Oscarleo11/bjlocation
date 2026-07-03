<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Country;
use App\Models\City;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    /**
     * Afficher la page d'accueil
     */
    public function welcome()
    {
        $featuredProperties = Property::available()
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('featuredProperties'));
    }

    /**
     * Afficher la liste publique de toutes les propriétés disponibles
     */
    public function index(Request $request)
    {
        $query = Property::available()->latest();

        // Filtres
        if ($request->filled('country_id')) {
            $query->byCountry($request->country_id);
        }

        if ($request->filled('city_id')) {
            $query->byCity($request->city_id);
        }

        if ($request->filled('district_id')) {
            $query->byDistrict($request->district_id);
        }

        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->byPrice($request->min_price, $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->byBedrooms($request->bedrooms);
        }

        $properties = $query->paginate(12);
        $countries = Country::all();

        return view('properties.index', compact('properties', 'countries'));
    }

    /**
     * Afficher une propriété spécifique
     */
    public function show(Property $property)
    {
        return view('properties.show', compact('property'));
    }

    /**
     * Afficher le formulaire de création (propriétaire)
     */
    public function create()
    {
        if (auth()->user()->role !== 'owner') {
            abort(403);
        }
        
        $countries = Country::with('cities.districts')->get();
        return view('properties.create', compact('countries'));
    }

    /**
     * Stocker une nouvelle propriété (propriétaire)
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'owner') {
            abort(403);
        }

        $validated = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
            'district_id' => 'required|exists:districts,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'bedrooms' => 'required|integer|min:1|max:20',
            'bathrooms' => 'required|integer|min:1|max:20',
            'price' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Gérer les images
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $images[] = $path;
            }
        }

        $validated['images'] = $images;
        $validated['user_id'] = Auth::id();

        Property::create($validated);

        return redirect()->route('owner.properties')->with('success', 'Propriété ajoutée avec succès !');
    }

    /**
     * Afficher le formulaire d'édition (propriétaire)
     */
    public function edit(Property $property)
    {
        if (auth()->user()->id !== $property->user_id) {
            abort(403);
        }
        
        $countries = Country::with('cities.districts')->get();
        return view('properties.edit', compact('property', 'countries'));
    }

    /**
     * Mettre à jour une propriété (propriétaire)
     */
    public function update(Request $request, Property $property)
    {
        if (auth()->user()->id !== $property->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
            'district_id' => 'required|exists:districts,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'bedrooms' => 'required|integer|min:1|max:20',
            'bathrooms' => 'required|integer|min:1|max:20',
            'price' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'is_available' => 'boolean',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $images = $property->images ?? [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $images[] = $path;
            }
        }

        $validated['images'] = $images;

        $property->update($validated);

        return redirect()->route('owner.properties')->with('success', 'Propriété mise à jour !');
    }

    /**
     * Supprimer une propriété (propriétaire)
     */
    public function destroy(Property $property)
    {
        if (auth()->user()->id !== $property->user_id) {
            abort(403);
        }

        $property->delete();

        return redirect()->route('owner.properties')->with('success', 'Propriété supprimée !');
    }

    /**
     * Lister les propriétés du propriétaire connecté
     */
    public function ownerProperties()
    {
        if (auth()->user()->role !== 'owner') {
            abort(403);
        }

        $properties = Property::where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        $stats = [
            'total' => Property::where('user_id', Auth::id())->count(),
            'available' => Property::where('user_id', Auth::id())->where('is_available', true)->count(),
            'unavailable' => Property::where('user_id', Auth::id())->where('is_available', false)->count(),
        ];

        return view('properties.owner-list', compact('properties', 'stats'));
    }

    /**
     * Marquer une propriété comme disponible/indisponible
     */
    public function toggleAvailability(Property $property)
    {
        if (auth()->user()->id !== $property->user_id) {
            abort(403);
        }

        $property->update(['is_available' => !$property->is_available]);

        return back()->with('success', 'Statut mis à jour !');
    }
    
    /**
     * Supprimer une image d'une propriété
     */
    public function deleteImage(Property $property, $index)
    {
        if (auth()->user()->id !== $property->user_id) {
            abort(403);
        }
        
        $images = $property->images ?? [];
        
        // Vérifier si l'index est valide
        if (!isset($images[$index])) {
            return response()->json(['error' => 'Image not found'], 404);
        }
        
        // Obtenir le chemin de l'image
        $imagePath = $images[$index];
        
        // Supprimer le fichier du stockage
        if (\Storage::disk('public')->exists($imagePath)) {
            \Storage::disk('public')->delete($imagePath);
        }
        
        // Retirer l'image du tableau
        array_splice($images, $index, 1);
        $property->images = $images;
        $property->save();
        
        return response()->json(['success' => true]);
    }
}
