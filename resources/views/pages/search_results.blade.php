<!DOCTYPE html>
<html lang="fr" x-data="{ openRayons: false, cartCount: {{ count(session('cart', [])) }} }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Console de Recherche GDI | AgriBénin Géo Pro</title>
    
    <!-- RESSOURCES HAUTE PERFORMANCE -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfdfe; overflow-x: hidden; }
        
        /* COULEURS SIGNATURE */
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        
        /* -----------------------------------------------------------
           DESIGN DES CARTES "ELITE TRUST" (BORDURES NETTES)
        ----------------------------------------------------------- */
        .card-pro { 
            background: white; 
            border-radius: 2rem; 
            border: 2px solid #f1f5f9; /* Bordure initiale très fine */
            padding: 24px; 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .card-pro:hover { 
            transform: translateY(-10px); 
            border-color: #16920c; /* Bordure s'illumine en vert */
            box-shadow: 0 30px 60px -15px rgba(22, 146, 12, 0.1); 
        }

        /* BOUTON "AJOUTER" STYLE FINTECH */
        .btn-add-cart {
            @apply w-full py-4 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] transition-all duration-300 flex items-center justify-center gap-3;
            background: #0f172a; /* Bleu très foncé presque noir */
            color: white;
            box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.3);
        }
        .btn-add-cart:hover { 
            background: #16920c; 
            transform: scale(1.02);
            box-shadow: 0 15px 25px -5px rgba(22, 146, 12, 0.4);
        }
        .btn-add-cart:active { transform: scale(0.95); }

        /* IMAGE BOX AVEC EFFET LOGICIEL */
        .img-pro-box { 
            position: relative; background-color: #f8fafc; aspect-ratio: 1/1; 
            display: flex; align-items: center; justify-content: center; 
            overflow: hidden; border-radius: 1.5rem; border: 1px solid #f1f5f9;
            cursor: zoom-in;
        }

        .glass-header { background: rgba(255, 255, 255, 0.8); backdrop-blur: 20px; border-bottom: 1px solid #f1f5f9; }
        .lock-overlay { background: rgba(15, 23, 42, 0.7); backdrop-blur: 10px; border-radius: 1.5rem; }
        .section-number { font-size: 10rem; line-height: 1; opacity: 0.03; position: absolute; font-weight: 900; z-index: 0; pointer-events: none; }
        
        /* Animation Pulse pour le Panier */
        @keyframes cart-bounce { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.2); } }
        .cart-anim { animation: cart-bounce 0.5s ease-in-out; }
    </style>
