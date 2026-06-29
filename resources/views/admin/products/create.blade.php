<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Créer un produit - AgroBénin</title>
    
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
            justify-content: flex-start;
        }
        
        .main-content .container {
            width: 100%;
            max-width: 800px;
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
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-family: 'Jost', sans-serif;
            font-size: 0.95rem;
            text-align: center;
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
            text-align: center;
        }
        
        .form-group { margin-bottom: 20px; }
        
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        
        .card-title {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 900;
            color: #1e293b;
            margin-bottom: 8px;
        }
        
        .card-subtitle {
            text-align: center;
            color: #94a3b8;
            font-size: 0.9rem;
            margin-bottom: 24px;
        }
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; display: inline-block; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .card { padding: 20px; }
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
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Administration</p>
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
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link">
            <i class="fas fa-users"></i> Utilisateurs
        </a>
        <a href="{{ route('admin.products.index') }}" class="sidebar-link active">
            <i class="fas fa-box"></i> Produits
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link">
            <i class="fas fa-tags"></i> Catégories
        </a>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i> Commandes
        </a>
        <a href="{{ route('admin.payments.index') }}" class="sidebar-link">
            <i class="fas fa-credit-card"></i> Paiements
        </a>
        <a href="{{ route('admin.notifications.index') }}" class="sidebar-link">
            <i class="fas fa-bell"></i> Notifications
        </a>
        <a href="{{ route('admin.reports.index') }}" class="sidebar-link">
            <i class="fas fa-file-alt"></i> Rapports
        </a>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link">
            <i class="fas fa-cog"></i> Paramètres
        </a>
        <a href="{{ route('admin.logs.index') }}" class="sidebar-link">
            <i class="fas fa-history"></i> Logs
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

    <div class="container fade-in-up">

        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div class="text-center md:text-left">
                <h2 class="text-3xl font-black text-gray-800">➕ Nouveau produit</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Card Formulaire -->
        <div class="card zoom-in">
            <h3 class="card-title">Ajouter un produit</h3>
            <p class="card-subtitle">Remplissez tous les champs obligatoires (*)</p>

            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Nom -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag text-green-600 mr-1"></i> Nom <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" class="form-input @error('name') border-red-500 @enderror" 
                               placeholder="Tomates Bio" value="{{ old('name') }}" required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Prix -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-money-bill-wave text-green-600 mr-1"></i> Prix (FCFA) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="price" class="form-input @error('price') border-red-500 @enderror" 
                               placeholder="500" value="{{ old('price') }}" required step="0.01">
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stock -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-boxes text-green-600 mr-1"></i> Stock <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stock" class="form-input @error('stock') border-red-500 @enderror" 
                               placeholder="100" value="{{ old('stock') }}" required>
                        @error('stock')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unité -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-ruler text-green-600 mr-1"></i> Unité
                        </label>
                        <input type="text" name="unit" class="form-input" 
                               placeholder="kg, litre, pièce..." value="{{ old('unit') }}">
                    </div>

                    <!-- Catégorie -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-folder text-green-600 mr-1"></i> Catégorie <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" class="form-input @error('category_id') border-red-500 @enderror" required>
                            <option value="">Sélectionner</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Vendeur -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user text-green-600 mr-1"></i> Vendeur <span class="text-red-500">*</span>
                        </label>
                        <select name="user_id" class="form-input @error('user_id') border-red-500 @enderror" required>
                            <option value="">Sélectionner</option>
                            @foreach($agriculteurs as $agriculteur)
                                <option value="{{ $agriculteur->id }}" {{ old('user_id') == $agriculteur->id ? 'selected' : '' }}>
                                    {{ $agriculteur->name }} ({{ $agriculteur->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Statut -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-circle text-green-600 mr-1"></i> Statut <span class="text-red-500">*</span>
                        </label>
                        <select name="status" class="form-input @error('status') border-red-500 @enderror" required>
                            <option value="disponible" {{ old('status') == 'disponible' ? 'selected' : '' }}>🟢 Disponible</option>
                            <option value="epuisé" {{ old('status') == 'epuisé' ? 'selected' : '' }}>🔴 Épuisé</option>
                            <option value="en_attente" {{ old('status') == 'en_attente' ? 'selected' : '' }}>🟡 En attente</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- À la une -->
                    <div class="form-group flex items-center justify-center gap-3 pt-4">
                        <label class="form-label mb-0">
                            <i class="fas fa-star text-green-600 mr-1"></i> Mettre à la une
                        </label>
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} 
                               class="w-5 h-5 text-green-600 border-2 border-gray-300 rounded focus:ring-green-500">
                    </div>

                    <!-- Image -->
                    <div class="form-group md:col-span-2">
                        <label class="form-label">
                            <i class="fas fa-image text-green-600 mr-1"></i> Image du produit
                        </label>
                        <input type="file" name="image" class="form-input @error('image') border-red-500 @enderror" accept="image/*">
                        <p class="text-xs text-gray-400 mt-1 text-center">JPEG, PNG, JPG, GIF - Max 2MB</p>
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group md:col-span-2">
                        <label class="form-label">
                            <i class="fas fa-align-left text-green-600 mr-1"></i> Description
                        </label>
                        <textarea name="description" class="form-input" rows="4" 
                                  placeholder="Description détaillée du produit...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex flex-wrap gap-3 mt-6 pt-6 border-t border-gray-200 justify-center">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Créer le produit
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>

            </form>
        </div>
    </div>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    @if(session('success'))
        alert('✅ {{ session('success') }}');
    @endif
    @if(session('error'))
        alert('❌ {{ session('error') }}');
    @endif
</script>

</body>
</html>