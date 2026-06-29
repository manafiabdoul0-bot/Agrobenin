<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mon panier - AgroBénin</title>
    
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
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
        }
        
        .cart-item {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 16px 20px;
            transition: all 0.3s ease;
            margin-bottom: 12px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
        }
        
        .cart-item:hover {
            border-color: #16920c;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .cart-item-image {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #e5e7eb;
            flex-shrink: 0;
        }
        
        .quantity-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background: white;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .quantity-btn:hover {
            background: #16920c;
            color: white;
            border-color: #16920c;
        }
        
        .quantity-input {
            width: 50px;
            text-align: center;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            background: transparent;
        }
        
        .quantity-input:focus {
            outline: none;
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
            .cart-item { flex-direction: column; align-items: center; text-align: center; }
            .cart-item-image { width: 120px; height: 120px; }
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
        
        .summary-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 24px;
            position: sticky;
            top: 20px;
        }
        
        .summary-card .divider {
            border-top: 1px solid #e5e7eb;
            margin: 12px 0;
        }
        
        .empty-cart {
            background: white;
            border-radius: 24px;
            border: 2px dashed #e5e7eb;
            padding: 60px 20px;
            text-align: center;
        }
        
        .empty-cart i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 16px;
        }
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
            <span class="ml-auto bg-amber-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $cartItems->count() ?? 0 }}</span>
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
                <h2 class="text-3xl font-black text-gray-800">🛒 Mon panier</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-box text-green-600 mr-2"></i>
                    {{ $cartItems->count() ?? 0 }} article(s) dans votre panier
                </p>
            </div>
            <div class="flex items-center gap-3">
                @if($cartItems->isNotEmpty())
                    <button onclick="clearCart()" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Vider le panier
                    </button>
                @endif
                <a href="{{ route('home') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Continuer mes achats
                </a>
            </div>
        </div>

        @if($cartItems->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Liste des produits -->
                <div class="lg:col-span-2">
                    @foreach($cartItems as $item)
                    <div class="cart-item zoom-in" style="animation-delay: {{ $loop->iteration * 0.05 }}s" id="cart-item-{{ $item->id }}">
                        <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : 'https://via.placeholder.com/80' }}" 
                             class="cart-item-image" alt="{{ $item->product->name }}" onerror="this.src='https://via.placeholder.com/80'">
                        
                        <div class="flex-1 min-w-[150px]">
                            <h4 class="font-bold text-gray-800">{{ $item->product->name }}</h4>
                            <p class="text-sm text-gray-500">{{ $item->product->category->name ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                <i class="fas fa-user text-green-600 mr-1"></i> {{ $item->product->seller->name ?? 'Agriculteur' }}
                            </p>
                            <p class="text-xs text-gray-400">
                                <i class="fas fa-map-marker-alt text-red-500 mr-1"></i> {{ $item->product->city ?? 'Bénin' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <!-- Quantité -->
                            <div class="flex items-center gap-2">
                                <button onclick="updateQuantity({{ $item->id }}, -1)" class="quantity-btn">
                                    <i class="fas fa-minus text-sm"></i>
                                </button>
                                <input type="text" class="quantity-input" value="{{ $item->quantity }}" id="qty-{{ $item->id }}" readonly>
                                <button onclick="updateQuantity({{ $item->id }}, 1)" class="quantity-btn">
                                    <i class="fas fa-plus text-sm"></i>
                                </button>
                            </div>

                            <!-- Prix -->
                            <div class="text-right min-w-[100px]">
                                <p class="text-lg font-black text-green-600">{{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} FCFA</p>
                                <p class="text-xs text-gray-400">{{ number_format($item->product->price, 0, ',', ' ') }} FCFA / unité</p>
                            </div>

                            <!-- Supprimer -->
                            <button onclick="removeItem({{ $item->id }})" class="text-red-400 hover:text-red-600 transition hover:scale-110" title="Supprimer">
                                <i class="fas fa-times-circle text-xl"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Résumé -->
                <div>
                    <div class="summary-card zoom-in" style="animation-delay: 0.2s">
                        <h3 class="text-xl font-black text-gray-800 mb-4">📋 Résumé</h3>
                        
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
                            
                            <div class="divider"></div>
                            
                            <div class="flex justify-between text-lg">
                                <span class="font-black text-gray-800">Total</span>
                                <span class="font-black text-green-600 text-2xl">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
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

                        <div class="mt-6 space-y-3">
                            <a href="{{ route('acheteur.cart.checkout') }}" class="btn btn-primary w-full text-center">
                                <i class="fas fa-credit-card"></i> Passer à la caisse
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-secondary w-full text-center">
                                <i class="fas fa-arrow-left"></i> Continuer mes achats
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Panier vide -->
            <div class="empty-cart fade-in-up">
                <i class="fas fa-shopping-cart"></i>
                <h3 class="text-2xl font-black text-gray-600">Votre panier est vide</h3>
                <p class="text-gray-400 mt-2">Découvrez les produits du terroir béninois</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-6 inline-flex">
                    <i class="fas fa-shopping-basket"></i> Explorer le marché
                </a>
            </div>
        @endif

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Mon panier v1.0</p>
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

    // Mettre à jour la quantité - ✅ URL CORRIGÉE
    function updateQuantity(cartId, delta) {
        const input = document.getElementById('qty-' + cartId);
        let newQty = parseInt(input.value) + delta;
        if (newQty < 1) newQty = 1;
        
        fetch('/acheteur/panier/update/' + cartId, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ quantity: newQty })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => window.location.reload(), 500);
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            showToast('Erreur lors de la mise à jour', 'error');
        });
    }

    // Supprimer un article - ✅ URL CORRIGÉE
    function removeItem(cartId) {
        if (!confirm('Retirer cet article du panier ?')) return;
        
        fetch('/acheteur/panier/retirer/' + cartId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                document.getElementById('cart-item-' + cartId).remove();
                setTimeout(() => window.location.reload(), 500);
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            showToast('Erreur lors de la suppression', 'error');
        });
    }

    // Vider le panier - ✅ URL CORRIGÉE
    function clearCart() {
        if (!confirm('Vider tout le panier ? Cette action est irréversible.')) return;
        
        fetch('/acheteur/panier/clear', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => window.location.reload(), 500);
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            showToast('Erreur lors du vidage du panier', 'error');
        });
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