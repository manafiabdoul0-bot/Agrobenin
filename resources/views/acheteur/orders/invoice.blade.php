<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Facture #{{ $order->reference }} - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        /* === MÊME STYLE QUE VOTRE FICHIER ORIGINAL === */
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
        
        .bg-primary { background: linear-gradient(135deg, #16920c, #0d6b06); }
        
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
            background: #d1d5db;
            transform: translateY(-2px);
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
        
        /* Styles pour l'impression */
        @media print {
            .no-print { display: none !important; }
            .sidebar { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 20px !important; }
            .invoice-container { box-shadow: none !important; border: 1px solid #e5e7eb !important; }
            .print-header { background: #f8fafc !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .bg-primary { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
        
        .invoice-container {
            background: white;
            border-radius: 24px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }
        
        .invoice-header {
            background: #f8fafc;
            padding: 32px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .invoice-body {
            padding: 32px;
        }
        
        .invoice-footer {
            background: #f8fafc;
            padding: 20px 32px;
            border-top: 2px solid #e5e7eb;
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
        
        .invoice-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            background: #f1f5f9;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .invoice-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }
        
        .invoice-table tr:last-child td {
            border-bottom: none;
        }
        
        .watermark {
            position: relative;
        }
        
        .watermark::after {
            content: "FACTURE";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 120px;
            font-weight: 900;
            color: rgba(0,0,0,0.03);
            pointer-events: none;
            letter-spacing: 20px;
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
        <a href="{{ route('acheteur.orders.index') }}" class="sidebar-link active">
            <i class="fas fa-shopping-bag"></i> Mes commandes
        </a>
        <a href="{{ route('acheteur.cart.index') }}" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i> Mon panier
        </a>
        <a href="{{ route('acheteur.favorites.index') }}" class="sidebar-link">
            <i class="fas fa-heart"></i> Mes favoris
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
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6 no-print">
            <div>
                <h2 class="text-2xl font-black text-gray-800">
                    <i class="fas fa-file-invoice text-green-600 mr-3"></i>
                    Facture
                </h2>
                <p class="text-gray-500 text-sm">
                    Commande #{{ $order->reference }}
                </p>
            </div>
            <div class="flex gap-3">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <a href="{{ route('acheteur.orders.show', $order->id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>

        <!-- Invoice -->
        <div class="invoice-container zoom-in watermark">
            
            <!-- Header -->
            <div class="invoice-header print-header">
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-14 h-14 bg-primary rounded-2xl flex items-center justify-center text-white shadow-lg">
                            <i class="fa fa-leaf text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tight">AgroBénin</h1>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Le terroir en ligne</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-600">FACTURE</p>
                        <p class="text-2xl font-black text-green-600">#{{ $order->reference }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $order->created_at->translatedFormat('d F Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="invoice-body">
                <!-- Infos client / commande -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <h4 class="text-xs font-black text-gray-400 uppercase tracking-wider mb-2">Client</h4>
                        <p class="font-bold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-600">{{ Auth::user()->email }}</p>
                        <p class="text-sm text-gray-600">{{ Auth::user()->phone ?? 'N/A' }}</p>
                        @if($order->delivery_address)
                            <p class="text-sm text-gray-600 mt-2">
                                <i class="fas fa-map-pin text-green-600 mr-1"></i>
                                {{ $order->delivery_address }}, {{ $order->delivery_city }}
                            </p>
                        @endif
                    </div>
                    <div class="text-left md:text-right">
                        <h4 class="text-xs font-black text-gray-400 uppercase tracking-wider mb-2">Détails de la commande</h4>
                        <p><span class="text-gray-500 text-sm">Statut :</span> 
                            <span class="badge 
                                @if($order->status == 'livré' || $order->status == 'delivered') badge-success
                                @elseif($order->status == 'annulé' || $order->status == 'cancelled') badge-danger
                                @else badge-warning @endif">
                                {{ $order->status_label ?? $order->status }}
                            </span>
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fas fa-credit-card text-green-600 mr-1"></i>
                            {{ $order->payment_method ?? 'Non spécifié' }}
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fas fa-calendar text-green-600 mr-1"></i>
                            {{ $order->created_at->translatedFormat('d/m/Y') }}
                        </p>
                    </div>
                </div>

                <!-- Tableau des produits -->
                <div class="overflow-x-auto">
                    <table class="invoice-table w-full">
                        <thead>
                            <tr>
                                <th class="w-12">#</th>
                                <th>Produit</th>
                                <th class="text-center">Quantité</th>
                                <th class="text-right">Prix unitaire</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $index => $item)
                            <tr>
                                <td class="text-sm text-gray-400 font-bold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : 'https://via.placeholder.com/40' }}" 
                                             class="w-10 h-10 rounded-lg object-cover border border-gray-200" 
                                             onerror="this.src='https://via.placeholder.com/40'">
                                        <div>
                                            <p class="font-bold text-gray-800 text-sm">{{ $item->product->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $item->product->category->name ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center font-bold text-sm">{{ $item->quantity }}</td>
                                <td class="text-right text-sm">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                                <td class="text-right font-bold text-green-600">{{ number_format($item->total, 0, ',', ' ') }} FCFA</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totaux -->
                <div class="mt-6 flex flex-col items-end">
                    <div class="w-full md:w-80 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Sous-total</span>
                            <span class="font-bold">{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Frais de livraison</span>
                            <span class="font-bold">{{ number_format($order->shipping, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-sm border-t border-gray-200 pt-2">
                            <span class="text-gray-500">TVA (0%)</span>
                            <span class="font-bold text-gray-500">0 FCFA</span>
                        </div>
                        <div class="flex justify-between text-lg border-t-2 border-green-600 pt-3">
                            <span class="font-black text-gray-800">Total</span>
                            <span class="font-black text-green-600 text-2xl">{{ number_format($order->total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>

                <!-- Méthode de paiement -->
                <div class="mt-6 p-4 bg-green-50 rounded-xl border border-green-100">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-green-600 flex items-center justify-center text-white">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Paiement</p>
                                <p class="text-xs text-gray-500">
                                    @if($order->payment_method == 'mtn_momo') MTN MoMo
                                    @elseif($order->payment_method == 'moov_money') Moov Money
                                    @elseif($order->payment_method == 'orange_money') Orange Money
                                    @else {{ $order->payment_method ?? 'Non spécifié' }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex-1"></div>
                        <div>
                            @if(isset($order->payment) && $order->payment->status == 'completed')
                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle mr-1"></i> Payé le {{ $order->payment->created_at->translatedFormat('d/m/Y') }}
                                </span>
                            @else
                                <span class="badge badge-warning">
                                    <i class="fas fa-clock mr-1"></i> En attente de paiement
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Mention GDI -->
                <div class="mt-4 p-3 bg-gray-50 rounded-xl border border-gray-200 text-center">
                    <p class="text-xs text-gray-500">
                        <i class="fas fa-satellite-dish text-green-600 mr-1"></i>
                        Cette commande est traçable via le système GDI (Géolocalisation Dynamique Intégrée) d'AgroBénin.
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="invoice-footer">
                <div class="flex flex-wrap justify-between items-center gap-4 text-xs text-gray-500">
                    <div>
                        <p>
                            <i class="fas fa-leaf text-green-600 mr-1"></i>
                            AgroBénin - Le terroir en ligne
                        </p>
                        <p>📍 Cotonou, Bénin | 📞 +(229) 01 45 20 78 76</p>
                    </div>
                    <div class="text-right">
                        <p>Facture générée le {{ now()->translatedFormat('d/m/Y à H:i') }}</p>
                        <p class="font-bold text-green-600">Merci pour votre confiance !</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bouton d'action -->
        <div class="mt-6 flex flex-wrap justify-center gap-4 no-print">
            <button onclick="window.print()" class="btn btn-primary px-8">
                <i class="fas fa-print"></i> Imprimer la facture
            </button>
            <a href="{{ route('acheteur.orders.show', $order->id) }}" class="btn btn-secondary px-8">
                <i class="fas fa-arrow-left"></i> Retour à la commande
            </a>
            @if($order->status == 'delivered' || $order->status == 'livré')
                <form action="{{ route('acheteur.orders.reorder', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary px-8" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="fas fa-rotate"></i> Récommander
                    </button>
                </form>
            @endif
        </div>

    </div>

    <!-- Footer -->
    <div class="mt-8 text-center text-sm text-gray-400 border-t border-gray-200 pt-6 no-print">
        <p>© {{ date('Y') }} AgroBénin. Tous droits réservés.</p>
    </div>

</main>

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

    // Auto-print si demandé
    @if(request('print'))
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        }
    @endif

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif
</script>

</body>
</html>