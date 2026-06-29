<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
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
        }
        
        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: 900;
            color: #16920c;
            line-height: 1.2;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
            flex-shrink: 0;
        }
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .bg-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .bg-info { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .bg-pink { background: linear-gradient(135deg, #ec4899, #db2777); }
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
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
        
        .chart-container { height: 280px; position: relative; }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .stat-number { font-size: 1.6rem; }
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

<!-- ===== SIDEBAR COMPLÈTE AVEC TOUS LES LIENS ===== -->
<aside class="sidebar" id="sidebar">
    <!-- Logo -->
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

    <!-- User Profile -->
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

    <!-- Navigation avec TOUS les liens actifs -->
    <nav class="p-4 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link active">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link">
            <i class="fas fa-users"></i> Utilisateurs
            <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $totalUsers ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="sidebar-link">
            <i class="fas fa-box"></i> Produits
            <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $totalProducts ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link">
            <i class="fas fa-tags"></i> Catégories
        </a>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i> Commandes
            <span class="ml-auto bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingOrders ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.payments.index') }}" class="sidebar-link">
            <i class="fas fa-credit-card"></i> Paiements
        </a>
        <a href="{{ route('admin.notifications.index') }}" class="sidebar-link">
            <i class="fas fa-bell"></i> Notifications
            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $unreadNotifications ?? 0 }}</span>
        </a>
        <a href="{{ route('admin.reports.index') }}" class="sidebar-link">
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
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-black text-gray-800">Tableau de bord</h2>
            <p class="text-gray-500 text-sm">
                <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                {{ now()->translatedFormat('l d F Y') }}
            </p>
            <p class="text-gray-400 text-sm mt-1">
                <i class="fas fa-user-circle text-green-600 mr-2"></i>
                Bienvenue, {{ Auth::user()->name }} ! 👋
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.notifications.index') }}" class="relative">
                <span class="bg-white p-3 rounded-xl shadow-sm border border-gray-200 inline-block hover:bg-gray-50 transition">
                    <i class="fas fa-bell text-xl text-gray-600"></i>
                    @if(($unreadNotifications ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center">
                            {{ $unreadNotifications }}
                        </span>
                    @endif
                </span>
            </a>
            <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-200">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=16920c&color=fff&size=28" 
                     class="w-7 h-7 rounded-full" alt="">
                <span class="text-sm font-bold text-gray-700 hidden sm:inline">{{ Auth::user()->name }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Cards avec liens -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('admin.users.index') }}" class="stat-card no-underline">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Utilisateurs</p>
                    <p class="stat-number">{{ number_format($totalUsers ?? 0) }}</p>
                    <p class="text-green-600 text-xs font-bold mt-2">
                        <i class="fas fa-arrow-up"></i> +{{ $usersGrowth ?? 12 }}% ce mois
                    </p>
                </div>
                <div class="stat-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.products.index') }}" class="stat-card no-underline">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Produits</p>
                    <p class="stat-number">{{ number_format($totalProducts ?? 0) }}</p>
                    <p class="text-green-600 text-xs font-bold mt-2">
                        <i class="fas fa-arrow-up"></i> +{{ $productsGrowth ?? 8 }}% ce mois
                    </p>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="fas fa-box"></i>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="stat-card no-underline">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Commandes</p>
                    <p class="stat-number">{{ number_format($totalOrders ?? 0) }}</p>
                    <p class="text-green-600 text-xs font-bold mt-2">
                        <i class="fas fa-arrow-up"></i> +{{ $ordersGrowth ?? 25 }}% ce mois
                    </p>
                </div>
                <div class="stat-icon bg-danger">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.payments.index') }}" class="stat-card no-underline">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Chiffre d'affaires</p>
                    <p class="stat-number">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }} CFA</p>
                    <p class="text-green-600 text-xs font-bold mt-2">
                        <i class="fas fa-arrow-up"></i> +{{ $revenueGrowth ?? 18 }}% ce mois
                    </p>
                </div>
                <div class="stat-icon bg-info">
                    <i class="fas fa-credit-card"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('admin.orders.index', ['status' => 'en_attente']) }}" class="stat-card no-underline">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-purple" style="width: 44px; height: 44px; font-size: 1.1rem;">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En attente</p>
                    <p class="text-2xl font-black text-gray-800">{{ $pendingOrders ?? 0 }}</p>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.orders.index', ['date' => 'today']) }}" class="stat-card no-underline">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-pink" style="width: 44px; height: 44px; font-size: 1.1rem;">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Aujourd'hui</p>
                    <p class="text-2xl font-black text-gray-800">{{ $todayOrders ?? 0 }}</p>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="stat-card no-underline">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-warning" style="width: 44px; height: 44px; font-size: 1.1rem;">
                    <i class="fas fa-tags"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Catégories</p>
                    <p class="text-2xl font-black text-gray-800">{{ $totalCategories ?? 0 }}</p>
                </div>
            </div>
        </a>
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="stat-icon bg-info" style="width: 44px; height: 44px; font-size: 1.1rem;">
                    <i class="fas fa-percent"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Conversion</p>
                    <p class="text-2xl font-black text-gray-800">{{ $conversionRate ?? 0 }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-800 flex items-center gap-2">
                    <i class="fas fa-chart-line text-green-600"></i>
                    Evolution des commandes
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-green-600 hover:underline">
                    Voir tout →
                </a>
            </div>
            <div class="chart-container">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
            <h3 class="text-lg font-black text-gray-800 mb-6 flex items-center gap-2">
                <i class="fas fa-chart-pie text-green-600"></i>
                Repartition des roles
            </h3>
            <div class="chart-container" style="height: 220px;">
                <canvas id="rolesChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                <div>
                    <p class="text-xs text-gray-500">Agriculteurs</p>
                    <p class="font-bold text-gray-800">{{ $agriculteursCount ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Acheteurs</p>
                    <p class="font-bold text-gray-800">{{ $acheteursCount ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Admins</p>
                    <p class="font-bold text-gray-800">{{ $adminsCount ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders avec lien -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <h3 class="text-lg font-black text-gray-800 flex items-center gap-2">
                <i class="fas fa-clock text-green-600"></i>
                Dernieres commandes
            </h3>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-green-600 hover:underline">
                Voir tout <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-100">
                        <th class="text-left py-3 px-4 text-xs font-bold uppercase text-gray-400">ID</th>
                        <th class="text-left py-3 px-4 text-xs font-bold uppercase text-gray-400">Client</th>
                        <th class="text-left py-3 px-4 text-xs font-bold uppercase text-gray-400">Total</th>
                        <th class="text-left py-3 px-4 text-xs font-bold uppercase text-gray-400">Statut</th>
                        <th class="text-left py-3 px-4 text-xs font-bold uppercase text-gray-400">Paiement</th>
                        <th class="text-left py-3 px-4 text-xs font-bold uppercase text-gray-400">Date</th>
                        <th class="text-left py-3 px-4 text-xs font-bold uppercase text-gray-400">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders ?? [] as $order)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                        <td class="py-3 px-4 font-bold text-gray-800">#{{ $order->id }}</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <img src="https://ui-avatars.com/api/?name={{ $order->user->name ?? 'Inconnu' }}&background=16920c&color=fff&size=24" 
                                     class="w-6 h-6 rounded-full" alt="">
                                <span>{{ $order->user->name ?? 'Inconnu' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 font-bold text-green-600">
                            {{ number_format($order->total_price ?? 0, 0, ',', ' ') }} CFA
                        </td>
                        <td class="py-3 px-4">
                            <span class="badge 
                                @if($order->status == 'livree' || $order->status == 'livre') badge-success
                                @elseif($order->status == 'en_attente') badge-warning
                                @elseif($order->status == 'annulee') badge-danger
                                @elseif($order->status == 'confirmee') badge-info
                                @elseif($order->status == 'en_preparation') badge-purple
                                @else badge-gray @endif">
                                {{ $order->status ?? 'En attente' }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="badge
                                @if($order->payment_status == 'paye') badge-success
                                @elseif($order->payment_status == 'en_attente') badge-warning
                                @elseif($order->payment_status == 'echoue') badge-danger
                                @else badge-gray @endif">
                                {{ $order->payment_status ?? 'En attente' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-500">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="py-3 px-4">
                            <a href="{{ route('admin.orders.show', $order->id) }}" 
                               class="text-green-600 hover:text-green-800 transition text-sm" title="Voir la commande">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-400">
                            <i class="fas fa-inbox text-3xl block mb-2"></i>
                            Aucune commande recente
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits reservés. | Dashboard v1.0</p>
    </div>

</main>

<!-- ===== SCRIPTS ===== -->
<script>
    // Toggle Sidebar
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    // Orders Chart
    var ctx = document.getElementById('ordersChart').getContext('2d');
    var ordersData = <?php echo json_encode($ordersData ?? [12, 19, 15, 27, 24, 30]); ?>;
    var months = <?php echo json_encode($months ?? ['Jan', 'Fev', 'Mar', 'Avr', 'Mai', 'Juin']); ?>;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Commandes',
                data: ordersData,
                borderColor: '#16920c',
                backgroundColor: 'rgba(22, 146, 12, 0.08)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#16920c',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointRadius: 5,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Roles Chart
    var ctx2 = document.getElementById('rolesChart').getContext('2d');
    var agriculteurs = <?php echo json_encode($agriculteursCount ?? 0); ?>;
    var acheteurs = <?php echo json_encode($acheteursCount ?? 0); ?>;
    var admins = <?php echo json_encode($adminsCount ?? 0); ?>;

    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Agriculteurs', 'Acheteurs', 'Admins'],
            datasets: [{
                data: [agriculteurs, acheteurs, admins],
                backgroundColor: ['#16920c', '#f59e0b', '#3b82f6'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { size: 12, weight: '700' },
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
</script>

</body>
</html>