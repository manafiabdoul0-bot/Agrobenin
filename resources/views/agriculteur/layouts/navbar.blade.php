<!-- ===== NAVBAR AGRICULTEUR (STYLE ADMIN) ===== -->
<nav class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between sticky top-0 z-40">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()" class="lg:hidden text-gray-600 hover:text-green-600 transition">
            <i class="fas fa-bars text-xl"></i>
        </button>
        <h2 class="text-lg font-black text-gray-800">
            @yield('page_title', 'Tableau de bord')
        </h2>
    </div>

    <div class="flex items-center gap-4">
        <!-- Notifications -->
        <a href="{{ route('agriculteur.notifications.index') }}" class="relative text-gray-500 hover:text-green-600 transition">
            <i class="fas fa-bell text-lg"></i>
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[8px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ $unreadCount ?? 0 }}</span>
        </a>

        <!-- Profil -->
        <div class="relative group">
            <button class="flex items-center gap-2 text-gray-700 hover:text-green-600 transition">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=16920c&color=fff&size=32" 
                     class="w-8 h-8 rounded-full border-2 border-white shadow-sm" alt="">
                <span class="text-sm font-bold hidden md:block">{{ Auth::user()->name }}</span>
                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
            </button>
            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 hidden group-hover:block">
                <a href="{{ route('agriculteur.profile.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition rounded-t-xl">
                    <i class="fas fa-user mr-2"></i> Mon profil
                </a>
                <a href="{{ route('agriculteur.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-600 transition">
                    <i class="fas fa-cog mr-2"></i> Paramètres
                </a>
                <hr class="my-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition rounded-b-xl">
                        <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>