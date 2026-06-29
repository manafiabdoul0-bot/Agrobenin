<!DOCTYPE html>
<html lang="fr" x-data="{ activeTab: 'gps' }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Confidentialité & GDI | AgriBénin Géo Pro</title>
    
    <!-- FONTS & LIBS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fdfdfd; scroll-behavior: smooth; }
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        
        .glass-header { background: rgba(255, 255, 255, 0.8); backdrop-blur: 15px; border-bottom: 1px solid #f1f5f9; }
        
        .privacy-card { 
            background: white; border-radius: 2.5rem; border: 1px solid #f1f5f9; 
            padding: 45px; transition: all 0.3s ease;
        }
        .privacy-card:hover { border-color: #16920c; box-shadow: 0 20px 40px rgba(0,0,0,0.03); }

        .sidebar-link {
            display: flex; align-items: center; padding: 14px 20px; border-radius: 12px;
            font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em;
            color: #64748b; transition: all 0.3s; margin-bottom: 8px; cursor: pointer;
        }
        .sidebar-link.active { background: #f0fdf4; color: #16920c; border-left: 4px solid #16920c; }

        .img-zoom { cursor: zoom-in; transition: transform 0.5s; }
        .img-zoom:hover { transform: scale(1.02); }

        .encryption-box { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: white; }
        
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
<body class="text-slate-900 selection:bg-green-100 selection:text-green-900">

    <!-- ==========================================
         1. HEADER ÉPURÉ
         ========================================== -->
    <header class="glass-header sticky top-0 z-[1100] py-5 px-10 flex justify-between items-center">
        <a href="{{ route('home') }}" class="flex items-center group">
            <span class="text-3xl font-black agri-text tracking-tighter uppercase italic group-hover:scale-105 transition duration-500">
                Agro<span class="text-slate-900 font-black">Bénin</span>
            </span>
        </a>
        <div class="flex items-center space-x-6">
            <div class="hidden md:flex items-center text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] border-r pr-6 border-slate-200">
                <i class="fa fa-lock-shield mr-2 text-green-600"></i> Protocole Privacy v4.0
            </div>
            <a href="{{ route('home') }}" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl hover:bg-green-700 transition active:scale-95">Retour au Marché</a>
        </div>
    </header>

    <!-- ==========================================
         2. HERO SECTION (NORMALISÉE)
         ========================================== -->
    <section class="bg-slate-50 py-24 border-b border-slate-100 relative overflow-hidden">
        <div class="container mx-auto px-6 text-center relative z-10 animate__animated animate__fadeIn">
            <span class="bg-green-100 text-green-700 px-5 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.4em] mb-6 inline-block">Éthique Numérique</span>
            <h1 class="text-5xl md:text-7xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">Protection des <br><span class="agri-text underline decoration-8 decoration-green-100 italic">Données Géo</span></h1>
            <p class="text-gray-400 font-bold uppercase text-[10px] tracking-[0.5em] mt-10 italic">Engagement AgriBénin envers les producteurs et acheteurs</p>
        </div>
        <i class="fa fa-fingerprint absolute -bottom-10 -right-10 text-[20rem] text-slate-200/50 rotate-12"></i>
    </section>

    <!-- ==========================================
         3. CONTENU INTERACTIF (GRID)
         ========================================== -->
    <main class="container mx-auto px-6 lg:px-20 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            <!-- MENU DE NAVIGATION LÉGALE (SIDEBAR) -->
            <div class="lg:col-span-4 h-max sticky top-32 hidden lg:block">
                <div class="p-8 rounded-[3rem] bg-white border border-slate-100 shadow-sm space-y-2">
                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-6 ml-4">Chapitres</p>
                    <a href="#gps" @click="activeTab = 'gps'" :class="activeTab == 'gps' ? 'active' : ''" class="sidebar-link">01. Collecte Géo-Spatiale</a>
                    <a href="#security" @click="activeTab = 'security'" :class="activeTab == 'security' ? 'active' : ''" class="sidebar-link">02. Sécurité des Flux</a>
                    <a href="#rights" @click="activeTab = 'rights'" :class="activeTab == 'rights' ? 'active' : ''" class="sidebar-link">03. Vos Droits (APDP)</a>
                    <a href="#infrastructure" @click="activeTab = 'infrastructure'" :class="activeTab == 'infrastructure' ? 'active' : ''" class="sidebar-link">04. Infrastructure Cloud</a>
                </div>

                <!-- Info Box Sécurité -->
                <div class="mt-8 encryption-box p-10 rounded-[3rem] shadow-2xl relative overflow-hidden group">
                    <div class="relative z-10">
                        <i class="fa fa-shield-halved text-4xl text-green-500 mb-6"></i>
                        <h4 class="text-xl font-black uppercase leading-none mb-4">Chiffrement AES-256</h4>
                        <p class="text-xs text-slate-400 font-medium leading-relaxed">Toutes les coordonnées GPS sont chiffrées avant stockage en base de données.</p>
                    </div>
                    <i class="fa fa-code absolute -bottom-8 -right-8 text-8xl text-white/5 transform rotate-12 group-hover:rotate-0 transition duration-700"></i>
                </div>
            </div>

            <!-- BLOCS DE TEXTE -->
            <div class="lg:col-span-8 space-y-12">
                
                <!-- ARTICLE 01 : COLLECTE GPS -->
                <article id="gps" class="privacy-card shadow-xl shadow-slate-100">
                    <div class="flex flex-col lg:flex-row gap-12 items-center">
                        <div class="lg:w-2/3 space-y-6">
                            <span class="text-[10px] font-black text-green-600 uppercase tracking-widest">Section 01. GDI Policy</span>
                            <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter leading-none">Méthodologie de <br><span class="agri-text">Capture GPS</span></h2>
                            <p class="text-base text-gray-500 font-medium leading-relaxed text-justify">
                                Nous collectons les coordonnées GPS (Latitude et Longitude) des parcelles agricoles uniquement dans le but de certifier la provenance physique des produits. Cette donnée est capturée manuellement par l'agriculteur lors de la mise en vente.
                            </p>
                            <p class="text-base text-gray-500 font-medium leading-relaxed text-justify">
                                <b>Important :</b> Votre position personnelle (domicile) n'est jamais suivie en arrière-plan. Seule la position du champ est enregistrée comme "Point d'Origine GDI".
                            </p>
                        </div>
                        <div class="lg:w-1/3 group">
                            <a href="https://i.pinimg.com/1200x/53/0d/71/530d717212e957daa8259a95242bc44b.jpg" data-fancybox="privacy" data-caption="Système de capture GDI">
                                <img src="https://i.pinimg.com/1200x/53/0d/71/530d717212e957daa8259a95242bc44b.jpg" class="rounded-3xl shadow-xl border-4 border-slate-50 img-zoom">
                            </a>
                        </div>
                    </div>
                </article>

                <!-- ARTICLE 02 : TRANSACTIONS -->
                <article id="security" class="privacy-card shadow-xl shadow-slate-100 border-l-8 border-l-amber-400">
                    <div class="flex flex-col lg:flex-row-reverse gap-12 items-center">
                        <div class="lg:w-2/3 space-y-6">
                            <span class="text-[10px] font-black text-amber-500 uppercase tracking-widest">Section 02. Fintech Security</span>
                            <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter leading-none">Sécurité des <br><span class="text-amber-500">Paiements MoMo</span></h2>
                            <p class="text-base text-gray-500 font-medium leading-relaxed text-justify">
                                Les numéros de téléphone utilisés pour les transactions via <b>FedaPay</b> (MTN et Moov Africa) sont traités via un tunnel SSL sécurisé. AgriBénin Géo ne stocke jamais votre code secret PIN.
                            </p>
                            <div class="flex items-center space-x-4 pt-4">
                                <div class="p-3 bg-slate-50 rounded-xl"><i class="fa fa-credit-card agri-text"></i></div>
                                <p class="text-[10px] font-black uppercase text-slate-400">Conformité PCI-DSS v3.2</p>
                            </div>
                        </div>
                        <div class="lg:w-1/3">
                            <a href="https://tillpaid.com/wp-content/uploads/2024/02/moov_mtn_tillpaid.jpg" data-fancybox="privacy" data-caption="Paiement Mobile Sécurisé">
                                <img src="https://tillpaid.com/wp-content/uploads/2024/02/moov_mtn_tillpaid.jpg" class="rounded-3xl shadow-xl border-4 border-slate-50 img-zoom">
                            </a>
                        </div>
                    </div>
                </article>

                <!-- ARTICLE 03 : DROITS APDP -->
                <article id="rights" class="privacy-card shadow-xl shadow-slate-100">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Section 03. Legal Framework</span>
                    <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter mt-4 leading-none">Conformité <br><span class="agri-text">APDP Bénin</span></h2>
                    <div class="mt-8 space-y-8 text-base text-gray-500 font-medium leading-relaxed">
                        <p>Conformément à la Loi n° 2017-20 portant Code du Numérique en République du Bénin, vous disposez des droits suivants sur vos parcelles et données personnelles :</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                                <h5 class="font-black text-xs uppercase mb-3 text-slate-900">Droit à l'oubli</h5>
                                <p class="text-xs leading-relaxed">Suppression définitive de votre compte et de l'historique GPS de vos ventes.</p>
                            </div>
                            <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                                <h5 class="font-black text-xs uppercase mb-3 text-slate-900">Droit d'accès</h5>
                                <p class="text-xs leading-relaxed">Possibilité d'extraire vos données sous format CSV ou Excel via le Dashboard.</p>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- ARTICLE 04 : INFRASTRUCTURE -->
                <article id="infrastructure" class="privacy-card shadow-xl bg-slate-900 text-white border-none">
                    <div class="flex flex-col lg:flex-row gap-12 items-center">
                        <div class="lg:w-1/2 space-y-6">
                            <span class="text-[10px] font-black text-green-400 uppercase tracking-widest">Section 04. Cloud Infrastructure</span>
                            <h2 class="text-3xl font-black uppercase tracking-tighter leading-none text-white">Stockage <br><span class="text-amber-400">Géo-Distribué</span></h2>
                            <p class="text-base text-slate-400 font-medium leading-relaxed">
                                Nos serveurs utilisent des technologies de conteneurisation pour isoler les données de chaque commune. En cas d'incident technique, les parcelles du Borgou sont isolées de celles de l'Atlantique.
                            </p>
                            <div class="flex items-center space-x-3 text-green-500 pt-6">
                                <div class="w-2 h-2 rounded-full bg-green-500 animate-ping"></div>
                                <p class="text-[9px] font-black uppercase tracking-[0.4em]">Surveillance GDI Sentinel Active</p>
                            </div>
                        </div>
                        <div class="lg:w-1/2">
                            <a href="https://i.pinimg.com/1200x/c8/18/a7/c818a70b2b3819533b8739ce14fcaf47.jpg" data-fancybox="privacy" data-caption="Infrastructure de données sécurisée">
                                <img src="https://i.pinimg.com/1200x/c8/18/a7/c818a70b2b3819533b8739ce14fcaf47.jpg" class="rounded-[2rem] opacity-70 hover:opacity-100 transition duration-700 img-zoom">
                            </a>
                        </div>
                    </div>
                </article>

            </div>
        </div>
    </main>

    <!-- ==========================================
         4. FOOTER
         ========================================== -->
    @include('public.partials.footer')

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        // Init Lightbox
        Fancybox.bind("[data-fancybox]", {
            Toolbar: { display: { right: ["slideshow", "fullScreen", "download", "close"] } }
        });

        // Script pour changer l'active state du menu au scroll
        window.addEventListener('scroll', () => {
            const sections = ['gps', 'security', 'rights', 'infrastructure'];
            sections.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    const rect = element.getBoundingClientRect();
                    if (rect.top >= 0 && rect.top <= 400) {
                        // L'alpine.js gère automatiquement l'active
                    }
                }
            });
        });
    </script>
</body>
</html>