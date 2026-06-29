<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion des Utilisateurs - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Jost', sans-serif; background: #f0f2f5; }
        
        /* Sidebar */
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
        }
        
        /* Cards */
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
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
            background: linear-gradient(135deg, #16920c, #0d6b06);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover::before {
            opacity: 1;
        }
        
        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 900;
            background: linear-gradient(135deg, #16920c, #0d6b06);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
            flex-shrink: 0;
        }
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        .bg-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .bg-info { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .bg-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .bg-pink { background: linear-gradient(135deg, #ec4899, #db2777); }
        .bg-teal { background: linear-gradient(135deg, #14b8a6, #0d9488); }
        
        /* Badges */
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
            animation: fadeIn 0.3s ease;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        
        /* Table */
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
        }
        
        .table-container table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table-container th {
            padding: 14px 20px;
            text-align: left;
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            border-bottom: 2px solid #f1f5f9;
            background: #f8fafc;
        }
        
        .table-container td {
            padding: 12px 20px;
            font-size: 0.9rem;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }
        
        .table-container tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
        }
        
        .table-container tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .slide-in {
            animation: slideIn 0.4s ease-out forwards;
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        /* Search Bar */
        .search-bar {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 10px 16px;
            width: 250px;
            font-family: 'Jost', sans-serif;
        }
        
        .search-bar:focus {
            border-color: #16920c;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
            outline: none;
            width: 300px;
        }
        
        /* Buttons */
        .btn {
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #16920c, #0d6b06);
            color: white;
            box-shadow: 0 4px 15px rgba(22, 146, 12, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(22, 146, 12, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }
        
        .btn-info {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }
        
        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        }
        
        .btn-outline {
            background: transparent;
            color: #16920c;
            border: 2px solid #16920c;
        }
        
        .btn-outline:hover {
            background: #16920c;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Mobile */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .stat-number { font-size: 1.4rem; }
            .search-bar { width: 100%; }
            .search-bar:focus { width: 100%; }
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
        
        /* Pagination */
        .pagination {
            display: flex;
            gap: 6px;
            align-items: center;
            justify-content: flex-end;
        }
        
        .pagination a, .pagination span {
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
            color: #475569;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .pagination a:hover {
            background: #16920c;
            color: white;
        }
        
        .pagination .active {
            background: #16920c;
            color: white;
        }
        
        /* Toast Notification */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            z-index: 1000;
            animation: slideIn 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        
        .toast.show {
            transform: translateX(0);
        }
        
        .toast-success { background: #16920c; }
        .toast-error { background: #ef4444; }
        .toast-info { background: #3b82f6; }
        
        /* Modal */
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
            animation: fadeInUp 0.3s ease;
        }
        
        .modal {
            background: white;
            border-radius: 20px;
            padding: 32px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
        }
        
        /* Filter Dropdown */
        .filter-dropdown {
            padding: 8px 16px;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            font-family: 'Jost', sans-serif;
            font-weight: 600;
            transition: all 0.3s ease;
            background: white;
        }
        
        .filter-dropdown:focus {
            border-color: #16920c;
            outline: none;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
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
        <a href="{{ route('admin.users.index') }}" class="sidebar-link active">
            <i class="fas fa-users"></i> Utilisateurs
            <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $stats['total'] ?? 0 }}</span>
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
        <div>
            <h2 class="text-3xl font-black text-gray-800">Gestion des Utilisateurs</h2>
            <p class="text-gray-500 text-sm">
                <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                {{ now()->translatedFormat('l d F Y') }}
            </p>
            <p class="text-gray-400 text-sm mt-1">
                <i class="fas fa-users text-green-600 mr-2"></i>
                {{ $stats['total'] ?? 0 }} utilisateurs au total
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvel utilisateur
            </a>
            <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-200">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=16920c&color=fff&size=28" 
                     class="w-7 h-7 rounded-full" alt="">
                <span class="text-sm font-bold text-gray-700 hidden sm:inline">{{ Auth::user()->name }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="stat-card fade-in-up" style="animation-delay: 0.05s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total</p>
                    <p class="stat-number">{{ $stats['total'] ?? 0 }}</p>
                </div>
                <div class="stat-icon bg-primary"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="stat-card fade-in-up" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Admins</p>
                    <p class="stat-number text-purple-600">{{ $stats['admins'] ?? 0 }}</p>
                </div>
                <div class="stat-icon bg-purple"><i class="fas fa-user-shield"></i></div>
            </div>
        </div>
        <div class="stat-card fade-in-up" style="animation-delay: 0.15s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Agriculteurs</p>
                    <p class="stat-number text-teal-600">{{ $stats['agriculteurs'] ?? 0 }}</p>
                </div>
                <div class="stat-icon bg-teal"><i class="fas fa-tractor"></i></div>
            </div>
        </div>
        <div class="stat-card fade-in-up" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Acheteurs</p>
                    <p class="stat-number text-blue-600">{{ $stats['acheteurs'] ?? 0 }}</p>
                </div>
                <div class="stat-icon bg-info"><i class="fas fa-shopping-bag"></i></div>
            </div>
        </div>
        <div class="stat-card fade-in-up" style="animation-delay: 0.25s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Nouveaux aujourd'hui</p>
                    <p class="stat-number text-pink-600">{{ $stats['new_today'] ?? 0 }}</p>
                </div>
                <div class="stat-icon bg-pink"><i class="fas fa-user-plus"></i></div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-8 fade-in-up" style="animation-delay: 0.3s">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" 
                       id="searchInput" 
                       placeholder="🔍 Rechercher un utilisateur..." 
                       class="search-bar w-full"
                       onkeyup="searchUsers(this.value)">
            </div>
            <div class="flex items-center gap-3">
                <select id="roleFilter" class="filter-dropdown" onchange="filterUsers()">
                    <option value="">Tous les rôles</option>
                    <option value="admin">Administrateurs</option>
                    <option value="agriculteur">Agriculteurs</option>
                    <option value="acheteur">Acheteurs</option>
                </select>
                <select id="statusFilter" class="filter-dropdown" onchange="filterUsers()">
                    <option value="">Tous les statuts</option>
                    <option value="active">Actifs</option>
                    <option value="inactive">Inactifs</option>
                    <option value="suspended">Suspendus</option>
                </select>
                <button onclick="resetFilters()" class="btn btn-outline text-sm">
                    <i class="fas fa-undo"></i> Réinitialiser
                </button>
                <button onclick="exportUsers()" class="btn btn-info text-sm">
                    <i class="fas fa-file-export"></i> Exporter
                </button>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 fade-in-up" style="animation-delay: 0.4s">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-black text-gray-800 flex items-center gap-2">
                <i class="fas fa-list text-green-600"></i>
                Liste des utilisateurs
                <span class="text-sm font-normal text-gray-400 ml-2">
                    ({{ $users->total() }} résultats)
                </span>
            </h3>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">
                    <i class="fas fa-check-circle text-green-600"></i>
                    {{ $users->count() }} affichés
                </span>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th class="w-12">
                            <input type="checkbox" id="selectAll" onchange="toggleAllUsers(this)">
                        </th>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Contact</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Inscrit le</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    @forelse($users as $user)
                    <tr id="user-{{ $user->id }}" class="user-row">
                        <td>
                            <input type="checkbox" class="user-checkbox" value="{{ $user->id }}">
                        </td>
                        <td class="font-bold text-gray-800">#{{ $user->id }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=16920c&color=fff&size=36" 
                                     class="w-9 h-9 rounded-full border-2 border-white shadow-sm" alt="">
                                <div>
                                    <p class="font-bold text-gray-800">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-sm">
                                <p><i class="fas fa-phone text-gray-400 mr-1"></i> {{ $user->phone ?? 'Non renseigné' }}</p>
                                <p class="text-xs text-gray-400">{{ $user->city ?? 'Ville non renseignée' }}</p>
                            </div>
                        </td>
                        <td>
                            <span class="badge 
                                @if($user->role == 'admin') badge-purple
                                @elseif($user->role == 'agriculteur') badge-success
                                @elseif($user->role == 'acheteur') badge-info
                                @else badge-gray @endif">
                                @if($user->role == 'admin') Administrateur
                                @elseif($user->role == 'agriculteur') Agriculteur
                                @elseif($user->role == 'acheteur') Acheteur
                                @else {{ $user->role }} @endif
                            </span>
                        </td>
                        <td>
                            <span class="badge 
                                @if($user->status == 'active' || $user->status == null) badge-success
                                @elseif($user->status == 'inactive') badge-warning
                                @elseif($user->status == 'suspended') badge-danger
                                @else badge-gray @endif">
                                @if($user->status == 'active' || $user->status == null) Actif
                                @elseif($user->status == 'inactive') Inactif
                                @elseif($user->status == 'suspended') Suspendu
                                @else {{ $user->status }} @endif
                            </span>
                        </td>
                        <td class="text-sm text-gray-500">
                            <i class="far fa-calendar-alt mr-1"></i>
                            {{ $user->created_at->format('d/m/Y') }}
                            <br>
                            <span class="text-xs">{{ $user->created_at->format('H:i') }}</span>
                        </td>
                        <td>
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.users.show', $user->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition" 
                                   title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" 
                                   class="text-green-600 hover:text-green-800 transition" 
                                   title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')" 
                                        class="text-red-600 hover:text-red-800 transition" 
                                        title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12">
                            <i class="fas fa-users-slash text-4xl text-gray-300 block mb-4"></i>
                            <p class="text-gray-400 font-bold">Aucun utilisateur trouvé</p>
                            <p class="text-gray-300 text-sm mt-1">Commencez par créer un nouvel utilisateur</p>
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary mt-4 inline-flex">
                                <i class="fas fa-plus"></i> Ajouter un utilisateur
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination & Actions -->
        <div class="flex flex-wrap justify-between items-center gap-4 mt-6 pt-4 border-t border-gray-200">
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">
                    Affichage de {{ $users->firstItem() ?? 0 }} à {{ $users->lastItem() ?? 0 }} sur {{ $users->total() }} utilisateurs
                </span>
                <div class="flex items-center gap-2">
                    <button onclick="bulkDelete()" class="text-sm text-red-600 hover:text-red-800 transition font-bold">
                        <i class="fas fa-trash-alt"></i> Supprimer sélection
                    </button>
                </div>
            </div>
            <div class="pagination">
                @if ($users->onFirstPage())
                    <span class="text-gray-300"><i class="fas fa-chevron-left"></i></span>
                @else
                    <a href="{{ $users->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a>
                @endif

                @for ($i = 1; $i <= $users->lastPage(); $i++)
                    @if ($i == $users->currentPage())
                        <span class="active">{{ $i }}</span>
                    @else
                        <a href="{{ $users->url($i) }}">{{ $i }}</a>
                    @endif
                @endfor

                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a>
                @else
                    <span class="text-gray-300"><i class="fas fa-chevron-right"></i></span>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Gestion des Utilisateurs v1.0</p>
    </div>

</main>

<!-- ===== CONFIRMATION MODAL ===== -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="text-center mb-6">
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
            </div>
            <h3 class="text-2xl font-black text-gray-800">Confirmer la suppression</h3>
            <p class="text-gray-500 mt-2" id="deleteMessage">
                Êtes-vous sûr de vouloir supprimer cet utilisateur ?
            </p>
            <p class="text-sm text-red-500 mt-1 font-bold">⚠️ Cette action est irréversible</p>
        </div>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()" class="btn btn-outline flex-1">
                <i class="fas fa-times"></i> Annuler
            </button>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger flex-1">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ===== TOAST NOTIFICATION ===== -->
<div class="toast" id="toast"></div>

<!-- ===== SCRIPTS ===== -->
<script>
    // Toggle Sidebar
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    // Search Users
    function searchUsers(query) {
        const rows = document.querySelectorAll('.user-row');
        const searchTerm = query.toLowerCase().trim();
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
        
        updateVisibleCount();
    }

    // Filter Users
    function filterUsers() {
        const role = document.getElementById('roleFilter').value;
        const status = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('.user-row');
        
        rows.forEach(row => {
            let show = true;
            
            if (role) {
                const roleCell = row.querySelector('.badge');
                if (roleCell) {
                    const roleText = roleCell.textContent.trim().toLowerCase();
                    if (!roleText.includes(role)) show = false;
                }
            }
            
            if (status) {
                const statusCells = row.querySelectorAll('.badge');
                if (statusCells.length > 1) {
                    const statusText = statusCells[1].textContent.trim().toLowerCase();
                    if (!statusText.includes(status)) show = false;
                }
            }
            
            row.style.display = show ? '' : 'none';
        });
        
        updateVisibleCount();
    }

    // Reset Filters
    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('roleFilter').value = '';
        document.getElementById('statusFilter').value = '';
        document.querySelectorAll('.user-row').forEach(row => row.style.display = '');
        updateVisibleCount();
    }

    // Update Visible Count
    function updateVisibleCount() {
        const visible = document.querySelectorAll('.user-row:not([style*="display: none"])').length;
        const total = document.querySelectorAll('.user-row').length;
        // Mettre à jour le compteur si nécessaire
    }

    // Select All
    function toggleAllUsers(masterCheckbox) {
        document.querySelectorAll('.user-checkbox').forEach(checkbox => {
            checkbox.checked = masterCheckbox.checked;
        });
    }

    // Confirm Delete
    function confirmDelete(id, name) {
        const modal = document.getElementById('deleteModal');
        const message = document.getElementById('deleteMessage');
        const form = document.getElementById('deleteForm');
        
        message.textContent = `Êtes-vous sûr de vouloir supprimer l'utilisateur "${name}" ?`;
        form.action = `/admin/users/${id}`;
        modal.classList.add('active');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }

    // Close modal on click outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    // Bulk Delete
    function bulkDelete() {
        const selected = document.querySelectorAll('.user-checkbox:checked');
        if (selected.length === 0) {
            showToast('Veuillez sélectionner au moins un utilisateur', 'error');
            return;
        }
        
        if (confirm(`Êtes-vous sûr de vouloir supprimer ${selected.length} utilisateur(s) ?`)) {
            const ids = Array.from(selected).map(cb => cb.value);
            // Envoyer la requête AJAX
            fetch('/admin/users/bulk-delete', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ ids: ids })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(`${selected.length} utilisateur(s) supprimé(s) avec succès`, 'success');
                    selected.forEach(cb => {
                        const row = cb.closest('tr');
                        row.style.transition = 'all 0.3s ease';
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(-50px)';
                        setTimeout(() => row.remove(), 300);
                    });
                } else {
                    showToast(data.message || 'Erreur lors de la suppression', 'error');
                }
            })
            .catch(error => {
                showToast('Erreur lors de la suppression', 'error');
            });
        }
    }

    // Export Users
    function exportUsers() {
        showToast('Export en cours...', 'info');
        // Rediriger vers l'export
        window.location.href = '/admin/users/export';
    }

    // Toast Notification
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast toast-${type} show`;
        
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+F pour focus sur la recherche
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            document.getElementById('searchInput').focus();
        }
        // Echap pour fermer le modal
        if (e.key === 'Escape') {
            closeDeleteModal();
        }
    });

    // Animate stats on scroll
    document.addEventListener('DOMContentLoaded', function() {
        const stats = document.querySelectorAll('.stat-number');
        stats.forEach(stat => {
            const value = parseInt(stat.textContent);
            if (value > 0) {
                let current = 0;
                const increment = Math.ceil(value / 30);
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= value) {
                        current = value;
                        clearInterval(timer);
                    }
                    stat.textContent = current;
                }, 50);
            }
        });
    });

    // Afficher un toast de succès si présent dans la session
    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif

    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif
</script>

</body>
</html>