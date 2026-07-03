@extends('layouts.app')

@section('title', isset($property) ? 'Modifier la maison' : 'Ajouter une maison')

@section('content')
<div class="bg-gradient-to-b from-blue-50 to-white min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        
        <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8">
                {{ isset($property) ? '✏️ Modifier la maison' : '🏠 Ajouter une nouvelle maison' }}
            </h1>

            <form action="{{ isset($property) ? route('properties.update', $property->id) : route('properties.store') }}"
                  method="POST" 
                  enctype="multipart/form-data" 
                  class="space-y-6">
                @csrf
                @if(isset($property))
                    @method('PATCH')
                @endif
                
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-4">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Titre --}}
                <div class="space-y-2">
                    <label class="text-lg font-semibold text-gray-700">Titre de l'annonce <span class="text-red-500">*</span></label>
                    <input type="text" name="title" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                           value="{{ $property->title ?? old('title') }}"
                           placeholder="Ex: Maison moderne avec parking"
                           required>
                    @error('title')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="space-y-2">
                    <label class="text-lg font-semibold text-gray-700">Description détaillée <span class="text-red-500">*</span></label>
                    <textarea name="description" 
                              class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all h-32"
                              placeholder="Décrivez votre maison en détail..."
                              required>{{ $property->description ?? old('description') }}</textarea>
                    @error('description')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Localisation --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label class="text-lg font-semibold text-gray-700">Pays <span class="text-red-500">*</span></label>
                        <select name="country_id" 
                                class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                                id="country-select"
                                required>
                            <option value="">Sélectionner un pays</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" 
                                        {{ ($property->country_id ?? old('country_id')) == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country_id')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-lg font-semibold text-gray-700">Ville <span class="text-red-500">*</span></label>
                        <select name="city_id" 
                                class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                                id="city-select"
                                required>
                            <option value="">Sélectionner une ville</option>
                            @if(isset($property))
                                @foreach($countries->find($property->country_id)?->cities ?? [] as $city)
                                    <option value="{{ $city->id }}" 
                                            {{ $property->city_id == $city->id ? 'selected' : '' }}>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('city_id')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-lg font-semibold text-gray-700">Quartier <span class="text-red-500">*</span></label>
                        <select name="district_id" 
                                class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                                id="district-select"
                                required>
                            <option value="">Sélectionner un quartier</option>
                            @if(isset($property))
                                @foreach($countries->find($property->country_id)?->cities->find($property->city_id)?->districts ?? [] as $district)
                                    <option value="{{ $district->id }}" 
                                            {{ $property->district_id == $district->id ? 'selected' : '' }}>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('district_id')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Adresse --}}
                <div class="space-y-2">
                    <label class="text-lg font-semibold text-gray-700">Adresse précise <span class="text-red-500">*</span></label>
                    <input type="text" name="address" 
                           class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                           value="{{ $property->address ?? old('address') }}"
                           placeholder="Ex: 123 Rue Principale, Cocody"
                           required>
                    @error('address')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Caractéristiques --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label class="text-lg font-semibold text-gray-700">Chambres <span class="text-red-500">*</span></label>
                        <input type="number" name="bedrooms" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                               value="{{ $property->bedrooms ?? old('bedrooms', 1) }}"
                               min="1" max="20" required>
                        @error('bedrooms')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-lg font-semibold text-gray-700">Salles de bain <span class="text-red-500">*</span></label>
                        <input type="number" name="bathrooms" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                               value="{{ $property->bathrooms ?? old('bathrooms', 1) }}"
                               min="1" max="20" required>
                        @error('bathrooms')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-lg font-semibold text-gray-700">Prix mensuel (F) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                               value="{{ $property->price ?? old('price') }}"
                               step="0.01" min="0" required>
                        @error('price')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Localisation géographique (optionnel) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-lg font-semibold text-gray-700">Latitude (optionnel)</label>
                        <input type="number" name="latitude" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                               value="{{ $property->latitude ?? old('latitude') }}"
                               step="0.00000001" 
                               placeholder="Ex: 6.4969">
                    </div>

                    <div class="space-y-2">
                        <label class="text-lg font-semibold text-gray-700">Longitude (optionnel)</label>
                        <input type="number" name="longitude" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                               value="{{ $property->longitude ?? old('longitude') }}"
                               step="0.00000001"
                               placeholder="Ex: 2.6289">
                    </div>
                </div>

                {{-- Images existantes (édition) --}}
                @if(isset($property) && $property->images && count($property->images) > 0)
                    <div class="space-y-4">
                        <label class="text-lg font-semibold text-gray-700">Photos existantes</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            @foreach($property->images as $index => $image)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $image) }}" 
                                         class="h-32 w-full object-cover rounded-2xl shadow-md">
                                    <button type="button" 
                                            onclick="deleteImage({{ $property->id }}, {{ $index }})"
                                            class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all hover:bg-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                {{-- Images --}}
                <div class="space-y-2">
                    <label class="text-lg font-semibold text-gray-700">{{ isset($property) ? 'Ajouter des photos supplémentaires (max 10 total)' : 'Photos de la maison (max 10)' }}</label>
                    <input type="file" name="images[]" 
                           id="image-upload"
                           class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50"
                           accept="image/*"
                           multiple>
                    <p class="text-sm text-gray-500">Max 2MB par image, formats: JPEG, PNG, GIF</p>
                    
                    <!-- Preview images -->
                    <div id="image-preview-container" class="grid grid-cols-4 gap-3 mt-3"></div>
                    
                    @error('images.*')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Status disponibilité (édition seulement) --}}
                @if(isset($property))
                    <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-2xl">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_available" 
                                   class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   value="1"
                                   {{ $property->is_available ? 'checked' : '' }}>
                            <span class="text-lg font-semibold text-gray-700">Disponible</span>
                        </label>
                    </div>
                @endif

                {{-- Boutons --}}
                <div class="flex flex-col md:flex-row gap-4 pt-6">
                    <button type="submit" class="flex-1 flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-lg font-semibold rounded-2xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/25">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        {{ isset($property) ? 'Mettre à jour' : 'Ajouter la maison' }}
                    </button>
                    <a href="{{ isset($property) ? route('properties.show', $property->id) : route('properties.index') }}" class="flex-1 flex items-center justify-center px-8 py-4 border-2 border-gray-200 text-gray-700 text-lg font-semibold rounded-2xl hover:bg-gray-50 transition-all">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('country-select').addEventListener('change', async function() {
        const countryId = this.value;
        const citySelect = document.getElementById('city-select');
        const districtSelect = document.getElementById('district-select');

        citySelect.innerHTML = '<option value="">Sélectionner une ville</option>';
        districtSelect.innerHTML = '<option value="">Sélectionner un quartier</option>';

        if (countryId) {
            const response = await fetch(`/api/countries/${countryId}/cities`);
            const cities = await response.json();
            cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city.id;
                option.textContent = city.name;
                citySelect.appendChild(option);
            });
        }
    });

    document.getElementById('city-select').addEventListener('change', async function() {
        const cityId = this.value;
        const districtSelect = document.getElementById('district-select');

        districtSelect.innerHTML = '<option value="">Sélectionner un quartier</option>';

        if (cityId) {
            const response = await fetch(`/api/cities/${cityId}/districts`);
            const districts = await response.json();
            districts.forEach(district => {
                const option = document.createElement('option');
                option.value = district.id;
                option.textContent = district.name;
                districtSelect.appendChild(option);
            });
        }
    });

    // Preview uploaded images
    document.getElementById('image-upload').addEventListener('change', function(event) {
        const container = document.getElementById('image-preview-container');
        container.innerHTML = '';
        
        for (let i = 0; i < this.files.length; i++) {
            const file = this.files[i];
            if (!file.type.startsWith('image/')) continue;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'h-24 w-full object-cover rounded-2xl';
                container.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });

    // Delete existing image
    async function deleteImage(propertyId, index) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')) return;
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const response = await fetch(`/properties/${propertyId}/images/${index}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json'
                }
            });
            
            if (response.ok) {
                window.location.reload();
            } else {
                alert('Erreur lors de la suppression de la photo');
            }
        } catch (error) {
            console.error(error);
            alert('Erreur lors de la suppression de la photo');
        }
    }
</script>

@endsection
