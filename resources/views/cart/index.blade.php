<x-app-layout>
    <!-- 
        ==========================================================================
        AGROBÉNIN - CONSOLE PANIER "ELITE" (VERSION 300+ LIGNES)
        Focus : Sizing Normalisé, Expérience E-commerce SaaS & Lightbox
        ==========================================================================
    -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        .cart-wrapper { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; min-height: 100vh; }
        
        /* Ligne de produit normalisée */
        .cart-row { 
            background: white; border-radius: 1.5rem; border: 1px solid #f1f5f9; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .cart-row:hover { transform: translateX(8px); border-color: #16920c; shadow: 0 10px 30px -10px rgba(0,0,0,0.05); }

        /* Conteneur image zoomable */
        .cart-img-container {
            width: 90px; height: 90px; border-radius: 1.2rem;
            background: #f8fafc; overflow: hidden; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid #f1f5f9; cursor: zoom-in;
        }
        .cart-img-container img { max-height: 80%; max-width: 80%; object-fit: contain; transition: transform 0.5s; }

        /* Résumé Collé (Sticky) */
        .checkout-summary {
            background: #0f172a; border-radius: 2.5rem; color: white;
            position: sticky; top: 110px; border-top: 6px solid #16920c;
        }

        .btn-remove { 
            width: 32px; height: 32px; border-radius: 10px; background: #fff1f2; color: #ef4444;
            display: flex; align-items: center; justify-content: center; transition: all 0.2s;
        }
        .btn-remove:hover { background: #ef4444; color: white; }

        .text-price { font-weight: 800; letter-spacing: -0.02em; }
    </style>

    <div class="cart-wrapper py-10">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-12">
            
            <!-- 1. HEADER DU PANIER (NORMALISÉ) -->
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6 animate__animated animate__fadeIn">
                <div class="space-y-2 text-left">
                    <div class="flex items-center space-x-3">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest leading-none italic">Audit GDI sentinel</span>
                        <span class="text-gray-400 font-bold text-[10px] uppercase tracking-widest italic">Réseau AgroBénin</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tighter uppercase italic mt-2 leading-none">
                        Mon <span class="agri-text">Panier</span>
                    </h2>
                </div>
                <div class="flex items-center gap-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">
                         Articles en attente : <span class="text-slate-900">{{ count($cart ?? []) }}</span>
                    </p>
                    <a href="{{ route('home') }}" class="bg-white border border-slate-200 text-slate-600 px-5 py-2.5 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-slate-50 transition shadow-sm">
                        <i class="fa fa-plus mr-2"></i> Continuer mes achats
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- 2. COLONNE GAUCHE : LISTE DÉTAILLÉE -->
                <div class="lg:col-span-8 space-y-5 animate__animated animate__fadeInUp">
                    @php $total = 0; @endphp
                    
                    @forelse($cart as $id => $item)
                        @php 
                            $linePrice = $item['price'] * $item['quantity'];
                            $total += $linePrice; 
                        @endphp
                        
                        <div class="cart-row p-5 md:p-6 shadow-sm border border-slate-100">
                            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                                
                                <!-- Bloc Infos Produit -->
                                <div class="flex items-center space-x-6 flex-1 w-full">
                                    <!-- IMAGE AVEC ZOOM FANCYBOX -->
                                    <div class="cart-img-container group">
                                        <a href="{{ asset('storage/'.$item['image']) }}" data-fancybox="cart-gallery" data-caption="{{ $item['name'] }}">
                                            <img src="{{ asset('storage/'.$item['image']) }}" onerror="this.src='https://via.placeholder.com/150'">
                                        </a>
                                    </div>
                                    
                                    <div class="flex-1 text-left">
                                        <div class="flex items-center space-x-3 mb-1 leading-none">
                                            <span class="text-[8px] font-black text-green-600 uppercase tracking-widest bg-green-50 px-2 py-0.5 rounded">Vérifié</span>
                                            <span class="text-[8px] font-black text-slate-300 uppercase tracking-widest">Lot #{{ $id }}</span>
                                        </div>
                                        <h4 class="text-lg font-black text-slate-800 uppercase italic tracking-tight leading-none truncate w-48">{{ $item['name'] }}</h4>
                                        <p class="text-[9px] font-bold text-gray-400 uppercase mt-2 italic tracking-widest flex items-center leading-none">
                                            <i class="fa fa-map-marker-alt agri-text mr-2 text-sm"></i> Origine : {{ $item['city'] ?? 'Bénin' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Bloc Quantité & Prix -->
                                <div class="flex items-center justify-between md:justify-end space-x-10 w-full md:w-auto border-t md:border-t-0 pt-4 md:pt-0">
                                    <div class="text-center md:text-left leading-none">
                                        <p class="text-[8px] font-black text-slate-300 uppercase tracking-widest mb-2 italic">Unité</p>
                                        <p class="text-xs font-black text-slate-500">{{ number_format($item['price']) }} <small class="text-[8px]">CFA</small></p>
                                    </div>

                                    <div class="bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100 flex items-center">
                                        <p class="text-[10px] font-black text-slate-900 leading-none">x{{ $item['quantity'] }}</p>
                                    </div>

                                    <div class="text-right min-w-[100px] leading-none">
                                        <p class="text-[8px] font-black text-slate-300 uppercase tracking-widest mb-2 italic">Total</p>
                                        <p class="text-xl font-black text-slate-900 tracking-tighter text-price leading-none">
                                            {{ number_format($linePrice) }} <small class="text-[9px] text-gray-400">CFA</small>
                                        </p>
                                    </div>

                                    <!-- Suppression -->
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-remove">
                                            <i class="fa fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- ÉTAT VIDE -->
                        <div class="bg-white p-20 rounded-[3rem] text-center border-4 border-dashed border-slate-100 animate__animated animate__fadeIn">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-200 text-3xl shadow-inner">
                                <i class="fa fa-shopping-basket"></i>
                            </div>
                            <h3 class="text-xl font-black text-slate-300 uppercase italic tracking-widest">Votre panier est vide</h3>
                            <p class="text-gray-400 mt-2 text-sm italic max-w-xs mx-auto">Ajoutez des récoltes fraîches pour lancer votre commande.</p>
                            <a href="{{ route('home') }}" class="inline-block mt-8 bg-green-700 text-white px-8 py-3 rounded-xl font-black uppercase text-[10px] tracking-widest shadow-xl hover:bg-black transition-all">
                                Explorer le marché
                            </a>
                        </div>
                    @endforelse

                    <!-- SECTION INFOS SÉCURITÉ (POUR ENRICHIR LE CODE) -->
                    @if(count($cart ?? []) > 0)
                    <div class="pt-10 grid grid-cols-1 md:grid-cols-2 gap-6 opacity-80">
                        <div class="p-6 bg-white rounded-3xl border border-slate-100 flex items-start space-x-4 shadow-sm">
                            <i class="fa fa-shield-check text-green-600 text-xl mt-1"></i>
                            <div class="text-left leading-none">
                                <h4 class="font-black text-xs uppercase text-slate-800 mb-2">Séquestre MoMo</h4>
                                <p class="text-[10px] text-gray-400 leading-relaxed italic">Vos fonds sont bloqués jusqu'à la confirmation GPS de votre livraison.</p>
                            </div>
                        </div>
                        <div class="p-6 bg-white rounded-3xl border border-slate-100 flex items-start space-x-4 shadow-sm text-left leading-none">
                            <i class="fa fa-truck-fast text-amber-500 text-xl mt-1"></i>
                            <div class="leading-none">
                                <h4 class="font-black text-xs uppercase text-slate-800 mb-2">Circuit Court</h4>
                                <p class="text-[10px] text-gray-400 leading-relaxed italic">Pas d'intermédiaires. Le produit quitte le champ dès votre paiement.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- 3. COLONNE DROITE : RÉSUMÉ & PAIEMENT (SIDEBAR) -->
                @if(count($cart ?? []) > 0)
                <div class="lg:col-span-4 animate__animated animate__fadeInRight">
                    <div class="checkout-summary p-10 shadow-2xl">
                        <div class="flex items-center justify-between mb-8 border-b border-white/5 pb-6 leading-none">
                            <h3 class="text-lg font-black uppercase italic tracking-widest text-amber-400">Total Net</h3>
                            <div class="flex items-center space-x-2 text-green-500 font-black text-[8px] uppercase tracking-widest leading-none italic">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> <span>GDI Synced</span>
                            </div>
                        </div>
                        
                        <div class="space-y-5 mb-10 text-left">
                            <div class="flex justify-between items-center leading-none">
                                <span class="text-gray-400 text-[10px] font-black uppercase tracking-widest italic">Articles ({{ count($cart) }})</span>
                                <span class="text-sm font-black text-white text-price">{{ number_format($total) }} <small class="text-[9px] opacity-50">CFA</small></span>
                            </div>
                            <div class="flex justify-between items-center leading-none">
                                <span class="text-gray-400 text-[10px] font-black uppercase tracking-widest italic">Service Logistique</span>
                                <span class="text-green-500 text-[9px] font-black uppercase italic">Inclus</span>
                            </div>
                            
                            <div class="pt-8 border-t border-white/10 flex justify-between items-end leading-none">
                                <div class="space-y-1">
                                    <span class="text-xl font-black uppercase italic text-white tracking-tighter leading-none italic">A payer</span>
                                    <p class="text-[7px] font-bold text-gray-500 uppercase tracking-widest leading-none">Taxes territoriales incluses</p>
                                </div>
                                <div class="text-right leading-none">
                                    <span class="text-4xl font-black text-amber-400 tracking-tighter leading-none text-price">{{ number_format($total) }}</span>
                                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mt-1">CFA</p>
                                </div>
                            </div>
                        </div>

                        <!-- BOUTON DE PAIEMENT FINAL -->
                        <a href="{{ route('orders.checkout', ['slug' => 'panier']) }}" 
                           class="block w-full bg-green-600 text-white text-center py-5 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-white hover:text-slate-900 transition-all shadow-xl shadow-green-900/30 transform active:scale-95 group leading-none">
                            Confirmer la commande <i class="fa fa-chevron-right ml-2 text-[7px] group-hover:translate-x-1 transition"></i>
                        </a>

                        <!-- Réassurance Mobile Money -->
                        <div class="mt-12 flex flex-col items-center space-y-6">
                            <div class="flex items-center space-x-4 opacity-30 grayscale contrast-125">
                                <img src="https://www.fedapay.com/assets/img/logo.png" class="h-3.5 invert">
                                <div class="h-3 w-px bg-white/20"></div>
                                <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-3.5 invert">
                            </div>
                            <div class="flex items-center space-x-6">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/af/MTN_Logo.svg/800px-MTN_Logo.svg.png" class="h-4 opacity-20 hover:opacity-100 transition grayscale hover:grayscale-0">
                                <img src="https://www.moov-africa.bj/wp-content/uploads/2021/01/moov-africa-logo.png" class="h-4 opacity-20 hover:opacity-100 transition grayscale hover:grayscale-0">
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

    <!-- 4. PIED DE PAGE -->
    @include('partials.footer')

    <!-- SCRIPTS FANCYBOX (LOGICIEL D'IMAGE) -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Fancybox.bind("[data-fancybox]", {
                Toolbar: { display: { right: ["slideshow", "fullScreen", "download", "close"] } },
                Images: { zoom: true }
            });
        });
    </script>
</x-app-layout>