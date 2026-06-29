<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} | Le Terroir en Ligne</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* ============================================
   ANIMATIONS FAQ
   ============================================ */

@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fade-in-down {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.05);
        opacity: 0.8;
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.6s ease-out forwards;
}

.animate-fade-in-down {
    animation: fade-in-down 0.6s ease-out forwards;
}

.animate-pulse {
    animation: pulse 2s ease-in-out infinite;
}
        /* ============================================
   ANIMATIONS POUR LA SECTION MOBILE
   ============================================ */

/* Animation de flottement du téléphone */
@keyframes float-phone {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    25% {
        transform: translateY(-10px) rotate(1deg);
    }
    75% {
        transform: translateY(10px) rotate(-1deg);
    }
}

.animate-float-phone {
    animation: float-phone 4s ease-in-out infinite;
}

/* Animation de flottement des icônes */
@keyframes float {
    0%, 100% {
        transform: translateY(0px) scale(1);
    }
    50% {
        transform: translateY(-15px) scale(1.1);
    }
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

/* Animation d'apparition des produits dans l'app */
@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    opacity: 0;
    animation: slide-up 0.5s ease-out forwards;
}

/* Animation de gradient pour l'écran */
@keyframes gradient {
    0% {
        opacity: 0;
    }
    50% {
        opacity: 1;
    }
    100% {
        opacity: 0;
    }
}

