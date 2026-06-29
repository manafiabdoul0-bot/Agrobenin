<!DOCTYPE html>
<html lang="fr" x-data="{ mobileMenu: false, openRayons: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portail B2B & Gros | AgriBénin Géo Pro</title>
    
    <!-- FONTS & LIBS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- FANCYBOX CSS (ZOOM PHOTO) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fff; overflow-x: hidden; }
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        .hover-pro:hover { transform: translateY(-10px); box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.1); }
        .glass-header { background: rgba(255, 255, 255, 0.85); backdrop-blur: 20px; border-bottom: 1px solid rgba(0,0,0,0.05); }
        .img-zoom { cursor: zoom-in; }
        .b2b-dark { background-color: #0f172a; }
        
        .btn {
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: inline-flex;
            align-items: center;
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
    </style>
</head>
<body class="text-slate-900 selection:bg-green-100">

    <!-- ==========================================
         1. HEADER B2B ÉLITE
         ========================================== -->
    <header class="glass-header sticky top-0 z-[1100]">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-10">
                <a href="{{ route('home') }}" class="flex items-center group">
                    <span class="text-2xl font-black agri-text tracking-tighter uppercase italic group-hover:scale-105 transition duration-500">
                        AgriBénin<span class="text-slate-900">Géo</span>
                    </span>
                </a>
                <span class="bg-amber-400 text-black text-[9px] font-black px-3 py-1.5 rounded-lg uppercase tracking-widest hidden md:block leading-none">
                    Solutions B2B & Export
                </span>
            </div>

            <div class="flex items-center space-x-8">
                <nav class="hidden lg:flex items-center space-x-8 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <a href="{{ route('home') }}" class="hover:text-green-600 transition">Marché Détails</a>
                    <a href="#process" class="hover:text-green-600 transition">Processus</a>
                    <a href="#stocks" class="hover:text-green-600 transition">Stocks Live</a>
                </nav>
                <a href="https://wa.me/22996550455" target="_blank" class="bg-green-600 text-white px-6 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-green-100 hover:bg-black transition">
                    Demander Devis
                </a>
            </div>
        </div>
    </header>

    <!-- ==========================================
         2. HERO B2B (TAILLE NORMALISÉE)
         ========================================== -->
    <section class="relative h-[65vh] flex items-center bg-slate-900 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=1400" class="absolute inset-0 w-full h-full object-cover opacity-30 transform scale-105">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/50 to-transparent"></div>
        
        <div class="container mx-auto px-6 lg:px-20 relative z-10 space-y-8 animate__animated animate__fadeIn">
            <div class="inline-flex items-center space-x-3 bg-white/10 backdrop-blur-md px-5 py-2 rounded-full border border-white/20">
                <i class="fa fa-industry text-amber-400 text-xs"></i>
                <span class="text-white text-[9px] font-black uppercase tracking-[0.4em]">Portail Grossistes & Industriels</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-none uppercase tracking-tighter leading-tight drop-shadow-2xl">
                Approvisionnez <br><span class="text-green-500">en Volume</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 font-medium max-w-3xl leading-relaxed opacity-90 border-l-4 border-amber-400 pl-8">
                Accès direct aux coopératives béninoises. Traçabilité GPS certifiée, certificats phytosanitaires et logistique lourde pour l'agro-industrie.
            </p>
            <div class="pt-8 flex flex-wrap gap-4">
                <a href="#stocks" class="bg-white text-slate-900 px-10 py-4 rounded-2xl font-black uppercase text-[10px] tracking-widest shadow-2xl hover:bg-green-600 hover:text-white transition">Consulter les Stocks</a>
                <div class="flex items-center space-x-3 text-white/50 px-6 border-l border-white/10">
                    <i class="fa fa-shield-check text-2xl text-green-500"></i>
                    <p class="text-[8px] font-black uppercase tracking-widest leading-tight">Transactions <br>Sécurisées MoMo</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         3. LOGISTIQUE LOURDE (STORYTELLING)
         ========================================== -->
    <section id="process" class="py-32 bg-white relative overflow-hidden">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-24">
                <div class="relative group">
                    <div class="absolute -top-10 -left-10 w-64 h-64 bg-green-500 opacity-5 rounded-full blur-3xl"></div>
                    <!-- IMAGE ZOOMABLE -->
                    <a href="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?q=80&w=1200" data-fancybox="b2b" data-caption="Logistique Volume - AgriBénin">
                        <img src="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?q=80&w=800" class="rounded-[3rem] shadow-2xl border-[15px] border-gray-50 transform group-hover:scale-105 transition duration-700 relative z-10 img-zoom" alt="Gros volume">
                    </a>
                    <div class="absolute -bottom-6 -right-6 bg-slate-900 text-white p-8 rounded-[2.5rem] shadow-2xl z-20 hidden md:block border-4 border-white">
                        <p class="text-3xl font-black text-amber-400 leading-none">30T</p>
                        <p class="text-[8px] font-black uppercase tracking-widest mt-2">Capacité Camion</p>
                    </div>
                </div>
                <div class="space-y-10">
                    <div class="w-16 h-1.5 agri-green rounded-full"></div>
                    <h2 class="text-4xl md:text-5xl font-black text-slate-900 uppercase leading-tight tracking-tighter">Logistique <br><span class="agri-text">B2B Connectée</span></h2>
                    <p class="text-lg text-gray-500 leading-relaxed font-medium">Nous gérons une flotte de camions équipés de traceurs GPS pour acheminer vos commandes de gros depuis Banikoara, Malanville ou Savè jusqu'à votre usine ou au Port de Cotonou.</p>
                    <ul class="space-y-6">
                        <li class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-green-600 flex-shrink-0 shadow-sm border border-green-100"><i class="fa fa-truck-fast"></i></div>
                            <div>
                                <h4 class="font-black text-xs uppercase tracking-tight leading-none mb-1">Suivi Satellite Direct</h4>
                                <p class="text-xs text-gray-400 font-medium">Contrôlez la position de vos tonnes de marchandises en temps réel via votre console.</p>
                            </div>
                        </li>
                        <li class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-green-600 flex-shrink-0 shadow-sm border border-green-100"><i class="fa fa-file-contract"></i></div>
                            <div>
                                <h4 class="font-black text-xs uppercase tracking-tight leading-none mb-1">Conformité Export</h4>
                                <p class="text-xs text-gray-400 font-medium">Certificats phytosanitaires et documents d'origine générés automatiquement par le système GDI.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         4. GRILLE DES STOCKS DE GROS (TAILLE NORMALE)
         ========================================== -->
    <section class="py-32 bg-slate-50 border-y border-slate-100" id="stocks">
        <div class="container mx-auto px-6 lg:px-20 text-center">
            <div class="mb-24">
                <span class="text-green-600 font-black uppercase tracking-[0.6em] text-[10px] mb-4 block">Monitoring National des Coopératives</span>
                <h2 class="text-5xl md:text-7xl font-black text-slate-900 uppercase leading-none tracking-tighter text-center">Offres <span class="agri-text">Industrielles</span></h2>
                <div class="w-24 h-2 bg-amber-400 mx-auto mt-8 rounded-full shadow-lg"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
                @foreach($wholesaleProducts as $product)
                <div class="group bg-white p-8 rounded-[3rem] shadow-xl border border-white hover-pro flex flex-col text-left transition-all duration-500">
                    <div class="relative h-60 bg-slate-50 rounded-[2rem] overflow-hidden p-8 mb-8 shadow-inner flex items-center justify-center">
                        <!-- IMAGE PRODUIT ZOOMABLE -->
                        <a href="{{ asset('storage/'.$product->image) }}" data-fancybox="stocks" data-caption="{{ $product->name }} | Gros Volume">
                            <img src="{{ asset('storage/'.$product->image) }}" class="max-h-full max-w-full object-contain mix-blend-multiply transition duration-1000 group-hover:scale-110 img-zoom" onerror="this.src='https://via.placeholder.com/400x400?text={{ urlencode($product->name) }}'">
                        </a>
                        <span class="absolute top-5 left-5 bg-slate-900 text-white text-[8px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">Gros Volume</span>
                    </div>
                    
                    <div class="space-y-5 px-2">
                        <h4 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">{{ $product->name }}</h4>
                        <p class="text-[10px] font-bold text-green-600 uppercase tracking-widest flex items-center leading-none">
                            <i class="fa fa-map-marker-alt mr-2 animate-bounce"></i> Commune : {{ $product->city }}
                        </p>
                        
                        <div class="pt-6 border-t border-slate-50 flex justify-between items-end gap-4">
                            <div class="leading-none">
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-2">Disponible</p>
                                <p class="text-2xl font-black text-slate-900 tracking-tighter leading-none">{{ $product->stock_quantity }} <small class="text-[10px] uppercase font-bold text-gray-400">Tonnes</small></p>
                            </div>
                            <div class="text-right leading-none border-l pl-4 border-slate-100">
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-2">Unité HT</p>
                                <p class="text-2xl font-black agri-text tracking-tighter leading-none">{{ number_format($product->price) }} <small class="text-[9px] text-gray-400">CFA</small></p>
                            </div>
                        </div>

                        <a href="https://wa.me/22996550455?text=Je souhaite négocier un volume de {{ $product->stock_quantity }} tonnes de {{ $product->name }}" target="_blank" class="block w-full bg-slate-900 text-white text-center py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-green-700 transition shadow-2xl active:scale-95 mt-6">
                            Négocier Volume <i class="fab fa-whatsapp ml-2"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ==========================================
         5. ACCOMPAGNEMENT EXPORT (DÉTAILLÉ)
         ========================================== -->
    <section class="py-32 bg-white overflow-hidden relative border-b">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="flex flex-col-reverse lg:flex-row items-center gap-24">
                <div class="lg:w-1/2 space-y-10">
                    <div class="w-16 h-1.5 bg-amber-400 rounded-full"></div>
                    <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase leading-tight tracking-tighter leading-tight">Accompagnement <br><span class="text-amber-500 underline decoration-green-100 decoration-8 underline-offset-8">à l'Export</span></h2>
                    <p class="text-xl text-gray-500 leading-relaxed font-medium">AgriBénin Géo facilite l'exportation des produits tropicaux (Ananas Allada, Noix de cajou, Beurre de Karité) vers la sous-région et l'Europe. Nous fournissons les rapports de traçabilité requis par les normes internationales.</p>
                    <div class="flex items-center space-x-8 pt-4 grayscale opacity-50 contrast-125">
                        <img src="https://www.fedapay.com/assets/img/logo.png" class="h-6">
                        <div class="w-px h-10 bg-slate-200"></div>
                        <p class="text-[9px] font-black uppercase text-gray-400 leading-tight">Certificats Digitaux <br>MoMo/Banque</p>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <!-- IMAGE EXPORT ZOOMABLE -->
                    <a href="https://images.unsplash.com/photo-1512149177596-f817c7ef5d4c?q=80&w=1200" data-fancybox="b2b" data-caption="Filière Export - Hub Bénin">
                        <img src="https://images.unsplash.com/photo-1512149177596-f817c7ef5d4c?q=80&w=800" class="rounded-[4rem] shadow-2xl border-[15px] border-slate-50 hover-pro transition duration-1000 transform hover:-rotate-1 img-zoom">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         6. FOOTER
         ========================================== -->
    @include('public.partials.footer')

    <!-- SCRIPTS FANCYBOX -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Fancybox.bind("[data-fancybox]", {
                Toolbar: { display: { right: ["zoomIn", "zoomOut", "fullScreen", "close"] } }
            });
        });
    </script>
</body>
</html>