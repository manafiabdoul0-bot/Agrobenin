<x-guest-layout>
    <!-- 
        PAGE : PROTOCOLE DE RESTAURATION DES ACCÈS GDI
        Design : Fintech / Haute Sécurité 
        Sizing : Normalisé (SaaS Style)
    -->

    <div class="space-y-8">
        <!-- 1. ENTÊTE DE SÉCURITÉ -->
        <div class="flex items-center space-x-5 mb-10">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 shadow-inner">
                <i class="fa fa-key-skeleton text-2xl animate__animated animate__rotateIn"></i>
            </div>
            <div>
                <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                    Nouveaux <span class="text-amber-500">Accès</span>
                </h2>
                <p class="mt-2 text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none italic">
                    Réinitialisation du code secret GDI
                </p>
            </div>
        </div>

        <!-- 2. NOTE DE VIGILANCE (ANTI-ARNAQUE) -->
        <div class="p-6 bg-slate-900 rounded-[2rem] shadow-2xl relative overflow-hidden group">
            <div class="relative z-10 space-y-3">
                <h4 class="text-amber-400 font-black uppercase text-[10px] tracking-widest italic flex items-center">
                    <i class="fa fa-shield-halved mr-2"></i> Protection des actifs
                </h4>
                <p class="text-gray-400 text-xs font-medium leading-relaxed italic">
                    {{ __('Choisissez un mot de passe complexe. Ce code protège l\'accès à votre inventaire et à vos transactions financières MoMo.') }}
                </p>
            </div>
            <i class="fa fa-lock absolute -bottom-8 -right-8 text-8xl text-white/5 transform rotate-12 transition group-hover:rotate-0 duration-1000"></i>
        </div>

        <!-- 3. FORMULAIRE DE RÉINITIALISATION -->
        <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
            @csrf

            <!-- Token de réinitialisation (Caché) -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- ADRESSE EMAIL (Lecture seule pour la sécurité) -->
            <div class="space-y-2">
                <label for="email" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                    {{ __('Identifiant de compte (Email)') }}
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300">
                        <i class="fa fa-envelope text-xs"></i>
                    </div>
                    <input id="email" type="email" name="email" 
                        class="input-gate pl-12 bg-slate-50 opacity-70 cursor-not-allowed font-bold" 
                        value="{{ old('email', $request->email) }}" required readonly />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-bold uppercase text-red-500 italic" />
            </div>

            <!-- NOUVEAU MOT DE PASSE -->
            <div class="space-y-2">
                <label for="password" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                    {{ __('Nouveau mot de passe secret') }}
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-green-600 transition">
                        <i class="fa fa-lock text-xs"></i>
                    </div>
                    <input id="password" type="password" name="password" 
                        class="input-gate pl-12" 
                        placeholder="••••••••••••"
                        required autocomplete="new-password" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-[10px] font-bold uppercase text-red-500 italic" />
            </div>

            <!-- CONFIRMATION DU MOT DE PASSE -->
            <div class="space-y-2">
                <label for="password_confirmation" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                    {{ __('Confirmation du code') }}
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-green-600 transition">
                        <i class="fa fa-check-double text-xs"></i>
                    </div>
                    <input id="password_confirmation" type="password" name="password_confirmation" 
                        class="input-gate pl-12" 
                        placeholder="Confirmer le code"
                        required autocomplete="new-password" />
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-[10px] font-bold uppercase text-red-500 italic" />
            </div>

            <!-- BOUTON DE VALIDATION -->
            <div class="pt-6">
                <button type="submit" class="btn-gate w-full shadow-2xl shadow-green-100 group">
                    <span>{{ __('Mettre à jour mes accès') }}</span>
                    <i class="fa fa-shield-check ml-3 group-hover:scale-110 transition"></i>
                </button>
            </div>
        </form>

        <!-- 4. FOOTER DE RÉASSURANCE -->
        <div class="mt-12 pt-8 border-t border-slate-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                        <i class="fa fa-fingerprint text-sm"></i>
                    </div>
                    <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest leading-tight">
                        Système de sécurité <br>Sentinel GDI v4.2
                    </p>
                </div>
                <img src="https://www.fedapay.com/assets/img/logo.png" class="h-3 grayscale opacity-30">
            </div>
        </div>
    </div>
</x-guest-layout>