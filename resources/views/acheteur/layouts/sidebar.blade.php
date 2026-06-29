<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white shadow-lg">
                <i class="fa fa-leaf text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">AgroBénin</h1>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Acheteur</p>
            </div>
        </div>
    </div>

    <!-- User Profile -->
    <div class="p-4 mx-4 mt-4 bg-green-50 rounded-xl border border-green-100">
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=16920c&color=fff&size=36" 
                 class="w-9 h-9 rounded-full border-2 border-white shadow-md" alt="">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name ?? 'Utilisateur' }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? '' }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="p-4 space-y-1">
        <!-- Dashboard -->
        <a href="{{ route('acheteur.dashboard') }}" 
           class="sidebar-link {{ request()->routeIs('acheteur.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> 
            Tableau de bord
        </a>

        <!-- Commandes -->
        <a href="{{ route('acheteur.orders.index') }}" 
           class="sidebar-link {{ request()->routeIs('acheteur.orders.*') ? 'active' : '' }}">
            <i class="fas fa-shopping-bag"></i> 
            Mes commandes
            @if(isset($pendingOrders) && $pendingOrders > 0)
                <span class="ml-auto bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">
                    {{ $pendingOrders }}
                </span>
            @endif
        </a>

        <!-- Panier -->
        <a href="{{ route('acheteur.cart.index') }}" 
           class="sidebar-link {{ request()->routeIs('acheteur.cart.*') ? 'active' : '' }}">
            <i class="fas fa-shopping-cart"></i> 
            Mon panier
            @if(isset($cartCount) && $cartCount > 0)
                <span class="ml-auto bg-amber-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                    {{ $cartCount }}
                </span>
            @endif
        </a>

        <!-- Favoris -->
        <a href="{{ route('acheteur.favorites.index') }}" 
           class="sidebar-link {{ request()->routeIs('acheteur.favorites.*') ? 'active' : '' }}">
            <i class="fas fa-heart"></i> 
            Mes favoris
            @if(isset($favoritesCount) && $favoritesCount > 0)
                <span class="ml-auto bg-pink-100 text-pink-600 text-xs font-bold px-2 py-0.5 rounded-full">
                    {{ $favoritesCount }}
                </span>
            @endif
        </a>

        <!-- Paiements -->
        <a href="{{ route('acheteur.payment.index') }}" 
           class="sidebar-link {{ request()->routeIs('acheteur.payment.*') ? 'active' : '' }}">
            <i class="fas fa-credit-card"></i> 
            Mes paiements
        </a>

        <!-- Profil -->
        <a href="{{ route('acheteur.profile.index') }}" 
           class="sidebar-link {{ request()->routeIs('acheteur.profile.*') ? 'active' : '' }}">
            <i class="fas fa-user"></i> 
            Mon profil
        </a>

        <hr class="my-4 border-gray-200">

        <!-- Notifications -->
        <a href="{{ route('acheteur.notifications.index') }}" 
           class="sidebar-link {{ request()->routeIs('acheteur.notifications.*') ? 'active' : '' }}">
            <i class="fas fa-bell"></i> 
            Notifications
            @if(isset($unreadNotifications) && $unreadNotifications > 0)
                <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full animate-pulse">
                    {{ $unreadNotifications }}
                </span>
            @endif
        </a>

        <!-- Retour site -->
        <a href="{{ route('home') }}" class="sidebar-link">
            <i class="fas fa-arrow-left"></i> 
            Retour au site
        </a>

        <!-- Déconnexion -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-full text-left">
                <i class="fas fa-sign-out-alt"></i> 
                Déconnexion
            </button>
        </form>
    </nav>

    <!-- Footer Sidebar -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200 bg-white/50 backdrop-blur-sm">
        <div class="flex items-center gap-3 text-xs text-gray-400">
            <i class="fas fa-shield-alt text-green-600"></i>
            <span>v1.0 - Sécurisé</span>
            <span class="mx-1">•</span>
            <span>GDI Traçage</span>
        </div>
    </div>
</aside>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    // Fermer la sidebar au clic sur un lien (mobile)
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.remove('open');
                document.getElementById('sidebarOverlay').classList.remove('active');
            }
        });
    });

    // Fermer la sidebar avec la touche Echap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('active');
        }
    });
</script>