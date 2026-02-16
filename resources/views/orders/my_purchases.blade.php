<x-app-layout>
    <style>
        .stepper-item { position: relative; display: flex; flex-direction: column; align-items: center; flex: 1; }
        .stepper-item::after { content: ""; position: absolute; top: 1.25rem; left: 50%; width: 100%; height: 2px; background: #e2e8f0; z-index: 1; }
        .stepper-item:last-child::after { content: none; }
        .stepper-active .step-counter { background: #16920c; color: white; border-color: #16920c; box-shadow: 0 0 15px rgba(22, 146, 12, 0.4); }
        .stepper-active::after { background: #16920c; }
        .step-counter { position: relative; z-index: 5; display: flex; justify-content: center; align-items: center; width: 2.5rem; height: 2.5rem; border-radius: 50%; background: white; border: 2px solid #e2e8f0; font-weight: 800; font-size: 12px; }
    </style>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-black text-4xl text-slate-900 uppercase italic tracking-tighter leading-none">
                    Mes <span class="agri-text">Commandes</span>
                </h2>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mt-3 italic">Historique des achats et traçabilité des colis</p>
            </div>
            <a href="{{ route('home') }}" class="bg-white border-2 border-slate-100 text-slate-600 px-8 py-3 rounded-2xl font-black text-xs uppercase hover:bg-slate-900 hover:text-white transition-all shadow-lg">
                <i class="fa fa-shopping-basket mr-2 text-green-600"></i> Continuer mes achats
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#fcfdfe]">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- 1. DASHBOARD MINI-STATS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16 text-left leading-none">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-50 flex items-center justify-between group hover:border-green-600 transition duration-500">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Commandes</p>
                        <h4 class="text-3xl font-black text-slate-800">{{ $orders->count() }}</h4>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 shadow-inner"><i class="fa fa-receipt text-2xl"></i></div>
                </div>
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-50 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Livraison en cours</p>
                        <h4 class="text-3xl font-black text-amber-500">{{ $orders->where('status', 'payé')->count() }}</h4>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500 shadow-inner animate-pulse"><i class="fa fa-truck text-2xl"></i></div>
                </div>
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-50 flex items-center justify-between border-b-8 border-b-green-600">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Montant Injecté</p>
                        <h4 class="text-3xl font-black text-slate-900 tracking-tighter">{{ number_format($orders->sum('total_price')) }} <small class="text-xs">CFA</small></h4>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-slate-900 flex items-center justify-center text-white shadow-2xl"><i class="fa fa-wallet text-2xl"></i></div>
                </div>
            </div>

            <!-- 2. LISTE DES COMMANDES -->
            <div class="space-y-12">
                @forelse($orders as $order)
                <div class="bg-white rounded-[3.5rem] shadow-2xl border border-slate-50 overflow-hidden relative group">
                    <!-- Top Info Bar -->
                    <div class="bg-slate-900 p-8 px-12 text-white flex flex-col lg:flex-row justify-between items-center gap-6 leading-none">
                        <div class="flex items-center space-x-6 text-left">
                            <div class="w-16 h-16 rounded-3xl bg-white/10 flex items-center justify-center text-green-400 border border-white/10 italic font-black text-2xl uppercase">
                                {{ substr($order->status, 0, 1) }}
                            </div>
                            <div>
                                <span class="text-[10px] font-black uppercase text-green-500 tracking-[0.4em]">Réf: {{ $order->order_number ?? 'CMD-'.$order->id }}</span>
                                <h3 class="text-xl font-black italic tracking-tighter uppercase mt-1">Achat du {{ $order->created_at->translatedFormat('d F Y') }}</h3>
                            </div>
                        </div>

                        <!-- PROGRESSION DE LIVRAISON -->
                        <div class="flex w-full lg:w-[400px]">
                            <div class="stepper-item stepper-active">
                                <div class="step-counter"><i class="fa fa-check"></i></div>
                                <p class="text-[8px] font-black uppercase mt-2 opacity-50 tracking-widest text-white">Payé</p>
                            </div>
                            <div class="stepper-item {{ in_array($order->status, ['payé','livré']) ? 'stepper-active' : '' }}">
                                <div class="step-counter"><i class="fa fa-truck-loading"></i></div>
                                <p class="text-[8px] font-black uppercase mt-2 opacity-50 tracking-widest text-white">Collecte</p>
                            </div>
                            <div class="stepper-item {{ $order->status == 'livré' ? 'stepper-active' : '' }}">
                                <div class="step-counter"><i class="fa fa-home"></i></div>
                                <p class="text-[8px] font-black uppercase mt-2 opacity-50 tracking-widest text-white">Livré</p>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des Articles -->
                    <div class="p-10 lg:p-14 space-y-10">
                        @foreach($order->items as $item)
                        <div class="flex flex-col md:flex-row items-center justify-between gap-10 border-b border-slate-50 pb-10 last:border-0 last:pb-0 text-left leading-none">
                            <div class="flex items-center space-x-8 flex-1">
                                <div class="w-24 h-24 rounded-[2rem] bg-slate-50 border border-slate-100 overflow-hidden shadow-inner group-hover:scale-105 transition duration-500">
                                    <img src="{{ asset('storage/'.$item->product->image) }}" class="w-full h-full object-contain" onerror="this.src='https://via.placeholder.com/200'">
                                </div>
                                <div class="space-y-2">
                                    <span class="text-[9px] font-black uppercase text-amber-500 tracking-widest bg-amber-50 px-3 py-1 rounded-full border border-amber-100 italic">Filière {{ $item->product->category->name }}</span>
                                    <h4 class="text-2xl font-black text-slate-800 uppercase italic tracking-tighter">{{ $item->product->name }}</h4>
                                    <div class="flex items-center gap-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">
                                        <span><i class="fa fa-user agri-text mr-1"></i> {{ $item->product->seller->name }}</span>
                                        <span><i class="fa fa-map-marker-alt agri-text mr-1 text-red-500"></i> {{ $item->product->city }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center space-x-12">
                                <div class="text-center">
                                    <p class="text-[10px] font-black text-slate-300 uppercase mb-2">Quantité</p>
                                    <p class="text-xl font-black text-slate-800 tracking-tighter">{{ $item->quantity }} <small class="text-[10px]">{{ $item->product->unit }}</small></p>
                                </div>
                                <div class="text-right min-w-[100px]">
                                    <p class="text-[10px] font-black text-slate-300 uppercase mb-2">Sous-total</p>
                                    <p class="text-xl font-black agri-text tracking-tighter">{{ number_format($item->price_at_purchase * $item->quantity) }} <small class="text-[10px]">CFA</small></p>
                                </div>
                                
                                <div class="flex space-x-3 border-l pl-10 border-slate-100">
                                    @if($item->product->seller)
                                    <a href="https://wa.me/{{ $item->product->seller->phone }}" target="_blank" class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-600 hover:text-white transition shadow-sm" title="WhatsApp Vendeur">
                                        <i class="fab fa-whatsapp text-xl"></i>
                                    </a>
                                    @endif
                                    <!-- LIEN LOGISTIQUE LIVE AJOUTÉ -->
                                    <a href="{{ route('logistics.track', $order->id) }}" class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center hover:bg-black transition shadow-xl" title="Logistique Live">
                                        <i class="fa fa-truck-moving"></i>
                                    </a>
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="w-12 h-12 rounded-2xl bg-slate-900 text-white flex items-center justify-center hover:bg-green-700 transition shadow-xl" title="Tracer la parcelle">
                                        <i class="fa fa-map-marked-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pied de commande : Impact Terroir -->
                    <div class="bg-green-50 p-8 px-12 border-t border-green-100 flex flex-col md:flex-row justify-between items-center gap-10 leading-none">
                        <div class="flex items-center space-x-6 text-left">
                            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-green-600 shadow-sm border border-green-100 italic font-black text-xl leading-none uppercase">GDI</div>
                            <div>
                                <h5 class="text-xs font-black text-green-900 uppercase italic tracking-tighter">Impact Local Certifié</h5>
                                <p class="text-[10px] text-green-700 font-medium italic leading-relaxed">Votre achat soutient directement l'économie de la commune de {{ $order->delivery_city }}.</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 italic">Total Débité Mobile Money</span>
                            <p class="text-4xl font-black text-slate-900 tracking-tighter leading-none">{{ number_format($order->total_price) }} <small class="text-sm font-black uppercase tracking-widest">FCFA</small></p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-40 bg-white rounded-[4rem] border-4 border-dashed border-slate-100 flex flex-col items-center">
                    <h3 class="text-2xl font-black text-slate-300 uppercase italic tracking-widest">Aucune commande trouvée</h3>
                    <a href="{{ route('home') }}" class="inline-block mt-10 bg-green-700 text-white px-12 py-5 rounded-[2rem] font-black uppercase text-xs tracking-[0.2em] shadow-2xl hover:bg-slate-900 transition-all">Retourner au marché</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    @include('partials.footer')
</x-app-layout>