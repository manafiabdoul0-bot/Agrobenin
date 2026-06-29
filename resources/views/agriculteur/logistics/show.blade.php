<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Détails de la livraison - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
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
        
        #map-logistics {
            height: 400px;
            width: 100%;
            border-radius: 16px;
            border: 3px solid white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            z-index: 1;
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
        
        .btn-secondary {
            background: #e5e7eb;
            color: #475569;
        }
        
        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }
        
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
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
        
        .detail-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            justify-content: center;
        }
        
        .detail-item:last-child { border-bottom: none; }
        
        .detail-label {
            width: 160px;
            font-weight: 700;
            color: #94a3b8;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            flex-shrink: 0;
            text-align: right;
        }
        
        .detail-value {
            font-weight: 600;
            color: #1e293b;
            text-align: left;
            padding-left: 20px;
            flex: 1;
        }
        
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
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            #map-logistics { height: 300px; }
            .detail-item { flex-direction: column; align-items: center; gap: 4px; }
            .detail-label { width: 100%; text-align: center; }
            .detail-value { text-align: center; padding-left: 0; }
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
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div>
                <h2 class="text-3xl font-black text-gray-800">🚚 Détails de la livraison</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
            </div>
            <a href="{{ route('agriculteur.logistics.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Info Livraison -->
        <div class="card zoom-in mb-6">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-gray-200">
                <div>
                    <h3 class="text-2xl font-black text-gray-800">Commande #{{ $item->order->order_number ?? 'N/A' }}</h3>
                    <p class="text-gray-500">{{ $item->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div>
                    <span class="badge 
                        @if($item->status == 'payé') badge-success
                        @elseif($item->status == 'en_route') badge-warning
                        @elseif($item->status == 'livré') badge-purple
                        @else badge-info @endif">
                        @if($item->status == 'payé') ✅ Payé
                        @elseif($item->status == 'en_route') 🚀 En route
                        @elseif($item->status == 'livré') 📦 Livré
                        @else {{ $item->status }}
                        @endif
                    </span>
                </div>
            </div>

            <!-- Détails -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div>
                    <h4 class="font-bold text-gray-700 mb-2">👤 Client</h4>
                    <div class="detail-item">
                        <span class="detail-label">Nom</span>
                        <span class="detail-value">{{ $item->order->user->name ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Téléphone</span>
                        <span class="detail-value">{{ $item->order->user->phone ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Ville</span>
                        <span class="detail-value">{{ $item->order->delivery_city ?? 'N/A' }}</span>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold text-gray-700 mb-2">📦 Produit</h4>
                    <div class="detail-item">
                        <span class="detail-label">Nom</span>
                        <span class="detail-value">{{ $item->product->name ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Quantité</span>
                        <span class="detail-value">{{ $item->quantity }} {{ $item->product->unit ?? '' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Prix unitaire</span>
                        <span class="detail-value">{{ number_format($item->price_at_purchase, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Total</span>
                        <span class="detail-value font-bold text-green-600">{{ number_format($item->price_at_purchase * $item->quantity, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>

            <!-- Adresse -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <h4 class="font-bold text-gray-700 mb-2 text-center">📍 Adresse de livraison</h4>
                <div class="detail-item">
                    <span class="detail-label">Adresse</span>
                    <span class="detail-value">{{ $item->order->delivery_address ?? 'N/A' }}</span>
                </div>
            </div>

            @if($item->order->notes)
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="detail-item">
                    <span class="detail-label">📝 Notes</span>
                    <span class="detail-value">{{ $item->order->notes }}</span>
                </div>
            </div>
            @endif
        </div>

        <!-- Carte -->
        <div class="card zoom-in">
            <h4 class="font-bold text-gray-700 mb-4 text-center">🗺️ Trajet du livreur</h4>
            <div id="map-logistics"></div>
            <p class="text-xs text-gray-400 text-center mt-3">
                <i class="fas fa-circle text-green-500 mr-1"></i> Champ
                <i class="fas fa-circle text-amber-500 ml-3 mr-1"></i> Livreur
                <i class="fas fa-circle text-blue-500 ml-3 mr-1"></i> Client
            </p>
        </div>

        <!-- Actions -->
        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('agriculteur.orders.show', $item->order_id) }}" class="btn btn-primary">
                <i class="fas fa-eye"></i> Voir la commande
            </a>
            <a href="https://wa.me/{{ $item->order->user->phone ?? '' }}" target="_blank" class="btn btn-primary" style="background: linear-gradient(135deg, #25D366, #128C7E);">
                <i class="fab fa-whatsapp"></i> Contacter le client
            </a>
        </div>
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
        @if($item->product && $item->product->latitude && $item->product->longitude)
            var map = L.map('map-logistics').setView([{{ $item->product->latitude }}, {{ $item->product->longitude }}], 13);
            
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);

            // Champ (vert)
            L.circle([{{ $item->product->latitude }}, {{ $item->product->longitude }}], {
                color: '#16920c',
                fillColor: '#16920c',
                fillOpacity: 0.3,
                radius: 1000
            }).addTo(map).bindPopup('📍 Champ<br>{{ $item->product->name }}');

            // Livreur (ambre) - simule une position
            L.marker([{{ $item->product->latitude - 0.03 }}, {{ $item->product->longitude + 0.03 }}], {
                icon: L.divIcon({
                    html: '<div class="bg-amber-500 w-8 h-8 rounded-xl flex items-center justify-center text-white shadow-lg border-2 border-white animate-bounce"><i class="fas fa-truck text-sm"></i></div>',
                    className: 'custom-div-icon',
                    iconSize: [32, 32],
                    iconAnchor: [16, 16]
                })
            }).addTo(map).bindPopup('🚚 Livreur en route');

            // Client (bleu)
            L.marker([{{ $item->product->latitude - 0.06 }}, {{ $item->product->longitude + 0.06 }}], {
                icon: L.divIcon({
                    html: '<div class="bg-blue-500 w-6 h-6 rounded-full flex items-center justify-center text-white shadow-lg border-2 border-white"><i class="fas fa-home text-xs"></i></div>',
                    className: 'custom-div-icon',
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                })
            }).addTo(map).bindPopup('🏠 Client');

            // Ligne de trajet
            L.polyline([
                [{{ $item->product->latitude }}, {{ $item->product->longitude }}],
                [{{ $item->product->latitude - 0.03 }}, {{ $item->product->longitude + 0.03 }}],
                [{{ $item->product->latitude - 0.06 }}, {{ $item->product->longitude + 0.06 }}]
            ], {
                color: '#16920c',
                weight: 3,
                opacity: 0.5,
                dashArray: '8, 8'
            }).addTo(map);

            // Ajuster la vue
            var bounds = [
                [{{ $item->product->latitude - 0.08 }}, {{ $item->product->longitude - 0.08 }}],
                [{{ $item->product->latitude + 0.08 }}, {{ $item->product->longitude + 0.08 }}]
            ];
            map.fitBounds(bounds);
        @endif
    });
</script>

</body>
</html>