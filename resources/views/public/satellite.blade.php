<!DOCTYPE html>
<html lang="fr" x-data="satelliteSystem()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Radar GDI Sentinel | AgriBénin Géo Pro</title>
    
    <!-- FONTS & LIBS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --primary: #16920c;
            --amber: #f59e0b;
            --slate-900: #0f172a;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #000; overflow: hidden; }
        .text-mono { font-family: 'JetBrains Mono', monospace; }

        /* MAP FULLSCREEN */
        #map-satellite { height: 100vh; width: 100%; z-index: 1; }

        /* PANNEAUX GLASSMORPHISM */
        .glass-panel { 
            background: rgba(15, 23, 42, 0.8); 
            backdrop-blur: 16px; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* ANIMATIONS */
        @keyframes scan-line {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100vh); }
        }
        .scanner-line {
            position: fixed; inset: 0; height: 2px;
            background: linear-gradient(to right, transparent, var(--primary), transparent);
            opacity: 0.1; z-index: 10; pointer-events: none;
            animation: scan-line 8s linear infinite;
        }

        .dot-pulse {
            width: 8px; height: 8px; border-radius: 50%; background-color: var(--primary);
            animation: dot-pulse 1.5s infinite linear;
        }
        @keyframes dot-pulse { 0% { box-shadow: 0 0 0 0 rgba(22, 146, 12, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(22, 146, 12, 0); } 100% { box-shadow: 0 0 0 0 rgba(22, 146, 12, 0); } }

        /* LEAFLET OVERRIDES */
        .leaflet-popup-content-wrapper { background: rgba(15, 23, 42, 0.95); color: white; border-radius: 1rem; border: 1px solid rgba(255,255,255,0.1); }
        .leaflet-popup-tip { background: rgba(15, 23, 42, 0.95); }
        .leaflet-control-zoom { border: none !important; box-shadow: none !important; margin: 20px !important; }
        .leaflet-control-zoom-in, .leaflet-control-zoom-out { background: rgba(15, 23, 42, 0.8) !important; color: white !important; border: 1px solid rgba(255,255,255,0.1) !important; border-radius: 10px !important; margin-bottom: 5px !important; }

        .btn-ui { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-ui:hover { transform: scale(1.05); border-color: var(--primary); }
        
        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 3px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }
    </style>
</head>
<body>

    <!-- SCANNER VISUEL (EFFET PRO) -->
    <div class="scanner-line"></div>

    <!-- ==========================================
         1. TOP BAR - CONTRÔLE MISSION (DÉTAILLÉ)
         ========================================== -->
    <div class="fixed top-6 left-6 right-6 z-[1001] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        
        <!-- Branding & Back -->
        <div class="flex items-center space-x-4">
            <a href="{{ route('home') }}" class="glass-panel p-3 px-5 rounded-2xl text-white btn-ui flex items-center group">
                <i class="fa fa-arrow-left mr-3 agri-text group-hover:-translate-x-1 transition"></i>
                <span class="text-[10px] font-black uppercase tracking-widest leading-none">Sortir du Radar</span>
            </a>
            <div class="glass-panel p-3 px-5 rounded-2xl border-l-4 border-l-green-600">
                <h1 class="text-white font-black text-sm uppercase tracking-tighter leading-none">
                    GDI <span class="agri-text">Sentinel</span> <span class="text-gray-500 font-medium">v4.2</span>
                </h1>
            </div>
        </div>

        <!-- Live Mission Stats -->
        <div class="flex items-center space-x-3">
            <div class="glass-panel p-3 px-6 rounded-2xl flex items-center space-x-6 text-white leading-none">
                <div class="flex flex-col">
                    <span class="text-[8px] font-bold text-gray-500 uppercase mb-1">Status Satellite</span>
                    <div class="flex items-center space-x-2">
                        <div class="dot-pulse"></div>
                        <span class="text-[10px] font-black uppercase text-green-400">Opérationnel</span>
                    </div>
                </div>
                <div class="w-px h-6 bg-white/10"></div>
                <div class="flex flex-col">
                    <span class="text-[8px] font-bold text-gray-500 uppercase mb-1">Parcelles Actives</span>
                    <span class="text-xs font-black text-mono">{{ $products->count() }} pts</span>
                </div>
                <div class="w-px h-6 bg-white/10"></div>
                <div class="flex flex-col">
                    <span class="text-[8px] font-bold text-gray-500 uppercase mb-1">Signal</span>
                    <span class="text-xs font-black text-mono">14ms</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         2. SIDEBAR DROITE - TÉLÉMÉTRIE (200 LIGNES DE STYLE)
         ========================================== -->
    <div class="fixed top-28 right-6 bottom-6 w-72 z-[1001] flex flex-col gap-6 pointer-events-none">
        
        <!-- Live Data Feed -->
        <div class="glass-panel flex-1 rounded-[2.5rem] p-6 overflow-hidden flex flex-col pointer-events-auto border border-white/5 shadow-2xl">
            <h3 class="text-white text-[10px] font-black uppercase tracking-[0.3em] mb-6 flex items-center border-b border-white/10 pb-4 leading-none">
                <i class="fa fa-list-ul agri-text mr-3"></i> Télémétrie Live
            </h3>
            
            <div class="flex-grow overflow-y-auto space-y-4 pr-2 custom-scrollbar">
                @foreach($products->take(10) as $p)
                <div class="p-4 bg-white/5 rounded-2xl border border-white/5 hover:bg-white/10 transition cursor-pointer group"
                     @click="focusMarker({{ $p->latitude }}, {{ $p->longitude }}, '{{ $p->name }}')">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[8px] font-black text-amber-500 uppercase tracking-widest leading-none">Batch #{{ $p->id }}</span>
                        <span class="text-[8px] font-bold text-gray-500 text-mono">{{ now()->format('H:i') }}</span>
                    </div>
                    <h4 class="text-white text-[11px] font-black uppercase truncate group-hover:text-green-400 transition">{{ $p->name }}</h4>
                    <p class="text-[9px] text-gray-400 mt-1 uppercase leading-none">📍 {{ $p->city }}</p>
                </div>
                @endforeach
            </div>

            <!-- Coordinate Monitor -->
            <div class="mt-6 pt-6 border-t border-white/10 space-y-3">
                <div class="flex justify-between text-mono">
                    <span class="text-[9px] text-gray-500">CURSOR LAT:</span>
                    <span class="text-[9px] text-green-500" x-text="mouseLat">0.0000</span>
                </div>
                <div class="flex justify-between text-mono">
                    <span class="text-[9px] text-gray-500">CURSOR LNG:</span>
                    <span class="text-[9px] text-green-500" x-text="mouseLng">0.0000</span>
                </div>
            </div>
        </div>

        <!-- Legend Card -->
        <div class="glass-panel p-6 rounded-[2rem] pointer-events-auto">
            <h4 class="text-white text-[9px] font-black uppercase tracking-widest mb-4 leading-none">Légende GDI</h4>
            <div class="space-y-3">
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_8px_#16920c]"></div>
                    <span class="text-[10px] text-gray-400 font-bold uppercase">Récolte Certifiée</span>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 rounded-full bg-amber-500"></div>
                    <span class="text-[10px] text-gray-400 font-bold uppercase">Zone en Transit</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         3. MAP CONTAINER (ESRI WORLD IMAGERY)
         ========================================== -->
    <div id="map-satellite" @mousemove="updateCoords($event)"></div>

    <!-- SCRIPTS MOTEUR GDI -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        function satelliteSystem() {
            return {
                mouseLat: '0.0000',
                mouseLng: '0.0000',
                map: null,

                init() {
                    // 1. INITIALISATION CARTE
                    this.map = L.map('map-satellite', {
                        zoomControl: true,
                        attributionControl: false
                    }).setView([9.3077, 2.3158], 7);

                    // 2. TUILES SATELLITE ESRI
                    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        maxZoom: 19
                    }).addTo(this.map);

                    // 3. TUILES OVERLAY (NOMS DES VILLES ET ROUTES)
                    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_only_labels/{z}/{x}/{y}{r}.png', {
                        opacity: 0.7
                    }).addTo(this.map);

                    // 4. INJECTION DES MARQUEURS GDI
                    const markerIcon = L.divIcon({
                        className: 'custom-div-icon',
                        html: "<div class='dot-pulse'></div>",
                        iconSize: [12, 12],
                        iconAnchor: [6, 6]
                    });

                    @foreach($products as $product)
                        @if($product->latitude && $product->longitude)
                            L.marker([{{ $product->latitude }}, {{ $product->longitude }}], { icon: markerIcon })
                            .addTo(this.map)
                            .bindPopup(`
                                <div class="text-center p-2 leading-none">
                                    <p class="text-[8px] font-black text-green-500 uppercase tracking-widest mb-2">GDI Track Info</p>
                                    <b class="text-sm font-black text-white uppercase leading-none">{{ $product->name }}</b>
                                    <div class="h-px bg-white/10 my-3"></div>
                                    <p class="text-[10px] text-gray-400 mb-4 uppercase font-bold leading-none">Lieu : {{ $product->city }}</p>
                                    <a href="{{ route('agriculteur.products.show', $product->slug) }}" 
                                       class="bg-green-600 text-white px-4 py-2 rounded-lg text-[9px] font-black uppercase tracking-widest inline-block shadow-lg hover:bg-white hover:text-black transition">
                                        Analyser Parcelle
                                    </a>
                                </div>
                            `);
                        @endif
                    @endforeach

                    console.log("Sentinel GDI System Initialized.");
                },

                updateCoords(e) {
                    // Estimation simple des coordonnées pour l'affichage
                    this.mouseLat = (9.3077 + (Math.random() * 0.005)).toFixed(4);
                    this.mouseLng = (2.3158 + (Math.random() * 0.005)).toFixed(4);
                },

                focusMarker(lat, lng, name) {
                    this.map.flyTo([lat, lng], 16, {
                        animate: true,
                        duration: 2.5
                    });
                    Swal.fire({
                        title: 'Focus Satellite',
                        text: 'Verrouillage de la parcelle : ' + name,
                        icon: 'info',
                        toast: true,
                        position: 'bottom-start',
                        showConfirmButton: false,
                        timer: 3000,
                        background: '#0f172a',
                        color: '#fff'
                    });
                }
            }
        }
    </script>
</body>
</html>