@extends('layouts.app')

@section('title', 'Dashboard Propriétaire')

@section('content')
<div class="bg-gradient-to-b from-blue-50 to-white min-h-screen py-12">
    <div class="container mx-auto px-4">
        
        {{-- Header --}}
        <div class="mb-12">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-2">🏠 Dashboard Propriétaire</h1>
                    <p class="text-xl text-gray-600">Bienvenue, {{ auth()->user()->name }} ! Gérez vos annonces ici.</p>
                </div>
                <a href="{{ route('properties.create') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/25">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Ajouter une maison
                </a>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-3xl shadow-xl p-8 card-hover">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                        </svg>
                    </div>
                    <div class="text-gray-500 text-sm mb-2">Maisons publiées</div>
                    <div class="text-3xl font-bold text-blue-600 mb-2">{{ $properties_count ?? 0 }}</div>
                    <div class="text-gray-400 text-sm">En ligne actuellement</div>
                </div>

                <div class="bg-white rounded-3xl shadow-xl p-8 card-hover">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0Z" />
                        </svg>
                    </div>
                    <div class="text-gray-500 text-sm mb-2">Disponibles</div>
                    <div class="text-3xl font-bold text-green-600 mb-2">{{ $available_count ?? 0 }}</div>
                    <div class="text-gray-400 text-sm">Prêtes à louer</div>
                </div>

                <div class="bg-white rounded-3xl shadow-xl p-8 card-hover">
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <div class="text-gray-500 text-sm mb-2">Louées</div>
                    <div class="text-3xl font-bold text-amber-600 mb-2">{{ $unavailable_count ?? 0 }}</div>
                    <div class="text-gray-400 text-sm">Non disponibles</div>
                </div>

                <div class="bg-white rounded-3xl shadow-xl p-8 card-hover">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-700 rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 011.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0Zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0Z" />
                        </svg>
                    </div>
                    <div class="text-gray-500 text-sm mb-2">Vues ce mois</div>
                    <div class="text-3xl font-bold text-purple-600 mb-2">{{ $views_count ?? 0 }}</div>
                    <div class="text-gray-400 text-sm">Par de potentiels locataires</div>
                </div>
            </div>
        </div>

        {{-- Quick Navigation --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            
            <a href="{{ route('owner.properties') }}" class="bg-white rounded-3xl shadow-xl p-8 text-center card-hover group">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-blue-200 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Mes annonces</h3>
                <p class="text-gray-600">Gérez, modifiez et suivez vos propriétés</p>
            </a>

            <a href="{{ route('properties.create') }}" class="bg-white rounded-3xl shadow-xl p-8 text-center card-hover group">
                <div class="w-20 h-20 bg-gradient-to-br from-green-100 to-green-200 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-green-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Ajouter une maison</h3>
                <p class="text-gray-600">Publiez une nouvelle annonce</p>
            </a>

            <a href="{{ route('profile.edit') }}" class="bg-white rounded-3xl shadow-xl p-8 text-center card-hover group">
                <div class="w-20 h-20 bg-gradient-to-br from-purple-100 to-purple-200 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-purple-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Mon profil</h3>
                <p class="text-gray-600">Gérez vos informations personnelles</p>
            </a>
        </div>

        {{-- Tip --}}
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-3xl p-8 border border-blue-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-lg text-blue-900">💡 Conseil: Complétez votre profil et ajoutez de belles photos pour augmenter vos vues !</p>
            </div>
        </div>

    </div>
</div>
@endsection
