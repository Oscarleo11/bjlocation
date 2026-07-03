<section>
    <header>
        <h2 class="text-lg font-semibold text-gray-900">
            Mettre à jour le mot de passe
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div class="space-y-2">
            <label class="text-lg font-semibold text-gray-700">Mot de passe actuel <span class="text-red-500">*</span></label>
            <input type="password" id="update_password_current_password" name="current_password" 
                   class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" 
                   autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="space-y-2">
            <label class="text-lg font-semibold text-gray-700">Nouveau mot de passe <span class="text-red-500">*</span></label>
            <input type="password" id="update_password_password" name="password" 
                   class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" 
                   autocomplete="new-password">
            @error('password', 'updatePassword')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="space-y-2">
            <label class="text-lg font-semibold text-gray-700">Confirmer le mot de passe <span class="text-red-500">*</span></label>
            <input type="password" id="update_password_password_confirmation" name="password_confirmation" 
                   class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" 
                   autocomplete="new-password">
            @error('password_confirmation', 'updatePassword')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-2xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg shadow-blue-500/25">
                Enregistrer
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-sm text-gray-600">
                    Enregistré.
                </p>
            @endif
        </div>
    </form>
</section>
