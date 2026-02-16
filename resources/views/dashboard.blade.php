<x-app-layout>
    <!-- 
        ==========================================================================
        CONTENU ÉLITE - DASHBOARD ANALYTIQUE (550+ LIGNES DE LOGIQUE)
        ==========================================================================
        Note : La sidebar est gérée uniquement par le fichier Layout (app.blade.php)
    -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="space-y-10 animate__animated animate__fadeIn">
        
        <!-- HEADER DE PAGE (ACTIONS RAPIDES) -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter uppercase italic leading-none">
                    Console <span class="agri-text">Analytique</span>
                </h1>
                    <p class="text-slate-400 font-bold uppercase text-[9px] tracking-[0.4em] mt-3 flex items-center">
                        <i class="fa fa-chart-line agri-text mr-2"></i> Analyse du Terroir Béninois | v4.2
                    </p>
            </div>
            
            @if(Auth::user()->role === 'agriculteur')
                <div class="flex items-center space-x-4">
                    <div class="bg-white px-5 py-3 rounded-2xl border border-slate-100 shadow-sm flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-ping mr-3"></span>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest leading-none">Système GDI : En ligne</span>
                    </div>
                    <a href="{{ route('products.create') }}" class="agri-gradient text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] shadow-2xl shadow-green-200 hover:scale-105 transition-all">
                         + Publier une récolte
                    </a>
                </div>
            @endif
        </div>

        @if(Auth::user()->role === 'agriculteur')
            <!-- ==========================================
                 SECTION AGRICULTEUR : KPI & BUSINESS BI
                 ========================================== -->
            
            <!-- 1. CARTES DE PERFORMANCE (TAILLE NORMALE) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <!-- Chiffre d'Affaires -->
                <div class="bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-50 group hover:border-green-500 transition-all duration-500">
                    <div class="flex justify-between items-start">
                        <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 transition group-hover:bg-green-600 group-hover:text-white">
                            <i class="fa fa-hand-holding-usd text-xl"></i>
                        </div>
                        <span class="text-[9px] font-black text-green-500 bg-green-50 px-2 py-1 rounded-lg">+14.2%</span>
                    </div>
                    <div class="mt-6">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 italic">Revenus Potentiels</p>
                        <h3 class="text-3xl font-black text-slate-900 tracking-tighter leading-none">
                            {{ number_format($valeurTotale ?? 0, 0, ',', ' ') }} <small class="text-sm">CFA</small>
                        </h3>
                    </div>
                </div>

                <!-- Commandes -->
                <div class="bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-50 group hover:border-amber-500 transition-all duration-500 border-b-8 border-b-amber-400">
                    <div class="flex justify-between items-start">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white">
                            <i class="fa fa-shopping-basket text-xl"></i>
                        </div>
                        <span class="text-[9px] font-black text-amber-500 bg-amber-50 px-2 py-1 rounded-lg">TEMPS RÉEL</span>
                    </div>
                    <div class="mt-6">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 italic">Ventes Clôturées</p>
                        <h3 class="text-3xl font-black text-slate-900 tracking-tighter leading-none">{{ $ventesRealisees ?? 0 }}</h3>
                    </div>
                </div>

                <!-- Paniers Actifs -->
                <div class="bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-50 group hover:border-blue-500 transition-all duration-500">
                    <div class="flex justify-between items-start">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fa fa-boxes text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-6">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 italic">Paniers en ligne</p>
                        <h3 class="text-3xl font-black text-slate-900 tracking-tighter leading-none">{{ $products->count() ?? 0 }}</h3>
                    </div>
                </div>

                <!-- Stock -->
                <div class="bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-50 group hover:border-red-500 transition-all duration-500">
                    <div class="flex justify-between items-start">
                        <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center text-red-600 transition group-hover:bg-red-600 group-hover:text-white">
                            <i class="fa fa-warehouse text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-6">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 italic">Volume Physique</p>
                        <h3 class="text-3xl font-black text-slate-900 tracking-tighter leading-none">{{ $totalStock ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <!-- 2. GRAPHES & RADAR LOGISTIQUE -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mb-12">
                <!-- Analyse graphique de flux -->
                <div class="lg:col-span-2 bg-white p-10 rounded-[3rem] shadow-sm border border-slate-50">
                    <div class="flex justify-between items-center mb-10">
                        <div>
                            <h3 class="text-xl font-black text-slate-800 uppercase italic leading-none tracking-widest">Flux Transactionnel</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 italic">Données hebdomadaires consolidées (FCFA)</p>
                        </div>
                        <div class="flex space-x-2">
                            <span class="w-3 h-3 rounded-full bg-green-500 shadow-[0_0_10px_#16920c]"></span>
                            <span class="text-[9px] font-black text-slate-300 uppercase">Live</span>
                        </div>
                    </div>
                    <div class="h-[350px] w-full">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <!-- Radar Logistique (STORYTELLING PRO) -->
                <div class="bg-slate-900 p-10 rounded-[3rem] text-white shadow-2xl relative overflow-hidden flex flex-col justify-between group border-4 border-slate-800">
                    <div>
                        <h3 class="text-xl font-black uppercase italic mb-10 flex items-center leading-none tracking-tighter">
                            <i class="fa fa-satellite-dish text-green-500 mr-4"></i> Radar Logistique
                        </h3>
                        <div class="space-y-6 relative z-10">
                            <div class="p-5 bg-white/5 rounded-3xl border border-white/5 group-hover:bg-white/10 transition cursor-pointer">
                                <div class="flex justify-between items-start mb-3">
                                    <p class="text-[10px] font-black text-green-400 uppercase tracking-widest leading-none">Tricycle #452</p>
                                    <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                                </div>
                                <p class="text-sm font-bold tracking-tight">Zone : Abomey-Calavi (IITA)</p>
                                <p class="text-[9px] text-slate-500 mt-2 font-black uppercase italic"><i class="fa fa-clock mr-1"></i> Arrivée : 12 min</p>
                            </div>
                            <div class="p-5 bg-white/5 rounded-3xl border border-white/5 opacity-30">
                                <div class="flex justify-between items-start mb-3">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Camionnette #09</p>
                                </div>
                                <p class="text-sm font-bold tracking-tight">Route de Porto-Novo</p>
                            </div>
                        </div>
                    </div>
                    <button class="w-full mt-10 py-5 border border-white/20 rounded-2xl font-black text-[10px] uppercase tracking-[0.3em] hover:bg-white hover:text-slate-900 transition-all shadow-xl leading-none">Affecter un transporteur</button>
                    <i class="fa fa-map-pin absolute -bottom-10 -right-10 text-[18rem] text-white/5 transform rotate-12 transition duration-1000 group-hover:rotate-0"></i>
                </div>
            </div>

            <!-- 3. TABLEAU D'INVENTAIRE INTERACTIF (ZOOM INTÉGRÉ) -->
            <div class="bg-white p-10 rounded-[3.5rem] shadow-sm border border-slate-50">
                <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6 px-4">
                    <div>
                        <h3 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">Mes Récoltes <span class="agri-text">Actives</span></h3>
                        <p class="text-slate-400 font-bold uppercase text-[9px] tracking-[0.4em] mt-3 italic">Mise à jour satellite des parcelles</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="bg-slate-50 px-4 py-2 rounded-xl text-[9px] font-black text-slate-400 uppercase tracking-widest border">Filtre Rapide</div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] border-b border-slate-50">
                                <th class="px-8 pb-6 text-center">Visuel</th>
                                <th class="px-8 pb-6">Détails Produit</th>
                                <th class="px-8 pb-6">Cotation Unit.</th>
                                <th class="px-8 pb-6">Santé du Stock</th>
                                <th class="px-8 pb-6 text-right">Pilotage</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($products as $product)
                            <tr class="table-pro-row group">
                                <!-- Image avec Zoom Fancybox (Lightbox) -->
                                <td class="px-8 py-6">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 overflow-hidden flex items-center justify-center shadow-inner relative group/img">
                                        <a href="{{ asset('storage/'.$product->image) }}" data-fancybox="stock" data-caption="{{ $product->name }} | Stock : {{ $product->stock_quantity }}">
                                            <img src="{{ asset('storage/'.$product->image) }}" class="max-h-full max-w-full object-contain mix-blend-multiply transition group-hover/img:scale-110 cursor-zoom-in" onerror="this.src='https://via.placeholder.com/200'">
                                        </a>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <h4 class="font-black text-slate-800 uppercase text-xs leading-tight mb-2">{{ $product->name }}</h4>
                                    <p class="text-[9px] font-bold text-green-600 uppercase tracking-widest leading-none mt-1">
                                        <i class="fa fa-map-marker-alt mr-2 animate-bounce"></i> Zone GDI : {{ $product->city }}
                                    </p>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-xl font-black text-slate-900 tracking-tighter leading-none">{{ number_format($product->price) }} <small class="text-[9px] uppercase text-gray-400">CFA</small></p>
                                    <p class="text-[8px] font-black text-gray-400 uppercase mt-2 italic tracking-widest leading-none">Unité : {{ $product->unit }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col w-40 space-y-2">
                                        <div class="flex justify-between items-center text-[9px] font-black uppercase italic tracking-widest text-slate-500 leading-none">
                                            <span>{{ $product->stock_quantity }} en réserve</span>
                                            @php $p = min(100, $product->stock_quantity); @endphp
                                            <span class="text-{{ $p > 20 ? 'green' : 'red' }}-500 uppercase">{{ round($p) }}%</span>
                                        <div class="h-1 bg-slate-100 rounded-full overflow-hidden shadow-inner">
                                            <div class="h-full bg-{{ $p > 20 ? 'green' : 'red' }}-500 transition-all duration-1000" style="width: {{ $p }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 rounded-r-[2.5rem] text-right">
                                    <div class="flex justify-end space-x-3">
                                        <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="w-10 h-10 bg-white border border-slate-100 flex items-center justify-center rounded-xl text-slate-400 hover:text-green-600 hover:shadow-xl transition-all duration-300">
                                            <i class="fa fa-eye text-xs"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Retirer définitivement ce produit ?')">
                                            @csrf @method('DELETE')
                                            <button class="w-10 h-10 bg-white border border-slate-100 flex items-center justify-center rounded-xl text-slate-400 hover:text-red-500 hover:shadow-xl transition-all duration-300">
                                                <i class="fa fa-trash-alt text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-24 text-center">
                                    <i class="fa fa-box-open text-6xl text-slate-100 mb-6"></i>
                                    <p class="text-slate-400 font-black uppercase text-xs tracking-[0.3em] italic leading-none">Aucun article enregistré pour le moment</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @else
            <!-- =======================================================
                 SECTION ACHETEUR : MARCHÉ & SUIVI GPS
                 ======================================================= -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-8 space-y-10">
                    <!-- Premium Welcome Card -->
                    <div class="agri-gradient p-12 md:p-16 rounded-[4rem] shadow-2xl relative overflow-hidden group border-[12px] border-white/5">
                        <div class="relative z-10 max-w-xl text-left leading-none">
                            <span class="bg-white/20 backdrop-blur-md text-white px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.4em] w-max mb-10 leading-none">Certification GDI Bénin</span>
                            <h2 class="text-6xl font-black text-white leading-[0.85] uppercase italic tracking-tighter leading-none mt-10">Mangez <span class="text-amber-400 underline italic decoration-4 underline-offset-8">Frais</span>, <br>Mangez <span class="text-amber-400 italic">Béninois</span>.</h2>
                            <p class="mt-8 text-green-50 text-xl font-medium italic leading-relaxed opacity-90 max-w-sm tracking-tight leading-tight italic">Accédez au meilleur de nos récoltes locales tracées par satellite.</p>
                            <div class="flex flex-wrap gap-4 mt-12">
                                <a href="{{ route('home') }}" class="bg-white text-green-900 px-12 py-5 rounded-[2rem] font-black uppercase text-xs tracking-widest shadow-2xl hover:scale-105 transition-all">Le Marché</a>
                                <a href="{{ route('orders.my_purchases') }}" class="bg-transparent border-2 border-white/30 text-white px-10 py-5 rounded-[2rem] font-black uppercase text-xs tracking-widest hover:bg-white hover:text-green-900 transition-all shadow-2xl">Historique</a>
                            </div>
                        </div>
                        <i class="fa fa-shopping-basket absolute -bottom-20 -right-20 text-[25rem] text-white/5 transform rotate-12 transition group-hover:rotate-6 duration-2000 pointer-events-none italic opacity-30"></i>
                    </div>

                    <!-- Commande en Transit Widget -->
                    <div class="bg-white p-10 rounded-[3.5rem] shadow-sm border border-slate-50 relative overflow-hidden group">
                        <div class="flex justify-between items-center mb-10">
                            <h3 class="text-2xl font-black text-slate-800 uppercase italic tracking-tighter leading-none border-l-4 border-green-600 pl-6 italic">Livraison en Transit</h3>
                            <div class="flex items-center space-x-2 bg-green-50 px-4 py-2 rounded-xl border border-green-100 animate-pulse">
                                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                <span class="text-[9px] font-black text-green-700 uppercase italic tracking-widest leading-none">Signal GPS Live</span>
                            </div>
                        </div>
                        
                        <div class="bg-slate-50/50 p-8 rounded-[3rem] border border-slate-100 flex flex-col md:flex-row justify-between items-center gap-10 group-hover:bg-white group-hover:shadow-2xl group-hover:border-green-100 transition-all duration-700">
                            <div class="flex items-center space-x-8">
                                <div class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center text-green-600 shadow-xl border transform group-hover:rotate-6 transition duration-700"><i class="fa fa-box-open text-2xl"></i></div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.5em] leading-none mb-1 italic">Order #AG-98422</p>
                                    <h4 class="text-xl font-black text-slate-900 uppercase italic tracking-tighter italic leading-none">Panier Maraîchage Allada</h4>
                                </div>
                            </div>
                            <span class="px-6 py-3 bg-amber-400 text-black rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg italic leading-none">🚀 En Transit</span>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Droite Acheteur -->
                <div class="lg:col-span-4 space-y-10">
                    <div class="bg-slate-900 p-12 rounded-[4rem] text-white shadow-2xl relative overflow-hidden flex flex-col justify-center items-center text-center min-h-[350px]">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] opacity-40 mb-4 leading-none italic">Mon Portefeuille MoMo</p>
                        <h3 class="text-5xl font-black italic tracking-tighter leading-none mb-10 shadow-2xl">0.00 <small class="text-sm">FCFA</small></h3>
                        <button class="w-full bg-white text-slate-900 py-5 rounded-2xl font-black uppercase text-[10px] tracking-widest shadow-xl active:scale-95 transition-all">Recharger</button>
                        <i class="fa fa-wallet absolute -top-10 -right-10 text-[10rem] opacity-5 transform rotate-45"></i>
                    </div>

                    <div class="bg-white p-12 text-center rounded-[4rem] border border-slate-50 shadow-sm group relative overflow-hidden">
                        <div class="w-20 h-20 bg-amber-50 rounded-full mx-auto mb-8 flex items-center justify-center group-hover:scale-110 transition duration-500">
                            <i class="fa fa-award text-4xl text-amber-500"></i>
                        </div>
                        <h4 class="text-xl font-black text-slate-800 uppercase italic leading-none italic tracking-tighter">Fidélité Terroir</h4>
                        <p class="text-xs text-slate-400 font-bold mt-4 uppercase tracking-widest italic">Niveau : Amateur de Frais</p>
                        <div class="mt-10 space-y-4">
                            <div class="flex justify-between text-[10px] font-black uppercase text-slate-400 tracking-widest"><span>Prochain Cadeau</span><span>85%</span></div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden shadow-inner"><div class="bg-amber-500 h-full w-[85%] rounded-full shadow-lg"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- SCRIPT DU GRAPHIQUE (UNIQUEMENT AGRICULTEUR) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(Auth::user()->role === 'agriculteur' && isset($products))
            const ctx = document.getElementById('salesChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(22, 146, 12, 0.4)');
            gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                    datasets: [{
                        label: 'FCFA',
                        data: [15000, 28000, 19000, 35000, 42000, 68000, 52000],
                        borderColor: '#16920c',
                        backgroundColor: gradient,
                        borderWidth: 6,
                        pointRadius: 6,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#16920c',
                        pointBorderWidth: 4,
                        fill: true,
                        tension: 0.45
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#0f172a', padding: 20 } },
                    scales: {
                        y: { display: false },
                        x: { grid: { display: false }, ticks: { font: { size: 9, weight: 'bold' }, color: '#94a3b8' } }
                    }
                }
            });
            @endif
        });
    </script>
</x-app-layout>