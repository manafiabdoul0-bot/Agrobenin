<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Informations Système - AgroBénin</title>
    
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
            padding: 8px 18px;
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
            transform: translateY(-2px);
        }
        
        .info-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 24px;
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f8fafc;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #94a3b8;
            font-size: 0.85rem;
        }
        
        .info-value {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.9rem;
        }
        
        .info-value.green { color: #16920c; }
        .info-value.red { color: #ef4444; }
        .info-value.blue { color: #3b82f6; }
        .info-value.orange { color: #f59e0b; }
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .info-item { flex-direction: column; gap: 4px; }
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
        <a href="{{ route('admin.products.index') }}" class="sidebar-link">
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
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link active">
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

    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8 fade-in-up">
        <div class="text-center md:text-left">
            <h2 class="text-3xl font-black text-gray-800">🖥️ Informations Système</h2>
            <p class="text-gray-500 text-sm">
                <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                {{ now()->translatedFormat('l d F Y') }}
            </p>
        </div>
        <div class="flex items-center gap-3 mx-auto md:mx-0">
            <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <!-- Informations -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 fade-in-up" style="animation-delay: 0.1s">
        
        <!-- Application -->
        <div class="info-card zoom-in" style="animation-delay: 0.05s">
            <h3 class="text-lg font-black text-gray-800 mb-4">
                <i class="fas fa-cube text-green-600 mr-2"></i> Application
            </h3>
            <div class="info-item">
                <span class="info-label">Laravel Version</span>
                <span class="info-value blue">{{ $info['laravel_version'] ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Environnement</span>
                <span class="info-value">{{ $info['environment'] ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Mode Debug</span>
                <span class="info-value {{ ($info['debug_mode'] ?? 'Désactivé') == 'Activé' ? 'red' : 'green' }}">
                    {{ $info['debug_mode'] ?? 'N/A' }}
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Fuseau horaire</span>
                <span class="info-value">{{ $info['timezone'] ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- Serveur -->
        <div class="info-card zoom-in" style="animation-delay: 0.1s">
            <h3 class="text-lg font-black text-gray-800 mb-4">
                <i class="fas fa-server text-blue-600 mr-2"></i> Serveur
            </h3>
            <div class="info-item">
                <span class="info-label">PHP Version</span>
                <span class="info-value blue">{{ $info['php_version'] ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Serveur Web</span>
                <span class="info-value">{{ $info['server_software'] ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Mémoire (memory_limit)</span>
                <span class="info-value">{{ $info['memory_limit'] ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Temps max (max_execution_time)</span>
                <span class="info-value">{{ $info['max_execution_time'] ?? 'N/A' }}s</span>
            </div>
        </div>

        <!-- Base de données -->
        <div class="info-card zoom-in" style="animation-delay: 0.15s">
            <h3 class="text-lg font-black text-gray-800 mb-4">
                <i class="fas fa-database text-purple-600 mr-2"></i> Base de données
            </h3>
            <div class="info-item">
                <span class="info-label">Connexion</span>
                <span class="info-value">{{ $info['db_connection'] ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Hôte</span>
                <span class="info-value">{{ $info['db_host'] ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Base de données</span>
                <span class="info-value blue">{{ $info['db_name'] ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- Fichiers -->
        <div class="info-card zoom-in" style="animation-delay: 0.2s">
            <h3 class="text-lg font-black text-gray-800 mb-4">
                <i class="fas fa-file text-orange-600 mr-2"></i> Fichiers
            </h3>
            <div class="info-item">
                <span class="info-label">Upload max</span>
                <span class="info-value">{{ $info['upload_max_filesize'] ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">POST max</span>
                <span class="info-value">{{ $info['post_max_size'] ?? 'N/A' }}</span>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Informations Système v1.0</p>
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