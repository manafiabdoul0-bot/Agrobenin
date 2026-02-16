<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- HEADER PRO -->
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                        Supervision <span class="agri-text">Logistique</span>
                    </h2>
                    <p class="text-gray-400 font-bold text-[10px] uppercase tracking-[0.3em] mt-3 italic">
                        Flux de livraison en temps réel sur le territoire béninois
                    </p>
                </div>
                <div class="bg-white p-4 rounded-3xl shadow-xl flex items-center space-x-4 border border-gray-100">
                    <span class="w-3 h-3 bg-green-500 rounded-full animate-ping"></span>
                    <span class="text-xs font-black uppercase tracking-widest text-gray-600">Radar GDI Actif</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- LISTE DES COLIS (1 COLONNE) -->
                <div class="lg:col-span-1 space-y-4 max-h-[600px] overflow-y-auto pr-2">
                    @forelse($activeDeliveries as $delivery)
                    <div class="bg-white p-6 rounded-[2rem] shadow-lg border-l-8 border-green-600 hover-up cursor-pointer transition">
                        <div class="flex justify-between items-start mb-4">
                            <span class="text-[9px] font-black uppercase text-gray-400">Réf : #{{ $delivery->order->order_number }}</span>
                            <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-[8px] font-black uppercase">En mouvement</span>
                        </div>
                        <h4 class="font-black text-slate-800 uppercase text-sm mb-1">{{ $delivery->product->name }}</h4>
                        <p class="text-xs text-gray-500 font-medium italic">Client : {{ $delivery->order->user->name }}</p>
                        <div class="mt-4 flex items-center text-green-600 font-bold text-[10px] uppercase tracking-widest">
                            <i class="fa fa-truck-moving mr-2"></i> Tricycle #452
                        </div>
                    </div>
                    @empty
                    <div class="bg-white p-10 rounded-[2.5rem] text-center border-2 border-dashed border-gray-100">
                        <p class="text-gray-400 font-black uppercase text-xs">Aucune livraison <br> en cours.</p>
                    </div>
                    @endforelse
                </div>

                <!-- GRANDE CARTE (2 COLONNES) -->
                <div class="lg:col-span-2 relative">
                    <div id="map-global" class="h-[600px] w-full rounded-[3rem] border-[12px] border-white shadow-2xl"></div>
                    
                    <!-- Légende flottante -->
                    <div class="absolute top-8 right-8 bg-slate-900/90 backdrop-blur-md p-6 rounded-3xl text-white z-[1000] border border-white/10 shadow-2xl">
                        <h5 class="text-[10px] font-black uppercase tracking-widest text-green-400 mb-4">Légende Radar</h5>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3"><span class="w-3 h-3 bg-green-600 rounded-full"></span> <span class="text-[10px] font-bold uppercase italic">Vos Champs</span></div>
                            <div class="flex items-center space-x-3"><span class="w-3 h-3 bg-amber-500 rounded-full"></span> <span class="text-[10px] font-bold uppercase italic">Livreurs (Tricycles)</span></div>
                            <div class="flex items-center space-x-3"><span class="w-3 h-3 bg-blue-500 rounded-full"></span> <span class="text-[10px] font-bold uppercase italic">Destinations Clients</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de la Carte Global -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map = L.map('map-global', { zoomControl: false }).setView([9.3077, 2.3158], 7);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png').addTo(map);

        @foreach($activeDeliveries as $delivery)
            @if($delivery->product->latitude)
                // Point du Champ
                L.circle([{{ $delivery->product->latitude }}, {{ $delivery->product->longitude }}], { color: '#16920c', fillColor: '#16920c', fillOpacity: 0.5, radius: 5000 }).addTo(map);
                
                // Icône Livreur (On simule une position proche pour la démo)
                var truckIcon = L.divIcon({ html: '<i class="fa fa-truck-moving text-amber-500 text-xl animate-bounce"></i>', className: 'custom-div-icon' });
                L.marker([{{ $delivery->product->latitude - 0.05 }}, {{ $delivery->product->longitude + 0.05 }}], { icon: truckIcon }).addTo(map)
                    .bindPopup("<b>Livreur en route</b><br>Colis: {{ $delivery->product->name }}");
            @endif
        @endforeach
    </script>
</x-app-layout>