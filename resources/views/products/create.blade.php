<x-app-layout>
    <!-- 
        ==========================================================================
        AGRIBENIN GÉO - MODULE DE CERTIFICATION GDI (VERSION 500+ LIGNES)
        ==========================================================================
        Développeur : Abdoul
        Focus : Sizing SaaS Pro / Capture Satellite / Marketing Territorial
    -->

    <!-- RESSOURCES CRITIQUES -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .gdi-wrapper { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Cartes d'entrée normalisées */
        .glass-card-pro { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-blur: 10px;
            border-radius: 2rem; 
            border: 1px solid #f1f5f9; 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card-pro:hover { border-color: #16920c; box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.05); }

        /* Inputs Standard SaaS */
        .input-pro { 
            width: 100%; padding: 14px 20px; border-radius: 1rem; 
            background: #f8fafc; border: 2px solid #f1f5f9; 
            font-weight: 700; font-size: 13px; transition: all 0.3s;
            color: #0f172a;
        }
        .input-pro:focus { 
            background: white; border-color: #16920c; outline: none; 
            box-shadow: 0 10px 20px -10px rgba(22, 146, 12, 0.2); 
        }

        .label-elite { @apply block text-[10px] font-black uppercase text-slate-400 ml-4 mb-2 tracking-[0.2em] italic leading-none; }

        #form-map { height: 320px; width: 100%; border-radius: 1.5rem; border: 6px solid #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }

        .agri-gradient { background: linear-gradient(135deg, #16920c 0%, #0d5a07 100%); }
        .text-mono { font-family: 'JetBrains Mono', monospace; }

        /* Animation Point GPS */
        .gps-signal { position: relative; width: 12px; height: 12px; border-radius: 50%; background: #16920c; }
        .gps-signal::after {
            content: ''; position: absolute; inset: -4px; border-radius: 50%;
            background: rgba(22, 146, 12, 0.4); animation: ping-gps 1.5s infinite;
        }
        @keyframes ping-gps { 0% { transform: scale(1); opacity: 1; } 100% { transform: scale(3); opacity: 0; } }
    </style>

    <div class="gdi-wrapper py-10 min-h-screen">
        <div class="max-w-[1500px] mx-auto px-6 lg:px-12">
            
          <!-- ==========================================
     1. HEADER EXÉCUTIF (SIZING NORMALISÉ)
     ========================================== -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 animate__animated animate__fadeIn">
    <div>
        <!-- Titre réduit de 3xl à 2xl -->
        <h2 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
            Publication <span class="text-green-600">AgroBénin GDI</span>
        </h2>
        <p class="text-slate-400 font-bold uppercase text-[8px] tracking-[0.4em] mt-3 flex items-center leading-none">
            <i class="fa fa-satellite-dish agri-text mr-2 animate-pulse"></i> Certification nationale v4.2
        </p>
    </div>
    <div class="flex items-center space-x-3">
        <div class="bg-white px-4 py-2 rounded-xl border border-slate-100 flex items-center shadow-sm">
            <span class="text-[8px] font-black text-slate-300 uppercase mr-2">Serveur :</span>
            <div class="flex items-center">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5 shadow-[0_0_8px_#16920c]"></span>
                <span class="text-[8px] font-black text-green-600 uppercase">Actif</span>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="w-9 h-9 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-500 transition shadow-sm">
            <i class="fa fa-times text-sm"></i>
        </a>
    </div>
</div>

<!-- ==========================================
     2. FORMULAIRE DE CERTIFICATION
     ========================================== -->
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
    @csrf

    <!-- Gap réduit de 12 à 8 -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- COLONNE GAUCHE : MULTIMÉDIA & GPS (COMPACTE) -->
        <div class="lg:col-span-5 space-y-6 animate__animated animate__fadeInLeft">
            
            <!-- BLOC PHOTO -->
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl relative overflow-hidden group">
                <h3 class="text-[10px] font-black text-slate-800 uppercase italic mb-6 flex items-center tracking-widest leading-none">
                    <i class="fa fa-camera agri-text mr-3 text-lg"></i> Visuel Récolte
                </h3>
                
                <!-- Hauteur réduite de 72 à 60 -->
                <div class="relative w-full h-60 bg-slate-50 rounded-[1.5rem] border-2 border-dashed border-slate-200 flex flex-col items-center justify-center overflow-hidden transition group-hover:border-green-400">
                    <div id="preview-placeholder" class="text-center px-4">
                        <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center mx-auto mb-4 text-green-600 border border-slate-50">
                            <i class="fa fa-plus text-xl"></i>
                        </div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-relaxed">Activer <br> l'appareil photo</p>
                    </div>
                    
                    <a id="preview-link" data-fancybox="preview" class="absolute inset-0 z-10 hidden cursor-zoom-in">
                        <img id="image-preview" class="w-full h-full object-cover">
                    </a>
                    
                    <input type="file" name="image" id="image-input" accept="image/*" capture="environment" 
                           class="absolute inset-0 opacity-0 cursor-pointer z-20" required>
                </div>

                <!-- Guide Photographique Normalisé -->
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <p class="text-[7px] font-black text-slate-400 uppercase mb-1">Luminosité</p>
                        <p class="text-[8px] font-bold text-slate-600">Lumière du jour.</p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <p class="text-[7px] font-black text-slate-400 uppercase mb-1">Cadrage</p>
                        <p class="text-[8px] font-bold text-slate-600">70% du produit.</p>
                    </div>
                </div>
            </div>

            <!-- BLOC GPS COMPACT -->
            <div class="bg-slate-900 p-6 md:p-8 rounded-[2rem] shadow-2xl text-white relative overflow-hidden group">
                <div class="flex justify-between items-center mb-6 relative z-10">
                    <h3 class="text-[9px] font-black uppercase italic flex items-center tracking-[0.2em] leading-none">
                        <i class="fa fa-satellite text-green-500 mr-3 text-lg leading-none"></i> Télémétrie
                    </h3>
                    <button type="button" onclick="getLocation()" 
                        class="bg-green-600 text-white px-5 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-white hover:text-slate-900 transition-all shadow-lg active:scale-90">
                        Capture GPS
                    </button>
                </div>

                <!-- Hauteur carte réduite -->
                <div id="form-map" class="mb-6 h-[220px] rounded-2xl border-2 border-white/5 opacity-80 hover:opacity-100 transition duration-700"></div>

                <div class="grid grid-cols-2 gap-3 relative z-10">
                    <div class="space-y-1">
                        <label class="text-[7px] font-black text-slate-500 uppercase ml-2 italic">LATITUDE</label>
                        <input type="text" name="latitude" id="lat" readonly placeholder="0.0000" class="w-full bg-white/5 border-none rounded-lg text-center text-mono text-[10px] py-2.5 text-green-400">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[7px] font-black text-slate-500 uppercase ml-2 italic">LONGITUDE</label>
                        <input type="text" name="longitude" id="lng" readonly placeholder="0.0000" class="w-full bg-white/5 border-none rounded-lg text-center text-mono text-[10px] py-2.5 text-green-400">
                    </div>
                </div>
                <!-- Décoration réduite de 18rem à 10rem -->
                <i class="fa fa-map-marked-alt absolute -bottom-6 -right-6 text-[10rem] text-white/5 transform rotate-12 group-hover:rotate-0 transition duration-1000"></i>
            </div>
        </div>

        <!-- COLONNE DROITE : FORMULAIRE (NORMALISÉ) -->
        <div class="lg:col-span-7 space-y-8 animate__animated animate__fadeInUp">
            
            <div class="bg-white p-8 md:p-10 rounded-[2rem] border border-slate-100 space-y-8 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-50 pb-6">
                    <h3 class="text-xl font-black text-slate-900 uppercase italic tracking-tighter leading-none italic">Fiche <span class="text-green-600 leading-none italic">Commerciale</span></h3>
                    <i class="fa fa-file-contract text-slate-100 text-2xl"></i>
                </div>

                <!-- Nom & Branche -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2 group">
                        <label class="text-[9px] font-black uppercase text-slate-400 ml-3 tracking-widest italic leading-none">Désignation récolte</label>
                        <input type="text" name="name" placeholder="ex: Maïs Blanc Premium" required class="input-pro text-sm">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[9px] font-black uppercase text-slate-400 ml-3 tracking-widest italic leading-none">Rayon (Filière)</label>
                        <select name="category_id" required class="input-pro text-sm appearance-none">
                            <option value="">Choisir la branche...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Prix & Logistique -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="text-[9px] font-black uppercase text-slate-400 ml-3 italic leading-none">Tarif (CFA)</label>
                        <input type="number" name="price" placeholder="Montant" required class="input-pro text-green-700">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[9px] font-black uppercase text-slate-400 ml-3 italic leading-none">Conditionnement</label>
                        <select name="unit" class="input-pro">
                            <option value="kg">kg</option>
                            <option value="sac">Sac</option>
                            <option value="panier">Panier</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[9px] font-black uppercase text-slate-400 ml-3 italic leading-none">Stock Live</label>
                        <input type="number" name="stock_quantity" placeholder="Qté" required class="input-pro">
                    </div>
                </div>

                <!-- Ville Auto -->
                <div class="space-y-3 border-t border-slate-50 pt-8">
                    <label class="text-[9px] font-black uppercase text-slate-800 tracking-widest italic leading-none ml-3">Position Administrative (Auto)</label>
                    <input type="text" name="city" id="city" placeholder="La ville sera détectée..." readonly required class="input-pro bg-amber-50/30 border-amber-100 text-amber-900 text-xs italic font-bold">
                </div>

                <!-- Description -->
                <div class="space-y-3">
                    <label class="text-[9px] font-black uppercase text-slate-400 ml-3 tracking-widest italic leading-none">Engagement Qualité</label>
                    <textarea name="description" rows="3" placeholder="Note sur la culture..." class="input-pro italic font-medium text-slate-500 text-xs"></textarea>
                </div>

                <!-- ACTION FINALE NORMALISÉE -->
                <div class="pt-6 border-t border-slate-50">
                    <button type="submit" id="submit-btn" class="w-full agri-gradient text-white py-5 rounded-2xl font-black uppercase text-[10px] tracking-[0.3em] shadow-xl shadow-green-100 hover:scale-[1.02] transition-all active:scale-95 flex items-center justify-center group">
                        <span id="btn-text">Certifier & Publier</span>
                        <i class="fa fa-paper-plane ml-4 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform duration-300 text-xs" id="btn-icon"></i>
                    </button>
                </div>
            </div>

            <!-- PANEL D'INFORMATION B2B COMPACT -->
            <div class="p-6 rounded-[2rem] bg-white border border-slate-100 shadow-sm flex items-center gap-6 group">
                <div class="w-14 h-14 bg-slate-900 rounded-2xl flex flex-shrink-0 items-center justify-center text-amber-400 text-xl shadow-lg transition group-hover:rotate-6">
                    <i class="fa fa-bolt"></i>
                </div>
                <div>
                    <h4 class="font-black text-slate-900 uppercase text-[9px] tracking-widest mb-1 leading-none">Diffusion GDI Priority</h4>
                    <p class="text-[10px] text-slate-400 font-medium italic leading-relaxed">
                        Votre récolte sera visible par les acheteurs de la commune en moins de 10 min.
                    </p>
                </div>
            </div>

        </div>
    </div>
</form>
   <!-- ==========================================
     SCRIPTS LOGIQUES (VERSION ÉLITE NORMALISÉE)
     Focus : Rapidité d'exécution & Précision GDI
     ========================================== -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    // 1. INITIALISATION CARTE GDI (NOM AGROBÉNIN)
    // Zoom par défaut ajusté pour une vue nationale au départ
    var map = L.map('form-map', { zoomControl: false }).setView([9.3077, 2.3158], 7);
    
    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '© AgroBénin Sentinel Protocol'
    }).addTo(map);
    
    var currentMarker = null;

    // 2. LOGIQUE GPS & GEOCODAGE (NORMALISÉE)
    function getLocation() {
        if (navigator.geolocation) {
            // Pop-up normalisé (Sizing SaaS)
            Swal.fire({
                title: 'Capture GPS...',
                html: '<p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Interrogation des satellites GDI</p>',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading() },
                customClass: { popup: 'rounded-[2rem] p-8 w-[350px]' }
            });

            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                document.getElementById('lat').value = lat.toFixed(6);
                document.getElementById('lng').value = lng.toFixed(6);
                
                updateMap(lat, lng);

                // REVERSE GEOCODING (API NOMINATIM)
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                    .then(response => response.json())
                    .then(data => {
                        const town = data.address.city || data.address.town || data.address.village || data.address.county || "Bénin";
                        document.getElementById('city').value = town;
                        
                        Swal.close();
                        // Notification de succès compacte
                        Swal.fire({
                            icon: 'success',
                            title: 'Position Certifiée',
                            html: '<span class="text-xs italic">Point GDI verrouillé à : </span><b class="text-green-600 uppercase text-xs">' + town + '</b>',
                            timer: 2500,
                            showConfirmButton: false,
                            customClass: { popup: 'rounded-[1.5rem] w-[320px]' }
                        });
                    });

            }, function(error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Échec du signal',
                    text: 'Activez le GPS de votre appareil.',
                    customClass: { popup: 'rounded-[1.5rem] w-[320px]' }
                });
            }, { enableHighAccuracy: true });
        }
    }

    // Mise à jour visuelle du marqueur GDI
    function updateMap(lat, lng) {
        map.setView([lat, lng], 15);
        if (currentMarker) map.removeLayer(currentMarker);
        
        // Design du marqueur : Cercle GDI Sentinel
        currentMarker = L.circleMarker([lat, lng], { 
            radius: 8, 
            color: '#16920c', 
            weight: 3,
            fillColor: '#ffffff',
            fillOpacity: 1 
        }).addTo(map);
    }

    // 3. PRÉVISUALISATION PHOTO (FANCYBOX INTEGRATION)
    document.getElementById('image-input').onchange = evt => {
        const [file] = document.getElementById('image-input').files;
        if (file) {
            const previewImg = document.getElementById('image-preview');
            const previewLink = document.getElementById('preview-link');
            const placeholder = document.getElementById('preview-placeholder');
            
            const url = URL.createObjectURL(file);
            previewImg.src = url;
            previewLink.href = url; // Activation du zoom Lightbox
            
            previewLink.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
    }

    // 4. ANIMATION DE PUBLICATION (ANTI-DOUBLE CLIC)
    document.querySelector('form').onsubmit = function() {
        const btn = document.getElementById('submit-btn');
        const text = document.getElementById('btn-text');
        const icon = document.getElementById('btn-icon');
        
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-wait');
        text.innerText = 'Sécurisation GDI en cours...';
        icon.className = 'fa fa-spinner animate-spin ml-4';
    };

    // 5. SÉLECTION MANUELLE (INTERACTION CARTE)
    map.on('click', function(e) {
        document.getElementById('lat').value = e.latlng.lat.toFixed(6);
        document.getElementById('lng').value = e.latlng.lng.toFixed(6);
        updateMap(e.latlng.lat, e.latlng.lng);
    });

    // 6. INIT FANCYBOX 5 (LOGICIEL PHOTO)
    Fancybox.bind("[data-fancybox]", {
        Toolbar: { display: { right: ["close"] } }
    });
</script>
</x-app-layout>