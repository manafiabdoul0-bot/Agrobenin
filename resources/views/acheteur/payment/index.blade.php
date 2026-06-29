<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mes paiements - AgroBénin</title>
    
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
        
        .stat-card:hover .stat-number {
            transform: scale(1.05);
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
        .bg-red { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .bg-green { background: linear-gradient(135deg, #22c55e, #16a34a); }
        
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
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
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
        
        .payment-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 16px;
            position: relative;
        }
        
        .payment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #16920c, #22c55e, #16920c);
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .payment-card:hover::before {
            opacity: 1;
        }
        
        .payment-card:hover {
            border-color: #16920c;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            transform: translateY(-6px);
        }
        
        .payment-header {
            padding: 16px 24px;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        
        .payment-body {
            padding: 16px 24px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        
        .payment-method-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }
        
        .payment-card:hover .payment-method-icon {
            transform: scale(1.1) rotate(-5deg);
        }
        
        .bg-mtn { background: #ffcc00; color: #1a1a2e; }
        .bg-moov { background: #0055a5; color: white; }
        .bg-orange { background: #ff6600; color: white; }
        .bg-wave { background: #00b894; color: white; }
        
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
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            .sidebar-overlay.active { display: block; opacity: 1; }
            .payment-header { flex-direction: column; align-items: stretch; }
            .payment-body { flex-direction: column; align-items: stretch; text-align: center; }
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
        <a href="{{ route('acheteur.orders.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-bag"></i> Mes commandes
        </a>
        <a href="{{ route('acheteur.cart.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i> Mon panier
        </a>
        <a href="{{ route('acheteur.favorites.index') }}" class="sidebar-link">
            <i class="fas fa-heart"></i> Mes favoris
        </a>
        <a href="{{ route('acheteur.payment.index') }}" class="sidebar-link active">
            <i class="fas fa-credit-card"></i> Mes paiements
            <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">
                {{ $payments->total() ?? 0 }}
            </span>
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
                <h2 class="text-3xl font-black text-gray-800">
                    <i class="fas fa-credit-card text-green-600 mr-3"></i>
                    Mes paiements
                </h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-wallet text-green-600 mr-2"></i>
                    {{ $payments->total() ?? 0 }} transaction(s) au total
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('acheteur.payment.export') }}" class="btn btn-primary text-sm">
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
                <div class="stat-icon bg-green"><i class="fas fa-check-circle"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Réussis</p>
                <p class="stat-number text-green-600">{{ $stats['successful'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in delay-2">
                <div class="stat-icon bg-amber"><i class="fas fa-clock"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">En attente</p>
                <p class="stat-number text-amber-600">{{ $stats['pending'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in delay-3">
                <div class="stat-icon bg-red"><i class="fas fa-times-circle"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Échoués</p>
                <p class="stat-number text-red-600">{{ $stats['failed'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in delay-4">
                <div class="stat-icon bg-purple"><i class="fas fa-wallet"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total dépensé</p>
                <p class="stat-number text-purple-600">{{ number_format($stats['total_amount'] ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 mb-6 zoom-in delay-1">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-filter"></i> Filtrer :
                </span>
                <a href="{{ route('acheteur.payment.index') }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ !request('status') ? 'bg-green-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    Tous
                </a>
                <a href="{{ route('acheteur.payment.index', ['status' => 'completed']) }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ request('status') == 'completed' ? 'bg-green-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    Réussis
                </a>
                <a href="{{ route('acheteur.payment.index', ['status' => 'pending']) }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ request('status') == 'pending' ? 'bg-amber-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    En attente
                </a>
                <a href="{{ route('acheteur.payment.index', ['status' => 'failed']) }}" 
                   class="text-xs font-bold px-4 py-2 rounded-full {{ request('status') == 'failed' ? 'bg-red-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                    Échoués
                </a>
            </div>
        </div>

        <!-- Liste des paiements -->
        @if(isset($payments) && $payments->isNotEmpty())
            <div class="space-y-3">
                @foreach($payments as $payment)
                <div class="payment-card zoom-in" style="animation-delay: {{ $loop->iteration * 0.05 }}s">
                    <div class="payment-header">
                        <div class="flex items-center gap-4">
                            <div class="payment-method-icon 
                                @if($payment->method == 'mtn_momo') bg-mtn
                                @elseif($payment->method == 'moov_money') bg-moov
                                @elseif($payment->method == 'orange_money') bg-orange
                                @else bg-wave @endif">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm">
                                    @if($payment->method == 'mtn_momo') MTN MoMo
                                    @elseif($payment->method == 'moov_money') Moov Money
                                    @elseif($payment->method == 'orange_money') Orange Money
                                    @else Wave @endif
                                </p>
                                <p class="text-xs text-gray-400">
                                    <i class="fas fa-hashtag mr-1"></i>
                                    {{ $payment->reference ?? 'PAY-'.$payment->id }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="badge 
                                @if($payment->status == 'completed') badge-success
                                @elseif($payment->status == 'pending') badge-warning
                                @else badge-danger @endif">
                                {{ $payment->status }}
                            </span>
                            <span class="text-xs text-gray-400">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $payment->created_at->translatedFormat('d/m/Y H:i') }}
                            </span>
                        </div>
                    </div>
                    <div class="payment-body">
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-500">
                                <i class="fas fa-shopping-bag text-green-600 mr-1"></i>
                                Commande #{{ $payment->order->reference ?? 'N/A' }}
                            </span>
                            @if($payment->phone)
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-phone text-green-600 mr-1"></i>
                                    {{ $payment->phone }}
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-2xl font-black text-gray-800">
                                {{ number_format($payment->amount, 0, ',', ' ') }} FCFA
                            </span>
                            @if($payment->status == 'completed')
                                <span class="text-xs text-green-600 font-bold">
                                    <i class="fas fa-check-circle mr-1"></i> Payé
                                </span>
                            @elseif($payment->status == 'pending')
                                <span class="text-xs text-amber-600 font-bold">
                                    <i class="fas fa-clock mr-1"></i> En attente
                                </span>
                            @else
                                <span class="text-xs text-red-600 font-bold">
                                    <i class="fas fa-times-circle mr-1"></i> Échoué
                                </span>
                            @endif
                            @if($payment->order_id)
                                <a href="{{ route('acheteur.orders.show', $payment->order_id) }}" 
                                   class="btn btn-secondary text-xs">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if(isset($payments) && $payments->hasPages())
                <div class="pagination-container">
                    {{ $payments->links() }}
                </div>
            @endif
        @else
            <!-- Empty state -->
            <div class="empty-state text-center py-16 bg-white rounded-3xl border-2 border-dashed border-gray-200">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-credit-card text-5xl text-gray-300"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-600">Aucun paiement</h3>
                <p class="text-gray-400 mt-2">Vous n'avez pas encore effectué de paiement.</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-6 inline-flex">
                    <i class="fas fa-shopping-basket"></i> Découvrir le marché
                </a>
            </div>
        @endif

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Mes paiements v2.0</p>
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