<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tableau de bord - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        /* === MÊME STYLE QUE VOTRE FICHIER ORIGINAL === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Jost', sans-serif; background: #f0f2f5; }
        
        .sidebar {
            width: 280px;
            background: white;
            box-shadow: 2px 0 20px rgba(0,0,0,0.05);
            border-right: 1px solid #e5e7eb;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 50;
            transition: transform 0.3s ease;
        }
        
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: #16920c; border-radius: 10px; }
        
        .sidebar-link {
            transition: all 0.2s ease;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
        }
        
        .sidebar-link:hover {
            background: rgba(22, 146, 12, 0.08);
            transform: translateX(5px);
            color: #16920c;
        }
        
        .sidebar-link.active {
            background: #16920c;
            color: white;
        }
        
        .sidebar-link.active i { color: white !important; }
        .sidebar-link i { width: 20px; text-align: center; color: #16920c; }
        
        .main-content {
            margin-left: 280px;
            padding: 32px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .main-content > * {
            width: 100%;
            max-width: 1400px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 900;
            line-height: 1.2;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
            margin: 0 auto 8px;
        }
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .bg-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .bg-pink { background: linear-gradient(135deg, #ec4899, #db2777); }
        .bg-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        .zoom-in { animation: zoomIn 0.4s ease-out forwards; }
        
        .btn {
            padding: 8px 18px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.85rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #16920c, #0d6b06);
            color: white;
            box-shadow: 0 4px 15px rgba(22, 146, 12, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 25px rgba(22, 146, 12, 0.4);
        }
        
        .btn-secondary {
            background: #e5e7eb;
            color: #475569;
        }
        
        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background: transparent;
            color: #16920c;
            border: 2px solid #16920c;
        }
        
        .btn-outline:hover {
            background: #16920c;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }
        
        .menu-toggle {
            display: none;
            position: fixed;
            top: 16px;
            left: 16px;
            z-index: 60;
            background: white;
            border: none;
            padding: 10px 14px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .stat-number { font-size: 1.4rem; }
            .menu-toggle { display: block; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 45;
            }
            .sidebar-overlay.active { display: block; }
        }
        
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 14px 24px;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        
        .toast.show { transform: translateX(0); }
        .toast-success { background: #16920c; }
        .toast-error { background: #ef4444; }
        .toast-info { background: #3b82f6; }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }
    </style>
</head>
<body>

<!-- Mobile Menu Toggle -->
<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars text-xl"></i>
</button>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white">
                <i class="fa fa-leaf text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-black text-gray-800 uppercase">AgroBénin</h1>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Acheteur</p>
            </div>
        </div>
    </div>

    <div class="p-4 mx-4 mt-4 bg-green-50 rounded-xl border border-green-100">
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=16920c&color=fff&size=36" 
                 class="w-9 h-9 rounded-full" alt="">
            <div>
                <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    <nav class="p-4 space-y-1">
        <a href="{{ route('acheteur.dashboard') }}" class="sidebar-link active">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('acheteur.orders.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-bag"></i> Mes commandes
            <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $ordersCount ?? 0 }}</span>
        </a>
        <a href="{{ route('acheteur.cart.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i> Mon panier
            <span class="ml-auto bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $cartCount ?? 0 }}</span>
        </a>
        <a href="{{ route('acheteur.favorites.index') }}" class="sidebar-link">
            <i class="fas fa-heart"></i> Mes favoris
            <span class="ml-auto bg-pink-100 text-pink-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $favoritesCount ?? 0 }}</span>
        </a>
        <a href="{{ route('acheteur.profile.index') }}" class="sidebar-link">
            <i class="fas fa-user"></i> Mon profil
        </a>
        <hr class="my-4 border-gray-200">
        <a href="{{ route('home') }}" class="sidebar-link">
            <i class="fas fa-arrow-left"></i> Retour au site
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-full text-left">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
    </nav>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">

    <div class="fade-in-up w-full">

        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800">📊 Tableau de bord</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-user-circle text-green-600 mr-2"></i>
                    Bienvenue, {{ Auth::user()->name }}
                </p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-primary">
                <i class="fas fa-shopping-basket"></i> Explorer le marché
            </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="stat-card zoom-in" style="animation-delay: 0.05s">
                <div class="stat-icon bg-primary"><i class="fas fa-receipt"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Commandes</p>
                <p class="stat-number text-green-600">{{ $stats['total_orders'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.1s">
                <div class="stat-icon bg-amber"><i class="fas fa-clock"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En attente</p>
                <p class="stat-number text-amber-600">{{ $stats['pending_orders'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.15s">
                <div class="stat-icon bg-purple"><i class="fas fa-check-circle"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Livrées</p>
                <p class="stat-number text-purple-600">{{ $stats['delivered_orders'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.2s">
                <div class="stat-icon bg-pink"><i class="fas fa-heart"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Favoris</p>
                <p class="stat-number text-pink-600">{{ $stats['favorites_count'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Dernières commandes -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 mb-8 zoom-in" style="animation-delay: 0.1s">
            <div class="flex flex-wrap justify-between items-center mb-4">
                <h3 class="text-xl font-black text-gray-800">
                    <i class="fas fa-clock-rotate-left text-green-600 mr-2"></i>
                    Dernières commandes
                </h3>
                <a href="{{ route('acheteur.orders.index') }}" class="text-sm font-bold text-green-600 hover:underline">
                    Voir tout <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if(isset($recentOrders) && $recentOrders->isNotEmpty())
                <div class="space-y-3">
                    @foreach($recentOrders->take(3) as $order)
                    <div class="flex flex-wrap items-center justify-between gap-3 p-4 bg-gray-50 rounded-xl hover:bg-green-50 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-green-600 font-black text-lg">
                                {{ substr($order->status, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">#{{ $order->order_number ?? 'CMD-'.$order->id }}</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->translatedFormat('d F Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="font-bold text-green-600">{{ number_format($order->total_price, 0, ',', ' ') }} FCFA</span>
                            <span class="badge {{ $order->status == 'livré' ? 'badge-success' : ($order->status == 'annulé' ? 'badge-danger' : 'badge-warning') }}">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-shopping-bag text-3xl mb-2"></i>
                    <p>Aucune commande récente.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary text-sm mt-3 inline-flex">
                        <i class="fas fa-plus"></i> Faire ma première commande
                    </a>
                </div>
            @endif
        </div>

        <!-- Activité récente -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Notifications récentes -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 zoom-in" style="animation-delay: 0.2s">
                <h3 class="text-xl font-black text-gray-800 mb-4">
                    <i class="fas fa-bell text-amber-500 mr-2"></i>
                    Notifications
                </h3>
                @if(isset($recentNotifications) && $recentNotifications->isNotEmpty())
                    <div class="space-y-2">
                        @foreach($recentNotifications->take(3) as $notif)
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl hover:bg-amber-50 transition">
                            <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 flex-shrink-0">
                                <i class="fas fa-bell text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $notif->title }}</p>
                                <p class="text-xs text-gray-500">{{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-center py-4">Aucune notification récente</p>
                @endif
            </div>

            <!-- Favoris récents -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 zoom-in" style="animation-delay: 0.25s">
                <h3 class="text-xl font-black text-gray-800 mb-4">
                    <i class="fas fa-heart text-pink-500 mr-2"></i>
                    Produits favoris
                </h3>
                @if(isset($favoriteProducts) && $favoriteProducts->isNotEmpty())
                    <div class="grid grid-cols-2 gap-3">
                        @foreach($favoriteProducts->take(4) as $product)
                        <div class="bg-gray-50 rounded-xl p-3 hover:bg-pink-50 transition text-center">
                            <img src="{{ asset('storage/'.$product->image) }}" 
                                 class="w-full h-20 object-cover rounded-lg mb-2" 
                                 onerror="this.src='https://via.placeholder.com/80'">
                            <p class="text-xs font-bold text-gray-700 truncate">{{ $product->name }}</p>
                            <p class="text-[10px] text-green-600 font-bold">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-center py-4">Aucun favori pour le moment</p>
                @endif
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés.</p>
    </div>

</main>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast toast-${type} show`;
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif
</script>

</body>
</html>