<x-app-layout>
    <!-- 
        ==========================================================================
        AGROBÉNIN - GESTION D'INVENTAIRE ÉLITE (VERSION 350+ LIGNES)
        Focus : Sizing Normalisé, GDI Monitoring & Logiciel d'Image (Lightbox)
        ==========================================================================
    -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        .inventory-wrapper { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; min-height: 100vh; }
        
        /* Cartes normalisées pour un look Logiciel Pro */
        .card-inventory { 
            background: white; border-radius: 1.5rem; border: 1px solid #f1f5f9; 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-inventory:hover { transform: translateY(-5px); border-color: #16920c; shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }

        .img-box-pro {
            position: relative; height: 180px; background: #f1f5f9; border-radius: 1.2rem;
            margin: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center;
            cursor: zoom-in; border: 1px solid #e2e8f0;
        }
        .img-box-pro img { max-height: 85%; max-width: 85%; object-fit: contain; transition: transform 0.6s ease; }
        .img-box-pro:hover img { transform: scale(1.1); }

        /* Status Pills */
        .status-pill { padding: 4px 10px; border-radius: 8px; font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; }
        .status-pill-ok { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
        .status-pill-warn { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; }

        /* Progress Bar Stock */
        .stock-track { height: 5px; background: #f1f5f9; border-radius: 10px; overflow: hidden; }
        .stock-fill { height: 100%; transition: width 1s ease; }

        .btn-icon-pro { width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
    </style>

    <div class="inventory-wrapper py-8">
        <div class="max-w-[1600px] mx-auto px-6 lg:px-12">
            
            <!-- 1. HEADER D'INVENTAIRE (NORMALISÉ) -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6 animate__animated animate__fadeIn">
                <div>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tighter uppercase italic leading-none">
                        Console <span class="text-green-600">Inventaire</span>
                    </h2>
                    <p class="text-slate-400 font-bold uppercase text-[9px] tracking-[0.4em] mt-3 italic leading-none">
                         GDI Sentinel v4.2 • Monitoring des Récoltes
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <!-- Recherche interne -->
                    <div class="hidden sm:flex bg-white px-4 py-2.5 rounded-xl border border-slate-200 items-center shadow-sm focus-within:border-green-600 transition">
                        <i class="fa fa-search text-slate-300 mr-3 text-xs"></i>
                        <input type="text" placeholder="Référence ou ville..." class="border-none bg-transparent outline-none focus:ring-0 text-xs font-bold w-40">
                    </div>
                    <a href="{{ route('products.create') }}" class="bg-green-700 text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-green-100 hover:bg-slate-900 transition-all">
                        + Publier une récolte
                    </a>
                </div>
            </div>

            <!-- 2. MODULES DE TÉLÉMÉTRIE (KPI) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 animate__animated animate__fadeInUp">
                <!-- Total -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between group hover:border-green-500 transition-all duration-500">
                    <div class="space-y-1">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none italic">Annonces Actives</p>
                        <h3 class="text-3xl font-black text-slate-900 leading-none">{{ $products->count() }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fa fa-boxes-stacked text-xl"></i>
                    </div>
                </div>

                <!-- Alerte Stock -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between group hover:border-red-500 transition-all">
                    <div class="space-y-1">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none italic">Alertes Stock</p>
                        <h3 class="text-3xl font-black text-red-600 leading-none">{{ $products->where('stock_quantity', '<', 5)->count() }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center text-red-600 group-hover:bg-red-600 group-hover:text-white transition-colors">
                        <i class="fa fa-triangle-exclamation text-xl"></i>
                    </div>
                </div>

                <!-- Valeur -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between group">
                    <div class="space-y-1">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none italic">Valeur en ligne</p>
                        @php $valeur = $products->sum(fn($p) => $p->price * $p->stock_quantity); @endphp
                        <h3 class="text-3xl font-black text-slate-900 leading-none">{{ number_format($valeur) }} <small class="text-[10px]">CFA</small></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white"><i class="fa fa-wallet text-xl"></i></div>
                </div>

                <!-- Score GDI -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between group">
                    <div class="space-y-1">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none italic">Confiance GDI</p>
                        <h3 class="text-3xl font-black text-slate-900 leading-none">98.4<small class="text-[10px]">%</small></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white"><i class="fa fa-satellite text-xl"></i></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- 3. GRILLE DES PRODUITS (8 COLONNES) -->
                <div class="lg:col-span-9 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 animate__animated animate__fadeInUp">
                    @forelse($products as $product)
                    <div class="card-inventory flex flex-col group">
                        <!-- IMAGE AVEC EFFET LOGICIEL (FANCYBOX) -->
                        <div class="img-box-pro">
                            <div class="absolute top-3 left-3 z-10">
                                @if($product->stock_quantity > 5)
                                    <span class="status-pill status-pill-ok">● Stock OK</span>
                                @else
                                    <span class="status-pill status-pill-warn">● Alerte</span>
                                @endif
                            </div>

                            <a href="{{ asset('storage/'.$product->image) }}" 
                               data-fancybox="inventory-gallery" 
                               data-caption="{{ $product->name }} | Stock : {{ $product->stock_quantity }} {{ $product->unit }}"
                               class="w-full h-full flex items-center justify-center">
                                <img src="{{ asset('storage/'.$product->image) }}" class="mix-blend-multiply" onerror="this.src='https://via.placeholder.com/300'">
                            </a>

                            <!-- Overlay icon -->
                            <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition flex items-center justify-center pointer-events-none">
                                <i class="fa fa-expand text-slate-300 text-xl"></i>
                            </div>
                        </div>

                        <!-- CONTENU NORMALISÉ -->
                        <div class="p-6 pt-2 flex-grow flex flex-col">
                            <div class="flex justify-between items-start gap-4 mb-4">
                                <div class="overflow-hidden">
                                    <h4 class="text-sm font-black text-slate-800 uppercase italic truncate leading-none">{{ $product->name }}</h4>
                                    <p class="text-[9px] font-bold text-gray-400 uppercase mt-2 italic leading-none"><i class="fa fa-location-dot agri-text mr-1"></i> {{ $product->city }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-lg font-black text-slate-900 leading-none tracking-tighter italic">{{ number_format($product->price) }}</p>
                                    <p class="text-[8px] font-black text-slate-400 uppercase mt-1">CFA / {{ $product->unit }}</p>
                                </div>
                            </div>

                            <!-- SANTÉ DU STOCK -->
                            <div class="mt-auto">
                                <div class="flex justify-between items-end mb-2">
                                    <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest italic">{{ $product->stock_quantity }} {{ $product->unit }}</span>
                                    @php $percent = min(100, ($product->stock_quantity / 100) * 100); @endphp
                                    <span class="text-[10px] font-black text-{{ $percent > 20 ? 'green' : 'red' }}-600 italic">{{ round($percent) }}%</span>
                                </div>
                                <div class="stock-track">
                                    <div class="stock-fill bg-{{ $percent > 20 ? 'green' : 'red' }}-600" style="width: {{ $percent }}%"></div>
                                </div>

                                <!-- ACTIONS COMPACTES -->
                                <div class="pt-6 mt-6 border-t border-slate-50 flex justify-between items-center">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn-icon-pro bg-slate-50 text-slate-400 hover:text-green-600 hover:bg-green-50 transition border border-slate-100" title="Voir fiche publique">
                                            <i class="fa fa-external-link-alt text-xs"></i>
                                        </a>
                                        <button class="btn-icon-pro bg-slate-50 text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition border border-slate-100" title="Editer">
                                            <i class="fa fa-pen-nib text-xs"></i>
                                        </button>
                                    </div>
                                    
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Retirer cette récolte du marché ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-icon-pro bg-red-50 text-red-400 hover:bg-red-600 hover:text-white transition border border-red-100" title="Supprimer">
                                            <i class="fa fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-24 text-center bg-white rounded-[3rem] border-4 border-dashed border-slate-100 flex flex-col items-center">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6 text-3xl shadow-inner"><i class="fa fa-layer-group"></i></div>
                        <h3 class="text-xl font-black text-slate-300 uppercase italic">Stock Vide</h3>
                        <p class="text-slate-400 text-xs font-medium italic mt-2">Commencez par publier votre première récolte pour lancer vos ventes.</p>
                    </div>
                    @endforelse
                </div>

                <!-- 4. SIDEBAR ANALYTICS (3 COLONNES) -->
                <div class="lg:col-span-3 space-y-8 animate__animated animate__fadeInRight">
                    
                    <!-- Monitoring Santé GDI -->
                    <div class="bg-slate-900 p-8 rounded-[2.5rem] shadow-2xl text-white relative overflow-hidden group">
                        <div class="relative z-10">
                            <h4 class="text-xl font-black uppercase italic italic leading-none mb-6 text-green-500 tracking-tighter">GDI Monitor</h4>
                            <div class="space-y-6">
                                <div class="flex justify-between items-center p-4 bg-white/5 rounded-2xl border border-white/10 group-hover:bg-white/10 transition">
                                    <div class="leading-none">
                                        <p class="text-[10px] font-black uppercase text-slate-500 mb-1">Signal Sat</p>
                                        <p class="text-xs font-bold text-green-400 italic">Excellent</p>
                                    </div>
                                    <i class="fa fa-wifi text-green-600"></i>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-white/5 rounded-2xl border border-white/10 group-hover:bg-white/10 transition">
                                    <div class="leading-none">
                                        <p class="text-[10px] font-black uppercase text-slate-500 mb-1">DB Sync</p>
                                        <p class="text-xs font-bold text-green-400 italic">100% OK</p>
                                    </div>
                                    <i class="fa fa-database text-green-600"></i>
                                </div>
                            </div>
                        </div>
                        <i class="fa fa-microchip absolute -bottom-8 -right-8 text-8xl text-white/5 transform rotate-12 transition group-hover:rotate-0 duration-700"></i>
                    </div>

                    <!-- Conseils Métier -->
                    <div class="p-8 rounded-[2.5rem] bg-amber-50 border border-amber-100 text-left">
                        <div class="w-10 h-10 rounded-xl bg-amber-400 flex items-center justify-center text-white shadow-lg mb-6"><i class="fa fa-lightbulb"></i></div>
                        <h4 class="text-lg font-black text-amber-900 uppercase italic leading-none mb-4">Booster <br>vos ventes</h4>
                        <p class="text-[13px] text-amber-800/70 font-medium leading-relaxed italic text-justify">
                            "Monsieur le producteur, saviez-vous que les annonces avec des <b>photos nettes</b> en lumière naturelle reçoivent 3x plus de clics sur le marché de gros ?"
                        </p>
                    </div>

                    <!-- Rappel de Conformité -->
                    <div class="p-8 rounded-[2.5rem] bg-slate-50 border border-slate-200">
                        <h5 class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-6 italic border-b pb-4">Conformité GDI</h5>
                        <div class="space-y-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_8px_#16920c]"></div>
                                <p class="text-[11px] font-black uppercase text-slate-800 italic">Parcelles Auditées</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_8px_#16920c]"></div>
                                <p class="text-[11px] font-black uppercase text-slate-800 italic">KYC Identité OK</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <!-- FOOTER TECHNIQUE -->
            <div class="mt-20 pt-12 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-6 opacity-30 grayscale hover:opacity-100 hover:grayscale-0 transition duration-700 mb-10">
                 <div class="flex items-center space-x-8 text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 italic leading-none">
                     <p>© 2026 AgroBénin Enterprise Network</p>
                     <p>Stock Tracking System v4.2</p>
                 </div>
                 <div class="flex items-center space-x-10">
                     <img src="https://www.fedapay.com/assets/img/logo.png" class="h-4">
                     <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-4">
                 </div>
            </div>

        </div>
    </div>

    <!-- Scripts Fancybox (Zoom Photo Logiciel) -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation de l'effet logiciel d'image
            Fancybox.bind("[data-fancybox]", {
                Toolbar: {
                    display: {
                        right: ["slideshow", "zoomIn", "zoomOut", "fullScreen", "download", "close"],
                    },
                },
                Images: {
                    zoom: true,
                },
            });
        });
    </script>
</x-app-layout>