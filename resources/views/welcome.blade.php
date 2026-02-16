<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name') }} | Le Terroir en Ligne</title>
    <!-- Fonts & Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#16920c">
    <link rel="apple-touch-icon" href="https://cdn-icons-png.flaticon.com/512/2329/2329013.png">

    <!-- Script d'installation PWA -->
    <script>
        if (!navigator.serviceWorker.controller) {
            navigator.serviceWorker.register("/sw.js").then(function (reg) {
                console.log("Service worker enregistré pour AgriBénin : " + reg.scope);
            });
        }
    </script>

    <style>
        body { font-family: 'Jost', sans-serif; background-color: #fff; overflow-x: hidden; }
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        .hover-up { transition: all 0.3s ease; }
        .hover-up:hover { transform: translateY(-8px); }
        #map { height: 450px; width: 100%; border-radius: 24px; border: 6px solid #f3f4f6; z-index: 1; }
        
        /* Custom Scrollbar for better UX */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #16920c; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #16920c; }
    </style>
</head>
<body>

<!-- ==========================================
     LOADER DE PAGE PRO
     ========================================== -->
<div id="global-loader" class="fixed inset-0 z-[10000] bg-white flex flex-col items-center justify-center transition-opacity duration-500">
    <div class="relative">
        <div class="w-24 h-24 border-8 border-slate-100 border-t-green-600 rounded-full animate-spin"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa fa-leaf text-green-600 text-2xl animate-pulse"></i>
        </div>
    </div>
    <p class="mt-6 text-[10px] font-black uppercase tracking-[0.5em] text-slate-400 italic text-center">Connexion au terroir...</p>
</div>

<script>
    const loader = document.getElementById('global-loader');
    function hideLoader() {
        loader.classList.add('fade-out');
        document.body.classList.remove('loading');
    }
    window.addEventListener('load', hideLoader);
    setTimeout(hideLoader, 3000); 
</script>

<style>
    #global-loader.fade-out { opacity: 0; pointer-events: none; }
</style>

    <!-- 1. TOPBAR -->
    <div class="bg-gray-900 py-2 text-[11px] md:text-[13px] text-gray-300 border-b border-gray-800">
        <div class="container mx-auto px-4 md:px-6 flex justify-between items-center">
            <p class="truncate"><i class="fa fa-leaf agri-text mr-2"></i> Le meilleur de l'agro-alimentaire béninois en ligne</p>
            <div class="hidden sm:flex items-center space-x-6">
                <span class="font-bold text-white"><i class="fa fa-phone agri-text mr-1"></i> +(229) 01 45 20 78 76</span>
                <div class="flex space-x-3 border-l border-gray-700 pl-4">
                    <a href="#" class="hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-white transition"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
<!-- ==========================================
     HEADER ELITE - AGRIBENIN GÉO
     Design : Glassmorphism / Sizing Normalisé
     ========================================== -->
<header class="bg-white/80 backdrop-blur-md sticky top-0 z-[1100] border-b border-gray-100 shadow-sm">
    <div class="container mx-auto px-4 md:px-8">
        <div class="flex items-center justify-between h-20 gap-8">
            
            <!-- 1. LOGO & BRANDING -->
            <div class="flex-shrink-0">
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 agri-gradient rounded-xl flex items-center justify-center text-white shadow-lg transition group-hover:rotate-12">
                        <i class="fa fa-leaf text-xl"></i>
                    </div>
                    <div class="leading-none">
                        <span class="text-2xl font-black text-slate-800 tracking-tighter uppercase italic">AgroBénin</span>
                        <p class="hidden md:block text-[8px] font-black text-gray-400 uppercase tracking-[0.4em] mt-1">Réseau National</p>
                    </div>
                </a>
            </div>

            <!-- 2. BARRE DE RECHERCHE CENTRALE (PRO) -->
            <div class="hidden lg:flex flex-1 max-w-2xl">
                <form action="{{ route('products.search') }}" method="GET" class="w-full flex items-center bg-slate-50 border-2 border-slate-100 rounded-2xl overflow-hidden focus-within:border-green-600 focus-within:bg-white focus-within:shadow-xl transition-all duration-300">
                    <!-- Filtre Catégorie -->
                    <select name="category" class="bg-transparent border-none text-[10px] font-black uppercase text-slate-400 px-6 focus:ring-0 cursor-pointer border-r border-slate-200">
                        <option value="">Tous les rayons</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    
                    <!-- Input Texte -->
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="flex-1 bg-transparent border-none focus:ring-0 text-xs font-bold px-6 py-3 text-slate-700 placeholder:text-slate-300 uppercase tracking-widest" 
                           placeholder="Chercher un produit ou une ville (ex: Parakou)...">
                    
                    <!-- Bouton Scanner -->
                    <button type="submit" class="bg-slate-900 text-white px-8 py-3 rounded-xl m-1 font-black text-[10px] uppercase tracking-widest hover:bg-green-600 transition-all">
                        Rechercher
                    </button>
                </form>
            </div>

            <!-- 3. ACTIONS UTILISATEUR -->
            <div class="flex items-center space-x-4 md:space-x-8">
                <!-- Panier (Optionnel selon rôle) -->
                @auth
                    @if(Auth::user()->role === 'acheteur')
                    <a href="{{ route('cart.index') }}" class="relative p-2 group">
                        <i class="fa fa-shopping-basket text-2xl text-slate-700 group-hover:text-green-600 transition"></i>
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[8px] font-black w-5 h-5 rounded-full flex items-center justify-center border-2 border-white shadow-lg animate-bounce">
                            {{ count(session('cart', [])) }}
                        </span>
                    </a>
                    @endif
                    
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="flex items-center bg-slate-50 hover:bg-green-50 px-5 py-2.5 rounded-xl border border-slate-100 transition group">
                        <div class="text-right mr-3 hidden md:block leading-none">
                            <p class="text-[9px] font-black text-slate-400 uppercase mb-1">Mon Espace</p>
                            <p class="text-[11px] font-black text-slate-800 uppercase tracking-tighter">{{ Auth::user()->name }}</p>
                        </div>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=16920c&color=fff" 
                             class="w-9 h-9 rounded-xl shadow-md border-2 border-white group-hover:scale-105 transition">
                    </a>
                @else
                    <!-- Connexion / Inscription -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-green-600 transition">Connexion</a>
                        <a href="{{ route('register') }}" class="bg-amber-500 text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-amber-200 hover:bg-slate-900 transition active:scale-95 transform">
                            S'inscrire
                        </a>
                    </div>
                @endauth

                <!-- Menu Mobile (Hamburger) -->
                <button class="lg:hidden w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 hover:text-green-600">
                    <i class="fa fa-bars-staggered"></i>
                </button>
            </div>
        </div>
    </div>
</header>

    <!-- 3. HERO SECTION (VERSION COMPACTE PRO) -->
<section class="bg-white py-4 md:py-8">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Bloc Principal (Sizing Normalisé) -->
        <div class="lg:col-span-9 relative rounded-[1.5rem] overflow-hidden shadow-xl h-[300px] md:h-[420px] group border-4 border-slate-50">
            <!-- ZOOM PHOTO FANCYBOX -->
            <a href="https://i.pinimg.com/1200x/31/12/57/311257ef3eee975c4184db14e9e222e3.jpg" data-fancybox="hero" data-caption="Le Terroir AgroBénin">
                <img src="https://i.pinimg.com/1200x/31/12/57/311257ef3eee975c4184db14e9e222e3.jpg" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-[2s] cursor-zoom-in">
            </a>
            
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent p-6 md:p-12 flex flex-col justify-center text-white pointer-events-none">
                <!-- Badge Discret -->
                <div class="inline-flex items-center space-x-2 mb-4 bg-white/10 backdrop-blur-md w-max px-3 py-1 rounded-full border border-white/20">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-[9px] font-black uppercase tracking-widest italic">Réseau AgroBénin</span>
                </div>
                
                <!-- Titre normalisé (4xl max au lieu de 6xl) -->
                <h2 class="text-3xl md:text-4xl font-black mb-3 uppercase italic leading-none tracking-tighter">
                    Le Champ Béninois<br><span class="text-amber-400">À Votre Porte</span>
                </h2>
                
                <!-- Texte normalisé (sm au lieu de xl) -->
                <p class="text-xs md:text-sm mb-6 max-w-md opacity-90 font-medium italic">
                    Produits frais du terroir, tracés par GDI et livrés directement de la ferme à votre table.
                </p>
                
                <!-- Bouton normalisé -->
                <a href="#boutique" class="bg-white text-slate-900 px-8 py-3 rounded-xl font-black text-[10px] w-max shadow-xl hover:bg-amber-400 hover:text-black transition-all uppercase italic pointer-events-auto tracking-widest">
                    Acheter Maintenant
                </a>
            </div>
        </div>

        <!-- Blocs Latéraux (Sizing Normalisé) -->
        <div class="hidden lg:flex lg:col-span-3 flex-col gap-4">
            <div class="h-1/2 rounded-[1.5rem] overflow-hidden shadow-lg border-2 border-slate-50 group">
                <a href="https://i.pinimg.com/736x/96/7a/ac/967aacb45602018f624e672475c5ae12.jpg" data-fancybox="hero">
                    <img src="https://i.pinimg.com/736x/96/7a/ac/967aacb45602018f624e672475c5ae12.jpg" class="w-full h-full object-cover group-hover:scale-110 transition duration-700 cursor-zoom-in">
                </a>
            </div>
            <div class="h-1/2 rounded-[1.5rem] overflow-hidden shadow-lg border-2 border-slate-100 group">
                <a href="https://i.pinimg.com/736x/3c/0d/e3/3c0de391cc7481d46823ce2c7783e46f.jpg" data-fancybox="hero">
                    <img src="https://i.pinimg.com/736x/3c/0d/e3/3c0de391cc7481d46823ce2c7783e46f.jpg" class="w-full h-full object-cover group-hover:scale-110 transition duration-700 cursor-zoom-in">
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 4. SERVICES BAR (VERSION COMPACTE ÉLITE) -->
<section class="container mx-auto px-6 -mt-8 relative z-10 animate__animated animate__fadeInUp">
    <!-- Réduction de l'ombre et de l'arrondi pour un look plus "logiciel" -->
    <div class="bg-white grid grid-cols-2 lg:grid-cols-4 shadow-xl rounded-2xl overflow-hidden border border-slate-100">
        
        <!-- Bloc 1 -->
        <div class="p-4 md:p-6 flex items-center space-x-4 border-r border-slate-50 hover:bg-slate-50 transition-colors duration-300">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-green-50 flex flex-shrink-0 items-center justify-center text-green-600 shadow-sm">
                <i class="fa fa-truck-fast text-lg md:text-xl"></i>
            </div>
            <div class="leading-none">
                <h4 class="font-black text-[9px] md:text-[10px] uppercase tracking-wider mb-1">Livraison 2H</h4>
                <p class="text-[8px] md:text-[9px] text-slate-400 font-bold italic uppercase">Flux Urbain</p>
            </div>
        </div>

        <!-- Bloc 2 -->
        <div class="p-4 md:p-6 flex items-center space-x-4 border-r border-slate-50 hover:bg-slate-50 transition-colors duration-300">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-green-50 flex flex-shrink-0 items-center justify-center text-green-600 shadow-sm">
                <i class="fa fa-certificate text-lg md:text-xl"></i>
            </div>
            <div class="leading-none">
                <h4 class="font-black text-[9px] md:text-[10px] uppercase tracking-wider mb-1">100% Terroir</h4>
                <p class="text-[8px] md:text-[9px] text-slate-400 font-bold italic uppercase">Bénin Certifié</p>
            </div>
        </div>

        <!-- Bloc 3 -->
        <div class="p-4 md:p-6 flex items-center space-x-4 border-r border-slate-50 hover:bg-slate-50 transition-colors duration-300">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-green-50 flex flex-shrink-0 items-center justify-center text-green-600 shadow-sm">
                <i class="fa fa-shield-check text-lg md:text-xl"></i>
            </div>
            <div class="leading-none">
                <h4 class="font-black text-[9px] md:text-[10px] uppercase tracking-wider mb-1">Sécurisé</h4>
                <p class="text-[8px] md:text-[9px] text-slate-400 font-bold italic uppercase">MoMo / Moov</p>
            </div>
        </div>

        <!-- Bloc 4 -->
        <div class="p-4 md:p-6 flex items-center space-x-4 hover:bg-slate-50 transition-colors duration-300">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-green-50 flex flex-shrink-0 items-center justify-center text-green-600 shadow-sm">
                <i class="fa fa-satellite-dish text-lg md:text-xl animate-pulse"></i>
            </div>
            <div class="leading-none">
                <h4 class="font-black text-[9px] md:text-[10px] uppercase tracking-wider mb-1">Géo-Traçage</h4>
                <p class="text-[8px] md:text-[9px] text-slate-400 font-bold italic uppercase">Signal GDI</p>
            </div>
        </div>

    </div>
</section>
    <!-- 5. SECTION MAP (NORMALISÉE) -->
<section class="container mx-auto px-6 py-12">
    <!-- Titre passé de 3xl à xl/2xl -->
    <h2 class="text-xl md:text-2xl font-black text-slate-800 uppercase italic mb-6 tracking-widest leading-none">
        <i class="fa fa-satellite mr-2 text-green-600 animate-pulse"></i> Radar de provenance GDI
    </h2>
    <!-- La carte garde son ID mais avec une bordure plus fine -->
    <div id="map" class="shadow-lg border-4 border-slate-50 rounded-[1.5rem]"></div>
</section>
<!-- SECTION COMMENT ÇA MARCHE (VERSION ÉLITE ENCADRÉE) -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-6">
        
        <!-- On crée la boîte noire encadrée avec une bordure fine -->
        <div class="bg-slate-900 rounded-[3rem] p-10 md:p-16 border border-slate-800 shadow-2xl relative overflow-hidden group">
            
            <div class="relative z-10">
                <!-- Titre normalisé -->
                <div class="text-center mb-12">
                    <span class="text-green-500 font-black uppercase tracking-[0.5em] text-[9px] italic leading-none">Processus de Traçabilité</span>
                    <h2 class="text-2xl md:text-4xl font-black text-white uppercase italic mt-4 tracking-tighter leading-none">
                        Le Protocole <span class="text-green-500">AgroBénin</span>
                    </h2>
                    <div class="w-16 h-1 bg-green-600 mx-auto mt-6 rounded-full"></div>
                </div>
                
                <!-- Grille des étapes -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <!-- Étape 1 -->
                    <div class="space-y-4 group/item">
                        <div class="w-12 h-12 bg-green-600 rounded-2xl flex items-center justify-center text-xl font-black text-white shadow-lg group-hover/item:rotate-12 transition-transform duration-300">1</div>
                        <h3 class="text-[11px] font-black uppercase tracking-widest text-amber-400">Localisation GDI</h3>
                        <p class="text-gray-400 text-[11px] font-medium leading-relaxed italic opacity-80">
                            Identifiez les parcelles certifiées sur le radar géo-spatial AgroBénin.
                        </p>
                    </div>

                    <!-- Étape 2 -->
                    <div class="space-y-4 group/item">
                        <div class="w-12 h-12 bg-amber-500 rounded-2xl flex items-center justify-center text-xl font-black text-slate-900 shadow-lg group-hover/item:rotate-12 transition-transform duration-300">2</div>
                        <h3 class="text-[11px] font-black uppercase tracking-widest text-amber-400">Paiement Mobile</h3>
                        <p class="text-gray-400 text-[11px] font-medium leading-relaxed italic opacity-80">
                            Réglez vos paniers par MTN MoMo ou Moov Money via notre passerelle sécurisée.
                        </p>
                    </div>

                    <!-- Étape 3 -->
                    <div class="space-y-4 group/item">
                        <div class="w-12 h-12 bg-green-600 rounded-2xl flex items-center justify-center text-xl font-black text-white shadow-lg group-hover/item:rotate-12 transition-transform duration-300">3</div>
                        <h3 class="text-[11px] font-black uppercase tracking-widest text-amber-400">Livraison GDI</h3>
                        <p class="text-gray-400 text-[11px] font-medium leading-relaxed italic opacity-80">
                            Suivez votre tricycle de livraison par signal GPS jusqu'à votre point de réception.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Décoration radar très discrète en arrière-plan -->
            <i class="fa fa-fingerprint absolute -bottom-10 -right-10 text-[18rem] text-white/5 rotate-12 pointer-events-none"></i>
        </div>
    </div>
</section>

   @if($isSearch)
<section class="container mx-auto px-6 py-6 animate__animated animate__fadeIn">
    <!-- Réduction du padding p-10 -> p-6 et de l'arrondi -->
    <div class="bg-green-50 border border-green-100 p-6 rounded-2xl shadow-lg flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <!-- Titre passé de 3xl à xl -->
            <h2 class="text-xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                🔍 {{ $products->count() }} Résultat(s) identifié(s)
            </h2>
            <p class="text-gray-400 font-bold mt-1 uppercase text-[9px] tracking-widest italic">Analyse GDI terminée</p>
        </div>
        <a href="{{ route('home') }}" class="bg-slate-900 text-white px-6 py-2 rounded-xl font-black uppercase text-[10px] tracking-widest hover:bg-green-700 transition">Réinitialiser</a>
    </div>
</section>
@endif

    <!-- 6. NOS RAYONS (RÉPARÉ : AFFICHE TOUTES LES CATÉGORIES) -->
<section id="boutique" class="container mx-auto px-6 py-12 border-t border-slate-100">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-2 border-l-4 border-green-600 pl-6">
        <div>
            <h2 class="text-2xl font-black text-slate-800 uppercase italic tracking-tighter leading-none">Nos Branches Spécialisées</h2>
            <p class="text-slate-400 mt-1 text-xs font-medium italic">Accès direct aux filières d'excellence d'AgroBénin.</p>
        </div>
    </div>

    @php
        // On filtre d'abord pour n'avoir que les parents (Les 9 familles)
        $parentCats = $categories->where('parent_id', null);

        // Mapping des images (Vérifie que tes slugs en BDD sont bien ceux-là)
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

    <!-- LES 3 PREMIERS RAYONS VISIBLES -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($parentCats->slice(0, 3) as $cat)
        <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover-up border border-slate-100 flex flex-col relative transition-all duration-500">
            <div class="relative h-48 overflow-hidden">
                <a href="{{ $rayonImages[$cat->slug] ?? $cat->image }}" data-fancybox="rayons">
                    <img src="{{ $rayonImages[$cat->slug] ?? $cat->image }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700 {{ !Auth::check() ? 'filter blur-[3px] grayscale' : '' }}" alt="{{ $cat->name }}">
                </a>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
                @guest
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="bg-white/20 backdrop-blur-sm p-3 rounded-full border border-white/30 shadow-xl">
                        <i class="fa fa-lock text-white text-lg"></i>
                    </div>
                </div>
                @endguest
            </div>
            <div class="p-6 text-center">
                <h3 class="text-lg font-black text-slate-800 uppercase italic tracking-tighter mb-4 leading-none">{{ $cat->name }}</h3>
                @auth
                    <a href="{{ route('category.show', $cat->slug) }}" class="inline-block bg-green-600 text-white px-8 py-2.5 rounded-xl font-black uppercase text-[9px] tracking-widest hover:bg-black transition shadow-lg">Explorer</a>
                @else
                    <a href="{{ route('login') }}" class="inline-block bg-slate-900 text-white px-8 py-2.5 rounded-xl font-black uppercase text-[9px] tracking-widest hover:bg-green-700 transition">Se connecter</a>
                @endauth
            </div>
        </div>
        @endforeach
    </div>

    <!-- LE BLOC CACHÉ AVEC LA SUITE (4 à 9) -->
    <div id="extra-categories" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">
        @foreach($parentCats->slice(3) as $cat)
        <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover-up border border-slate-100 flex flex-col relative transition-all duration-500">
            <div class="relative h-48 overflow-hidden">
                <a href="{{ $rayonImages[$cat->slug] ?? $cat->image }}" data-fancybox="rayons">
                    <img src="{{ $rayonImages[$cat->slug] ?? $cat->image }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700 {{ !Auth::check() ? 'filter blur-[3px] grayscale' : '' }}" alt="{{ $cat->name }}">
                </a>
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
            </div>
            <div class="p-6 text-center">
                <h3 class="text-lg font-black text-slate-800 uppercase italic mb-4 leading-none">{{ $cat->name }}</h3>
                @auth
                    <a href="{{ route('category.show', $cat->slug) }}" class="inline-block bg-green-600 text-white px-8 py-2.5 rounded-xl font-black uppercase text-[9px] tracking-widest hover:bg-black transition">Explorer</a>
                @else
                    <a href="{{ route('login') }}" class="inline-block bg-slate-900 text-white px-8 py-2.5 rounded-xl font-black uppercase text-[9px] tracking-widest hover:bg-green-700 transition">Se connecter</a>
                @endauth
            </div>
        </div>
        @endforeach
    </div>

    <!-- BOUTON VOIR PLUS -->
    @if($parentCats->count() > 3)
    <div class="text-center mt-12">
        <button onclick="toggleAllCategories()" id="btn-voir-plus" class="border-2 border-slate-200 text-slate-400 px-10 py-3 rounded-full font-black uppercase tracking-widest text-[9px] hover:border-green-600 hover:text-green-600 transition shadow-sm transform active:scale-95">
            Afficher toutes les branches <i class="fa fa-plus ml-2"></i>
        </button>
    </div>
    @endif
</section>

   <!-- IMPACT SECTION (VERSION ÉLITE COMPACTE) -->
<section class="py-12 bg-slate-50 border-y border-slate-100 leading-none">
    <div class="container mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="space-y-1">
            <h4 class="text-3xl font-black agri-text italic leading-none">500+</h4>
            <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest leading-none">Agriculteurs</p>
        </div>
        <div class="space-y-1">
            <h4 class="text-3xl font-black agri-text italic leading-none">12</h4>
            <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest leading-none">Départements</p>
        </div>
        <div class="space-y-1">
            <h4 class="text-3xl font-black agri-text italic leading-none">100%</h4>
            <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest leading-none">Béninois</p>
        </div>
        <div class="space-y-1">
            <h4 class="text-3xl font-black agri-text italic leading-none">2H</h4>
            <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest leading-none">Livraison</p>
        </div>
    </div>
</section>


<!-- SECTION CALENDRIER (VERSION COMPACTE) -->
<section class="py-10 bg-white">
    <div class="container mx-auto px-6">
        <!-- Réduction de l'arrondi et du padding interne -->
        <div class="bg-slate-900 rounded-[2rem] p-8 md:p-12 text-white relative overflow-hidden shadow-xl">
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <!-- Titre passé en text-2xl/3xl (plus pro) -->
                    <h2 class="text-2xl md:text-3xl font-black uppercase italic mb-4 tracking-tighter leading-none">
                        Notre Calendrier <br><span class="text-amber-400 underline decoration-2 underline-offset-4">des Récoltes</span>
                    </h2>
                    <!-- Paragraphe passé en text-sm -->
                    <p class="text-gray-400 font-medium text-sm italic mb-6">
                        Au Bénin, la terre produit toute l'année. Voici les arrivages selon les saisons sur AgroBénin.
                    </p>
                    <!-- Liste avec texte normalisé -->
                    <ul class="space-y-3">
                        <li class="flex items-center space-x-3 text-sm font-bold">
                            <i class="fa fa-check-circle agri-text text-lg"></i> 
                            <span>Avril - Juillet : Maïs frais, Igname Laboco</span>
                        </li>
                        <li class="flex items-center space-x-3 text-sm font-bold">
                            <i class="fa fa-check-circle agri-text text-lg"></i> 
                            <span>Août - Octobre : Soja, Arachides, Noix de Cajou</span>
                        </li>
                        <li class="flex items-center space-x-3 text-sm font-bold">
                            <i class="fa fa-check-circle agri-text text-lg"></i> 
                            <span>Toute l'année : Maraîchage, Ananas, Poissons</span>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Décoration en arrière-plan réduite -->
            <i class="fa fa-seedling absolute -bottom-6 -right-6 text-[10rem] text-white/5 rotate-12"></i>
        </div>
    </div>
</section>

   <!-- ==========================================
     SECTIONS IMMERSIVES (SIZING NORMALISÉ)
     ========================================== -->

<!-- 1. Pêche -->
<section class="py-12 bg-white overflow-hidden">
    <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center gap-10">
        <div class="lg:w-1/2 relative group">
            <div class="absolute -top-6 -left-6 w-48 h-48 bg-blue-500 opacity-5 rounded-full blur-[80px]"></div>
            <a href="https://i.pinimg.com/736x/94/65/1d/94651ddfaec4b48126799dcb069faf01.jpg" data-fancybox="immersion">
                <img src="https://i.pinimg.com/736x/94/65/1d/94651ddfaec4b48126799dcb069faf01.jpg" class="rounded-2xl shadow-xl border-4 border-slate-50 group-hover:scale-105 transition duration-700 hover-up" alt="Pêche Bénin">
            </a>
        </div>
        <div class="lg:w-1/2 space-y-4 text-left">
            <span class="text-blue-600 font-black uppercase tracking-[0.4em] text-[9px] italic">Filière Halieutique</span>
            <h3 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none italic">Nos Ressources <span class="text-blue-600">Halieutiques</span></h3>
            <p class="text-sm text-slate-500 leading-relaxed font-medium italic">De la lagune de Porto-Novo à l'océan Atlantique à Ouidah, suivez les arrivages quotidiens de poissons frais (Tilapia, Silure, Capitaine) tracés en direct par satellite.</p>
        </div>
    </div>
</section>

<!-- 2. Élevage -->
<section class="py-12 bg-slate-50 overflow-hidden border-y border-slate-100">
    <div class="container mx-auto px-6 flex flex-col-reverse lg:flex-row items-center gap-10">
        <div class="lg:w-1/2 space-y-4 text-right lg:text-left">
            <span class="text-amber-600 font-black uppercase tracking-[0.4em] text-[9px] italic">Filière Bétail</span>
            <h3 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none italic">Élevage du Nord <span class="text-amber-600 italic">& Wagasi Bio</span></h3>
            <p class="text-sm text-slate-500 leading-relaxed font-medium italic">Valorisez le bétail du Borgou et de l'Alibori. Nous connectons les éleveurs de bovins et les productrices du célèbre fromage Wagasi aux consommateurs urbains.</p>
        </div>
        <div class="lg:w-1/2 relative group">
            <a href="https://i.pinimg.com/736x/0a/14/c5/0a14c5561e923e1fc63e89bc2d17e6df.jpg" data-fancybox="immersion">
                <img src="https://i.pinimg.com/736x/0a/14/c5/0a14c5561e923e1fc63e89bc2d17e6df.jpg" class="rounded-2xl shadow-xl border-4 border-white group-hover:-rotate-1 transition duration-700 hover-up">
            </a>
        </div>
    </div>
</section>

<!-- 3. Anacarde -->
<section class="py-12 bg-white overflow-hidden text-left">
    <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center gap-10">
        <div class="lg:w-1/2 relative group">
            <a href="https://i.pinimg.com/1200x/7f/8b/22/7f8b2209ba95fe4ae289ed92d193e0ec.jpg" data-fancybox="immersion">
                <img src="https://i.pinimg.com/1200x/7f/8b/22/7f8b2209ba95fe4ae289ed92d193e0ec.jpg" class="rounded-2xl shadow-xl border-4 border-slate-50 hover-up transition duration-700">
            </a>
        </div>
        <div class="lg:w-1/2 space-y-4">
            <span class="text-green-600 font-black uppercase tracking-[0.4em] text-[9px] italic">Filière Cajou</span>
            <h3 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none italic">Anacarde : <span class="agri-text">L'Or du Bénin</span></h3>
            <p class="text-sm text-slate-500 leading-relaxed font-medium italic">Deuxième produit d'exportation du Bénin, la noix de cajou est ici valorisée. Suivez les récoltes des Collines et de l'Atacora en direct des usines locales.</p>
        </div>
    </div>
</section>

<!-- 4. Logistique -->
<section class="py-12 bg-slate-900 text-white rounded-[2.5rem] mx-6 shadow-2xl relative overflow-hidden group text-left">
    <div class="container mx-auto px-10 flex flex-col-reverse lg:flex-row items-center gap-10 relative z-10">
        <div class="lg:w-1/2 space-y-6">
            <span class="text-green-500 font-black uppercase tracking-[0.4em] text-[9px] italic">Infrastructure GDI</span>
            <h3 class="text-2xl md:text-3xl font-black uppercase italic tracking-tighter leading-tight text-white italic">Logistique <span class="text-amber-400">Connectée</span></h3>
            <p class="text-sm text-gray-400 leading-relaxed font-medium italic opacity-80 uppercase tracking-tighter">Notre réseau de tricycles intelligents géolocalise votre position dès la commande pour une livraison directe en moins de 2H.</p>
        </div>
        <div class="lg:w-1/2">
            <a href="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=800" data-fancybox="immersion">
                <img src="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=800" class="rounded-2xl shadow-xl border-4 border-white/10 hover:scale-105 transition duration-1000 max-h-64 mx-auto">
            </a>
        </div>
    </div>
    <i class="fa fa-map-pin absolute -bottom-10 -right-10 text-[20rem] text-white/5 -rotate-12 pointer-events-none"></i>
</section>
   <!-- ==========================================
         SUITE DES SECTIONS (VERSION COMPACTE ÉLITE)
         ========================================== -->

    <!-- Section 5 : Coton -->
    <section class="py-12 bg-white overflow-hidden text-left border-b border-slate-50">
        <div class="container mx-auto px-6 lg:px-24 flex flex-col lg:flex-row items-center gap-10">
            <div class="lg:w-1/2 relative group">
                <a href="https://i.pinimg.com/736x/15/50/0e/15500e43cc31fddfaa348dbb344cd65b.jpg" data-fancybox="immersion" data-caption="Filière Or Blanc Béninois">
                    <img src="https://i.pinimg.com/736x/15/50/0e/15500e43cc31fddfaa348dbb344cd65b.jpg" class="rounded-3xl shadow-xl border-4 border-slate-50 hover-up transition duration-700 img-zoom-pro">
                </a>
            </div>
            <div class="lg:w-1/2 space-y-4 leading-none">
                <span class="text-slate-400 font-black uppercase tracking-[0.4em] text-[9px] italic leading-none">Industrie Textile</span>
                <h3 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic leading-none">L'Or Blanc <br><span class="text-slate-400 italic">National</span></h3>
                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">Le Bénin brille par la qualité de sa fibre. <b>AgroBénin</b> connecte les coopératives rurales aux pôles industriels de Glo-Djigbé (GDIZ).</p>
            </div>
        </div>
    </section>

    <!-- Section 6 : Transformation -->
    <section class="py-12 bg-amber-50 border-y border-amber-100 text-left relative overflow-hidden">
        <div class="container mx-auto px-6 lg:px-24 flex flex-col-reverse lg:flex-row items-center gap-10">
            <div class="lg:w-1/2 space-y-4 text-right lg:text-left leading-none italic">
                <span class="text-amber-600 font-black uppercase tracking-[0.4em] text-[9px] italic leading-none">Valeur Ajoutée</span>
                <h3 class="text-2xl md:text-3xl font-black text-slate-800 uppercase italic leading-none">Savoir-faire <br><span class="text-amber-600 italic">Rural</span></h3>
                <p class="text-sm text-gray-500 font-medium italic leading-relaxed">De la transformation du manioc aux farines locales. Valorisez le travail de nos artisanes rurales à chaque commande.</p>
            </div>
            <div class="lg:w-1/2 leading-none group">
                <a href="https://lanation.bj/storage/assets/2023/06/ywYpxbL743eqiTqJ_La_fili%C3%A8re_manioc_reste_plomb%C3%A9e_par_la_transformation_artisanale_1_(1).jpg" data-fancybox="immersion">
                    <img src="https://lanation.bj/storage/assets/2023/06/ywYpxbL743eqiTqJ_La_fili%C3%A8re_manioc_reste_plomb%C3%A9e_par_la_transformation_artisanale_1_(1).jpg" class="rounded-3xl shadow-xl border-4 border-white transition hover:rotate-1 duration-[2s] img-zoom-pro">
                </a>
            </div>
        </div>
    </section>

    <!-- Section 7 : Agro-écologie -->
    <section class="py-12 bg-white overflow-hidden text-left relative border-b border-slate-50">
        <div class="container mx-auto px-6 lg:px-24 flex flex-col lg:flex-row items-center gap-10">
            <div class="lg:w-1/2 relative group leading-none italic">
                <a href="https://images.unsplash.com/photo-1464226184884-fa280b87c399?q=80&w=1000" data-fancybox="immersion" data-caption="Agriculture Durable">
                    <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?q=80&w=800" class="rounded-3xl shadow-xl border-4 border-slate-50 hover-up transition duration-700 img-zoom-pro" alt="Agriculture durable">
                </a>
            </div>
            <div class="lg:w-1/2 space-y-4 leading-none">
                <span class="text-green-600 font-black uppercase tracking-[0.4em] text-[9px] italic leading-none">Éthique & Nature</span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic leading-none">Écosystème <br><span class="agri-text italic">Sain & Bio</span></h2>
                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">Zéro pesticides chimiques, respect du microbiote des sols. Nos récoltes sont auditées pour votre santé et la terre.</p>
            </div>
        </div>
    </section>

    <!-- Section 8 : Hub Régional -->
    <section class="py-12 bg-slate-900 text-white rounded-3xl mx-6 shadow-2xl overflow-hidden mb-10 text-left leading-none relative">
        <div class="container mx-auto px-10 flex flex-col-reverse lg:flex-row items-center gap-12 relative z-10 leading-none italic">
            <div class="lg:w-1/2 space-y-6 leading-none text-right lg:text-left leading-none italic">
                <span class="text-amber-400 font-black uppercase tracking-[0.4em] text-[9px] italic leading-none">Commerce International</span>
                <h3 class="text-2xl md:text-3xl font-black uppercase italic text-amber-400 leading-none italic"><span class="text-white font-black italic">Bénin :</span> Hub Export</h3>
                <p class="text-base text-gray-400 font-medium italic opacity-80 leading-relaxed uppercase tracking-tighter">Nous facilitons l'exportation des récoltes vers la sous-région via des certificats digitaux <b>AgroBénin</b>.</p>
            </div>
            <div class="lg:w-1/2 text-center relative group leading-none italic">
                <a href="https://i.pinimg.com/736x/2c/7e/6e/2c7e6e0198ab063464b3d0bfc426684b.jpg" data-fancybox="immersion">
                    <img src="https://i.pinimg.com/736x/2c/7e/6e/2c7e6e0198ab063464b3d0bfc426684b.jpg" class="rounded-2xl shadow-xl border-2 border-white/10 max-h-64 mx-auto img-zoom-pro">
                </a>
            </div>
        </div>
        <i class="fa fa-globe-africa absolute -bottom-10 -left-10 text-[25rem] text-white/5 -rotate-12 pointer-events-none"></i>
    </section>

    <!-- Section 9 : Open Data -->
    <section class="py-12 bg-white border-b border-slate-100 text-left relative overflow-hidden">
        <div class="container mx-auto px-6 lg:px-24 flex flex-col lg:flex-row items-center gap-10 relative z-10">
            <div class="lg:w-1/2 leading-none group">
                <a href="https://i.pinimg.com/1200x/95/87/7a/95877a7872e5031c8d18cd814c53c549.jpg" data-fancybox="immersion" data-caption="Business Intelligence">
                    <img src="https://i.pinimg.com/1200x/95/87/7a/95877a7872e5031c8d18cd814c53c549.jpg" class="rounded-3xl shadow-xl border-4 border-slate-50 hover-up transition duration-1000 img-zoom-pro">
                </a>
            </div>
            <div class="lg:w-1/2 space-y-4 leading-none">
                <span class="text-slate-400 font-black uppercase tracking-[0.4em] text-[9px] italic leading-none">Données GDI</span>
                <h3 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic leading-none">Analyse <br><span class="agri-text italic leading-none">Spatiale</span></h3>
                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">Collecter pour mieux prévoir. La donnée géo-référencée au service de la souveraineté alimentaire nationale.</p>
            </div>
        </div>
    </section>

    <!-- Section 10 : Femmes Rurales -->
    <section class="py-12 bg-slate-50 overflow-hidden text-left relative">
        <div class="container mx-auto px-6 flex flex-col-reverse lg:flex-row items-center gap-10 relative z-10 leading-none italic">
            <div class="lg:w-1/2 space-y-6 text-right lg:text-left leading-none italic">
                <span class="text-amber-600 font-black uppercase tracking-[0.5em] text-[9px] italic">Impact Social</span>
                <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic leading-none italic"><span class="text-amber-600 underline leading-none italic decoration-2 underline-offset-4">Force de nos Femmes</span></h2>
                <p class="text-sm text-gray-500 leading-relaxed font-medium italic leading-relaxed text-justify">Nous donnons un accès direct au marché urbain aux transformatrices sans intermédiaires prédateurs.</p>
            </div>
            <div class="lg:w-1/2 leading-none">
                <a href="https://i.pinimg.com/1200x/d7/09/21/d70921ff0dd24ec767666c06a3b4eb87.jpg" data-fancybox="immersion">
                    <img src="https://i.pinimg.com/1200x/d7/09/21/d70921ff0dd24ec767666c06a3b4eb87.jpg" class="rounded-3xl shadow-xl border-4 border-white hover-up transition duration-1000 img-zoom-pro">
                </a>
            </div>
        </div>
    </section>
    @include('partials.footer')

    <!-- Scripts Leaflet & Map Script -->
<!-- Scripts Cartographie & Photos -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

<script>
    // 1. INITIALISATION DE LA CARTE (GDI SENTINEL)
    var map = L.map('map', { 
        zoomControl: true, 
        scrollWheelZoom: false, // Évite de zoomer par erreur en défilant la page
        dragging: !L.Browser.mobile // Désactive le drag sur mobile pour faciliter le scroll
    }).setView([9.3077, 2.3158], 7);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '© AgroBénin Géo'
    }).addTo(map);

    var markerGroup = new L.featureGroup();

    @foreach($products as $product)
        @if($product->latitude && $product->longitude)
            // On prépare l'image pour le popup (Pinterest ou Storage)
            @php
                $img = $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/150?text=Agro';
            @endphp

            var marker = L.marker([{{ $product->latitude }}, {{ $product->longitude }}])
                .bindPopup(`
                    <div class="text-center" style="min-width:160px">
                        <img src="{{ $img }}" class="w-full h-20 object-cover rounded-lg mb-2 border border-slate-100">
                        <b class="text-slate-800 text-[11px] uppercase italic tracking-tighter leading-none block mb-1">{{ $product->name }}</b>
                        <span class="font-black text-green-600 text-sm">{{ number_format($product->price) }} CFA</span><br>
                        <a href="{{ route('products.show', $product->slug) }}" 
                           class="bg-slate-900 text-white px-4 py-1.5 rounded-full text-[9px] inline-block mt-3 font-black uppercase tracking-widest hover:bg-green-600 transition">
                           Commander
                        </a>
                    </div>
                `, { maxWidth: 200 });
            markerGroup.addLayer(marker);
        @endif
    @endforeach

    map.addLayer(markerGroup);
    
    // Auto-ajustement de la vue s'il y a des marqueurs
    if (markerGroup.getLayers().length > 0) { 
        map.fitBounds(markerGroup.getBounds().pad(0.2)); 
    }

    // 2. LOGIQUE DU BOUTON "VOIR PLUS" (VERSION ÉLITE TOGGLE)
    function toggleAllCategories() {
        const extra = document.getElementById('extra-categories');
        const btn = document.getElementById('btn-voir-plus');

        if (extra.classList.contains('hidden')) {
            // ON OUVRE
            extra.classList.remove('hidden');
            extra.classList.add('animate__animated', 'animate__fadeInUp');
            btn.innerHTML = 'Réduire les branches <i class="fa fa-minus ml-2"></i>';
            btn.classList.add('bg-green-600', 'text-white', 'border-green-600');
        } else {
            // ON FERME
            extra.classList.add('hidden');
            btn.innerHTML = 'Afficher toutes les branches <i class="fa fa-plus ml-2"></i>';
            btn.classList.remove('bg-green-600', 'text-white', 'border-green-600');
            // Scroll fluide vers le haut de la section pour ne pas être perdu
            document.getElementById('boutique').scrollIntoView({ behavior: 'smooth' });
        }
    }

    // 3. INITIALISATION FANCYBOX
    Fancybox.bind("[data-fancybox]", {
        Toolbar: { display: { right: ["slideshow", "fullScreen", "download", "close"] } },
        Images: { zoom: true },
        // On ajoute un style plus sombre pour le zoom
        backdrop: 'rgba(0, 0, 0, 0.9)',
    });
</script>
</script>
</body>
</html>