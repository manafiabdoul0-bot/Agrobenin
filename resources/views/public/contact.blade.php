<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Contact | AgriBénin Géo</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Jost', sans-serif; background-color: #f8fafc; }
        .agri-text { color: #16920c; }
        
        .contact-card {
            background: white;
            border-radius: 2.5rem;
            border: 1px solid #edf2f7;
            padding: 40px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .contact-card:hover {
            border-color: #16920c;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            transform: translateY(-4px);
        }
        
        .contact-card::before {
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
        
        .contact-card:hover::before {
            opacity: 1;
            animation: gradientMove 2s ease-in-out infinite;
        }
        
        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .contact-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }
        
        .contact-card:hover .contact-icon {
            transform: scale(1.1) rotate(-5deg);
        }
        
        .icon-green { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .icon-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .icon-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .icon-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        
        .input-trusty {
            width: 100%;
            padding: 14px 18px 14px 48px;
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            font-family: 'Jost', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            color: #0f172a;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: #f8fafc;
            outline: none;
        }
        
        .input-trusty:focus {
            border-color: #16920c;
            background: white;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
            transform: translateY(-2px);
        }
        
        .input-trusty::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }
        
        .input-group {
            position: relative;
        }
        
        .icon-container {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 22px;
            text-align: center;
            z-index: 2;
        }
        
        .input-group:focus-within .icon-container {
            color: #16920c;
            transform: translateY(-50%) scale(1.1);
        }
        
        .btn {
            padding: 12px 28px;
            border-radius: 14px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
        
        .map-container {
            border-radius: 2rem;
            overflow: hidden;
            border: 4px solid #f1f5f9;
            transition: all 0.4s ease;
        }
        
        .map-container:hover {
            border-color: #16920c;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 py-5 px-6 md:px-10 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-black agri-text italic uppercase tracking-tight flex items-center gap-2">
            <i class="fas fa-leaf text-green-600"></i>AgriBénin <span class="text-slate-800">Géo</span>
        </a>
        <a href="{{ route('home') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-green-600 transition flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </header>

    <main class="max-w-6xl mx-auto py-16 px-6">
        
        <!-- TITRE -->
        <div class="text-center mb-16 fade-in-up">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.5em] text-green-600 bg-green-50 px-4 py-2 rounded-full border border-green-100 mb-4">
                <i class="fas fa-headset mr-2"></i> Support
            </span>
            <h1 class="text-5xl md:text-6xl font-black uppercase italic tracking-tighter leading-none mb-4">
                Contactez-<span class="agri-text">nous</span>
            </h1>
            <p class="text-gray-400 font-bold uppercase text-xs tracking-[0.3em] italic max-w-xl mx-auto">
                Une question ? Une réclamation ? Notre équipe est là pour vous aider.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- COLONNE GAUCHE : INFOS -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Téléphone -->
                <div class="contact-card fade-in-up delay-1" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-start gap-4">
                        <div class="contact-icon icon-green">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-black uppercase text-gray-400 tracking-wider">Téléphone</h4>
                            <p class="text-sm font-bold text-slate-800 mt-1">+(229) 01 45 20 78 76</p>
                            <p class="text-xs text-gray-400 mt-1">Lun-Ven, 8h-18h</p>
                        </div>
                    </div>
                </div>
                
                <!-- WhatsApp -->
                <div class="contact-card fade-in-up delay-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-start gap-4">
                        <div class="contact-icon" style="background: linear-gradient(135deg, #25D366, #128C7E);">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-black uppercase text-gray-400 tracking-wider">WhatsApp</h4>
                            <p class="text-sm font-bold text-slate-800 mt-1">+(229) 01 45 20 78 76</p>
                            <p class="text-xs text-gray-400 mt-1">Réponse rapide</p>
                        </div>
                    </div>
                </div>
                
                <!-- Email -->
                <div class="contact-card fade-in-up delay-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-start gap-4">
                        <div class="contact-icon icon-blue">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-black uppercase text-gray-400 tracking-wider">Email</h4>
                            <p class="text-sm font-bold text-slate-800 mt-1">support@agrobenin.bj</p>
                            <p class="text-xs text-gray-400 mt-1">Réponse sous 24h</p>
                        </div>
                    </div>
                </div>
                
                <!-- Adresse -->
                <div class="contact-card fade-in-up delay-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="flex items-start gap-4">
                        <div class="contact-icon icon-purple">
                            <i class="fas fa-map-pin"></i>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-black uppercase text-gray-400 tracking-wider">Adresse</h4>
                            <p class="text-sm font-bold text-slate-800 mt-1">Cotonou, Bénin</p>
                            <p class="text-xs text-gray-400 mt-1">Zone GDI, 01 BP 123</p>
                        </div>
                    </div>
                </div>
                
                <!-- Réseaux sociaux -->
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 fade-in-up delay-4" data-aos="fade-up" data-aos-delay="500">
                    <p class="text-[10px] font-black uppercase text-gray-400 tracking-wider text-center mb-4">Suivez-nous</p>
                    <div class="flex justify-center gap-4">
                        <a href="#" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-gray-600 hover:text-green-600 hover:shadow-lg transition border border-slate-100 hover:border-green-600">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-gray-600 hover:text-green-600 hover:shadow-lg transition border border-slate-100 hover:border-green-600">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-gray-600 hover:text-green-600 hover:shadow-lg transition border border-slate-100 hover:border-green-600">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-gray-600 hover:text-green-600 hover:shadow-lg transition border border-slate-100 hover:border-green-600">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- COLONNE DROITE : FORMULAIRE -->
            <div class="lg:col-span-2" data-aos="fade-left" data-aos-delay="200">
                <div class="bg-white rounded-[3rem] shadow-xl border border-gray-100 p-8 md:p-12">
                    <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tighter mb-2">Envoyez-nous <span class="agri-text">un message</span></h3>
                    <p class="text-sm text-gray-400 mb-6">Nous vous répondrons dans les plus brefs délais.</p>
                    
                    <form action="#" method="POST">
                        @csrf
                        
                        <!-- Nom & Email -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div class="input-group">
                                <div class="icon-container"><i class="fas fa-user"></i></div>
                                <input type="text" name="name" class="input-trusty" placeholder="Votre nom complet" required>
                            </div>
                            <div class="input-group">
                                <div class="icon-container"><i class="fas fa-envelope"></i></div>
                                <input type="email" name="email" class="input-trusty" placeholder="Votre email" required>
                            </div>
                        </div>
                        
                        <!-- Téléphone -->
                        <div class="mb-4">
                            <div class="input-group">
                                <div class="icon-container"><i class="fas fa-phone"></i></div>
                                <input type="tel" name="phone" class="input-trusty" placeholder="Votre numéro de téléphone">
                            </div>
                        </div>
                        
                        <!-- Sujet -->
                        <div class="mb-4">
                            <div class="input-group">
                                <div class="icon-container"><i class="fas fa-tag"></i></div>
                                <select name="subject" class="input-trusty" style="appearance: none; padding-right: 40px;">
                                    <option value="">Choisissez un sujet</option>
                                    <option value="commande">📦 Problème de commande</option>
                                    <option value="livraison">🚚 Suivi de livraison</option>
                                    <option value="produit">🌾 Information produit</option>
                                    <option value="partenariat">🤝 Partenariat</option>
                                    <option value="autre">📝 Autre</option>
                                </select>
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Message -->
                        <div class="mb-6">
                            <div class="input-group">
                                <div class="icon-container" style="top: 18px; transform: none;"><i class="fas fa-pencil-alt"></i></div>
                                <textarea name="message" rows="5" class="input-trusty" style="padding-top: 14px; padding-left: 48px; resize: none;" placeholder="Décrivez votre demande..."></textarea>
                            </div>
                        </div>
                        
                        <!-- Bouton -->
                        <button type="submit" class="btn btn-primary w-full text-base py-4">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                        
                        <p class="text-[10px] text-gray-400 text-center mt-4">
                            <i class="fas fa-lock text-green-600 mr-1"></i>
                            Vos données sont sécurisées et ne seront pas partagées.
                        </p>
                    </form>
                </div>
            </div>
            
        </div>
        
        <!-- CARTE MAP -->
        <div class="mt-16" data-aos="fade-up" data-aos-delay="300">
            <div class="bg-white rounded-[3rem] shadow-xl border border-gray-100 p-6">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-sm font-black text-slate-800 uppercase tracking-tighter flex items-center gap-2">
                        <i class="fas fa-map-marked-alt text-green-600"></i> Notre localisation
                    </h4>
                    <span class="text-[10px] font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full border border-green-100">
                        <i class="fas fa-satellite-dish mr-1"></i> GDI Certifié
                    </span>
                </div>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.500714840558!2d2.4183!3d6.3654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMjEnNTUuNCJOIDLCsDI1JzA1LjkiRQ!5e0!3m2!1sfr!2sbj!4v1700000000000" 
                        width="100%" 
                        height="300" 
                        style="border:0; border-radius: 1.5rem;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
        
    </main>

    <!-- FOOTER -->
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