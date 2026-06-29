<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications - AgroBénin</title>
    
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
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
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
            background: #d1d5db;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px) scale(1.03);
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
        
        .notif-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 16px 20px;
            transition: all 0.3s ease;
            margin-bottom: 12px;
        }
        
        .notif-card:hover {
            border-color: #16920c;
            transform: translateX(6px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }
        
        .notif-unread {
            border-left: 4px solid #16920c;
            background: #f0fdf4;
        }
        
        .notif-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        
        .bg-success-light { background: #dcfce7; color: #166534; }
        .bg-warning-light { background: #fef3c7; color: #92400e; }
        .bg-danger-light { background: #fee2e2; color: #991b1b; }
        .bg-info-light { background: #dbeafe; color: #1e40af; }
        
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
        
        .modal-content {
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
        <a href="{{ route('agriculteur.notifications.index') }}" class="sidebar-link active">
            <i class="fas fa-bell"></i> Notifications
            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $unreadCount ?? 0 }}</span>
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
                <h2 class="text-3xl font-black text-gray-800">🔔 Notifications</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
                <p class="text-gray-400 text-sm mt-1">
                    <i class="fas fa-bell text-green-600 mr-2"></i>
                    {{ $notifications->total() }} notification(s)
                </p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="markAllRead()" class="btn btn-secondary">
                    <i class="fas fa-check-double"></i> Tout lire
                </button>
                <button onclick="confirmDeleteAll()" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Tout supprimer
                </button>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            <div class="stat-card zoom-in" style="animation-delay: 0.05s">
                <div class="stat-icon bg-primary"><i class="fas fa-bell"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total</p>
                <p class="stat-number text-green-600">{{ $stats['total'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.1s">
                <div class="stat-icon bg-danger"><i class="fas fa-circle"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Non lues</p>
                <p class="stat-number text-red-600">{{ $stats['unread'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.15s">
                <div class="stat-icon bg-info"><i class="fas fa-check-circle"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Lues</p>
                <p class="stat-number text-blue-600">{{ $stats['read'] ?? 0 }}</p>
            </div>
            <div class="stat-card zoom-in" style="animation-delay: 0.2s">
                <div class="stat-icon bg-orange"><i class="fas fa-calendar-day"></i></div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Aujourd'hui</p>
                <p class="stat-number text-orange-600">{{ $stats['today'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="space-y-3">
            @forelse($notifications as $notification)
            <div class="notif-card {{ !$notification->is_read ? 'notif-unread' : '' }} zoom-in" style="animation-delay: {{ $loop->iteration * 0.05 }}s">
                <div class="flex items-start gap-4">
                    <div class="notif-icon 
                        @if($notification->type == 'info') bg-info-light
                        @elseif($notification->type == 'success') bg-success-light
                        @elseif($notification->type == 'warning') bg-warning-light
                        @elseif($notification->type == 'danger') bg-danger-light
                        @endif">
                        <i class="fas 
                            @if($notification->type == 'info') fa-info-circle
                            @elseif($notification->type == 'success') fa-check-circle
                            @elseif($notification->type == 'warning') fa-exclamation-triangle
                            @elseif($notification->type == 'danger') fa-times-circle
                            @endif"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $notification->title }}</h4>
                                <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                            </div>
                            <span class="text-xs text-gray-400 whitespace-nowrap">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-3">
                            @if(!$notification->is_read)
                                <button onclick="markAsRead({{ $notification->id }})" class="text-xs text-green-600 font-bold hover:text-green-800 transition">
                                    <i class="fas fa-check"></i> Marquer comme lu
                                </button>
                            @endif
                            <button onclick="confirmDelete({{ $notification->id }})" class="text-xs text-red-600 font-bold hover:text-red-800 transition">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                            @if($notification->link)
                                <a href="{{ $notification->link }}" class="text-xs text-blue-600 font-bold hover:text-blue-800 transition">
                                    <i class="fas fa-arrow-right"></i> Voir
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-200">
                <i class="fas fa-bell-slash text-5xl text-gray-300 block mb-4"></i>
                <p class="text-gray-400 font-bold">Aucune notification</p>
                <p class="text-gray-300 text-sm mt-1">Vous êtes à jour</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(method_exists($notifications, 'links'))
        <div class="mt-6 flex justify-center">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés. | Centre de notifications v1.0</p>
    </div>

</main>

<!-- ===== MODAL SUPPRESSION ===== -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-content">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
        </div>
        <h3 class="text-2xl font-black text-gray-800">Confirmer la suppression</h3>
        <p class="text-gray-500 mt-2" id="deleteMessage">Êtes-vous sûr de vouloir supprimer cette notification ?</p>
        <p class="text-sm text-red-500 mt-1 font-bold">⚠️ Cette action est irréversible</p>
        <div class="flex gap-3 mt-6 justify-center">
            <button onclick="closeDeleteModal()" class="btn btn-secondary">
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

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast toast-${type} show`;
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    function confirmDelete(id) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        form.action = `/agriculteur/notifications/${id}`;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function confirmDeleteAll() {
        if (confirm('Supprimer toutes les notifications ?')) {
            window.location.href = "{{ route('agriculteur.notifications.delete-all') }}";
        }
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    document.getElementById('deleteModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    function markAsRead(id) {
        fetch(`/agriculteur/notifications/${id}/read`, {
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
        .catch(() => showToast('Erreur', 'error'));
    }

    function markAllRead() {
        fetch(`/agriculteur/notifications/mark-all-read`, {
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
        .catch(() => showToast('Erreur', 'error'));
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