@extends('layouts.app')

@section('title', 'Dashboard Locataire')

@section('content')
<div class="bg-gradient-to-b from-green-50 to-white min-h-screen py-12">
    <div class="container mx-auto px-4">
        
        {{-- Header --}}
        <div class="mb-12">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-2">🔑 Dashboard Locataire</h1>
                    <p class="text-xl text-gray-600">Bienvenue, {{ auth()->user()->name }} ! Trouvez votre maison idéale.</p>
                </div>
                <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-xl hover:from-green-700 hover:to-green-800 transition-all shadow-lg shadow-green-500/25">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.5 5.5a7.5 7.5 0 0010.5 10.5Z" />
                    </svg>
                    Trouver une maison
                </a>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-3xl shadow-xl p-8 card-hover">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                        </svg>
                    </div>
                    <div class="text-gray-500 text-sm mb-2">Favoris</div>
                    <div class="text-4xl font-bold text-blue-600 mb-2">{{ $favorites_count ?? 0 }}</div>
                    <div class="text-gray-400 text-sm">Maisons sauvegardées</div>
                </div>
                
                <div class="bg-white rounded-3xl shadow-xl p-8 card-hover">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25Z" />
                        </svg>
                    </div>
                    <div class="text-gray-500 text-sm mb-2">Contacts révélés</div>
                    <div class="text-4xl font-bold text-purple-600 mb-2">{{ $contacts_revealed ?? 0 }}</div>
                    <div class="text-gray-400 text-sm">Numéros débloqués</div>
                </div>
                
                <div class="bg-white rounded-3xl shadow-xl p-8 card-hover">
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0Z" />
                        </svg>
                    </div>
                    <div class="text-gray-500 text-sm mb-2">Recherches récentes</div>
                    <div class="text-3xl font-bold text-blue-600 mb-2">{{ $favorites_count ?? 0 }}</div>
                    <div class="text-gray-400 text-sm">7 derniers jours</div>
                </div>
            </div>
        </div>

        {{-- Quick Navigation --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">

            <a href="{{ route('properties.index') }}" class="bg-white rounded-3xl shadow-xl p-8 text-center card-hover group">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-blue-200 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <div class="text-3xl font-bold text-purple-600 mb-2">{{ $contacts_revealed ?? 0 }}</div>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.5 5.5a7.5 7.5 0 0010.5 10.5Z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Rechercher</h3>
                <p class="text-gray-600">Explorez les annonces disponibles</p>
            </a>

            <a href="{{ route('favorites.index') }}" class="bg-white rounded-3xl shadow-xl p-8 text-center card-hover group">
                <div class="w-20 h-20 bg-gradient-to-br from-red-100 to-red-200 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-red-600">
                    <div class="text-3xl font-bold text-amber-600 mb-2">{{ $recent_searches ?? 0 }}</div>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Mes favoris</h3>
                <p class="text-gray-600">{{ $favorites_count ?? 0 }} maison(s) sauvegardée(s)</p>
            </a>

            <a href="{{ route('profile.edit') }}" class="bg-white rounded-3xl shadow-xl p-8 text-center card-hover group">
            <a href="{{ route('properties.index') }}" class="bg-white rounded-2xl shadow-lg p-6 text-center card-hover group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-purple-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Mon profil</h3>
                <p class="text-gray-600">Gérez vos informations</p>
            </a>
        </div>

        {{-- Resume Search --}}
                <div class="w-20 h-20 bg-gradient-to-br from-red-100 to-red-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-6">
                <h2 class="text-2xl font-bold text-gray-900">🔍 Reprendre votre recherche</h2>
                <a href="{{ route('properties.index') }}" class="text-blue-600 font-semibold hover:text-blue-700">Voir tout →</a>
            </div>

            <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-2xl p-6 border border-gray-200 mb-6">
                <p class="text-gray-700 mb-4">Vous n'avez pas encore consulté d'annonces. Lancez votre recherche !</p>
                <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.5 5.5a7.5 7.5 0 0010.5 10.5Z" />
                    </svg>
                    Rechercher une maison
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
