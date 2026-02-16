<section class="animate__animated animate__fadeIn">
    <!-- ==========================================
         HEADER DE SECTION SÉCURITÉ
         ========================================== -->
    <header class="mb-12">
        <div class="flex items-center space-x-5 mb-5">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 shadow-inner">
                <i class="fa fa-shield-halved text-2xl"></i>
            </div>
            <div>
                <h2 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                    {{ __('Clés d\'Accès & Sécurité') }}
                </h2>
                <p class="mt-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.4em] italic leading-none">
                    {{ __("Protégez vos revenus et vos données de traçabilité.") }}
                </p>
            </div>
        </div>
        <div class="h-1 w-24 bg-amber-500 rounded-full"></div>
    </header>

    <!-- ==========================================
         PANEL D'INFORMATION (LOOK PRO)
         ========================================== -->
    <div class="mb-12 p-8 bg-slate-900 rounded-[2.5rem] shadow-2xl relative overflow-hidden group">
        <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <h4 class="text-amber-400 font-black uppercase text-xs tracking-widest italic">Protocole de robustesse</h4>
                <p class="text-gray-400 text-xs font-medium leading-relaxed italic">
                    Pour garantir l'intégrité de votre compte AgriBénin, votre mot de passe doit être complexe. Un code robuste empêche tout accès non autorisé à vos transactions Mobile Money.
                </p>
            </div>
            <div class="flex flex-col space-y-3">
                <div class="flex items-center space-x-3 text-[9px] font-black uppercase text-green-400">
                    <i class="fa fa-check-circle"></i> <span>Minimum 8 caractères</span>
                </div>
                <div class="flex items-center space-x-3 text-[9px] font-black uppercase text-green-400">
                    <i class="fa fa-check-circle"></i> <span>Chiffres & Symboles</span>
                </div>
                <div class="flex items-center space-x-3 text-[9px] font-black uppercase text-slate-500">
                    <i class="fa fa-circle"></i> <span>Majuscules/Minuscules</span>
                </div>
            </div>
        </div>
        <i class="fa fa-key absolute -bottom-10 -right-10 text-[12rem] text-white/5 transform -rotate-12 group-hover:rotate-0 transition duration-1000"></i>
    </div>

    <!-- ==========================================
         FORMULAIRE DE MISE À JOUR (STYLE ELITE)
         ========================================== -->
    <form method="post" action="{{ route('password.update') }}" class="space-y-8" x-data="{ showOld: false, showNew: false }">
        @csrf
        @method('put')

        <!-- MOT DE PASSE ACTUEL -->
        <div class="space-y-3">
            <label for="update_password_current_password" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                {{ __('Mot de passe actuel') }}
            </label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-amber-500 transition">
                    <i class="fa fa-lock-open text-xs"></i>
                </div>
                <input id="update_password_current_password" name="current_password" 
                    :type="showOld ? 'text' : 'password'"
                    class="w-full pl-12 pr-14 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 focus:bg-white focus:ring-0 font-bold text-slate-700 transition duration-300 shadow-inner" 
                    autocomplete="current-password" />
                
                <!-- Toggle Visibility -->
                <button type="button" @click="showOld = !showOld" class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-300 hover:text-amber-500 transition">
                    <i class="fa" :class="showOld ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-[10px] font-bold uppercase italic text-red-500" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- NOUVEAU MOT DE PASSE -->
            <div class="space-y-3">
                <label for="update_password_password" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                    {{ __('Nouveau code secret') }}
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-green-600 transition">
                        <i class="fa fa-key text-xs"></i>
                    </div>
                    <input id="update_password_password" name="password" 
                        :type="showNew ? 'text' : 'password'"
                        class="w-full pl-12 pr-14 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-green-600 focus:bg-white focus:ring-0 font-bold text-slate-700 transition duration-300 shadow-inner" 
                        autocomplete="new-password" />
                    
                    <button type="button" @click="showNew = !showNew" class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-300 hover:text-green-600 transition">
                        <i class="fa" :class="showNew ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-[10px] font-bold uppercase italic text-red-500" />
            </div>

            <!-- CONFIRMATION -->
            <div class="space-y-3">
                <label for="update_password_password_confirmation" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                    {{ __('Confirmation GDI') }}
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-green-600 transition">
                        <i class="fa fa-check-double text-xs"></i>
                    </div>
                    <input id="update_password_password_confirmation" name="password_confirmation" type="password" 
                        class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-green-600 focus:bg-white focus:ring-0 font-bold text-slate-700 transition duration-300 shadow-inner" 
                        autocomplete="new-password" />
                </div>
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-[10px] font-bold uppercase italic text-red-500" />
            </div>
        </div>

        <!-- ACTIONS & NOTIFICATIONS -->
        <div class="flex items-center justify-between pt-8 border-t border-slate-50 mt-10">
            <div class="flex items-center space-x-3 text-slate-400">
                <i class="fa fa-fingerprint text-2xl"></i>
                <p class="text-[9px] font-black uppercase tracking-widest leading-tight">
                    Double authentification <br>recommandée via mobile
                </p>
            </div>

            <div class="flex items-center gap-6">
                <!-- Succès Alpine JS (Lien avec ton SweetAlert du Layout) -->
                @if (session('status') === 'password-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 4000)"
                        class="text-[10px] font-black text-amber-600 uppercase tracking-[0.2em] italic"
                    ><i class="fa fa-shield-check mr-2"></i> {{ __('Clés synchronisées.') }}</p>
                @endif

                <button type="submit" class="bg-gray-900 text-white px-10 py-5 rounded-2xl font-black uppercase text-xs tracking-widest shadow-2xl hover:bg-amber-500 hover:text-black transition-all active:scale-95 transform">
                    {{ __('Mettre à jour la sécurité') }}
                </button>
            </div>
        </div>
    </form>
</section>