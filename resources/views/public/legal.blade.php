<!DOCTYPE html>
<html lang="fr" x-data="{ activeSection: 'identite' }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Conformité & Mentions Légales | AgriBénin Géo Pro</title>
    
    <!-- FONTS & LIBS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fdfdfd; scroll-behavior: smooth; }
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        
        /* Design des cartes légales */
        .legal-card { 
            background: white; border-radius: 2.5rem; border: 1px solid #f1f5f9; 
            padding: 50px; transition: all 0.3s ease;
        }
        .legal-card:hover { border-color: #16920c; box-shadow: 0 20px 40px rgba(0,0,0,0.03); }

        /* Menu de navigation interne */
        .legal-nav-link {
            display: flex; align-items: center; padding: 12px 20px; border-radius: 12px;
            font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em;
            color: #64748b; transition: all 0.3s; margin-bottom: 5px;
        }
        .legal-nav-link.active { background: #f0fdf4; color: #16920c; border-left: 4px solid #16920c; }
        
        .section-tag { font-size: 9px; font-weight: 900; text-transform: uppercase; color: #16920c; letter-spacing: 0.3em; margin-bottom: 15px; display: block; }
        .glass-header { background: rgba(255, 255, 255, 0.8); backdrop-blur: 15px; border-bottom: 1px solid #f1f5f9; }
        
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
         1. HEADER ÉPURÉ
         ========================================== -->
    <header class="glass-header sticky top-0 z-[1000] py-5 px-10 flex justify-between items-center">
        <a href="{{ route('home') }}" class="flex items-center group">
            <span class="text-3xl font-black agri-text tracking-tighter uppercase italic group-hover:scale-105 transition duration-500">
                AgriBénin<span class="text-slate-900 font-black">Géo</span>
            </span>
        </a>
        <div class="flex items-center space-x-6">
            <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest border-r pr-6 hidden md:block leading-none">Code de Conformité v1.0</span>
            <a href="{{ route('home') }}" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl hover:bg-green-700 transition active:scale-95">Retour au Marché</a>
        </div>
    </header>

    <!-- ==========================================
         2. HERO SECTION LÉGALE
         ========================================== -->
    <section class="bg-slate-50 py-24 border-b border-slate-100">
        <div class="container mx-auto px-6 text-center animate__animated animate__fadeIn">
            <span class="bg-amber-400 text-black px-5 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.4em] mb-6 inline-block">Transparence Totale</span>
            <h1 class="text-5xl md:text-7xl font-black text-slate-900 uppercase tracking-tighter leading-none">Mentions <br><span class="agri-text underline decoration-8 decoration-green-100">Légales & GDI</span></h1>
            <p class="text-gray-400 font-bold uppercase text-[10px] tracking-[0.5em] mt-10">AgriBénin Géo Network | Janvier 2026</p>
        </div>
    </section>

    <!-- ==========================================
         3. CONTENU PRINCIPAL (GRID)
         ========================================== -->
    <main class="container mx-auto px-6 lg:px-20 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            <!-- SIDEBAR DE NAVIGATION INTERNE -->
            <div class="lg:col-span-4 h-max sticky top-32 hidden lg:block">
                <div class="p-8 rounded-[3rem] bg-white border border-slate-100 shadow-sm space-y-2">
                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-6 ml-4 leading-none">Sommaire</p>
                    <a href="#identite" @click="activeSection = 'identite'" :class="activeSection == 'identite' ? 'active' : ''" class="legal-nav-link">01. Éditeur du site</a>
                    <a href="#hebergement" @click="activeSection = 'hebergement'" :class="activeSection == 'hebergement' ? 'active' : ''" class="legal-nav-link">02. Hébergement Technique</a>
                    <a href="#propriete" @click="activeSection = 'propriete'" :class="activeSection == 'propriete' ? 'active' : ''" class="legal-nav-link">03. Propriété Intellectuelle</a>
                    <a href="#donnees" @click="activeSection = 'donnees'" :class="activeSection == 'donnees' ? 'active' : ''" class="legal-nav-link">04. Protection des Données</a>
                    <a href="#gdi" @click="activeSection = 'gdi'" :class="activeSection == 'gdi' ? 'active' : ''" class="legal-nav-link">05. Sécurité GDI & GPS</a>
                    <a href="#responsabilite" @click="activeSection = 'responsabilite'" :class="activeSection == 'responsabilite' ? 'active' : ''" class="legal-nav-link">06. Responsabilité</a>
                </div>

                <!-- Info Box de Contact Rapide -->
                <div class="mt-8 bg-green-700 p-8 rounded-[3rem] text-white shadow-2xl relative overflow-hidden group">
                    <div class="relative z-10">
                        <h4 class="text-xl font-black uppercase leading-none mb-4">Juridique</h4>
                        <p class="text-xs text-green-100 font-medium mb-6">Pour toute question relative à l'usage de vos données géographiques.</p>
                        <a href="mailto:legal@agribenin.bj" class="bg-white text-green-800 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest block text-center transition hover:bg-slate-900 hover:text-white">Envoyer un mail</a>
                    </div>
                    <i class="fa fa-gavel absolute -bottom-8 -right-8 text-9xl text-white/10 transform rotate-12 transition group-hover:rotate-0"></i>
                </div>
            </div>

            <!-- BLOCS DE TEXTE ÉLITE -->
            <div class="lg:col-span-8 space-y-12">
                
                <!-- ARTICLE 01 : ÉDITEUR -->
                <article id="identite" class="legal-card shadow-xl shadow-slate-100">
                    <span class="section-tag">Filière 01. Éditeur</span>
                    <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter mb-8 leading-none">Identité de <br><span class="agri-text">l'Auteur</span></h2>
                    <div class="space-y-6 text-base text-gray-500 font-medium leading-relaxed">
                        <p>La plateforme <b>AgriBénin Géo</b> est une œuvre logicielle conçue et développée par <b>Abdoul</b>, étudiant chercheur en génie logiciel.</p>
                        <p>Ce projet s'inscrit dans le cadre académique d'une soutenance de fin de cycle (Promotion 2026), visant à révolutionner la traçabilité agricole en République du Bénin par l'usage des technologies GDI (Geographical Data Infrastructure).</p>
                        <div class="pt-6 grid grid-cols-2 gap-4">
                            <div class="bg-slate-50 p-4 rounded-2xl"><p class="text-[9px] font-black uppercase text-slate-400 mb-1 leading-none">Statut</p><p class="text-xs font-bold text-slate-700">Projet de Soutenance</p></div>
                            <div class="bg-slate-50 p-4 rounded-2xl"><p class="text-[9px] font-black uppercase text-slate-400 mb-1 leading-none">Pays d'émission</p><p class="text-xs font-bold text-slate-700">Bénin</p></div>
                        </div>
                    </div>
                </article>

                <!-- ARTICLE 02 : HÉBERGEMENT -->
                <article id="hebergement" class="legal-card shadow-xl shadow-slate-100 border-l-8 border-l-amber-400">
                    <span class="section-tag" style="color:#d97706">Filière 02. Technique</span>
                    <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter mb-8 leading-none">Hébergement <br><span class="text-amber-500">Infrastructure</span></h2>
                    <div class="space-y-6 text-base text-gray-500 font-medium leading-relaxed">
                        <p>Pour la phase de démonstration, le site est hébergé sur une infrastructure de serveur local optimisée pour la gestion des données massives (Big Data).</p>
                        <p>En phase de production, les parcelles GPS et les historiques de transactions sont stockés sur des serveurs <b>Cloud sécurisés</b>, garantissant une disponibilité de 99.9% et un chiffrement des flux de données de bout en bout.</p>
                    </div>
                </article>

                <!-- ARTICLE 03 : PROPRIÉTÉ -->
                <article id="propriete" class="legal-card shadow-xl shadow-slate-100">
                    <span class="section-tag">Filière 03. Droits</span>
                    <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter mb-8 leading-none">Propriété <br><span class="agri-text">Intellectuelle</span></h2>
                    <div class="space-y-6 text-base text-gray-500 font-medium leading-relaxed">
                        <p>L'intégralité du site (code source, algorithme de traçabilité, charte graphique, logos, icônes) est la propriété exclusive du développeur, protégée par le droit d'auteur béninois et international.</p>
                        <p>Toute reproduction, même partielle, sans autorisation préalable est strictement interdite et constitue un acte de contrefaçon.</p>
                    </div>
                </article>

                <!-- ARTICLE 04 : DONNÉES PERSONNELLES -->
                <article id="donnees" class="legal-card shadow-xl shadow-slate-100 border-l-8 border-l-green-600">
                    <span class="section-tag">Filière 04. Confidentialité</span>
                    <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter mb-8 leading-none">Protection des <br><span class="agri-text">Données Personnelles</span></h2>
                    <div class="space-y-6 text-base text-gray-500 font-medium leading-relaxed">
                        <p>Conformément à la loi béninoise sur le traitement des données à caractère personnel, l'utilisateur dispose d'un droit d'accès, de rectification et de suppression de ses informations.</p>
                        <p>Les données récoltées (Nom, Email, Numéro de téléphone) servent exclusivement à la gestion des commandes et à la communication entre agriculteurs et acheteurs.</p>
                        <div class="p-6 bg-green-50 rounded-3xl border border-green-100">
                            <h5 class="text-[10px] font-black uppercase text-green-800 mb-3">Cookies & Traceurs :</h5>
                            <p class="text-xs text-green-700 leading-relaxed font-bold">Nous utilisons des cookies techniques uniquement pour maintenir votre session connectée et mémoriser votre panier lors de votre navigation.</p>
                        </div>
                    </div>
                </article>

                <!-- ARTICLE 05 : SÉCURITÉ GDI & GPS -->
                <article id="gdi" class="legal-card shadow-xl shadow-slate-100 bg-slate-900 text-white border-none">
                    <span class="section-tag" style="color:white; opacity:0.3">Filière 05. Technologie</span>
                    <h2 class="text-3xl font-black text-white uppercase tracking-tighter mb-8 leading-none">Sécurité des <br><span class="text-amber-400">Données GPS</span></h2>
                    <div class="space-y-6 text-base text-gray-400 font-medium leading-relaxed">
                        <p>La géolocalisation des parcelles agricoles est une donnée stratégique. AgriBénin Géo s'engage à ne pas divulguer les coordonnées GPS précises des exploitations à des tiers publicitaires.</p>
                        <p>L'affichage sur la carte publique est volontairement lissé pour protéger la confidentialité des domaines ruraux tout en certifiant la provenance aux acheteurs membres.</p>
                        <div class="flex items-center space-x-4 pt-6">
                            <div class="h-12 w-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-green-500 text-xl"><i class="fa fa-satellite-dish"></i></div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-300">Surveillance Sentinel Active</p>
                        </div>
                    </div>
                </article>

                <!-- ARTICLE 06 : RESPONSABILITÉ -->
                <article id="responsabilite" class="legal-card shadow-xl shadow-slate-100">
                    <span class="section-tag">Filière 06. Limites</span>
                    <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tighter mb-8 leading-none">Limites de <br><span class="agri-text">Responsabilité</span></h2>
                    <div class="space-y-6 text-base text-gray-500 font-medium leading-relaxed">
                        <p>AgriBénin Géo agit comme un tiers de confiance numérique. L'agriculteur est seul responsable de l'exactitude de sa position GPS et de la qualité de sa récolte.</p>
                        <p>La plateforme ne saurait être tenue pour responsable des éventuels retards de livraison causés par des facteurs climatiques ou logistiques externes.</p>
                    </div>
                </article>

            </div>
        </div>
    </main>

    <!-- ==========================================
         4. FOOTER
         ========================================== -->
    @include('public.partials.footer')

    <!-- SCRIPTS POUR L'INTERACTION D'ACTIVE SECTION -->
    <script>
        window.addEventListener('scroll', () => {
            const sections = ['identite', 'hebergement', 'propriete', 'donnees', 'gdi', 'responsabilite'];
            sections.forEach(id => {
                const element = document.getElementById(id);
                const rect = element.getBoundingClientRect();
                if (rect.top >= 0 && rect.top <= 300) {
                    window.dispatchEvent(new CustomEvent('section-change', { detail: id }));
                }
            });
        });
    </script>
</body>
</html>