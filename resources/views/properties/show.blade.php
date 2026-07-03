@extends('layouts.app')

@section('title', $property->title)

@section('content')
<div class="bg-gradient-to-b from-blue-50 to-white min-h-screen py-12">
    <div class="container mx-auto px-4">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Images principale et détails --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- Image principale et miniatures --}}
                <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                    {{-- Image principale --}}
                    <div class="relative h-96 lg:h-[500px] overflow-hidden">
                        @if($property->images && count($property->images) > 0)
                            <img id="main-image" src="{{ asset('storage/' . $property->images[0]) }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6-5.159 5.159M9 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Miniatures --}}
                    @if($property->images && count($property->images) > 1)
                        <div class="p-6 border-t border-gray-100">
                            <div class="grid grid-cols-4 gap-4">
                                @foreach($property->images as $index => $image)
                                    <button onclick="changeImage('{{ asset('storage/' . $image) }}')" 
                                            class="group relative h-24 rounded-2xl overflow-hidden border-2 border-transparent hover:border-blue-500 transition-all">
                                        <img src="{{ asset('storage/' . $image) }}" alt="Image {{ $index + 1 }}" 
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Description et détails --}}
                <div class="bg-white rounded-3xl shadow-xl p-8">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $property->title }}</h1>
                    
                    <div class="flex items-center gap-2 text-gray-500 mb-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span class="text-lg">{{ $property->district->name }}, {{ $property->city->name }}, {{ $property->country->name }}</span>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Description</h2>
                        <p class="text-gray-700 leading-relaxed text-lg">{{ $property->description }}</p>
                    </div>

                    {{-- Caractéristiques --}}
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Caractéristiques</h2>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 text-center">
                                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium mb-1">Chambres</p>
                                <p class="text-3xl font-bold text-blue-600">{{ $property->bedrooms }}</p>
                            </div>

                            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 text-center">
                                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3h-15Zm0 9a.75.75 0 0 0-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H4.5Z" />
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium mb-1">Salles de bain</p>
                                <p class="text-3xl font-bold text-green-600">{{ $property->bathrooms }}</p>
                            </div>

                            <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-2xl p-6 text-center">
                                <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium mb-1">Disponibilité</p>
                                <p class="text-xl font-bold {{ $property->is_available ? 'text-green-600' : 'text-red-600' }}">{{ $property->is_available ? '✓ Libre' : 'Non disponible' }}</p>
                            </div>

                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6 text-center">
                                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium mb-1">Ville</p>
                                <p class="text-xl font-bold text-purple-600">{{ $property->city->name }}</p>
                            </div>
                        </div>
                    </div>

                    @if($property->address)
                        <div class="pt-6 border-t border-gray-100">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Adresse</h2>
                            <p class="text-gray-700 text-lg">{{ $property->address }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar Info Propriétaire et Actions --}}
            <div class="space-y-8">
                
                {{-- Prix --}}
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-3xl shadow-xl p-8 text-white">
                    <div class="text-center">
                        <p class="text-blue-100 text-lg mb-2">Prix mensuel</p>
                        <p class="text-5xl font-bold mb-2">{{ number_format($property->price, 0, ',', ' ') }}</p>
                        <p class="text-blue-100 text-lg">F CFA</p>
                    </div>
                </div>

                {{-- Info Propriétaire --}}
                <div class="bg-white rounded-3xl shadow-xl p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Propriétaire</h3>
                    
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                            {{ strtoupper(substr($property->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-lg">{{ $property->user->name }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                <p class="text-green-600 font-medium text-sm">Propriétaire vérifiée</p>
                            </div>
                        </div>
                    </div>

                    {{-- Bouton Contact WhatsApp --}}
                    <a href="https://wa.me/{{ str_replace(['+', ' ', '-', '(', ')'], '', $property->user->phone ?? '229') }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="w-full flex items-center justify-center gap-3 py-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-green-500/25 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.934 1.309c-1.532.821-2.822 2.062-3.746 3.441C1.791 10.33.591 12.79.36 15.468c-.075 1.123.14 2.237.516 3.22l.657-2.401c-.41-1.142-.585-2.379-.464-3.646.528-5.324 5.467-9.506 10.748-8.863.959.111 1.88.384 2.722.81l1.921-1.969c-1.268-.61-2.646-.922-4.084-.969Z"/>
                        </svg>
                        Contacter sur WhatsApp
                    </a>

                    {{-- Favoris --}}
                    @auth
                        @if(auth()->user()->role !== 'owner')
                            <form id="favorite-form" method="POST" action="{{ route('favorites.store', $property->id) }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center justify-center gap-3 py-4 border-2 border-gray-200 hover:border-red-500 text-gray-700 hover:text-red-500 font-semibold rounded-xl transition-all" id="favorite-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6" id="favorite-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                    </svg>
                                    <span id="favorite-text">Ajouter aux favoris</span>
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-3 py-4 border-2 border-gray-200 text-gray-700 font-semibold rounded-xl transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                            Connexion requise
                        </a>
                    @endauth
                </div>

                {{-- Actions Propriétaire --}}
                @if(auth()->check() && auth()->user()->id === $property->user_id)
                    <div class="bg-white rounded-3xl shadow-xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Gestion</h3>
                        <div class="flex flex-col gap-4">
                            <a href="{{ route('properties.edit', $property->id) }}" class="flex items-center justify-center gap-3 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/25">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                                Modifier
                            </a>
                            <form method="POST" action="{{ route('properties.destroy', $property->id) }}" onsubmit="return confirm('Êtes-vous sûr ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full flex items-center justify-center gap-3 py-4 border-2 border-red-500 text-red-500 font-semibold rounded-xl hover:bg-red-50 transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.00 5.927m0 0a6.059 6.059 0 01-12.058 0m12.058 0a6.059 6.059 0 00-12.058 0m0 0H3.75a.75.75 0 010-1.5h16.5a.75.75 0 011.5 0" />
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function changeImage(imageSrc) {
        document.getElementById('main-image').src = imageSrc;
    }

    @if(auth()->check() && auth()->user()->role !== 'owner')
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        // Vérifier si c'est un favoris
        document.addEventListener('DOMContentLoaded', async () => {
            const response = await fetch('{{ route("favorites.is-favorite", $property->id) }}');
            const data = await response.json();
            updateFavoriteButton(data.is_favorite);
        });

        document.getElementById('favorite-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const isFavorite = document.getElementById('favorite-text').textContent === 'Retirer des favoris';
            
            if (isFavorite) {
                await fetch('{{ route("favorites.destroy", $property->id) }}', { 
                    method: 'DELETE', 
                    headers: { 'X-CSRF-TOKEN': csrfToken } 
                });
            } else {
                await fetch('{{ route("favorites.store", $property->id) }}', { 
                    method: 'POST', 
                    headers: { 'X-CSRF-TOKEN': csrfToken } 
                });
            }
            
            const response = await fetch('{{ route("favorites.is-favorite", $property->id) }}');
            const data = await response.json();
            updateFavoriteButton(data.is_favorite);
        });

        function updateFavoriteButton(isFavorite) {
            const btn = document.getElementById('favorite-btn');
            const text = document.getElementById('favorite-text');
            const icon = document.getElementById('favorite-icon');
            if (isFavorite) {
                btn.classList.remove('border-gray-200', 'text-gray-700', 'hover:border-red-500', 'hover:text-red-500');
                btn.classList.add('bg-red-50', 'border-red-500', 'text-red-500');
                icon.style.fill = 'currentColor';
                text.textContent = 'Retirer des favoris';
            } else {
                btn.classList.add('border-gray-200', 'text-gray-700', 'hover:border-red-500', 'hover:text-red-500');
                btn.classList.remove('bg-red-50', 'border-red-500', 'text-red-500');
                icon.style.fill = 'none';
                text.textContent = 'Ajouter aux favoris';
            }
        }
    @endif
</script>

@endsection
