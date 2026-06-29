<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Suivi Logistique - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Jost', sans-serif; background: #f0f2f5; }
        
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
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .main-content > * {
            width: 100%;
            max-width: 1400px;
        }
        
        .btn {
            padding: 8px 18px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.85rem;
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
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        .zoom-in { animation: zoomIn 0.4s ease-out forwards; }
        
        .delivery-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 16px 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 4px solid #16920c;
        }
        
        .delivery-card:hover {
            transform: translateX(6px);
            border-color: #16920c;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        #map-global {
            height: 600px;
            width: 100%;
            border-radius: 20px;
            border: 4px solid white;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            z-index: 1;
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            #map-global { height: 400px; }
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
        
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 14px 24px;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        
        .toast.show { transform: translateX(0); }
        .toast-success { background: #16920c; }
        .toast-error { background: #ef4444; }
        .toast-info { background: #3b82f6; }
        
        .legend-card {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 16px 20px;
            color: white;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 0;
        }
        
        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        
        .dot-green { background: #16920c; }
        .dot-amber { background: #f59e0b; }
        .dot-blue { background: #3b82f6; }
    </style>
</head>
<body>

<!-- Mobile Menu Toggle -->
<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars text-xl"></i>
</button>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white">
                <i class="fa fa-leaf text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-black text-gray-800 uppercase">AgroBénin</h1>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Agriculteur</p>
            </div>
        </div>
    </div>

    <div class="p-4 mx-4 mt-4 bg-green-50 rounded-xl border border-green-100">
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=16920c&color=fff&size=36" 
                 class="w-9 h-9 rounded-full" alt="">
            <div>
                <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    <nav class="p-4 space-y-1">
        <a href="{{ route('agriculteur.dashboard') }}" class="sidebar-link">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('agriculteur.products.index') }}" class="sidebar-link">
            <i class="fas fa-box"></i> Mes produits
        </a>
        <a href="{{ route('agriculteur.products.create') }}" class="sidebar-link">
            <i class="fas fa-plus-circle"></i> Ajouter un produit
        </a>
        <a href="{{ route('agriculteur.orders.sales') }}" class="sidebar-link">
            <i class="fas fa-shopping-bag"></i> Mes ventes
        </a>
        <a href="{{ route('agriculteur.logistics.index') }}" class="sidebar-link active">
            <i class="fas fa-truck"></i> Suivi logistique
        </a>
        <hr class="my-4 border-gray-200">
        <a href="{{ route('home') }}" class="sidebar-link">
            <i class="fas fa-arrow-left"></i> Retour au site
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-full text-left">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
    </nav>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">

    <div class="fade-in-up w-full">

        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-black text-gray-800">🚚 Supervision logistique</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-truck text-green-600 mr-2"></i>
                    {{ $activeDeliveries->count() }} livraison(s) en cours
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-200 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold text-gray-600">Radar GDI Actif</span>
                </div>
                <button onclick="location.reload()" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Rafraîchir
                </button>
            </div>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Liste des colis -->
            <div class="lg:col-span-1 space-y-4 max-h-[600px] overflow-y-auto pr-2">
                @forelse($activeDeliveries as $delivery)
                <div class="delivery-card zoom-in" style="animation-delay: {{ $loop->iteration * 0.05 }}s">
                    <div class="flex justify-between items-start mb-3">
                        <span class="text-[10px] font-bold text-gray-400">#{{ $delivery->order->order_number ?? 'N/A' }}</span>
                        <span class="badge badge-warning">🟡 En mouvement</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-sm">{{ $delivery->product->name ?? 'N/A' }}</h4>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-user text-green-600 mr-1"></i> 
                        {{ $delivery->order->user->name ?? 'N/A' }}
                    </p>
                    <div class="mt-3 flex items-center text-green-600 font-bold text-[10px] uppercase tracking-wider">
                        <i class="fas fa-truck-moving mr-2"></i> Tricycle #{{ $delivery->id }}
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-12 text-center">
                    <i class="fas fa-truck text-4xl text-gray-300 block mb-4"></i>
                    <p class="text-gray-400 font-bold">Aucune livraison en cours</p>
                    <p class="text-gray-300 text-sm mt-1">Les commandes apparaîtront ici</p>
                </div>
                @endforelse
            </div>

            <!-- Carte -->
            <div class="lg:col-span-2 relative">
                <div id="map-global"></div>

                <!-- Légende -->
                <div class="absolute top-4 right-4 z-[1000] legend-card">
                    <h5 class="text-[10px] font-black uppercase tracking-widest text-green-400 mb-3">Légende</h5>
                    <div class="space-y-2">
                        <div class="legend-item">
                            <span class="legend-dot dot-green"></span>
                            <span class="text-[10px] font-bold text-gray-300">Vos champs</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot dot-amber"></span>
                            <span class="text-[10px] font-bold text-gray-300">Livreurs</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot dot-blue"></span>
                            <span class="text-[10px] font-bold text-gray-300">Clients</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Suivi logistique v1.0</p>
    </div>

</main>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast toast-${type} show`;
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif

    // ===== CARTE =====
    document.addEventListener('DOMContentLoaded', function() {
        var map = L.map('map-global', { zoomControl: true }).setView([9.3077, 2.3158], 7);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        @foreach($activeDeliveries as $delivery)
            @if($delivery->product && $delivery->product->latitude && $delivery->product->longitude)
                // Point du champ
                L.circle([{{ $delivery->product->latitude }}, {{ $delivery->product->longitude }}], {
                    color: '#16920c',
                    fillColor: '#16920c',
                    fillOpacity: 0.3,
                    radius: 5000
                }).addTo(map).bindPopup(`
                    <b class="text-green-600">📍 Champ</b><br>
                    {{ $delivery->product->name }}<br>
                    <span class="text-xs text-gray-500">{{ $delivery->product->city }}</span>
                `);

                // Icône livreur
                var truckIcon = L.divIcon({
                    html: '<div class="bg-amber-500 w-8 h-8 rounded-xl flex items-center justify-center text-white shadow-lg border-2 border-white animate-bounce"><i class="fas fa-truck-moving text-sm"></i></div>',
                    className: 'custom-div-icon',
                    iconSize: [32, 32],
                    iconAnchor: [16, 16]
                });

                L.marker([
                    {{ $delivery->product->latitude - 0.05 }}, 
                    {{ $delivery->product->longitude + 0.05 }}
                ], { icon: truckIcon }).addTo(map).bindPopup(`
                    <b class="text-amber-600">🚚 Livreur</b><br>
                    Colis: {{ $delivery->product->name }}<br>
                    <span class="text-xs text-gray-500">En route vers {{ $delivery->order->user->name ?? 'client' }}</span>
                `);

                // Point client (simulé)
                var clientIcon = L.divIcon({
                    html: '<div class="bg-blue-500 w-6 h-6 rounded-full flex items-center justify-center text-white shadow-lg border-2 border-white"><i class="fas fa-home text-xs"></i></div>',
                    className: 'custom-div-icon',
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });

                L.marker([
                    {{ $delivery->product->latitude - 0.08 }}, 
                    {{ $delivery->product->longitude + 0.08 }}
                ], { icon: clientIcon }).addTo(map).bindPopup(`
                    <b class="text-blue-600">🏠 Client</b><br>
                    {{ $delivery->order->user->name ?? 'N/A' }}
                `);
            @endif
        @endforeach
    });
</script>

</body>
</html>