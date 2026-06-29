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
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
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
        .bg-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .bg-red { background: linear-gradient(135deg, #ef4444, #dc2626); }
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
        
        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px) scale(1.03);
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
        
        .sale-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 20px;
            transition: all 0.3s ease;
            margin-bottom: 16px;
        }
        
        .sale-card:hover {
            border-color: #16920c;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .status-select {
            padding: 6px 12px;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            font-weight: 700;
            font-size: 0.75rem;
            font-family: 'Jost', sans-serif;
            background: white;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .status-select:focus {
            outline: none;
            border-color: #16920c;
        }
        
        .status-select option {
            font-weight: 600;
        }
        
        .empty-state {
            background: white;
            border-radius: 24px;
            border: 2px dashed #e5e7eb;
            padding: 60px 20px;
            text-align: center;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 16px;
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
        </a>
        <a href="{{ route('agriculteur.logistics.index') }}" class="sidebar-link">
            <i class="fas fa-truck"></i> Suivi logistique
        </a>
        <a href="{{ route('agriculteur.notifications.index') }}" class="sidebar-link">
            <i class="fas fa-bell"></i> Notifications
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
                <h2 class="text-3xl font-black text-gray-800">📦 Mes ventes</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-shopping-bag text-green-600 mr-2"></i>
                    {{ $sales->count() ?? 0 }} vente(s) au total
                </p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="stat-card zoom-in" style="animation-delay: 0.05s">
                <div class="stat-icon bg-primary"><i class="fas fa-shopping-bag"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total ventes</p>
                <p class="stat-number text-green-600">{{ $sales->count() ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.1s">
                <div class="stat-icon bg-amber"><i class="fas fa-clock"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En attente</p>
                <p class="stat-number text-amber-600">{{ $sales->where('status', 'en_attente')->count() ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.15s">
                <div class="stat-icon bg-blue"><i class="fas fa-truck"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En livraison</p>
                <p class="stat-number text-blue-600">{{ $sales->where('status', 'en_cours')->count() ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.2s">
                <div class="stat-icon bg-success"><i class="fas fa-check-circle"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Livrées</p>
                <p class="stat-number text-green-600">{{ $sales->where('status', 'livrée')->count() ?? 0 }}</p>
            </div>
        </div>

        <!-- Liste des ventes -->
        @if($sales->isNotEmpty())
            <div class="space-y-4">
                @foreach($sales as $item)
                <div class="sale-card zoom-in" style="animation-delay: {{ $loop->iteration * 0.05 }}s">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <!-- Info produit -->
                        <div class="flex items-center gap-4">
                            <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : 'https://via.placeholder.com/60' }}" 
                                 class="w-16 h-16 rounded-xl object-cover border border-gray-200" 
                                 onerror="this.src='https://via.placeholder.com/60'">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $item->product->name }}</h4>
                                <p class="text-sm text-gray-500">
                                    <i class="fas fa-user text-green-600 mr-1"></i> 
                                    {{ $item->order->user->name ?? 'Acheteur' }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $item->created_at->translatedFormat('d F Y H:i') }}
                                </p>
                            </div>
                        </div>

                        <!-- Quantité & Prix -->
                        <div class="text-center">
                            <p class="text-sm text-gray-500">Quantité</p>
                            <p class="font-bold text-gray-800">{{ $item->quantity }}</p>
                        </div>

                        <div class="text-center">
                            <p class="text-sm text-gray-500">Total</p>
                            <p class="font-bold text-green-600">{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} FCFA</p>
                        </div>

                        <!-- Statut -->
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Statut</p>
                            <form action="{{ route('agriculteur.orders.update-status', $item->id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <option value="en_attente" {{ $item->status == 'en_attente' ? 'selected' : '' }}>⏳ En attente</option>
                                    <option value="confirmée" {{ $item->status == 'confirmée' ? 'selected' : '' }}>✅ Confirmée</option>
                                    <option value="préparation" {{ $item->status == 'préparation' ? 'selected' : '' }}>🔧 En préparation</option>
                                    <option value="expédiée" {{ $item->status == 'expédiée' ? 'selected' : '' }}>🚚 Expédiée</option>
                                    <option value="livrée" {{ $item->status == 'livrée' ? 'selected' : '' }}>📦 Livrée</option>
                                    <option value="annulée" {{ $item->status == 'annulée' ? 'selected' : '' }}>❌ Annulée</option>
                                </select>
                            </form>
                        </div>

                        <!-- Badge -->
                        <div>
                            <span class="badge 
                                @if($item->status == 'livrée') badge-success
                                @elseif($item->status == 'en_attente') badge-warning
                                @elseif($item->status == 'annulée') badge-danger
                                @else badge-info @endif">
                                {{ $item->status }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <!-- Empty state -->
            <div class="empty-state fade-in-up">
                <i class="fas fa-shopping-bag"></i>
                <h3 class="text-2xl font-black text-gray-600">Aucune vente</h3>
                <p class="text-gray-400 mt-2">Vous n'avez pas encore de ventes.</p>
                <a href="{{ route('agriculteur.products.index') }}" class="btn btn-primary mt-6 inline-flex">
                    <i class="fas fa-box"></i> Voir mes produits
                </a>
            </div>
        @endif

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Mes ventes v1.0</p>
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