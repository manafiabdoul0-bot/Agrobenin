<nav x-data="{ open: false, profileOpen: false, searchFocused: false, notificationsOpen: false }" 
     class="bg-white/80 backdrop-blur-xl border-b border-slate-100 sticky top-0 z-[2000]">
    
    <!-- 
        NAVIGATION AGRIBENIN GÉO - VERSION ÉLITE PRO
        Design : Minimaliste SaaS / Navigation Intuitive
    -->
    
    <style>
        .nav-glass { background: rgba(255, 255, 255, 0.85); backdrop-blur: 15px; }
        .search-container { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .search-focused { width: 450px !important; border-color: #16920c !important; box-shadow: 0 10px 25px -5px rgba(22, 146, 12, 0.1); }
        .badge-status { font-size: 8px; font-weight: 900; padding: 2px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.1em; }
        .badge-agri { background: #f0fdf4; color: #16920c; border: 1px solid #dcfce7; }
        .badge-client { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }
        
        .nav-dropdown { 
            background: white; border-radius: 1.5rem; border: 1px solid #f1f5f9; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            transform-origin: top right;
        }

        .dropdown-item {
            display: flex; align-items: center; padding: 12px 16px; border-radius: 12px;
            font-size: 13px; font-weight: 600; color: #64748b; transition: all 0.2s;
        }
        .dropdown-item:hover { background: #f8fafc; color: #16920c; }

        /* Animation Point d'alerte */
        .ping-dot { position: absolute; top: -2px; right: -2px; display: flex; height: 8px; width: 8px; }
        .ping-dot span { position: absolute; display: inline-flex; height: 100%; width: 100%; border-radius: 9999px; opacity: 0.75; background-color: #ef4444; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite; }
    </style>

    <!-- Primary Navigation Menu -->
    <div class="max-w-[1600px] mx-auto px-6 lg:px-12">
        <div class="flex justify-between h-20">
            
            <!-- SECTION GAUCHE : LOGO & DASHBOARD -->
            <div class="flex items-center space-x-10">
                <!-- Logo AgriBénin -->
                <div class="shrink-0 flex items-center">
                    <a href="/" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 agri-gradient rounded-xl flex items-center justify-center text-white shadow-lg grad-green transition group-hover:rotate-12">
                            <i class="fa fa-leaf text-xl"></i>
                        </div>
                        <div class="hidden xl:block leading-none">
                            <span class="text-2xl font-black text-slate-800 tracking-tighter uppercase italic">AgroBénin</span>
                            <span class="block text-[8px] font-black text-green-600 uppercase tracking-[0.4em] mt-1">Géo-Traçabilité</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links (Normalisés) -->
                <div class="hidden lg:flex space-x-2">
                    <a href="{{ route('dashboard') }}" 
                       class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition {{ request()->routeIs('dashboard') ? 'text-green-600 bg-green-50' : 'text-slate-400 hover:text-slate-900' }}">
                        {{ __('Dashboard') }}
                    </a>
                    @if(Auth::user()->role === 'agriculteur')
                        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 transition">
                            Inventaire
                        </a>
                    @else
                        <a href="{{ route('orders.my_purchases') }}" class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 transition">
                            Achats
                        </a>
                    @endif
                </div>
            </div>

            <!-- SECTION CENTRALE : BARRE DE RECHERCHE DYNAMIQUE -->
            <div class="hidden lg:flex items-center flex-1 justify-center px-10">
                <div class="search-container relative w-80" :class="searchFocused ? 'search-focused' : ''">
                    <form action="{{ route('home') }}" method="GET">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa fa-search text-slate-300 text-xs"></i>
                        </div>
                        <input @focus="searchFocused = true" @blur="searchFocused = false"
                               type="text" name="search" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-0 text-xs font-bold uppercase tracking-wider text-slate-700 placeholder:text-slate-300" 
                               placeholder="Chercher un produit ou une ville...">
                    </form>
                </div>
            </div>

            <!-- SECTION DROITE : OUTILS UTILISATEUR -->
            <div class="flex items-center space-x-6">
                
                <!-- PANIER (Uniquement Acheteur) -->
                @if(Auth::user()->role === 'acheteur')
                <div class="relative group cursor-pointer" onclick="window.location.href='{{ route('cart.index') }}'">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-green-600 transition">
                        <i class="fa fa-shopping-basket text-lg"></i>
                    </div>
                    <!-- Badge Panier Logic -->
                    <span class="absolute top-1 right-1 bg-red-600 text-white text-[8px] font-black w-4 h-4 rounded-full flex items-center justify-center border-2 border-white shadow-lg">
                        {{ count(session('cart', [])) }}
                    </span>
                </div>
                @endif

                <!-- NOTIFICATIONS (STYLISÉES) -->
                <div class="relative" @click.away="notificationsOpen = false">
                    <button @click="notificationsOpen = !notificationsOpen" 
                            class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-50 transition relative">
                        <i class="fa fa-bell text-lg"></i>
                        <span class="ping-dot"><span></span></span>
                    </button>
                    
                    <!-- Dropdown Notifs -->
                    <div x-show="notificationsOpen" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-4 w-72 nav-dropdown p-4 z-[2001]">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 px-2">Alertes GDI Sentinel</p>
                        <div class="space-y-2">
                            <div class="p-3 bg-slate-50 rounded-xl flex space-x-3 items-center">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <p class="text-[11px] font-bold text-slate-700 leading-tight">Système de traçabilité opérationnel</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DROPDOWN PROFIL ÉLITE -->
                <div class="relative border-l border-slate-100 pl-6" @click.away="profileOpen = false">
                    <button @click="profileOpen = !profileOpen" 
                            class="flex items-center space-x-4 group focus:outline-none">
                        <div class="text-right hidden sm:block leading-none">
                            <p class="text-xs font-black text-slate-800 uppercase tracking-tight">{{ Auth::user()->name }}</p>
                            <!-- Badge Rôle Pro -->
                            <span class="badge-status {{ Auth::user()->role === 'agriculteur' ? 'badge-agri' : 'badge-client' }} mt-1 inline-block">
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                        <div class="relative">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=16920c&color=fff" 
                                 class="w-10 h-10 rounded-xl border-2 border-white shadow-md transition group-hover:scale-105 group-hover:shadow-green-100">
                            <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-500 border-2 border-white rounded-full shadow-sm"></div>
                        </div>
                    </button>

                    <!-- Profile Dropdown Content -->
                    <div x-show="profileOpen" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-4 w-56 nav-dropdown p-4 z-[2001]">
                        
                        <div class="px-4 py-3 mb-2 border-b border-slate-50">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Identifiant GDI</p>
                            <p class="text-xs font-bold text-slate-700 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i class="fa fa-user-gear w-5 text-slate-300 mr-3"></i> {{ __('Mon Profil') }}
                        </a>

                        <hr class="my-2 border-slate-50">

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" 
                               class="dropdown-item text-red-500 hover:bg-red-50 hover:text-red-600"
                               onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="fa fa-power-off w-5 mr-3"></i> {{ __('Déconnexion') }}
                            </a>
                        </form>
                    </div>
                </div>

                <!-- Hamburger (Mobile) -->
                <div class="flex items-center sm:hidden">
                    <button @click="open = ! open" class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                        <i class="fa" :class="{'fa-bars': !open, 'fa-times': open}"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div x-show="open" x-cloak class="sm:hidden bg-white border-t border-slate-100 animate__animated animate__fadeIn">
        <div class="pt-4 pb-3 space-y-2 px-6">
            <a href="{{ route('dashboard') }}" class="block p-4 rounded-2xl bg-green-50 text-green-700 font-black uppercase text-xs tracking-widest">
                {{ __('Dashboard') }}
            </a>
            @if(Auth::user()->role === 'agriculteur')
                <a href="{{ route('products.index') }}" class="block p-4 rounded-2xl text-slate-500 font-bold uppercase text-xs">Mes Récoltes</a>
            @endif
        </div>

        <div class="pt-4 pb-6 border-t border-slate-100 px-6">
            <div class="flex items-center space-x-4 mb-6">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=16920c&color=fff" class="w-10 h-10 rounded-xl">
                <div>
                    <div class="font-black text-slate-800 uppercase text-xs">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-[10px] text-gray-400 italic">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1">
                <a href="{{ route('profile.edit') }}" class="block p-4 rounded-xl text-slate-500 font-bold uppercase text-[10px] tracking-widest">
                    {{ __('Paramètres du Profil') }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left p-4 rounded-xl text-red-500 font-black uppercase text-[10px] tracking-widest">
                        {{ __('Déconnexion Session') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>