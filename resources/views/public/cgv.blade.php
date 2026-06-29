<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Conditions de Vente | AgriBénin Géo</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Jost', sans-serif; background-color: #fff; }
        .agri-text { color: #16920c; }
        
        .card-legal { 
            background: #f8fafc; 
            border-radius: 2.5rem; 
            border: 1px solid #edf2f7; 
            padding: 40px; 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .card-legal::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #16920c, #22c55e, #16920c);
            background-size: 200% 100%;
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        
        .card-legal:hover::before {
            opacity: 1;
            animation: gradientMove 2s ease-in-out infinite;
        }
        
        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .card-legal:hover { 
            border-color: #16920c; 
            background: #fff; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.05); 
            transform: translateY(-4px);
        }
        
        .section-badge { 
            background: #16920c; 
            color: white; 
            padding: 4px 15px; 
            border-radius: 10px; 
            font-size: 10px; 
            font-weight: 900; 
            text-transform: uppercase; 
            margin-bottom: 15px; 
            display: inline-block;
            letter-spacing: 0.05em;
        }
        
        .section-badge.amber { background: #f59e0b; }
        .section-badge.white { background: white; color: #0f172a; }
        .section-badge.purple { background: #8b5cf6; }
        .section-badge.rose { background: #ec4899; }
        .section-badge.blue { background: #3b82f6; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        
        .float { animation: float 3s ease-in-out infinite; }
        
        .fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }
        .delay-5 { animation-delay: 0.5s; opacity: 0; }
        
        .btn {
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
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
<body class="text-slate-900">

    <!-- HEADER MINI -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 py-6 px-10 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-black agri-text italic uppercase tracking-tight">
            <i class="fas fa-leaf mr-2 text-green-600"></i>AgriBénin <span class="text-slate-800">Géo</span>
        </a>
        <a href="{{ route('home') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-green-600 transition flex items-center gap-2">
            <i class="fas fa-times-circle"></i> Fermer
        </a>
    </header>

    <main class="max-w-5xl mx-auto py-16 px-6">
        
        <!-- TITRE PRINCIPAL -->
        <div class="mb-16 fade-in-up">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.5em] text-green-600 bg-green-50 px-4 py-2 rounded-full border border-green-100 mb-4">
                📜 Document Légal
            </span>
            <h1 class="text-5xl md:text-7xl font-black uppercase italic tracking-tighter leading-none mb-4">
                Conditions <br><span class="text-gray-300">Générales</span>
                <span class="agri-text">de Vente</span>
            </h1>
            <div class="flex items-center gap-4 mt-4">
                <div class="w-16 h-1 bg-green-600 rounded-full"></div>
                <p class="text-gray-400 font-bold uppercase text-xs tracking-[0.3em] italic">Mise à jour : Janvier 2026 - Cotonou, Bénin</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">
            
            <!-- ARTICLE 1 : OBJET -->
            <section class="card-legal fade-in-up delay-1" data-aos="fade-up" data-aos-delay="100">
                <span class="section-badge"><i class="fas fa-bullseye mr-1"></i> Article 01</span>
                <h3 class="text-2xl font-black uppercase italic mb-4">Objet de la Plateforme</h3>
                <p class="text-gray-500 font-medium italic leading-relaxed">
                    La plateforme <b class="text-slate-800">AgriBénin Géo</b> a pour but la mise en relation directe entre les producteurs agricoles béninois et les consommateurs. Le système utilise la géolocalisation pour garantir la provenance réelle des récoltes affichées sur la carte interactive.
                </p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <span class="text-[10px] font-black text-green-600 bg-green-50 px-3 py-1 rounded-full border border-green-100">
                        <i class="fas fa-check mr-1"></i> 100% Béninois
                    </span>
                    <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-full border border-blue-100">
                        <i class="fas fa-check mr-1"></i> Traçabilité GDI
                    </span>
                    <span class="text-[10px] font-black text-amber-600 bg-amber-50 px-3 py-1 rounded-full border border-amber-100">
                        <i class="fas fa-check mr-1"></i> Direct Producteur
                    </span>
                </div>
            </section>

            <!-- ARTICLE 2 : PRIX & DEVISE -->
            <section class="card-legal border-l-8 border-l-amber-400 fade-in-up delay-2" data-aos="fade-up" data-aos-delay="200">
                <span class="section-badge amber"><i class="fas fa-money-bill-wave mr-1"></i> Article 02</span>
                <h3 class="text-2xl font-black uppercase italic mb-4">Prix et Paiements</h3>
                <p class="text-gray-500 font-medium italic leading-relaxed mb-4">
                    Tous les prix affichés sur les "Paniers" sont exprimés en <b class="text-slate-800">Francs CFA (XOF)</b>. 
                </p>
                <div class="bg-amber-50 p-6 rounded-2xl border border-amber-100 hover:shadow-lg transition">
                    <p class="text-sm font-bold text-amber-600 uppercase mb-3 flex items-center gap-2">
                        <i class="fa fa-mobile-alt text-lg"></i> Canaux acceptés :
                    </p>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <div class="bg-white p-3 rounded-xl text-center shadow-sm border border-amber-50 hover:border-amber-200 transition">
                            <i class="fas fa-phone text-2xl text-amber-500 mb-1"></i>
                            <p class="text-[10px] font-black uppercase text-slate-600">MTN MoMo</p>
                        </div>
                        <div class="bg-white p-3 rounded-xl text-center shadow-sm border border-amber-50 hover:border-amber-200 transition">
                            <i class="fas fa-phone text-2xl text-blue-500 mb-1"></i>
                            <p class="text-[10px] font-black uppercase text-slate-600">Moov Money</p>
                        </div>
                        <div class="bg-white p-3 rounded-xl text-center shadow-sm border border-amber-50 hover:border-amber-200 transition">
                            <i class="fas fa-credit-card text-2xl text-purple-500 mb-1"></i>
                            <p class="text-[10px] font-black uppercase text-slate-600">Cartes Bancaires</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ARTICLE 3 : LIVRAISON GPS -->
            <section class="card-legal fade-in-up delay-3" data-aos="fade-up" data-aos-delay="300">
                <span class="section-badge purple"><i class="fas fa-satellite-dish mr-1"></i> Article 03</span>
                <h3 class="text-2xl font-black uppercase italic mb-4">Livraison et Traçabilité</h3>
                <p class="text-gray-500 font-medium italic leading-relaxed">
                    La livraison est assurée par notre réseau de collecteurs locaux. L'acheteur s'engage à fournir une position GPS précise via l'outil de sélection lors de la commande (Checkout). 
                </p>
                <div class="mt-4 p-4 bg-blue-50 rounded-2xl border border-blue-100 flex items-center gap-4">
                    <i class="fas fa-clock text-2xl text-blue-600 animate-pulse"></i>
                    <div>
                        <p class="text-xs font-black text-blue-700 uppercase tracking-wider">Délai de livraison standard</p>
                        <p class="text-sm font-bold text-slate-800"><span class="text-blue-600">2h</span> à <span class="text-blue-600">24h</span> selon l'éloignement</p>
                    </div>
                </div>
            </section>

            <!-- ARTICLE 4 : RETOURS -->
            <section class="card-legal fade-in-up delay-4" data-aos="fade-up" data-aos-delay="400">
                <span class="section-badge rose"><i class="fas fa-undo-alt mr-1"></i> Article 04</span>
                <h3 class="text-2xl font-black uppercase italic mb-4">Produits Périssables</h3>
                <p class="text-gray-500 font-medium italic leading-relaxed">
                    En raison de la nature périssable des produits agricoles (légumes frais, poissons, viandes), le droit de rétractation ne s'applique pas une fois la commande validée et la récolte effectuée par le producteur. 
                </p>
                <div class="mt-4 p-4 bg-red-50 rounded-2xl border border-red-100 flex items-center gap-4">
                    <i class="fab fa-whatsapp text-3xl text-green-500"></i>
                    <div>
                        <p class="text-xs font-black text-red-700 uppercase tracking-wider">Réclamation</p>
                        <p class="text-sm font-medium text-gray-600">Via WhatsApp dans les <b class="text-red-600">30 minutes</b> suivant la livraison</p>
                    </div>
                </div>
            </section>

            <!-- ARTICLE 5 : RESPONSABILITÉ -->
            <section class="card-legal bg-slate-900 text-white border-none fade-in-up delay-5" data-aos="fade-up" data-aos-delay="500">
                <span class="section-badge white"><i class="fas fa-shield-alt mr-1"></i> Article 05</span>
                <h3 class="text-2xl font-black uppercase italic mb-4">Responsabilité de l'Agriculteur</h3>
                <p class="text-gray-300 font-medium italic leading-relaxed text-sm">
                    L'agriculteur est seul responsable de la qualité de sa production et de l'exactitude de la position GPS de son champ. AgriBénin Géo agit en tant que tiers de confiance numérique pour sécuriser la transaction financière.
                </p>
                <div class="mt-4 flex items-center gap-4 text-[10px] font-black uppercase text-gray-400 tracking-wider">
                    <span><i class="fas fa-check-circle text-green-500 mr-1"></i> Tiers de confiance</span>
                    <span class="text-gray-600">|</span>
                    <span><i class="fas fa-check-circle text-green-500 mr-1"></i> Sécurisation financière</span>
                    <span class="text-gray-600">|</span>
                    <span><i class="fas fa-check-circle text-green-500 mr-1"></i> Traçabilité garantie</span>
                </div>
            </section>

        </div>

        <!-- Bouton de retour -->
        <div class="mt-16 text-center" data-aos="fade-up" data-aos-delay="600">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 bg-slate-900 text-white px-10 py-5 rounded-[2rem] font-black uppercase text-xs tracking-[0.3em] hover:bg-green-700 transition shadow-2xl hover:shadow-green-500/20 hover:scale-105">
                <i class="fas fa-check-circle"></i>
                J'accepte et je retourne au marché
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
            <p class="text-[10px] text-gray-400 mt-4">
                <i class="fas fa-lock text-green-600 mr-1"></i>
                En cliquant, vous acceptez les conditions générales
            </p>
        </div>
    </main>

    <!-- Footer -->
    @include('public.partials.footer')

    <!-- AOS Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic'
        });
    </script>

</body>
</html>