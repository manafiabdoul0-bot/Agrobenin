<x-guest-layout>
    <!-- 
        AGRIBENIN GÉO - SAS DE SÉCURITÉ CRITIQUE (VERSION ÉLITE)
        Design : High-End SaaS / Split-Screen
        Focus : Sizing Normalisé, Protection des données MoMo & GDI
    -->

    <!-- CHARGEMENT DES RESSOURCES PRO -->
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
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.95)), url('https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=1200');
            background-size: cover; background-position: center;
        }
        .img-zoom-pro { cursor: zoom-in; transition: transform 0.6s; }
        .img-zoom-pro:hover { transform: scale(1.05); }

        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-blur: 15px; border: 1px solid rgba(255, 255, 255, 0.1); }
        .alert-shield { background: #fef2f2; border: 1px solid #fee2e2; border-radius: 1.5rem; padding: 20px; }
    </style>

    <div class="auth-container min-h-screen flex flex-col lg:flex-row overflow-hidden">
        
        <!-- ==========================================
             COLONNE GAUCHE : FORMULAIRE (55%)
             ========================================== -->
        <main class="w-full lg:w-[55%] flex flex-col justify-center p-8 md:p-24 bg-white relative">
            
            <div class="max-w-md mx-auto w-full animate__animated animate__fadeIn">
                
                <!-- Logo & Context -->
                <div class="mb-16 flex items-center justify-between">
                    <a href="/" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-white shadow-lg transition group-hover:rotate-12">
                            <i class="fa fa-leaf"></i>
                        </div>
                        <span class="text-2xl font-black text-slate-800 tracking-tighter uppercase italic leading-none">AgriBénin</span>
                    </a>
                </div>

                <!-- Page Title -->
                <header class="mb-10">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-2 h-8 bg-red-600 rounded-full"></div>
                        <h2 class="text-4xl font-black text-slate-900 tracking-tighter uppercase italic leading-none">Zone <br><span class="text-red-600">Sécurisée</span></h2>
                    </div>
                    <p class="text-gray-400 font-bold text-[11px] uppercase tracking-[0.3em] mt-6 italic leading-relaxed">
                        {{ __('Il s\'agit d\'une zone sécurisée de l\'application. Veuillez confirmer votre mot de passe avant de continuer.') }}
                    </p>
                </header>

                <!-- Information Box -->
                <div class="alert-shield mb-10 flex items-start space-x-4">
                    <i class="fa fa-user-shield text-red-600 text-xl mt-1"></i>
                    <div>
                        <h4 class="text-[10px] font-black uppercase text-red-700 tracking-widest mb-1">Vérification requise</h4>
                        <p class="text-[11px] text-red-600/70 font-medium italic leading-relaxed">
                            Bonjour {{ Auth::user()->name ?? 'Utilisateur' }}, pour protéger vos revenus MoMo et vos parcelles, nous devons vérifier que c'est bien vous.
                        </p>
                    </div>
                </div>

                <!-- FORMULAIRE DE CONFIRMATION -->
                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-8" x-data="{ showPass: false }">
                    @csrf

                    <!-- PASSWORD -->
                    <div class="space-y-3">
                        <label for="password" class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic">Code secret de session</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-red-600 transition">
                                <i class="fa fa-key text-xs"></i>
                            </div>
                            <input id="password" :type="showPass ? 'text' : 'password'" name="password" required autocomplete="current-password"
                                   class="input-gate pl-12 pr-14" placeholder="••••••••••••">
                            
                            <!-- Toggle Visibility -->
                            <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-300 hover:text-red-600 transition">
                                <i class="fa" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-[10px] font-bold uppercase italic text-red-500" />
                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="pt-4">
                        <button type="submit" class="btn-gate shadow-2xl shadow-red-100">
                            {{ __('Déverrouiller l\'accès') }} <i class="fa fa-shield-check ml-3 text-[10px]"></i>
                        </button>
                    </div>
                </form>

                <!-- Help Note -->
                <div class="mt-12 text-center">
                    <a href="{{ route('dashboard') }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-slate-900 transition tracking-widest">
                        Annuler et retourner au tableau de bord
                    </a>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="absolute bottom-8 left-0 right-0 px-8 flex justify-between items-center text-slate-200">
                <p class="text-[9px] font-black uppercase tracking-[0.3em]">GDI Sentinel Auth Protocol</p>
                <div class="flex items-center space-x-4 opacity-20 grayscale">
                    <img src="https://www.fedapay.com/assets/img/logo.png" class="h-3">
                    <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-3">
                </div>
            </div>
        </main>

        <!-- ==========================================
             COLONNE DROITE : VISUEL ÉLITE (IMMERSION)
             ========================================== -->
        <section class="hidden lg:flex flex-1 visual-side relative flex-col justify-between p-16 text-white overflow-hidden border-l-8 border-red-600">
            
            <!-- Top Tag -->
            <div class="relative z-10 flex justify-end">
                <div class="glass-card px-6 py-2.5 rounded-2xl border border-white/10 flex items-center space-x-4">
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                    <span class="text-[9px] font-black text-white uppercase tracking-[0.4em]">Accès Restreint</span>
                </div>
            </div>

            <!-- Middle Text -->
            <div class="relative z-10 animate__animated animate__fadeInRight">
                <h3 class="text-6xl font-black uppercase italic leading-[0.9] tracking-tighter mb-8 italic">
                    Sécurité <br><span class="text-red-500 underline decoration-4 underline-offset-8">GDI Sentinel.</span>
                </h3>
                <p class="text-xl font-medium italic opacity-80 leading-relaxed max-w-md border-r-4 border-red-500 pr-8">
                    "Nous protégeons vos données de géolocalisation et vos transactions financières avec les plus hauts standards de chiffrement."
                </p>
                
                <div class="mt-12 flex space-x-12 opacity-50">
                    <div class="flex items-center space-x-4">
                        <i class="fa fa-fingerprint text-4xl text-green-500"></i>
                        <div>
                            <p class="text-2xl font-black italic">KYC</p>
                            <p class="text-[8px] font-bold uppercase tracking-widest leading-none mt-1">Verified</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lightbox Zoom Image -->
            <div class="absolute inset-0 z-0">
                <a href="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=1200" data-fancybox="visual-security" data-caption="Système de protection des données AgriBénin">
                    <div class="w-full h-full img-zoom-pro"></div>
                </a>
            </div>

            <!-- Bottom Note -->
            <div class="relative z-10 text-white/20 text-[9px] font-black uppercase tracking-[0.4em] italic">
                Data Protection Law - Republic of Benin
            </div>

            <!-- Gradient Layer -->
            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-70"></div>
        </section>
    </div>

    <!-- SCRIPTS FANCYBOX -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {});
    </script>
</x-guest-layout>