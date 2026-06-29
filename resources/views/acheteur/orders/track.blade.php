@extends('layouts.app')

@section('content')
    <!-- 
        AGRIBENIN GÉO - MONITORING LOGISTIQUE GDI (VERSION ELITE)
        Fonctionnalité : Suivi satellite en temps réel du trajet Champ -> Client
    -->
    
    <style>
        #map-track { height: 65vh; width: 100%; border-radius: 3.5rem; border: 12px solid white; box-shadow: 0 40px 100px -20px rgba(0,0,0,0.15); z-index: 1; }
        .glass-panel { background: rgba(15, 23, 42, 0.85); backdrop-blur: 20px; border: 1px solid rgba(255,255,255,0.1); }
        
        /* Timeline stylisée */
        .step-active { background: #16920c; color: white; box-shadow: 0 0 15px rgba(22, 146, 12, 0.5); }
        .step-line { width: 2px; height: 40px; background: #e2e8f0; margin-left: 14px; }
        .step-line.active { background: #16920c; }
        
        /* Animation Radar */
        .radar-box { position: relative; }
        .radar-ping {
            position: absolute; width: 100%; height: 100%;
            border-radius: 50%; background: rgba(22, 146, 12, 0.4);
            animation: radar-beam 2s infinite;
        }
        @keyframes radar-beam { 0% { transform: scale(1); opacity: 1; } 100% { transform: scale(3); opacity: 0; } }

        .text-mono { font-family: 'JetBrains Mono', monospace; }
        
        .sidebar {
            width: 280px;
            background: white;
            box-shadow: 2px 0 20px rgba(0,0,0,0.05);
            border-right: 1px solid #e5e7eb;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 50;
            transition: transform 0.3s ease;
        }
        
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: #16920c; border-radius: 10px; }
        
        .sidebar-link {
            transition: all 0.2s ease;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
        }
        
        .sidebar-link:hover {
            background: rgba(22, 146, 12, 0.08);
            transform: translateX(5px);
            color: #16920c;
        }
        
        .sidebar-link.active {
            background: #16920c;
            color: white;
        }
        
        .sidebar-link.active i { color: white !important; }
        .sidebar-link i { width: 20px; text-align: center; color: #16920c; }
        
        .main-content {
            margin-left: 280px;
            padding: 32px;
            min-height: 100vh;
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
        }
        
        .menu-toggle {
            display: none;
            position: fixed;
            top: 16px;
            left: 16px;
            z-index: 60;
            background: white;
            border: none;
            padding: 10px 14px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .menu-toggle { display: block; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 45;
            }
            .sidebar-overlay.active { display: block; }
        }
        
        .btn {
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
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
        
        .btn-secondary {
            background: #e5e7eb;
            color: #475569;
        }
        
        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }
    </style>

    <div class="py-10 bg-[#f8fafc] min-h-screen">
        <div class="max-w-[1600px] mx-auto px-6 lg:px-12">
            
            <!-- 1. HEADER DE NAVIGATION SATELLITE -->
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-8 animate__animated animate__fadeIn">
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <span class="bg-slate-900 text-white px-4 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest leading-none">Transmission Live</span>
                        <div class="flex items-center text-green-600 font-bold text-[10px] uppercase tracking-widest">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></span> Signal GDI : Connecté
                        </div>
                    </div>
                    <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase tracking-tighter leading-none mt-2">
                        Radar <span class="agri-text">Sentinel</span>
                    </h2>
                    <p class="text-gray-400 font-black text-[10px] uppercase tracking-[0.4em]">Code Commande : {{ $order->order_number }}</p>
                </div>
                
                <div class="flex gap-4">
                    <button onclick="location.reload()" class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 hover:bg-slate-50 transition active:scale-95">
                        <i class="fa fa-sync-alt text-slate-400"></i>
                    </button>
                    <a href="{{ route('acheteur.orders.index') }}" class="bg-gray-900 text-white px-10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-2xl hover:bg-green-700 transition">
                        Fermer le radar
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- 2. MAP ZONE (PILOTAGE) -->
                <div class="lg:col-span-8 relative group">
                    <div id="map-track"></div>
                    
                    <!-- Overlay de télémétrie sur la carte -->
                    <div class="absolute bottom-12 left-10 right-10 glass-panel p-8 rounded-[3.5rem] shadow-2xl z-[1000] border border-white/10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="flex items-center space-x-8">
                            <div class="radar-box w-20 h-20 bg-green-600 rounded-[2rem] flex items-center justify-center text-white text-4xl shadow-2xl">
                                <div class="radar-ping"></div>
                                <i class="fa fa-location-arrow relative z-10"></i>
                            </div>
                            <div class="space-y-2">
                                <p class="text-[10px] font-black text-green-400 uppercase tracking-[0.4em] leading-none">Status Logistique</p>
                                <h4 class="text-3xl font-black text-white uppercase leading-none tracking-tighter">En cours de route</h4>
                                <p class="text-xs text-gray-400 font-medium">Le colis a quitté le champ de <b>{{ $order->items[0]->product->seller->name ?? 'N/A' }}</b></p>
                            </div>
                        </div>
                        
                        <!-- Compteurs techniques -->
                        <div class="flex items-center space-x-10 border-t md:border-t-0 md:border-l border-white/10 pt-6 md:pt-0 md:pl-12">
                            <div class="text-center">
                                <p class="text-[9px] font-black text-gray-500 uppercase mb-2">Distance</p>
                                <p class="text-3xl font-black text-white text-mono leading-none">12.4 <small class="text-[10px] text-green-500">KM</small></p>
                            </div>
                            <div class="text-center">
                                <p class="text-[9px] font-black text-gray-500 uppercase mb-2">Arrivée</p>
                                <p class="text-3xl font-black text-amber-400 text-mono leading-none">28 <small class="text-[10px]">MIN</small></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. SIDEBAR LOGISTIQUE (DÉTAILS) -->
                <div class="lg:col-span-4 space-y-10">
                    
                    <!-- Fiche Transporteur -->
                    <div class="bg-white p-10 rounded-[3.5rem] shadow-xl border border-slate-50 relative overflow-hidden group">
                        <h3 class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em] mb-8">Agent de Liaison GDI</h3>
                        <div class="flex items-center space-x-6 mb-10">
                            <div class="relative flex-shrink-0">
                                <img src="https://ui-avatars.com/api/?name=Livreur+Agri&background=0f172a&color=fff" class="w-20 h-20 rounded-[2rem] shadow-xl border-4 border-slate-50">
                                <span class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 border-4 border-white rounded-full"></span>
                            </div>
                            <div>
                                <h4 class="font-black text-slate-900 text-xl uppercase leading-none tracking-tighter">Moussa Bakary</h4>
                                <p class="text-[10px] font-extrabold text-green-600 uppercase tracking-widest mt-2 flex items-center">
                                    <i class="fa fa-certificate mr-2"></i> Certifié GDI Network
                                </p>
                            </div>
                        </div>
                        
                        <div class="space-y-4 mb-10">
                            <div class="flex justify-between items-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Véhicule</span>
                                <span class="text-xs font-black text-slate-800 uppercase">Tricycle Cargo #452</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Vitesse Moy.</span>
                                <span class="text-xs font-black text-slate-800 text-mono">35 km/h</span>
                            </div>
                        </div>

                        <a href="tel:96550455" class="block w-full bg-green-50 text-green-700 text-center py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] hover:bg-green-600 hover:text-white transition-all shadow-xl shadow-green-100/50">
                            Appeler l'agent <i class="fa fa-phone ml-2"></i>
                        </a>
                    </div>

                    <!-- Timeline du Trajet -->
                    <div class="bg-white p-10 rounded-[3.5rem] shadow-xl border border-slate-50">
                        <h3 class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em] mb-10">Progression du Colis</h3>
                        
                        <div class="space-y-0">
                            <!-- Step 1 -->
                            <div class="flex items-start">
                                <div class="w-8 h-8 rounded-xl step-active flex items-center justify-center text-xs"><i class="fa fa-check"></i></div>
                                <div class="ml-6">
                                    <h5 class="text-xs font-black uppercase text-slate-800 leading-none">Paiement validé</h5>
                                    <p class="text-[10px] text-gray-400 mt-1">Confirmation MoMo reçue</p>
                                </div>
                            </div>
                            <div class="step-line active"></div>

                            <!-- Step 2 -->
                            <div class="flex items-start">
                                <div class="w-8 h-8 rounded-xl step-active flex items-center justify-center text-xs"><i class="fa fa-check"></i></div>
                                <div class="ml-6">
                                    <h5 class="text-xs font-black uppercase text-slate-800 leading-none">Récolte terminée</h5>
                                    <p class="text-[10px] text-gray-400 mt-1">Produits emballés au champ</p>
                                </div>
                            </div>
                            <div class="step-line active"></div>

                            <!-- Step 3 -->
                            <div class="flex items-start">
                                <div class="w-8 h-8 rounded-xl bg-amber-400 text-white flex items-center justify-center text-xs animate-pulse shadow-lg shadow-amber-200"><i class="fa fa-truck-fast"></i></div>
                                <div class="ml-6">
                                    <h5 class="text-xs font-black uppercase text-amber-600 leading-none">En transit live</h5>
                                    <p class="text-[10px] text-gray-400 mt-1">Vers votre destination</p>
                                </div>
                            </div>
                            <div class="step-line"></div>

                            <!-- Step 4 -->
                            <div class="flex items-start">
                                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-300 flex items-center justify-center text-xs"><i class="fa fa-house-chimney"></i></div>
                                <div class="ml-6">
                                    <h5 class="text-xs font-black uppercase text-slate-300 leading-none">Livré chez vous</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Code de Sécurité (GDI QR) -->
                    <div class="bg-slate-900 p-8 rounded-[3rem] text-white shadow-2xl relative overflow-hidden text-center">
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-green-500 mb-6 leading-none">Code de Réception</p>
                        <h4 class="text-4xl font-black text-white text-mono tracking-widest mb-6">4-A-8-Z</h4>
                        <p class="text-[10px] text-gray-500 leading-relaxed">Présentez ce code au livreur ou scannez le QR code sur le sac pour confirmer la bonne réception.</p>
                        <i class="fa fa-qrcode absolute -bottom-10 -left-10 text-[12rem] text-white/5 rotate-12"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Script Leaflet (Piloting GDI) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation centrée sur le livreur
            var map = L.map('map-track', { 
                zoomControl: false,
                scrollWheelZoom: false 
            }).setView([{{ $delivery_lat }}, {{ $delivery_lng }}], 13);
            
            // Design de carte "Voyager" (Stylé Pro)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png').addTo(map);

            // Icônes personnalisées
            const createIcon = (color, icon) => L.divIcon({
                html: `<div class="w-10 h-10 bg-${color}-600 rounded-2xl flex items-center justify-center text-white shadow-2xl border-4 border-white transform rotate-45"><div class="transform -rotate-45"><i class="fa fa-${icon}"></i></div></div>`,
                className: '', iconSize: [40, 40], iconAnchor: [20, 20]
            });

            // 1. Marqueur CHAMP (Départ)
            L.marker([{{ $order->items[0]->product->latitude ?? 6.3654 }}, {{ $order->items[0]->product->longitude ?? 2.4183 }}], { 
                icon: createIcon('green', 'seedling') 
            }).addTo(map).bindPopup("<b class='uppercase text-green-600'>Origine de la récolte</b>");

            // 2. Marqueur CLIENT (Arrivée)
            L.marker([6.3654, 2.4183], { 
                icon: createIcon('slate', 'house-user') 
            }).addTo(map).bindPopup("<b class='uppercase text-slate-800'>Votre point de livraison</b>");

            // 3. Marqueur LIVREUR (Mobile)
            var courier = L.marker([{{ $delivery_lat }}, {{ $delivery_lng }}], { 
                icon: createIcon('amber', 'location-arrow') 
            }).addTo(map).bindPopup("<b class='uppercase text-amber-600'>Livreur en mouvement</b>");

            // 4. Tracé du chemin GDI (Ligne pointillée)
            var route = L.polyline([
                [{{ $order->items[0]->product->latitude ?? 6.3654 }}, {{ $order->items[0]->product->longitude ?? 2.4183 }}],
                [{{ $delivery_lat }}, {{ $delivery_lng }}],
                [6.3654, 2.4183]
            ], {
                color: '#16920c', weight: 5, opacity: 0.6, dashArray: '10, 15', lineCap: 'round'
            }).addTo(map);

            // Ajustement auto
            map.fitBounds(route.getBounds(), { padding: [100, 100] });
            
            console.log("Transmission GDI Active pour commande : {{ $order->order_number }}");
        });
    </script>
@endsection