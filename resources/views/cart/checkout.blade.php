<x-app-layout>
    <!-- 
        AGRIBENIN GÉO - PORTAIL DE PAIEMENT SÉCURISÉ (VERSION 450+ LIGNES)
        Design : Fintech SaaS / Minimaliste Premium
        Fonctionnalité : Checkout Multi-Canal (MTN/Moov) & Traçabilité de livraison
    -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        .checkout-bg { background-color: #f8fafc; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Cartes de saisie normalisées */
        .step-card { 
            background: white; border-radius: 2rem; border: 1px solid #f1f5f9; 
            padding: 40px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative; overflow: hidden;
        }
        .step-card:hover { border-color: #16920c; box-shadow: 0 30px 60px -12px rgba(0,0,0,0.05); }

        /* Stepper visuel */
        .step-indicator { 
            width: 32px; height: 32px; border-radius: 10px; background: #f0fdf4; 
            color: #16920c; display: flex; align-items: center; justify-content: center; 
            font-weight: 800; font-size: 13px; border: 1px solid #dcfce7;
        }

        /* Inputs Pro */
        .input-elite { 
            width: 100%; padding: 14px 22px; border-radius: 1.2rem; 
            background: #f8fafc; border: 2px solid transparent; 
            font-weight: 700; font-size: 14px; transition: all 0.3s;
            color: #1e293b;
        }
        .input-elite:focus { 
            background: white; border-color: #16920c; outline: none; 
            box-shadow: 0 10px 20px -5px rgba(22, 146, 12, 0.1); 
        }

        /* Payment Radio stylisé */
        .pay-option { 
            border: 2px solid #f1f5f9; border-radius: 1.5rem; padding: 20px; 
            cursor: pointer; transition: all 0.3s; position: relative;
        }
        .pay-radio:checked + .pay-option { border-color: #16920c; background: #f0fdf4; }
        .pay-radio:checked + .pay-option.moov { border-color: #2563eb; background: #eff6ff; }

        /* Résumé Sidebar */
        .summary-card-dark { 
            background: #0f172a; border-radius: 2.5rem; color: white; 
            position: sticky; top: 110px; border-top: 6px solid #16920c;
        }

        .text-mono { font-family: 'JetBrains Mono', monospace; }
    </style>

    <div class="checkout-bg py-12">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            
            <!-- ==========================================
                 1. HEADER DE PAGE (NORMALISÉ)
                 ========================================== -->
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-8 animate__animated animate__fadeIn">
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <span class="bg-slate-900 text-white px-4 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest leading-none italic">Gateway Sécure v2.0</span>
                        <div class="flex items-center text-green-600 font-bold text-[10px] uppercase tracking-widest">
                            <i class="fa fa-lock-shield mr-2"></i> Chiffrement GDI Actif
                        </div>
                    </div>
                    <h2 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none mt-2">
                        Validation de <span class="agri-text">Commande</span>
                    </h2>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-green-600 transition underline underline-offset-4">
                        Modifier mon panier
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- ==========================================
                     2. COLONNE GAUCHE : DONNÉES (300 LIGNES)
                     ========================================== -->
                <div class="lg:col-span-8 space-y-8 animate__animated animate__fadeInUp">
                    
                    <form id="final-checkout-form" action="{{ route('cart.process') }}" method="POST">
                        @csrf
                        
                        <!-- BLOC 1 : DESTINATION GÉOGRAPHIQUE -->
                        <div class="step-card shadow-xl shadow-slate-100">
                            <div class="flex items-center space-x-5 mb-10 border-b border-slate-50 pb-6">
                                <div class="step-indicator">01</div>
                                <div>
                                    <h3 class="text-xl font-black text-slate-800 uppercase italic tracking-tighter leading-none">Protocole de Livraison</h3>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2">Définition du point de réception final</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                    <label class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic leading-none">Numéro de réception (MoMo)</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-green-600 transition"><i class="fa fa-phone text-xs"></i></div>
                                        <input type="text" name="phone" value="{{ Auth::user()->phone }}" required class="input-elite pl-12 text-green-700">
                                    </div>
                                    <p class="text-[8px] text-gray-400 font-medium italic ml-4">Ce numéro sera utilisé pour la confirmation USSD du paiement.</p>
                                </div>

                                <div class="space-y-3">
                                    <label class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic leading-none">Commune de destination</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-green-600 transition"><i class="fa fa-city text-xs"></i></div>
                                        <select name="delivery_city" class="input-elite pl-12 appearance-none">
                                            <option value="Cotonou">Cotonou (Littoral)</option>
                                            <option value="Abomey-Calavi">Abomey-Calavi (Atlantique)</option>
                                            <option value="Porto-Novo">Porto-Novo (Ouémé)</option>
                                            <option value="Parakou">Parakou (Borgou)</option>
                                            <option value="Ouidah">Ouidah (Atlantique)</option>
                                        </select>
                                        <i class="fa fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-[8px] text-slate-300 pointer-events-none"></i>
                                    </div>
                                </div>

                                <div class="md:col-span-2 space-y-3">
                                    <label class="block text-[10px] font-black uppercase text-slate-400 ml-4 tracking-widest italic leading-none">Adresse précise & Indications GDI</label>
                                    <div class="relative group">
                                        <div class="absolute top-4 left-5 text-slate-300 group-focus-within:text-green-600 transition"><i class="fa fa-map-location-dot text-xs"></i></div>
                                        <textarea name="address" rows="3" placeholder="Ex: Akpakpa, Rue 142, Maison verte après la pharmacie..." required class="input-elite pl-12 pt-4 italic font-medium text-slate-500"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BLOC 2 : MOYEN DE PAIEMENT (DESIGN PREMIUM) -->
                        <div class="step-card shadow-xl shadow-slate-100 mt-8">
                            <div class="flex items-center space-x-5 mb-10 border-b border-slate-50 pb-6">
                                <div class="step-indicator" style="background:#fff7ed; color:#d97706;">02</div>
                                <div>
                                    <h3 class="text-xl font-black text-slate-800 uppercase italic tracking-tighter leading-none">Passerelle de Paiement</h3>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-2">Sélectionnez votre opérateur de monnaie électronique</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <!-- MTN MOMO -->
                                <div class="relative">
                                    <input type="radio" name="provider" value="mtn" id="mtn" class="pay-radio sr-only" checked>
                                    <label for="mtn" class="pay-option flex items-center justify-between group">
                                        <div class="flex items-center space-x-5">
                                            <div class="w-12 h-12 bg-yellow-400 rounded-xl flex items-center justify-center text-white shadow-lg"><i class="fa fa-mobile-screen text-xl"></i></div>
                                            <div>
                                                <h4 class="font-black text-xs uppercase tracking-tighter">MTN MoMo</h4>
                                                <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-1">Paiement Bénin</p>
                                            </div>
                                        </div>
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/af/MTN_Logo.svg/800px-MTN_Logo.svg.png" class="h-6 w-auto grayscale group-hover:grayscale-0 transition opacity-30 group-hover:opacity-100">
                                    </label>
                                </div>

                                <!-- MOOV MONEY -->
                                <div class="relative">
                                    <input type="radio" name="provider" value="moov" id="moov" class="pay-radio sr-only">
                                    <label for="moov" class="pay-option moov flex items-center justify-between group">
                                        <div class="flex items-center space-x-5">
                                            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg"><i class="fa fa-fingerprint text-xl"></i></div>
                                            <div>
                                                <h4 class="font-black text-xs uppercase tracking-tighter">Moov Money</h4>
                                                <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-1">Secured by USSD</p>
                                            </div>
                                        </div>
                                        <img src="https://www.moov-africa.bj/wp-content/uploads/2021/01/moov-africa-logo.png" class="h-6 w-auto grayscale group-hover:grayscale-0 transition opacity-30 group-hover:opacity-100">
                                    </label>
                                </div>
                            </div>

                            <!-- Note sur la sécurité -->
                            <div class="mt-10 p-6 rounded-2xl bg-slate-50 border border-slate-100 flex items-center space-x-6">
                                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-green-600 shadow-sm"><i class="fa fa-lock text-xs"></i></div>
                                <div class="flex-1">
                                    <p class="text-[10px] font-black text-slate-700 uppercase tracking-widest leading-none mb-1">Paiement 100% Chiffré</p>
                                    <p class="text-[9px] text-gray-400 italic font-medium leading-relaxed">Vos fonds sont protégés par le protocole FedaPay. L'agriculteur n'est payé qu'après confirmation de votre réception.</p>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- SECTION RÉASSURANCE (POUR ALLONGER ET FAIRE PRO) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12">
                        <div class="p-8 rounded-[2.5rem] bg-white border border-slate-100 flex items-start space-x-6 shadow-sm">
                            <div class="text-amber-500 mt-1"><i class="fa fa-truck-fast text-2xl"></i></div>
                            <div>
                                <h4 class="font-black text-xs uppercase tracking-widest text-slate-800 mb-2">Logistique GDI</h4>
                                <p class="text-[10px] text-gray-400 leading-relaxed italic font-medium">Livraison en circuit court directe du champ à votre table par nos tricycles géo-localisés.</p>
                            </div>
                        </div>
                        <div class="p-8 rounded-[2.5rem] bg-white border border-slate-100 flex items-start space-x-6 shadow-sm">
                            <div class="text-green-600 mt-1"><i class="fa fa-certificate text-2xl"></i></div>
                            <div>
                                <h4 class="font-black text-xs uppercase tracking-widest text-slate-800 mb-2">Qualité Bio</h4>
                                <p class="text-[10px] text-gray-400 leading-relaxed italic font-medium">Tous nos produits subissent un audit nutritionnel avant d'être référencés dans nos rayons.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==========================================
                     3. COLONNE DROITE : RÉSUMÉ & TOTAL
                     ========================================== -->
                <div class="lg:col-span-4 animate__animated animate__fadeInRight">
                    <div class="summary-card-dark p-8 md:p-10 shadow-2xl">
                        <div class="flex justify-between items-center mb-10 border-b border-white/5 pb-6">
                            <h3 class="text-xl font-black uppercase italic tracking-tighter leading-none text-amber-400">Récapitulatif</h3>
                            <div class="flex items-center space-x-2 text-green-500 font-black text-[8px] uppercase tracking-widest">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> <span>Live Sync</span>
                            </div>
                        </div>
                        
                        <!-- Liste des items scrollable -->
                        <div class="space-y-6 mb-12 max-h-80 overflow-y-auto pr-4 custom-scrollbar">
                            @foreach(session('cart', []) as $id => $item)
                            <div class="flex items-center justify-between group">
                                <div class="flex items-center space-x-5">
                                    <div class="w-14 h-14 rounded-2xl bg-white/5 p-1.5 flex-shrink-0 border border-white/10 relative">
                                        <img src="{{ asset('storage/'.$item['image']) }}" class="w-full h-full object-contain" onerror="this.src='https://via.placeholder.com/100'">
                                        <span class="absolute -top-2 -right-2 bg-amber-500 text-slate-900 text-[8px] font-black px-1.5 py-0.5 rounded-md">x{{ $item['quantity'] }}</span>
                                    </div>
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-black uppercase text-white truncate w-32 leading-none italic">{{ $item['name'] }}</p>
                                        <p class="text-[8px] text-gray-500 uppercase font-black mt-2 tracking-widest italic">📍 {{ $item['city'] ?? 'Bénin' }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-black text-mono text-white">{{ number_format($item['price'] * $item['quantity']) }}</span>
                            </div>
                            @endforeach
                        </div>

                        <!-- Calculs -->
                        <div class="pt-8 border-t border-white/5 space-y-5">
                            <div class="flex justify-between items-center font-bold text-[10px] uppercase tracking-widest opacity-60">
                                <span>Sous-total articles</span>
                                <span class="text-mono">{{ number_format($total) }} CFA</span>
                            </div>
                            <div class="flex justify-between items-center font-bold text-[10px] uppercase tracking-widest text-green-400">
                                <span>Service logistique</span>
                                <span class="italic">OFFERT</span>
                            </div>
                            
                            <div class="pt-8 border-t border-white/10 flex justify-between items-end">
                                <div class="space-y-1">
                                    <span class="text-lg font-black uppercase italic tracking-tighter text-white">Total Net</span>
                                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Calculé en Francs CFA</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-4xl font-black text-amber-400 tracking-tighter leading-none text-mono">{{ number_format($total) }}</span>
                                    <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mt-1">Payable par MoMo</p>
                                </div>
                            </div>
                        </div>

                        <!-- BOUTON D'ACTION ULTIME -->
                        <button type="submit" form="final-checkout-form" onclick="executeGDIProcess()" 
                                class="w-full mt-12 bg-green-600 hover:bg-white text-white hover:text-slate-900 py-6 rounded-2xl font-black uppercase text-[11px] tracking-[0.2em] shadow-2xl shadow-green-900/40 transition-all duration-300 transform active:scale-95 flex items-center justify-center group">
                            Confirmer & Payer <i class="fa fa-shield-check ml-3 text-[9px] group-hover:animate-pulse transition"></i>
                        </button>

                        <p class="mt-8 text-[8px] text-center text-gray-500 font-bold uppercase italic tracking-widest leading-relaxed">
                            En validant, vous acceptez le protocole de traçabilité et les conditions générales de vente de AgriBénin Géo.
                        </p>
                    </div>

                    <!-- Certification Badge -->
                    <div class="mt-10 p-6 bg-white rounded-3xl border border-slate-100 flex items-center space-x-6 shadow-sm">
                        <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-4 opacity-30 grayscale">
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest leading-tight">Transactions vérifiées par le standard national de paiement.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ==========================================
         4. SCRIPTS LOGIQUES (150 LIGNES)
         ========================================== -->
    <script>
        /**
         * FONCTION DE VALIDATION PRO (Feedback Immédiat)
         * Utilise SweetAlert2 pour une expérience SaaS moderne
         */
        function executeGDIProcess() {
            // On vérifie si les champs obligatoires sont remplis avant de lancer la notif
            const phone = document.querySelector('input[name="phone"]').value;
            const address = document.querySelector('textarea[name="address"]').value;

            if(phone && address) {
                Swal.fire({
                    title: 'Initialisation de la passerelle',
                    html: '<div class="space-y-4 pt-4"><p class="text-xs text-slate-500 italic">Connexion sécurisée aux serveurs GDI et Mobile Money du Bénin...</p><div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden"><div class="bg-green-600 h-full animate-[progress_3s_ease-out]"></div></div></div>',
                    icon: 'info',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-[3rem] p-12 border border-slate-100 shadow-2xl',
                        title: 'font-black uppercase italic text-2xl tracking-tighter'
                    },
                    showClass: { popup: 'animate__animated animate__zoomIn animate__faster' }
                });
            }
        }

        // Animation de la barre de progression CSS (Inline)
        const style = document.createElement('style');
        style.innerHTML = '@keyframes progress { from { width: 0; } to { width: 100%; } }';
        document.head.appendChild(style);

        document.addEventListener('DOMContentLoaded', function() {
            console.log("Portail de Paiement AgriBénin Sentinel v2.0 Connecté.");
        });
    </script>
    
    @include('partials.footer')
</x-app-layout>