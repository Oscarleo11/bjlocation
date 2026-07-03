@extends('layouts.app')

@section('title', 'Rechercher une maison')

@section('content')
<div class="bg-gradient-to-b from-blue-50 to-white min-h-screen">
    <div class="container mx-auto px-4 py-8">
        
        {{-- Hero Section --}}
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                Trouvez votre <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-green-500">maison idéale</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                {{ $properties->total() }} annonces disponibles au Bénin — explorez, comparez et trouvez votre chez-vous !
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            
            {{-- Sidebar Filtres --}}
            <div class="lg:col-span-1">
                <div class="sticky top-20 bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
                    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-700 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h2 class="text-base font-bold text-gray-900">Filtres</h2>
                    </div>
                    
                    <form action="{{ route('properties.index') }}" method="GET" class="space-y-4">
                        
                        {{-- Pays --}}
                        <div class="space-y-1">
                            <label class="font-semibold text-gray-700 text-sm">Pays</label>
                            <select name="country_id" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" id="country-select">
                                <option value="">Tous les pays</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Ville --}}
                        <div class="space-y-1">
                            <label class="font-semibold text-gray-700 text-sm">Ville</label>
                            <select name="city_id" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" id="city-select">
                                <option value="">Toutes les villes</option>
                            </select>
                        </div>

                        {{-- Quartier --}}
                        <div class="space-y-1">
                            <label class="font-semibold text-gray-700 text-sm">Quartier</label>
                            <select name="district_id" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" id="district-select">
                                <option value="">Tous les quartiers</option>
                            </select>
                        </div>

                        {{-- Nombre de chambres --}}
                        <div class="space-y-1">
                            <label class="font-semibold text-gray-700 text-sm">Chambres (min)</label>
                            <input type="number" name="bedrooms" min="1" max="20" 
                                   class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                                   value="{{ request('bedrooms') }}" placeholder="1">
                        </div>

                        {{-- Prix --}}
                        <div class="grid grid-cols-2 gap-2">
                            <div class="space-y-1">
                                <label class="font-semibold text-gray-700 text-xs">Prix min (F)</label>
                                <input type="number" name="min_price" 
                                       class="w-full px-2 py-2 text-sm rounded-lg border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                                       value="{{ request('min_price') }}" placeholder="0">
                            </div>
                            <div class="space-y-1">
                                <label class="font-semibold text-gray-700 text-xs">Prix max (F)</label>
                                <input type="number" name="max_price" 
                                       class="w-full px-2 py-2 text-sm rounded-lg border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                                       value="{{ request('max_price') }}" placeholder="999999">
                            </div>
                        </div>

                        {{-- Boutons --}}
                        <div class="space-y-2 pt-2">
                            <button type="submit" class="w-full py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/25">
                                <div class="flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Chercher
                                </div>
                            </button>
                            <a href="{{ route('properties.index') }}" class="w-full py-3 border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all text-center block">
                                Réinitialiser
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Listing des propriétés --}}
            <div class="lg:col-span-3">
                
                @if($properties->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($properties as $property)
                            <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 card-hover">
                                {{-- Image --}}
                                <div class="relative h-56 overflow-hidden">
                                    @if($property->images && count($property->images) > 0)
                                        <img src="{{ asset('storage/' . $property->images[0]) }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6-5.159 5.159M9 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </div>
                                    @endif
                                    @auth
                                        @if(auth()->user()->role !== 'owner')
                                            <button class="absolute top-4 right-4 w-10 h-10 bg-white/80 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg hover:bg-white transition-all favorite-btn" 
                                                    data-property-id="{{ $property->id }}"
                                                    onclick="toggleFavorite(event, {{ $property->id }})">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-gray-700">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                                </svg>
                                            </button>
                                        @endif
                                    @endauth
                                </div>

                                <div class="p-6">
                                    {{-- Titre et localisation --}}
                                    <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ $property->title }}</h3>
                                    <div class="flex items-center gap-1 text-gray-500 mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <span class="text-sm">{{ $property->district->name }}, {{ $property->city->name }}</span>
                                    </div>

                                    {{-- Caractéristiques --}}
                                    <div class="flex items-center gap-6 mb-4">
                                        <div class="flex items-center gap-2 text-gray-700">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                                </svg>
                                            </div>
                                            <span class="font-medium">{{ $property->bedrooms }} chambres</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-700">
                                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3h-15Zm0 9a.75.75 0 0 0-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H4.5Z" />
                                                </svg>
                                            </div>
                                            <span class="font-medium">{{ $property->bathrooms }} salles</span>
                                        </div>
                                    </div>

                                    {{-- Prix et CTA --}}
                                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                        <div>
                                            <span class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-700">
                                                {{ number_format($property->price, 0, ',', ' ') }} F
                                            </span>
                                        </div>
                                        <a href="{{ route('properties.show', $property->id) }}" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/25">
                                            Voir détails
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-12 flex justify-center">
                        {{ $properties->links() }}
                    </div>

                @else
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-12 text-center">
                        <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.5 5.5a7.5 7.5 0 0 0 10.5 10.5Z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Aucun résultat</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">Modifiez vos critères de recherche et réessayez, il y a sûrement la maison parfaite pour vous !</p>
                        <a href="{{ route('properties.index') }}" class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/25">
                            Réinitialiser les filtres
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Charger les villes selon le pays sélectionné
    document.getElementById('country-select').addEventListener('change', async function() {
        const countryId = this.value;
        const citySelect = document.getElementById('city-select');
        const districtSelect = document.getElementById('district-select');

        citySelect.innerHTML = '<option value="">Toutes les villes</option>';
        districtSelect.innerHTML = '<option value="">Tous les quartiers</option>';

        if (countryId) {
            const response = await fetch(`/api/countries/${countryId}/cities`);
            const cities = await response.json();
            cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city.id;
                option.textContent = city.name;
                if (new URLSearchParams(window.location.search).get('city_id') == city.id) {
                    option.selected = true;
                }
                citySelect.appendChild(option);
            });
        }
    });

    // Charger les quartiers selon la ville sélectionnée
    document.getElementById('city-select').addEventListener('change', async function() {
        const cityId = this.value;
        const districtSelect = document.getElementById('district-select');

        districtSelect.innerHTML = '<option value="">Tous les quartiers</option>';

        if (cityId) {
            const response = await fetch(`/api/cities/${cityId}/districts`);
            const districts = await response.json();
            districts.forEach(district => {
                const option = document.createElement('option');
                option.value = district.id;
                option.textContent = district.name;
                if (new URLSearchParams(window.location.search).get('district_id') == district.id) {
                    option.selected = true;
                }
                districtSelect.appendChild(option);
            });
        }
    });

    // Charger les données au chargement du page
    window.addEventListener('DOMContentLoaded', () => {
        const countrySelect = document.getElementById('country-select');
        if (countrySelect.value) {
            countrySelect.dispatchEvent(new Event('change'));
        }
    });

    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Initialize favorite button states on page load
    @auth
        @if(auth()->user()->role !== 'owner')
            const favoriteButtons = document.querySelectorAll('.favorite-btn');
            favoriteButtons.forEach(async (btn) => {
                const propertyId = btn.dataset.propertyId;
                try {
                    const response = await fetch(`/properties/${propertyId}/is-favorite`);
                    const data = await response.json();
                    updateFavoriteButton(btn, data.is_favorite);
                } catch (error) {
                    console.error('Erreur:', error);
                }
            });
        @endif
    @endauth

    function updateFavoriteButton(btn, isFavorite) {
        const svg = btn.querySelector('svg');
        if (isFavorite) {
            svg.style.fill = 'currentColor';
            svg.classList.remove('text-gray-700');
            svg.classList.add('text-red-500');
        } else {
            svg.style.fill = 'none';
            svg.classList.remove('text-red-500');
            svg.classList.add('text-gray-700');
        }
    }

    // Toggle favoris
    async function toggleFavorite(event, propertyId) {
        event.preventDefault();
        const btn = event.target.closest('button');
        
        try {
            const checkResponse = await fetch(`/properties/${propertyId}/is-favorite`);
            const data = await checkResponse.json();
            
            if (data.is_favorite) {
                // Retirer des favoris
                await fetch(`/properties/${propertyId}/favorite`, { 
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                updateFavoriteButton(btn, false);
            } else {
                // Ajouter aux favoris
                await fetch(`/properties/${propertyId}/favorite`, { 
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                updateFavoriteButton(btn, true);
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    }
</script>

@endsection
