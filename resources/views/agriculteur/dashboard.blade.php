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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Jost', sans-serif; background: #f0f2f5; }
        
        /* Sidebar */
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
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #16920c, #0d6b06);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover::before {
            opacity: 1;
        }
        
        .stat-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 2rem;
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
            font-size: 1.3rem;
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
        .bg-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        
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
        
        .btn {
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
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
        
        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px) scale(1.03);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
        }
        
        .table-container table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table-container th {
            padding: 12px 16px;
            text-align: center;
            font-size: 0.65rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            border-bottom: 2px solid #f1f5f9;
            background: #f8fafc;
        }
        
        .table-container td {
            padding: 10px 16px;
            font-size: 0.85rem;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
            text-align: center;
        }
        
        .table-container tbody tr {
            transition: all 0.2s ease;
        }
        
        .table-container tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
        }
        
        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        .zoom-in { animation: zoomIn 0.4s ease-out forwards; }
        .pulse { animation: pulse 2s infinite; }
        
        .chart-container {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            padding: 24px;
            transition: all 0.3s ease;
        }
        
        .chart-container:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .radar-card {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            border-radius: 20px;
            padding: 24px;
            border: 1px solid #334155;
            transition: all 0.3s ease;
            color: white;
        }
        
        .radar-card:hover {
            border-color: #16920c;
            box-shadow: 0 8px 30px rgba(22, 146, 12, 0.1);
        }
        
        .stock-bar {
            height: 6px;
            border-radius: 10px;
            background: #e5e7eb;
            overflow: hidden;
        }
        
        .stock-bar-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 1s ease;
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
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Agriculteur</p>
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
        <a href="{{ route('agriculteur.dashboard') }}" class="sidebar-link active">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('agriculteur.products.index') }}" class="sidebar-link">
            <i class="fas fa-box"></i> Mes produits
            <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $productsCount ?? 0 }}</span>
        </a>
        <a href="{{ route('agriculteur.products.create') }}" class="sidebar-link">
            <i class="fas fa-plus-circle"></i> Ajouter un produit
        </a>
        <a href="{{ route('agriculteur.orders.sales') }}" class="sidebar-link">
            <i class="fas fa-shopping-bag"></i> Mes ventes
        </a>
        <a href="{{ route('agriculteur.logistics.index') }}" class="sidebar-link">
            <i class="fas fa-truck"></i> Suivi logistique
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
            <h2 class="text-3xl font-black text-gray-800">🌾 Tableau de bord</h2>
            <p class="text-gray-500 text-sm">
                <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                {{ now()->translatedFormat('l d F Y') }}
            </p>
            <p class="text-gray-400 text-sm mt-1">
                <i class="fas fa-box text-green-600 mr-2"></i>
                {{ $productsCount ?? 0 }} produits en ligne
            </p>
        </div>
        <div class="flex items-center gap-3 mx-auto md:mx-0">
            <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-200 flex items-center gap-2">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-xs font-bold text-gray-600">🟢 Système en ligne</span>
            </div>
            <a href="{{ route('agriculteur.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouveau produit
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="stat-card zoom-in" style="animation-delay: 0.05s">
            <div class="stat-icon bg-primary"><i class="fas fa-box"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total produits</p>
            <p class="stat-number text-green-600">{{ $productsCount ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.1s">
            <div class="stat-icon bg-amber"><i class="fas fa-shopping-bag"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Ventes</p>
            <p class="stat-number text-amber-600">{{ $salesCount ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.15s">
            <div class="stat-icon bg-orange"><i class="fas fa-clock"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En attente</p>
            <p class="stat-number text-orange-600">{{ $pendingOrders ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.2s">
            <div class="stat-icon bg-purple"><i class="fas fa-money-bill-wave"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Revenus</p>
            <p class="stat-number text-purple-600">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="chart-container lg:col-span-2 zoom-in" style="animation-delay: 0.25s">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="text-lg font-black text-gray-800">📊 Flux transactionnel</h3>
                    <p class="text-xs text-gray-400">Ventes des 7 derniers jours (FCFA)</p>
                </div>
                <span class="badge badge-success">📈 En direct</span>
            </div>
            <div class="h-[300px]">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="radar-card zoom-in" style="animation-delay: 0.3s">
            <h3 class="text-lg font-black text-white mb-4 flex items-center gap-2">
                <i class="fas fa-satellite-dish text-green-500"></i> Radar logistique
            </h3>
            <div class="space-y-4">
                <div class="bg-white/5 rounded-xl p-4 border border-white/5 hover:bg-white/10 transition">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-green-400">🚚 Livraison #452</span>
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    </div>
                    <p class="text-sm font-medium text-white/80">Zone : Abomey-Calavi</p>
                    <p class="text-xs text-gray-400 mt-1"><i class="fas fa-clock mr-1"></i> Arrivée dans 12 min</p>
                </div>
                <div class="bg-white/5 rounded-xl p-4 border border-white/5 opacity-50">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-bold text-gray-400">🚚 Livraison #09</span>
                    </div>
                    <p class="text-sm font-medium text-white/60">Route de Porto-Novo</p>
                </div>
                <button class="w-full mt-4 py-3 border border-white/20 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-white hover:text-gray-900 transition">
                    <i class="fas fa-plus mr-2"></i> Affecter un transporteur
                </button>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 fade-in-up" style="animation-delay: 0.35s">
        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <h3 class="text-lg font-black text-gray-800 flex items-center gap-2 mx-auto md:mx-0">
                <i class="fas fa-list text-green-600"></i>
                Mes produits
                <span class="text-sm font-normal text-gray-400 ml-2">
                    ({{ $products->count() ?? 0 }} résultats)
                </span>
            </h3>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Ville</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr class="zoom-in" style="animation-delay: {{ $loop->iteration * 0.03 }}s">
                        <td>
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/50x50/16920c/FFFFFF?text=' . urlencode(substr($product->name, 0, 2)) }}" 
                                 class="product-image" alt="{{ $product->name }}">
                        </td>
                        <td>
                            <div class="text-left">
                                <p class="font-bold text-gray-800">{{ $product->name }}</p>
                                <p class="text-xs text-gray-400">{{ Str::limit($product->description, 30) }}</p>
                            </div>
                        </td>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                        <td class="font-bold text-green-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</td>
                        <td>
                            <div class="flex flex-col items-center gap-1">
                                <span class="font-bold">{{ $product->stock_quantity }}</span>
                                <div class="stock-bar w-full max-w-[80px]">
                                    <div class="stock-bar-fill 
                                        @if($product->stock_quantity > 20) bg-green-500
                                        @elseif($product->stock_quantity > 0) bg-yellow-500
                                        @else bg-red-500 @endif" 
                                        style="width: {{ min(100, ($product->stock_quantity / 100) * 100) }}%">
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->city ?? 'N/A' }}</td>
                        <td>
                            <span class="badge 
                                @if($product->is_available) badge-success
                                @else badge-danger @endif">
                                @if($product->is_available) Disponible @else Indisponible @endif
                            </span>
                        </td>
                        <td>
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('agriculteur.products.show', $product->slug) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition hover:scale-110 inline-block" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('agriculteur.products.edit', $product->id) }}" 
                                   class="text-green-600 hover:text-green-800 transition hover:scale-110 inline-block" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('agriculteur.products.destroy', $product->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition hover:scale-110" title="Supprimer" onclick="return confirm('Supprimer ce produit ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12">
                            <i class="fas fa-box-open text-4xl text-gray-300 block mb-4"></i>
                            <p class="text-gray-400 font-bold">Aucun produit trouvé</p>
                            <p class="text-gray-300 text-sm mt-1">Commencez par ajouter votre premier produit</p>
                            <a href="{{ route('agriculteur.products.create') }}" class="btn btn-primary mt-4 inline-flex">
                                <i class="fas fa-plus"></i> Ajouter un produit
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Tableau de bord Agriculteur v1.0</p>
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

    // Chart.js
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart');
        if (ctx) {
            const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(22, 146, 12, 0.3)');
            gradient.addColorStop(1, 'rgba(22, 146, 12, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                    datasets: [{
                        label: 'Ventes (FCFA)',
                        data: [12000, 19000, 15000, 28000, 35000, 42000, 38000],
                        borderColor: '#16920c',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointRadius: 5,
                        pointBackgroundColor: '#16920c',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' FCFA';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            grid: { color: '#f1f5f9' },
                            ticks: { 
                                font: { size: 10, weight: 'bold' },
                                color: '#94a3b8',
                                callback: function(value) {
                                    return value.toLocaleString() + ' FCFA';
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { 
                                font: { size: 10, weight: 'bold' },
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });
        }
    });
</script>

</body>
</html>