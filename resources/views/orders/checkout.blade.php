<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-800 uppercase italic tracking-tighter">
            Finaliser ma <span class="agri-text">Commande</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <!-- FORMULAIRE LIVRAISON -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-10 rounded-[3rem] shadow-xl border border-gray-100">
                    <h3 class="text-xl font-black text-gray-800 uppercase italic mb-8 border-l-4 border-green-600 pl-4">Informations de livraison</h3>
                    
                    <!-- L'action change selon si c'est un produit ou le panier -->
                    @php 
                        $routeAction = ($type == 'single') ? route('payment.process', $product->id) : route('cart.process');
                    @endphp

                    <form id="payment-form" action="{{ $routeAction }}" method="POST" class="space-y-6">
                        @csrf
                        @if($type == 'single')
                            <input type="hidden" name="quantity" value="{{ $quantity }}">
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Destinataire</label>
                                <input type="text" value="{{ Auth::user()->name }}" readonly class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent font-bold text-gray-500">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Numéro MoMo / Moov</label>
                                <input type="text" name="phone" value="{{ Auth::user()->phone }}" required class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-2 border-gray-100 focus:border-green-600 outline-none font-black text-lg">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Ville</label>
                                <select name="delivery_city" class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-2 border-gray-100 focus:border-green-600 font-bold">
                                    <option value="Cotonou">Cotonou</option>
                                    <option value="Abomey-Calavi">Abomey-Calavi</option>
                                    <option value="Porto-Novo">Porto-Novo</option>
                                    <option value="Parakou">Parakou</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Adresse de livraison</label>
                                <input type="text" name="address" placeholder="Quartier, Maison..." required class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-2 border-gray-100 focus:border-green-600 font-bold">
                            </div>
                        </div>

                        <!-- Logos Paiement -->
                        <div class="mt-10 pt-6 border-t border-gray-100">
                            <p class="text-[10px] font-black text-gray-400 uppercase mb-4">Paiement Mobile Money Bénin</p>
                            <div class="flex space-x-6 grayscale opacity-60">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/af/MTN_Logo.svg/800px-MTN_Logo.svg.png" class="h-8">
                                <img src="https://www.moov-africa.bj/wp-content/uploads/2021/01/moov-africa-logo.png" class="h-8">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- RÉSUMÉ DU PANIER -->
            <div class="lg:col-span-1">
                <div class="bg-gray-900 rounded-[3rem] p-8 text-white shadow-2xl sticky top-28">
                    <h3 class="text-lg font-black uppercase italic mb-8 border-b border-white/10 pb-4 text-amber-400 tracking-widest leading-none">Récapitulatif</h3>
                    
                    <div class="space-y-4 mb-8 max-h-60 overflow-y-auto pr-2">
                        @if($type == 'single')
                            <!-- Un seul produit -->
                            <div class="flex items-center space-x-4">
                                <img src="{{ asset('storage/'.$product->image) }}" class="w-12 h-12 rounded-xl bg-white/10 p-1" onerror="this.src='https://via.placeholder.com/100'">
                                <div class="flex-1">
                                    <p class="font-black uppercase text-[10px] leading-none">{{ $product->name }}</p>
                                    <p class="text-[10px] text-gray-400">Qté : {{ $quantity }}</p>
                                </div>
                                <p class="text-xs font-black">{{ number_format($total) }} CFA</p>
                            </div>
                        @else
                            <!-- Liste du panier -->
                            @foreach($cart as $item)
                            <div class="flex items-center space-x-4 border-b border-white/5 pb-2">
                                <img src="{{ asset('storage/'.$item['image']) }}" class="w-10 h-10 rounded-lg bg-white/10 p-1" onerror="this.src='https://via.placeholder.com/100'">
                                <div class="flex-1">
                                    <p class="font-black uppercase text-[9px] leading-none">{{ $item['name'] }}</p>
                                    <p class="text-[9px] text-gray-400">x{{ $item['quantity'] }}</p>
                                </div>
                                <p class="text-[10px] font-black">{{ number_format($item['price'] * $item['quantity']) }} CFA</p>
                            </div>
                            @endforeach
                        @endif
                    </div>

                    <div class="pt-4 border-t border-white/10 flex justify-between items-end mb-10">
                        <span class="text-lg font-black uppercase italic">Total</span>
                        <span class="text-3xl font-black text-amber-400 tracking-tighter">{{ number_format($total) }} <small class="text-xs">CFA</small></span>
                    </div>

                    <button type="submit" form="payment-form" class="w-full bg-green-600 hover:bg-green-500 text-white py-6 rounded-2xl font-black uppercase tracking-widest text-sm shadow-xl transition-all active:scale-95 flex items-center justify-center">
                        Confirmer et Payer
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>