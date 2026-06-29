<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mes commandes - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: #16920c; border-radius: 10px; }
        
        .sidebar-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            position: relative;
        }
        
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%) scaleX(0);
            width: 4px;
            height: 24px;
            background: #16920c;
            border-radius: 0 4px 4px 0;
            transition: transform 0.3s ease;
        }
        
        .sidebar-link:hover::before {
            transform: translateY(-50%) scaleX(1);
        }
        
        .sidebar-link:hover {
            background: rgba(22, 146, 12, 0.06);
            transform: translateX(5px);
            color: #16920c;
        }
        
        .sidebar-link.active {
            background: #16920c;
            color: white;
        }
        
        .sidebar-link.active i { color: white !important; }
        .sidebar-link.active::before { background: white; transform: translateY(-50%) scaleX(1); }
        .sidebar-link i { width: 20px; text-align: center; color: #16920c; }
        .sidebar-link.active i { color: white !important; }
        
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
        
        .stepper-item { 
            position: relative; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            flex: 1; 
        }
        
        .stepper-item::after { 
            content: ""; 
            position: absolute; 
            top: 1.25rem; 
            left: 50%; 
            width: 100%; 
            height: 2px; 
            background: rgba(255,255,255,0.2);
            z-index: 1; 
        }
        
        .stepper-item:last-child::after { content: none; }
        .stepper-active .step-counter { background: #16920c; color: white; border-color: #16920c; box-shadow: 0 0 20px rgba(22, 146, 12, 0.5); transform: scale(1.1); }
        .stepper-active::after { background: #16920c; }
        
        .step-counter { 
            position: relative; 
            z-index: 5; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            width: 2.5rem; 
            height: 2.5rem; 
            border-radius: 50%; 
            background: rgba(255,255,255,0.1); 
            border: 2px solid rgba(255,255,255,0.3); 
            font-weight: 800; 
            font-size: 12px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::after {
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
        
        .stat-card:hover::after {
            opacity: 1;
        }
        
        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 900;
            line-height: 1.2;
            transition: all 0.3s ease;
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
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(-5deg);
        }
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .bg-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .bg-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        
        .order-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 24px;
            position: relative;
        }
        
        .order-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #16920c, #22c55e, #16920c);
            background-size: 200% 100%;
            animation: gradientMove 3s ease-in-out infinite;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .order-card:hover::before {
            opacity: 1;
        }
        
        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .order-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            border-color: #16920c;
        }
        
        .order-header {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            padding: 20px 32px;
            color: white;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        
        .order-body {
            padding: 24px 32px;
            background: white;
        }
        
        .order-footer {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            padding: 16px 32px;
            border-top: 1px solid #dcfce7;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        
        .order-item {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }
        
        .order-item:hover {
            background: #f8fafc;
            border-radius: 12px;
            padding: 16px;
            margin: 0 -16px;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-item-image {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #e5e7eb;
            transition: all 0.4s ease;
        }
        
        .order-item:hover .order-item-image {
            transform: scale(1.05);
            border-color: #16920c;
        }
        
        .badge {
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            display: inline-block;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }
        
        .badge:hover {
            transform: scale(1.05);
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        
        @keyframes pulse-ring {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(22, 146, 12, 0.4); }
            100% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(22, 146, 12, 0); }
        }
        
        .fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }
        .zoom-in { animation: zoomIn 0.6s ease-out forwards; }
        .float { animation: float 3s ease-in-out infinite; }
        .pulse-ring { animation: pulse-ring 2s ease-in-out infinite; }
        
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }
        
        .btn {
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.85rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #16920c, #0d6b06);
            color: white;
            box-shadow: 0 4px 15px rgba(22, 146, 12, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 30px rgba(22, 146, 12, 0.4);
        }
        
        .btn-secondary {
            background: #e5e7eb;
            color: #475569;
        }
        
        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-3px);
        }
        
        .btn-outline {
            background: transparent;
            color: #16920c;
            border: 2px solid #16920c;
        }
        
        .btn-outline:hover {
            background: #16920c;
            color: white;
            transform: translateY(-3px);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 30px rgba(239, 68, 68, 0.3);
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .stat-number { font-size: 1.4rem; }
            .order-header { padding: 16px; flex-direction: column; align-items: stretch; }
            .order-body { padding: 16px; }
            .order-footer { padding: 16px; flex-direction: column; align-items: stretch; text-align: center; }
            .order-item { flex-direction: column; align-items: center; text-align: center; }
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
            transition: all 0.3s ease;
        }
        
        .menu-toggle:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        }
        
        @media (max-width: 768px) {
            .menu-toggle { display: block; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 45;
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            .sidebar-overlay.active { display: block; opacity: 1; }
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
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .toast.show { transform: translateX(0); }
        .toast-success { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .toast-error { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .toast-info { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        
        .toast-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .empty-state {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .pagination-container {
            margin-top: 32px;
            display: flex;
            justify-content: center;
        }
        
        .pagination-container .pagination {
            display: flex;
            gap: 8px;
        }
        
        .pagination-container .pagination .page-item {
            list-style: none;
        }
        
        .pagination-container .pagination .page-link {
            padding: 10px 16px;
            border-radius: 12px;
            background: white;
            border: 1px solid #e5e7eb;
            color: #475569;
            font-weight: 700;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .pagination-container .pagination .page-link:hover {
            background: #16920c;
            color: white;
            border-color: #16920c;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(22, 146, 12, 0.3);
        }
        
        .pagination-container .pagination .active .page-link {
            background: #16920c;
            color: white;
            border-color: #16920c;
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
            <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white shadow-lg">
                <i class="fa fa-leaf text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">AgroBénin</h1>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Acheteur</p>
            </div>
        </div>
    </div>

    <div class="p-4 mx-4 mt-4 bg-green-50 rounded-xl border border-green-100">
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=16920c&color=fff&size=36" 
                 class="w-9 h-9 rounded-full border-2 border-white shadow-md" alt="">
            <div>
                <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    <nav class="p-4 space-y-1">
        <a href="{{ route('acheteur.dashboard') }}" class="sidebar-link">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('acheteur.orders.index') }}" class="sidebar-link active">
            <i class="fas fa-shopping-bag"></i> Mes commandes
            <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $orders->count() }}</span>
        </a>
        <a href="{{ route('acheteur.cart.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i> Mon panier
        </a>
        <a href="{{ route('acheteur.favorites.index') }}" class="sidebar-link">
            <i class="fas fa-heart"></i> Mes favoris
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
                <h2 class="text-3xl font-black text-gray-800">
                    <i class="fas fa-shopping-bag text-green-600 mr-3"></i>
                    Mes commandes
                </h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-box text-green-600 mr-2"></i>
                    {{ $orders->count() }} commande(s) au total
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('acheteur.orders.export') }}" class="btn btn-primary text-sm">
                    <i class="fas fa-download"></i> Exporter
                </a>
                <a href="{{ route('home') }}" class="btn btn-secondary text-sm">
                    <i class="fas fa-shopping-basket"></i> Acheter
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="stat-card zoom-in delay-1">
                <div class="stat-icon bg-primary"><i class="fas fa-receipt"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total commandes</p>
                <p class="stat-number text-green-600">{{ $orders->count() }}</p>
            </div>
            <div class="stat-card zoom-in delay-2">
                <div class="stat-icon bg-amber"><i class="fas fa-clock"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En attente</p>
                <p class="stat-number text-amber-600">{{ $orders->where('status', 'en_attente')->count() }}</p>
            </div>
            <div class="stat-card zoom-in delay-3">
                <div class="stat-icon bg-blue"><i class="fas fa-truck"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En livraison</p>
                <p class="stat-number text-blue-600">{{ $orders->whereIn('status', ['payé', 'en_route'])->count() }}</p>
            </div>
            <div class="stat-card zoom-in delay-4">
                <div class="stat-icon bg-purple"><i class="fas fa-wallet"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total dépensé</p>
                <p class="stat-number text-purple-600">{{ number_format($orders->sum('total_price'), 0, ',', ' ') }} FCFA</p>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-6 zoom-in delay-1">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-filter"></i> Filtrer :
                </span>
                <a href="{{ route('acheteur.orders.index') }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ !request('status') ? 'bg-green-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    Tous
                </a>
                <a href="{{ route('acheteur.orders.index', ['status' => 'en_attente']) }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ request('status') == 'en_attente' ? 'bg-amber-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    En attente
                </a>
                <a href="{{ route('acheteur.orders.index', ['status' => 'payé']) }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ request('status') == 'payé' ? 'bg-green-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    Payés
                </a>
                <a href="{{ route('acheteur.orders.index', ['status' => 'livré']) }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ request('status') == 'livré' ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    Livrés
                </a>
                <a href="{{ route('acheteur.orders.index', ['status' => 'annulé']) }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ request('status') == 'annulé' ? 'bg-red-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    Annulés
                </a>
            </div>
        </div>

        <!-- Orders List -->
        <div class="space-y-6">
            @forelse($orders as $order)
            <div class="order-card zoom-in" style="animation-delay: {{ $loop->iteration * 0.08 }}s">
                <!-- Header -->
                <div class="order-header">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-green-400 border border-white/10 font-black text-xl uppercase shadow-lg">
                            {{ substr($order->status, 0, 1) }}
                        </div>
                        <div>
                            <span class="text-[10px] font-black uppercase text-green-500 tracking-wider">
                                <i class="fas fa-hashtag mr-1"></i>{{ $order->order_number ?? 'CMD-'.$order->id }}
                            </span>
                            <h4 class="font-black text-lg flex items-center gap-2">
                                {{ $order->created_at->translatedFormat('d F Y') }}
                                <span class="text-xs font-normal opacity-50">{{ $order->created_at->format('H:i') }}</span>
                            </h4>
                        </div>
                    </div>

                    <!-- Stepper -->
                    <div class="flex w-full md:w-[300px]">
                        <div class="stepper-item {{ in_array($order->status, ['en_attente', 'payé', 'en_route', 'livré']) ? 'stepper-active' : '' }}">
                            <div class="step-counter"><i class="fas fa-check"></i></div>
                            <p class="text-[8px] font-black uppercase mt-2 opacity-50 text-white">Commandé</p>
                        </div>
                        <div class="stepper-item {{ in_array($order->status, ['payé', 'en_route', 'livré']) ? 'stepper-active' : '' }}">
                            <div class="step-counter"><i class="fas fa-truck-loading"></i></div>
                            <p class="text-[8px] font-black uppercase mt-2 opacity-50 text-white">Expédié</p>
                        </div>
                        <div class="stepper-item {{ $order->status == 'livré' ? 'stepper-active' : '' }}">
                            <div class="step-counter"><i class="fas fa-home"></i></div>
                            <p class="text-[8px] font-black uppercase mt-2 opacity-50 text-white">Livré</p>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="order-body">
                    @foreach($order->items as $item)
                    <div class="order-item">
                        <img src="{{ asset('storage/'.$item->product->image) }}" class="order-item-image" onerror="this.src='https://via.placeholder.com/64'">
                        <div class="flex-1">
                            <h5 class="font-bold text-gray-800">{{ $item->product->name }}</h5>
                            <p class="text-xs text-gray-500">
                                <i class="fas fa-user text-green-600 mr-1"></i> {{ $item->product->seller->name ?? 'N/A' }}
                                <span class="mx-2 text-gray-300">|</span>
                                <i class="fas fa-map-marker-alt text-red-500 mr-1"></i> {{ $item->product->city ?? 'Bénin' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Qté: <span class="font-bold">{{ $item->quantity }}</span></p>
                            <p class="font-bold text-green-600">{{ number_format(($item->price_at_purchase ?? $item->unit_price) * $item->quantity, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Footer -->
                <div class="order-footer">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-green-600 border border-green-200 font-black text-sm uppercase shadow-sm">
                            <i class="fas fa-satellite-dish"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-700">Traçabilité GDI</p>
                            <p class="text-[10px] text-gray-500">
                                <i class="fas fa-map-pin text-green-600 mr-1"></i>
                                {{ $order->delivery_city ?? 'Cotonou' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Total</p>
                            <span class="text-2xl font-black text-gray-800">{{ number_format($order->total_price, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex gap-2">
                            @if(in_array($order->status, ['payé', 'en_route']))
                                <a href="{{ route('acheteur.orders.track', $order->id) }}" class="btn btn-primary text-sm" title="Suivre">
                                    <i class="fas fa-satellite-dish"></i>
                                </a>
                            @endif
                            <a href="{{ route('acheteur.orders.show', $order->id) }}" class="btn btn-secondary text-sm" title="Détails">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(in_array($order->status, ['en_attente', 'payé']))
                                <form action="{{ route('acheteur.orders.cancel', $order->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger text-sm" title="Annuler" onclick="return confirm('Annuler cette commande ?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            @endif
                            @if($order->status == 'livré')
                                <a href="{{ route('acheteur.orders.invoice', $order->id) }}" class="btn btn-primary text-sm" title="Facture">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                                <form action="{{ route('acheteur.orders.reorder', $order->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="btn btn-amber text-sm" title="Récommander" style="background:linear-gradient(135deg,#f59e0b,#d97706);color:white;">
                                        <i class="fas fa-rotate"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state text-center py-16 bg-white rounded-3xl border-2 border-dashed border-gray-200">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shopping-bag text-5xl text-gray-300"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-600">Aucune commande</h3>
                <p class="text-gray-400 mt-2">Vous n'avez pas encore passé de commande.</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-6 inline-flex">
                    <i class="fas fa-shopping-basket"></i> Découvrir le marché
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(isset($orders) && $orders->hasPages())
            <div class="pagination-container">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Mes commandes v2.0</p>
    </div>

</main>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // AOS Animations
    AOS.init({
        duration: 800,
        once: true,
        offset: 100,
        easing: 'ease-out-cubic'
    });

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            info: 'fa-info-circle'
        };
        toast.innerHTML = `
            <div class="toast-icon"><i class="fas ${icons[type] || icons.info}"></i></div>
            <span>${message}</span>
        `;
        toast.className = `toast toast-${type} show`;
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // Fermer la sidebar en cliquant sur l'overlay
    document.getElementById('sidebarOverlay')?.addEventListener('click', function() {
        toggleSidebar();
    });

    // Fermer la sidebar avec Echap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('sidebar')?.classList.remove('open');
            document.getElementById('sidebarOverlay')?.classList.remove('active');
        }
    });

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif
</script>

</body>
</html>