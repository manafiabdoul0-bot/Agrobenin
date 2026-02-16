<section class="animate__animated animate__fadeIn">
    <header class="mb-10">
        <div class="flex items-center space-x-4 mb-4">
            <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 shadow-inner">
                <i class="fa fa-id-card text-xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                    {{ __('Informations Personnelles') }}
                </h2>
                <p class="mt-2 text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] italic">
                    {{ __("Gérez votre identité numérique sur la plateforme.") }}
                </p>
            </div>
        </div>
        <div class="h-1 w-20 bg-green-600 rounded-full"></div>
    </header>

    <!-- Formulaire de renvoi de vérification (caché) -->
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-10 space-y-8">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- NOM COMPLET -->
            <div class="space-y-3">
                <label for="name" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                    {{ __('Nom complet ou Entreprise') }}
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-green-600 transition">
                        <i class="fa fa-user text-xs"></i>
                    </div>
                    <input id="name" name="name" type="text" 
                        class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-green-600 focus:bg-white focus:ring-0 font-bold text-slate-700 transition duration-300 shadow-inner" 
                        value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                </div>
                <x-input-error class="mt-2 text-[10px] font-bold uppercase italic" :messages="$errors->get('name')" />
            </div>

            <!-- TÉLÉPHONE (AJOUTÉ POUR LE PROJET BÉNIN) -->
            <div class="space-y-3">
                <label for="phone" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                    {{ __('Numéro Mobile Money (WhatsApp)') }}
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-green-600 transition">
                        <i class="fa fa-phone text-xs"></i>
                    </div>
                    <input id="phone" name="phone" type="text" 
                        class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-green-600 focus:bg-white focus:ring-0 font-black text-green-700 transition duration-300 shadow-inner" 
                        value="{{ old('phone', $user->phone) }}" required placeholder="ex: 22996000000" />
                </div>
                <x-input-error class="mt-2 text-[10px] font-bold uppercase italic" :messages="$errors->get('phone')" />
            </div>
        </div>

        <!-- EMAIL -->
        <div class="space-y-3">
            <label for="email" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">
                {{ __('Adresse Email Professionnelle') }}
            </label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-green-600 transition">
                    <i class="fa fa-envelope text-xs"></i>
                </div>
                <input id="email" name="email" type="email" 
                    class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-green-600 focus:bg-white focus:ring-0 font-bold text-slate-700 transition duration-300 shadow-inner" 
                    value="{{ old('email', $user->email) }}" required autocomplete="username" />
            </div>
            <x-input-error class="mt-2 text-[10px] font-bold uppercase italic" :messages="$errors->get('email')" />

            <!-- GESTION DE LA VÉRIFICATION EMAIL -->
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-amber-50 rounded-2xl border border-amber-100 flex items-center justify-between animate__animated animate__headShake">
                    <div class="flex items-center text-amber-700 text-xs font-bold italic">
                        <i class="fa fa-exclamation-circle mr-3"></i>
                        {{ __('Votre adresse email n\'est pas encore certifiée.') }}
                    </div>

                    <button form="send-verification" class="text-[9px] font-black uppercase tracking-widest bg-amber-500 text-white px-4 py-2 rounded-xl hover:bg-amber-600 shadow-lg transition">
                        {{ __('Renvoyer le code') }}
                    </button>
                </div>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-3 font-bold text-[10px] text-green-600 uppercase tracking-widest italic text-center">
                        {{ __('Un nouveau lien de certification a été envoyé.') }}
                    </p>
                @endif
            @endif
        </div>

        <!-- PIED DE FORMULAIRE (ACTIONS) -->
        <div class="flex items-center justify-between pt-8 border-t border-slate-50 mt-10">
            <div class="flex items-center text-slate-400">
                <i class="fa fa-shield-halved text-lg mr-3"></i>
                <p class="text-[9px] font-bold uppercase tracking-widest leading-tight">
                    Données protégées par <br>le protocole AgriBénin GDI
                </p>
            </div>

            <div class="flex items-center gap-6">
                <!-- Message de succès temporaire Alpine.js -->
                @if (session('status') === 'profile-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                        class="text-[10px] font-black text-green-600 uppercase tracking-widest italic"
                    ><i class="fa fa-check-double mr-2"></i> {{ __('Profil synchronisé.') }}</p>
                @endif

                <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-2xl hover:bg-green-700 transition-all active:scale-95 transform">
                    {{ __('Mettre à jour') }}
                </button>
            </div>
        </div>
    </form>
</section>