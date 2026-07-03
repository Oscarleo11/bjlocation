<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique
Route::get('/', [PropertyController::class, 'welcome'])->name('welcome');

// Listing public des propriétés
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');

// Routes protégées par authentification
Route::middleware(['auth', 'verified'])->group(function () {

    // Page d'accueil APRÈS connexion
    Route::get('/home', function () {
        if (auth()->user()->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

        return redirect()->route('tenant.dashboard');
    })->name('home');

    // Route dashboard qui redirige selon le rôle
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

        return redirect()->route('tenant.dashboard');
    })->name('dashboard');

    // Dashboards spécifiques
    Route::get('/owner/dashboard', [DashboardController::class, 'ownerDashboard'])->name('owner.dashboard');
    Route::get('/tenant/dashboard', [DashboardController::class, 'tenantDashboard'])->name('tenant.dashboard');

    // Profile routes (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes Propriété (Propriétaire)
    Route::resource('properties', PropertyController::class)->only('create', 'store', 'edit', 'update', 'destroy');
    Route::get('/owner/properties', [PropertyController::class, 'ownerProperties'])->name('owner.properties');
    Route::patch('/properties/{property}/toggle-availability', [PropertyController::class, 'toggleAvailability'])->name('properties.toggle-availability');
    Route::delete('/properties/{property}/images/{index}', [PropertyController::class, 'deleteImage'])->name('properties.delete-image');

    // Routes Favoris (Locataire)
    Route::post('/properties/{property}/favorite', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/properties/{property}/favorite', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::get('/properties/{property}/is-favorite', [FavoriteController::class, 'isFavorite'])->name('favorites.is-favorite');

    // Routes dynamiques pour les dropdowns (pay -> villes -> quartiers)
    Route::get('/api/countries/{country}/cities', [LocationController::class, 'getCities'])->name('api.countries.cities');
    Route::get('/api/cities/{city}/districts', [LocationController::class, 'getDistricts'])->name('api.cities.districts');
});

// Afficher une propriété spécifique (doit être APRÈS les autres routes properties)
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');

require __DIR__.'/auth.php';
