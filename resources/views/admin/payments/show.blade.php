<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Détails du paiement - AgroBénin</title>
    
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
        
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        
        .badge {
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.7rem;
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
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        
        .detail-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            justify-content: center;
        }
        
        .detail-item:last-child { border-bottom: none; }
        
        .detail-label {
            width: 200px;
            font-weight: 700;
            color: #94a3b8;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            flex-shrink: 0;
            text-align: right;
        }
        
        .detail-value {
            font-weight: 600;
            color: #1e293b;
            text-align: left;
            padding-left: 20px;
            flex: 1;
        }
        
        .payment-amount {
            font-size: 2.5rem;
            font-weight: 900;
        }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 16px; }
            .card { padding: 20px; }
            .detail-item { flex-direction: column; align-items: center; gap: 4px; }
            .detail-label { width: 100%; text-align: center; }
            .detail-value { text-align: center; padding-left: 0; }
            .payment-amount { font-size: 1.8rem; }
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
        <a href="{{ route('admin.payments.index') }}" class="sidebar-link active">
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
                <h2 class="text-3xl font-black text-gray-800">📄 Détails du paiement</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="card zoom-in">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-gray-200">
                <div>
                    <h3 class="text-2xl font-black text-gray-800">{{ $payment->reference ?? 'N/A' }}</h3>
                    <p class="text-gray-500">{{ $payment->created_at ? $payment->created_at->format('d/m/Y à H:i') : 'N/A' }}</p>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <span class="badge 
                        @if($payment->status == 'en_attente' || $payment->status == 'pending') badge-warning
                        @elseif($payment->status == 'payé' || $payment->status == 'approved') badge-success
                        @elseif($payment->status == 'échoué' || $payment->status == 'failed') badge-danger
                        @elseif($payment->status == 'remboursé' || $payment->status == 'refunded') badge-purple
                        @else badge-gray
                        @endif">
                        @if($payment->status == 'en_attente' || $payment->status == 'pending') 🟡 En attente
                        @elseif($payment->status == 'payé' || $payment->status == 'approved') ✅ Payé
                        @elseif($payment->status == 'échoué' || $payment->status == 'failed') ❌ Échoué
                        @elseif($payment->status == 'remboursé' || $payment->status == 'refunded') 🔄 Remboursé
                        @else {{ $payment->status }}
                        @endif
                    </span>
                    <span class="badge badge-gray">
                        @if($payment->method == 'mobile_money') 📱 Mobile Money
                        @elseif($payment->method == 'carte_bancaire') 💳 Carte
                        @elseif($payment->method == 'especes') 💰 Espèces
                        @elseif($payment->method == 'virement') 🏦 Virement
                        @else {{ $payment->method ?? 'N/A' }}
                        @endif
                    </span>
                </div>
            </div>

            <!-- Montant -->
            <div class="text-center py-6 border-b border-gray-200">
                <p class="text-gray-500 text-sm">Montant total</p>
                <p class="payment-amount text-green-600">{{ number_format($payment->total ?? $payment->amount, 0, ',', ' ') }} FCFA</p>
                @if(isset($payment->amount) && isset($payment->total) && $payment->total != $payment->amount)
                <p class="text-gray-400 text-sm mt-1">
                    Montant: {{ number_format($payment->amount, 0, ',', ' ') }} FCFA
                    @if($payment->fees > 0)
                    + Frais: {{ number_format($payment->fees, 0, ',', ' ') }} FCFA
                    @endif
                </p>
                @endif
            </div>

            <!-- Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div>
                    <h4 class="font-bold text-gray-700 mb-2">👤 Client</h4>
                    <div class="detail-item">
                        <span class="detail-label">Nom</span>
                        <span class="detail-value">{{ $payment->user->name ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Email</span>
                        <span class="detail-value">{{ $payment->user->email ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Téléphone</span>
                        <span class="detail-value">{{ $payment->user->phone ?? 'N/A' }}</span>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold text-gray-700 mb-2">🛒 Commande</h4>
                    <div class="detail-item">
                        <span class="detail-label">N° commande</span>
                        <span class="detail-value">
                            @if($payment->order_id)
                                <a href="{{ route('admin.orders.show', $payment->order_id) }}" class="text-blue-600 hover:underline">
                                    Commande #{{ $payment->order_id }}
                                </a>
                            @else
                                <span class="text-gray-400">Aucune commande associée</span>
                            @endif
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Produit</span>
                        <span class="detail-value">{{ $payment->product->name ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Quantité</span>
                        <span class="detail-value">{{ $payment->quantity ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Transaction -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <h4 class="font-bold text-gray-700 mb-2 text-center">🔑 Informations de transaction</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="detail-item">
                        <span class="detail-label">Transaction ID</span>
                        <span class="detail-value">{{ $payment->transaction_id ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Fournisseur</span>
                        <span class="detail-value">{{ $payment->provider ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Téléphone</span>
                        <span class="detail-value">{{ $payment->phone_number ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Carte (4 derniers)</span>
                        <span class="detail-value">{{ $payment->card_last_four ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Payé le</span>
                        <span class="detail-value">{{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Remboursé le</span>
                        <span class="detail-value">{{ $payment->refunded_at ? $payment->refunded_at->format('d/m/Y H:i') : 'N/A' }}</span>
                    </div>
                </div>
            </div>

            @if($payment->notes)
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="detail-item">
                    <span class="detail-label">📝 Notes</span>
                    <span class="detail-value">{{ $payment->notes }}</span>
                </div>
            </div>
            @endif

            @if($payment->response_data)
            <div class="mt-4 pt-4 border-t border-gray-200">
                <h4 class="font-bold text-gray-700 mb-2 text-center">📦 Réponse API</h4>
                <div class="bg-gray-50 rounded-lg p-4 overflow-x-auto">
                    <pre class="text-xs">{{ json_encode($payment->response_data, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="flex flex-wrap gap-3 mt-6 pt-4 border-t border-gray-200 justify-center">
                <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                @if($payment->status == 'payé' || $payment->status == 'approved')
                    <form method="POST" action="{{ route('admin.payments.refund', $payment->id) }}" onsubmit="return confirm('Confirmer le remboursement ?')">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-undo-alt"></i> Rembourser
                        </button>
                    </form>
                @endif
            </div>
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