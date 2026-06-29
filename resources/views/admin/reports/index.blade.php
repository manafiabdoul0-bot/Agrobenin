<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rapports - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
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
            padding: 16px 20px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            text-align: center;
        }
        
        .stat-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 900;
            line-height: 1.2;
        }
        
        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
            margin: 0 auto 8px;
        }
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .bg-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .bg-info { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .bg-pink { background: linear-gradient(135deg, #ec4899, #db2777); }
        .bg-teal { background: linear-gradient(135deg, #14b8a6, #0d9488); }
        .bg-orange { background: linear-gradient(135deg, #f97316, #ea580c); }
        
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
        
        .report-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 24px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .report-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .report-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
        }
        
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
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .stat-number { font-size: 1.2rem; }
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
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Administration</p>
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
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link">
            <i class="fas fa-users"></i> Utilisateurs
        </a>
        <a href="{{ route('admin.products.index') }}" class="sidebar-link">
            <i class="fas fa-box"></i> Produits
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link">
            <i class="fas fa-tags"></i> Catégories
        </a>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i> Commandes
        </a>
        <a href="{{ route('admin.payments.index') }}" class="sidebar-link">
            <i class="fas fa-credit-card"></i> Paiements
        </a>
        <a href="{{ route('admin.notifications.index') }}" class="sidebar-link">
            <i class="fas fa-bell"></i> Notifications
        </a>
        <a href="{{ route('admin.reports.index') }}" class="sidebar-link active">
            <i class="fas fa-file-alt"></i> Rapports
        </a>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link">
            <i class="fas fa-cog"></i> Paramètres
        </a>
        <a href="{{ route('admin.logs.index') }}" class="sidebar-link">
            <i class="fas fa-history"></i> Logs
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

    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8 fade-in-up">
        <div class="text-center md:text-left">
            <h2 class="text-3xl font-black text-gray-800">📊 Rapports & Statistiques</h2>
            <p class="text-gray-500 text-sm">
                <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                {{ now()->translatedFormat('l d F Y') }}
            </p>
            <p class="text-gray-400 text-sm mt-1">
                <i class="fas fa-chart-line text-green-600 mr-2"></i>
                Vue d'ensemble de votre activité
            </p>
        </div>
        <div class="flex items-center gap-3 mx-auto md:mx-0">
            <a href="{{ route('admin.reports.export') }}" class="btn btn-primary">
                <i class="fas fa-file-export"></i> Exporter
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 mb-8">
        <div class="stat-card zoom-in" style="animation-delay: 0.05s">
            <div class="stat-icon bg-primary"><i class="fas fa-users"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Utilisateurs</p>
            <p class="stat-number text-green-600">{{ $stats['total_users'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.1s">
            <div class="stat-icon bg-info"><i class="fas fa-box"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Produits</p>
            <p class="stat-number text-blue-600">{{ $stats['total_products'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.15s">
            <div class="stat-icon bg-warning"><i class="fas fa-shopping-cart"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Commandes</p>
            <p class="stat-number text-yellow-600">{{ $stats['total_orders'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.2s">
            <div class="stat-icon bg-success"><i class="fas fa-money-bill-wave"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Revenus</p>
            <p class="stat-number text-green-600">{{ number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.25s">
            <div class="stat-icon bg-purple"><i class="fas fa-credit-card"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Paiements</p>
            <p class="stat-number text-purple-600">{{ number_format($stats['total_payments'] ?? 0, 0, ',', ' ') }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.3s">
            <div class="stat-icon bg-orange"><i class="fas fa-clock"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En attente</p>
            <p class="stat-number text-orange-600">{{ $stats['pending_orders'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.35s">
            <div class="stat-icon bg-pink"><i class="fas fa-calendar-day"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Aujourd'hui</p>
            <p class="stat-number text-pink-600">{{ $stats['today_orders'] ?? 0 }}</p>
        </div>
    </div>

    <!-- Rapport Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('admin.reports.sales') }}" class="report-card zoom-in" style="animation-delay: 0.1s">
            <div class="text-center">
                <div class="report-icon">💰</div>
                <h3 class="text-lg font-black text-gray-800">Ventes</h3>
                <p class="text-gray-500 text-sm">Analyse des ventes et revenus</p>
                <span class="inline-block mt-3 text-green-600 font-bold">
                    <i class="fas fa-arrow-right"></i> Voir détails
                </span>
            </div>
        </a>

        <a href="{{ route('admin.reports.products') }}" class="report-card zoom-in" style="animation-delay: 0.15s">
            <div class="text-center">
                <div class="report-icon">📦</div>
                <h3 class="text-lg font-black text-gray-800">Produits</h3>
                <p class="text-gray-500 text-sm">Performances des produits</p>
                <span class="inline-block mt-3 text-green-600 font-bold">
                    <i class="fas fa-arrow-right"></i> Voir détails
                </span>
            </div>
        </a>

        <a href="{{ route('admin.reports.users') }}" class="report-card zoom-in" style="animation-delay: 0.2s">
            <div class="text-center">
                <div class="report-icon">👥</div>
                <h3 class="text-lg font-black text-gray-800">Utilisateurs</h3>
                <p class="text-gray-500 text-sm">Analyse des utilisateurs</p>
                <span class="inline-block mt-3 text-green-600 font-bold">
                    <i class="fas fa-arrow-right"></i> Voir détails
                </span>
            </div>
        </a>

        <a href="{{ route('admin.reports.orders') }}" class="report-card zoom-in" style="animation-delay: 0.25s">
            <div class="text-center">
                <div class="report-icon">🛒</div>
                <h3 class="text-lg font-black text-gray-800">Commandes</h3>
                <p class="text-gray-500 text-sm">Analyse des commandes</p>
                <span class="inline-block mt-3 text-green-600 font-bold">
                    <i class="fas fa-arrow-right"></i> Voir détails
                </span>
            </div>
        </a>
    </div>

    <!-- Graphiques rapides -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top produits -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 zoom-in" style="animation-delay: 0.3s">
            <h3 class="text-lg font-black text-gray-800 mb-4">🏆 Top 5 produits</h3>
            @forelse($topProducts as $product)
            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-bold text-gray-400">#{{ $loop->iteration }}</span>
                    <span class="font-bold text-gray-800">{{ $product->product->name ?? 'N/A' }}</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500">{{ $product->total_sold }} vendus</span>
                    <span class="text-sm font-bold text-green-600">{{ number_format($product->revenue, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
            @empty
            <p class="text-gray-400 text-center py-4">Aucune donnée disponible</p>
            @endforelse
        </div>

        <!-- Statuts des commandes -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 zoom-in" style="animation-delay: 0.35s">
            <h3 class="text-lg font-black text-gray-800 mb-4">📊 Statuts des commandes</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">🟡 En attente</span>
                    <span class="font-bold">{{ $orderStatusStats['en_attente'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">🔵 Confirmée</span>
                    <span class="font-bold">{{ $orderStatusStats['confirmée'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">🟠 En préparation</span>
                    <span class="font-bold">{{ $orderStatusStats['en_préparation'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">🟣 Expédiée</span>
                    <span class="font-bold">{{ $orderStatusStats['expédiée'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between border-t border-gray-200 pt-3">
                    <span class="font-bold text-green-600">✅ Livrée</span>
                    <span class="font-bold text-green-600">{{ $orderStatusStats['livrée'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">❌ Annulée</span>
                    <span class="font-bold text-red-600">{{ $orderStatusStats['annulée'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Rapports v1.0</p>
    </div>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    @if(session('success'))
        alert('✅ {{ session('success') }}');
    @endif
    @if(session('error'))
        alert('❌ {{ session('error') }}');
    @endif
</script>

</body>
</html>