<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mes favoris - AgroBénin</title>
    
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
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover::before {
            opacity: 1;
        }
        
        .stat-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 900;
            line-height: 1.2;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
            margin: 0 auto 8px;
        }
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .bg-pink { background: linear-gradient(135deg, #ec4899, #db2777); }
        .bg-red { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .bg-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .bg-orange { background: linear-gradient(135deg, #f97316, #ea580c); }
        .bg-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        
        .favorite-card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        
        .favorite-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: #ef4444;
        }
        
        .favorite-card-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid #f1f5f9;
            transition: transform 0.5s ease;
        }
        
        .favorite-card:hover .favorite-card-image {
            transform: scale(1.05);
        }
        
        .favorite-card-body {
            padding: 20px;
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
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        .badge-pink { background: #fce7f3; color: #db2777; }
        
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
            font-size: 0.85rem;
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
        
        .btn-outline {
            background: transparent;
            color: #ef4444;
            border: 2px solid #ef4444;
        }
        
        .btn-outline:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-cart {
            background: #0f172a;
            color: white;
            padding: 10px 16px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.75rem;
            width: 100%;
        }
        
        .btn-cart:hover {
            background: #16920c;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(22, 146, 12, 0.3);
        }
        
        .heart-btn {
            background: white;
            color: #ef4444;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .heart-btn:hover {
            background: #ef4444;
            color: white;
            transform: scale(1.1);
            border-color: #ef4444;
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
            .stat-number { font-size: 1.4rem; }
            .menu-toggle { display: block; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 45;
            }
            .sidebar-overlay.active { display: block; }
            .favorite-card-image { height: 180px; }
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
        
        .empty-favorites {
            background: white;
            border-radius: 24px;
            border: 2px dashed #e5e7eb;
            padding: 60px 20px;
            text-align: center;
        }
        
        .empty-favorites i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 16px;
        }
        
        /* Modal styles */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 100;
            align-items: center;
            justify-content: center;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal-box {
            background: white;
            border-radius: 24px;
            padding: 32px;
            max-width: 420px;
            width: 90%;
            text-align: center;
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
        <a href="{{ route('acheteur.cart.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i> Mon panier
            <span class="ml-auto bg-amber-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $cartCount ?? 0 }}</span>
        </a>
        <a href="{{ route('acheteur.favorites.index') }}" class="sidebar-link active">
            <i class="fas fa-heart"></i> Mes favoris
            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $favorites->count() ?? 0 }}</span>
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
                <h2 class="text-3xl font-black text-gray-800">❤️ Mes favoris</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-heart text-red-500 mr-2"></i>
                    {{ $favorites->count() ?? 0 }} produit(s) dans votre liste de souhaits
                </p>
            </div>
            <div class="flex items-center gap-3">
                @if($favorites->isNotEmpty())
                    <button onclick="addAllToCart()" class="btn btn-primary">
                        <i class="fas fa-cart-plus"></i> Ajouter tout au panier
                    </button>
                    <button onclick="clearAllFavorites()" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Tout supprimer
                    </button>
                @endif
                <a href="{{ route('home') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Continuer mes achats
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="stat-card zoom-in" style="animation-delay: 0.05s">
                <div class="stat-icon bg-red"><i class="fas fa-heart"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total favoris</p>
                <p class="stat-number text-red-600">{{ $favorites->count() ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.1s">
                <div class="stat-icon bg-primary"><i class="fas fa-users"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Producteurs</p>
                <p class="stat-number text-green-600">{{ $favorites->unique('product.user_id')->count() ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.15s">
                <div class="stat-icon bg-amber"><i class="fas fa-wallet"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Valeur estimée</p>
                <p class="stat-number text-amber-600">{{ number_format($favorites->sum('product.price') ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.2s">
                <div class="stat-icon bg-purple"><i class="fas fa-satellite-dish"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Disponibilité</p>
                <p class="stat-number text-purple-600">En direct</p>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-8 fade-in-up" style="animation-delay: 0.25s">
            <div class="flex flex-wrap items-center justify-center gap-3">
                <button class="btn btn-primary text-sm" onclick="filterFavorites('all')">
                    <i class="fas fa-list"></i> Tous
                </button>
                <button class="btn btn-secondary text-sm" onclick="filterFavorites('available')">
                    <i class="fas fa-check-circle text-green-600"></i> Disponibles
                </button>
                <button class="btn btn-secondary text-sm" onclick="filterFavorites('unavailable')">
                    <i class="fas fa-times-circle text-red-600"></i> Rupture
                </button>
            </div>
        </div>

        <!-- Favorites Grid -->
        @if($favorites->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($favorites as $fav)
                <div class="favorite-card zoom-in" style="animation-delay: {{ $loop->iteration * 0.05 }}s" 
                     data-available="{{ $fav->product->stock > 0 ? 'available' : 'unavailable' }}">
                    <!-- Image -->
                    <div class="relative overflow-hidden">
                        <img src="{{ $fav->product->image ? asset('storage/'.$fav->product->image) : 'https://via.placeholder.com/300x220?text=Agro' }}" 
                             class="favorite-card-image" alt="{{ $fav->product->name }}" 
                             onerror="this.src='https://via.placeholder.com/300x220?text=Agro'">
                        
                        <!-- Badge Catégorie -->
                        <span class="absolute top-3 left-3 badge badge-{{ $fav->product->category->color ?? 'gray' }}">
                            {{ $fav->product->category->name ?? 'Terroir' }}
                        </span>
                        
                        <!-- Badge Stock -->
                        @if($fav->product->stock > 0)
                            <span class="absolute top-3 right-3 badge badge-success">
                                <i class="fas fa-check-circle mr-1"></i> En stock
                            </span>
                        @else
                            <span class="absolute top-3 right-3 badge badge-danger">
                                <i class="fas fa-times-circle mr-1"></i> Rupture
                            </span>
                        @endif
                        
                        <!-- Bouton Supprimer -->
                        <button onclick="removeFavorite({{ $fav->product->id }}, '{{ $fav->product->name }}')" 
                                class="absolute bottom-3 right-3 heart-btn">
                            <i class="fas fa-heart text-lg"></i>
                        </button>
                        
                        <!-- Localisation -->
                        <div class="absolute bottom-3 left-3 bg-black/70 backdrop-blur-sm px-3 py-1.5 rounded-full border border-white/10">
                            <p class="text-white text-[8px] font-bold uppercase tracking-widest flex items-center gap-1">
                                <i class="fas fa-map-pin text-green-400"></i> {{ $fav->product->city ?? 'Bénin' }}
                            </p>
                        </div>
                    </div>
                    
                    <!-- Body -->
                    <div class="favorite-card-body">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm truncate max-w-[140px]">{{ $fav->product->name }}</h4>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-0.5">
                                    <i class="fas fa-user text-green-600 mr-1"></i> 
                                    {{ $fav->product->seller->name ?? 'Agriculteur' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-black text-green-600">{{ number_format($fav->product->price, 0, ',', ' ') }}</p>
                                <p class="text-[8px] font-black text-gray-400 uppercase tracking-wider">FCFA</p>
                            </div>
                        </div>
                        
                        <div class="flex flex-col gap-2 mt-3">
                            <a href="{{ route('products.show', $fav->product->slug) }}" 
                               class="btn btn-secondary text-sm w-full">
                                <i class="fas fa-eye"></i> Voir le produit
                            </a>
                            @if($fav->product->stock > 0)
                                <button onclick="addToCart({{ $fav->product->id }})" class="btn-cart">
                                    <i class="fas fa-cart-plus"></i> Ajouter au panier
                                </button>
                            @else
                                <button class="btn-cart" style="background: #e5e7eb; color: #94a3b8; cursor: not-allowed;" disabled>
                                    <i class="fas fa-times"></i> Indisponible
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if(isset($favorites) && $favorites->hasPages())
                <div class="mt-8">
                    {{ $favorites->links() }}
                </div>
            @endif
        @else
            <!-- Empty state -->
            <div class="empty-favorites fade-in-up">
                <i class="fas fa-heart-circle-xmark"></i>
                <h3 class="text-2xl font-black text-gray-600">Votre liste est vide</h3>
                <p class="text-gray-400 mt-2">Vous n'avez pas encore de produits favoris.</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-6 inline-flex">
                    <i class="fas fa-shopping-basket"></i> Explorer le marché
                </a>
            </div>
        @endif

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Mes favoris v1.0</p>
    </div>

</main>

<!-- ===== CONFIRMATION MODAL ===== -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
        </div>
        <h3 class="text-2xl font-black text-gray-800">Confirmer la suppression</h3>
        <p class="text-gray-500 mt-2" id="deleteMessage">Voulez-vous supprimer ce produit de vos favoris ?</p>
        <div class="flex gap-3 mt-6 justify-center">
            <button onclick="closeDeleteModal()" class="btn btn-secondary">
                <i class="fas fa-times"></i> Annuler
            </button>
            <button onclick="confirmDelete()" class="btn btn-danger" id="confirmDeleteBtn">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        </div>
    </div>
</div>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

<script>
    let deleteProductId = null;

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

    // Supprimer un favori
    function removeFavorite(productId, productName) {
        deleteProductId = productId;
        document.getElementById('deleteMessage').textContent = 
            `Voulez-vous supprimer "${productName}" de vos favoris ?`;
        document.getElementById('deleteModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        document.body.style.overflow = '';
        deleteProductId = null;
    }

    function confirmDelete() {
        if (!deleteProductId) return;
        
        fetch(`/acheteur/favoris/toggle/${deleteProductId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            closeDeleteModal();
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => window.location.reload(), 500);
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            closeDeleteModal();
            showToast('Erreur lors de la suppression', 'error');
        });
    }

    // Ajouter au panier
    function addToCart(productId) {
        fetch(`/acheteur/panier/ajouter/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ quantity: 1 })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                // Mettre à jour le compteur du panier
                document.querySelector('.sidebar-link.active .ml-auto')?.textContent = data.cartCount;
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            showToast('Erreur lors de l\'ajout au panier', 'error');
        });
    }

    // Ajouter tout au panier
    function addAllToCart() {
        Swal.fire({
            title: 'Ajouter tout au panier ?',
            text: 'Tous vos produits favoris seront ajoutés à votre panier.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16920c',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Oui, ajouter tout',
            cancelButtonText: 'Annuler',
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('/acheteur/favoris/add-all-to-cart', {
                    method: 'POST',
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
                    showToast('Erreur lors de l\'ajout', 'error');
                });
            }
        });
    }

    // Supprimer tout
    function clearAllFavorites() {
        Swal.fire({
            title: 'Supprimer tous les favoris ?',
            text: 'Cette action est irréversible.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#475569',
            confirmButtonText: 'Oui, tout supprimer',
            cancelButtonText: 'Annuler',
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('/acheteur/favoris/remove-all', {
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
                    showToast('Erreur lors de la suppression', 'error');
                });
            }
        });
    }

    // Filtrer les favoris
    function filterFavorites(type) {
        const cards = document.querySelectorAll('.favorite-card');
        cards.forEach(card => {
            if (type === 'all') {
                card.style.display = '';
            } else if (type === 'available' && card.dataset.available === 'available') {
                card.style.display = '';
            } else if (type === 'unavailable' && card.dataset.available === 'unavailable') {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
        
        // Mettre à jour les boutons
        document.querySelectorAll('.btn-primary, .btn-secondary').forEach(btn => {
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-secondary');
        });
        const btns = document.querySelectorAll('.btn');
        btns.forEach(btn => {
            if (btn.textContent.includes('Tous') && type === 'all') {
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-primary');
            } else if (btn.textContent.includes('Disponibles') && type === 'available') {
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-primary');
            } else if (btn.textContent.includes('Rupture') && type === 'unavailable') {
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-primary');
            }
        });
    }

    // Fermer le modal en cliquant en dehors
    document.getElementById('deleteModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif
</script>

</body>
</html>