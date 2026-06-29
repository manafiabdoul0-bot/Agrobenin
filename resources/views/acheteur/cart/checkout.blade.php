<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Validation de la commande - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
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
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .bg-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        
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
        
        .btn {
            padding: 12px 28px;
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
        
        .btn-amber {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }
        
        .btn-amber:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-family: 'Jost', sans-serif;
            font-size: 0.95rem;
            background: white;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #16920c;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
        }
        
        .form-input.error {
            border-color: #ef4444;
        }
        
        .form-label {
            display: block;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
            font-size: 0.85rem;
        }
        
        .payment-option {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .payment-option:hover {
            border-color: #16920c;
        }
        
        .payment-option.selected {
            border-color: #16920c;
            background: #f0fdf4;
        }
        
        .payment-option input[type="radio"] {
            display: none;
        }
        
        .payment-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
            flex-shrink: 0;
        }
        
        .bg-mtn { background: #ffcc00; color: #1a1a2e; }
        .bg-moov { background: #0055a5; color: white; }
        .bg-orange { background: #ff6600; color: white; }
        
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
        
        .checkout-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .checkout-item:last-child {
            border-bottom: none;
        }
        
        .checkout-item-image {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e5e7eb;
            flex-shrink: 0;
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
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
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
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Acheteur</p>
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
        <a href="{{ route('acheteur.dashboard') }}" class="sidebar-link">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('acheteur.orders.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-bag"></i> Mes commandes
        </a>
        <a href="{{ route('acheteur.cart.index') }}" class="sidebar-link active">
            <i class="fas fa-shopping-cart"></i> Mon panier
        </a>
        <a href="{{ route('acheteur.favorites.index') }}" class="sidebar-link">
            <i class="fas fa-heart"></i> Mes favoris
        </a>
        <a href="{{ route('acheteur.payment.index') }}" class="sidebar-link">
            <i class="fas fa-credit-card"></i> Mes paiements
        </a>
        <a href="{{ route('acheteur.profile.index') }}" class="sidebar-link">
            <i class="fas fa-user"></i> Mon profil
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
                <h2 class="text-3xl font-black text-gray-800">💳 Validation de la commande</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
            </div>
            <a href="{{ route('acheteur.cart.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au panier
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Formulaire -->
            <div class="lg:col-span-2">
                <form action="{{ route('acheteur.payment.process-cart') }}" method="POST" id="checkoutForm">
                    @csrf

                    <!-- Adresse de livraison -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6 zoom-in">
                        <h3 class="text-lg font-black text-gray-800 mb-4">
                            <i class="fas fa-map-pin text-green-600 mr-2"></i>
                            Adresse de livraison
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="delivery_address" class="form-label">Adresse complète</label>
                                <textarea name="delivery_address" id="delivery_address" rows="2" 
                                          class="form-input @error('delivery_address') error @enderror"
                                          placeholder="Ex: Quartier Akpakpa, Rue 12" required>{{ old('delivery_address', Auth::user()->address) }}</textarea>
                                @error('delivery_address')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="delivery_city" class="form-label">Ville</label>
                                <select name="delivery_city" id="delivery_city" 
                                        class="form-input @error('delivery_city') error @enderror" required>
                                    <option value="">Sélectionnez une ville</option>
                                    <option value="Cotonou" {{ old('delivery_city', Auth::user()->city) == 'Cotonou' ? 'selected' : '' }}>Cotonou</option>
                                    <option value="Porto-Novo" {{ old('delivery_city', Auth::user()->city) == 'Porto-Novo' ? 'selected' : '' }}>Porto-Novo</option>
                                    <option value="Parakou" {{ old('delivery_city', Auth::user()->city) == 'Parakou' ? 'selected' : '' }}>Parakou</option>
                                    <option value="Abomey-Calavi" {{ old('delivery_city', Auth::user()->city) == 'Abomey-Calavi' ? 'selected' : '' }}>Abomey-Calavi</option>
                                    <option value="Bohicon" {{ old('delivery_city', Auth::user()->city) == 'Bohicon' ? 'selected' : '' }}>Bohicon</option>
                                    <option value="Ouidah" {{ old('delivery_city', Auth::user()->city) == 'Ouidah' ? 'selected' : '' }}>Ouidah</option>
                                    <option value="Natitingou" {{ old('delivery_city', Auth::user()->city) == 'Natitingou' ? 'selected' : '' }}>Natitingou</option>
                                    <option value="Lokossa" {{ old('delivery_city', Auth::user()->city) == 'Lokossa' ? 'selected' : '' }}>Lokossa</option>
                                </select>
                                @error('delivery_city')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Moyen de paiement -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6 zoom-in" style="animation-delay: 0.1s">
                        <h3 class="text-lg font-black text-gray-800 mb-4">
                            <i class="fas fa-credit-card text-amber-500 mr-2"></i>
                            Moyen de paiement
                        </h3>

                        <div class="space-y-3">
                            <!-- MTN MoMo -->
                            <label class="payment-option selected" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="mtn_momo" checked>
                                <div class="payment-icon bg-mtn"><i class="fas fa-phone"></i></div>
                                <div>
                                    <p class="font-bold text-gray-800">MTN Mobile Money</p>
                                    <p class="text-xs text-gray-500">Paiement mobile sécurisé</p>
                                </div>
                                <span class="ml-auto text-xs text-green-600 font-bold"><i class="fas fa-check-circle"></i> Sélectionné</span>
                            </label>

                            <!-- Moov Money -->
                            <label class="payment-option" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="moov_money">
                                <div class="payment-icon bg-moov"><i class="fas fa-phone"></i></div>
                                <div>
                                    <p class="font-bold text-gray-800">Moov Money</p>
                                    <p class="text-xs text-gray-500">Paiement mobile sécurisé</p>
                                </div>
                            </label>

                            <!-- Orange Money -->
                            <label class="payment-option" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="orange_money">
                                <div class="payment-icon bg-orange"><i class="fas fa-phone"></i></div>
                                <div>
                                    <p class="font-bold text-gray-800">Orange Money</p>
                                    <p class="text-xs text-gray-500">Paiement mobile sécurisé</p>
                                </div>
                            </label>
                        </div>

                        <div class="mt-4">
                            <label for="phone" class="form-label">Numéro de téléphone (pour le paiement)</label>
                            <input type="tel" name="phone" id="phone" 
                                   class="form-input @error('phone') error @enderror"
                                   placeholder="Ex: 01 45 20 78 76" 
                                   value="{{ old('phone', Auth::user()->phone) }}" required>
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Bouton de validation -->
                    <button type="submit" class="btn btn-amber w-full text-lg py-4">
                        <i class="fas fa-shield-check"></i>
                        Confirmer et payer {{ number_format($total, 0, ',', ' ') }} FCFA
                    </button>

                    <p class="text-xs text-gray-400 text-center mt-3">
                        <i class="fas fa-lock text-green-600 mr-1"></i>
                        Transactions 100% sécurisées
                    </p>
                </form>
            </div>

            <!-- Résumé -->
            <div>
                <div class="bg-white rounded-2xl border border-gray-200 p-6 sticky top-20 zoom-in" style="animation-delay: 0.2s">
                    <h3 class="text-xl font-black text-gray-800 mb-4">📋 Récapitulatif</h3>

                    <!-- Produits -->
                    <div class="max-h-60 overflow-y-auto pr-2">
                        @foreach($cartItems as $item)
                        <div class="checkout-item">
                            <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : 'https://via.placeholder.com/50' }}" 
                                 class="checkout-item-image" alt="{{ $item->product->name }}" onerror="this.src='https://via.placeholder.com/50'">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-800 truncate">{{ $item->product->name }}</p>
                                <p class="text-xs text-gray-400">x{{ $item->quantity }}</p>
                            </div>
                            <p class="font-bold text-green-600 text-sm">{{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} FCFA</p>
                        </div>
                        @endforeach
                    </div>

                    <div class="divider border-t border-gray-200 my-4"></div>

                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Sous-total</span>
                            <span class="font-bold">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Livraison</span>
                            <span class="font-bold {{ $shipping == 0 ? 'text-green-600' : '' }}">
                                @if($shipping == 0)
                                    <i class="fas fa-gift mr-1"></i> Gratuite
                                @else
                                    {{ number_format($shipping, 0, ',', ' ') }} FCFA
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">TVA (0%)</span>
                            <span class="font-bold">0 FCFA</span>
                        </div>

                        <div class="border-t border-gray-200 pt-3"></div>

                        <div class="flex justify-between text-xl">
                            <span class="font-black text-gray-800">Total</span>
                            <span class="font-black text-green-600">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>

                        @if($shipping > 0)
                            <p class="text-xs text-amber-600 text-center">
                                <i class="fas fa-info-circle mr-1"></i>
                                Ajoutez {{ number_format(50000 - $subtotal, 0, ',', ' ') }} FCFA pour la livraison gratuite
                            </p>
                        @else
                            <p class="text-xs text-green-600 text-center">
                                <i class="fas fa-check-circle mr-1"></i>
                                Livraison gratuite !
                            </p>
                        @endif
                    </div>

                    <div class="mt-4 p-3 bg-green-50 rounded-xl border border-green-100">
                        <p class="text-xs text-gray-600 text-center">
                            <i class="fas fa-satellite-dish text-green-600 mr-1"></i>
                            Cette commande sera traçable par GDI
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Validation commande v1.0</p>
    </div>

</main>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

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

    function selectPayment(element) {
        document.querySelectorAll('.payment-option').forEach(el => {
            el.classList.remove('selected');
            el.querySelector('span.ml-auto')?.remove();
        });
        element.classList.add('selected');
        const checkmark = document.createElement('span');
        checkmark.className = 'ml-auto text-xs text-green-600 font-bold';
        checkmark.innerHTML = '<i class="fas fa-check-circle"></i> Sélectionné';
        element.appendChild(checkmark);
        element.querySelector('input[type="radio"]').checked = true;
    }

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif
</script>

</body>
</html>