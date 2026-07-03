@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Message de bienvenue --}}
    <div class="hero bg-base-200 rounded-box mb-8">
        <div class="hero-content text-center py-12">
            <div class="max-w-md">
                <div class="avatar placeholder mb-4">
                    <div class="bg-primary text-white rounded-full w-24">
                        <span class="text-4xl">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                </div>
                <h1 class="text-3xl font-bold">Bonjour, {{ auth()->user()->name }} 👋</h1>
                <p class="py-2 text-gray-600">
                    @if(auth()->user()->role == 'owner')
                        Gérez vos biens immobiliers et trouvez des locataires sérieux.
                    @else
                        Trouvez la maison idéale pour vous au Bénin.
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- Cartes d'actions selon le profil --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
        
        {{-- Si c'est un propriétaire --}}
        @if(auth()->user()->role == 'owner')
            <div class="card bg-base-100 shadow-xl hover:shadow-2xl transition-shadow">
                <div class="card-body items-center text-center">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-primary"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                    </div>
                    <h2 class="card-title text-xl">Mon Dashboard Propriétaire</h2>
                    <p class="text-gray-600">Gérez vos annonces, vos contacts et vos statistiques.</p>
                    <div class="card-actions mt-4">
                        <a href="{{ route('owner.dashboard') }}" class="btn btn-primary btn-wide">
                            Accéder au Dashboard
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl hover:shadow-2xl transition-shadow">
                <div class="card-body items-center text-center">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-accent"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    </div>
                    <h2 class="card-title text-xl">Publier une annonce</h2>
                    <p class="text-gray-600">Ajoutez rapidement une nouvelle maison à louer.</p>
                    <div class="card-actions mt-4">
                        <button class="btn btn-outline btn-wide">Nouvelle annonce</button>
                    </div>
                </div>
            </div>
        @endif

        {{-- Si c'est un locataire --}}
        @if(auth()->user()->role == 'tenant')
            <div class="card bg-base-100 shadow-xl hover:shadow-2xl transition-shadow">
                <div class="card-body items-center text-center">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-primary"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    </div>
                    <h2 class="card-title text-xl">Rechercher une maison</h2>
                    <p class="text-gray-600">Parcourez les annonces disponibles avec des filtres précis.</p>
                    <div class="card-actions mt-4">
                        <button class="btn btn-primary btn-wide">
                            Lancer la recherche
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl hover:shadow-2xl transition-shadow">
                <div class="card-body items-center text-center">
                    <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-secondary"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
                    </div>
                    <h2 class="card-title text-xl">Mon Dashboard Locataire</h2>
                    <p class="text-gray-600">Retrouvez vos favoris et l'historique de vos contacts.</p>
                    <div class="card-actions mt-4">
                        <a href="{{ route('tenant.dashboard') }}" class="btn btn-outline btn-wide">
                            Voir mon espace
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        @endif

    </div>

</div>
@endsection