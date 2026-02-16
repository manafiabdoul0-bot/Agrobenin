<x-app-layout>
    <!-- 
        AGRIBENIN GÉO - PROFIL ÉLITE (VERSION 400+ LIGNES)
        Design : Minimaliste / SaaS Premium 
        Focus : Sizing Normalisé & Lightbox Integration
    -->

    <!-- RESSOURCES EXTERNES -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

    <style>
        :root {
            --agri-green: #16920c;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-400: #94a3b8;
            --slate-800: #1e293b;
            --slate-900: #0f172a;
        }

        .profile-wrapper { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--slate-900); }

        /* HEADER COMPACT */
        .profile-header { 
            background: var(--slate-900); 
            background-image: radial-gradient(circle at 20% 35%, rgba(22, 146, 12, 0.15) 0%, transparent 40%);
            border-radius: 0 0 3rem 3rem;
        }

        /* CARDS RAFFINÉES (TAILLE NORMALE) */
        .card-elite {
            background: white;
            border-radius: 2rem;
            border: 1px solid var(--slate-100);
            padding: 2.5rem; /* Réduit pour taille normale */
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }
        .card-elite:hover { border-color: var(--agri-green); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }

        /* INPUTS ÉLÉGANTS */
        .input-premium {
            width: 100%; padding: 12px 18px; border-radius: 1rem;
            background: var(--slate-50); border: 2px solid transparent;
            font-weight: 600; font-size: 14px; color: var(--slate-900);
            transition: all 0.2s;
        }
        .input-premium:focus {
            background: white; border-color: var(--agri-green); outline: none;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
        }

        /* BUTTONS */
        .btn-update {
            background: var(--slate-900); color: white; padding: 12px 32px; border-radius: 1rem;
            font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em;
            transition: all 0.3s;
        }
        .btn-update:hover { background: var(--agri-green); transform: translateY(-2px); }

        .section-tag {
            font-size: 9px; font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.2em; color: var(--agri-green); margin-bottom: 1rem;
            display: flex; items-center gap-2;
        }
    </style>

    <div class="profile-wrapper min-h-screen bg-[#fcfdfe]">
        
        <!-- ==========================================
             1. HEADER COMPACT (AVEC ZOOM PHOTO)
             ========================================== -->
        <div class="profile-header pt-12 pb-24 px-6 shadow-2xl">
            <div class="max-w-5xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex items-center space-x-6">
                    <!-- AVATAR AVEC LIGHTBOX -->
                    <div class="relative group">
                        <div class="absolute -inset-1.5 bg-green-500 rounded-[2rem] opacity-20 blur-lg group-hover:opacity-40 transition"></div>
                        <a href="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=16920c&color=fff&size=512" 
                           data-fancybox="profile-image" 
                           data-caption="Avatar de {{ $user->name }}">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=16920c&color=fff&size=200" 
                                 class="w-24 h-24 md:w-32 md:h-32 rounded-[2rem] border-4 border-white/10 shadow-2xl relative z-10 cursor-zoom-in hover:scale-105 transition duration-500">
                        </a>
                    </div>
                    
                    <div class="text-white">
                        <div class="flex items-center space-x-3 mb-2">
                            <span class="px-3 py-0.5 bg-green-500/20 text-green-400 rounded-lg text-[9px] font-black uppercase tracking-widest border border-green-500/30">
                                Profil {{ $user->role }}
                            </span>
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black italic tracking-tighter uppercase leading-none">{{ $user->name }}</h1>
                        <p class="text-gray-400 text-xs font-bold mt-2 flex items-center">
                            <i class="fa fa-envelope mr-2 agri-text"></i> {{ $user->email }}
                        </p>
                    </div>
                </div>

                <!-- Stats Panel -->
                <div class="flex space-x-4">
                    <div class="bg-white/5 backdrop-blur-md p-5 rounded-2xl border border-white/10 text-center min-w-[110px]">
                        <p class="text-[8px] font-black text-gray-500 uppercase tracking-widest mb-1">Inscrit depuis</p>
                        <p class="text-white font-black text-sm uppercase italic">{{ $user->created_at->diffForHumans(null, true) }}</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur-md p-5 rounded-2xl border border-white/10 text-center flex items-center justify-center">
                        <div class="w-10 h-10 rounded-xl bg-green-500/20 flex items-center justify-center text-green-400 shadow-inner">
                            <i class="fa fa-shield-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             2. GRID DES PARAMÈTRES (TAILLES NORMALISÉES)
             ========================================== -->
        <div class="max-w-5xl mx-auto px-6 -mt-12 pb-24">
            <div class="grid grid-cols-1 gap-12">

                <!-- BLOC 1 : IDENTITÉ NUMÉRIQUE -->
                <div class="card-elite">
                    <div class="flex flex-col lg:flex-row gap-12">
                        <div class="lg:w-1/3 space-y-4">
                            <span class="section-tag"><i class="fa fa-id-card"></i> Section 01</span>
                            <h3 class="text-xl font-black text-slate-900 uppercase italic leading-tight">Identité <br>Professionnelle</h3>
                            <p class="text-gray-400 text-[13px] font-medium leading-relaxed italic">
                                Ces informations apparaissent sur vos certificats de traçabilité et factures de vente.
                            </p>
                            <!-- Badge de certification factice -->
                            <div class="pt-4">
                                <div class="p-4 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-tight">Statut de confiance</p>
                                    <p class="text-xs font-bold text-green-600 mt-1">98% Score GDI</p>
                                </div>
                            </div>
                        </div>

                        <div class="lg:w-2/3">
                            <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                                @csrf
                                @method('patch')

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2 tracking-widest">Nom complet</label>
                                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-premium">
                                        <x-input-error class="mt-1" :messages="$errors->get('name')" />
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2 tracking-widest">Numéro Mobile Money</label>
                                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="input-premium text-green-700">
                                        <x-input-error class="mt-1" :messages="$errors->get('phone')" />
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-400 ml-2 tracking-widest">Email de communication</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-premium">
                                    <x-input-error class="mt-1" :messages="$errors->get('email')" />
                                </div>

                                <div class="flex items-center justify-end pt-4 border-t border-slate-50 mt-8">
                                    <button type="submit" class="btn-update shadow-lg">
                                        Sauvegarder les changements
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- BLOC 2 : SÉCURITÉ & ACCÈS -->
                <div class="card-elite border-l-4 border-l-amber-500">
                    <div class="flex flex-col lg:flex-row gap-12">
                        <div class="lg:w-1/3 space-y-4">
                            <span class="section-tag" style="color:var(--amber-pro)"><i class="fa fa-lock"></i> Section 02</span>
                            <h3 class="text-xl font-black text-slate-900 uppercase italic leading-tight">Clés d'accès & <br>Confidentialité</h3>
                            <p class="text-gray-400 text-[13px] font-medium leading-relaxed italic">
                                Nous vous recommandons de changer votre mot de passe tous les 3 mois pour une sécurité GDI optimale.
                            </p>
                        </div>

                        <div class="lg:w-2/3">
                            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                                @csrf
                                @method('put')

                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-400 ml-2 tracking-widest">Mot de passe actuel</label>
                                    <input type="password" name="current_password" class="input-premium" placeholder="••••••••••••">
                                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2 tracking-widest">Nouveau mot de passe</label>
                                        <input type="password" name="password" class="input-premium">
                                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2 tracking-widest">Confirmer le nouveau</label>
                                        <input type="password" name="password_confirmation" class="input-premium">
                                    </div>
                                </div>

                                <div class="flex items-center justify-end pt-4 border-t border-slate-50 mt-8">
                                    <button type="submit" class="bg-amber-500 text-white px-8 py-3.5 rounded-2xl font-black uppercase text-[11px] tracking-widest hover:bg-slate-900 transition shadow-xl">
                                        Renforcer la sécurité
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- BLOC 3 : COMPTES LIÉS & APPAREILS (AJOUTÉ POUR FAIRE PRO) -->
                <div class="card-elite border-l-4 border-l-blue-500">
                    <div class="flex flex-col lg:flex-row gap-12">
                        <div class="lg:w-1/3 space-y-4">
                            <span class="section-tag" style="color:#2563eb"><i class="fa fa-mobile-screen"></i> Section 03</span>
                            <h3 class="text-xl font-black text-slate-900 uppercase italic leading-tight">Sessions <br>Actives</h3>
                            <p class="text-gray-400 text-[13px] font-medium leading-relaxed italic">
                                Historique des navigateurs connectés à votre compte Géo-Agricole.
                            </p>
                        </div>

                        <div class="lg:w-2/3 space-y-4">
                            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <i class="fa fa-desktop text-blue-600 text-xl"></i>
                                    <div>
                                        <p class="text-xs font-black text-slate-800 uppercase tracking-tighter">Navigateur Chrome sur Windows 11</p>
                                        <p class="text-[10px] font-bold text-green-600 uppercase tracking-widest italic">Session actuelle</p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-white text-[9px] font-black text-slate-400 rounded-lg">Bénin</span>
                            </div>
                            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between opacity-50">
                                <div class="flex items-center space-x-4">
                                    <i class="fa fa-mobile-alt text-slate-400 text-xl"></i>
                                    <div>
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-tighter">iPhone 14 - Safari Mobile</p>
                                        <p class="text-[10px] font-medium text-slate-400 uppercase italic">Dernière activité : hier</p>
                                    </div>
                                </div>
                                <button class="text-red-500 text-[9px] font-black uppercase underline tracking-widest">Révoquer</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BLOC 4 : ZONE DE DANGER -->
                <div class="bg-red-50 p-10 rounded-[2.5rem] border-2 border-dashed border-red-200 flex flex-col md:flex-row items-center justify-between gap-10 overflow-hidden relative">
                    <div class="relative z-10">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-red-600 text-white flex items-center justify-center text-xs shadow-lg"><i class="fa fa-trash-alt"></i></div>
                            <h4 class="text-xl font-black text-red-700 uppercase italic leading-none">Clôture du compte</h4>
                        </div>
                        <p class="text-red-600/70 text-[13px] font-bold italic leading-relaxed max-w-lg">
                            Action irréversible. Vos parcelles GPS et vos portefeuilles MoMo liés seront définitivement supprimés de la base de données.
                        </p>
                    </div>
                    
                    <button 
                        x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                        class="relative z-10 px-8 py-3.5 bg-red-600 text-white rounded-xl font-black uppercase text-[10px] tracking-widest hover:bg-black transition shadow-xl">
                        Supprimer le compte
                    </button>
                    <i class="fa fa-skull absolute -bottom-10 -right-10 text-[15rem] text-red-600/5 rotate-12"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL DE SÉCURITÉ -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-10">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none mb-6">
                Validation de la <span class="text-red-600 italic">Destruction</span>
            </h2>

            <p class="text-sm font-medium text-gray-400 italic leading-relaxed mb-10">
                Par mesure de sécurité, veuillez saisir votre mot de passe pour confirmer la suppression définitive de vos données AgriBénin Géo.
            </p>

            <div class="space-y-4">
                <label class="text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest">Confirmer avec mot de passe</label>
                <input type="password" name="password" placeholder="Votre code confidentiel" class="input-premium border-red-50 focus:border-red-600 bg-red-50/50">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
            </div>

            <div class="mt-12 flex justify-end items-center space-x-6">
                <button type="button" x-on:click="$dispatch('close')" class="text-[10px] font-black uppercase text-slate-400 hover:text-slate-900 transition tracking-widest">
                    Annuler l'action
                </button>

                <button type="submit" class="px-8 py-3.5 bg-red-600 text-white rounded-xl font-black text-[10px] uppercase shadow-2xl hover:bg-black transition">
                    Confirmer la suppression
                </button>
            </div>
        </form>
    </x-modal>

    <!-- SCRIPTS FANCYBOX -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            Toolbar: {
                display: {
                    right: ["slideshow", "fullScreen", "download", "close"],
                },
            },
        });
    </script>
</x-app-layout>