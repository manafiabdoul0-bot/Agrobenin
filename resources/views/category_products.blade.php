<!DOCTYPE html>
<html lang="fr" x-data="{ openRayons: false, cartCount: {{ count(session('cart', [])) }} }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $category->name }} | Filière d'Excellence AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- EFFET LOGICIEL D'IMAGE (FANCYBOX CSS) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fff; overflow-x: hidden; }
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        
        /* Tailles de cartes normalisées */
        .hover-up { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .hover-up:hover { transform: translateY(-8px); box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.1); }
        
        .glass-header { background: rgba(255, 255, 255, 0.85); backdrop-blur: 20px; border-bottom: 1px solid rgba(0,0,0,0.05); }
        .dropdown-menu { background: rgba(255, 255, 255, 0.98); backdrop-blur: 30px; border-radius: 2rem; border: 1px solid rgba(0,0,0,0.05); }
        
        .product-img-box { 
            position: relative; 
            background-color: #f8fafc; 
            aspect-ratio: 1/1; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden; 
            border-radius: 2rem;
            border: 1px solid #f1f5f9;
            cursor: zoom-in;
        }
        
        .cart-btn-overlay { 
            position: absolute; top: 20px; left: 20px; 
            background-color: #16920c; color: white; 
            width: 42px; height: 42px; border-radius: 50%; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 18px; z-index: 10; 
            box-shadow: 0 10px 15px rgba(22, 146, 12, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .product-card:hover .cart-btn-overlay { background-color: #000; transform: scale(1.1); }

        .section-number { font-size: 10rem; line-height: 1; opacity: 0.03; position: absolute; font-weight: 900; z-index: 0; pointer-events: none; }
        .img-zoom-hover { cursor: zoom-in; }
    </style>
</head>
<body class="text-slate-900 selection:bg-green-100 selection:text-green-900" @cart-updated.window="cartCount = $event.detail.count">

   <!-- ==========================================
         1. HEADER GLOBAL (RECHERCHE + DROPDOWN)
         ========================================== -->
    <header class="glass-header sticky top-0 z-[1100]">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            
            <div class="flex items-center space-x-10">
                <!-- Logo AgroBénin -->
                <a href="/" class="flex items-center group">
                    <span class="text-2xl font-black agri-text tracking-tighter uppercase italic group-hover:scale-105 transition duration-500 leading-none">
                        AgroBénin
                    </span>
                </a>

                <!-- MENU DÉROULANT DES RAYONS (DROPDOWN) -->
                <div class="hidden lg:block relative">
                    <button @click="openRayons = !openRayons" 
                            class="flex items-center space-x-3 px-6 py-2.5 rounded-xl bg-slate-900 text-white font-black text-[9px] uppercase tracking-[0.2em] hover:bg-green-700 transition-all shadow-xl active:scale-95">
                        <i class="fa fa-th-large text-amber-400"></i>
                        <span>Explorer les Branches</span>
                        <i class="fa fa-chevron-down text-[7px] transition-transform duration-500" :class="openRayons ? 'rotate-180' : ''"></i>
                    </button>

                    <!-- CONTENU DU DROPDOWN (PLUS COMPACT) -->
                    <div x-show="openRayons" x-cloak @click.away="openRayons = false"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-6 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         class="absolute left-0 mt-4 w-[550px] dropdown-menu p-6 shadow-[0_30px_60px_-15px_rgba(0,0,0,0.15)] grid grid-cols-2 gap-4 border border-slate-100">
                        
                        <div class="col-span-2 border-b border-slate-50 pb-3 mb-2 text-center">
                            <h3 class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">Filières Nationales du Bénin</h3>
                        </div>

                        @foreach($categories as $navCat)
                        <a href="{{ route('category.show', $navCat->slug) }}" class="flex items-center space-x-4 p-3 rounded-2xl hover:bg-green-50 transition-all group border border-transparent hover:border-green-100 text-left">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-green-600 group-hover:text-white transition shadow-sm font-bold">
                                <i class="fa fa-leaf text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-slate-800 text-[11px] uppercase tracking-tighter">{{ $navCat->name }}</h4>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Actions Header -->
            <div class="flex items-center space-x-6">
                <a href="{{ route('cart.index') }}" class="relative group p-2">
                    <i class="fa fa-shopping-basket text-xl text-slate-700 group-hover:text-green-600 transition"></i>
                    <span x-show="cartCount > 0" x-text="cartCount" class="absolute -top-1 -right-1 bg-red-600 text-white text-[8px] font-black w-4 h-4 rounded-full flex items-center justify-center border-2 border-white shadow-lg animate-bounce" x-cloak></span>
                </a>

                @auth
                    <a href="/dashboard" class="relative group">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=16920c&color=fff" class="w-9 h-9 rounded-xl shadow-lg border-2 border-white transform group-hover:rotate-6 transition">
                    </a>
                @else
                    <a href="/login" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-green-600 transition leading-none">Connexion</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- 2. HERO DE LA BRANCHE (NORMALISÉ) -->
    <section class="relative h-[45vh] flex items-center justify-center overflow-hidden">
        <a href="{{ $category->image }}" data-fancybox="hero" data-caption="{{ $category->name }}" class="absolute inset-0 w-full h-full cursor-zoom-in">
            <img src="{{ $category->image }}" class="w-full h-full object-cover transform scale-105" onerror="this.src='https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?q=80&w=1400'">
        </a>
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/30 to-white pointer-events-none"></div>
        
        <div class="relative z-10 text-center px-6 space-y-6 animate__animated animate__fadeIn">
            <div class="inline-flex items-center space-x-3 bg-white/10 backdrop-blur-md px-5 py-2 rounded-full border border-white/20">
                <i class="fa fa-certificate text-amber-400 text-xs"></i>
                <span class="text-white text-[9px] font-black uppercase tracking-[0.4em]">Filière GDI Certifiée</span>
            </div>
            <!-- Titre réduit de 9xl à 5xl -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white leading-none uppercase italic tracking-tighter drop-shadow-xl">{{ $category->name }}</h1>
            <p class="text-lg md:text-xl text-gray-200 font-medium italic max-w-2xl mx-auto opacity-90 leading-relaxed">{{ $category->description }}</p>
        </div>
    </section>

    <!-- 3. ZONES DE PRODUCTION (NORMALISÉ) -->
    <section class="py-16 bg-white relative overflow-hidden text-left border-b border-slate-50">
        <span class="section-number top-5 left-5 italic" style="font-size: 8rem;">01</span>
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-12 md:gap-20">
                <div class="space-y-6">
                    <div class="w-16 h-1.5 agri-green rounded-full"></div>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-tight italic">Bassin de <br><span class="agri-text">Provenance</span></h2>
                    <p class="text-lg text-gray-500 leading-relaxed italic font-medium">Nous monitorons les parcelles de la branche <b>{{ $category->name }}</b> pour assurer une origine 100% terroir béninois.</p>
                    
                    <!-- Boite noire réduite -->
                    <div class="p-8 rounded-[2rem] bg-slate-900 text-white shadow-2xl relative group overflow-hidden border-4 border-white">
                        <h4 class="font-black text-green-500 uppercase tracking-[0.4em] text-[9px] mb-4 italic">📍 Départements Majeurs :</h4>
                        <p class="text-2xl font-black tracking-tight leading-none uppercase italic text-amber-400">{{ $category->zones }}</p>
                        <i class="fa fa-map-marked-alt absolute -bottom-5 -right-5 text-9xl text-white/5 rotate-12"></i>
                    </div>
                </div>
                <div class="relative group">
                    <a href="https://i.pinimg.com/736x/66/b7/f0/66b7f030e45a15a423b749db1a72b24e.jpg" data-fancybox="story">
                        <img src="https://i.pinimg.com/736x/66/b7/f0/66b7f030e45a15a423b749db1a72b24e.jpg" class="rounded-[2.5rem] shadow-xl border-[10px] border-gray-50 transform group-hover:scale-105 transition duration-700 cursor-zoom-in">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SECTION ÉPICERIE & TRANSFORMATION (NORMALISÉ) -->
    <section class="py-16 bg-slate-50 relative overflow-hidden border-b border-slate-100">
        <div class="container mx-auto px-6 lg:px-20 flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2">
                <div class="p-8 bg-white rounded-[2.5rem] shadow-xl border border-slate-100 text-left">
                    <i class="fa fa-mortar-pestle text-4xl text-green-600 mb-6"></i>
                    <h3 class="text-2xl font-black text-slate-900 uppercase italic mb-4 leading-none">Valeur Ajoutée & Épicerie</h3>
                    <p class="text-sm text-slate-600 italic leading-relaxed">De la transformation du manioc en Gari Sohoui aux huiles d'arachide artisanales, nous soutenons l'agro-industrie béninoise.</p>
                </div>
            </div>
            <div class="lg:w-1/2 space-y-6 text-left">
                <h3 class="text-3xl font-black text-slate-800 uppercase italic tracking-tighter leading-tight italic">Transformation <br><span class="text-green-600 italic">Digitale</span></h3>
                <p class="text-base text-slate-500 font-medium italic opacity-80">Nous offrons une vitrine mondiale aux transformateurs de nos régions pour atteindre les marchés urbains.</p>
                <div class="flex gap-3">
                    <span class="bg-white px-3 py-1.5 rounded-lg text-[9px] font-black uppercase text-slate-400 border italic shadow-sm">Audit GDI</span>
                    <span class="bg-white px-3 py-1.5 rounded-lg text-[9px] font-black uppercase text-slate-400 border italic shadow-sm">Standard Bénin</span>
                </div>
            </div>
        </div>
    </section>



    <!-- 5. SECTION RÉCOLTE À MATURITÉ (NORMALISÉE PRO) -->
    <section class="py-12 bg-white relative overflow-hidden text-left">
        <span class="section-number top-0 left-0 italic" style="font-size: 8rem;">03</span>
        <div class="container mx-auto px-6 lg:px-20 flex flex-col lg:flex-row items-center gap-10 relative z-10">
            <div class="lg:w-1/2 space-y-4">
                <h2 class="text-2xl md:text-3xl font-black uppercase italic text-slate-800 tracking-tighter leading-tight italic">Récolte <br><span class="text-amber-500 italic">À Maturité</span></h2>
                <p class="text-sm text-gray-500 italic font-medium leading-relaxed">Chaque agriculteur s'engage à cueillir le produit au moment exact où ses qualités nutritionnelles sont au sommet. Pas de stockage prolongé.</p>
            </div>
            <div class="lg:w-1/2 group">
                <a href="https://i.pinimg.com/1200x/1c/3b/65/1c3b6521fab2b53fd7db21b6635bf5e8.jpg" data-fancybox="story">
                    <img src="https://i.pinimg.com/1200x/1c/3b/65/1c3b6521fab2b53fd7db21b6635bf5e8.jpg" class="rounded-2xl shadow-lg border-4 border-slate-50 transform group-hover:-rotate-1 transition duration-700 img-zoom-pro">
                </a>
            </div>
        </div>
    </section>

    <!-- 6. STANDARD DE QUALITÉ (NORMALISÉE PRO) -->
    <section class="py-12 bg-slate-50 overflow-hidden text-left border-y border-slate-100">
        <span class="section-number bottom-5 right-5 italic" style="font-size: 8rem;">02</span>
        <div class="container mx-auto px-6 lg:px-20 relative z-10">
            <div class="flex flex-col-reverse lg:flex-row items-center gap-12">
                <div class="lg:w-1/2 relative group">
                    <a href="https://i.pinimg.com/1200x/7f/c6/6e/7fc66ed8ee10e26e9c8077d4b0f30fe8.jpg" data-fancybox="story">
                        <img src="https://i.pinimg.com/1200x/7f/c6/6e/7fc66ed8ee10e26e9c8077d4b0f30fe8.jpg" class="rounded-2xl shadow-lg border-[8px] border-white transform hover:scale-105 transition duration-700 img-zoom-pro">
                    </a>
                </div>
                <div class="lg:w-1/2 space-y-4 text-left leading-none">
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic leading-tight tracking-tighter leading-none">Standard de <br><span class="text-amber-500 italic">Qualité GDI</span></h2>
                    <p class="text-sm text-gray-500 font-medium italic leading-relaxed leading-none">L'hygiène et la pureté sont nos priorités nationales. Chaque lot subit un contrôle phytosanitaire rigoureux.</p>
                    <div class="p-4 bg-white rounded-xl border border-slate-100 flex items-center space-x-4 shadow-sm">
                         <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center text-green-600"><i class="fa fa-microscope text-sm"></i></div>
                         <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest leading-tight">Analyses garanties sans <br>résidus chimiques.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. IMPACT SOCIAL (NORMALISÉE PRO) -->
    <section class="py-12 bg-white relative text-left">
        <div class="container mx-auto px-6 lg:px-20 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <h2 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic leading-tight tracking-tighter italic leading-none">Force de <br><span class="text-green-600 underline decoration-2 underline-offset-4 leading-none">nos Femmes</span></h2>
                <p class="text-sm text-gray-500 font-medium italic italic leading-none">80% des produits sont transformés par des coopératives de femmes rurales au Bénin. Votre achat finance directement leur autonomie.</p>
                <div class="flex items-center space-x-4 pt-2 leading-none">
                    <div class="text-center bg-slate-50 p-4 rounded-xl min-w-[90px] leading-none">
                        <p class="text-xl font-black text-slate-800 leading-none">450+</p>
                        <p class="text-[8px] uppercase font-black text-green-600 mt-1 italic">Groupements</p>
                    </div>
                </div>
            </div>
            <div class="relative group leading-none">
                <a href="https://i.pinimg.com/1200x/d7/09/21/d70921ff0dd24ec767666c06a3b4eb87.jpg" data-fancybox="story">
                    <img src="https://i.pinimg.com/1200x/d7/09/21/d70921ff0dd24ec767666c06a3b4eb87.jpg" class="rounded-2xl shadow-lg border-2 border-slate-50 transform transition duration-1000 group-hover:scale-105 img-zoom-pro">
                </a>
            </div>
        </div>
    </section>

    <!-- 8. GRILLE DES PRODUITS (COMPACTE ÉLITE - INTELLIGENTE) -->
 <section class="py-20 bg-slate-50 border-y border-slate-100 text-center" id="boutique">
    <div class="container mx-auto px-6 lg:px-12 text-center">
        <div class="text-center mb-16">
            <span class="text-green-600 font-black uppercase tracking-[0.4em] text-[9px] mb-2 block italic leading-none">Filières directes du Bénin</span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-900 uppercase italic leading-none tracking-tighter italic text-center">Marché <span class="agri-text">Live</span></h2>
            <div class="w-16 h-1 bg-amber-400 mx-auto mt-4 rounded-full"></div>
        </div>

        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-12">
             @foreach($products as $index => $product)
            
            @php
                // MAP COMPLÈTE DES 9 CATÉGORIES (DIVERSITÉS UNIQUES)
                $productImageMap = [
                    // 1. CÉRÉALES
                    'maïs blanc'    => 'https://i.pinimg.com/736x/12/db/06/12db062bc3d34d4e1f4777a8dcbeba99.jpg',
                    'maïs jaune'    => 'https://i.pinimg.com/736x/85/93/4c/85934caf2671920fe79d66238083941d.jpg',
                    'tiwa rice'     => 'https://i.pinimg.com/1200x/cf/f4/13/cff413f7e4f5deefe1d40ae8888f41e9.jpg',
                    'malanville'    => 'https://i.pinimg.com/736x/58/9f/56/589f56b1a11ebb6f9cdf8e49284aa5dc.jpg',
                    'riz étuvé'     => 'https://i.pinimg.com/736x/01/f7/7e/01f77e8a937a079974f9d9d3063f1190.jpg',
                    'sorgho'        => 'https://i.pinimg.com/736x/ee/4d/25/ee4d257206bc1140d3cefb9fb1041c6d.jpg',
                    'fonio'         => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d8/Fonio_moissonn%C3%A9_et_entass%C3%A9_au_champ_%28Mali%29.jpg/330px-Fonio_moissonn%C3%A9_et_entass%C3%A9_au_champ_%28Mali%29.jpg',

                    // 2. RACINES ET TUBERCULES
                    'igname laboco' => 'https://i.pinimg.com/1200x/9b/be/04/9bbe04e6fb79877638b4a560accce0e5.jpg',
                    'igname poro'   => 'https://i.pinimg.com/1200x/e4/01/47/e40147b5cde8d27ce7fbbdf891fb7eba.jpg',
                    'manioc'        => 'https://i.pinimg.com/736x/fa/60/f0/fa60f0b3913c542e2dd7d8e5eeb12cae.jpg',
                    'patate douce'  => 'https://i.pinimg.com/1200x/c6/f5/ed/c6f5ed1662db8042f93ac77f17ac89cc.jpg',

                    // 3. MARAÎCHAGE
                    'tomate akikon' => 'https://i.pinimg.com/736x/2a/07/64/2a076499972af331ef208c820935b6b2.jpg',
                    'piment Rouge'        => 'https://i.pinimg.com/1200x/ce/5e/20/ce5e20f08cc405624f293d62eef44467.jpg',
                    'gombo'         => 'https://i.pinimg.com/736x/9c/5a/4d/9c5a4d3094bc68e27f64596240441d1a.jpg',
                    'oignon'        => 'https://i.pinimg.com/736x/a7/41/f6/a741f692a95fa9799f0dbeb9a6c452f5.jpg',

                    // 4. LÉGUMINEUSES
                    'soja'          => 'https://i.pinimg.com/736x/9f/4c/1e/9f4c1e819a860df0c712cb0b23f466db.jpg',
                    'Haricot'         => 'https://i.pinimg.com/736x/0c/8d/13/0c8d1321d21099036dd3c7e5c7b68c0b.jpg',
                    'arachide'      => 'https://i.pinimg.com/736x/2d/e4/a8/2de4a8485541e09f862cc777bada61b1.jpg',

                    // 5. FRUITS TROPICAUX
                    'ananas'        => 'https://i.pinimg.com/736x/03/92/7d/03927d6d744b7e94b2326774e142e032.jpg',
                    'mangue'        => 'https://i.pinimg.com/736x/98/76/54/987654321.jpg',
                    'banane'        => 'https://i.pinimg.com/736x/4a/5b/6c/4a5b6c.jpg',

                    // 6. CULTURES DE RENTE
                    'cajou'         => 'https://i.pinimg.com/736x/be/5f/8e/be5f8e678386121473216893006764d7.jpg',
                    'karité'        => 'https://i.pinimg.com/736x/ba/54/32/ba5432.jpg',
                    'coton'         => 'https://i.pinimg.com/736x/c0/70/40/c07040.jpg',

                    // 7. ÉLEVAGE & VIANDES
                    'poulet'        => 'https://i.pinimg.com/736x/51/64/67/516467.jpg',
                    'wagasi'        => 'https://i.pinimg.com/736x/45/32/10/453210.jpg',
                    'viande'        => 'https://i.pinimg.com/736x/b0/ef/10/b0ef10.jpg',

                    // 8. PÊCHE & HALIEUTIQUE
                    'tilapia'       => 'https://i.pinimg.com/736x/54/32/10/543210.jpg',
                    'crevettes'     => 'https://i.pinimg.com/736x/12/34/56/123456.jpg',
                    'crabe'         => 'https://i.pinimg.com/736x/99/88/77/998877.jpg',

                    // 9. ÉPICERIE & TRANSFORMÉS
                    'gari sohoui'   => 'https://i.pinimg.com/736x/32/10/45/321045.jpg',
                    'huile'         => 'https://i.pinimg.com/736x/89/3b/90/893b90.jpg',
                    'miel'          => 'https://i.pinimg.com/736x/76/54/32/765432.jpg',
                ];

                $detectedImage = null;
                $lowName = strtolower($product->name);
                
                foreach ($productImageMap as $key => $url) {
                    if (str_contains($lowName, $key)) { 
                        $detectedImage = $url; 
                        break; 
                    }
                }
                
                // Priorité d'affichage
                if ($detectedImage) {
                    $finalProdImage = $detectedImage;
                } elseif ($product->image) {
                    $finalProdImage = str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image);
                } else {
                    $finalProdImage = $product->category->image ?? 'https://via.placeholder.com/300?text=AgroBenin';
                }
            @endphp

            <div class="product-item {{ $index >= 3 ? 'hidden' : '' }} bg-white p-5 rounded-[1.5rem] shadow-xl border border-slate-50 transition-all duration-500 hover-up flex flex-col group relative">
                <div class="product-img-box relative overflow-hidden" style="border-radius: 1rem; height: 220px; background: #f8fafc;">
                    
                    <div class="cart-btn-overlay cursor-pointer hover:bg-green-600 transition" onclick="addToCart({{ $product->id }}, '{{ $product->name }}')" style="width:38px; height:38px; left:12px; top:12px; font-size:15px; background: #16920c; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; position: absolute; z-index: 30;">
                        <i class="fa fa-shopping-basket"></i>
                    </div>
                    
                    <span class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-md px-3 py-1 rounded-lg text-[8px] font-black uppercase agri-text shadow-sm border border-green-50 z-20 italic">
                         LOT #{{ $product->id }}
                    </span>

                    <a href="{{ $finalProdImage }}" data-fancybox="market" data-caption="{{ $product->name }}">
                        <img src="{{ $finalProdImage }}" class="max-h-[85%] max-w-[85%] object-contain transition duration-700 group-hover:scale-110 cursor-zoom-in mx-auto" onerror="this.src='https://via.placeholder.com/300?text={{ $product->name }}'">
                    </a>
                </div>

                <div class="mt-6 px-1 space-y-4 text-left leading-none">
                    <div>
                        <span class="text-[8px] font-black uppercase tracking-[0.3em] text-amber-500 italic leading-none">{{ $category->name }}</span>
                        <h4 class="text-lg font-black text-slate-900 uppercase truncate tracking-tighter italic mt-1 group-hover:agri-text transition duration-300 leading-none">{{ $product->name }}</h4>
                    </div>
                    
                    <p class="text-slate-900 font-black text-2xl tracking-tighter leading-none italic">
                        {{ number_format($product->price, 0, ',', ' ') }} 
                        <small class="text-[9px] font-bold text-gray-300 uppercase tracking-widest ml-1 leading-none">CFA</small>
                    </p>

                    <div class="pt-4 border-t border-slate-50 flex flex-col gap-4">
                        <p class="text-[9px] text-gray-400 font-black uppercase italic leading-none tracking-widest">
                            <i class="fa fa-map-marker-alt agri-text mr-2 text-sm leading-none"></i> {{ $product->city }}
                        </p>
                        <button type="button" onclick="addToCart({{ $product->id }}, '{{ $product->name }}')" 
                                class="block w-full bg-slate-900 text-white text-center py-4 rounded-xl font-black text-[9px] uppercase tracking-[0.2em] hover:bg-green-700 transition shadow-lg active:scale-95 leading-none">
                            Commander ce panier
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($products->count() > 3)
        <div class="text-center mt-16 leading-none">
            <button id="load-more-btn" onclick="loadMoreProducts()" class="bg-white border-2 border-green-600 text-green-700 px-10 py-4 rounded-full font-black uppercase tracking-[0.2em] text-[10px] hover:bg-green-600 hover:text-white transition shadow-xl active:scale-95 transform leading-none">
                Voir plus de récoltes <i class="fa fa-plus ml-3"></i>
            </button>
        </div>
        @endif
    </div>
</section>
    <!-- 9. LOGISTIQUE (NORMALISÉE PRO) -->
    <section class="py-16 bg-slate-900 text-white overflow-hidden relative rounded-[3rem] mx-6 shadow-2xl my-12 leading-none italic">
        <div class="container mx-auto px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-2 items-center gap-12 relative z-10 leading-none">
            <div class="relative group order-2 lg:order-1 text-center">
                <a href="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=800" data-fancybox="story">
                    <img src="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=800" class="rounded-2xl shadow-xl border-4 border-white/5 transform group-hover:rotate-0 -rotate-2 transition duration-1000 max-w-xs md:max-w-sm mx-auto img-zoom-pro">
                </a>
            </div>
            <div class="space-y-8 order-1 lg:order-2 text-right leading-none italic">
                <h2 class="text-3xl md:text-5xl font-black text-white uppercase italic leading-[0.9] tracking-tighter italic text-right leading-none italic">Logistique <br><span class="text-amber-400">GDI Connectée</span></h2>
                <p class="text-base text-gray-400 font-medium italic opacity-90 leading-relaxed text-right italic leading-none italic">Votre panier est collecté au champ par tricycle dès la validation MoMo. Fraîcheur préservée sous 2H.</p>
                <div class="flex items-center space-x-8 pt-4 justify-end">
                    <div class="text-right leading-none">
                        <p class="text-3xl font-black italic text-green-500 tracking-tighter">GPS</p>
                        <p class="text-[8px] font-black uppercase tracking-widest mt-2 text-gray-500 italic">Signal Satellite</p>
                    </div>
                </div>
            </div>
        </div>
        <i class="fa fa-map-pin absolute -bottom-10 -right-10 text-[20rem] text-white/5 -rotate-12 pointer-events-none opacity-5 leading-none italic"></i>
    </section>

    <!-- MEGA FOOTER & SCRIPTS ICI -->
    <!-- 10. MEGA FOOTER -->
    @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    // INIT FANCYBOX (ZOOM LOGICIEL PHOTO)
    Fancybox.bind("[data-fancybox]", { 
        Toolbar: { display: { right: ["slideshow", "zoomIn", "zoomOut", "fullScreen", "download", "close"] } },
        Images: { zoom: true }
    });

    // ADD TO CART AJAX
    function addToCart(productId, productName) {
        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json', 'Accept': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cart_count } }));
                Swal.fire({ title: 'C\'est dans le panier !', html: '<b class="text-green-600">' + productName + '</b> a été sécurisé.', icon: 'success', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true, background: '#ffffff', iconColor: '#16920c' });
            }
        });
    }

    // LOAD MORE LOGIC
    function loadMoreProducts() {
        const products = document.querySelectorAll('.product-item.hidden');
        for (let i = 0; i < 3; i++) { if (products[i]) products[i].classList.remove('hidden'); }
        if (document.querySelectorAll('.product-item.hidden').length === 0) document.getElementById('load-more-btn').style.display = 'none';
    }
</script>
</body>
</html>