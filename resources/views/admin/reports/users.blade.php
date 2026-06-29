<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rapport des Utilisateurs - AgroBénin</title>
    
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
            padding: 16px 20px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            text-align: center;
        }
        
        .stat-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 900;
            line-height: 1.2;
        }
        
        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
            margin: 0 auto 8px;
        }
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .bg-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .bg-info { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .bg-pink { background: linear-gradient(135deg, #ec4899, #db2777); }
        .bg-teal { background: linear-gradient(135deg, #14b8a6, #0d9488); }
        .bg-orange { background: linear-gradient(135deg, #f97316, #ea580c); }
        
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
        .badge-teal { background: #ccfbf1; color: #0f766e; }
        
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
        }
        
        .table-container table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table-container th {
            padding: 12px 16px;
            text-align: center;
            font-size: 0.65rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            border-bottom: 2px solid #f1f5f9;
            background: #f8fafc;
        }
        
        .table-container td {
            padding: 10px 16px;
            font-size: 0.85rem;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
            text-align: center;
        }
        
        .table-container tbody tr {
            transition: all 0.2s ease;
        }
        
        .table-container tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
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
        
        .search-bar {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 8px 16px;
            font-family: 'Jost', sans-serif;
            text-align: center;
        }
        
        .search-bar:focus {
            border-color: #16920c;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
            outline: none;
        }
        
        .filter-dropdown {
            padding: 8px 16px;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            font-family: 'Jost', sans-serif;
            font-weight: 600;
            transition: all 0.3s ease;
            background: white;
            text-align: center;
        }
        
        .filter-dropdown:focus {
            border-color: #16920c;
            outline: none;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
        }
        
        .pagination {
            display: flex;
            gap: 6px;
            align-items: center;
            justify-content: center;
        }
        
        .pagination a, .pagination span {
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.2s ease;
            color: #475569;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .pagination a:hover {
            background: #16920c;
            color: white;
            transform: scale(1.1);
        }
        
        .pagination .active {
            background: #16920c;
            color: white;
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .stat-number { font-size: 1.2rem; }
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
        <a href="{{ route('admin.reports.index') }}" class="sidebar-link active">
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

    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8 fade-in-up">
        <div class="text-center md:text-left">
            <h2 class="text-3xl font-black text-gray-800">👥 Rapport des Utilisateurs</h2>
            <p class="text-gray-500 text-sm">
                <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                {{ now()->translatedFormat('l d F Y') }}
            </p>
        </div>
        <div class="flex items-center gap-3 mx-auto md:mx-0">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 mb-8">
        <div class="stat-card zoom-in" style="animation-delay: 0.05s">
            <div class="stat-icon bg-primary"><i class="fas fa-users"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total</p>
            <p class="stat-number text-green-600">{{ $stats['total'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.1s">
            <div class="stat-icon bg-purple"><i class="fas fa-user-shield"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Administrateurs</p>
            <p class="stat-number text-purple-600">{{ $stats['admins'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.15s">
            <div class="stat-icon bg-teal"><i class="fas fa-tractor"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Agriculteurs</p>
            <p class="stat-number text-teal-600">{{ $stats['agriculteurs'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.2s">
            <div class="stat-icon bg-info"><i class="fas fa-shopping-bag"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Acheteurs</p>
            <p class="stat-number text-blue-600">{{ $stats['acheteurs'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.25s">
            <div class="stat-icon bg-success"><i class="fas fa-circle"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Actifs</p>
            <p class="stat-number text-green-600">{{ $stats['active'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.3s">
            <div class="stat-icon bg-danger"><i class="fas fa-circle"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Inactifs</p>
            <p class="stat-number text-red-600">{{ $stats['inactive'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.35s">
            <div class="stat-icon bg-orange"><i class="fas fa-user-plus"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Nouveaux aujourd'hui</p>
            <p class="stat-number text-orange-600">{{ $stats['new_today'] ?? 0 }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-8 fade-in-up" style="animation-delay: 0.4s">
        <form method="GET" action="{{ route('admin.reports.users') }}" class="flex flex-wrap items-center justify-center gap-3">
            <div class="flex-1 min-w-[200px] max-w-md">
                <input type="text" name="search" class="search-bar w-full" 
                       placeholder="🔍 Rechercher un utilisateur..." 
                       value="{{ request('search') }}">
            </div>
            <select name="role" class="filter-dropdown">
                <option value="">Tous les rôles</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                <option value="agriculteur" {{ request('role') == 'agriculteur' ? 'selected' : '' }}>Agriculteur</option>
                <option value="acheteur" {{ request('role') == 'acheteur' ? 'selected' : '' }}>Acheteur</option>
            </select>
            <select name="status" class="filter-dropdown">
                <option value="">Tous les statuts</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspendu</option>
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            <a href="{{ route('admin.reports.users') }}" class="btn btn-secondary">
                <i class="fas fa-undo"></i> Réinitialiser
            </a>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 fade-in-up" style="animation-delay: 0.45s">
        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <h3 class="text-lg font-black text-gray-800 flex items-center gap-2 mx-auto md:mx-0">
                <i class="fas fa-list text-green-600"></i>
                Liste des utilisateurs
                <span class="text-sm font-normal text-gray-400 ml-2">
                    ({{ $users->total() }} résultats)
                </span>
            </h3>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Commandes</th>
                        <th>Produits</th>
                        <th>Inscrit le</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="zoom-in" style="animation-delay: {{ $loop->iteration * 0.03 }}s">
                        <td class="font-bold text-gray-500">{{ $user->id }}</td>
                        <td>
                            <div class="flex items-center justify-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=16920c&color=fff&size=32" 
                                     class="w-8 h-8 rounded-full border-2 border-white shadow-sm" alt="">
                                <span class="font-medium text-gray-800">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="text-gray-600">{{ $user->email }}</td>
                        <td>
                            <span class="badge 
                                @if($user->role == 'admin') badge-purple
                                @elseif($user->role == 'agriculteur') badge-teal
                                @elseif($user->role == 'acheteur') badge-info
                                @else badge-gray @endif">
                                @if($user->role == 'admin') Administrateur
                                @elseif($user->role == 'agriculteur') Agriculteur
                                @elseif($user->role == 'acheteur') Acheteur
                                @else {{ $user->role }}
                                @endif
                            </span>
                        </td>
                        <td>
                            <span class="badge 
                                @if($user->status == 'active') badge-success
                                @elseif($user->status == 'inactive') badge-warning
                                @elseif($user->status == 'suspended') badge-danger
                                @else badge-gray @endif">
                                @if($user->status == 'active') Actif
                                @elseif($user->status == 'inactive') Inactif
                                @elseif($user->status == 'suspended') Suspendu
                                @else {{ $user->status }}
                                @endif
                            </span>
                        </td>
                        <td class="font-bold text-blue-600">{{ $user->orders_count ?? 0 }}</td>
                        <td class="font-bold text-green-600">{{ $user->products_count ?? 0 }}</td>
                        <td class="text-sm text-gray-500">{{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12">
                            <i class="fas fa-users-slash text-5xl text-gray-300 block mb-4"></i>
                            <p class="text-gray-400 font-bold text-lg">Aucun utilisateur trouvé</p>
                            <p class="text-gray-300 text-sm">Aucun utilisateur ne correspond à vos critères</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex flex-wrap justify-between items-center gap-4 mt-6 pt-4 border-t border-gray-200">
            <span class="text-sm text-gray-500 mx-auto md:mx-0">
                Affichage de {{ $users->firstItem() ?? 0 }} à {{ $users->lastItem() ?? 0 }} sur {{ $users->total() }} utilisateurs
            </span>
            <div class="pagination mx-auto md:mx-0">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Rapport des Utilisateurs v1.0</p>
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