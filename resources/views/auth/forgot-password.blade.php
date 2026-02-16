<x-guest-layout>
    <!-- 
        AGRIBENIN GÉO - PORTAIL DE RÉCUPÉRATION (VERSION ÉLITE)
        Design : High-End SaaS / Split-Screen
        Focus : Sizing Normalisé & Sécurité GDI
    -->

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

    <style>
        .auth-container { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fff; }
        
        /* Inputs Raffinés (Taille Normale) */
        .input-gate { 
            width: 100%; padding: 16px 22px; border-radius: 1.2rem; 
            background: #f8fafc; border: 2px solid #f1f5f9; 
            font-weight: 700; font-size: 14px; transition: all 0.3s;
            color: #0f172a;
        }
        .input-gate:focus { border-color: #16920c; background: white; outline: none; box-shadow: 0 10px 20px -5px rgba(22, 146, 12, 0.1); }

        /* Bouton Élite */
        .btn-gate { 
            background: #0f172a; color: white; padding: 18px; border-radius: 1.2rem; 
            font-weight: 900; text-transform: uppercase; letter-spacing: 0.15em; 
            font-size: 11px; transition: all 0.3s; width: 100%;
            display: flex; align-items: center; justify-content: center;
        }
        .btn-gate:hover { background: #16920c; transform: translateY(-3px); box-shadow: 0 15px 30px rgba(22, 146, 12, 0.2); }

        /* Panneau Visuel GDI */
        .visual-side {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.95)), url('https://images.unsplash.com/photo-1558494949-ef010cbdcc51?q=80&w=1200');
            background-size: cover; background-position: center;
        }
        .img-zoom-pro { cursor: zoom-in; transition: transform 0.6s; }
        .img-zoom-pro:hover { transform: scale(1.05); }

        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-blur: 15px; border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>

    <div class="auth-container min-h-screen flex flex-col lg:flex-row overflow-hidden">
        
        <!-- ==========================================
             COLONNE GAUCHE : FORMULAIRE (55%)
             ========================================== -->
        <main class="w-full lg:w-[55%] flex flex-col justify-center p-8 md:p-24 bg-white relative">
            
            <div class="max-w-md mx-auto w-full animate__animated animate__fadeIn">
                
                <!-- Logo & Retour -->
                <div class="mb-16 flex items-center justify-between">
                    <a href="/" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-white shadow-lg transition group-hover:rotate-12">
                            <i class="fa fa-leaf"></i>
                        </div>
                        <span class="text-2xl font-black text-slate-800 tracking-tighter uppercase italic leading-none">AgriBénin</span>
                    </a>
                    <a href="{{ route('login') }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-green-600 transition">
                        <i class="fa fa-arrow-left mr-2"></i> Retour au login
                    </a>
                </div>

                <!-- Page Title -->
                <header class="mb-10">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tighter uppercase italic leading-none">Accès <br><span class="text-green-600">Perdu ?</span></h2>
                    <p class="text-gray-400 font-bold text-[11px] uppercase tracking-[0.3em] mt-6 italic leading-relaxed">
                        {{ __('Aucun souci. Renseignez votre adresse identifiée et nous vous enverrons un lien de synchronisation par satellite.') }}
                    </p>
                </header>

                <!-- Session Status (Notification de succès) -->
                @if (session('status'))
                    <div class="mb-8 p-6 bg-green-50 rounded-2xl border border-green-100 flex items-center animate__animated animate__pulse">
                        <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg">
                            <i class="fa fa-paper-plane text-xs"></i>
                        </div>
                        <p class="text-xs font-bold text-green-800 leading-relaxed italic">
                            {{ session('status') }}
                        </p>
                    </div>
                @endif

                <!-- FORMULAIRE DE RÉCUPÉRATION -->
                <form method="POST" action="{{ route('password.email') }}" class="space-y-8">
                    @csrf

                    <!-- EMAIL -->
                    <div class="space-y-3">
                        <label for="email" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">Adresse identifiée au réseau</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-green-600 transition">
                                <i class="fa fa-at text-xs"></i>
                            </div>
                            <input id="email" type="email" name="email" :value="old('email')" required autofocus
                                   class="input-gate pl-12" placeholder="votre@email.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-bold uppercase italic text-red-500" />
                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="pt-4">
                        <button type="submit" class="btn-gate shadow-2xl shadow-green-100/50">
                            {{ __('Générer le lien GDI') }} <i class="fa fa-satellite-dish ml-3 text-[10px]"></i>
                        </button>
                    </div>
                </form>

                <!-- Help Note -->
                <div class="mt-16 p-8 bg-slate-50 rounded-[2rem] border border-slate-100">
                    <h5 class="text-[10px] font-black text-slate-800 uppercase tracking-widest mb-3 italic">Besoin d'aide pro ?</h5>
                    <p class="text-[11px] text-gray-500 leading-relaxed font-medium italic">
                        Si vous ne recevez pas l'email sous 5 minutes, vérifiez vos spams ou contactez la centrale AgriBénin au <span class="text-green-600 font-black">+(229) 96 55 04 55</span>.
                    </p>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="absolute bottom-8 left-0 right-0 px-8 flex justify-between items-center text-slate-200">
                <p class="text-[9px] font-black uppercase tracking-[0.3em]">Sentinel Identity Protocol</p>
                <div class="flex space-x-4 opacity-20 grayscale">
                    <img src="https://www.fedapay.com/assets/img/logo.png" class="h-3">
                    <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-3">
                </div>
            </div>
        </main>

        <!-- ==========================================
             COLONNE DROITE : VISUEL & STORYTELLING (45%)
             ========================================== -->
        <section class="hidden lg:flex lg:w-[45%] visual-side relative flex-col justify-between p-16 text-white overflow-hidden border-l-8 border-amber-400">
            
            <!-- Top Tag -->
            <div class="relative z-10 flex justify-end">
                <div class="glass-card px-6 py-2.5 rounded-2xl border border-white/10 flex items-center space-x-4">
                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                    <span class="text-[9px] font-black text-white uppercase tracking-[0.4em]">Mode Sécurisé Activé</span>
                </div>
            </div>

            <!-- Middle Text -->
            <div class="relative z-10 animate__animated animate__fadeInRight">
                <h3 class="text-6xl font-black uppercase italic leading-[0.9] tracking-tighter mb-8">
                    Sécurité <br><span class="text-amber-400">Maximale.</span>
                </h3>
                <p class="text-xl font-medium italic opacity-80 leading-relaxed max-w-md border-r-4 border-amber-400 pr-8">
                    "Nous utilisons des protocoles de chiffrement de bout en bout pour protéger l'accès à vos revenus et à vos parcelles."
                </p>
                
                <div class="mt-12 flex space-x-12 opacity-50">
                    <div>
                        <p class="text-3xl font-black italic text-green-500">256-bit</p>
                        <p class="text-[8px] font-bold uppercase tracking-widest mt-1">Chiffrement</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black italic text-amber-500">BJ-HQ</p>
                        <p class="text-[8px] font-bold uppercase tracking-widest mt-1">Serveur Local</p>
                    </div>
                </div>
            </div>

            <!-- Lightbox Zoom Image -->
            <div class="absolute inset-0 z-0">
                <a href="https://images.unsplash.com/photo-1558494949-ef010cbdcc51?q=80&w=1200" data-fancybox="visual" data-caption="Infrastructure de sécurité AgriBénin">
                    <div class="w-full h-full img-zoom-pro"></div>
                </a>
            </div>

            <!-- Bottom Note -->
            <div class="relative z-10 text-white/20 text-[9px] font-black uppercase tracking-[0.4em]">
                GDI Sentinel Identity Network v4.2
            </div>

            <!-- Gradient Layer -->
            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-60"></div>
        </section>
    </div>

    <!-- SCRIPTS FANCYBOX -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {});
    </script>
</x-guest-layout>