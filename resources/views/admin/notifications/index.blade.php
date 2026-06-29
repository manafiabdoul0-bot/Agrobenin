<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion des Notifications - AgroBénin</title>
    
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
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px) scale(1.03);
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
        
        .notification-item {
            transition: all 0.2s ease;
        }
        
        .notification-item.unread {
            background: #f0f9ff;
            border-left: 4px solid #3b82f6;
        }
        
        .notification-item:hover {
            background: #f8fafc;
        }
        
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
            max-width: 450px;
            width: 90%;
            text-align: center;
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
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
        <a href="{{ route('admin.notifications.index') }}" class="sidebar-link active">
            <i class="fas fa-bell"></i> Notifications
            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $stats['unread'] ?? 0 }}</span>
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
        <div class="text-center md:text-left">
            <h2 class="text-3xl font-black text-gray-800">🔔 Gestion des Notifications</h2>
            <p class="text-gray-500 text-sm">
                <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                {{ now()->translatedFormat('l d F Y') }}
            </p>
            <p class="text-gray-400 text-sm mt-1">
                <i class="fas fa-bell text-green-600 mr-2"></i>
                {{ $stats['total'] ?? 0 }} notifications au total
            </p>
        </div>
        <div class="flex items-center gap-3 mx-auto md:mx-0">
            <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvelle notification
            </a>
            <a href="{{ route('admin.notifications.mark-all-read') }}" class="btn btn-outline">
                <i class="fas fa-check-double"></i> Tout lire
            </a>
            <button onclick="confirmDeleteAll()" class="btn btn-danger">
                <i class="fas fa-trash"></i> Tout supprimer
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-8">
        <div class="stat-card zoom-in" style="animation-delay: 0.05s">
            <div class="stat-icon bg-primary"><i class="fas fa-bell"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total</p>
            <p class="stat-number text-green-600">{{ $stats['total'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.1s">
            <div class="stat-icon bg-warning"><i class="fas fa-envelope"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Non lues</p>
            <p class="stat-number text-yellow-600">{{ $stats['unread'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.15s">
            <div class="stat-icon bg-success"><i class="fas fa-check-circle"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Lues</p>
            <p class="stat-number text-green-600">{{ $stats['read'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.2s">
            <div class="stat-icon bg-purple"><i class="fas fa-globe"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Globales</p>
            <p class="stat-number text-purple-600">{{ $stats['global'] ?? 0 }}</p>
        </div>
        <div class="stat-card zoom-in" style="animation-delay: 0.25s">
            <div class="stat-icon bg-orange"><i class="fas fa-calendar-day"></i></div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Aujourd'hui</p>
            <p class="stat-number text-orange-600">{{ $stats['today'] ?? 0 }}</p>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-8 fade-in-up" style="animation-delay: 0.3s">
        <form method="GET" action="{{ route('admin.notifications.index') }}" class="flex flex-wrap items-center justify-center gap-3">
            <div class="flex-1 min-w-[180px] max-w-xs">
                <input type="text" name="search" class="search-bar w-full" 
                       placeholder="🔍 Rechercher une notification..." 
                       value="{{ request('search') }}">
            </div>
            <select name="type" class="filter-dropdown">
                <option value="">Tous les types</option>
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                        @if($type == 'info') ℹ️ Info
                        @elseif($type == 'success') ✅ Succès
                        @elseif($type == 'warning') ⚠️ Avertissement
                        @elseif($type == 'danger') ❌ Danger
                        @endif
                    </option>
                @endforeach
            </select>
            <select name="is_read" class="filter-dropdown">
                <option value="">Tous les statuts</option>
                <option value="1" {{ request('is_read') == '1' ? 'selected' : '' }}>✅ Lues</option>
                <option value="0" {{ request('is_read') == '0' ? 'selected' : '' }}>📩 Non lues</option>
            </select>
            <select name="is_global" class="filter-dropdown">
                <option value="">Tous les types</option>
                <option value="1" {{ request('is_global') == '1' ? 'selected' : '' }}>🌍 Globales</option>
                <option value="0" {{ request('is_global') == '0' ? 'selected' : '' }}>👤 Individuelles</option>
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline">
                <i class="fas fa-undo"></i> Réinitialiser
            </a>
        </form>
    </div>

    <!-- Notifications Table -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 fade-in-up" style="animation-delay: 0.35s">
        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <h3 class="text-lg font-black text-gray-800 flex items-center gap-2 mx-auto md:mx-0">
                <i class="fas fa-list text-green-600"></i>
                Liste des notifications
                <span class="text-sm font-normal text-gray-400 ml-2">
                    ({{ $notifications->total() }} résultats)
                </span>
            </h3>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th class="w-10"><input type="checkbox" id="selectAll" onchange="toggleAll(this)"></th>
                        <th>Type</th>
                        <th>Titre</th>
                        <th>Utilisateur</th>
                        <th>Message</th>
                        <th>Statut</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notification)
                    <tr class="notification-item {{ !$notification->is_read ? 'unread' : '' }} zoom-in" style="animation-delay: {{ $loop->iteration * 0.03 }}s">
                        <td><input type="checkbox" class="notification-checkbox" value="{{ $notification->id }}"></td>
                        <td>
                            <span class="text-2xl">
                                @if($notification->type == 'info') ℹ️
                                @elseif($notification->type == 'success') ✅
                                @elseif($notification->type == 'warning') ⚠️
                                @elseif($notification->type == 'danger') ❌
                                @endif
                            </span>
                        </td>
                        <td>
                            <div class="text-left">
                                <p class="font-bold text-gray-800">{{ $notification->title }}</p>
                                <p class="text-xs text-gray-400">{{ Str::limit($notification->message, 50) }}</p>
                            </div>
                        </td>
                        <td>
                            @if($notification->is_global)
                                <span class="badge badge-purple">🌍 Global</span>
                            @else
                                {{ $notification->user->name ?? 'N/A' }}
                            @endif
                        </td>
                        <td>{{ Str::limit($notification->message, 30) }}</td>
                        <td>
                            @if($notification->is_read)
                                <span class="badge badge-success">✅ Lu</span>
                            @else
                                <span class="badge badge-warning">📩 Non lu</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge 
                                @if($notification->type == 'info') badge-info
                                @elseif($notification->type == 'success') badge-success
                                @elseif($notification->type == 'warning') badge-warning
                                @elseif($notification->type == 'danger') badge-danger
                                @endif">
                                {{ ucfirst($notification->type) }}
                            </span>
                        </td>
                        <td class="text-sm text-gray-500">
                            {{ $notification->created_at->format('d/m/Y') }}
                            <br>
                            <span class="text-xs">{{ $notification->created_at->format('H:i') }}</span>
                        </td>
                        <td>
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.notifications.show', $notification->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition hover:scale-110 inline-block" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.notifications.edit', $notification->id) }}" 
                                   class="text-green-600 hover:text-green-800 transition hover:scale-110 inline-block" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(!$notification->is_read)
                                    <button onclick="markAsRead({{ $notification->id }})" 
                                            class="text-purple-600 hover:text-purple-800 transition hover:scale-110" title="Marquer comme lu">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                @endif
                                <button onclick="confirmDelete({{ $notification->id }}, '{{ $notification->title }}')" 
                                        class="text-red-600 hover:text-red-800 transition hover:scale-110" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-12">
                            <i class="fas fa-bell text-4xl text-gray-300 block mb-4"></i>
                            <p class="text-gray-400 font-bold">Aucune notification trouvée</p>
                            <p class="text-gray-300 text-sm mt-1">Créez votre première notification</p>
                            <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary mt-4 inline-flex">
                                <i class="fas fa-plus"></i> Créer une notification
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex flex-wrap justify-between items-center gap-4 mt-6 pt-4 border-t border-gray-200">
            <span class="text-sm text-gray-500 mx-auto md:mx-0">
                Affichage de {{ $notifications->firstItem() ?? 0 }} à {{ $notifications->lastItem() ?? 0 }} sur {{ $notifications->total() }} notifications
            </span>
            <div class="pagination mx-auto md:mx-0">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>

</main>

<!-- ===== CONFIRMATION MODAL ===== -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
        </div>
        <h3 class="text-2xl font-black text-gray-800">Confirmer la suppression</h3>
        <p class="text-gray-500 mt-2" id="deleteMessage">Êtes-vous sûr de vouloir supprimer cette notification ?</p>
        <p class="text-sm text-red-500 mt-1 font-bold">⚠️ Cette action est irréversible</p>
        <div class="flex gap-3 mt-6 justify-center">
            <button onclick="closeDeleteModal()" class="btn btn-outline">
                <i class="fas fa-times"></i> Annuler
            </button>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    function toggleAll(master) {
        document.querySelectorAll('.notification-checkbox').forEach(cb => cb.checked = master.checked);
    }

    function confirmDelete(id, title) {
        const modal = document.getElementById('deleteModal');
        const message = document.getElementById('deleteMessage');
        const form = document.getElementById('deleteForm');
        message.textContent = `Êtes-vous sûr de vouloir supprimer la notification "${title}" ?`;
        form.action = `/admin/notifications/${id}`;
        modal.classList.add('active');
    }

    function confirmDeleteAll() {
        if (confirm('Êtes-vous sûr de vouloir supprimer TOUTES les notifications ? Cette action est irréversible.')) {
            window.location.href = "{{ route('admin.notifications.delete-all') }}";
        }
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    function markAsRead(id) {
        fetch(`/admin/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            showToast('Erreur lors de la mise à jour', 'error');
        });
    }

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