</head>
<body class="text-slate-900 selection:bg-green-100" @cart-updated.window="cartCount = $event.detail.count">

    <!-- ==========================================
         1. HEADER GLOBAL (CONFORMITÉ BÉNIN)
         ========================================== -->
    <header class="glass-header sticky top-0 z-[1100]">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            
            <div class="flex items-center space-x-12">
                <!-- Logo -->
                <a href="/" class="flex items-center group">
                    <span class="text-2xl font-black agri-text tracking-tighter uppercase italic group-hover:scale-105 transition duration-500">
                        AgriBénin<span class="text-slate-900">Géo</span>
                    </span>
                </a>

                <!-- DROPDOWN BRANCHES -->
                <div class="hidden lg:block relative">
                    <button @click="openRayons = !openRayons" 
                            class="flex items-center space-x-3 px-6 py-2.5 rounded-xl bg-slate-900 text-white font-black text-[9px] uppercase tracking-[0.2em] hover:bg-green-700 transition-all shadow-xl">
                        <i class="fa fa-th-large text-amber-400 text-xs"></i>
                        <span>Branches Nationales</span>
                        <i class="fa fa-chevron-down text-[7px] transition-transform duration-500" :class="openRayons ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="openRayons" x-cloak @click.away="openRayons = false"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-6 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         class="absolute left-0 mt-4 w-[600px] bg-white rounded-[2.5rem] p-8 shadow-[0_50px_100px_-20px_rgba(0,0,0,0.25)] z-[1200] grid grid-cols-2 gap-4 border border-slate-100">
                        @foreach($categories as $navCat)
                        <a href="{{ route('category.show', $navCat->slug) }}" class="flex items-center space-x-4 p-4 rounded-2xl hover:bg-green-50 transition-all group border border-transparent hover:border-green-100">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-green-600 group-hover:text-white transition shadow-sm"><i class="fa fa-leaf"></i></div>
                            <h4 class="font-black text-slate-800 text-[10px] uppercase tracking-tighter">{{ $navCat->name }}</h4>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Recherche & Panier -->
            <div class="flex items-center space-x-8">
                <div class="hidden md:flex items-center bg-slate-100 px-6 py-2.5 rounded-2xl border-2 border-transparent focus-within:border-green-600 transition-all w-80 shadow-inner">
                    <i class="fa fa-search text-slate-400 mr-3 text-xs"></i>
                    <form action="{{ route('products.search') }}" method="GET" class="w-full">
                        <input type="text" name="search" value="{{ $search }}" class="bg-transparent border-none focus:ring-0 text-[10px] font-black uppercase w-full tracking-widest text-slate-700 placeholder:text-slate-300" placeholder="Scanner une localité...">
                    </form>
                </div>

                <!-- PANIER ICONE -->
                <a href="{{ route('cart.index') }}" class="relative p-2 group bg-slate-50 rounded-xl border border-slate-100">
                    <i class="fa fa-shopping-basket text-xl text-slate-700 group-hover:text-green-600 transition"></i>
                    <span x-show="cartCount > 0" x-text="cartCount" class="absolute -top-2 -right-2 bg-red-600 text-white text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center border-2 border-white shadow-xl animate-bounce" x-cloak></span>
                </a>

                @auth
                    <a href="/dashboard" class="group">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=16920c&color=fff" class="w-10 h-10 rounded-xl shadow-lg border-2 border-white group-hover:rotate-6 transition duration-300">
                    </a>
                @else
                    <a href="/login" class="bg-amber-500 text-white px-6 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl hover:bg-black transition active:scale-95 leading-none">Accès Membre</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- ==========================================
         2. BANNIÈRE RÉSULTATS (SENTINEL RADAR)
         ========================================== -->
    <section class="bg-slate-900 py-32 text-white text-center relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10 animate__animated animate__fadeIn">
            <div class="inline-flex items-center space-x-4 bg-white/10 backdrop-blur-xl px-6 py-2.5 rounded-full border border-white/20 mb-10 shadow-2xl">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                <span class="text-white text-[9px] font-black uppercase tracking-[0.5em]">Analyse du Terrier Béninois v4.2</span>
            </div>
            <h1 class="text-5xl md:text-8xl font-black uppercase italic tracking-tighter leading-[0.85] mb-8 drop-shadow-2xl">
                @if($search) Résultats : <br><span class="text-green-500 underline decoration-8 decoration-green-600/30">"{{ $search }}"</span> @else Radar <span class="text-green-500 italic">Global</span> @endif
            </h1>
            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-[0.5em] mt-12 italic flex items-center justify-center gap-6">
                <span class="w-12 h-px bg-white/10"></span>
                <span class="text-white text-3xl font-black text-mono">{{ $products->count() }}</span> récolte(s) identifiée(s)
                <span class="w-12 h-px bg-white/10"></span>
            </p>
        </div>
        <i class="fa fa-satellite-dish absolute -bottom-10 -right-10 text-[30rem] text-white/5 rotate-12 pointer-events-none"></i>
    </section>

    <!-- ==========================================
         3. SECTION INFO 1 : LA SÉCURITÉ GDI
         ========================================== -->
    <section class="py-32 bg-white relative overflow-hidden border-b border-slate-50">
        <span class="section-number top-0 left-5 italic">01</span>
        <div class="container mx-auto px-6 lg:px-24 flex flex-col lg:flex-row items-center gap-24 relative z-10">
            <div class="lg:w-1/2 space-y-10 animate__animated animate__fadeInLeft">
                <span class="text-green-600 font-black uppercase tracking-[0.6em] text-[10px] leading-none italic flex items-center"><span class="w-10 h-px bg-green-600 mr-4 leading-none"></span> Sécurité Sentinel</span>
                <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase italic leading-none tracking-tighter italic">L'Intelligence <br><span class="agri-text">de la Provenance</span></h2>
                <p class="text-xl text-gray-500 leading-relaxed font-medium italic text-justify opacity-80">
                    AgriBénin Géo utilise l'infrastructure de données géographiques (GDI) pour certifier chaque sac de maïs, chaque panier de tomates. Derrière chaque résultat, il y a une parcelle physique auditée au Bénin.
                </p>
                <div class="grid grid-cols-2 gap-8 pt-6">
                    <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 flex items-center space-x-5 group hover:bg-white hover:shadow-xl transition duration-500">
                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-green-600 shadow-sm border border-green-50"><i class="fa fa-fingerprint text-xl"></i></div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-slate-400">Authenticité <br>Garantie</p>
                    </div>
                    <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 flex items-center space-x-5 group hover:bg-white hover:shadow-xl transition duration-500">
                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-amber-500 shadow-sm border border-amber-50"><i class="fa fa-map-location-dot text-xl"></i></div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-slate-400">Point GPS <br>Vérifié</p>
                    </div>
                </div>
            </div>
            <div class="lg:w-1/2">
                <!-- IMAGE ZOOMABLE -->
                <a href="https://images.unsplash.com/photo-1590779033100-9f60705a2f3b?q=80&w=1200" data-fancybox="info-radar" data-caption="Audit des parcelles géo-localisées au Bénin">
                    <img src="https://images.unsplash.com/photo-1590779033100-9f60705a2f3b?q=80&w=800" class="rounded-[4rem] shadow-2xl border-[15px] border-slate-50 transition duration-1000 group-hover:scale-105 img-zoom">
                </a>
            </div>
        </div>
    </section>

    <!-- ==========================================
         4. GRILLE DES RÉSULTATS (BORDURES NETTES)
         ========================================== -->
    <main class="container mx-auto px-6 lg:px-16 py-32 bg-slate-50 border-y border-slate-100 shadow-inner">
        <div class="text-center mb-32">
            <h2 class="text-4xl md:text-7xl font-black text-slate-900 uppercase italic tracking-tighter italic text-center leading-none">Récoltes <span class="agri-text">Scannées</span></h2>
            <div class="h-1.5 w-24 bg-amber-400 mx-auto mt-10 rounded-full shadow-lg"></div>
            <p class="text-gray-400 font-bold uppercase text-[9px] tracking-[0.5em] mt-10 italic">Exploration dynamique de la base de données nationale</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-12">
            @forelse($products as $product)
            <div class="card-pro animate__animated animate__fadeInUp">
                
                <!-- Bloc Image avec Zoom -->
                <div class="img-pro-box shadow-sm group/img">
                    @auth
                        <a href="{{ asset('storage/'.$product->image) }}" data-fancybox="market-gallery" data-caption="{{ $product->name }} | Stock GDI : {{ $product->stock_quantity }} {{ $product->unit }}">
                            <img src="{{ asset('storage/'.$product->image) }}" class="max-h-[85%] max-w-[85%] object-contain mix-blend-multiply transition duration-1000 group-hover/img:scale-110" onerror="this.src='https://via.placeholder.com/400x400?text=AgroBenin'">
                        </a>
                        <!-- Badge flottant Stock -->
                        <span class="absolute top-4 right-4 bg-white/95 backdrop-blur px-3 py-1 rounded-lg text-[8px] font-black uppercase agri-text border border-green-50 shadow-sm z-20">Stock : {{ $product->stock_quantity }}</span>
                    @else
                        <!-- VISITEURS : LOCK -->
                        <div class="absolute inset-0 lock-overlay z-10 flex flex-col items-center justify-center p-8 text-center animate__animated animate__fadeIn">
                            <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-4 backdrop-blur-xl border border-white/20 shadow-2xl text-white text-xl animate-pulse"><i class="fa fa-lock"></i></div>
                            <p class="text-white text-[9px] font-black uppercase tracking-widest leading-relaxed">Protocole de sécurité : <br>Inscrivez-vous pour débloquer</p>
                        </div>
                        <img src="{{ asset('storage/'.$product->image) }}" class="max-h-[85%] max-w-[85%] object-contain filter blur-2xl grayscale">
                    @endauth
                </div>

                <div class="mt-8 px-1 space-y-6 flex-grow flex flex-col">
                    <div class="space-y-2">
                        <span class="text-[8px] font-black uppercase text-amber-500 tracking-[0.3em] italic leading-none">{{ $product->category->name }}</span>
                        <h4 class="text-lg font-black text-slate-800 uppercase italic truncate tracking-tighter leading-none group-hover:text-green-600 transition">{{ $product->name }}</h4>
                    </div>

                    @auth
                        <div class="flex items-end justify-between border-b border-slate-50 pb-4">
                            <p class="text-3xl font-black text-slate-900 tracking-tighter leading-none italic">
                                {{ number_format($product->price) }} <small class="text-[10px] font-bold text-slate-400 tracking-normal uppercase ml-1">CFA</small>
                            </p>
                            <span class="text-[8px] font-black text-slate-300 uppercase tracking-widest leading-none">/ {{ $product->unit }}</span>
                        </div>
                        
                        <div class="space-y-5 mt-auto">
                            <div class="flex items-center text-slate-400 text-[10px] font-black uppercase italic tracking-widest leading-none">
                                <i class="fa fa-location-dot agri-text mr-3 text-sm"></i> {{ $product->city }}
                            </div>
                            
                            <!-- BOUTON AJOUTER AU PANIER DESIGN ELITE -->
                            <button type="button" 
                                    onclick="addToCart({{ $product->id }}, '{{ $product->name }}')" 
                                    class="btn-add-cart group/btn">
                                <i class="fa fa-cart-plus group-hover/btn:rotate-12 transition"></i>
                                <span>Ajouter au panier</span>
                            </button>
                        </div>
                    @else
                        <!-- PRIX MASQUÉ POUR VISITEURS -->
                        <p class="text-slate-200 font-black text-3xl blur-[6px] select-none italic leading-none mt-4 tracking-tighter">XXXXX CFA</p>
                        <div class="pt-6 border-t border-slate-50 mt-auto">
                            <a href="/login" class="block w-full bg-amber-500 text-white text-center py-4 rounded-xl font-black text-[10px] uppercase tracking-[0.3em] hover:bg-black transition shadow-xl shadow-amber-100">
                                Débloquer le radar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
            @empty
                <!-- VIDE -->
                <div class="col-span-full py-40 text-center flex flex-col items-center animate__animated animate__fadeIn">
                    <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mb-8 text-slate-300 shadow-inner">
                        <i class="fa fa-magnifying-glass-location text-5xl"></i>
                    </div>
                    <h3 class="text-3xl font-black text-slate-300 uppercase italic tracking-tighter leading-none">Aucun signal GPS trouvé</h3>
                    <p class="text-slate-400 mt-6 font-medium italic max-w-sm mx-auto leading-relaxed">Votre recherche pour <b>"{{ $search }}"</b> ne renvoie aucun lot disponible au Bénin. Vérifiez l'orthographe ou le filtre par département.</p>
                    <a href="/" class="mt-10 bg-green-600 text-white px-12 py-5 rounded-2xl font-black uppercase text-xs tracking-widest shadow-2xl hover:bg-black transition active:scale-95 transform leading-none">Réinitialiser le scanner</a>
                </div>
            @endforelse
        </div>
    </main>

    <!-- ==========================================
         5. SECTION INFO 2 : LOGISTIQUE GDI (STORYTELLING)
         ========================================== -->
    <section class="py-32 bg-white overflow-hidden relative border-b">
        <span class="section-number bottom-5 right-5 italic">02</span>
        <div class="container mx-auto px-6 lg:px-24 flex flex-col lg:flex-row-reverse items-center gap-24 relative z-10 text-right lg:text-left">
            <div class="lg:w-1/2 space-y-10">
                <span class="text-amber-500 font-black uppercase tracking-[0.5em] text-[10px] leading-none italic flex items-center justify-end lg:justify-start">
                    <span class="w-10 h-px bg-amber-400 mr-4 leading-none hidden lg:block"></span> Logistique 4.0
                </span>
                <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase italic leading-none tracking-tighter italic leading-tight">Vitesse <br><span class="agri-text underline decoration-8 decoration-green-50 underline-offset-8 leading-relaxed">Satellite</span></h2>
                <p class="text-xl text-gray-500 leading-relaxed font-medium italic text-justify opacity-80 leading-loose">
                    Notre plateforme ne se contente pas d'afficher des produits. Elle orchestre un réseau de transporteurs géo-localisés. Dès la validation de votre paiement MoMo, un tricycle cargo est affecté à la position GPS de l'agriculteur pour une livraison en moins de 2 heures.
                </p>
                <div class="flex items-center space-x-12 justify-end lg:justify-start pt-6">
                    <div class="text-center">
                        <p class="text-4xl font-black italic text-slate-900 tracking-tighter leading-none">2H</p>
                        <p class="text-[9px] font-black uppercase tracking-widest mt-3 text-slate-400 italic">Délai Urbain</p>
                    </div>
                    <div class="w-px h-16 bg-slate-100"></div>
                    <div class="text-center">
                        <p class="text-4xl font-black italic text-amber-500 tracking-tighter italic leading-none">99%</p>
                        <p class="text-[9px] font-black uppercase tracking-widest mt-3 text-slate-400 italic">Précision GDI</p>
                    </div>
                </div>
            </div>
            <div class="lg:w-1/2">
                <!-- IMAGE LOGISTIQUE ZOOMABLE -->
                <a href="https://images.unsplash.com/photo-1558494949-ef010cbdcc51?q=80&w=1200" data-fancybox="tech-gdi" data-caption="Infrastructure Géo-Distribuée">
                    <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc51?q=80&w=800" class="rounded-[4rem] shadow-2xl border-[20px] border-slate-50 transform -rotate-1 hover:rotate-0 transition duration-1000 cursor-zoom-in img-zoom">
                </a>
            </div>
        </div>
    </section>

    <!-- ==========================================
         6. MEGA FOOTER (INCLUSION)
         ========================================== -->
    @include('partials.footer')

    <!-- SCRIPTS FANCYBOX & NOTIFICATIONS AJAX -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation de la Lightbox Professionnelle
            Fancybox.bind("[data-fancybox]", {
                Toolbar: { display: { right: ["slideshow", "fullScreen", "download", "close"] } },
                Images: { zoom: true }
            });
        });
        
        /**
         * FONCTION AJOUT AU PANIER (AJAX + FEEDBACK ÉLITE)
         * Communique avec le layout global pour la notification et le compteur
         */
        function addToCart(productId, productName) {
            // Effet visuel de clic sur le bouton (optionnel)
            const btn = event.currentTarget;
            btn.classList.add('brightness-150');
            setTimeout(() => btn.classList.remove('brightness-150'), 200);

            fetch(`/cart/add/${productId}`, {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    // 1. Déclenchement de l'événement AlpineJS pour le Header
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cart_count } }));
                    
                    // 2. Notification SweetAlert2 Élite
                    Swal.fire({
                        title: 'Récolte Sécurisée !',
                        html: 'Le panier de <b class="agri-text">' + productName + '</b> a été synchronisé.',
                        icon: 'success',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3500,
                        timerProgressBar: true,
                        background: '#ffffff',
                        customClass: { popup: 'rounded-2xl shadow-2xl border-2 border-green-50 animate__animated animate__fadeInRight' }
                    });
                }
            })
            .catch(err => {
                Swal.fire({ title: 'Erreur GDI', text: 'Impossible de joindre le serveur. Vérifiez votre connexion.', icon: 'error', confirmButtonColor: '#0f172a' });
            });
        }
    </script>
</body>
</html>