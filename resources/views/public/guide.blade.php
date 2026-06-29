<!DOCTYPE html>
<html lang="fr" x-data="{ activeStep: 1 }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Guide GDI Sentinel | AgriBénin Géo Pro</title>
    
    <!-- FONTS & LIBS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fdfdfd; scroll-behavior: smooth; }
        .agri-green { background-color: #16920c; }
        .agri-text { color: #16920c; }
        
        .glass-header { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); border-bottom: 1px solid #f1f5f9; }
        
        /* Stepper Styles */
        .step-circle {
            width: 50px; height: 50px; border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .step-active { background: #16920c; color: white; transform: scale(1.1); box-shadow: 0 10px 20px rgba(22, 146, 12, 0.2); }
        .step-inactive { background: #f1f5f9; color: #94a3b8; }

        .guide-card {
            background: white; border-radius: 3rem; border: 1px solid #f1f5f9;
            padding: 50px; transition: all 0.4s ease;
        }
        .guide-card:hover { transform: translateY(-5px); border-color: #16920c; box-shadow: 0 30px 60px -12px rgba(0,0,0,0.05); }

        .bg-pattern { background-image: radial-gradient(#16920c 0.5px, transparent 0.5px); background-size: 30px 30px; opacity: 0.03; }
        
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

        /* Animations personnalisées */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .float { animation: float 3s ease-in-out infinite; }

        @keyframes pulse-ring {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(22, 146, 12, 0.4); }
            100% { transform: scale(1.1); box-shadow: 0 0 0 20px rgba(22, 146, 12, 0); }
        }
        .pulse-ring { animation: pulse-ring 2s ease-in-out infinite; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .slide-in-left { animation: slideInLeft 0.6s ease-out forwards; }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .slide-in-right { animation: slideInRight 0.6s ease-out forwards; }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .scale-in { animation: scaleIn 0.5s ease-out forwards; }

        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }
        .delay-5 { animation-delay: 0.5s; opacity: 0; }
        .delay-6 { animation-delay: 0.6s; opacity: 0; }

        /* Transition Alpine */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="text-slate-900 selection:bg-green-100">

    <!-- ==========================================
         1. HEADER ÉPURÉ
         ========================================== -->
    <header class="glass-header sticky top-0 z-[1100] py-5 px-10 flex justify-between items-center animate__animated animate__fadeInDown">
        <a href="{{ route('home') }}" class="flex items-center group">
            <span class="text-3xl font-black agri-text tracking-tighter uppercase italic group-hover:scale-105 transition duration-500">
                AgriBénin<span class="text-slate-900 font-black">Géo</span>
            </span>
        </a>
        <div class="flex items-center space-x-6">
            <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest border-r pr-6 hidden md:block leading-none">Protocole Utilisateur v2.4</span>
            <a href="{{ route('home') }}" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl hover:bg-green-700 transition active:scale-95">
                <i class="fas fa-arrow-left mr-2"></i> Retour au Marché
            </a>
        </div>
    </header>

    <!-- ==========================================
         2. HERO SECTION
         ========================================== -->
    <section class="relative bg-slate-50 py-24 overflow-hidden border-b border-slate-100">
        <div class="bg-pattern absolute inset-0"></div>
        
        <!-- Éléments flottants -->
        <div class="absolute top-20 left-10 text-6xl opacity-10 float animate__animated animate__fadeInLeft" style="animation-delay: 1s;">
            <i class="fas fa-satellite-dish"></i>
        </div>
        <div class="absolute bottom-20 right-10 text-6xl opacity-10 float animate__animated animate__fadeInRight" style="animation-delay: 1.5s;">
            <i class="fas fa-map-pin"></i>
        </div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <span class="bg-green-100 text-green-700 px-5 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.4em] mb-6 inline-block animate__animated animate__fadeInDown">
                <i class="fas fa-circle text-[6px] mr-2 text-green-600 animate-pulse"></i> Centre d'aide
            </span>
            <h1 class="text-5xl md:text-7xl font-black text-slate-900 uppercase italic tracking-tighter leading-none mb-8 animate__animated animate__fadeInUp">
                Maîtriser la <br><span class="agri-text underline decoration-8 decoration-green-100">Traçabilité</span>
            </h1>
            <p class="text-gray-400 font-bold uppercase text-[10px] tracking-[0.5em] italic animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                De la parcelle à votre table en 4 étapes clés
            </p>
            
            <!-- Indicateur de scroll -->
            <div class="mt-12 animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">
                <div class="w-6 h-10 border-2 border-gray-300 rounded-full mx-auto flex justify-center">
                    <div class="w-1.5 h-3 bg-green-600 rounded-full mt-2 animate-bounce"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         3. LE SYSTÈME DE STEPPER (INTERACTIF)
         ========================================== -->
    <main class="container mx-auto px-6 lg:px-24 py-24">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-20">
            
            <!-- SIDEBAR NAVIGATION (STAMPING) -->
            <div class="lg:col-span-4 space-y-12">
                <div class="sticky top-32 space-y-8">
                    <div class="flex flex-col space-y-6">
                        <!-- Step 1 -->
                        <div class="flex items-center group cursor-pointer slide-in-left" style="animation-delay: 0.1s;" @click="activeStep = 1">
                            <div class="step-circle" :class="activeStep == 1 ? 'step-active' : 'step-inactive'">01</div>
                            <div class="ml-6">
                                <h4 class="text-xs font-black uppercase tracking-widest transition" :class="activeStep == 1 ? 'text-slate-900' : 'text-slate-300'">Exploration GDI</h4>
                            </div>
                        </div>
                        <!-- Step 2 -->
                        <div class="flex items-center group cursor-pointer slide-in-left" style="animation-delay: 0.2s;" @click="activeStep = 2">
                            <div class="step-circle" :class="activeStep == 2 ? 'step-active' : 'step-inactive'">02</div>
                            <div class="ml-6">
                                <h4 class="text-xs font-black uppercase tracking-widest transition" :class="activeStep == 2 ? 'text-slate-900' : 'text-slate-300'">Commande Sécurisée</h4>
                            </div>
                        </div>
                        <!-- Step 3 -->
                        <div class="flex items-center group cursor-pointer slide-in-left" style="animation-delay: 0.3s;" @click="activeStep = 3">
                            <div class="step-circle" :class="activeStep == 3 ? 'step-active' : 'step-inactive'">03</div>
                            <div class="ml-6">
                                <h4 class="text-xs font-black uppercase tracking-widest transition" :class="activeStep == 3 ? 'text-slate-900' : 'text-slate-300'">Logistique GPS</h4>
                            </div>
                        </div>
                        <!-- Step 4 -->
                        <div class="flex items-center group cursor-pointer slide-in-left" style="animation-delay: 0.4s;" @click="activeStep = 4">
                            <div class="step-circle" :class="activeStep == 4 ? 'step-active' : 'step-inactive'">04</div>
                            <div class="ml-6">
                                <h4 class="text-xs font-black uppercase tracking-widest transition" :class="activeStep == 4 ? 'text-slate-900' : 'text-slate-300'">Certification Réception</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Widget Promo Mobile -->
                    <div class="p-8 rounded-[2.5rem] bg-slate-900 text-white shadow-2xl relative overflow-hidden group scale-in" style="animation-delay: 0.5s;">
                        <div class="relative z-10">
                            <i class="fa fa-mobile-screen text-3xl text-amber-400 mb-6 float"></i>
                            <h5 class="text-lg font-black uppercase leading-none mb-4">Expérience Mobile</h5>
                            <p class="text-xs text-gray-400 leading-relaxed mb-6">Installez AgriBénin sur votre smartphone pour recevoir des alertes GPS en temps réel.</p>
                            <div class="flex gap-3">
                                <a href="#" class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition">
                                    <i class="fab fa-google-play text-[10px]"></i>
                                </a>
                                <a href="#" class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition">
                                    <i class="fab fa-apple text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                        <i class="fa fa-qrcode absolute -bottom-6 -right-6 text-8xl text-white/5 transform rotate-12 transition group-hover:rotate-0"></i>
                    </div>
                </div>
            </div>

            <!-- CONTENU DES ÉTAPES -->
            <div class="lg:col-span-8 space-y-16">
                
                <!-- STEP 1 CONTENT -->
                <div x-show="activeStep === 1" x-transition:enter.duration.500ms.opacity.scale class="animate__animated animate__fadeInUp">
                    <div class="guide-card shadow-xl shadow-slate-100" data-aos="fade-up">
                        <span class="text-green-600 font-black text-[9px] uppercase tracking-[0.4em] mb-6 block leading-none">
                            <i class="fas fa-circle text-[6px] mr-2"></i> Phase d'analyse
                        </span>
                        <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tighter mb-8 leading-none">Localiser le <br><span class="agri-text">Meilleur Produit</span></h2>
                        <div class="space-y-6 text-base text-gray-500 font-medium leading-relaxed text-justify">
                            <p>Le voyage commence sur notre <b class="text-slate-800">Radar National</b>. Chaque point que vous voyez sur la carte n'est pas une simple icône, mais une coordonnée GPS réelle (Latitude/Longitude) certifiée par un agriculteur membre.</p>
                            <p>En cliquant sur un marqueur, vous accédez à la fiche d'identité de la parcelle : date de la dernière récolte, type de sol, et engagements nutritionnels du producteur.</p>
                            <div class="grid grid-cols-2 gap-6 pt-6">
                                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-green-50 hover:border-green-200 transition group">
                                    <h5 class="font-black uppercase text-[10px] mb-2 flex items-center gap-2">
                                        <i class="fas fa-satellite text-green-600"></i> Carte Satellite
                                    </h5>
                                    <p class="text-[10px] leading-relaxed">Visualisez l'environnement direct du champ pour vérifier la pureté de la zone.</p>
                                </div>
                                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-green-50 hover:border-green-200 transition group">
                                    <h5 class="font-black uppercase text-[10px] mb-2 flex items-center gap-2">
                                        <i class="fas fa-sliders-h text-green-600"></i> Filtre Géo
                                    </h5>
                                    <p class="text-[10px] leading-relaxed">Cherchez par commune pour réduire votre empreinte carbone et les frais de route.</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-between items-center">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Étape 1/4</span>
                            <button @click="activeStep = 2" class="btn btn-primary text-sm">
                                Étape suivante <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- STEP 2 CONTENT -->
                <div x-show="activeStep === 2" x-cloak x-transition:enter.duration.500ms.opacity.scale class="animate__animated animate__fadeInUp">
                    <div class="guide-card shadow-xl shadow-slate-100 border-l-8 border-l-amber-400" data-aos="fade-up" data-aos-delay="100">
                        <span class="text-amber-500 font-black text-[9px] uppercase tracking-[0.4em] mb-6 block leading-none">
                            <i class="fas fa-circle text-[6px] mr-2"></i> Phase Transactionnelle
                        </span>
                        <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tighter mb-8 leading-none">Paiement Local <br><span class="text-amber-500">MoMo &amp; Moov</span></h2>
                        <div class="space-y-6 text-base text-gray-500 font-medium leading-relaxed text-justify">
                            <p>Une fois votre panier composé, la validation se fait via les passerelles de paiement 100% béninoises (FedaPay / KKiaPay). Votre argent est mis en <b class="text-slate-800">séquestre sécurisé</b>.</p>
                            <p>L'agriculteur reçoit une notification instantanée et dispose de 2 heures pour confirmer la disponibilité physique de la récolte avant que le débit ne soit définitif.</p>
                            <div class="flex items-center space-x-6 pt-6 opacity-40 grayscale hover:opacity-100 transition duration-500">
                                <img src="https://upload.wikimedia.org/wikipedia/fr/e/e9/Mtn-logo-svg.svg" class="h-5" alt="MTN">
                                <div class="h-6 w-px bg-slate-200"></div>
                                <img src="https://matinlibre.com/wp-content/uploads/2024/08/moov-logo-746x420-1.jpg" class="h-5" alt="Moov">
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-between items-center">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Étape 2/4</span>
                            <div class="flex gap-3">
                                <button @click="activeStep = 1" class="btn btn-secondary text-sm">
                                    <i class="fas fa-arrow-left"></i> Précédent
                                </button>
                                <button @click="activeStep = 3" class="btn btn-primary text-sm">
                                    Étape suivante <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 3 CONTENT -->
                <div x-show="activeStep === 3" x-cloak x-transition:enter.duration.500ms.opacity.scale class="animate__animated animate__fadeInUp">
                    <div class="guide-card shadow-xl shadow-slate-100" data-aos="fade-up" data-aos-delay="200">
                        <span class="text-blue-600 font-black text-[9px] uppercase tracking-[0.4em] mb-6 block leading-none">
                            <i class="fas fa-circle text-[6px] mr-2"></i> Phase Logistique
                        </span>
                        <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tighter mb-8 leading-none">Suivi Live <br><span class="text-blue-600">Radar Sentinel</span></h2>
                        <div class="space-y-6 text-base text-gray-500 font-medium leading-relaxed text-justify">
                            <p>C'est ici que la magie opère. Dès que le livreur (Tricycle ou Moto) récupère votre colis au champ, son signal GPS est couplé à votre commande.</p>
                            <p>Vous pouvez suivre son déplacement sur la carte en temps réel. Le système calcule automatiquement l'heure d'arrivée estimée (ETA) en fonction du trafic à Cotonou, Porto-Novo ou Parakou.</p>
                            <div class="bg-blue-50 p-6 rounded-3xl border border-blue-100 flex items-center space-x-6 hover:bg-blue-100 transition">
                                <i class="fa fa-location-crosshairs text-blue-600 text-3xl animate-pulse"></i>
                                <p class="text-xs font-black text-blue-800 uppercase tracking-widest leading-relaxed">Précision du tracking : Moins de 10 mètres</p>
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-between items-center">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Étape 3/4</span>
                            <div class="flex gap-3">
                                <button @click="activeStep = 2" class="btn btn-secondary text-sm">
                                    <i class="fas fa-arrow-left"></i> Précédent
                                </button>
                                <button @click="activeStep = 4" class="btn btn-primary text-sm">
                                    Étape suivante <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 4 CONTENT -->
                <div x-show="activeStep === 4" x-cloak x-transition:enter.duration.500ms.opacity.scale class="animate__animated animate__fadeInUp">
                    <div class="guide-card shadow-xl shadow-slate-100 bg-slate-900 text-white border-none" data-aos="fade-up" data-aos-delay="300">
                        <span class="text-green-500 font-black text-[9px] uppercase tracking-[0.4em] mb-6 block leading-none">
                            <i class="fas fa-circle text-[6px] mr-2"></i> Phase Finale
                        </span>
                        <h2 class="text-4xl font-black uppercase tracking-tighter mb-8 leading-none">Validation <br><span class="text-white underline decoration-green-500 decoration-4">Par QR Code</span></h2>
                        <div class="space-y-6 text-base text-gray-400 font-medium leading-relaxed text-justify">
                            <p>À l'arrivée du livreur, vous scannez le code unique présent sur le colis via l'application mobile. Cette action confirme la réception et déclenche le transfert des fonds vers le portefeuille de l'agriculteur.</p>
                            <p>C'est notre garantie <b class="text-white">Zéro Arnaque</b> : vous ne payez réellement que lorsque le produit frais est entre vos mains.</p>
                            <div class="pt-8 flex justify-center">
                                <div class="p-4 bg-white rounded-3xl shadow-2xl hover:scale-110 transition">
                                    <i class="fa fa-qrcode text-slate-900 text-5xl"></i>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-white/10 flex justify-between items-center">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Étape 4/4</span>
                            <button @click="activeStep = 3" class="btn btn-secondary text-sm">
                                <i class="fas fa-arrow-left"></i> Précédent
                            </button>
                        </div>
                    </div>
                </div>

                <!-- SECTION FOIRE AUX QUESTIONS (EN BAS) -->
                <div class="mt-20 space-y-8" data-aos="fade-up" data-aos-delay="400">
                    <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tighter leading-none flex items-center gap-3">
                        <i class="fas fa-question-circle text-green-600"></i> Questions Fréquentes (FAQ)
                    </h3>
                    <div class="space-y-4">
                        <div class="p-6 bg-white rounded-3xl border border-slate-100 hover:shadow-lg hover:border-green-200 transition group">
                            <h5 class="text-sm font-black uppercase text-slate-800 mb-2 flex items-center gap-2">
                                <i class="fas fa-chevron-right text-green-600 text-[8px] group-hover:translate-x-1 transition"></i>
                                Les prix sont-ils négociables ?
                            </h5>
                            <p class="text-xs text-gray-500 font-medium">Non, les prix sont fixés en direct par les coopératives pour assurer un revenu décent aux paysans béninois sans intermédiaires gourmands.</p>
                        </div>
                        <div class="p-6 bg-white rounded-3xl border border-slate-100 hover:shadow-lg hover:border-green-200 transition group">
                            <h5 class="text-sm font-black uppercase text-slate-800 mb-2 flex items-center gap-2">
                                <i class="fas fa-chevron-right text-green-600 text-[8px] group-hover:translate-x-1 transition"></i>
                                Puis-je commander de nuit ?
                            </h5>
                            <p class="text-xs text-gray-500 font-medium">Vous pouvez commander 24/7, mais les collectes au champ ne se font que de 06h à 18h pour garantir la fraîcheur de la récolte du jour.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- ==========================================
         4. FOOTER
         ========================================== -->
    @include('public.partials.footer')

    <!-- ==========================================
         5. SCRIPTS
         ========================================== -->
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