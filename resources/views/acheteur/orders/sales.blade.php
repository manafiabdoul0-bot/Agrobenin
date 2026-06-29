<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mes ventes - AgroBénin</title>
    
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
        .bg-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        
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
        
        .status-pill { 
            padding: 4px 12px; 
            border-radius: 12px; 
            font-size: 0.6rem; 
            font-weight: 900; 
            text-transform: uppercase; 
            letter-spacing: 0.05em; 
        }
        .status-paid { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
        .status-shipped { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }
        .status-delivered { background: #fdf2f8; color: #db2777; border: 1px solid #fce7f3; }
        
        .sales-card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .sales-card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .table-row {
            transition: all 0.2s ease;
        }
        
        .table-row:hover {
            background: #f8fafc;
        }
        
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
        
        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px) scale(1.03);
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
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .stat-number { font-size: 1.4rem; }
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
        <a href="{{ route('agriculteur.dashboard') }}" class="sidebar-link">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('agriculteur.products.index') }}" class="sidebar-link">
            <i class="fas fa-box"></i> Mes produits
        </a>
        <a href="{{ route('agriculteur.products.create') }}" class="sidebar-link">
            <i class="fas fa-plus-circle"></i> Ajouter un produit
        </a>
        <a href="{{ route('agriculteur.orders.sales') }}" class="sidebar-link active">
            <i class="fas fa-shopping-bag"></i> Mes ventes
            <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $sales->count() }}</span>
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

    <div class="fade-in-up w-full">

        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800">💰 Mes ventes</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-shopping-bag text-green-600 mr-2"></i>
                    {{ $sales->count() }} vente(s) au total
                </p>
            </div>
            <a href="{{ route('agriculteur.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-8">
            <div class="stat-card zoom-in" style="animation-delay: 0.05s">
                <div class="stat-icon bg-primary"><i class="fas fa-hand-holding-usd"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Chiffre d'affaires</p>
                <p class="stat-number text-green-600">
                    {{ number_format($sales->sum(fn($s) => $s->price_at_purchase * $s->quantity), 0, ',', ' ') }} FCFA
                </p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.1s">
                <div class="stat-icon bg-amber"><i class="fas fa-shopping-cart"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Nombre de colis</p>
                <p class="stat-number text-amber-600">{{ $sales->count() }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.15s">
                <div class="stat-icon bg-blue"><i class="fas fa-truck"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Taux de livraison</p>
                @php $delivered = $sales->where('status', 'livré')->count(); @endphp
                <p class="stat-number text-blue-600">{{ $sales->count() > 0 ? round(($delivered / $sales->count()) * 100) : 0 }}%</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.2s">
                <div class="stat-icon bg-purple"><i class="fas fa-layer-group"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Filières actives</p>
                <p class="stat-number text-purple-600">{{ $sales->unique('product.category_id')->count() }}</p>
            </div>
        </div>

        <!-- Sales Table -->
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden zoom-in" style="animation-delay: 0.25s">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-black text-gray-800">📋 Historique des ventes</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Réf & Date</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Produit</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Client</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Montant</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr class="border-b border-gray-100 table-row">
                            <td class="px-4 py-4">
                                <div>
                                    <span class="text-xs font-bold text-gray-800">#{{ $sale->order->order_number ?? 'CMD-'.$sale->id }}</span>
                                    <br>
                                    <span class="text-[10px] text-gray-400">{{ $sale->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/'.$sale->product->image) }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200" onerror="this.src='https://via.placeholder.com/40'">
                                    <div>
                                        <p class="font-bold text-gray-800 text-sm">{{ $sale->product->name }}</p>
                                        <p class="text-[10px] text-gray-400">Qté: {{ $sale->quantity }} {{ $sale->product->unit }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div>
                                    <p class="font-bold text-gray-800 text-sm">{{ $sale->order->user->name ?? 'N/A' }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $sale->order->delivery_city ?? 'Cotonou' }}</p>
                                    <a href="https://wa.me/{{ $sale->order->user->phone ?? '' }}" target="_blank" class="text-green-600 text-[10px] font-bold hover:text-green-800">
                                        <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                                    </a>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-bold text-green-600 text-lg">
                                    {{ number_format($sale->price_at_purchase * $sale->quantity, 0, ',', ' ') }} FCFA
                                </p>
                            </td>
                            <td class="px-4 py-4 text-center">
                                @php
                                    $st = $sale->status;
                                    $class = ($st == 'payé') ? 'badge-success' : (($st == 'livré') ? 'badge-purple' : 'badge-warning');
                                    $icon = ($st == 'payé') ? '💰' : (($st == 'livré') ? '✅' : '🚀');
                                @endphp
                                <span class="badge {{ $class }}">
                                    {{ $icon }} {{ $st ?? 'En attente' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <form action="{{ route('agriculteur.orders.update-status', $sale->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 bg-gray-50 focus:border-green-500 focus:ring-2 focus:ring-green-500/20 outline-none">
                                        <option value="payé" {{ ($st ?? '') == 'payé' ? 'selected' : '' }}>💰 Payé</option>
                                        <option value="en_route" {{ ($st ?? '') == 'en_route' ? 'selected' : '' }}>🚀 En route</option>
                                        <option value="livré" {{ ($st ?? '') == 'livré' ? 'selected' : '' }}>✅ Livré</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12">
                                <i class="fas fa-shopping-bag text-4xl text-gray-300 block mb-4"></i>
                                <p class="text-gray-400 font-bold">Aucune vente pour le moment</p>
                                <p class="text-gray-300 text-sm mt-1">Les commandes apparaîtront ici</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(method_exists($sales, 'links'))
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $sales->links() }}
            </div>
            @endif
        </div>

        <!-- Radar GDI -->
        <div class="mt-8 bg-slate-900 rounded-2xl p-8 text-white relative overflow-hidden zoom-in" style="animation-delay: 0.3s">
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-green-400">Radar Logistique Actif</span>
                </div>
                <h3 class="text-2xl font-black uppercase tracking-tighter">Suivi global GDI</h3>
                <p class="text-gray-400 text-sm mt-2 max-w-lg">Visualisez la position de tous vos colis en mouvement sur la carte nationale du Bénin.</p>
                <a href="{{ route('agriculteur.logistics.index') }}" class="inline-block mt-4 bg-white text-slate-900 px-6 py-3 rounded-xl font-bold text-sm hover:bg-green-600 hover:text-white transition">
                    <i class="fas fa-satellite mr-2"></i> Ouvrir le radar
                </a>
            </div>
            <i class="fas fa-truck absolute -bottom-8 -right-8 text-[12rem] text-white/5 transform rotate-12"></i>
        </div>

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Gestion des ventes v1.0</p>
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