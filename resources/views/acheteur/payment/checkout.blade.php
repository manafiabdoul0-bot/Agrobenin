<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Paiement - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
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
        
        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
        }
        
        .btn-success:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
        }
        
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            border-color: #16920c;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-family: 'Jost', sans-serif;
            font-size: 0.95rem;
        }
        
        .form-input:focus {
            border-color: #16920c;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
            outline: none;
        }
        
        .form-input.border-red-500 { border-color: #ef4444; }
        
        .form-label {
            display: block;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
            font-size: 0.9rem;
        }
        
        .form-group { margin-bottom: 20px; }
        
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
        
        .step-card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            padding: 32px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .step-card:hover {
            border-color: #16920c;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .step-indicator {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: #f0fdf4;
            color: #16920c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            border: 1px solid #dcfce7;
            flex-shrink: 0;
        }
        
        .pay-option {
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .pay-option:hover {
            border-color: #16920c;
            background: #f0fdf4;
        }
        
        .pay-option.moov:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }
        
        .pay-radio:checked + .pay-option {
            border-color: #16920c;
            background: #f0fdf4;
        }
        
        .pay-radio:checked + .pay-option.moov {
            border-color: #2563eb;
            background: #eff6ff;
        }
        
        .summary-card {
            background: #0f172a;
            border-radius: 20px;
            padding: 32px;
            color: white;
            position: sticky;
            top: 100px;
        }
        
        .summary-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        
        .summary-item:last-child {
            border-bottom: none;
        }
        
        .summary-image {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid rgba(255,255,255,0.1);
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
            .summary-card { position: relative; top: 0; }
            .step-card { padding: 20px; }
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
        
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #16920c; border-radius: 10px; }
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
                <i class="fas fa-arrow-left"></i> Modifier le panier
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Formulaire -->
            <div class="lg:col-span-2 space-y-6">
                <form id="checkout-form" action="{{ route('acheteur.payment.process-cart') }}" method="POST">
                    @csrf

                    <!-- Étape 1 : Livraison -->
                    <div class="step-card zoom-in" style="animation-delay: 0.05s">
                        <div class="flex items-center gap-4 mb-6 pb-4 border-b border-gray-200">
                            <div class="step-indicator">1</div>
                            <div>
                                <h3 class="text-lg font-black text-gray-800">📍 Informations de livraison</h3>
                                <p class="text-xs text-gray-400">Définissez votre point de réception</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-phone text-green-600 mr-1"></i> Téléphone MoMo <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="phone" class="form-input @error('phone') border-red-500 @enderror" 
                                       value="{{ Auth::user()->phone ?? '' }}" placeholder="+229 90 00 00 00" required>
                                @error('phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-city text-green-600 mr-1"></i> Ville <span class="text-red-500">*</span>
                                </label>
                                <select name="delivery_city" class="form-input @error('delivery_city') border-red-500 @enderror" required>
                                    <option value="">Sélectionner</option>
                                    <option value="Cotonou" {{ old('delivery_city') == 'Cotonou' ? 'selected' : '' }}>Cotonou</option>
                                    <option value="Abomey-Calavi" {{ old('delivery_city') == 'Abomey-Calavi' ? 'selected' : '' }}>Abomey-Calavi</option>
                                    <option value="Porto-Novo" {{ old('delivery_city') == 'Porto-Novo' ? 'selected' : '' }}>Porto-Novo</option>
                                    <option value="Parakou" {{ old('delivery_city') == 'Parakou' ? 'selected' : '' }}>Parakou</option>
                                </select>
                                @error('delivery_city')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group md:col-span-2">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt text-green-600 mr-1"></i> Adresse <span class="text-red-500">*</span>
                                </label>
                                <textarea name="address" class="form-input @error('address') border-red-500 @enderror" 
                                          rows="3" placeholder="Quartier, rue, point de repère..." required>{{ old('address') }}</textarea>
                                @error('address')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Étape 2 : Paiement -->
                    <div class="step-card zoom-in" style="animation-delay: 0.1s">
                        <div class="flex items-center gap-4 mb-6 pb-4 border-b border-gray-200">
                            <div class="step-indicator" style="background:#fff7ed; color:#d97706;">2</div>
                            <div>
                                <h3 class="text-lg font-black text-gray-800">💳 Moyen de paiement</h3>
                                <p class="text-xs text-gray-400">Choisissez votre opérateur</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="relative">
                                <input type="radio" name="provider" value="mtn" id="mtn" class="pay-radio sr-only" checked>
                                <label for="mtn" class="pay-option flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-yellow-400 rounded-xl flex items-center justify-center text-white shadow-lg">
                                            <i class="fas fa-mobile-screen text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-sm">MTN MoMo</h4>
                                            <p class="text-xs text-gray-400">Paiement Bénin</p>
                                        </div>
                                    </div>
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/af/MTN_Logo.svg/800px-MTN_Logo.svg.png" class="h-6 opacity-30">
                                </label>
                            </div>

                            <div class="relative">
                                <input type="radio" name="provider" value="moov" id="moov" class="pay-radio sr-only">
                                <label for="moov" class="pay-option moov flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                                            <i class="fas fa-fingerprint text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-sm">Moov Money</h4>
                                            <p class="text-xs text-gray-400">Secured by USSD</p>
                                        </div>
                                    </div>
                                    <img src="https://www.moov-africa.bj/wp-content/uploads/2021/01/moov-africa-logo.png" class="h-6 opacity-30">
                                </label>
                            </div>
                        </div>

                        <!-- Sécurité -->
                        <div class="mt-6 p-4 bg-green-50 rounded-xl border border-green-100 flex items-center gap-3">
                            <i class="fas fa-lock text-green-600 text-lg"></i>
                            <p class="text-xs text-gray-600 font-medium">
                                <span class="font-bold text-gray-800">🔒 Paiement sécurisé</span> — Vos fonds sont protégés par le protocole FedaPay.
                            </p>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Résumé -->
            <div class="lg:col-span-1">
                <div class="summary-card zoom-in" style="animation-delay: 0.15s">
                    <h3 class="text-lg font-black uppercase text-amber-400 mb-6 border-b border-white/10 pb-4">📦 Récapitulatif</h3>

                    <div class="space-y-3 mb-6 max-h-60 overflow-y-auto custom-scrollbar">
                        @php $cart = session('cart', []); @endphp
                        @foreach($cart as $id => $item)
                        <div class="summary-item">
                            <img src="{{ asset('storage/'.$item['image']) }}" class="summary-image" onerror="this.src='https://via.placeholder.com/44'">
                            <div class="flex-1">
                                <p class="text-xs font-bold text-white truncate">{{ $item['name'] }}</p>
                                <p class="text-[10px] text-gray-400">x{{ $item['quantity'] }}</p>
                            </div>
                            <p class="text-xs font-bold text-amber-400">{{ number_format($item['price'] * $item['quantity']) }} FCFA</p>
                        </div>
                        @endforeach
                    </div>

                    @php $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']); @endphp

                    <div class="pt-4 border-t border-white/10 space-y-3">
                        <div class="flex justify-between text-sm text-gray-400">
                            <span>Sous-total</span>
                            <span>{{ number_format($total) }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-sm text-green-400">
                            <span>Livraison</span>
                            <span>OFFERTE</span>
                        </div>
                        <div class="flex justify-between text-xl font-black text-white pt-3 border-t border-white/10">
                            <span>Total</span>
                            <span class="text-amber-400">{{ number_format($total) }} FCFA</span>
                        </div>
                    </div>

                    <button type="submit" form="checkout-form" onclick="return validateForm()" 
                            class="w-full mt-6 bg-green-600 hover:bg-green-700 text-white py-4 rounded-xl font-bold transition">
                        <i class="fas fa-check-circle mr-2"></i> Confirmer et payer
                    </button>

                    <p class="text-[10px] text-gray-500 text-center mt-4">
                        En validant, vous acceptez les CGV
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Paiement sécurisé</p>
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

    function validateForm() {
        const phone = document.querySelector('input[name="phone"]').value;
        const address = document.querySelector('textarea[name="address"]').value;

        if (!phone || !address) {
            showToast('Veuillez remplir tous les champs obligatoires', 'error');
            return false;
        }

        // SweetAlert de confirmation
        Swal.fire({
            title: 'Confirmer le paiement',
            text: 'Voulez-vous procéder au paiement de votre commande ?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16920c',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Oui, payer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('checkout-form').submit();
            }
        });

        return false;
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