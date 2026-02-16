<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conditions de Vente | AgriBénin Géo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <style>
        body { font-family: 'Jost', sans-serif; background-color: #fff; }
        .agri-text { color: #16920c; }
        .card-legal { background: #f8fafc; border-radius: 2.5rem; border: 1px solid #edf2f7; padding: 40px; transition: all 0.3s ease; }
        .card-legal:hover { border-color: #16920c; background: #fff; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .section-badge { background: #16920c; color: white; padding: 4px 15px; border-radius: 10px; font-size: 10px; font-weight: 900; text-transform: uppercase; margin-bottom: 15px; display: inline-block; }
    </style>
</head>
<body class="text-slate-900">

    <!-- HEADER MINI -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 py-6 px-10 flex justify-between items-center">
        <a href="/" class="text-2xl font-black agri-text italic uppercase">AgriBénin Géo</a>
        <a href="/" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-green-600 transition">Fermer</a>
    </header>

    <main class="max-w-5xl mx-auto py-20 px-6">
        <!-- TITRE PRINCIPAL -->
        <div class="mb-20">
            <h1 class="text-5xl md:text-7xl font-black uppercase italic tracking-tighter leading-none mb-6">Conditions <br>Générales <span class="text-gray-300">de Vente</span></h1>
            <p class="text-gray-400 font-bold uppercase text-xs tracking-[0.3em] italic">Mise à jour : Janvier 2026 - Cotonou, Bénin</p>
        </div>

        <div class="grid grid-cols-1 gap-10">
            
            <!-- ARTICLE 1 : OBJET -->
            <section class="card-legal">
                <span class="section-badge">Article 01</span>
                <h3 class="text-2xl font-black uppercase italic mb-6">Objet de la Plateforme</h3>
                <p class="text-gray-500 font-medium italic leading-relaxed">
                    La plateforme <b>AgriBénin Géo</b> a pour but la mise en relation directe entre les producteurs agricoles béninois et les consommateurs. Le système utilise la géolocalisation pour garantir la provenance réelle des récoltes affichées sur la carte interactive.
                </p>
            </section>

            <!-- ARTICLE 2 : PRIX & DEVISE -->
            <section class="card-legal border-l-8 border-l-amber-400">
                <span class="section-badge" style="background:#f59e0b">Article 02</span>
                <h3 class="text-2xl font-black uppercase italic mb-6">Prix et Paiements</h3>
                <p class="text-gray-500 font-medium italic leading-relaxed mb-6">
                    Tous les prix affichés sur les "Paniers" sont exprimés en <b>Francs CFA (XOF)</b>. 
                </p>
                <div class="bg-white p-6 rounded-2xl border border-amber-100">
                    <p class="text-sm font-bold text-amber-600 uppercase mb-2"><i class="fa fa-mobile-alt mr-2"></i> Canaux acceptés :</p>
                    <ul class="text-xs font-black text-slate-400 space-y-2 uppercase tracking-widest">
                        <li>● MTN Mobile Money Bénin</li>
                        <li>● Moov Money Bénin</li>
                        <li>● Cartes Bancaires (via FedaPay/KKiaPay)</li>
                    </ul>
                </div>
            </section>

            <!-- ARTICLE 3 : LIVRAISON GPS -->
            <section class="card-legal">
                <span class="section-badge">Article 03</span>
                <h3 class="text-2xl font-black uppercase italic mb-6">Livraison et Traçabilité</h3>
                <p class="text-gray-500 font-medium italic leading-relaxed">
                    La livraison est assurée par notre réseau de collecteurs locaux. L'acheteur s'engage à fournir une position GPS précise via l'outil de sélection lors de la commande (Checkout). 
                    <br><br>
                    Le délai de livraison standard est de <b>2 heures à 24 heures</b> selon l'éloignement du champ par rapport au point de livraison.
                </p>
            </section>

            <!-- ARTICLE 4 : RETOURS -->
            <section class="card-legal">
                <span class="section-badge">Article 04</span>
                <h3 class="text-2xl font-black uppercase italic mb-6">Produits Périssables</h3>
                <p class="text-gray-500 font-medium italic leading-relaxed">
                    En raison de la nature périssable des produits agricoles (légumes frais, poissons, viandes), le droit de rétractation ne s'applique pas une fois la commande validée et la récolte effectuée par le producteur. 
                    En cas de produit non conforme à la description, une réclamation doit être faite via le bouton <b>WhatsApp</b> dans les 30 minutes suivant la livraison.
                </p>
            </section>

            <!-- ARTICLE 5 : RESPONSABILITÉ -->
            <section class="card-legal bg-slate-900 text-white border-none">
                <span class="section-badge bg-white text-slate-900">Article 05</span>
                <h3 class="text-2xl font-black uppercase italic mb-6">Responsabilité de l'Agriculteur</h3>
                <p class="text-gray-300 font-medium italic leading-relaxed opacity-80 uppercase text-xs tracking-widest">
                    L'agriculteur est seul responsable de la qualité de sa production et de l'exactitude de la position GPS de son champ. AgriBénin Géo agit en tant que tiers de confiance numérique pour sécuriser la transaction financière.
                </p>
            </section>

        </div>

        <!-- Bouton de retour -->
        <div class="mt-20 text-center">
            <a href="/" class="bg-gray-900 text-white px-12 py-5 rounded-[2rem] font-black uppercase text-xs tracking-[0.3em] hover:bg-green-700 transition shadow-2xl">
                J'accepte et je retourne au marché
            </a>
        </div>
    </main>

    <!-- Inclusion de ton Mega Footer -->
    @include('partials.footer')

</body>
</html>