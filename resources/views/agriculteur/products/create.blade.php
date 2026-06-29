<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ajouter un produit - AgroBénin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <!-- Leaflet pour la carte -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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
        
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-family: 'Jost', sans-serif;
            font-size: 0.95rem;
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
        }
        
        .form-group { margin-bottom: 20px; }
        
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
        
        #form-map {
            height: 250px;
            width: 100%;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            overflow: hidden;
        }
        
        .image-preview {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
        }
        
        .drop-zone {
            border: 2px dashed #e5e7eb;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .drop-zone:hover {
            border-color: #16920c;
            background: #f0fdf4;
        }
        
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
        .toast-info { background: #3b82f6; }
        
        .gps-btn {
            background: linear-gradient(135deg, #16920c, #0d6b06);
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.75rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .gps-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(22, 146, 12, 0.3);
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
        <a href="{{ route('agriculteur.products.create') }}" class="sidebar-link active">
            <i class="fas fa-plus-circle"></i> Ajouter un produit
        </a>
        <a href="{{ route('agriculteur.orders.sales') }}" class="sidebar-link">
            <i class="fas fa-shopping-bag"></i> Mes ventes
        </a>
        <a href="{{ route('agriculteur.logistics.index') }}" class="sidebar-link">
            <i class="fas fa-truck"></i> Suivi logistique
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
                <h2 class="text-3xl font-black text-gray-800">➕ Ajouter un produit</h2>
                <p class="text-gray-500 text-sm">
                    <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                    {{ now()->translatedFormat('l d F Y') }}
                </p>
            </div>
            <a href="{{ route('agriculteur.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <!-- Formulaire -->
        <div class="card zoom-in">
            <form method="POST" action="{{ route('agriculteur.products.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nom -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag text-green-600 mr-1"></i> Nom du produit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" class="form-input @error('name') border-red-500 @enderror" 
                               placeholder="Ex: Tomates Bio" value="{{ old('name') }}" required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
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
                        <input type="number" name="stock_quantity" class="form-input @error('stock_quantity') border-red-500 @enderror" 
                               placeholder="100" value="{{ old('stock_quantity') }}" required>
                        @error('stock_quantity')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Unité -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-ruler text-green-600 mr-1"></i> Unité
                        </label>
                        <select name="unit" class="form-input">
                            <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>kg</option>
                            <option value="sac" {{ old('unit') == 'sac' ? 'selected' : '' }}>Sac</option>
                            <option value="panier" {{ old('unit') == 'panier' ? 'selected' : '' }}>Panier</option>
                            <option value="litre" {{ old('unit') == 'litre' ? 'selected' : '' }}>Litre</option>
                            <option value="piece" {{ old('unit') == 'piece' ? 'selected' : '' }}>Pièce</option>
                        </select>
                    </div>

                    <!-- Ville -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-city text-green-600 mr-1"></i> Ville <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="city" class="form-input @error('city') border-red-500 @enderror" 
                               placeholder="Cotonou" value="{{ old('city') }}" required>
                        @error('city')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Département -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-map-pin text-green-600 mr-1"></i> Département <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="department" class="form-input @error('department') border-red-500 @enderror" 
                               placeholder="Littoral" value="{{ old('department') }}" required>
                        @error('department')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Adresse -->
                    <div class="form-group md:col-span-2">
                        <label class="form-label">
                            <i class="fas fa-address-book text-green-600 mr-1"></i> Adresse
                        </label>
                        <input type="text" name="address" class="form-input" 
                               placeholder="123 Rue des Agriculteurs" value="{{ old('address') }}">
                    </div>

                    <!-- Description -->
                    <div class="form-group md:col-span-2">
                        <label class="form-label">
                            <i class="fas fa-align-left text-green-600 mr-1"></i> Description
                        </label>
                        <textarea name="description" class="form-input" rows="3" 
                                  placeholder="Description détaillée du produit...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- GPS -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-satellite text-green-600 mr-1"></i> Position GPS <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
                        <input type="text" name="latitude" id="lat" class="form-input" 
                               placeholder="Latitude" value="{{ old('latitude') }}" readonly>
                        <input type="text" name="longitude" id="lng" class="form-input" 
                               placeholder="Longitude" value="{{ old('longitude') }}" readonly>
                        <button type="button" onclick="getLocation()" class="btn btn-primary">
                            <i class="fas fa-crosshairs"></i> Localiser
                        </button>
                    </div>
                    <div id="form-map"></div>
                </div>

                <!-- Image -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image text-green-600 mr-1"></i> Image du produit <span class="text-red-500">*</span>
                    </label>
                    <div class="drop-zone" id="dropZone">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-300 mb-3 block"></i>
                        <p class="text-gray-500">Cliquez ou glissez une image ici</p>
                        <p class="text-gray-400 text-xs mt-1">JPEG, PNG, JPG - Max 2MB</p>
                        <input type="file" name="image" id="imageInput" class="hidden" accept="image/*" required>
                    </div>
                    <div id="imagePreview" class="mt-3 hidden">
                        <img id="previewImg" class="image-preview" alt="Aperçu">
                        <button type="button" onclick="removeImage()" class="btn btn-danger mt-2 text-sm">
                            <i class="fas fa-times"></i> Supprimer
                        </button>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Disponibilité -->
                <div class="form-group flex items-center gap-3">
                    <label class="form-label mb-0">
                        <i class="fas fa-check-circle text-green-600 mr-1"></i> Disponible
                    </label>
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available') ? 'checked' : '' }} 
                           class="w-5 h-5 text-green-600 border-2 border-gray-300 rounded focus:ring-green-500">
                </div>

                <!-- Boutons -->
                <div class="flex flex-wrap gap-3 mt-6 pt-6 border-t border-gray-200">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Publier le produit
                    </button>
                    <a href="{{ route('agriculteur.products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>

            </form>
        </div>
    </div>

</main>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast"></div>

<!-- Scripts -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // ===== SIDEBAR =====
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    }

    // ===== TOAST =====
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast toast-${type} show`;
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // ===== IMAGE =====
    document.getElementById('dropZone')?.addEventListener('click', function() {
        document.getElementById('imageInput').click();
    });

    document.getElementById('imageInput')?.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                document.getElementById('previewImg').src = ev.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('dropZone').classList.add('hidden');
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    function removeImage() {
        document.getElementById('imageInput').value = '';
        document.getElementById('imagePreview').classList.add('hidden');
        document.getElementById('dropZone').classList.remove('hidden');
    }

    // ===== GPS =====
    let map = null;
    let marker = null;

    function initMap(lat = 9.3077, lng = 2.3158) {
        if (!map) {
            map = L.map('form-map').setView([lat, lng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);
        } else {
            map.setView([lat, lng], 13);
        }

        if (marker) map.removeLayer(marker);
        marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        
        marker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            document.getElementById('lat').value = pos.lat.toFixed(6);
            document.getElementById('lng').value = pos.lng.toFixed(6);
        });

        map.on('click', function(e) {
            document.getElementById('lat').value = e.latlng.lat.toFixed(6);
            document.getElementById('lng').value = e.latlng.lng.toFixed(6);
            if (marker) map.removeLayer(marker);
            marker = L.marker([e.latlng.lat, e.latlng.lng], { draggable: true }).addTo(map);
        });

        setTimeout(() => map.invalidateSize(), 500);
    }

    function getLocation() {
        if (navigator.geolocation) {
            Swal.fire({
                title: '📍 Capture GPS...',
                text: 'Interrogation des satellites',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            navigator.geolocation.getCurrentPosition(function(pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                document.getElementById('lat').value = lat.toFixed(6);
                document.getElementById('lng').value = lng.toFixed(6);
                initMap(lat, lng);
                
                Swal.close();
                Swal.fire({
                    icon: 'success',
                    title: '✅ Position capturée !',
                    timer: 1500,
                    showConfirmButton: false
                });
            }, function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: '❌ Erreur GPS',
                    text: 'Activez votre GPS ou cliquez sur la carte',
                });
            }, { enableHighAccuracy: true });
        } else {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ GPS non disponible',
                text: 'Cliquez sur la carte pour placer le point',
            });
        }
    }

    // ===== INIT =====
    document.addEventListener('DOMContentLoaded', function() {
        const lat = document.getElementById('lat').value || 9.3077;
        const lng = document.getElementById('lng').value || 2.3158;
        initMap(parseFloat(lat), parseFloat(lng));
    });

    // ===== SESSION TOASTS =====
    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif
</script>

</body>
</html>