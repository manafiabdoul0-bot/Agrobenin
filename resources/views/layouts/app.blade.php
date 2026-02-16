<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="setupDashboard()">
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- SEO & METADATA PRO -->
   <title>{{ config('app.name') }} | Le Terroir en Ligne</title>
    <meta name="description" content="Système GDI de traçabilité agricole - République du Bénin">

    <!-- CSS LIBRARIES -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- PWA CONFIGURATION -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#16920c">
    <link rel="apple-touch-icon" href="https://cdn-icons-png.flaticon.com/512/2329/2329013.png">

    <!-- PWA SERVICE WORKER -->
    <script>
        if (!navigator.serviceWorker.controller) {
            navigator.serviceWorker.register("/sw.js").then(function (reg) {
                console.log("GDI Sentinel : Service worker actif sur " + reg.scope);
            });
        }
    </script>

    <!-- CORE SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SYSTEM STYLES (PLUS DE 100 LIGNES DE STYLE PRO) -->
    <style>
        :root {
            --primary: #16920c;
            --primary-dark: #0d5a07;
            --slate-900: #0f172a;
            --bg-main: #f8fafc;
        }

        [x-cloak] { display: none !important; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-main); 
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* CUSTOM SCROLLBAR (Style SaaS) */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary); }

        /* LOADER ANIMATION */
        #global-loader {
            position: fixed; inset: 0; z-index: 99999;
            background: #ffffff; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            transition: opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.6s;
        }
        #global-loader.fade-out { opacity: 0; visibility: hidden; pointer-events: none; }
        
        .spinner-circle {
            width: 80px; height: 80px;
            border: 6px solid #f3f4f6;
            border-top: 6px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* SIDEBAR PREMIUM */
        .sidebar { 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            background: #ffffff; 
            box-shadow: 20px 0 30px -10px rgba(0,0,0,0.02);
        }
        .sidebar-closed { width: 95px; }
        .agri-gradient { background: linear-gradient(135deg, #16920c 0%, #0d5a07 100%); }
        
        /* NAVIGATION LINKS */
        .nav-link { 
            display: flex; align-items: center; padding: 14px 18px; border-radius: 18px; 
            color: #64748b; font-weight: 600; transition: all 0.3s ease; margin-bottom: 6px;
            white-space: nowrap; border: 1px solid transparent;
        }
        .nav-link:hover { 
            background: #f0fdf4; color: var(--primary); 
            border-color: rgba(22, 146, 12, 0.1);
            transform: translateX(5px); 
        }
        .nav-link.active { 
            background: var(--primary); color: #fff; 
            box-shadow: 0 15px 25px -5px rgba(22, 146, 12, 0.3); 
        }

        /* GLASSMORPHISM ELEMENTS */
        .glass-top { background: rgba(255, 255, 255, 0.85); backdrop-blur: 15px; border-bottom: 1px solid #e2e8f0; }
        
        /* UTILITIES */
        .animate-page { animation: fadeInUp 0.6s ease-out forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        .notification-dot { position: relative; }
        .notification-dot::after {
            content: ''; position: absolute; top: -1px; right: -1px;
            width: 9px; height: 9px; background: #ef4444; border-radius: 50%; border: 2px solid white;
            animation: pulse-red 2s infinite;
        }

        .dot-pulse { 
            width: 8px; height: 8px; border-radius: 50%; background-color: var(--primary);
            animation: dot-pulse 1.5s infinite linear;
        }
        @keyframes dot-pulse { 0% { box-shadow: 0 0 0 0 rgba(22, 146, 12, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(22, 146, 12, 0); } 100% { box-shadow: 0 0 0 0 rgba(22, 146, 12, 0); } }
        @keyframes pulse-red { 0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); } 70% { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); } 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }
    </style>
</head>

<body class="antialiased text-slate-800">

    <!-- ==========================================
         LOADER INITIALISATION (SÉCURITÉ SOUTENANCE)
         ========================================== -->
    <div id="global-loader">
        <div class="relative flex flex-col items-center">
            <div class="spinner-circle"></div>
            <div class="absolute top-7">
                <i class="fa fa-leaf text-green-600 text-2xl animate-bounce"></i>
            </div>
            <p class="mt-8 text-[10px] font-black uppercase tracking-[0.6em] text-slate-400 italic">GDI Protocol Active</p>
        </div>
    </div>

    <!-- ==========================================
         1. SIDEBAR (ARCHITECTURE DYNAMIQUE)
         ========================================== -->
    <aside class="sidebar fixed left-0 top-0 h-screen border-r border-slate-200 z-[1100] p-6 flex flex-col"
           :class="sidebarOpen ? 'w-[310px]' : 'sidebar-closed'">
        
        <!-- Logo Section -->
        <div class="flex items-center mb-14 px-2">
            <div class="w-12 h-12 agri-gradient rounded-2xl flex-shrink-0 flex items-center justify-center text-white shadow-2xl transform hover:rotate-12 transition">
                <i class="fa fa-satellite text-2xl"></i>
            </div>
            <div class="ml-4 overflow-hidden" x-show="sidebarOpen" x-transition>
                <span class="text-2xl font-black text-slate-900 tracking-tighter uppercase italic leading-none">
                    Agro<span class="text-green-600">Bénin</span>
                </span>
                <p class="text-[8px] font-extrabold text-slate-400 uppercase tracking-[0.4em] mt-1">Niveau : Administrateur</p>
            </div>
        </div>

        <!-- Navigation par Rôles -->
        <nav class="flex-grow space-y-2">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-6 ml-4 italic" x-show="sidebarOpen">Menu principal</p>
            
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa fa-chart-pie w-6 text-center text-lg"></i>
                <span class="ml-4 text-xs uppercase tracking-[0.1em] font-black" x-show="sidebarOpen">Aperçu Analytique</span>
            </a>

            @if(Auth::user()->role === 'agriculteur')
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="fa fa-boxes-stacked w-6 text-center text-lg"></i>
                    <span class="ml-4 text-xs uppercase tracking-[0.1em] font-black" x-show="sidebarOpen">Mes Récoltes (GDI)</span>
                </a>
                <a href="{{ route('orders.my_sales') }}" class="nav-link">
                    <i class="fa fa-receipt w-6 text-center text-lg"></i>
                    <span class="ml-4 text-xs uppercase tracking-[0.1em] font-black" x-show="sidebarOpen">Flux Ventes MoMo</span>
                </a>
                <a href="{{ route('logistics.index') }}" class="nav-link {{ request()->routeIs('logistics.*') ? 'active' : '' }}">
                    <i class="fa fa-map-location-dot w-6 text-center text-lg"></i>
                    <span class="ml-4 text-xs uppercase tracking-[0.1em] font-black" x-show="sidebarOpen">Radar Logistique</span>
                </a>
            @else
                <a href="{{ route('orders.my_purchases') }}" class="nav-link">
                    <i class="fa fa-bag-shopping w-6 text-center text-lg"></i>
                    <span class="ml-4 text-xs uppercase tracking-[0.1em] font-black" x-show="sidebarOpen">Historique Achats</span>
                </a>
               <a href="{{ route('page.favorites') }}" class="nav-link {{ request()->routeIs('page.favorites') ? 'active' : '' }}">
                    <i class="fa fa-heart w-6 text-center text-lg text-red-500"></i>
                    <span class="ml-4 text-xs uppercase tracking-[0.1em] font-black" x-show="sidebarOpen">Mes Favoris</span>
                </a>
            @endif

            <div class="h-px bg-slate-100 my-8 mx-4"></div>
            
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <i class="fa fa-user-shield w-6 text-center text-lg"></i>
                <span class="ml-4 text-xs uppercase tracking-[0.1em] font-black" x-show="sidebarOpen">Profil & Sécurité</span>
            </a>

            <a href="/" class="nav-link text-amber-600 hover:bg-amber-50">
                <i class="fa fa-shop w-6 text-center text-lg"></i>
                <span class="ml-4 text-xs uppercase tracking-[0.1em] font-black" x-show="sidebarOpen">Accès Marché</span>
            </a>
        </nav>

        <!-- BOUTON DECONNEXION (À placer après le </nav>) -->
<div class="mt-auto pt-6 border-t border-slate-100">
    <form method="POST" action="{{ route('logout') }}" id="logout-form">
        @csrf
        <button type="button" @click="confirmLogout()" class="nav-link text-red-500 w-full hover:bg-red-50 group border border-transparent hover:border-red-100 transition-all duration-300">
            <i class="fa fa-power-off w-6 text-center text-lg transition group-hover:rotate-90"></i>
            <span class="ml-4 text-sm uppercase tracking-[0.2em] font-black" x-show="sidebarOpen">Déconnexion</span>
        </button>
    </form>
</div>

        <!-- SYSTEM MONITOR (NEW) -->
        <div class="mt-auto pt-6" x-show="sidebarOpen" x-transition>
            <div class="bg-slate-50 p-5 rounded-3xl border border-slate-100 mb-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[8px] font-black uppercase text-slate-400 tracking-widest">Santé Serveur</span>
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                </div>
                <div class="space-y-2">
                    <div class="h-1 w-full bg-slate-200 rounded-full overflow-hidden"><div class="h-full bg-green-500 w-3/4"></div></div>
                    <p class="text-[7px] font-bold text-slate-400 uppercase">Database Sync: 100% OK</p>
                </div>
            </div>
            
        </div>
    </aside>

    <!-- ==========================================
         2. CONTENU PRINCIPAL
         ========================================== -->
    <div class="flex-1 transition-all duration-500" :class="sidebarOpen ? 'ml-[310px]' : 'ml-[95px]'">
        
        <!-- HEADER / TOPBAR -->
        <header class="glass-top sticky top-0 z-[1000] px-10 py-6 flex items-center justify-between">
            <div class="flex items-center space-x-8">
                <!-- Burger Button -->
                <button @click="sidebarOpen = !sidebarOpen" class="w-12 h-12 flex items-center justify-center bg-white border border-slate-200 rounded-2xl hover:bg-slate-50 shadow-sm transition active:scale-90">
                    <i class="fa text-slate-500" :class="sidebarOpen ? 'fa-bars-staggered' : 'fa-bars'"></i>
                </button>
                
                <!-- Live Info -->
                <div class="hidden md:flex items-center space-x-6">
                    <div class="flex flex-col">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Horloge Système</p>
                        <p class="text-sm font-black text-slate-800 tracking-tighter" x-text="currentTime"></p>
                    </div>
                    <div class="h-8 w-px bg-slate-200"></div>
                    <div class="flex items-center space-x-3 bg-green-50 px-4 py-2 rounded-2xl border border-green-100 shadow-sm">
                        <div class="dot-pulse"></div>
                        <span class="text-[10px] font-black text-green-700 uppercase tracking-widest">Signal GPS : Bénin HQ</span>
                    </div>
                </div>
            </div>

            <!-- Profile & Cart -->
            <div class="flex items-center space-x-8">
                @if(Auth::user()->role === 'acheteur')
                <div class="relative group cursor-pointer" onclick="window.location.href='{{ route('cart.index') }}'">
                    <div class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-600 hover:text-green-600 hover:border-green-200 transition shadow-sm">
                        <i class="fa fa-shopping-basket text-lg"></i>
                    </div>
                    <span x-show="cartCount > 0" x-text="cartCount" class="absolute -top-2 -right-2 bg-red-600 text-white text-[10px] font-black w-6 h-6 rounded-full flex items-center justify-center border-2 border-white shadow-xl animate-bounce" x-cloak></span>
                </div>
                @endif

                <div class="flex items-center space-x-5 border-l border-slate-200 pl-8">
                    <div class="text-right hidden xl:block">
                        <p class="text-xs font-black text-slate-900 uppercase leading-none tracking-tighter">{{ Auth::user()->name }}</p>
                        <p class="text-[9px] font-bold text-green-600 uppercase tracking-[0.2em] mt-1.5 flex items-center justify-end">
                             <i class="fa fa-circle-check mr-2"></i> {{ strtoupper(Auth::user()->role) }}
                        </p>
                    </div>
                    <div class="relative group cursor-pointer" @click="window.location.href='{{ route('profile.edit') }}'">
                        <div class="absolute -inset-1 agri-gradient rounded-2xl opacity-10 blur-sm group-hover:opacity-40 transition"></div>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0f172a&color=fff" 
                             class="w-12 h-12 rounded-2xl shadow-xl border-2 border-white relative z-10 transform group-hover:scale-105 transition duration-500">
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN SLOT (ANIMÉ) -->
        <main class="p-8 md:p-12 animate-page min-h-[calc(100vh-180px)]">
            {{ $slot }}
        </main>

        <!-- FOOTER DASHBOARD RICHE -->
        <footer class="p-12 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-10 bg-white">
            <div class="flex flex-col items-center md:items-start gap-4">
                <div class="flex items-center space-x-6 text-[10px] font-black uppercase tracking-[0.4em] text-slate-400">
                    <p>© 2026 AgriBénin Géo Network</p>
                    <div class="w-1.5 h-1.5 bg-slate-200 rounded-full"></div>
                    <p>Développement Durable</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 bg-green-50 text-green-600 rounded-lg text-[8px] font-black uppercase tracking-widest border border-green-100">Nodes : 12</span>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[8px] font-black uppercase tracking-widest border border-blue-100">Ping : 14ms</span>
                </div>
            </div>
            <div class="flex items-center space-x-10 grayscale opacity-40 hover:opacity-100 transition duration-1000">
                <img src="https://www.fedapay.com/assets/img/logo.png" class="h-5">
                <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-5">
                <div class="flex space-x-4 text-3xl text-slate-400">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                </div>
            </div>
        </footer>
    </div>
<!-- ==========================================
         3. LOGIQUE JAVASCRIPT (PRO & CORRIGÉE)
         ========================================== -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        // 1. GESTION DU CHARGEMENT GLOBAL (LOADER)
        // On masque le cercle de chargement quand la page est prête
        const globalLoader = document.getElementById('global-loader');
        function finalizeLoading() { 
            if (globalLoader) {
                globalLoader.classList.add('fade-out'); 
                // On retire du DOM après l'animation pour libérer de la mémoire
                setTimeout(() => globalLoader.style.display = 'none', 600);
            }
        }
        window.addEventListener('load', finalizeLoading);
        setTimeout(finalizeLoading, 2500); // Sécurité si la page met trop de temps

        // 2. LOGIQUE DU DASHBOARD (ALPINE JS)
        function setupDashboard() {
            return {
                sidebarOpen: true,
                notificationsOpen: false,
                // On récupère le nombre d'articles en session dès le départ
                cartCount: {{ count(session('cart', [])) }},
                currentTime: '',

                init() {
                    this.updateTime();
                    setInterval(() => this.updateTime(), 1000);
                    
                    // Écouteur global pour mettre à jour le panier sans recharger la page
                    window.addEventListener('cart-updated', (e) => {
                        this.cartCount = e.detail.count;
                    });

                    console.log("Console AgriBénin Géo : GDI Sentinel Opérationnel.");
                },

                updateTime() {
                    const now = new Date();
                    this.currentTime = now.toLocaleTimeString('fr-FR', { 
                        hour: '2-digit', 
                        minute: '2-digit', 
                        second: '2-digit' 
                    });
                },

                // FONCTION DE DÉCONNEXION STYLISÉE (Appelée par ton bouton sidebar)
                confirmLogout() {
                    Swal.fire({
                        title: 'Déconnexion ?',
                        text: "Votre session sécurisée sur AgriBénin va être fermée.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#16920c',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui, quitter',
                        cancelButtonText: 'Annuler',
                        customClass: { 
                            popup: 'rounded-[3rem]', 
                            confirmButton: 'rounded-xl font-black uppercase text-xs px-6 py-3',
                            cancelButton: 'rounded-xl font-black uppercase text-xs px-6 py-3'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // On soumet le formulaire de déconnexion
                            document.getElementById('logout-form').submit();
                        }
                    });
                }
            }
        }

        // 3. NOTIFICATIONS SWEETALERT (Capture des messages Flash Laravel)
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    title: 'Succès !',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonColor: '#16920c',
                    timer: 4000,
                    timerProgressBar: true,
                    customClass: { popup: 'rounded-[2rem]' }
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    title: 'Erreur Système',
                    text: "{{ session('error') }}",
                    icon: 'error',
                    confirmButtonColor: '#ef4444',
                    customClass: { popup: 'rounded-[2rem]' }
                });
            @endif
        });

        // 4. INITIALISATION FANCYBOX (Zoom photo pro)
        // On l'active sur tous les éléments qui ont l'attribut [data-fancybox]
        Fancybox.bind("[data-fancybox]", {
            Toolbar: { 
                display: { 
                    right: ["slideshow", "fullScreen", "download", "close"] 
                } 
            },
            Images: {
                zoom: true,
            },
        });

        // 5. FONCTION GLOBALE POUR LE PANIER (Utile pour les pages de produits)
        function triggerCartNotification(name, count) {
            window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: count } }));
            Swal.fire({
                title: 'Panier mis à jour',
                html: 'Le produit <b class="text-green-600">' + name + '</b> a été ajouté.',
                icon: 'success',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#ffffff',
                customClass: { popup: 'rounded-2xl border-2 border-green-100 shadow-2xl' }
            });
        }
    </script>
</body>
</html>