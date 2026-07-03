@extends('layouts.app')

@section('title', 'BJLocation - Trouver une maison au Bénin')

@section('content')
<div class="relative overflow-hidden">
    <!-- Hero Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-blue-100 to-green-50">
        <div class="absolute top-0 left-0 w-full h-full opacity-10">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                <path fill="#3b82f6" fill-opacity="1" d="M0,128L48,144C96,160,192,192,288,186.7C384,181,480,139,576,138.7C672,139,768,181,864,186.7C960,192,1056,160,1152,149.3C1248,139,1344,149,1392,154.7L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
            </svg>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="relative z-10 container mx-auto px-4 pt-20 pb-32">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <!-- Left Content -->
            <div class="flex-1 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 font-semibold mb-6">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    Plateforme de confiance au Bénin
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 leading-tight">
                    Trouvez votre
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-green-500">
                        maison idéale
                    </span>
                </h1>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto lg:mx-0">
                    La solution moderne pour louer ou publier des propriétés au Bénin. Simple, rapide et sécurisée.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="{{ route('properties.index') }}" class="group relative inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-white transition-all duration-200 bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Commencer la recherche
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-gray-700 transition-all duration-200 border-2 border-gray-200 rounded-xl hover:bg-gray-50">
                        S'inscrire gratuitement
                    </a>
                </div>

                <!-- Trust Indicators -->
                <div class="mt-10 grid grid-cols-3 gap-8 max-w-lg mx-auto lg:mx-0">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">500+</div>
                        <div class="text-xs text-gray-500">Propriétés</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">1K+</div>
                        <div class="text-xs text-gray-500">Utilisateurs</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">100%</div>
                        <div class="text-xs text-gray-500">Sécurisé</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Hero Graphic -->
            <div class="flex-1 w-full max-w-md">
                <div class="relative">
                    <!-- Background Circle -->
                    <div class="absolute -top-8 -left-8 w-80 h-80 bg-gradient-to-br from-blue-400 to-green-400 rounded-full opacity-30 blur-2xl"></div>
                    
                    <!-- Main Card -->
                    <div class="relative bg-white rounded-3xl p-8 shadow-2xl border border-gray-100">
                        <!-- SVG House Illustration -->
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="150" viewBox="0 0 300 200" fill="none">
                                <!-- Bâtiment principal -->
                                <rect x="40" y="80" width="220" height="100" fill="#e0f2fe" stroke="#3b82f6" stroke-width="2" rx="10"/>
                                <!-- Toit -->
                                <polygon points="40,80 150,20 260,80" fill="#1e40af" opacity="0.8"/>
                                <!-- Porte -->
                                <rect x="135" y="130" width="30" height="50" fill="#7c3aed" stroke="#5b21b6" stroke-width="2"/>
                                <circle cx="162" cy="155" r="3" fill="#fbbf24"/>
                                <!-- Fenêtres gauche -->
                                <rect x="60" y="100" width="25" height="25" fill="#60a5fa" stroke="#3b82f6" stroke-width="1.5"/>
                                <line x1="72.5" y1="100" x2="72.5" y2="125" stroke="#3b82f6" stroke-width="1"/>
                                <line x1="60" y1="112.5" x2="85" y2="112.5" stroke="#3b82f6" stroke-width="1"/>
                                <rect x="100" y="100" width="25" height="25" fill="#60a5fa" stroke="#3b82f6" stroke-width="1.5"/>
                                <line x1="112.5" y1="100" x2="112.5" y2="125" stroke="#3b82f6" stroke-width="1"/>
                                <line x1="100" y1="112.5" x2="125" y2="112.5" stroke="#3b82f6" stroke-width="1"/>
                                <!-- Fenêtres droite -->
                                <rect x="175" y="100" width="25" height="25" fill="#60a5fa" stroke="#3b82f6" stroke-width="1.5"/>
                                <line x1="187.5" y1="100" x2="187.5" y2="125" stroke="#3b82f6" stroke-width="1"/>
                                <line x1="175" y1="112.5" x2="200" y2="112.5" stroke="#3b82f6" stroke-width="1"/>
                                <rect x="215" y="100" width="25" height="25" fill="#60a5fa" stroke="#3b82f6" stroke-width="1.5"/>
                                <line x1="227.5" y1="100" x2="227.5" y2="125" stroke="#3b82f6" stroke-width="1"/>
                                <line x1="215" y1="112.5" x2="240" y2="112.5" stroke="#3b82f6" stroke-width="1"/>
                                <!-- Jardin -->
                                <ellipse cx="75" cy="175" rx="20" ry="8" fill="#10b981" opacity="0.6"/>
                                <ellipse cx="225" cy="175" rx="20" ry="8" fill="#10b981" opacity="0.6"/>
                                <!-- Petit arbre -->
                                <rect x="268" y="130" width="3" height="30" fill="#92400e"/>
                                <circle cx="269.5" cy="125" r="15" fill="#10b981" opacity="0.7"/>
                            </svg>
                        </div>
                        
                        <!-- Stats -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gradient-to-br from-blue-50 to-green-50 rounded-2xl p-6 border border-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <div class="text-2xl font-bold text-gray-900">12</div>
                                <div class="text-sm text-gray-500">Annonces actives</div>
                            </div>
                            <div class="bg-gradient-to-br from-green-50 to-blue-50 rounded-2xl p-6 border border-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-green-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <div class="text-2xl font-bold text-gray-900">48</div>
                                <div class="text-sm text-gray-500">Messages</div>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 border border-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-purple-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                <div class="text-2xl font-bold text-gray-900">156</div>
                                <div class="text-sm text-gray-500">Favoris</div>
                            </div>
                            <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-6 border border-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-amber-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div class="text-2xl font-bold text-gray-900">8</div>
                                <div class="text-sm text-gray-500">Locations</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Properties Section -->
    @if($featuredProperties->count() > 0)
    <div class="relative z-10 bg-white py-24 lg:py-32">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Annonces en vedette</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Découvrez nos meilleures propriétés sélectionnées pour vous
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProperties as $property)
                    <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 card-hover border border-gray-100">
                        <!-- Image -->
                        <div class="relative h-48 overflow-hidden">
                            @if($property->images && count($property->images) > 0)
                                <img src="{{ asset('storage/' . $property->images[0]) }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-100 via-blue-50 to-green-100 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-full h-full" viewBox="0 0 300 250" fill="none">
                                        <!-- Fond ciel -->
                                        <rect width="300" height="250" fill="url(#skyGrad)"/>
                                        <!-- Bâtiment -->
                                        <rect x="30" y="100" width="240" height="130" fill="#fbbf24" stroke="#f59e0b" stroke-width="2" rx="8"/>
                                        <!-- Toit -->
                                        <polygon points="30,100 150,30 270,100" fill="#dc2626" opacity="0.9"/>
                                        <!-- Porte d'entrée -->
                                        <rect x="130" y="145" width="40" height="65" fill="#7c3aed" stroke="#6d28d9" stroke-width="2"/>
                                        <circle cx="168" cy="175" r="4" fill="#fbbf24"/>
                                        <!-- Fenêtres étage inférieur -->
                                        <rect x="50" y="120" width="30" height="30" fill="#60a5fa" stroke="#3b82f6" stroke-width="2" rx="4"/>
                                        <rect x="220" y="120" width="30" height="30" fill="#60a5fa" stroke="#3b82f6" stroke-width="2" rx="4"/>
                                        <!-- Fenêtres étage supérieur -->
                                        <rect x="70" y="70" width="25" height="25" fill="#60a5fa" stroke="#3b82f6" stroke-width="1.5" rx="3"/>
                                        <rect x="205" y="70" width="25" height="25" fill="#60a5fa" stroke="#3b82f6" stroke-width="1.5" rx="3"/>
                                        <!-- Jalousies sur les fenêtres -->
                                        <line x1="50" y1="128" x2="80" y2="128" stroke="#1e40af" stroke-width="1"/>
                                        <line x1="50" y1="135" x2="80" y2="135" stroke="#1e40af" stroke-width="1"/>
                                        <line x1="50" y1="142" x2="80" y2="142" stroke="#1e40af" stroke-width="1"/>
                                        <!-- Jardin -->
                                        <ellipse cx="50" cy="235" rx="25" ry="12" fill="#10b981" opacity="0.7"/>
                                        <ellipse cx="250" cy="235" rx="25" ry="12" fill="#10b981" opacity="0.7"/>
                                        <!-- Petit arbre -->
                                        <rect x="280" y="170" width="3" height="50" fill="#92400e"/>
                                        <circle cx="281.5" cy="165" r="18" fill="#059669" opacity="0.8"/>
                                        <defs>
                                            <linearGradient id="skyGrad" x1="0" y1="0" x2="300" y2="250" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#dbeafe"/>
                                                <stop offset="100%" stop-color="#e0f2fe"/>
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="p-4">
                            <!-- Title and Location -->
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $property->title }}</h3>
                            <div class="flex items-center gap-1 text-gray-500 mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                    <span class="text-xs">{{ $property->district->name }}, {{ $property->city->name }}</span>
                            </div>

                            <!-- Features -->
                            <div class="flex items-center gap-4 mb-3">
                                <div class="flex items-center gap-2 text-gray-700 text-sm">
                                    <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                        </svg>
                                    </div>
                                    <span class="font-medium">{{ $property->bedrooms }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-700 text-xs">
                                    <div class="w-5 h-5 bg-green-100 rounded flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3h-15Zm0 9a.75.75 0 0 0-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H4.5Z" />
                                        </svg>
                                    </div>
                                    <span class="font-medium">{{ $property->bathrooms }}</span>
                                </div>
                            </div>

                            <!-- Price and CTA -->
                            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                                <div>
                                    <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-700">
                                        {{ number_format($property->price, 0, ',', ' ') }} F
                                    </span>
                                </div>
                                <a href="{{ route('properties.show', $property->id) }}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/25">
                                    Voir détails
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('properties.index') }}" class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-blue-600 border-2 border-blue-600 rounded-xl hover:bg-blue-50 transition-all">
                    Voir toutes les annonces
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Features Section -->
    <div class="relative z-10 bg-gradient-to-b from-white to-gray-50 py-24 lg:py-32">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Comment ça marche ?</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Un processus simple et rapide pour trouver ou publier votre propriété
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Step 1 -->
                <div class="bg-white rounded-2xl p-6 shadow-xl card-hover border border-gray-100">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center text-white text-2xl mb-4 font-bold">1</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">S'inscrire</h3>
                    <p class="text-sm text-gray-600">Créez un compte gratuit en quelques secondes, en tant que locataire ou propriétaire</p>
                </div>

                <!-- Step 2 -->
                <div class="bg-white rounded-2xl p-6 shadow-xl card-hover border border-gray-100">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-xl flex items-center justify-center text-white text-2xl mb-4 font-bold">2</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Rechercher ou publier</h3>
                    <p class="text-sm text-gray-600">Parcourez les annonces ou publiez la vôtre avec des photos détaillées</p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white rounded-2xl p-6 shadow-xl card-hover border border-gray-100">
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-700 rounded-xl flex items-center justify-center text-white text-2xl mb-4 font-bold">3</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Échanger</h3>
                    <p class="text-sm text-gray-600">Contactez directement les propriétaires ou les locataires intéressés</p>
                </div>

                <!-- Step 4 -->
                <div class="bg-white rounded-2xl p-6 shadow-xl card-hover border border-gray-100">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl flex items-center justify-center text-white text-2xl mb-4 font-bold">4</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Déménager !</h3>
                    <p class="text-sm text-gray-600">Finalisez votre location et emménagez dans votre nouveau chez-vous</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Owners Section -->
    <div class="relative z-10 bg-white py-24 lg:py-32">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Vous êtes propriétaire ?</h2>
                    <p class="text-lg text-gray-600 mb-8">
                        Publiez vos annonces gratuitement et trouvez des locataires sérieux rapidement
                    </p>
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Publication gratuite</h4>
                                <p class="text-gray-600 text-sm">Aucun frais pour publier vos annonces</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Gestion simplifiée</h4>
                                <p class="text-gray-600 text-sm">Gérez toutes vos propriétés depuis votre dashboard</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-sm">Locataires vérifiés</h4>
                                <p class="text-gray-600 text-sm">Des utilisateurs sérieux et fiables</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-white transition-all duration-200 bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                        Publier une annonce
                    </a>
                </div>
                <div class="relative">
                    <!-- SVG Illustration for Owners -->
                    <div class="bg-gradient-to-br from-blue-50 to-green-50 rounded-3xl p-8 shadow-2xl border border-gray-100 flex items-center justify-center min-h-96">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 400 350" fill="none" preserveAspectRatio="xMidYMid meet">
                            <!-- Fenêtre/cadre background -->
                            <rect x="40" y="30" width="320" height="250" rx="20" fill="#fff" stroke="#e5e7eb" stroke-width="2"/>
                            <!-- Avatar/profil propriétaire -->
                            <circle cx="100" cy="80" r="28" fill="#dbeafe" stroke="#3b82f6" stroke-width="2"/>
                            <circle cx="100" cy="80" r="20" fill="#3b82f6" opacity="0.3"/>
                            <!-- Texte pseudo -->
                            <text x="140" y="75" font-family="Arial" font-size="14" font-weight="bold" fill="#1f2937">Propriétaire</text>
                            <text x="140" y="95" font-family="Arial" font-size="11" fill="#6b7280">Bénin</text>
                            <!-- Ligne séparation -->
                            <line x1="60" y1="130" x2="360" y2="130" stroke="#e5e7eb" stroke-width="1"/>
                            <!-- Stats liste -->
                            <!-- Stat 1: Propriétés -->
                            <g>
                                <rect x="60" y="150" width="80" height="60" rx="8" fill="#f0fdf4" stroke="#10b981" stroke-width="1.5"/>
                                <text x="100" y="172" font-family="Arial" font-size="20" font-weight="bold" text-anchor="middle" fill="#059669">8</text>
                                <text x="100" y="198" font-family="Arial" font-size="10" text-anchor="middle" fill="#047857">Propriétés</text>
                            </g>
                            <!-- Stat 2: Louées -->
                            <g>
                                <rect x="160" y="150" width="80" height="60" rx="8" fill="#fef3c7" stroke="#f59e0b" stroke-width="1.5"/>
                                <text x="200" y="172" font-family="Arial" font-size="20" font-weight="bold" text-anchor="middle" fill="#d97706">5</text>
                                <text x="200" y="198" font-family="Arial" font-size="10" text-anchor="middle" fill="#b45309">Louées</text>
                            </g>
                            <!-- Stat 3: Disponibles -->
                            <g>
                                <rect x="260" y="150" width="80" height="60" rx="8" fill="#dbeafe" stroke="#3b82f6" stroke-width="1.5"/>
                                <text x="300" y="172" font-family="Arial" font-size="20" font-weight="bold" text-anchor="middle" fill="#1e40af">3</text>
                                <text x="300" y="198" font-family="Arial" font-size="10" text-anchor="middle" fill="#1e3a8a">Disponibles</text>
                            </g>
                            <!-- Petit graphique -->
                            <g>
                                <rect x="60" y="230" width="280" height="40" rx="8" fill="#f9fafb" stroke="#e5e7eb" stroke-width="1.5"/>
                                <line x1="85" y1="255" x2="85" y2="240" stroke="#3b82f6" stroke-width="3"/>
                                <line x1="135" y1="255" x2="135" y2="230" stroke="#10b981" stroke-width="3"/>
                                <line x1="185" y1="255" x2="185" y2="245" stroke="#f59e0b" stroke-width="3"/>
                                <line x1="235" y1="255" x2="235" y2="235" stroke="#ef4444" stroke-width="3"/>
                                <line x1="285" y1="255" x2="285" y2="240" stroke="#8b5cf6" stroke-width="3"/>
                                <text x="60" y="280" font-family="Arial" font-size="9" fill="#6b7280">Activité du mois</text>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="relative z-10 bg-gradient-to-r from-blue-600 to-blue-700 py-24 lg:py-32">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Prêt à trouver votre maison ?</h2>
                <p class="text-lg text-blue-100 mb-10 max-w-2xl mx-auto">
                    Rejoignez des milliers de Béninois qui ont déjà trouvé leur logement idéal sur BJLocation
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('properties.index') }}" class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-blue-600 transition-all duration-200 bg-white rounded-xl hover:bg-gray-50 shadow-lg">
                        Parcourir les annonces
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold text-white transition-all duration-200 border-2 border-white rounded-xl hover:bg-white/10">
                        Créer un compte
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-hover { transition: all 0.3s ease; }
.card-hover:hover { transform: translateY(-8px); }
</style>
@endsection