.animate-gradient {
    animation: gradient 3s ease-in-out infinite;
}
        /* ============================================
           STYLES GLOBAUX
           ============================================ */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Jost', sans-serif; background-color: #fff; overflow-x: hidden; }
        
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        .agri-gradient { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .agri-gradient-hover:hover { background: linear-gradient(135deg, #16920c, #0d6b06); color: white; }
        
        #map { height: 550px; width: 100%; border-radius: 24px; border: 6px solid #f3f4f6; z-index: 1; }
        
        .section-padding { padding-top: 80px; padding-bottom: 80px; }
        .hover-up { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-up:hover { transform: translateY(-8px) scale(1.01); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #16920c; border-radius: 10px; }
        
        #global-loader { 
            position: fixed; inset: 0; z-index: 99999; 
            background: white; display: flex; flex-direction: column; 
            align-items: center; justify-content: center; 
            transition: opacity 0.8s ease; 
        }
        #global-loader.fade-out { opacity: 0; pointer-events: none; }
        
        .img-cover { width: 100%; height: 400px; object-fit: cover; }
        .img-cover-sm { width: 100%; height: 300px; object-fit: cover; }
        .img-cover-lg { width: 100%; height: 550px; object-fit: cover; }
        
        .text-shadow { text-shadow: 0 4px 20px rgba(0,0,0,0.5); }
        .text-justify { text-align: justify; }
        
        .section-title { font-size: 2.8rem; letter-spacing: -0.02em; }
        
        .btn {
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #16920c, #0d6b06);
            color: white;
            box-shadow: 0 4px 20px rgba(22, 146, 12, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(22, 146, 12, 0.4);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid white;
            color: white;
        }
        
        .btn-outline:hover {
            background: white;
            color: #16920c;
            transform: translateY(-2px);
        }
        
        .btn-amber {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
        }
        
        .btn-amber:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245, 158, 11, 0.4);
        }
        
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
        .badge-amber { background: #fef3c7; color: #92400e; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-pink { background: #fce7f3; color: #db2777; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .float { animation: float 3s ease-in-out infinite; }
        
        @keyframes pulse-ring {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .pulse-ring { animation: pulse-ring 2s ease-in-out infinite; }
        
        .glass-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .counter-number {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1;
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
        
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }
        
        @media (max-width: 768px) {
            .img-cover { height: 280px; }
            .img-cover-sm { height: 220px; }
            .section-title { font-size: 2rem; }
            .counter-number { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

<!-- ============================================
     LOADER
     ============================================ -->
<div id="global-loader">
    <div class="relative">
        <div class="w-24 h-24 border-8 border-slate-100 border-t-green-600 rounded-full animate-spin"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa fa-leaf text-green-600 text-3xl animate-pulse"></i>
        </div>
    </div>
    <p class="mt-6 text-[10px] font-black uppercase tracking-[0.5em] text-slate-400 italic text-center">Chargement du terroir béninois...</p>
</div>

<script>
    window.addEventListener('load', function() {
        document.getElementById('global-loader').classList.add('fade-out');
    });
    setTimeout(function() {
        document.getElementById('global-loader').classList.add('fade-out');
    }, 2500);
</script>

<!-- ============================================
     TOPBAR
     ============================================ -->
<div class="bg-gray-900 py-3 text-[13px] text-gray-300 border-b border-gray-800">
    <div class="container mx-auto px-4 md:px-6 flex justify-between items-center">
        <p class="truncate font-medium">
            <i class="fa fa-leaf text-green-500 mr-2"></i> Le meilleur de l'agro-alimentaire béninois en ligne
        </p>
        <div class="hidden sm:flex items-center space-x-6">
            <span class="font-bold text-white"><i class="fa fa-phone text-green-500 mr-1"></i> +(229) 01 45 20 78 76</span>
            <div class="flex space-x-3 border-l border-gray-700 pl-4">
                <a href="#" class="hover:text-white transition text-lg"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-white transition text-lg"><i class="fab fa-whatsapp"></i></a>
                <a href="#" class="hover:text-white transition text-lg"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-white transition text-lg"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     HEADER
     ============================================ -->
<header class="bg-white/90 backdrop-blur-md sticky top-0 z-[1100] border-b border-gray-100 shadow-sm">
    <div class="container mx-auto px-4 md:px-8">
        <div class="flex items-center justify-between h-24 gap-8">
            <div class="flex-shrink-0">
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center text-white shadow-lg transition group-hover:rotate-12">
                        <i class="fa fa-leaf text-2xl"></i>
                    </div>
                    <div>
                        <span class="text-3xl font-black text-slate-800 tracking-tighter uppercase italic">AgroBénin</span>
                        <p class="hidden md:block text-[10px] font-black text-gray-400 uppercase tracking-[0.4em] mt-1">Réseau National</p>
                    </div>
                </a>
            </div>
            
            <div class="hidden lg:flex flex-1 max-w-2xl">
                <form action="{{ route('products.search') }}" method="GET" class="w-full flex items-center bg-slate-50 border-2 border-slate-100 rounded-2xl overflow-hidden focus-within:border-green-600 focus-within:bg-white focus-within:shadow-xl transition-all duration-300">
                    <select name="category" class="bg-transparent border-none text-xs font-black uppercase text-slate-400 px-6 py-3 focus:ring-0 cursor-pointer border-r border-slate-200">
                        <option value="">Tous les rayons</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="flex-1 bg-transparent border-none focus:ring-0 text-sm font-bold px-6 py-3 text-slate-700 placeholder:text-slate-300 uppercase tracking-widest" 
                           placeholder="Chercher un produit ou une ville...">
                    <button type="submit" class="bg-slate-900 text-white px-10 py-3 rounded-xl m-1 font-black text-xs uppercase tracking-widest hover:bg-green-600 transition-all">
                        <i class="fas fa-search mr-2"></i> Rechercher
                    </button>
                </form>
            </div>
            
            <div class="flex items-center space-x-4 md:space-x-8">
                @auth
                    @if(Auth::user()->role === 'acheteur')
                    <a href="{{ route('acheteur.cart.index') }}" class="relative p-2 group">
                        <i class="fa fa-shopping-basket text-2xl text-slate-700 group-hover:text-green-600 transition"></i>
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[9px] font-black w-6 h-6 rounded-full flex items-center justify-center border-2 border-white shadow-lg animate-bounce">
                            {{ count(session('cart', [])) }}
                        </span>
                    </a>
                    @endif
                    
                    @if(Auth::user()->role === 'agriculteur')
                        <a href="{{ route('agriculteur.dashboard') }}" class="flex items-center bg-slate-50 hover:bg-green-50 px-6 py-3 rounded-xl border border-slate-100 transition group">
                            <div class="text-right mr-3 hidden md:block">
                                <p class="text-[10px] font-black text-slate-400 uppercase mb-1">Mon Espace</p>
                                <p class="text-sm font-black text-slate-800 uppercase tracking-tighter">{{ Auth::user()->name }}</p>
                            </div>
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=16920c&color=fff" 
                                 class="w-10 h-10 rounded-xl shadow-md border-2 border-white group-hover:scale-105 transition">
                        </a>
                    @elseif(Auth::user()->role === 'acheteur')
                        <a href="{{ route('acheteur.dashboard') }}" class="flex items-center bg-slate-50 hover:bg-green-50 px-6 py-3 rounded-xl border border-slate-100 transition group">
                            <div class="text-right mr-3 hidden md:block">
                                <p class="text-[10px] font-black text-slate-400 uppercase mb-1">Mon Espace</p>
                                <p class="text-sm font-black text-slate-800 uppercase tracking-tighter">{{ Auth::user()->name }}</p>
                            </div>
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=16920c&color=fff" 
                                 class="w-10 h-10 rounded-xl shadow-md border-2 border-white group-hover:scale-105 transition">
                        </a>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center bg-slate-50 hover:bg-green-50 px-6 py-3 rounded-xl border border-slate-100 transition group">
                            <div class="text-right mr-3 hidden md:block">
                                <p class="text-[10px] font-black text-slate-400 uppercase mb-1">Admin</p>
                                <p class="text-sm font-black text-slate-800 uppercase tracking-tighter">{{ Auth::user()->name }}</p>
                            </div>
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=16920c&color=fff" 
                                 class="w-10 h-10 rounded-xl shadow-md border-2 border-white group-hover:scale-105 transition">
                        </a>
                    @endif
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-green-600 transition">Connexion</a>
                        <a href="{{ route('register') }}" class="btn btn-amber text-sm">
                            <i class="fas fa-user-plus mr-2"></i> S'inscrire
                        </a>
                    </div>
                @endauth
                
                <button class="lg:hidden w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 hover:text-green-600 transition">
                    <i class="fa fa-bars-staggered"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- ============================================
     HERO SECTION
     ============================================ -->
<section class="bg-white py-6 md:py-10">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-9 relative rounded-[2rem] overflow-hidden shadow-2xl h-[450px] md:h-[600px] group border-4 border-slate-50" data-aos="fade-right">
            <a href="https://i.pinimg.com/1200x/31/12/57/311257ef3eee975c4184db14e9e222e3.jpg" data-fancybox="hero" data-caption="Le Terroir AgroBénin">
                <img src="https://i.pinimg.com/1200x/31/12/57/311257ef3eee975c4184db14e9e222e3.jpg" 
                     class="w-full h-full object-cover transform group-hover:scale-105 transition duration-[2s] cursor-zoom-in">
            </a>
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent p-8 md:p-16 flex flex-col justify-center text-white pointer-events-none">
                <div class="inline-flex items-center space-x-2 mb-6 bg-white/10 backdrop-blur-md w-max px-4 py-2 rounded-full border border-white/20">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black uppercase tracking-widest">Réseau AgroBénin</span>
                </div>
                <h2 class="text-5xl md:text-7xl font-black mb-6 uppercase italic leading-tight tracking-tighter text-shadow">
                    Le Champ Béninois<br><span class="text-amber-400">À Votre Porte</span>
                </h2>
                <p class="text-base md:text-xl mb-8 max-w-lg opacity-90 font-medium italic leading-relaxed text-shadow">
                    Produits frais du terroir, tracés par GDI et livrés directement de la ferme à votre table.
                </p>
                <div class="flex flex-wrap gap-4 pointer-events-auto">
                    <a href="#boutique" class="btn btn-primary bg-white text-slate-900 hover:bg-amber-400 hover:text-black">
                        <i class="fas fa-shopping-basket"></i> Acheter Maintenant
                    </a>
                    <a href="#map" class="btn btn-outline border-2 border-white/50 text-white hover:bg-white/20">
                        <i class="fas fa-map-marked-alt"></i> Explorer la carte
                    </a>
                </div>
            </div>
        </div>
        <div class="hidden lg:flex lg:col-span-3 flex-col gap-4" data-aos="fade-left">
            <div class="h-1/2 rounded-[2rem] overflow-hidden shadow-xl border-2 border-slate-50 group">
                <a href="https://i.pinimg.com/736x/96/7a/ac/967aacb45602018f624e672475c5ae12.jpg" data-fancybox="hero">
                    <img src="https://i.pinimg.com/736x/96/7a/ac/967aacb45602018f624e672475c5ae12.jpg" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700 cursor-zoom-in">
                </a>
            </div>
            <div class="h-1/2 rounded-[2rem] overflow-hidden shadow-xl border-2 border-slate-100 group">
                <a href="https://i.pinimg.com/736x/3c/0d/e3/3c0de391cc7481d46823ce2c7783e46f.jpg" data-fancybox="hero">
                    <img src="https://i.pinimg.com/736x/3c/0d/e3/3c0de391cc7481d46823ce2c7783e46f.jpg" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700 cursor-zoom-in">
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     SERVICES BAR
     ============================================ -->
<section class="container mx-auto px-6 -mt-10 relative z-10" data-aos="fade-up">
    <div class="bg-white grid grid-cols-2 lg:grid-cols-4 shadow-2xl rounded-2xl overflow-hidden border border-slate-100">
        <div class="p-6 md:p-8 flex items-center space-x-5 border-r border-slate-50 hover:bg-green-50 transition-colors duration-300">
            <div class="w-14 h-14 md:w-16 md:h-16 rounded-2xl bg-green-50 flex flex-shrink-0 items-center justify-center text-green-600 shadow-md">
                <i class="fa fa-truck-fast text-2xl md:text-3xl"></i>
            </div>
            <div>
                <h4 class="font-black text-sm md:text-base uppercase tracking-wider">Livraison 2H</h4>
                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase">Flux Urbain</p>
                <p class="text-[8px] text-slate-300 mt-1">Zone Cotonou & environs</p>
            </div>
        </div>
        <div class="p-6 md:p-8 flex items-center space-x-5 border-r border-slate-50 hover:bg-green-50 transition-colors">
            <div class="w-14 h-14 md:w-16 h-16 rounded-2xl bg-green-50 flex flex-shrink-0 items-center justify-center text-green-600 shadow-md">
                <i class="fa fa-certificate text-2xl md:text-3xl"></i>
            </div>
            <div>
                <h4 class="font-black text-sm md:text-base uppercase tracking-wider">100% Terroir</h4>
                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase">Bénin Certifié</p>
                <p class="text-[8px] text-slate-300 mt-1">Produits labellisés</p>
            </div>
        </div>
        <div class="p-6 md:p-8 flex items-center space-x-5 border-r border-slate-50 hover:bg-green-50 transition-colors">
            <div class="w-14 h-14 md:w-16 h-16 rounded-2xl bg-green-50 flex flex-shrink-0 items-center justify-center text-green-600 shadow-md">
                <i class="fa fa-shield-check text-2xl md:text-3xl"></i>
            </div>
            <div>
                <h4 class="font-black text-sm md:text-base uppercase tracking-wider">Sécurisé</h4>
                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase">MoMo / Moov</p>
                <p class="text-[8px] text-slate-300 mt-1">Paiement 100% sécurisé</p>
            </div>
        </div>
        <div class="p-6 md:p-8 flex items-center space-x-5 hover:bg-green-50 transition-colors">
            <div class="w-14 h-14 md:w-16 h-16 rounded-2xl bg-green-50 flex flex-shrink-0 items-center justify-center text-green-600 shadow-md">
                <i class="fa fa-satellite-dish text-2xl md:text-3xl animate-pulse"></i>
            </div>
            <div>
                <h4 class="font-black text-sm md:text-base uppercase tracking-wider">Géo-Traçage</h4>
                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase">Signal GDI</p>
                <p class="text-[8px] text-slate-300 mt-1">GPS en temps réel</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     MAP SECTION
     ============================================ -->
<section id="map" class="container mx-auto px-6 py-16" data-aos="fade-up">
    <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
        <div>
            <h2 class="text-3xl md:text-4xl font-black text-slate-800 uppercase italic leading-none">
                <i class="fa fa-satellite mr-3 text-green-600 animate-pulse"></i> Radar de provenance GDI
            </h2>
            <p class="text-slate-500 text-sm mt-2 font-medium">Visualisez en temps réel l'origine géographique des produits</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                <span class="text-xs text-slate-500 font-bold">Produits</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-amber-500 rounded-full"></span>
                <span class="text-xs text-slate-500 font-bold">Agriculteurs</span>
            </div>
        </div>
    </div>
    <div id="map" class="shadow-xl border-4 border-slate-50 rounded-[2rem]"></div>
</section>

<!-- ============================================
     COMMENT ÇA MARCHE
     ============================================ -->
<section class="py-16 bg-white" data-aos="fade-up">
    <div class="container mx-auto px-6">
        <div class="bg-slate-900 rounded-[3rem] p-12 md:p-20 border border-slate-800 shadow-2xl relative overflow-hidden group">
            <div class="relative z-10">
                <div class="text-center mb-16">
                    <span class="text-green-500 font-black uppercase tracking-[0.5em] text-[11px]">Processus de Traçabilité</span>
                    <h2 class="text-4xl md:text-5xl font-black text-white uppercase mt-4 tracking-tighter leading-none">
                        Le Protocole <span class="text-green-500">AgroBénin</span>
                    </h2>
                    <div class="w-20 h-1.5 bg-green-600 mx-auto mt-6 rounded-full"></div>
                    <p class="text-gray-400 mt-6 text-sm max-w-2xl mx-auto leading-relaxed">
                        Découvrez comment AgroBénin révolutionne la traçabilité agricole grâce à la technologie GDI.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="space-y-5 group/item text-center md:text-left">
                        <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center text-2xl font-black text-white shadow-lg mx-auto md:mx-0 group-hover/item:rotate-12 transition-transform duration-300">
                            1
                        </div>
                        <h3 class="text-base font-black uppercase tracking-widest text-amber-400">Localisation GDI</h3>
                        <p class="text-gray-400 text-sm font-medium leading-relaxed opacity-80">
                            Identifiez les parcelles certifiées sur le radar géo-spatial AgroBénin.
                        </p>
                        <p class="text-gray-500 text-xs opacity-60">
                            Grâce à la géolocalisation précise, visualisez en temps réel la provenance de vos aliments.
                        </p>
                    </div>
                    <div class="space-y-5 group/item text-center md:text-left">
                        <div class="w-16 h-16 bg-amber-500 rounded-2xl flex items-center justify-center text-2xl font-black text-slate-900 shadow-lg mx-auto md:mx-0 group-hover/item:rotate-12 transition-transform duration-300">
                            2
                        </div>
                        <h3 class="text-base font-black uppercase tracking-widest text-amber-400">Paiement Mobile</h3>
                        <p class="text-gray-400 text-sm font-medium leading-relaxed opacity-80">
                            Réglez vos paniers par MTN MoMo ou Moov Money via notre passerelle sécurisée.
                        </p>
                        <p class="text-gray-500 text-xs opacity-60">
                            Transactions instantanées, sécurisées et adaptées aux habitudes de paiement des Béninois.
                        </p>
                    </div>
                    <div class="space-y-5 group/item text-center md:text-left">
                        <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center text-2xl font-black text-white shadow-lg mx-auto md:mx-0 group-hover/item:rotate-12 transition-transform duration-300">
                            3
                        </div>
                        <h3 class="text-base font-black uppercase tracking-widest text-amber-400">Livraison GDI</h3>
                        <p class="text-gray-400 text-sm font-medium leading-relaxed opacity-80">
                            Suivez votre tricycle de livraison par signal GPS jusqu'à votre point de réception.
                        </p>
                        <p class="text-gray-500 text-xs opacity-60">
                            Une logistique urbaine optimisée pour une fraîcheur garantie en moins de 2 heures.
                        </p>
                    </div>
                </div>
            </div>
            <i class="fa fa-fingerprint absolute -bottom-10 -right-10 text-[20rem] text-white/5 rotate-12 pointer-events-none"></i>
        </div>
    </div>
</section>

<!-- ============================================
     NOS RAYONS
     ============================================ -->
<section id="boutique" class="container mx-auto px-6 py-16 border-t border-slate-100" data-aos="fade-up">
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-2 border-l-4 border-green-600 pl-8">
        <div>
            <span class="text-green-600 font-black uppercase tracking-[0.5em] text-[10px]">Nos Filières</span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-800 uppercase tracking-tighter leading-none">Nos Branches Spécialisées</h2>
            <p class="text-slate-500 mt-2 text-sm font-medium">Accès direct aux filières d'excellence d'AgroBénin.</p>
        </div>
        <a href="{{ route('products.search') }}" class="text-sm font-black text-green-600 hover:underline">
            Voir tout <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>

    @php
        $parentCats = $categories ?? collect([]);
        $rayonImages = [
            'racines-et-tubercules' => 'https://i.pinimg.com/736x/82/e4/a8/82e4a8485541e09f862cc777bada61b1.jpg',
            'cereales-du-benin'     => 'https://i.pinimg.com/1200x/67/dd/64/67dd640d196bf2f66f7403ff0742f04b.jpg',
            'legumineuses'          => 'https://i.pinimg.com/1200x/65/b2/16/65b216c4d23cadc559327e412928079d.jpg',
            'cultures-de-rente'     => 'https://i.pinimg.com/736x/36/af/d5/36afd5317338544a3579553efe606e19.jpg',
            'maraichage'            => 'https://i.pinimg.com/736x/20/05/94/200594ddda9aa22a720118ee10c71152.jpg',
            'fruits-tropicaux'      => 'https://i.pinimg.com/1200x/d7/68/db/d768dbc86f05ff8cd15ea41c67b9ba3e.jpg',
            'elevage-viandes'       => 'https://i.pinimg.com/736x/aa/28/8d/aa288d8c5e6060b9039cbf76d36f18cd.jpg',
            'peche-halieutique'     => 'https://i.pinimg.com/736x/eb/20/4c/eb204cb68bca08ee09a8ffa927d1e997.jpg',
            'epicerie-transformes'  => 'https://i.pinimg.com/1200x/b9/df/9e/b9df9e68409a6c87e3ba62fe6e56a3b0.jpg',
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($parentCats->slice(0, 3) as $cat)
        <div class="group bg-white rounded-2xl overflow-hidden shadow-xl hover-up border border-slate-100 flex flex-col relative transition-all duration-500" data-aos="fade-up">
            <div class="relative h-64 overflow-hidden">
                <a href="{{ $rayonImages[$cat->slug] ?? $cat->image ?? 'https://via.placeholder.com/400x300' }}" data-fancybox="rayons">
                    <img src="{{ $rayonImages[$cat->slug] ?? $cat->image ?? 'https://via.placeholder.com/400x300' }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $cat->name }}">
                </a>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent pointer-events-none"></div>
                <div class="absolute bottom-4 left-4 bg-black/50 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/10">
                    <span class="text-white text-[10px] font-black uppercase tracking-wider">{{ $cat->products_count ?? 0 }} produits</span>
                </div>
            </div>
            <div class="p-6 text-center">
                <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter mb-4 leading-none">{{ $cat->name }}</h3>
                @auth
                    <a href="{{ route('category.show', $cat->slug) }}" class="btn btn-primary text-sm">
                        <i class="fas fa-arrow-right"></i> Explorer
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-amber text-sm">
                        <i class="fas fa-lock"></i> Se connecter
                    </a>
                @endauth
            </div>
        </div>
        @endforeach
    </div>

    <div id="extra-categories" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">
        @foreach($parentCats->slice(3) as $cat)
        <div class="group bg-white rounded-2xl overflow-hidden shadow-xl hover-up border border-slate-100 flex flex-col relative transition-all duration-500" data-aos="fade-up">
            <div class="relative h-64 overflow-hidden">
                <a href="{{ $rayonImages[$cat->slug] ?? $cat->image ?? 'https://via.placeholder.com/400x300' }}" data-fancybox="rayons">
                    <img src="{{ $rayonImages[$cat->slug] ?? $cat->image ?? 'https://via.placeholder.com/400x300' }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $cat->name }}">
                </a>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent pointer-events-none"></div>
                <div class="absolute bottom-4 left-4 bg-black/50 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/10">
                    <span class="text-white text-[10px] font-black uppercase tracking-wider">{{ $cat->products_count ?? 0 }} produits</span>
                </div>
            </div>
            <div class="p-6 text-center">
                <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter mb-4 leading-none">{{ $cat->name }}</h3>
                @auth
                    <a href="{{ route('category.show', $cat->slug) }}" class="btn btn-primary text-sm">
                        <i class="fas fa-arrow-right"></i> Explorer
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-amber text-sm">
                        <i class="fas fa-lock"></i> Se connecter
                    </a>
                @endauth
            </div>
        </div>
        @endforeach
    </div>

    @if($parentCats->count() > 3)
    <div class="text-center mt-12">
        <button onclick="toggleAllCategories()" id="btn-voir-plus" class="border-2 border-slate-200 text-slate-400 px-12 py-4 rounded-full font-black uppercase tracking-widest text-xs hover:border-green-600 hover:text-green-600 transition shadow-sm transform active:scale-95">
            Afficher toutes les branches <i class="fa fa-plus ml-2"></i>
        </button>
    </div>
    @endif
</section>

<!-- ============================================
     PRODUITS POPULAIRES (AVEC RESTRICTION)
     ============================================ -->
<section class="py-16 bg-slate-50" data-aos="fade-up">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12">
            <div>
                <span class="text-green-600 font-black uppercase tracking-[0.5em] text-[10px]">Top Ventes</span>
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 uppercase tracking-tighter leading-none">
                    Produits <span class="agri-text">Populaires</span>
                </h2>
                <p class="text-slate-500 text-sm mt-2">Les produits les plus recherchés du moment</p>
            </div>
            <a href="{{ route('products.search') }}" class="text-sm font-black text-green-600 hover:underline">
                Voir tout <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <!-- ✅ LES PRODUITS SONT TOUJOURS VISIBLES -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @php
                $popularProducts = [
                    ['id' => 1, 'name' => 'Maïs Blanc', 'price' => 15000, 'city' => 'Parakou', 'image' => 'https://i.pinimg.com/1200x/67/dd/64/67dd640d196bf2f66f7403ff0742f04b.jpg'],
                    ['id' => 2, 'name' => 'Ananas Pain de Sucre', 'price' => 2500, 'city' => 'Ouidah', 'image' => 'https://i.pinimg.com/1200x/d7/68/db/d768dbc86f05ff8cd15ea41c67b9ba3e.jpg'],
                    ['id' => 3, 'name' => 'Igname de Savè', 'price' => 45000, 'city' => 'Savè', 'image' => 'https://i.pinimg.com/736x/82/e4/a8/82e4a8485541e09f862cc777bada61b1.jpg'],
                    ['id' => 4, 'name' => 'Tomate Fraîche', 'price' => 500, 'city' => 'Bohicon', 'image' => 'https://i.pinimg.com/736x/20/05/94/200594ddda9aa22a720118ee10c71152.jpg'],
                    ['id' => 5, 'name' => 'Gari Premium', 'price' => 3000, 'city' => 'Lokossa', 'image' => 'https://i.pinimg.com/1200x/b9/df/9e/b9df9e68409a6c87e3ba62fe6e56a3b0.jpg'],
                    ['id' => 6, 'name' => 'Poisson Capitaine', 'price' => 8000, 'city' => 'Porto-Novo', 'image' => 'https://i.pinimg.com/736x/eb/20/4c/eb204cb68bca08ee09a8ffa927d1e997.jpg'],
                    ['id' => 7, 'name' => 'Wagasi Bio', 'price' => 5000, 'city' => 'Alibori', 'image' => 'https://i.pinimg.com/736x/0a/14/c5/0a14c5561e923e1fc63e89bc2d17e6df.jpg'],
                    ['id' => 8, 'name' => 'Noix de Cajou', 'price' => 12000, 'city' => 'Glazoué', 'image' => 'https://i.pinimg.com/1200x/7f/8b/22/7f8b2209ba95fe4ae289ed92d193e0ec.jpg'],
                ];
            @endphp
            @foreach($popularProducts as $product)
            <div class="bg-white rounded-2xl overflow-hidden shadow-md border border-slate-100 hover:shadow-xl transition group" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 50 }}">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $product['image'] }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <span class="absolute top-3 right-3 bg-amber-500 text-white text-[8px] font-black px-2 py-1 rounded-full">
                        <i class="fas fa-star mr-1"></i> Top
                    </span>
                    <span class="absolute bottom-3 left-3 bg-black/50 backdrop-blur-sm text-white text-[8px] font-bold px-2 py-1 rounded-full">
                        <i class="fas fa-map-pin mr-1"></i> {{ $product['city'] }}
                    </span>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-slate-800 text-sm truncate">{{ $product['name'] }}</h4>
                    <div class="flex justify-between items-center mt-2">
                        <span class="font-black text-green-600 text-lg">{{ number_format($product['price'], 0, ',', ' ') }} FCFA</span>
                        
                        <!-- ===== BOUTON AVEC RESTRICTION ===== -->
                        @auth
                            <!-- ✅ CONNECTÉ : Affiche le bouton + vert -->
                            <button onclick="addToCart({{ $product['id'] }})" 
                                    class="bg-green-600 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-green-700 transition hover:scale-110">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        @else
                            <!-- ❌ NON CONNECTÉ : Affiche un cadenas 🔒 -->
                            <a href="{{ route('login') }}" 
                               class="bg-gray-200 text-gray-500 w-8 h-8 rounded-full flex items-center justify-center hover:bg-gray-300 transition cursor-pointer" 
                               title="Connectez-vous pour ajouter au panier">
                                <i class="fas fa-lock text-xs"></i>
                            </a>
                        @endauth
                        <!-- ===== FIN BOUTON ===== -->
                        
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Petit message informatif pour les non-connectés -->
        @guest
            <div class="text-center mt-8">
                <p class="text-xs text-gray-400">
                    <i class="fas fa-lock text-amber-500 mr-1"></i>
                    <span class="font-medium">Connectez-vous pour acheter ces produits</span>
                    <a href="{{ route('login') }}" class="text-green-600 font-bold hover:underline ml-1">Se connecter</a>
                    <span class="text-gray-300 mx-1">|</span>
                    <a href="{{ route('register') }}" class="text-green-600 font-bold hover:underline">S'inscrire</a>
                </p>
            </div>
        @endguest
    </div>
</section>

<!-- ============================================
     APPLICATION MOBILE - VERSION IMMERSIVE
     ============================================ -->
<section class="py-20 bg-gradient-to-br from-green-800 via-green-700 to-green-900 text-white overflow-hidden relative" data-aos="fade-up">
    
    <!-- Effet de fond animé (vagues) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -left-20 w-96 h-96 bg-amber-400/5 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-20 -right-20 w-96 h-96 bg-green-400/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-amber-500/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 4s;"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            
            <!-- GAUCHE : TEXTE -->
            <div class="lg:w-1/2 text-center lg:text-left" data-aos="fade-right">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full border border-white/10 mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-ping"></span>
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-green-300">📱 Mobile First</span>
                </div>
                
                <h2 class="text-4xl md:text-6xl font-black uppercase leading-tight tracking-tighter">
                    AgroBénin <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-amber-500">
                        Sur Mobile
                    </span>
                </h2>
                
                <p class="text-green-100/80 text-base mt-6 leading-relaxed max-w-lg mx-auto lg:mx-0">
                    Gérez vos achats et vos ventes directement depuis votre téléphone. 
                    Disponible sur Android et iOS.
                </p>
                
                <!-- Stats de l'app -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-8 mt-8">
                    <div class="text-center">
                        <p class="text-3xl font-black text-amber-400 animate-pulse">50K+</p>
                        <p class="text-[10px] font-bold uppercase text-green-300 tracking-widest">Téléchargements</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-amber-400">4.8 ★</p>
                        <p class="text-[10px] font-bold uppercase text-green-300 tracking-widest">Note moyenne</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-amber-400">100%</p>
                        <p class="text-[10px] font-bold uppercase text-green-300 tracking-widest">Satisfait</p>
                    </div>
                </div>
                
                <!-- Boutons de téléchargement -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-4 mt-8">
                    <a href="#" class="group flex items-center gap-4 bg-white/10 backdrop-blur-sm hover:bg-white hover:text-green-800 px-6 py-3 rounded-2xl border border-white/10 hover:border-transparent transition-all duration-300 hover:scale-105">
                        <i class="fab fa-google-play text-3xl group-hover:scale-110 transition-transform"></i>
                        <div class="text-left">
                            <p class="text-[8px] font-bold uppercase opacity-70">Disponible sur</p>
                            <p class="font-black text-sm">Google Play</p>
                        </div>
                    </a>
                    <a href="#" class="group flex items-center gap-4 bg-white/10 backdrop-blur-sm hover:bg-white hover:text-green-800 px-6 py-3 rounded-2xl border border-white/10 hover:border-transparent transition-all duration-300 hover:scale-105">
                        <i class="fab fa-apple text-3xl group-hover:scale-110 transition-transform"></i>
                        <div class="text-left">
                            <p class="text-[8px] font-bold uppercase opacity-70">Disponible sur</p>
                            <p class="font-black text-sm">App Store</p>
                        </div>
                    </a>
                </div>
                
                <!-- QR Code -->
                <div class="mt-8 flex items-center gap-4 justify-center lg:justify-start">
                    <div class="w-16 h-16 bg-white rounded-xl p-1 shadow-lg">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://agrobenin.bj" 
                             class="w-full h-full" alt="QR Code">
                    </div>
                    <div class="text-left">
                        <p class="text-[10px] font-bold uppercase text-green-300 tracking-widest">Scannez le QR</p>
                        <p class="text-xs text-green-200/70">Téléchargez en un instant</p>
                    </div>
                </div>
            </div>
            
            <!-- DROITE : TÉLÉPHONE ANIMÉ -->
            <div class="lg:w-1/2 flex justify-center" data-aos="fade-left" data-aos-delay="200">
                <div class="relative group">
                    
                    <!-- Glow autour du téléphone -->
                    <div class="absolute -inset-8 bg-gradient-to-r from-amber-400/20 via-green-400/20 to-amber-400/20 rounded-[4rem] blur-3xl group-hover:scale-110 transition-transform duration-1000"></div>
                    
                    <!-- Téléphone -->
                    <div class="relative animate-float-phone">
                        <!-- Cadre du téléphone -->
                        <div class="relative bg-black rounded-[3rem] p-3 shadow-2xl shadow-black/50 border-2 border-white/10">
                            
                            <!-- Écran du téléphone -->
                            <div class="relative bg-gradient-to-br from-green-50 to-white rounded-[2.5rem] overflow-hidden w-[280px] h-[560px]">
                                
                                <!-- Notch (encoche) -->
                                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-6 bg-black rounded-b-2xl z-20 flex items-center justify-center gap-2">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full shadow-lg shadow-blue-500/50 animate-pulse"></div>
                                    <span class="text-[6px] text-white/50 font-bold">●</span>
                                </div>
                                
                                <!-- Contenu de l'écran -->
                                <div class="relative h-full w-full p-4 pt-8">
                                    
                                    <!-- Status bar -->
                                    <div class="flex justify-between items-center mb-4 text-[8px] font-bold text-gray-600">
                                        <span>09:41</span>
                                        <div class="flex items-center gap-1">
                                            <i class="fas fa-signal"></i>
                                            <i class="fas fa-wifi"></i>
                                            <i class="fas fa-battery-three-quarters"></i>
                                        </div>
                                    </div>
                                    
                                    <!-- Logo dans l'app -->
                                    <div class="flex items-center justify-center gap-2 mb-4">
                                        <div class="w-6 h-6 bg-green-600 rounded-lg flex items-center justify-center text-white text-[10px]">
                                            <i class="fas fa-leaf"></i>
                                        </div>
                                        <span class="text-[10px] font-black text-green-700 uppercase tracking-tight">AgroBénin</span>
                                    </div>
                                    
                                    <!-- Produits dans l'app -->
                                    <div class="space-y-2">
                                        <div class="bg-white rounded-xl p-2 shadow-sm border border-green-100 flex items-center gap-2 animate-slide-up" style="animation-delay: 0.1s;">
                                            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600 text-sm">🌽</div>
                                            <div class="flex-1">
                                                <p class="text-[8px] font-bold text-gray-700">Maïs Blanc</p>
                                                <p class="text-[6px] text-gray-400">Parakou</p>
                                            </div>
                                            <span class="text-[8px] font-black text-green-600">15 000 F</span>
                                        </div>
                                        <div class="bg-white rounded-xl p-2 shadow-sm border border-green-100 flex items-center gap-2 animate-slide-up" style="animation-delay: 0.2s;">
                                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center text-red-600 text-sm">🍍</div>
                                            <div class="flex-1">
                                                <p class="text-[8px] font-bold text-gray-700">Ananas</p>
                                                <p class="text-[6px] text-gray-400">Ouidah</p>
                                            </div>
                                            <span class="text-[8px] font-black text-green-600">2 500 F</span>
                                        </div>
                                        <div class="bg-white rounded-xl p-2 shadow-sm border border-green-100 flex items-center gap-2 animate-slide-up" style="animation-delay: 0.3s;">
                                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center text-orange-600 text-sm">🍠</div>
                                            <div class="flex-1">
                                                <p class="text-[8px] font-bold text-gray-700">Igname</p>
                                                <p class="text-[6px] text-gray-400">Savè</p>
                                            </div>
                                            <span class="text-[8px] font-black text-green-600">45 000 F</span>
                                        </div>
                                        <div class="bg-white rounded-xl p-2 shadow-sm border border-green-100 flex items-center gap-2 animate-slide-up" style="animation-delay: 0.4s;">
                                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center text-green-600 text-sm">🐟</div>
                                            <div class="flex-1">
                                                <p class="text-[8px] font-bold text-gray-700">Capitaine</p>
                                                <p class="text-[6px] text-gray-400">Porto-Novo</p>
                                            </div>
                                            <span class="text-[8px] font-black text-green-600">8 000 F</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Navigation basse -->
                                    <div class="absolute bottom-2 left-4 right-4 flex justify-around text-[10px] text-gray-400 border-t border-gray-100 pt-2">
                                        <i class="fas fa-home text-green-600"></i>
                                        <i class="fas fa-search"></i>
                                        <i class="fas fa-shopping-bag"></i>
                                        <i class="fas fa-user"></i>
                                    </div>
                                </div>
                                
                                <!-- Animation de scroll sur l'écran -->
                                <div class="absolute inset-0 pointer-events-none bg-gradient-to-b from-transparent via-transparent to-white/20 animate-gradient"></div>
                            </div>
                            
                            <!-- Bouton home -->
                            <div class="flex justify-center mt-2">
                                <div class="w-10 h-1 bg-gray-600 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Éléments flottants autour du téléphone -->
                    <div class="absolute -top-8 -right-8 w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center text-2xl shadow-lg animate-float" style="animation-delay: 0.5s;">
                        <i class="fas fa-bolt text-white"></i>
                    </div>
                    <div class="absolute -bottom-6 -left-6 w-10 h-10 bg-green-400 rounded-full flex items-center justify-center text-lg shadow-lg animate-float" style="animation-delay: 1.5s;">
                        <i class="fas fa-wifi text-white"></i>
                    </div>
                    <div class="absolute top-1/2 -left-8 w-8 h-8 bg-blue-400 rounded-full flex items-center justify-center text-sm shadow-lg animate-float" style="animation-delay: 2.5s;">
                        <i class="fas fa-satellite text-white"></i>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- ============================================
     IMPACT / CHIFFRES CLÉS
     ============================================ -->
<section class="py-16 bg-white border-y border-slate-100" data-aos="fade-up">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <span class="text-green-600 font-black uppercase tracking-[0.5em] text-[10px]">Notre Impact</span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-800 uppercase mt-2">Chiffres Clés <span class="agri-text">AgroBénin</span></h2>
            <div class="w-20 h-1.5 bg-green-600 mx-auto mt-4 rounded-full"></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="bg-slate-50 p-8 rounded-2xl shadow-lg border border-slate-100 hover-up" data-aos="fade-up">
                <h4 class="counter-number agri-text" data-count="500">500+</h4>
                <p class="text-xs font-black uppercase text-slate-500 mt-2">Agriculteurs</p>
                <p class="text-[10px] text-slate-400">producteurs locaux</p>
            </div>
            <div class="bg-slate-50 p-8 rounded-2xl shadow-lg border border-slate-100 hover-up" data-aos="fade-up" data-aos-delay="100">
                <h4 class="counter-number agri-text" data-count="12">12</h4>
                <p class="text-xs font-black uppercase text-slate-500 mt-2">Départements</p>
                <p class="text-[10px] text-slate-400">couverts par le réseau</p>
            </div>
            <div class="bg-slate-50 p-8 rounded-2xl shadow-lg border border-slate-100 hover-up" data-aos="fade-up" data-aos-delay="200">
                <h4 class="counter-number agri-text" data-count="100">100%</h4>
                <p class="text-xs font-black uppercase text-slate-500 mt-2">Béninois</p>
                <p class="text-[10px] text-slate-400">produits certifiés</p>
            </div>
            <div class="bg-slate-50 p-8 rounded-2xl shadow-lg border border-slate-100 hover-up" data-aos="fade-up" data-aos-delay="300">
                <h4 class="counter-number agri-text" data-count="2">2H</h4>
                <p class="text-xs font-black uppercase text-slate-500 mt-2">Livraison</p>
                <p class="text-[10px] text-slate-400">en zone urbaine</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     SECTIONS IMMERSIVES (PÊCHE, ÉLEVAGE, ANACARDE, LOGISTIQUE, COTON, TRANSFORMATION)
     ============================================ -->
<!-- 1. Pêche -->
<section class="py-16 bg-white overflow-hidden" data-aos="fade-right">
    <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center gap-12">
        <div class="lg:w-1/2 relative group">
            <a href="https://i.pinimg.com/736x/94/65/1d/94651ddfaec4b48126799dcb069faf01.jpg" data-fancybox="immersion">
                <img src="https://i.pinimg.com/736x/94/65/1d/94651ddfaec4b48126799dcb069faf01.jpg" 
                     class="img-cover rounded-2xl shadow-2xl border-4 border-slate-50 group-hover:scale-105 transition duration-700">
            </a>
            <div class="absolute -bottom-4 -right-4 bg-green-600 text-white px-4 py-2 rounded-xl text-xs font-black shadow-lg">
                <i class="fas fa-fish mr-2"></i> Fraîcheur garantie
            </div>
        </div>
        <div class="lg:w-1/2 space-y-6 text-left">
            <span class="text-blue-600 font-black uppercase tracking-[0.4em] text-[11px]">Filière Halieutique</span>
            <h3 class="text-3xl md:text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Nos Ressources <span class="text-blue-600">Halieutiques</span>
            </h3>
            <p class="text-base text-slate-600 leading-relaxed font-medium text-justify">
                De la lagune de Porto-Novo à l'océan Atlantique à Ouidah, suivez les arrivages quotidiens de poissons frais tracés en direct par satellite.
            </p>
            <p class="text-base text-slate-600 leading-relaxed font-medium text-justify">
                Notre engagement : valoriser la pêche durable et garantir la fraîcheur des produits halieutiques à travers un système de traçabilité rigoureux.
            </p>
            <div class="flex flex-wrap gap-4">
                <span class="badge badge-info"><i class="fas fa-check-circle mr-1"></i> Tilapia</span>
                <span class="badge badge-info"><i class="fas fa-check-circle mr-1"></i> Silure</span>
                <span class="badge badge-info"><i class="fas fa-check-circle mr-1"></i> Capitaine</span>
            </div>
        </div>
    </div>
</section>

<!-- 2. Élevage -->
<section class="py-16 bg-slate-50 overflow-hidden border-y border-slate-100" data-aos="fade-left">
    <div class="container mx-auto px-6 flex flex-col-reverse lg:flex-row items-center gap-12">
        <div class="lg:w-1/2 space-y-6 text-right lg:text-left">
            <span class="text-amber-600 font-black uppercase tracking-[0.4em] text-[11px]">Filière Bétail</span>
            <h3 class="text-3xl md:text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Élevage du Nord <span class="text-amber-600">& Wagasi Bio</span>
            </h3>
            <p class="text-base text-slate-600 leading-relaxed font-medium text-justify">
                Valorisez le bétail du Borgou et de l'Alibori. Nous connectons les éleveurs de bovins, ovins et caprins aux consommateurs urbains.
            </p>
            <p class="text-base text-slate-600 leading-relaxed font-medium text-justify">
                Le Wagasi, fromage traditionnel peulh, est une fierté nationale. AgroBénin lui offre une vitrine pour conquérir les marchés nationaux et sous-régionaux.
            </p>
            <div class="flex flex-wrap gap-4">
                <span class="badge badge-amber"><i class="fas fa-check-circle mr-1"></i> Viande bovine</span>
                <span class="badge badge-amber"><i class="fas fa-check-circle mr-1"></i> Wagasi</span>
                <span class="badge badge-amber"><i class="fas fa-check-circle mr-1"></i> Viande ovine</span>
            </div>
        </div>
        <div class="lg:w-1/2 relative group">
            <a href="https://i.pinimg.com/736x/0a/14/c5/0a14c5561e923e1fc63e89bc2d17e6df.jpg" data-fancybox="immersion">
                <img src="https://i.pinimg.com/736x/0a/14/c5/0a14c5561e923e1fc63e89bc2d17e6df.jpg" 
                     class="img-cover rounded-2xl shadow-2xl border-4 border-white group-hover:-rotate-1 transition duration-700">
            </a>
            <div class="absolute -bottom-4 -left-4 bg-amber-600 text-white px-4 py-2 rounded-xl text-xs font-black shadow-lg">
                <i class="fas fa-utensils mr-2"></i> Qualité premium
            </div>
        </div>
    </div>
</section>

<!-- 3. Anacarde -->
<section class="py-16 bg-white overflow-hidden" data-aos="fade-right">
    <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center gap-12">
        <div class="lg:w-1/2 relative group">
            <a href="https://i.pinimg.com/1200x/7f/8b/22/7f8b2209ba95fe4ae289ed92d193e0ec.jpg" data-fancybox="immersion">
                <img src="https://i.pinimg.com/1200x/7f/8b/22/7f8b2209ba95fe4ae289ed92d193e0ec.jpg" 
                     class="img-cover rounded-2xl shadow-2xl border-4 border-slate-50">
            </a>
            <div class="absolute -bottom-4 -right-4 bg-amber-600 text-white px-4 py-2 rounded-xl text-xs font-black shadow-lg">
                <i class="fas fa-seedling mr-2"></i> Export qualité
            </div>
        </div>
        <div class="lg:w-1/2 space-y-6">
            <span class="text-green-600 font-black uppercase tracking-[0.4em] text-[11px]">Filière Cajou</span>
            <h3 class="text-3xl md:text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Anacarde : <span class="agri-text">L'Or du Bénin</span>
            </h3>
            <p class="text-base text-slate-600 leading-relaxed font-medium text-justify">
                Deuxième produit d'exportation du Bénin, la noix de cajou est ici valorisée. Suivez les récoltes des Collines et de l'Atacora en direct des usines locales.
            </p>
            <p class="text-base text-slate-600 leading-relaxed font-medium text-justify">
                AgroBénin met en relation les producteurs de cajou avec les acheteurs internationaux, tout en valorisant la transformation locale.
            </p>
            <div class="flex flex-wrap gap-4">
                <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Noix brute</span>
                <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Amandes</span>
                <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Huile</span>
            </div>
        </div>
    </div>
</section>

<!-- 4. Logistique -->
<section class="py-16 bg-slate-900 text-white rounded-[3rem] mx-6 shadow-2xl relative overflow-hidden group" data-aos="zoom-in">
    <div class="container mx-auto px-10 flex flex-col-reverse lg:flex-row items-center gap-12 relative z-10">
        <div class="lg:w-1/2 space-y-6">
            <span class="text-green-500 font-black uppercase tracking-[0.4em] text-[11px]">Infrastructure GDI</span>
            <h3 class="text-3xl md:text-4xl font-black uppercase tracking-tighter leading-tight text-white">
                Logistique <span class="text-amber-400">Connectée</span>
            </h3>
            <p class="text-base text-gray-400 leading-relaxed font-medium opacity-80">
                Notre réseau de tricycles intelligents géolocalise votre position dès la commande pour une livraison directe en moins de 2H.
            </p>
            <p class="text-base text-gray-400 leading-relaxed font-medium opacity-70">
                Une logistique pensée pour le Bénin urbain, optimisée pour réduire l'empreinte carbone et garantir la fraîcheur des produits.
            </p>
            <div class="flex items-center gap-4 mt-4">
                <div class="flex items-center gap-2 bg-white/10 rounded-full px-4 py-2 border border-white/10">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-xs font-bold">GPS en temps réel</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 rounded-full px-4 py-2 border border-white/10">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-xs font-bold">Livraison 2H</span>
                </div>
            </div>
        </div>
        <div class="lg:w-1/2">
            <a href="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=800" data-fancybox="immersion">
                <img src="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=800" 
                     class="img-cover-sm rounded-2xl shadow-xl border-4 border-white/10 hover:scale-105 transition duration-1000">
            </a>
        </div>
    </div>
    <i class="fa fa-map-pin absolute -bottom-10 -right-10 text-[20rem] text-white/5 -rotate-12 pointer-events-none"></i>
</section>

<!-- 5. Coton -->
<section class="py-16 bg-white overflow-hidden border-b border-slate-50" data-aos="fade-right">
    <div class="container mx-auto px-6 lg:px-24 flex flex-col lg:flex-row items-center gap-12">
        <div class="lg:w-1/2 relative group">
            <a href="https://i.pinimg.com/736x/15/50/0e/15500e43cc31fddfaa348dbb344cd65b.jpg" data-fancybox="immersion">
                <img src="https://i.pinimg.com/736x/15/50/0e/15500e43cc31fddfaa348dbb344cd65b.jpg" 
                     class="img-cover rounded-3xl shadow-2xl border-4 border-slate-50">
            </a>
            <div class="absolute -bottom-4 -right-4 bg-slate-700 text-white px-4 py-2 rounded-xl text-xs font-black shadow-lg">
                <i class="fas fa-tshirt mr-2"></i> Fibre premium
            </div>
        </div>
        <div class="lg:w-1/2 space-y-6">
            <span class="text-slate-400 font-black uppercase tracking-[0.4em] text-[11px]">Industrie Textile</span>
            <h3 class="text-3xl md:text-4xl font-black text-slate-900 uppercase leading-none">
                L'Or Blanc <span class="text-slate-400">National</span>
            </h3>
            <p class="text-base text-slate-600 leading-relaxed font-medium text-justify">
                Le Bénin brille par la qualité de sa fibre. AgroBénin connecte les coopératives rurales aux pôles industriels de Glo-Djigbé.
            </p>
            <p class="text-base text-slate-600 leading-relaxed font-medium text-justify">
                Notre plateforme permet aux coopératives de vendre directement leur production aux usines, éliminant les intermédiaires.
            </p>
        </div>
    </div>
</section>

<!-- 6. Transformation -->
<section class="py-16 bg-amber-50 border-y border-amber-100 overflow-hidden" data-aos="fade-left">
    <div class="container mx-auto px-6 lg:px-24 flex flex-col-reverse lg:flex-row items-center gap-12">
        <div class="lg:w-1/2 space-y-6 text-right lg:text-left">
            <span class="text-amber-600 font-black uppercase tracking-[0.4em] text-[11px]">Valeur Ajoutée</span>
            <h3 class="text-3xl md:text-4xl font-black text-slate-800 uppercase leading-none">
                Savoir-faire <span class="text-amber-600">Rural</span>
            </h3>
            <p class="text-base text-gray-700 leading-relaxed font-medium text-justify">
                De la transformation du manioc aux farines locales, en passant par l'huile de palme et les jus de fruits, nos productrices rurales transforment les matières premières en produits finis de qualité.
            </p>
            <p class="text-base text-gray-700 leading-relaxed font-medium text-justify">
                Chaque produit transformé porte l'histoire et le savoir-faire des communautés rurales béninoises.
            </p>
            <div class="flex flex-wrap gap-4">
                <span class="badge badge-amber"><i class="fas fa-check-circle mr-1"></i> Gari</span>
                <span class="badge badge-amber"><i class="fas fa-check-circle mr-1"></i> Farine</span>
                <span class="badge badge-amber"><i class="fas fa-check-circle mr-1"></i> Huile</span>
            </div>
        </div>
        <div class="lg:w-1/2 leading-none group">
            <a href="https://lanation.bj/storage/assets/2023/06/ywYpxbL743eqiTqJ_La_fili%C3%A8re_manioc_reste_plomb%C3%A9e_par_la_transformation_artisanale_1_(1).jpg" data-fancybox="immersion">
                <img src="https://lanation.bj/storage/assets/2023/06/ywYpxbL743eqiTqJ_La_fili%C3%A8re_manioc_reste_plomb%C3%A9e_par_la_transformation_artisanale_1_(1).jpg" 
                     class="img-cover rounded-3xl shadow-2xl border-4 border-white transition hover:rotate-1 duration-[2s]">
            </a>
        </div>
    </div>
</section>

<!-- ============================================
     TÉMOIGNAGES
     ============================================ -->
<section class="py-16 bg-white" data-aos="fade-up">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <span class="text-green-600 font-black uppercase tracking-[0.5em] text-[11px]">Témoignages</span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-800 uppercase mt-2">Ce qu'en disent <span class="agri-text">nos agriculteurs</span></h2>
            <div class="w-20 h-1.5 bg-green-600 mx-auto mt-4 rounded-full"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover-up shadow-lg" data-aos="fade-up">
                <i class="fa fa-quote-left text-green-600 text-3xl mb-4"></i>
                <p class="text-slate-600 text-base leading-relaxed">"Grâce à AgroBénin, je vends mes produits directement aux clients sans intermédiaires. Mon revenu a augmenté de 40%."</p>
                <div class="mt-6 flex items-center gap-4">
                    <img src="https://ui-avatars.com/api/?name=Jean+Konan&background=16920c&color=fff" class="w-14 h-14 rounded-full border-2 border-green-600">
                    <div>
                        <p class="font-black text-slate-800">Jean K.</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Producteur de maïs, Parakou</p>
                    </div>
                </div>
            </div>
            <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover-up shadow-lg" data-aos="fade-up" data-aos-delay="100">
                <i class="fa fa-quote-left text-green-600 text-3xl mb-4"></i>
                <p class="text-slate-600 text-base leading-relaxed">"La carte interactive me permet de montrer à mes clients d'où viennent mes produits. C'est un gage de confiance."</p>
                <div class="mt-6 flex items-center gap-4">
                    <img src="https://ui-avatars.com/api/?name=Fatima+Djibo&background=16920c&color=fff" class="w-14 h-14 rounded-full border-2 border-green-600">
                    <div>
                        <p class="font-black text-slate-800">Fatima D.</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Transformatrice, Bohicon</p>
                    </div>
                </div>
            </div>
            <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover-up shadow-lg" data-aos="fade-up" data-aos-delay="200">
                <i class="fa fa-quote-left text-green-600 text-3xl mb-4"></i>
                <p class="text-slate-600 text-base leading-relaxed">"AgroBénin m'a ouvert les portes du marché international. Mes noix de cajou sont maintenant exportées vers l'Europe."</p>
                <div class="mt-6 flex items-center gap-4">
                    <img src="https://ui-avatars.com/api/?name=Karim+Seibou&background=16920c&color=fff" class="w-14 h-14 rounded-full border-2 border-green-600">
                    <div>
                        <p class="font-black text-slate-800">Karim S.</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Producteur de cajou, Glazoué</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     FAQ - VERSION MODERNE AVEC ANIMATIONS
     ============================================ -->
<section class="py-16 bg-white overflow-hidden" data-aos="fade-up">
    <div class="container mx-auto px-6">
        
        <!-- En-tête avec animations -->
        <div class="text-center mb-12" data-aos="fade-down" data-aos-delay="100">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.5em] text-green-600 bg-green-50 px-4 py-2 rounded-full border border-green-100 hover:bg-green-600 hover:text-white hover:border-green-600 transition-all duration-300">
                ❓ Questions Fréquentes
            </span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-800 uppercase mt-4 tracking-tighter">
                FAQ <span class="agri-text">AgroBénin</span>
            </h2>
            <div class="w-20 h-1.5 bg-green-600 mx-auto mt-4 rounded-full animate-pulse"></div>
            <p class="text-slate-500 text-sm mt-3 max-w-xl mx-auto opacity-0 animate-fade-in-up" style="animation-delay: 0.3s; animation-fill-mode: forwards;">
                Retrouvez les réponses aux questions les plus posées par nos membres.
            </p>
        </div>
        
        <!-- Grille FAQ 2 colonnes -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
            
            <!-- Question 1 -->
            <div class="group bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:bg-white hover:shadow-xl hover:border-green-200 transition-all duration-500 cursor-pointer opacity-0 animate-fade-in-up" style="animation-delay: 0.1s; animation-fill-mode: forwards;">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-white text-sm flex-shrink-0 group-hover:scale-110 transition-transform duration-300 group-hover:rotate-6">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 text-sm leading-tight group-hover:text-green-600 transition-colors duration-300">Comment passer une commande ?</h4>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed group-hover:text-slate-700 transition-colors duration-300">
                            Connectez-vous, explorez les rayons, ajoutez les produits au panier et validez. Vous recevrez une confirmation par SMS et email.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Question 2 -->
            <div class="group bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:bg-white hover:shadow-xl hover:border-green-200 transition-all duration-500 cursor-pointer opacity-0 animate-fade-in-up" style="animation-delay: 0.2s; animation-fill-mode: forwards;">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center text-white text-sm flex-shrink-0 group-hover:scale-110 transition-transform duration-300 group-hover:rotate-6">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 text-sm leading-tight group-hover:text-amber-600 transition-colors duration-300">Quels moyens de paiement sont acceptés ?</h4>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed group-hover:text-slate-700 transition-colors duration-300">
                            Paiements par MTN MoMo, Moov Money et Orange Money. Sécurisé et instantané.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Question 3 -->
            <div class="group bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:bg-white hover:shadow-xl hover:border-green-200 transition-all duration-500 cursor-pointer opacity-0 animate-fade-in-up" style="animation-delay: 0.3s; animation-fill-mode: forwards;">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center text-white text-sm flex-shrink-0 group-hover:scale-110 transition-transform duration-300 group-hover:rotate-6">
                        <i class="fas fa-satellite-dish"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 text-sm leading-tight group-hover:text-blue-600 transition-colors duration-300">Comment suivre ma livraison ?</h4>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed group-hover:text-slate-700 transition-colors duration-300">
                            Un lien de suivi GPS vous est envoyé par SMS. Visualisez le trajet en temps réel.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Question 4 -->
            <div class="group bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:bg-white hover:shadow-xl hover:border-green-200 transition-all duration-500 cursor-pointer opacity-0 animate-fade-in-up" style="animation-delay: 0.4s; animation-fill-mode: forwards;">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center text-white text-sm flex-shrink-0 group-hover:scale-110 transition-transform duration-300 group-hover:rotate-6">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 text-sm leading-tight group-hover:text-red-600 transition-colors duration-300">Puis-je retourner un produit ?</h4>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed group-hover:text-slate-700 transition-colors duration-300">
                            Oui, sous 24h si le produit est défectueux ou ne correspond pas à votre commande.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Question 5 -->
            <div class="group bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:bg-white hover:shadow-xl hover:border-green-200 transition-all duration-500 cursor-pointer opacity-0 animate-fade-in-up" style="animation-delay: 0.5s; animation-fill-mode: forwards;">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-purple-500 rounded-xl flex items-center justify-center text-white text-sm flex-shrink-0 group-hover:scale-110 transition-transform duration-300 group-hover:rotate-6">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 text-sm leading-tight group-hover:text-purple-600 transition-colors duration-300">Comment m'inscrire sur AgroBénin ?</h4>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed group-hover:text-slate-700 transition-colors duration-300">
                            Cliquez sur "S'inscrire", remplissez le formulaire et validez votre compte par email.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Question 6 -->
            <div class="group bg-slate-50 rounded-2xl p-6 border border-slate-100 hover:bg-white hover:shadow-xl hover:border-green-200 transition-all duration-500 cursor-pointer opacity-0 animate-fade-in-up" style="animation-delay: 0.6s; animation-fill-mode: forwards;">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-teal-500 rounded-xl flex items-center justify-center text-white text-sm flex-shrink-0 group-hover:scale-110 transition-transform duration-300 group-hover:rotate-6">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 text-sm leading-tight group-hover:text-teal-600 transition-colors duration-300">Est-ce que le site est sécurisé ?</h4>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed group-hover:text-slate-700 transition-colors duration-300">
                            Oui, toutes les transactions sont sécurisées et vos données sont protégées.
                        </p>
                    </div>
                </div>
            </div>
            
        </div>
        
       <!-- Contact -->
<div class="text-center mt-10 opacity-0 animate-fade-in-up" style="animation-delay: 0.7s; animation-fill-mode: forwards;">
    <p class="text-sm text-slate-400">
        Vous n'avez pas trouvé votre réponse ?
        <a href="{{ route('page.contact') }}" class="text-green-600 font-bold hover:text-amber-500 transition-colors duration-300 group inline-flex items-center gap-1">
            Contactez-nous
            <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform duration-300"></i>
        </a>
    </p>
</div>
        
    </div>
</section>

<!-- ============================================
     FOOTER
     ============================================ -->
@include('public.partials.footer')

<!-- ============================================
     SCRIPTS
     ============================================ -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // ============================================
    // AOS INIT
    // ============================================
    AOS.init({ duration: 800, once: true, offset: 100 });

    // ============================================
    // CARTE
    // ============================================
    var map = L.map('map', { zoomControl: true, scrollWheelZoom: false, dragging: !L.Browser.mobile }).setView([9.3077, 2.3158], 7);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', { attribution: '© AgroBénin Géo' }).addTo(map);

    var markerGroup = new L.featureGroup();
    @foreach($products ?? [] as $product)
        @if($product->latitude && $product->longitude)
            @php $img = $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/150?text=Agro'; @endphp
            var marker = L.marker([{{ $product->latitude }}, {{ $product->longitude }}])
                .bindPopup(`
                    <div class="text-center" style="min-width:160px">
                        <img src="{{ $img }}" class="w-full h-20 object-cover rounded-lg mb-2 border border-slate-100">
                        <b class="text-slate-800 text-[11px] uppercase tracking-tighter block mb-1">{{ $product->name }}</b>
                        <span class="font-black text-green-600 text-sm">{{ number_format($product->price) }} CFA</span><br>
                        <a href="{{ route('products.show', $product->slug) }}" class="bg-slate-900 text-white px-4 py-1.5 rounded-full text-[9px] inline-block mt-3 font-black uppercase tracking-widest hover:bg-green-600 transition">Commander</a>
                    </div>
                `, { maxWidth: 200 });
            markerGroup.addLayer(marker);
        @endif
    @endforeach
    map.addLayer(markerGroup);
    if (markerGroup.getLayers().length > 0) { map.fitBounds(markerGroup.getBounds().pad(0.2)); }

    // ============================================
    // TOGGLE CATÉGORIES
    // ============================================
    function toggleAllCategories() {
        const extra = document.getElementById('extra-categories');
        const btn = document.getElementById('btn-voir-plus');
        if (extra.classList.contains('hidden')) {
            extra.classList.remove('hidden');
            btn.innerHTML = 'Réduire les branches <i class="fa fa-minus ml-2"></i>';
            btn.classList.add('bg-green-600', 'text-white', 'border-green-600');
            btn.classList.remove('border-slate-200', 'text-slate-400');
        } else {
            extra.classList.add('hidden');
            btn.innerHTML = 'Afficher toutes les branches <i class="fa fa-plus ml-2"></i>';
            btn.classList.remove('bg-green-600', 'text-white', 'border-green-600');
            btn.classList.add('border-slate-200', 'text-slate-400');
        }
    }

    // ============================================
    // FANCYBOX
    // ============================================
    Fancybox.bind("[data-fancybox]", {
        Toolbar: { display: { right: ["slideshow", "fullScreen", "download", "close"] } },
        Images: { zoom: true },
        backdrop: 'rgba(0, 0, 0, 0.9)',
    });

    // ============================================
    // AJOUTER AU PANIER (PRODUITS POPULAIRES)
    // ============================================
    function addToCart(index) {
        showToast('Produit ajouté au panier !', 'success');
    }

    // ============================================
    // TOAST
    // ============================================
    function showToast(message, type = 'success') {
        // Créer un toast simple
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg font-bold text-sm z-[9999] transition-transform duration-500 transform translate-y-20';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.classList.remove('translate-y-20');
            toast.classList.add('translate-y-0');
        }, 100);
        setTimeout(() => {
            toast.classList.add('translate-y-20');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    // ============================================
    // TOAST SESSION
    // ============================================
    @if(session('success'))
        Swal.fire({
            title: 'Succès !',
            text: "{{ session('success') }}",
            icon: 'success',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Erreur',
            text: "{{ session('error') }}",
            icon: 'error',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    @endif
</script>

</body>
</html>