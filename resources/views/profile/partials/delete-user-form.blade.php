<section class="space-y-6">
    <header>
        <h2 class="text-lg font-semibold text-gray-900">
            Supprimer le compte
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Une fois votre compte supprimé, toutes ses ressources et données seront définitivement supprimées. Avant de supprimer votre compte, veuillez télécharger toutes les données ou informations que vous souhaitez conserver.
        </p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}">
        @csrf
        @method('delete')

        <div class="space-y-4">
            <div class="space-y-2">
                <label class="text-lg font-semibold text-gray-700">Mot de passe <span class="text-red-500">*</span></label>
                <input type="password" id="password" name="password" 
                       class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" 
                       placeholder="Entrez votre mot de passe pour confirmer">
                @error('password', 'userDeletion')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="px-6 py-3 bg-red-500 text-white font-semibold rounded-2xl hover:bg-red-600 transition-all shadow-lg shadow-red-500/25" 
                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')">
                    Supprimer le compte
                </button>
            </div>
        </div>
    </form>
</section>
