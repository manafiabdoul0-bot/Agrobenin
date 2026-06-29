<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} | AgroBénin Pro</title>
    
    <!-- FONTS & ICONS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,700&display=swap" rel="stylesheet">
    
    <!-- FANCYBOX 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    
    <!-- LEAFLET CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- AOS ANIMATION -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; overflow-x: hidden; }
        
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        .agri-gradient { background: linear-gradient(135deg, #16920c 0%, #0d5a07 100%); }
        .agri-gradient-hover:hover { background: linear-gradient(135deg, #16920c 0%, #0d5a07 100%); color: white; }
        
        #product-map { 
            height: 280px; 
            width: 100%; 
            border-radius: 1.5rem; 
            border: 4px solid #f1f5f9; 
            z-index: 1;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        #product-map:hover {
            box-shadow: 0 8px 40px rgba(0,0,0,0.1);
            border-color: #16920c;
        }

        .hover-up { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-up:hover { transform: translateY(-8px) scale(1.01); box-shadow: 0 20px 60px rgba(0,0,0,0.08); }
        
        .glass-nav { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(241, 245, 249, 0.8); }
        
        .btn-pay { 
            background: linear-gradient(135deg, #16920c 0%, #0d5a07 100%); 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-pay::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg) translateX(-100%);
            transition: all 0.6s ease;
        }
        
        .btn-pay:hover::after {
            transform: rotate(45deg) translateX(100%);
        }
        
        .btn-pay:hover { 
            transform: scale(1.02); 
            box-shadow: 0 20px 40px -10px rgba(22, 146, 12, 0.5);
        }
        
        .img-zoom-pro { cursor: zoom-in; transition: transform 0.6s ease; }
        .img-zoom-pro:hover { transform: scale(1.02); }
        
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
            padding: 0;
            min-height: 100vh;
        }
        
        .badge {
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
            display: inline-block;
            letter-spacing: 0.05em;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-amber { background: #fef3c7; color: #92400e; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes pulse-ring {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(22, 146, 12, 0.4); }
            100% { transform: scale(1.1); box-shadow: 0 0 0 20px rgba(22, 146, 12, 0); }
        }
        
        .fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }
        .fade-in-left { animation: fadeInLeft 0.8s ease-out forwards; }
        .fade-in-right { animation: fadeInRight 0.8s ease-out forwards; }
        .zoom-in { animation: zoomIn 0.6s ease-out forwards; }
        .float { animation: float 3s ease-in-out infinite; }
        .pulse-ring { animation: pulse-ring 2s ease-in-out infinite; }
        
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }
        .delay-5 { animation-delay: 0.5s; opacity: 0; }
        .delay-6 { animation-delay: 0.6s; opacity: 0; }
        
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
            .main-content { margin-left: 0; }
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
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .toast.show { transform: translateX(0); }
        .toast-success { background: #16920c; }
        .toast-error { background: #ef4444; }
        .toast-info { background: #3b82f6; }
        
        .btn {
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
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
        
        .counter-number {
            font-size: 2.5rem;
            font-weight: 900;
            line-height: 1;
        }
        
        .story-section {
            position: relative;
            overflow: hidden;
        }
        
        .story-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 60%;
            height: 200%;
            background: radial-gradient(ellipse, rgba(22, 146, 12, 0.03), transparent);
            pointer-events: none;
        }
        
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.05;
            pointer-events: none;
        }
        
        .stat-pill {
            background: white;
            padding: 12px 20px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-pill:hover {
            border-color: #16920c;
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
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
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Agriculteur</p>
            </div>
        </div>
    </div>

    <div class="p-4 mx-4 mt-4 bg-green-50 rounded-xl border border-green-100">
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=16920c&color=fff&size=36" 
                 class="w-9 h-9 rounded-full border-2 border-white shadow-md" alt="">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    <nav class="p-4 space-y-1">
        <a href="{{ route('agriculteur.dashboard') }}" class="sidebar-link">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('agriculteur.products.index') }}" class="sidebar-link active">
            <i class="fas fa-box"></i> Mes produits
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

    <!-- 1. HEADER NAV -->
    <nav class="glass-nav sticky top-0 z-50 relative">
        <div class="container mx-auto px-4 md:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('agriculteur.products.index') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 hover:text-green-600 transition flex items-center gap-2">
                    <i class="fa fa-chevron-left text-xs"></i> Retour
                </a>
                <div class="h-6 w-px bg-gray-200"></div>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">
                    <i class="fas fa-eye text-green-600 mr-1"></i> Aperçu produit
                </span>
            </div>
            <div class="flex items-center gap-3">
                <span class="badge badge-success">
                    <i class="fas fa-check-circle mr-1"></i> En ligne
                </span>
                <span class="text-xs font-bold text-gray-400">
                    #{{ $product->id }}
                </span>
            </div>
        </div>
    </nav>

    <!-- ===== 2. BLOC PRINCIPAL ===== -->
    <div class="container mx-auto px-4 md:px-8 py-10">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                <!-- GAUCHE : IMAGE -->
                <div class="p-6 lg:p-10 bg-gradient-to-br from-slate-50 to-white flex flex-col justify-center">
                    <div class="relative group" data-aos="fade-right">
                        <!-- Badges flottants -->
                        <div class="absolute top-4 left-4 z-20 flex flex-col gap-2">
                            <span class="badge badge-amber shadow-lg">
                                <i class="fas fa-leaf mr-1"></i> Récolte fraîche
                            </span>
                            @if($product->stock_quantity > 50)
                                <span class="badge badge-success shadow-lg">
                                    <i class="fas fa-check-circle mr-1"></i> Stock élevé
                                </span>
                            @elseif($product->stock_quantity > 10)
                                <span class="badge badge-warning shadow-lg">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Stock moyen
                                </span>
                            @else
                                <span class="badge badge-danger shadow-lg">
                                    <i class="fas fa-exclamation-circle mr-1"></i> Stock critique
                                </span>
                            @endif
                        </div>

                        <!-- Action rapide -->
                        <div class="absolute top-4 right-4 z-20 flex gap-2">
                            <a href="{{ route('agriculteur.products.edit', $product->id) }}" 
                               class="bg-white/90 backdrop-blur-sm hover:bg-white text-gray-600 hover:text-green-600 w-10 h-10 rounded-xl flex items-center justify-center shadow-lg transition hover:scale-110" 
                               title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="confirmDelete({{ $product->id }})" 
                                    class="bg-white/90 backdrop-blur-sm hover:bg-white text-gray-600 hover:text-red-600 w-10 h-10 rounded-xl flex items-center justify-center shadow-lg transition hover:scale-110" 
                                    title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        
                        <!-- IMAGE PRODUIT -->
                        <div class="relative overflow-hidden rounded-[2rem] bg-white shadow-inner border border-gray-100 p-4">
                            <a href="{{ asset('storage/'.$product->image) }}" data-fancybox="product" data-caption="{{ $product->name }}">
                                <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/600x600?text=AgroBenin' }}" 
                                     class="w-full h-[400px] object-contain img-zoom-pro hover:scale-105 transition duration-700" 
                                     onerror="this.src='https://via.placeholder.com/600x600?text=AgroBenin'">
                            </a>
                        </div>
                        
                        <div class="flex items-center justify-center gap-4 mt-4">
                            <span class="text-[8px] font-black text-gray-400 uppercase tracking-[0.2em] flex items-center gap-2">
                                <i class="fa fa-shield-alt text-green-600"></i> 100% GDI Certifié
                            </span>
                            <span class="w-px h-4 bg-gray-200"></span>
                            <span class="text-[8px] font-black text-gray-400 uppercase tracking-[0.2em] flex items-center gap-2">
                                <i class="fa fa-satellite-dish text-green-600 animate-pulse"></i> Géolocalisé
                            </span>
                        </div>
                    </div>
                </div>

                <!-- DROITE : INFOS -->
                <div class="p-8 lg:p-14 flex flex-col justify-center bg-white" data-aos="fade-left">
                    <!-- Catégorie -->
                    <div class="mb-6">
                        <span class="text-[9px] font-black uppercase tracking-[0.4em] text-amber-600 bg-amber-50 px-4 py-1.5 rounded-lg border border-amber-100">
                            {{ $product->category->name ?? 'Non catégorisé' }}
                        </span>
                        <h1 class="text-3xl lg:text-4xl font-black text-slate-900 mt-4 leading-tight uppercase tracking-tight">
                            {{ $product->name }}
                        </h1>
                        <div class="flex items-center gap-3 mt-2">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-[0.2em] flex items-center">
                                <i class="fa fa-location-dot text-green-600 mr-2"></i> {{ $product->city ?? 'Bénin' }}
                            </p>
                            <span class="w-px h-4 bg-gray-200"></span>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-[0.2em] flex items-center">
                                <i class="fa fa-user text-green-600 mr-2"></i> {{ $product->seller->name ?? 'Agriculteur' }}
                            </p>
                        </div>
                    </div>

                    <!-- Prix -->
                    <div class="flex items-center gap-6 mb-6">
                        <div class="bg-slate-900 text-white px-6 py-3 rounded-xl shadow-lg">
                            <p class="text-3xl font-black tracking-tighter leading-none">
                                {{ number_format($product->price, 0, ',', ' ') }} <small class="text-sm opacity-60 font-bold">FCFA</small>
                            </p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Unité</p>
                            <p class="text-sm font-bold text-gray-800">/ {{ $product->unit ?? 'kg' }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Stock</p>
                            <p class="text-sm font-bold {{ $product->stock_quantity > 50 ? 'text-green-600' : ($product->stock_quantity > 10 ? 'text-amber-600' : 'text-red-600') }}">
                                {{ $product->stock_quantity }} {{ $product->unit ?? 'kg' }}
                            </p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="border-l-4 border-green-600 pl-6 py-1 mb-6">
                        <h4 class="text-[8px] font-black text-gray-300 uppercase tracking-[0.3em] mb-2">Description</h4>
                        <p class="text-sm text-gray-600 leading-relaxed font-medium">
                            "{{ $product->description ?? 'Produit de qualité supérieure issu de l\'agriculture béninoise.' }}"
                        </p>
                    </div>

                    <!-- Stats rapides -->
                    <div class="grid grid-cols-3 gap-3 mb-6">
                        <div class="stat-pill">
                            <p class="text-[8px] font-black text-gray-400 uppercase tracking-wider">Vues</p>
                            <p class="text-lg font-black text-gray-800">{{ $product->views ?? 0 }}</p>
                        </div>
                        <div class="stat-pill">
                            <p class="text-[8px] font-black text-gray-400 uppercase tracking-wider">Favoris</p>
                            <p class="text-lg font-black text-pink-600">{{ $product->favorites_count ?? 0 }}</p>
                        </div>
                        <div class="stat-pill">
                            <p class="text-[8px] font-black text-gray-400 uppercase tracking-wider">Vendus</p>
                            <p class="text-lg font-black text-green-600">{{ $product->sales_count ?? 0 }}</p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('agriculteur.products.edit', $product->id) }}" 
                           class="btn btn-primary flex-1 min-w-[120px] text-center">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('agriculteur.products.index') }}" 
                           class="btn btn-secondary flex-1 min-w-[120px] text-center">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== 3. CARTE GPS ===== -->
    <div class="container mx-auto px-4 md:px-8 pb-10" data-aos="fade-up">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-black text-gray-800 flex items-center gap-2">
                        <i class="fa fa-satellite-dish text-green-600 text-lg"></i>
                        Point d'origine GDI
                    </h3>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em]">Géolocalisation certifiée</p>
                </div>
                <span class="flex items-center gap-2 text-[10px] font-bold text-green-600">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    En direct
                </span>
            </div>
            <div id="product-map"></div>
        </div>
    </div>

    <!-- ===== 4. STORYTELLING : 3 SECTIONS ===== -->
    
    <!-- Section 1 : Culture -->
    <section class="story-section py-16 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <span class="text-green-600 font-black uppercase tracking-[0.4em] text-[10px] flex items-center gap-3">
                        <span class="w-8 h-px bg-green-600"></span> 1. Culture & Terroir
                    </span>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 uppercase leading-tight mt-4 tracking-tight">
                        Une récolte <br><span class="text-green-600">100% naturelle</span>
                    </h2>
                    <p class="text-gray-500 leading-relaxed mt-4 font-medium">
                        Ce produit est cultivé selon les méthodes traditionnelles béninoises, sans pesticides chimiques. Chaque grain est issu d'une agriculture durable et respectueuse de l'environnement.
                    </p>
                    <div class="flex flex-wrap gap-4 mt-6">
                        <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Bio</span>
                        <span class="badge badge-info"><i class="fas fa-check mr-1"></i> Local</span>
                        <span class="badge badge-amber"><i class="fas fa-check mr-1"></i> Qualité</span>
                    </div>
                </div>
                <div data-aos="fade-left">
                    <a href="https://images.unsplash.com/photo-1592982537447-6f2a6a0c3023?q=80&w=1000" data-fancybox="story" data-caption="Culture traditionnelle béninoise">
                        <img src="https://images.unsplash.com/photo-1592982537447-6f2a6a0c3023?q=80&w=1000" 
                             class="rounded-[2rem] shadow-xl border-4 border-white hover:scale-[1.02] transition duration-700" 
                             alt="Culture">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2 : Logistique -->
    <section class="story-section py-16 bg-slate-900 text-white relative overflow-hidden">
        <div class="floating-shape w-96 h-96 bg-green-500 -top-20 -right-20"></div>
        <div class="container mx-auto px-4 md:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1" data-aos="fade-right">
                    <span class="text-amber-400 font-black uppercase tracking-[0.4em] text-[10px] flex items-center gap-3">
                        <span class="w-8 h-px bg-amber-400"></span> 2. Logistique GDI
                    </span>
                    <h2 class="text-3xl md:text-4xl font-black uppercase leading-tight mt-4 tracking-tight">
                        Livraison <br><span class="text-amber-400">ultra-connectée</span>
                    </h2>
                    <p class="text-gray-400 leading-relaxed mt-4 font-medium">
                        Notre système GDI affecte le transporteur le plus proche de la parcelle. Votre produit quitte le champ dès la validation du paiement.
                    </p>
                    <div class="flex items-center gap-6 mt-6">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-xs font-bold">Tracé GPS</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-xs font-bold">2H chrono</span>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2" data-aos="fade-left">
                    <a href="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=1000" data-fancybox="story" data-caption="Logistique GDI">
                        <img src="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=1000" 
                             class="rounded-[2rem] shadow-2xl border-4 border-white/10 hover:scale-[1.02] transition duration-700" 
                             alt="Logistique">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3 : Impact -->
    <section class="story-section py-16 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <span class="text-green-600 font-black uppercase tracking-[0.4em] text-[10px] flex items-center gap-3">
                        <span class="w-8 h-px bg-green-600"></span> 3. Impact Social
                    </span>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 uppercase leading-tight mt-4 tracking-tight">
                        Économie <br><span class="text-green-600">de proximité</span>
                    </h2>
                    <p class="text-gray-500 leading-relaxed mt-4 font-medium">
                        Chaque achat est un soutien direct au développement de la commune de <strong>{{ $product->city ?? 'Bénin' }}</strong>. 
                        Nous reversons 90% du prix payé au producteur local.
                    </p>
                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <div class="bg-green-50 p-4 rounded-xl text-center">
                            <p class="text-2xl font-black text-green-600">90%</p>
                            <p class="text-[10px] font-bold text-gray-500">Au producteur</p>
                        </div>
                        <div class="bg-amber-50 p-4 rounded-xl text-center">
                            <p class="text-2xl font-black text-amber-600">10%</p>
                            <p class="text-[10px] font-bold text-gray-500">Plateforme</p>
                        </div>
                    </div>
                </div>
                <div data-aos="fade-left">
                    <a href="https://i.pinimg.com/1200x/d7/09/21/d70921ff0dd24ec767666c06a3b4eb87.jpg" data-fancybox="story" data-caption="Impact social">
                        <img src="https://i.pinimg.com/1200x/d7/09/21/d70921ff0dd24ec767666c06a3b4eb87.jpg" 
                             class="rounded-[2rem] shadow-xl border-4 border-white hover:scale-[1.02] transition duration-700" 
                             alt="Impact social">
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('public.partials.footer')

</main>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

<!-- SCRIPTS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // ===== SIDEBAR =====
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    // ===== AOS ANIMATIONS =====
    AOS.init({
        duration: 800,
        once: true,
        offset: 100,
        easing: 'ease-out-cubic'
    });

    // ===== FANCYBOX ZOOM =====
    Fancybox.bind("[data-fancybox]", {
        Toolbar: {
            display: {
                right: ["slideshow", "zoomIn", "zoomOut", "fullScreen", "close"]
            }
        },
        Images: {
            zoom: true,
            panning: true
        },
        backdrop: 'rgba(0, 0, 0, 0.9)'
    });

    // ===== CARTE GPS =====
    document.addEventListener('DOMContentLoaded', function() {
        @if($product->latitude && $product->longitude)
            var map = L.map('product-map', {
                zoomControl: false,
                scrollWheelZoom: false,
                doubleClickZoom: false,
                dragging: true
            }).setView([{{ $product->latitude }}, {{ $product->longitude }}], 14);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '© AgroBénin GDI'
            }).addTo(map);

            var customIcon = L.divIcon({
                html: '<div class="flex items-center justify-center w-8 h-8 bg-green-600 text-white rounded-full shadow-lg border-2 border-white"><i class="fas fa-map-pin text-sm"></i></div>',
                className: 'custom-marker',
                iconSize: [32, 32],
                iconAnchor: [16, 32]
            });

            L.marker([{{ $product->latitude }}, {{ $product->longitude }}], { icon: customIcon })
                .addTo(map)
                .bindPopup(`
                    <div class="text-center p-2">
                        <b class="text-green-600 uppercase text-xs">📍 {{ $product->name }}</b>
                        <br>
                        <span class="text-[10px] text-gray-500">{{ $product->city ?? 'Bénin' }}</span>
                        <br>
                        <span class="badge badge-success text-[8px] mt-1">Certifié GDI</span>
                    </div>
                `)
                .openPopup();

            // Zoom sur la carte au survol
            setTimeout(() => {
                map.invalidateSize();
            }, 500);
        @endif
    });

    // ===== TOAST =====
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast toast-${type} show`;
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // ===== SUPPRESSION =====
    function confirmDelete(productId) {
        Swal.fire({
            title: 'Supprimer ce produit ?',
            text: "Cette action est irréversible !",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#16920c',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler',
            customClass: {
                popup: 'rounded-3xl',
                confirmButton: 'btn btn-primary',
                cancelButton: 'btn btn-secondary'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + productId).submit();
            }
        });
    }

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif

    // ===== OVERLAY CLOSE =====
    document.getElementById('sidebarOverlay')?.addEventListener('click', function() {
        toggleSidebar();
    });
</script>

<!-- Formulaire de suppression caché -->
<form id="delete-form-{{ $product->id }}" action="{{ route('agriculteur.products.destroy', $product->id) }}" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

</body>
</html>