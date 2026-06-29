<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Supprimer le compte - AgroBénin</title>
    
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
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }
        
        .btn-secondary {
            background: #e5e7eb;
            color: #475569;
        }
        
        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }
        
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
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
        
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 100;
            align-items: center;
            justify-content: center;
        }
        
        .modal-overlay.active {
            display: flex;
            animation: zoomIn 0.3s ease;
        }
        
        .modal {
            background: white;
            border-radius: 20px;
            padding: 32px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
        }
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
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
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Agriculteur</p>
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
        <a href="{{ route('agriculteur.dashboard') }}" class="sidebar-link">
            <i class="fas fa-chart-pie"></i> Tableau de bord
        </a>
        <a href="{{ route('agriculteur.products.index') }}" class="sidebar-link">
            <i class="fas fa-box"></i> Mes produits
        </a>
        <a href="{{ route('agriculteur.products.create') }}" class="sidebar-link">
            <i class="fas fa-plus-circle"></i> Ajouter un produit
        </a>
        <a href="{{ route('agriculteur.orders.sales') }}" class="sidebar-link">
            <i class="fas fa-shopping-bag"></i> Mes ventes
        </a>
        <a href="{{ route('agriculteur.logistics.index') }}" class="sidebar-link">
            <i class="fas fa-truck"></i> Suivi logistique
        </a>
        <a href="{{ route('agriculteur.profile.edit') }}" class="sidebar-link active">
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
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div>
                <h2 class="text-3xl font-black text-gray-800">⚠️ Supprimer mon compte</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
            </div>
            <a href="{{ route('agriculteur.profile.edit') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Avertissement -->
        <div class="card zoom-in">
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center text-red-600">
                    <i class="fas fa-exclamation-triangle text-3xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-800">Action irréversible</h3>
                    <p class="text-gray-500 text-sm">Cette action ne peut pas être annulée</p>
                </div>
                <div class="ml-auto">
                    <span class="badge badge-danger">⚠️ DANGER</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-bold text-gray-700 mb-3">📋 Ce qui sera supprimé :</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-sm text-gray-600">
                            <i class="fas fa-times-circle text-red-500"></i>
                            Parcelles géo-localisées
                        </li>
                        <li class="flex items-center gap-3 text-sm text-gray-600">
                            <i class="fas fa-times-circle text-red-500"></i>
                            Historique des transactions
                        </li>
                        <li class="flex items-center gap-3 text-sm text-gray-600">
                            <i class="fas fa-times-circle text-red-500"></i>
                            Statistiques de récoltes
                        </li>
                        <li class="flex items-center gap-3 text-sm text-gray-600">
                            <i class="fas fa-times-circle text-red-500"></i>
                            Wallet AgriCash
                        </li>
                        <li class="flex items-center gap-3 text-sm text-gray-600">
                            <i class="fas fa-times-circle text-red-500"></i>
                            Accès API révoqués
                        </li>
                    </ul>
                </div>
                <div class="flex flex-col items-center justify-center bg-red-50 rounded-2xl p-6 border-2 border-red-200 border-dashed">
                    <i class="fas fa-user-slash text-6xl text-red-400 mb-4"></i>
                    <p class="text-center text-sm text-gray-600 font-medium">
                        Toutes vos données seront <br><strong class="text-red-600">définitivement effacées</strong> <br>de nos serveurs sécurisés.
                    </p>
                </div>
            </div>

            <!-- Bouton de suppression -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <button onclick="openDeleteModal()" class="btn btn-danger px-12 py-4 text-lg">
                    <i class="fas fa-trash-alt"></i> Supprimer définitivement mon compte
                </button>
                <p class="text-xs text-gray-400 mt-3">Validation par mot de passe requise</p>
            </div>
        </div>
    </div>

</main>

<!-- ===== MODAL DE CONFIRMATION ===== -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
        </div>
        <h3 class="text-2xl font-black text-gray-800">Confirmer la suppression</h3>
        <p class="text-gray-500 mt-2">Êtes-vous sûr de vouloir supprimer définitivement votre compte ?</p>
        <p class="text-sm text-red-500 mt-1 font-bold">⚠️ Cette action est irréversible</p>

        <form method="POST" action="{{ route('agriculteur.profile.destroy') }}" class="mt-6">
            @csrf
            @method('DELETE')

            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2 text-center">
                    <i class="fas fa-lock text-green-600 mr-1"></i> Mot de passe
                </label>
                <input type="password" name="password" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-red-500 focus:ring-4 focus:ring-red-500/10 outline-none transition text-center" placeholder="Entrez votre mot de passe" required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteModal()" class="btn btn-secondary flex-1">
                    <i class="fas fa-times"></i> Annuler
                </button>
                <button type="submit" class="btn btn-danger flex-1">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    function openDeleteModal() {
        document.getElementById('deleteModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast toast-${type} show`;
        setTimeout(() => toast.classList.remove('show'), 3000);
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