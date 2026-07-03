@extends('layouts.app')

@section('title', 'Mes favoris')

@section('content')
<div class="bg-gradient-to-b from-blue-50 to-white min-h-screen py-12">
    <div class="container mx-auto px-4">
        
        {{-- Header --}}
        <div class="mb-12">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">❤️ Mes maisons favorites</h1>
            <p class="text-gray-600 mt-2 text-lg">{{ $favorites->total() }} maison(s) sauvegardée(s)</p>
        </div>

        @if($favorites->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($favorites as $favorite)
                    @php $property = $favorite->property @endphp
                    <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all transform hover:-translate-y-1">
                        {{-- Image --}}
                        <div class="relative h-56 overflow-hidden">
                            @if($property->images && count($property->images) > 0)
                                <img src="{{ asset('storage/' . $property->images[0]) }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" width="1.5" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6-5.159 5.159M9 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            {{-- Titre et localisation --}}
                            <h2 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ $property->title }}</h2>
                            <div class="flex items-center gap-2 text-gray-500 mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span class="text-sm">{{ $property->district->name }}, {{ $property->city->name }}</span>
                            </div>

                            {{-- Caractéristiques --}}
                            <div class="flex gap-4 mb-4 text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                    </svg>
                                    <span class="font-semibold">{{ $property->bedrooms }} ch.</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 4.5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3h-15Zm0 9a.75.75 0 0 0-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H4.5Z" />
                                    </svg>
                                    <span class="font-semibold">{{ $property->bathrooms }} sdb</span>
                                </div>
                            </div>

                            {{-- Prix --}}
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                                    {{ number_format($property->price, 0, ',', ' ') }} <span class="text-sm text-gray-500">F CFA</span>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex gap-3">
                                <a href="{{ route('properties.show', $property->id) }}" class="flex-1 flex items-center justify-center gap-2 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-500/25">
                                    Voir détails
                                </a>
                                <form method="POST" action="{{ route('favorites.destroy', $property->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-3 border-2 border-red-500 text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.74 9-.346 9.399M14.74 9A6.059 6.059 0 018.682 15 6.059 6.059 0 002.624 15a6.059 6.059 0 01-6.058 0M14.74 9a6.059 6.059 0 00-6.058 0m0 0H3.75a.75.75 0 010-1.5h16.5a.75.75 0 011.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-12 flex justify-center">
                {{ $favorites->links() }}
            </div>

        @else
            <div class="bg-white rounded-3xl shadow-xl p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                </svg>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Aucun favori pour l'instant</h3>
                <p class="text-gray-600 text-lg mb-8">Commencez à explorer et marquez vos maisons préférées !</p>
                <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-3 py-4 px-8 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-500/25">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.5 5.5a7.5 7.5 0 0 0 10.5 10.5Z" />
                    </svg>
                    Trouver une maison
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
