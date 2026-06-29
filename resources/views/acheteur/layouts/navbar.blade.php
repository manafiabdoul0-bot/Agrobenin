<!-- ===== TOP NAVBAR ===== -->
<nav class="bg-white border-b border-gray-200 px-4 py-3 fixed top-0 left-0 right-0 z-40 md:ml-64">
    <div class="flex items-center justify-between">
        <!-- Left side -->
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-gray-500 hover:text-gray-700">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <div class="hidden md:block">
                <h2 class="text-lg font-black text-gray-800">
                    <span class="text-green-600">{{ $pageTitle ?? 'Tableau de bord' }}</span>
                </h2>
                <p class="text-xs text-gray-400">{{ $pageSubtitle ?? 'Acheteur' }}</p>
            </div>
        </div>

        <!-- Center - Search -->
        <div class="hidden lg:flex flex-1 max-w-md mx-4">
            <div class="relative w-full">
                <input type="text" 
                       placeholder="Rechercher un produit..." 
                       class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 pl-10 text-sm focus:outline-none focus:border-green-600 focus:bg-white transition">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            </div>
        </div>

        <!-- Right side -->
        <div class="flex items-center gap-3">
            <!-- Notifications -->
            <a href="{{ route('acheteur.notifications.index') }}" class="relative p-2 text-gray-500 hover:text-green-600 transition rounded-xl hover:bg-green-50">
                <i class="fas fa-bell text-lg"></i>
                @if(isset($unreadNotifications) && $unreadNotifications > 0)
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center border-2 border-white">
                        {{ $unreadNotifications }}
                    </span>
                @endif
            </a>

            <!-- Cart -->
            <a href="{{ route('acheteur.cart.index') }}" class="relative p-2 text-gray-500 hover:text-green-600 transition rounded-xl hover:bg-green-50">
                <i class="fas fa-shopping-cart text-lg"></i>
                @if(isset($cartCount) && $cartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-amber-500 text-white text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center border-2 border-white">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            <!-- User dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-2 p-1 rounded-xl hover:bg-gray-50 transition">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=16920c&color=fff&size=32" 
                         class="w-8 h-8 rounded-full border-2 border-green-100" alt="Avatar">
                    <span class="hidden md:block text-sm font-bold text-gray-700">{{ Auth::user()->name ?? 'Utilisateur' }}</span>
                    <i class="fas fa-chevron-down text-xs text-gray-400 hidden md:block"></i>
                </button>

                <!-- Dropdown -->
                <div x-show="open" @click.away="open = false" 
                     class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100">
                    
                    <div class="px-4 py-3 border-b border-gray-100">
                        <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name ?? 'Utilisateur' }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email ?? '' }}</p>
                    </div>

                    <a href="{{ route('acheteur.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition">
                        <i class="fas fa-chart-pie w-5 text-green-600"></i> Tableau de bord
                    </a>
                    <a href="{{ route('acheteur.profile.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition">
                        <i class="fas fa-user w-5 text-green-600"></i> Mon profil
                    </a>
                    <a href="{{ route('acheteur.orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition">
                        <i class="fas fa-shopping-bag w-5 text-green-600"></i> Mes commandes
                    </a>
                    <a href="{{ route('acheteur.favorites.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition">
                        <i class="fas fa-heart w-5 text-pink-500"></i> Mes favoris
                    </a>
                    
                    <hr class="my-2 border-gray-100">
                    
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition">
                        <i class="fas fa-globe w-5 text-blue-500"></i> Retour au site
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition w-full">
                            <i class="fas fa-sign-out-alt w-5"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>