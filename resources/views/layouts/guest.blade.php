<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Authentification | AgriBénin Géo Pro</title>

    <!-- FONTS PRO -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --primary: #16920c;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #ffffff; /* FOND BLANC PUR */
            overflow-x: hidden;
            /* MOTIF DE SÉCURITÉ GÉOMÉTRIQUE DISCRET */
            background-image: 
                radial-gradient(var(--slate-200) 0.5px, transparent 0.5px);
            background-size: 30px 30px;
        }

        /* L'INPUT "TRUSTY" NORMALISÉ */
        .input-trusty {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border-radius: 12px;
            border: 1px solid var(--slate-200); /* Bordure fine et nette */
            background: #f8fafc;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .input-trusty:focus {
            background: #fff;
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
        }

        .icon-container {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .btn-elite {
            background: #0f172a;
            color: white;
            padding: 14px;
            border-radius: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 11px;
            transition: all 0.3s;
            width: 100%;
        }
        .btn-elite:hover { background: var(--primary); transform: translateY(-1px); shadow: 0 10px 20px rgba(22, 146, 12, 0.2); }

        .sidebar-visual {
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.95)), 
                        url('https://i.pinimg.com/736x/73/35/a2/7335a20b1935beeb4c3efa4c1abc5e31.jpg');
            background-size: cover;
            background-position: center;
            border-right: 1px solid var(--slate-200);
        }

        .trust-card {
            background: white;
            border: 1px solid var(--slate-100);
            border-radius: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }
    </style>
</head>
<body class="antialiased">
    <div class="flex min-h-screen">
        
        <!-- COLONNE GAUCHE : STORYTELLING & TRUST (NORMALISÉE) -->
        <section class="hidden lg:flex lg:w-2/5 sidebar-visual flex-col justify-between p-12">
            <div>
                <a href="/" class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-green-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-green-200">
                        <i class="fa fa-leaf"></i>
                    </div>
                    <span class="text-xl font-black text-slate-800 tracking-tighter uppercase italic leading-none">Agro<span class="text-green-600">Bénin</span></span>
                </a>
            </div>

            <div class="space-y-6">
                <span class="text-[9px] font-black uppercase text-green-600 tracking-[0.3em] bg-green-50 px-3 py-1.5 rounded-lg border border-green-100">Réseau GDI Certifié</span>
                <h3 class="text-4xl font-black text-slate-900 leading-tight uppercase italic tracking-tighter">La Sécurité <br>par la <span class="text-green-600">Géolocalisation</span>.</h3>
                <p class="text-sm font-medium text-slate-500 italic leading-relaxed max-w-sm">
                    "Nous utilisons l'infrastructure de données géographiques pour sécuriser vos paiements et garantir l'origine de chaque récolte."
                </p>
                
                <!-- Petits indicateurs de confiance -->
                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="p-4 trust-card flex items-center space-x-3">
                        <i class="fa fa-shield-check text-green-600"></i>
                        <span class="text-[9px] font-black uppercase text-slate-400">Anti-Fraude</span>
                    </div>
                    <div class="p-4 trust-card flex items-center space-x-3">
                        <i class="fa fa-satellite text-amber-500"></i>
                        <span class="text-[9px] font-black uppercase text-slate-400">GPS Live</span>
                    </div>
                </div>
            </div>

            <div class="text-[9px] font-black uppercase text-slate-400 tracking-widest flex items-center">
                <i class="fa fa-lock mr-2"></i> Protocole APDP Bénin v4.2
            </div>
        </section>

        <!-- COLONNE DROITE : FORMULAIRE (TAILLE NORMALE) -->
        <main class="w-full lg:w-3/5 flex flex-col items-center justify-center p-8 md:p-12 bg-white relative">
            <div class="w-full max-w-md">
                <!-- On injecte le Login ou le Register ici -->
                {{ $slot }}
            </div>

            <!-- Footer Footer du formulaire -->
            <div class="absolute bottom-10 flex items-center space-x-6 opacity-30 grayscale contrast-125">
                <img src="https://www.fedapay.com/assets/img/logo.png" class="h-4">
                <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-4">
            </div>
        </main>

    </div>
</body>
</html>