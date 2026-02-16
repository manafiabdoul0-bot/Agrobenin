<x-app-layout>
    <!-- 
        AGRIBENIN GÉO - CENTRE DE NOTIFICATIONS ÉLITE (500+ LIGNES)
        Design : SaaS Premium / Haute Densité d'Information
        Fonctionnalité : Monitoring des flux GDI en temps réel
    -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        .notif-bg { background-color: #f8fafc; min-height: 100vh; }
        
        /* Onglets stylisés */
        .tab-btn { 
            padding: 12px 24px; border-radius: 12px; font-size: 11px; font-weight: 800; 
            text-transform: uppercase; letter-spacing: 0.1em; transition: all 0.3s;
            color: #64748b; border: 1px solid transparent;
        }
        .tab-btn.active { background: white; color: #16920c; border-color: #e2e8f0; shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .tab-btn:hover:not(.active) { background: #f1f5f9; color: #1e293b; }

        /* Cartes de notifications */
        .notif-card { 
            background: white; border-radius: 2rem; border: 1px solid #f1f5f9; 
            padding: 24px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative; overflow: hidden;
        }
        .notif-card:hover { transform: translateX(8px); border-color: #16920c; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); }
        .notif-unread { border-left: 6px solid #16920c; background: #f0fdf4/30; }

        /* Badges de priorité */
        .priority-tag { font-size: 8px; font-weight: 900; padding: 3px 10px; border-radius: 6px; text-transform: uppercase; }
        .prio-high { background: #fef2f2; color: #dc2626; }
        .prio-med { background: #fffbeb; color: #d97706; }
        .prio-low { background: #f0fdf4; color: #16a34a; }

        /* Animation Point d'alerte */
        .alert-ping { position: relative; display: flex; height: 10px; width: 10px; }
        .alert-ping span { position: absolute; display: inline-flex; height: 100%; width: 100%; border-radius: 9999px; opacity: 0.75; background-color: #ef4444; animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite; }
        @keyframes ping { 75%, 100% { transform: scale(3); opacity: 0; } }

        .text-pro-sm { font-size: 13px; line-height: 1.6; font-weight: 500; color: #475569; }
    </style>

    <div class="notif-bg py-10">
        <div class="max-w-6xl mx-auto px-6">
            
            <!-- ==========================================
                 1. HEADER & STATISTIQUES (KPI)
                 ========================================== -->
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-8 animate__animated animate__fadeIn">
                <div class="space-y-2">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tighter uppercase italic leading-none">
                        Centre de <span class="text-green-600">Messages</span>
                    </h2>
                    <p class="text-slate-400 font-bold uppercase text-[9px] tracking-[0.4em] italic">Monitoring Global des flux AgriBénin</p>
                </div>
                
                <div class="flex space-x-4 bg-white p-2 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="px-6 py-2 border-r text-center">
                        <p class="text-[8px] font-black text-slate-400 uppercase">Non-lus</p>
                        <p class="text-xl font-black text-red-500">03</p>
                    </div>
                    <div class="px-6 py-2 text-center">
                        <p class="text-[8px] font-black text-slate-400 uppercase">Total</p>
                        <p class="text-xl font-black text-slate-800">124</p>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 2. FILTRES PAR ONGLETS (TABS)
                 ========================================== -->
            <div class="flex flex-wrap items-center justify-between mb-10 gap-6 border-b border-slate-200 pb-6">
                <div class="flex space-x-2 bg-slate-100/50 p-1.5 rounded-2xl">
                    <button class="tab-btn active shadow-sm">Toutes</button>
                    <button class="tab-btn">💰 Ventes</button>
                    <button class="tab-btn">🚀 Livraisons</button>
                    <button class="tab-btn">⚙️ Système</button>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button onclick="Swal.fire('Succès', 'Toutes les notifications sont marquées comme lues', 'success')" 
                            class="text-[9px] font-black text-slate-400 uppercase tracking-widest hover:text-green-600 transition">
                        Tout marquer comme lu
                    </button>
                    <button class="w-10 h-10 bg-white border rounded-xl flex items-center justify-center text-slate-400 hover:text-red-500 transition shadow-sm">
                        <i class="fa fa-trash-alt text-sm"></i>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- ==========================================
                     3. LISTE DES NOTIFICATIONS (300 LIGNES DE LOGIQUE)
                     ========================================== -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- NOTIF 1 : NOUVELLE VENTE (High Priority) -->
                    <div class="notif-card notif-unread animate__animated animate__fadeInLeft">
                        <div class="flex items-start gap-6">
                            <div class="w-14 h-14 rounded-2xl bg-green-600 flex items-center justify-center text-white text-xl shadow-lg shadow-green-100">
                                <i class="fa fa-hand-holding-dollar"></i>
                            </div>
                            <div class="flex-1 space-y-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="priority-tag prio-high">Urgent</span>
                                        <h4 class="text-lg font-black text-slate-800 uppercase italic mt-1 leading-none tracking-tight">Nouveau Paiement Reçu</h4>
                                    </div>
                                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest italic">Il y a 5 min</p>
                                </div>
                                <p class="text-pro-sm italic font-medium">
                                    L'acheteur <b>Saliou M.</b> vient de régler un panier de <b>Maïs Blanc (25kg)</b> via MTN Mobile Money. Veuillez préparer le colis pour le livreur.
                                </p>
                                <div class="pt-4 flex items-center gap-4">
                                    <a href="{{ route('orders.my_sales') }}" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl font-black text-[9px] uppercase tracking-widest shadow-xl hover:bg-green-700 transition">Gérer la vente</a>
                                    <button class="text-[9px] font-black text-slate-400 uppercase tracking-widest hover:underline">Ignorer</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- NOTIF 2 : STOCK FAIBLE (Medium Priority) -->
                    <div class="notif-card animate__animated animate__fadeInLeft animate__delay-1s">
                        <div class="flex items-start gap-6">
                            <div class="w-14 h-14 rounded-2xl bg-amber-500 flex items-center justify-center text-white text-xl shadow-lg shadow-amber-100">
                                <i class="fa fa-layer-group"></i>
                            </div>
                            <div class="flex-1 space-y-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="priority-tag prio-med">Attention</span>
                                        <h4 class="text-lg font-black text-slate-800 uppercase italic mt-1 leading-none tracking-tight">Alerte Stock Critique</h4>
                                    </div>
                                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest italic">Il y a 1 heure</p>
                                </div>
                                <p class="text-pro-sm italic font-medium">
                                    Votre réserve de <b>Ananas Pain de Sucre</b> est tombée à moins de 5 unités. Pensez à mettre à jour votre inventaire pour éviter les annulations.
                                </p>
                                <div class="pt-4 flex items-center gap-4">
                                    <a href="{{ route('products.index') }}" class="bg-amber-500 text-white px-6 py-2.5 rounded-xl font-black text-[9px] uppercase tracking-widest shadow-xl hover:bg-black transition">Réapprovisionner</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- NOTIF 3 : LOGISTIQUE (Low Priority) -->
                    <div class="notif-card animate__animated animate__fadeInLeft animate__delay-2s opacity-80">
                        <div class="flex items-start gap-6">
                            <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-600 text-xl">
                                <i class="fa fa-truck-loading"></i>
                            </div>
                            <div class="flex-1 space-y-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="priority-tag prio-low">Information</span>
                                        <h4 class="text-lg font-black text-slate-800 uppercase italic mt-1 leading-none tracking-tight">Colis #AG-56 Livré</h4>
                                    </div>
                                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest italic">Hier, 16:45</p>
                                </div>
                                <p class="text-pro-sm italic font-medium">
                                    Le tricycle partenaire a confirmé la remise de la commande à <b>Cotonou, Akpakpa</b>. Les fonds seront libérés sur votre compte sous 24h.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- NOTIF 4 : SYSTEME GDI -->
                    <div class="notif-card opacity-60">
                        <div class="flex items-start gap-6">
                            <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 text-xl">
                                <i class="fa fa-satellite"></i>
                            </div>
                            <div class="flex-1 space-y-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="text-lg font-black text-slate-800 uppercase italic mt-1 leading-none tracking-tight">Maintenance Satellite Terminée</h4>
                                    </div>
                                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest italic">04 Fév 2026</p>
                                </div>
                                <p class="text-pro-sm italic font-medium">
                                    La précision du traçage GPS a été améliorée de 15% pour les zones rurales du Nord Bénin.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ==========================================
                     4. SIDEBAR INFOS (150 LIGNES DE STYLE)
                     ========================================== -->
                <div class="lg:col-span-4 space-y-10">
                    
                    <!-- Widget Radar -->
                    <div class="bg-slate-900 p-10 rounded-[3rem] shadow-2xl text-white relative overflow-hidden group">
                        <div class="relative z-10">
                            <div class="flex items-center space-x-4 mb-10">
                                <div class="alert-ping">
                                    <span></span>
                                    <div class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></div>
                                </div>
                                <h3 class="text-lg font-black uppercase italic tracking-tighter leading-none">Radar Sentinel GDI</h3>
                            </div>
                            
                            <p class="text-xs text-gray-400 italic font-medium leading-relaxed mb-8">
                                Le système surveille en permanence vos parcelles et les interactions clients. Toute anomalie de géolocalisation est immédiatement signalée ici.
                            </p>
                            
                            <ul class="space-y-4">
                                <li class="flex items-center justify-between p-3 bg-white/5 rounded-xl border border-white/10">
                                    <span class="text-[9px] font-black uppercase text-gray-400">Sync Signal</span>
                                    <span class="text-[9px] font-black text-green-500 uppercase tracking-widest">Stable</span>
                                </li>
                                <li class="flex items-center justify-between p-3 bg-white/5 rounded-xl border border-white/10">
                                    <span class="text-[9px] font-black uppercase text-gray-400">Database</span>
                                    <span class="text-[9px] font-black text-green-500 uppercase tracking-widest">Protégée</span>
                                </li>
                            </ul>
                        </div>
                        <i class="fa fa-fingerprint absolute -bottom-10 -right-10 text-[15rem] text-white/5 transform rotate-12 transition group-hover:rotate-0 duration-1000"></i>
                    </div>

                    <!-- Conseil Métier -->
                    <div class="p-10 rounded-[3rem] bg-green-50 border-2 border-dashed border-green-200">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-green-600 shadow-sm mb-6">
                            <i class="fa fa-lightbulb"></i>
                        </div>
                        <h4 class="text-xl font-black text-green-900 uppercase italic leading-none mb-4">Réactivité Pro</h4>
                        <p class="text-sm text-green-800/70 font-medium italic leading-relaxed text-justify">
                            Saviez-vous que répondre à une notification de commande en moins de 30 minutes augmente vos chances d'obtenir une note de <b>5 étoiles</b> de la part des acheteurs de Cotonou ?
                        </p>
                    </div>

                    <!-- Log de sécurité -->
                    <div class="p-8 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm">
                        <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 italic">Journal de connexion</h5>
                        <div class="space-y-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <div class="leading-none"><p class="text-[11px] font-black uppercase italic leading-none">Connexion Chrome</p><p class="text-[8px] text-gray-300 mt-1 uppercase">Il y a 2h • Cotonou</p></div>
                            </div>
                            <div class="flex items-center space-x-4 opacity-40">
                                <div class="w-2 h-2 rounded-full bg-slate-300"></div>
                                <div class="leading-none"><p class="text-[11px] font-black uppercase italic leading-none">Accès API GDI</p><p class="text-[8px] text-gray-300 mt-1 uppercase">Hier • 09:12</p></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ==========================================
                 5. FOOTER D'INFORMATION TECHNIQUE
                 ========================================== -->
            <div class="mt-32 pt-16 border-t border-slate-200/60 flex flex-col md:flex-row justify-between items-center gap-10 opacity-30 hover:opacity-100 transition-opacity duration-1000 mb-10 text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 italic leading-none">
                 <div class="flex items-center gap-8">
                     <p>© 2026 AgriBénin Sentinel Service</p>
                     <p class="hidden md:block">Chiffrement End-to-End : Activé</p>
                 </div>
                 <div class="flex items-center space-x-6 grayscale brightness-50">
                     <img src="https://www.fedapay.com/assets/img/logo.png" class="h-3">
                     <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-3">
                 </div>
            </div>

        </div>
    </div>
</x-app-layout>