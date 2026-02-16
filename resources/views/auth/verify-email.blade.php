<x-guest-layout>
    <!-- 
        PAGE : PROTOCOLE DE CERTIFICATION D'IDENTITÉ
        Design : Sécurisé / Institutionnel 
        But : Bloquer l'accès tant que l'email n'est pas validé (Anti-Bot & Anti-Arnaque)
    -->

    <div class="space-y-8">
        <!-- ICÔNE DE SÉCURITÉ ANIMÉE -->
        <div class="flex justify-center">
            <div class="relative">
                <div class="w-20 h-20 bg-green-50 rounded-[2rem] flex items-center justify-center text-green-600 shadow-inner">
                    <i class="fa fa-envelope-circle-check text-3xl animate__animated animate__tada animate__infinite"></i>
                </div>
                <div class="absolute -top-2 -right-2 w-6 h-6 bg-amber-500 rounded-lg flex items-center justify-center text-white text-[10px] shadow-lg">
                    <i class="fa fa-shield-halved"></i>
                </div>
            </div>
        </div>

        <!-- TEXTE D'EXPLICATION GDI -->
        <div class="text-center space-y-4">
            <h3 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Certification <span class="text-green-600">en attente</span>
            </h3>
            <div class="h-1 w-12 bg-green-600 mx-auto rounded-full"></div>
            <p class="text-gray-500 text-sm font-medium italic leading-relaxed px-4">
                {{ __('Pour sécuriser les transactions Mobile Money et protéger les parcelles GPS de nos agriculteurs, nous devons certifier votre identité numérique.') }}
            </p>
            <div class="p-4 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-tight">
                    {{ __('Un lien de validation vient d\'être envoyé sur votre messagerie. Veuillez cliquer sur ce lien pour débloquer votre accès au réseau GDI.') }}
                </p>
            </div>
        </div>

        <!-- ALERT DE SUCCÈS D'ENVOI -->
        @if (session('status') == 'verification-link-sent')
            <div class="p-4 bg-green-600 rounded-2xl shadow-xl shadow-green-100 animate__animated animate__fadeInUp">
                <p class="text-[10px] font-black text-white uppercase tracking-widest text-center flex items-center justify-center">
                    <i class="fa fa-paper-plane mr-2"></i> {{ __('Nouveau lien de sécurité transmis !') }}
                </p>
            </div>
        @endif

        <!-- ACTIONS DU PROTOCOLE -->
        <div class="space-y-4 pt-6">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn-gate w-full shadow-2xl shadow-green-100 group">
                    <span>{{ __('Renvoyer le lien de certification') }}</span>
                    <i class="fa fa-sync ml-3 group-hover:rotate-180 transition-transform duration-700"></i>
                </button>
            </form>

            <div class="flex items-center justify-between px-2">
                <!-- Lien vers le profil pour vérifier les infos -->
                <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest">
                    Vérification Sentinel v4.2
                </p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[10px] font-black text-red-500 uppercase tracking-widest hover:underline decoration-2 underline-offset-4">
                        {{ __('Annuler et quitter') }}
                    </button>
                </form>
            </div>
        </div>

        <!-- NOTE DE RÉASSURANCE -->
        <div class="mt-10 pt-8 border-t border-slate-50 flex items-center space-x-4 opacity-50 grayscale">
            <i class="fa fa-fingerprint text-2xl text-slate-400"></i>
            <p class="text-[8px] font-bold text-slate-500 uppercase leading-tight tracking-widest">
                Chaque compte est audité pour prévenir <br>le vol d'identité et les fraudes bancaires.
            </p>
        </div>
    </div>
</x-guest-layout>