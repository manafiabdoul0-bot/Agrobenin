<x-app-layout>
    <!-- 
        PAGE : GESTION DES VENTES & LOGISTIQUE GDI (VERSION ELITE)
        Design : Dashboard SaaS pour Agriculteurs Pro
    -->
    
    <style>
        .sales-bg { background-color: #f8fafc; min-height: 100vh; }
        .premium-card { background: white; border-radius: 2.5rem; border: 1px solid #f1f5f9; transition: all 0.4s ease; }
        .premium-card:hover { transform: translateY(-5px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05); }
        .agri-text { color: #16920c; }
        .agri-gradient { background: linear-gradient(135deg, #16920c 0%, #0d5a07 100%); }
        
        /* Style des badges de statut */
        .status-pill { padding: 6px 16px; border-radius: 12px; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; }
        .status-paid { background-color: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
        .status-shipped { background-color: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }
        .status-delivered { background-color: #fdf2f8; color: #db2777; border: 1px solid #fce7f3; }

        .table-row { transition: all 0.3s; }
        .table-row:hover { background-color: #ffffff; box-shadow: 0 10px 25px -10px rgba(0,0,0,0.1); }

        .new-order-ping { position: relative; }
        .new-order-ping::after {
            content: ''; position: absolute; top: -4px; right: -4px; width: 10px; height: 10px;
            background: #ef4444; border-radius: 50%; border: 2px solid white; animation: pulse 2s infinite;
        }
        @keyframes pulse { 0% { transform: scale(0.9); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); } 70% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); } 100% { transform: scale(0.9); } }
    </style>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h2 class="font-black text-3xl text-gray-900 uppercase italic tracking-tighter leading-none text-center md:text-left">
                    Commandes <span class="agri-text">Reçues</span>
                </h2>
                <div class="flex items-center mt-3 justify-center md:justify-start">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-ping mr-3"></span>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 leading-none">Suivi des transactions en temps réel</p>
                </div>
            </div>
            
            <div class="flex gap-4">
                <a href="{{ route('dashboard') }}" class="bg-gray-900 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-green-700 transition">
                    Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="sales-bg py-12 px-4">
        <div class="max-w-[1600px] mx-auto sm:px-6 lg:px-8">

            <!-- 1. ANALYTICS DES VENTES -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <div class="premium-card p-8 relative overflow-hidden group text-center md:text-left">
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 mb-6 mx-auto md:mx-0 group-hover:scale-110 transition">
                            <i class="fa fa-hand-holding-usd text-2xl"></i>
                        </div>
                        <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 italic">Chiffre d'Affaires</h5>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tighter leading-none">
                            {{ number_format($sales->sum(fn($s) => $s->price_at_purchase * $s->quantity), 0, ',', ' ') }} <small class="text-sm">CFA</small>
                        </h3>
                    </div>
                </div>

                <div class="premium-card p-8 relative overflow-hidden text-center md:text-left">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 mb-6 mx-auto md:mx-0">
                        <i class="fa fa-shopping-cart text-2xl"></i>
                    </div>
                    <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 italic">Nombre de Colis</h5>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tighter leading-none">{{ $sales->count() }}</h3>
                </div>

                <div class="premium-card p-8 relative overflow-hidden text-center md:text-left">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 mb-6 mx-auto md:mx-0">
                        <i class="fa fa-truck-loading text-2xl"></i>
                    </div>
                    <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 italic">Taux de Livraison</h5>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tighter leading-none">
                        @php $delivered = $sales->where('status', 'livré')->count(); @endphp
                        {{ $sales->count() > 0 ? round(($delivered / $sales->count()) * 100) : 0 }}%
                    </h3>
                </div>

                <div class="premium-card p-8 relative overflow-hidden text-center md:text-left">
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 flex items-center justify-center text-purple-600 mb-6 mx-auto md:mx-0">
                        <i class="fa fa-layer-group text-2xl"></i>
                    </div>
                    <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 italic">Filières Actives</h5>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tighter leading-none">{{ $sales->unique('product.category_id')->count() }}</h3>
                </div>
            </div>

            <!-- 2. TABLE DES TRANSACTIONS -->
            <div class="premium-card p-4 md:p-10 shadow-2xl shadow-slate-200 overflow-hidden">
                <div class="flex flex-col md:flex-row justify-between items-center mb-10 px-6 gap-4">
                    <h3 class="font-black text-xl text-gray-800 uppercase italic tracking-tighter leading-none tracking-widest">Historique Global GDI</h3>
                </div>

                <div class="overflow-x-auto px-2">
                    <table class="w-full text-left border-separate border-spacing-y-4">
                        <thead>
                            <tr class="text-gray-400 text-[10px] font-black uppercase tracking-[0.3em] px-8">
                                <th class="px-8 pb-4">Réf & Date</th>
                                <th class="px-8 pb-4">Produit</th>
                                <th class="px-8 pb-4">Client & Logistique</th>
                                <th class="px-8 pb-4">Montant Net</th>
                                <th class="px-8 pb-4 text-center">Pilotage Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sales as $sale)
                            <tr class="bg-white table-row border border-gray-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                                
                                <td class="px-8 py-8 rounded-l-[2.5rem] border-l-8 border-green-600">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-black text-slate-800 bg-slate-100 px-3 py-1 rounded-lg w-max mb-2 uppercase tracking-tighter">#{{ $sale->order->order_number ?? 'CMD-'.$sale->id }}</span>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase italic leading-none">
                                            {{ $sale->created_at->translatedFormat('d M Y') }} <br>
                                            <small class="text-[9px] font-black">{{ $sale->created_at->format('H:i') }}</small>
                                        </p>
                                    </div>
                                </td>

                                <td class="px-8 py-8">
                                    <div class="flex items-center space-x-5">
                                        <div class="w-16 h-16 rounded-2xl bg-slate-50 flex-shrink-0 overflow-hidden p-2 border border-slate-100">
                                            <img src="{{ asset('storage/'.$sale->product->image) }}" class="w-full h-full object-contain mix-blend-multiply" onerror="this.src='https://via.placeholder.com/100'">
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="font-black text-gray-800 uppercase text-sm leading-none mb-2 tracking-tight truncate w-32">{{ $sale->product->name }}</p>
                                            <div class="flex items-center text-[9px] font-black text-amber-600 bg-amber-50 px-2 py-1 rounded-md w-max uppercase italic leading-none">
                                                <i class="fa fa-balance-scale mr-2"></i> {{ $sale->quantity }} {{ $sale->product->unit }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-8 py-8">
                                    <div class="flex flex-col space-y-3">
                                        <p class="font-black text-gray-700 text-xs uppercase tracking-tight italic truncate w-32 leading-none">{{ $sale->order->user->name }}</p>
                                        <div class="flex items-center gap-2">
                                            <a href="https://wa.me/{{ $sale->order->user->phone }}" target="_blank" 
                                               class="bg-green-500 text-white px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-widest hover:bg-black transition flex items-center shadow-sm">
                                                <i class="fab fa-whatsapp mr-1.5 text-xs"></i> WhatsApp
                                            </a>
                                            <span class="text-[9px] font-bold text-gray-400 uppercase italic leading-none">📍 {{ $sale->order->delivery_city }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-8 py-8">
                                    <p class="text-2xl font-black text-slate-900 tracking-tighter leading-none">
                                        {{ number_format($sale->price_at_purchase * $sale->quantity, 0, ',', ' ') }} 
                                        <small class="text-[10px] text-gray-400 uppercase tracking-normal">FCFA</small>
                                    </p>
                                </td>

                                <td class="px-8 py-8 rounded-r-[2.5rem]">
                                    <div class="flex flex-col items-center space-y-4">
                                        <!-- Badge État Dynamique -->
                                        @php
                                            $st = $sale->status;
                                            $class = ($st == 'payé') ? 'status-paid' : (($st == 'livré') ? 'status-delivered' : 'status-shipped');
                                            $icon = ($st == 'payé') ? '💰' : (($st == 'livré') ? '✅' : '🚀');
                                        @endphp
                                        <span class="status-pill {{ $class }} italic whitespace-nowrap">
                                            {{ $icon }} {{ $st }}
                                        </span>

                                        <!-- FORMULAIRE CORRIGÉ (SANS ERREUR 419) -->
                                        <form action="{{ route('orders.item_status', $sale->id) }}" method="POST" class="flex items-center space-x-2">
                                            @csrf 
                                            @method('PATCH')
                                            <div class="relative">
                                                <select name="status" onchange="this.form.submit()" class="pl-4 pr-10 py-2 bg-slate-50 border-none rounded-xl text-[9px] font-black uppercase tracking-widest focus:ring-2 focus:ring-green-600 cursor-pointer appearance-none shadow-inner">
                                                    <option value="payé" {{ $st == 'payé' ? 'selected' : '' }}>💰 Payer</option>
                                                    <option value="en_route" {{ $st == 'en_route' ? 'selected' : '' }}>🚀 En Route</option>
                                                    <option value="livré" {{ $st == 'livré' ? 'selected' : '' }}>✅ Livré</option>
                                                </select>
                                                <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400"><i class="fa fa-chevron-down text-[8px]"></i></div>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-32 text-center text-gray-400 font-bold italic uppercase tracking-widest">
                                    Aucune vente pour le moment.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SECTION LOGISTIQUE GDI -->
            <div class="mt-16 bg-slate-900 rounded-[3.5rem] p-12 text-white relative overflow-hidden group shadow-2xl">
                <div class="relative z-10 max-w-lg space-y-6">
                    <div class="flex items-center space-x-3 bg-green-600/20 w-max px-4 py-1.5 rounded-full border border-green-500/30">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                        <span class="text-[10px] font-black uppercase tracking-widest">Radar Logistique Actif</span>
                    </div>
                    <h3 class="text-4xl md:text-5xl font-black uppercase italic leading-none tracking-tighter">Accès au <br><span class="text-amber-400 underline decoration-8 decoration-amber-500/20 uppercase tracking-widest">Suivi Global GDI</span></h3>
                    <p class="text-gray-400 font-medium italic text-lg leading-relaxed">Visualisez la position de tous vos colis en mouvement sur la carte nationale du Bénin.</p>
                    <a href="{{ route('logistics.index') }}" class="inline-block bg-white text-slate-900 px-8 py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-xl hover:scale-105 transition-all">
                        <i class="fa fa-satellite mr-2"></i> Ouvrir le Radar
                    </a>
                </div>
                <i class="fa fa-truck-loading absolute -bottom-10 -right-10 text-[25rem] text-white/5 transform rotate-12 group-hover:rotate-0 transition duration-1000"></i>
            </div>

        </div>
    </div>

    @include('partials.footer')
</x-app-layout>