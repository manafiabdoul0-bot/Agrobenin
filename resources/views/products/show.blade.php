<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} | AgroBénin Pro</title>
    
    <!-- FONTS & ICONS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FANCYBOX 5 (Zoom Logiciel Photo) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    
    <!-- LEAFLET CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fff; overflow-x: hidden; }
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        
        /* Map design normalisé */
        #product-map { 
            height: 320px; 
            width: 100%; 
            border-radius: 1.5rem; 
            border: 6px solid #f8fafc; 
            z-index: 1;
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
        }

        .hover-up { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-up:hover { transform: translateY(-5px); }
        
        .glass-nav { background: rgba(255, 255, 255, 0.85); backdrop-blur: 12px; border-bottom: 1px solid #f1f5f9; }
        
        /* Bouton dégradé pro */
        .btn-pay { 
            background: linear-gradient(135deg, #16920c 0%, #0d5a07 100%); 
            transition: all 0.3s ease; 
        }
        .btn-pay:hover { filter: brightness(1.1); transform: scale(1.01); box-shadow: 0 15px 30px -10px rgba(22, 146, 12, 0.4); }
        
        .img-zoom-pro { cursor: zoom-in; }
    </style>
</head>
<body class="text-slate-900 selection:bg-green-100">

    <!-- 1. HEADER ÉPURÉ (NORMALISÉ) -->
    <header class="glass-nav sticky top-0 z-[1000]">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center group">
                <span class="text-2xl font-black agri-text tracking-tighter uppercase italic group-hover:scale-105 transition duration-300">AgroBénin</span>
            </a>
            <a href="/" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 hover:agri-text transition flex items-center">
                <i class="fa fa-chevron-left mr-2"></i> Retour au marché
            </a>
        </div>
    </header>

    <!-- 2. BLOC PRINCIPAL : PRODUIT & ACHAT (SIZING PRO) -->
    <main class="container mx-auto px-4 md:px-6 py-10">
        <div class="bg-white rounded-[2.5rem] shadow-[0_30px_60px_-15px_rgba(0,0,0,0.08)] border border-gray-100 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                <!-- GAUCHE : IMAGE & MINI-CARTE -->
                <div class="p-6 lg:p-10 bg-slate-50 flex flex-col justify-center border-r border-gray-50">
                    <div class="relative group mb-8 text-center">
                        <!-- Badge flottant -->
                        <div class="absolute top-0 right-0 z-20 bg-amber-400 text-black font-black text-[8px] uppercase px-3 py-1.5 rounded-lg shadow-md italic">
                            Récolte Récente
                        </div>
                        
                        <!-- IMAGE PRODUIT ZOOMABLE -->
                        <div class="relative overflow-hidden rounded-[2rem] bg-white shadow-inner p-4">
                            <a href="{{ asset('storage/'.$product->image) }}" data-fancybox="product" data-caption="{{ $product->name }}">
                                <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-[380px] object-contain transform group-hover:scale-105 transition duration-1000 img-zoom-pro" onerror="this.src='https://via.placeholder.com/600x600?text=Produit+AgroBenin'">
                            </a>
                        </div>
                        
                        <div class="inline-block mt-4 bg-white/80 backdrop-blur px-3 py-1.5 rounded-xl shadow-sm border border-white/50">
                            <span class="text-[8px] font-black agri-text uppercase tracking-widest italic flex items-center leading-none">
                                <i class="fa fa-check-circle mr-2 text-sm"></i> 100% GDI Certifié
                            </span>
                        </div>
                    </div>

                    <!-- Preuve Technologique GPS -->
                    <div class="space-y-3">
                        <h3 class="text-[9px] font-black text-gray-800 uppercase italic flex items-center tracking-widest leading-none">
                            <i class="fa fa-satellite-dish agri-text mr-2 text-base animate-pulse"></i>
                            Point d'origine GDI
                        </h3>
                        <div id="product-map"></div>
                    </div>
                </div>

                <!-- DROITE : INFOS & PAIEMENT (NORMALISÉ) -->
                <div class="p-8 lg:p-14 flex flex-col justify-center">
                    <div class="mb-8">
                        <span class="text-[9px] font-black uppercase tracking-[0.4em] text-amber-500 bg-amber-50 px-3 py-1 rounded-md border border-amber-100">{{ $product->category->name }}</span>
                        <h1 class="text-3xl lg:text-4xl font-black text-slate-900 mt-6 leading-tight uppercase italic tracking-tighter leading-none">
                            {{ $product->name }}
                        </h1>
                        <p class="text-xs font-bold text-gray-400 mt-3 uppercase tracking-[0.2em] flex items-center">
                            <i class="fa fa-location-dot agri-text mr-2"></i> {{ $product->city }}, Bénin
                        </p>
                    </div>

                    <!-- Prix Box -->
                    <div class="flex items-center space-x-5 mb-8 pb-8 border-b border-gray-100">
                        <div class="bg-slate-900 text-white px-6 py-3 rounded-xl shadow-lg">
                            <p class="text-3xl font-black tracking-tighter leading-none">
                                {{ number_format($product->price, 0, ',', ' ') }} <small class="text-sm opacity-60 uppercase">CFA</small>
                            </p>
                        </div>
                        <span class="text-gray-400 font-black uppercase text-[9px] italic tracking-widest leading-tight italic">Unité de mesure <br><span class="text-slate-900 font-black text-xs">/ {{ $product->unit }}</span></span>
                    </div>

                    <div class="space-y-8 mb-8 text-left">
                        <div class="border-l-4 border-green-600 pl-6 py-1">
                            <h4 class="text-[8px] font-black text-gray-300 uppercase tracking-[0.3em] mb-2 italic">Portrait de la récolte</h4>
                            <p class="text-base text-gray-600 leading-relaxed font-medium italic">"{{ $product->description }}"</p>
                        </div>

                        <!-- Producteur Profil Compact -->
                        <div class="bg-slate-50 p-5 rounded-[1.5rem] border border-gray-100 flex items-center justify-between group hover:bg-white hover:shadow-md transition duration-500">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 bg-green-700 rounded-xl flex items-center justify-center text-white font-black text-xl shadow-md group-hover:rotate-6 transition duration-300">
                                    {{ substr($product->seller->name, 0, 1) }}
                                </div>
                                <div class="leading-none">
                                    <p class="text-[8px] font-black text-gray-400 uppercase mb-1 leading-none">Agriculteur Certifié</p>
                                    <p class="text-sm font-black text-gray-800 uppercase tracking-tight">{{ $product->seller->name }}</p>
                                </div>
                            </div>
                            <div class="bg-green-100 w-8 h-8 rounded-lg flex items-center justify-center text-green-700 shadow-sm">
                                <i class="fab fa-whatsapp text-lg"></i>
                            </div>
                        </div>
                    </div>

                    <!-- ACHAT DIRECT -->
                    <div class="space-y-5 bg-slate-50/50 p-6 rounded-[2rem] border border-gray-100 shadow-inner">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden h-12 bg-white shadow-sm focus-within:border-green-600 transition w-max">
                                    <span class="px-3 font-black text-gray-300 uppercase text-[8px]">Qté</span>
                                    <input type="number" id="quantity_input" value="1" min="1" max="{{ $product->stock_quantity }}" 
                                           class="w-14 h-full text-center border-none font-black text-lg focus:ring-0 text-gray-800">
                                </div>
                                <div class="h-6 w-px bg-gray-200"></div>
                                <p class="text-[9px] font-black text-gray-500 uppercase italic tracking-widest leading-tight">
                                    Stock Disponible <br> <span class="text-green-700 text-xs font-black">{{ $product->stock_quantity }} {{ $product->unit }}</span>
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('orders.checkout', $product->slug) }}?quantity=1" id="checkout_button" 
                           class="btn-pay w-full text-white py-5 rounded-[1.5rem] font-black uppercase tracking-[0.2em] text-xs shadow-xl flex items-center justify-center group active:scale-95">
                            Payer maintenant <i class="fa fa-chevron-right ml-3 text-[9px] group-hover:translate-x-1 transition duration-300"></i>
                        </a>
                        
                        <div class="flex justify-center items-center space-x-6 opacity-30 grayscale pt-1">
                            <img src="https://www.fedapay.com/assets/img/logo.png" class="h-3">
                            <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-3">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- STORYTELLING : LES 3 SECTIONS NORMALISÉES -->

    <!-- Section 1 : LA TERRE -->
    <section class="py-16 bg-white overflow-hidden border-t border-gray-50 text-left">
        <div class="container mx-auto px-6 lg:px-24 flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2 relative group">
                <div class="absolute -top-10 -left-10 w-48 h-48 bg-green-500 opacity-5 rounded-full blur-[80px]"></div>
                <!-- IMAGE ZOOMABLE -->
                <a href="https://images.unsplash.com/photo-1592982537447-6f2a6a0c3023?q=80&w=1000" data-fancybox="story" data-caption="Origine & Culture">
                    <img src="https://images.unsplash.com/photo-1592982537447-6f2a6a0c3023?q=80&w=1000" class="rounded-[2rem] shadow-xl border-[10px] border-white transition duration-700 relative z-10 img-zoom-pro" alt="Culture">
                </a>
            </div>
            <div class="lg:w-1/2 space-y-6">
                <span class="text-green-600 font-black uppercase tracking-[0.4em] text-[9px] flex items-center italic">
                    <span class="w-8 h-px bg-green-600 mr-3"></span> 1. Culture & Terroir
                </span>
                <h2 class="text-2xl md:text-3xl font-black text-slate-900 uppercase italic leading-none tracking-tighter italic">Récolte <br><span class="agri-text underline decoration-4 decoration-green-50 underline-offset-4 leading-none">Bio-Sourcing</span></h2>
                <p class="text-sm md:text-base text-gray-500 leading-relaxed font-medium italic italic">Ce produit est cultivé selon les traditions béninoises. Nous garantissons une absence totale d'intrants chimiques agressifs pour une alimentation 100% saine.</p>
            </div>
        </div>
    </section>

    <!-- Section 2 : LOGISTIQUE -->
    <section class="py-16 bg-slate-900 text-white overflow-hidden relative text-left">
        <div class="container mx-auto px-6 lg:px-24 flex flex-col-reverse lg:flex-row items-center gap-16 relative z-10">
            <div class="lg:w-1/2 space-y-6 text-left leading-none">
                <span class="text-amber-400 font-black uppercase tracking-[0.4em] text-[9px] flex items-center italic">
                    <span class="w-8 h-px bg-amber-400 mr-3"></span> 2. Logistique GDI
                </span>
                <h2 class="text-2xl md:text-3xl font-black uppercase italic leading-none tracking-tighter text-white leading-none">Flux <br><span class="text-amber-400 italic">Ultra-Connecté</span></h2>
                <p class="text-sm text-gray-400 leading-relaxed font-medium italic opacity-90 italic">Notre algorithme affecte le transporteur le plus proche de la parcelle GPS. Vos produits quittent le champ dès la validation MoMo.</p>
            </div>
            <div class="lg:w-1/2 relative leading-none">
                <a href="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=1000" data-fancybox="story" data-caption="Expédition GDI AgroBénin">
                    <img src="https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=1000" class="rounded-[2.5rem] shadow-2xl border-[12px] border-white/5 transition duration-700 img-zoom-pro max-h-80" alt="Livraison">
                </a>
            </div>
        </div>
        <i class="fa fa-truck-moving absolute -bottom-10 -left-10 text-[20rem] text-white/5 -rotate-12 pointer-events-none italic"></i>
    </section>

    <!-- Section 3 : IMPACT SOCIAL -->
    <section class="py-16 bg-white overflow-hidden border-b border-gray-100 text-left">
        <div class="container mx-auto px-6 lg:px-24 flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2">
                <div class="relative group">
                    <a href="https://i.pinimg.com/1200x/d7/09/21/d70921ff0dd24ec767666c06a3b4eb87.jpg" data-fancybox="story" data-caption="Impact sur l'économie rurale">
                        <img src="https://i.pinimg.com/1200x/d7/09/21/d70921ff0dd24ec767666c06a3b4eb87.jpg" class="rounded-[2.5rem] shadow-xl border-4 border-gray-50 transition duration-700 img-zoom-pro" alt="Social Impact">
                    </a>
                </div>
            </div>
            <div class="lg:w-1/2 space-y-6 leading-none">
                <span class="text-green-600 font-black uppercase tracking-[0.4em] text-[9px] flex items-center italic">
                    <span class="w-8 h-px bg-green-600 mr-3"></span> 3. Impact & Social
                </span>
                <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase italic leading-none tracking-tighter italic leading-none">Économie <br><span class="agri-text">de Proximité</span></h2>
                <p class="text-sm text-gray-500 leading-relaxed font-medium italic italic leading-relaxed">Chaque achat est un soutien direct au développement de la commune de <b>{{ $product->city }}</b>. Nous reversons 90% du prix payé au producteur.</p>
            </div>
        </div>
    </section>

    @include('partials.footer')

    <!-- SCRIPTS MOTEURS (FANCYBOX & MAP) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        // 1. INIT FANCYBOX (ZOOM)
        Fancybox.bind("[data-fancybox]", { Toolbar: { display: { right: ["slideshow", "zoomIn", "zoomOut", "fullScreen", "close"] } } });

        // 2. INIT MAP GPS
        var map = L.map('product-map', { zoomControl: false, scrollWheelZoom: false, doubleClickZoom: false }).setView([{{ $product->latitude }}, {{ $product->longitude }}], 15);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png').addTo(map);
        L.marker([{{ $product->latitude }}, {{ $product->longitude }}]).addTo(map).bindPopup("<b class='agri-text uppercase italic leading-none'>Récolte certifiée</b><br><span class='text-[10px] font-bold text-gray-400'>{{ $product->city }}</span>").openPopup();

        // 3. QTY LOGIC
        const quantityInput = document.getElementById('quantity_input');
        const checkoutButton = document.getElementById('checkout_button');
        const baseRoute = "{{ route('orders.checkout', $product->slug) }}";

        quantityInput.addEventListener('input', function() {
            let qty = Math.max(1, this.value);
            this.value = qty; 
            checkoutButton.href = `${baseRoute}?quantity=${qty}`;
        });
    </script>
</body>
</html>