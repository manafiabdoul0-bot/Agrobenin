<section class="animate__animated animate__fadeIn">
    <!-- ==========================================
         HEADER DE SECTION CRITIQUE
         ========================================== -->
    <header class="mb-10">
        <div class="flex items-center space-x-5 mb-5">
            <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center text-red-600 shadow-inner">
                <i class="fa fa-skull-crossbones text-2xl"></i>
            </div>
            <div>
                <h2 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                    {{ __('Clôture du Compte') }}
                </h2>
                <p class="mt-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.4em] italic leading-none">
                    {{ __("Action irréversible sur l'identité numérique.") }}
                </p>
            </div>
        </div>
        <div class="h-1 w-24 bg-red-600 rounded-full"></div>
    </header>

    <!-- ==========================================
         PANEL D'AVERTISSEMENT (HGD - HAUTE DENSITÉ)
         ========================================== -->
    <div class="bg-white rounded-[2.5rem] border-2 border-dashed border-red-100 p-8 md:p-12 relative overflow-hidden group">
        <div class="relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <!-- Texte d'impact -->
                <div class="lg:col-span-8 space-y-6">
                    <h4 class="text-red-700 font-black uppercase text-xs tracking-[0.2em] italic flex items-center">
                        <i class="fa fa-exclamation-triangle mr-3 animate-pulse"></i> Protocole de suppression définitive
                    </h4>
                    <p class="text-gray-500 text-sm font-medium leading-relaxed italic">
                        {{ __('Une fois votre compte supprimé, toutes les ressources et données associées (Historique des transactions MoMo, parcelles géo-localisées, statistiques de récoltes) seront définitivement effacées de nos serveurs sécurisés. Cette opération ne peut pas être annulée par le support technique.') }}
                    </p>
                    
                    <!-- Liste des pertes de données -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
                        <div class="flex items-center space-x-3 text-[9px] font-black uppercase text-slate-400">
                            <i class="fa fa-times-circle text-red-300"></i> <span>Effacement des parcelles GPS</span>
                        </div>
                        <div class="flex items-center space-x-3 text-[9px] font-black uppercase text-slate-400">
                            <i class="fa fa-times-circle text-red-300"></i> <span>Suppression du Wallet AgriCash</span>
                        </div>
                        <div class="flex items-center space-x-3 text-[9px] font-black uppercase text-slate-400">
                            <i class="fa fa-times-circle text-red-300"></i> <span>Anonymisation des factures</span>
                        </div>
                        <div class="flex items-center space-x-3 text-[9px] font-black uppercase text-slate-400">
                            <i class="fa fa-times-circle text-red-300"></i> <span>Révocation des accès API</span>
                        </div>
                    </div>
                </div>

                <!-- Action de déclenchement -->
                <div class="lg:col-span-4 flex flex-col items-center justify-center border-l border-red-50 pl-0 lg:pl-10">
                    <button 
                        x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                        class="w-full bg-red-600 text-white py-5 rounded-2xl font-black uppercase text-xs tracking-widest shadow-2xl shadow-red-200 hover:bg-black transition-all active:scale-95 transform"
                    >
                        {{ __('Désactiver mon ID') }}
                    </button>
                    <p class="mt-4 text-[8px] font-bold text-gray-300 uppercase tracking-widest text-center">
                        Validation par mot de passe requise
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Décoration de fond -->
        <i class="fa fa-trash-alt absolute -bottom-10 -right-10 text-[18rem] text-red-50/50 transform rotate-12 group-hover:rotate-0 transition duration-1000"></i>
    </div>

    <!-- ==========================================
         MODAL DE CONFIRMATION (RE-STYLISÉ PRO)
         ========================================== -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-10 md:p-16">
            @csrf
            @method('delete')

            <div class="text-center mb-10">
                <div class="w-20 h-20 bg-red-50 rounded-3xl flex items-center justify-center text-red-600 mx-auto mb-6 shadow-inner">
                    <i class="fa fa-user-xmark text-3xl"></i>
                </div>
                <h2 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                    {{ __('Êtes-vous certain de vouloir nous quitter ?') }}
                </h2>
                <div class="h-1 w-16 bg-red-600 mx-auto mt-6 rounded-full"></div>
            </div>

            <p class="text-sm font-medium text-gray-500 italic text-center leading-relaxed mb-10">
                {{ __('Par mesure de sécurité GDI, veuillez confirmer votre identité en saisissant votre mot de passe secret. Cette action entraînera la purge immédiate de vos données AgriBénin Géo.') }}
            </p>

            <!-- CHAMP MOT DE PASSE -->
            <div class="max-w-md mx-auto space-y-4">
                <label for="password" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic leading-none">
                    {{ __('Confirmation du code secret') }}
                </label>
                
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-red-600 transition">
                        <i class="fa fa-shield-keyhole text-xs"></i>
                    </div>
                    <input 
                        id="password"
                        name="password"
                        type="password"
                        class="w-full pl-12 pr-6 py-5 rounded-2xl bg-red-50/30 border-2 border-red-50 focus:border-red-600 focus:bg-white focus:ring-0 font-black text-slate-700 transition duration-300"
                        placeholder="{{ __('Votre mot de passe') }}"
                    />
                </div>

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-[10px] font-bold uppercase italic text-red-500 text-center" />
            </div>

            <!-- BOUTONS D'ACTION -->
            <div class="mt-16 flex flex-col sm:flex-row justify-center items-center gap-6">
                <button type="button" x-on:click="$dispatch('close')" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 hover:text-slate-900 transition">
                    {{ __('Annuler l\'opération') }}
                </button>

                <button type="submit" class="bg-red-600 text-white px-10 py-5 rounded-2xl font-black uppercase text-xs tracking-widest shadow-2xl hover:bg-black transition-all active:scale-95 transform">
                    {{ __('Détruire le compte') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>