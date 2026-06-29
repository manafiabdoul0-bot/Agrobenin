<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Modifier la commande - AgroBénin</title>
    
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
            max-width: 900px;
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
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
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
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            display: inline-block;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        .badge-orange { background: #fef3c7; color: #92400e; }
        
        .info-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 16px 20px;
            border: 1px solid #e5e7eb;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 24px;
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
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .card { padding: 20px; }
            .info-box { flex-direction: column; text-align: center; }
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
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link active">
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
                <h2 class="text-3xl font-black text-gray-800">✏️ Modifier la commande</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Info commande -->
        <div class="info-box zoom-in">
            <div class="text-center">
                <p class="font-bold text-gray-800">{{ $order->order_number }}</p>
                <p class="text-sm text-gray-500">Client: {{ $order->user->name ?? 'N/A' }}</p>
            </div>
            <span class="badge 
                @if($order->status == 'en_attente') badge-warning
                @elseif($order->status == 'confirmée') badge-info
                @elseif($order->status == 'en_préparation') badge-orange
                @elseif($order->status == 'expédiée') badge-purple
                @elseif($order->status == 'livrée') badge-success
                @elseif($order->status == 'annulée') badge-danger
                @endif">
                @if($order->status == 'en_attente') 🟡 En attente
                @elseif($order->status == 'confirmée') 🔵 Confirmée
                @elseif($order->status == 'en_préparation') 🟠 En préparation
                @elseif($order->status == 'expédiée') 🟣 Expédiée
                @elseif($order->status == 'livrée') ✅ Livrée
                @elseif($order->status == 'annulée') ❌ Annulée
                @endif
            </span>
            <span class="badge 
                @if($order->payment_status == 'en_attente') badge-warning
                @elseif($order->payment_status == 'payé') badge-success
                @elseif($order->payment_status == 'échoué') badge-danger
                @elseif($order->payment_status == 'remboursé') badge-info
                @endif">
                @if($order->payment_status == 'en_attente') ⏳ En attente
                @elseif($order->payment_status == 'payé') ✅ Payé
                @elseif($order->payment_status == 'échoué') ❌ Échoué
                @elseif($order->payment_status == 'remboursé') 🔄 Remboursé
                @endif
            </span>
            <span class="badge badge-gray">{{ number_format($order->total_price, 0, ',', ' ') }} FCFA</span>
        </div>

        <!-- Card Formulaire -->
        <div class="card zoom-in">
            <h3 class="card-title">Modifier la commande</h3>
            <p class="card-subtitle">Mettez à jour les informations de la commande</p>

            <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    
                    <!-- Statut de la commande -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag text-green-600 mr-1"></i> Statut de la commande
                        </label>
                        <select name="status" class="form-input @error('status') border-red-500 @enderror">
                            <option value="en_attente" {{ old('status', $order->status) == 'en_attente' ? 'selected' : '' }}>🟡 En attente</option>
                            <option value="confirmée" {{ old('status', $order->status) == 'confirmée' ? 'selected' : '' }}>🔵 Confirmée</option>
                            <option value="en_préparation" {{ old('status', $order->status) == 'en_préparation' ? 'selected' : '' }}>🟠 En préparation</option>
                            <option value="expédiée" {{ old('status', $order->status) == 'expédiée' ? 'selected' : '' }}>🟣 Expédiée</option>
                            <option value="livrée" {{ old('status', $order->status) == 'livrée' ? 'selected' : '' }}>✅ Livrée</option>
                            <option value="annulée" {{ old('status', $order->status) == 'annulée' ? 'selected' : '' }}>❌ Annulée</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Statut de paiement -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-credit-card text-green-600 mr-1"></i> Statut de paiement
                        </label>
                        <select name="payment_status" class="form-input @error('payment_status') border-red-500 @enderror">
                            <option value="en_attente" {{ old('payment_status', $order->payment_status) == 'en_attente' ? 'selected' : '' }}>⏳ En attente</option>
                            <option value="payé" {{ old('payment_status', $order->payment_status) == 'payé' ? 'selected' : '' }}>✅ Payé</option>
                            <option value="échoué" {{ old('payment_status', $order->payment_status) == 'échoué' ? 'selected' : '' }}>❌ Échoué</option>
                            <option value="remboursé" {{ old('payment_status', $order->payment_status) == 'remboursé' ? 'selected' : '' }}>🔄 Remboursé</option>
                        </select>
                        @error('payment_status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Numéro de suivi -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-truck text-green-600 mr-1"></i> Numéro de suivi
                        </label>
                        <input type="text" name="tracking_number" class="form-input" 
                               placeholder="Ex: TRK-123456789" 
                               value="{{ old('tracking_number', $order->tracking_number) }}">
                    </div>

                    <!-- Notes -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-sticky-note text-green-600 mr-1"></i> Notes
                        </label>
                        <textarea name="notes" class="form-input" rows="4" 
                                  placeholder="Notes supplémentaires sur la commande...">{{ old('notes', $order->notes) }}</textarea>
                    </div>

                    <!-- Adresse de livraison -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt text-green-600 mr-1"></i> Adresse de livraison
                        </label>
                        <input type="text" name="shipping_address" class="form-input" 
                               placeholder="Ex: 123 Rue des Agriculteurs, Cotonou" 
                               value="{{ old('shipping_address', $order->shipping_address) }}">
                    </div>

                    <!-- Téléphone de livraison -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone text-green-600 mr-1"></i> Téléphone de livraison
                        </label>
                        <input type="text" name="phone" class="form-input" 
                               placeholder="Ex: +229 90 00 00 00" 
                               value="{{ old('phone', $order->phone) }}">
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex flex-wrap gap-3 mt-6 pt-6 border-t border-gray-200 justify-center">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                    @if($order->status != 'livrée' && $order->status != 'annulée')
                        <button type="button" onclick="confirmDelete({{ $order->id }}, '{{ $order->order_number }}')" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Annuler la commande
                        </button>
                    @endif
                </div>

            </form>
        </div>
    </div>

</main>

<!-- ===== MODAL CONFIRMATION ===== -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-content">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
        </div>
        <h3 class="text-2xl font-black text-gray-800">Confirmer l'annulation</h3>
        <p class="text-gray-500 mt-2" id="deleteMessage">Êtes-vous sûr de vouloir annuler cette commande ?</p>
        <p class="text-sm text-red-500 mt-1 font-bold">⚠️ Cette action est irréversible</p>
        
        <div class="flex gap-3 mt-6 justify-center">
            <button onclick="closeDeleteModal()" class="btn btn-secondary">
                <i class="fas fa-times"></i> Annuler
            </button>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Confirmer
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    function confirmDelete(id, number) {
        const modal = document.getElementById('deleteModal');
        const message = document.getElementById('deleteMessage');
        const form = document.getElementById('deleteForm');
        message.textContent = `Êtes-vous sûr de vouloir annuler la commande "${number}" ?`;
        form.action = `/admin/orders/${id}`;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    document.getElementById('deleteModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    @if(session('success'))
        alert('✅ {{ session('success') }}');
    @endif
    @if(session('error'))
        alert('❌ {{ session('error') }}');
    @endif
</script>

</body>
</html>