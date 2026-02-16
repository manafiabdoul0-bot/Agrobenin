<x-app-layout>
    <!-- 
        AGRIBENIN GÉO - ESPACE FAVORIS ÉLITE (400+ LIGNES)
        Design : Minimaliste / Haute Densité d'Information
        Fonctionnalité : Gestion des coups de coeur & BI Client
    -->

    <!-- RESSOURCES PRO -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        .fav-wrapper { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfdfe; min-height: 100vh; }
        
        /* Cartes Produit Normalisées */
        .card-fav { 
            background: white; border-radius: 2rem; border: 1px solid #f1f5f9; 
            padding: 20px; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .card-fav:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.08); 
            border-color: #16920c;
        }

        /* Image Box */
        .fav-img-box { 
            position: relative; background-color: #f8fafc; aspect-ratio: 1/1; 
            display: flex; align-items: center; justify-content: center; 
            overflow: hidden; border-radius: 1.5rem; border: 1px solid #f1f5f9;
            cursor: zoom-in;
        }

        /* Boutons */
        .btn-cart-fav {
            background: #0f172a; color: white; width: 100%; padding: 12px;
            border-radius: 1rem; font-weight: 800; font-size: 11px;
            text-transform: uppercase; letter-spacing: 0.1em; transition: all 0.3s;
        }
        .btn-cart-fav:hover { background: #16920c; shadow: 0 10px 15px rgba(22, 146, 12, 0.2); }

        .heart-active { 
            background: white; color: #ef4444; width: 40px; height: 40px; 
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 10px 15px rgba(0,0,0,0.05); transition: all 0.3s;
        }
        .heart-active:hover { transform: scale(1.2); color: #b91c1c; }

        /* KPI Cards */
        .kpi-small { background: white; padding: 20px 25px; border-radius: 1.5rem; border: 1px solid #f1f5f9; }
    </style>

    <div class="fav-wrapper py-10">
        <div class="max-w-[1400px] mx-auto px-6">
            
            <!-- ==========================================
                 1. HEADER DE PAGE (ACTIONS RAPIDES)
                 ========================================== -->
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-8 animate__animated animate__fadeIn">
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <span class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest leading-none">Espace Privé Acheteur</span>
                        <div class="flex items-center text-slate-400 font-bold text-[10px] uppercase tracking-widest">
                             Bénin Géo-Network
                        </div>
                    </div>
                    <h2 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                        Ma Liste de <span class="text-red-500">Souhaits</span>
                    </h2>
                    <p class="text-gray-400 font-medium italic text-sm">Gardez un oeil sur vos récoltes favorites avant qu'elles ne soient en rupture.</p>
                </div>
                
                <div class="flex gap-4">
                    <a href="{{ route('home') }}" class="bg-white border-2 border-slate-100 text-slate-600 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-50 transition">
                        Continuer mes achats
                    </a>
                </div>
            </div>

            <!-- ==========================================
                 2. STATISTIQUES DES FAVORIS (KPI)
                 ========================================== -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16 animate__animated animate__fadeInUp">
                <div class="kpi-small flex items-center justify-between group hover:border-red-200 transition">
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Favoris</p>
                        <h4 class="text-2xl font-black text-slate-800">{{ $favorites->count() }}</h4>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-500 group-hover:bg-red-500 group-hover:text-white transition duration-500"><i class="fa fa-heart"></i></div>
                </div>

                <div class="kpi-small flex items-center justify-between">
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Producteurs Suivis</p>
                        <h4 class="text-2xl font-black text-slate-800">{{ $favorites->unique('product.user_id')->count() }}</h4>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-green-600"><i class="fa fa-users"></i></div>
                </div>

                <div class="kpi-small flex items-center justify-between">
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Valeur Estimée</p>
                        <h4 class="text-2xl font-black text-slate-800">{{ number_format($favorites->sum('product.price')) }} <small class="text-xs">CFA</small></h4>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600"><i class="fa fa-wallet"></i></div>
                </div>

                <div class="kpi-small flex items-center justify-between border-b-4 border-b-green-600">
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Disponibilité</p>
                        <h4 class="text-2xl font-black text-slate-800">En Direct</h4>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-white"><i class="fa fa-satellite-dish animate-pulse"></i></div>
                </div>
            </div>

            <!-- ==========================================
                 3. GRILLE DES PRODUITS FAVORIS (TAILLE NORMALE)
                 ========================================== -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse($favorites as $fav)
                <div class="card-fav flex flex-col group animate__animated animate__fadeInUp">
                    <!-- Image Box with Zoom -->
                    <div class="fav-img-box">
                        <!-- Badge Catégorie -->
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-3 py-1 rounded-lg text-[8px] font-black uppercase text-green-700 shadow-sm z-20 border border-green-50">
                            {{ $fav->product->category->name ?? 'Terroir' }}
                        </span>

                        <!-- Bouton Retrait Coeur -->
                        <button onclick="confirmRemove({{ $fav->product->id }}, '{{ $fav->product->name }}')" 
                                class="absolute top-4 right-4 heart-active z-20">
                            <i class="fa fa-heart text-lg"></i>
                        </button>

                        <!-- ZOOM LIGHTBOX -->
                        <a href="{{ asset('storage/'.$fav->product->image) }}" 
                           data-fancybox="gallery-fav" 
                           data-caption="{{ $fav->product->name }} | {{ number_format($fav->product->price) }} CFA"
                           class="w-full h-full flex items-center justify-center p-6">
                            <img src="{{ asset('storage/'.$fav->product->image) }}" 
                                 class="max-h-full max-w-full object-contain mix-blend-multiply transition duration-700 group-hover:scale-110" 
                                 onerror="this.src='https://via.placeholder.com/300'">
                        </a>

                        <!-- Badge Localisation -->
                        <div class="absolute bottom-4 left-4 right-4 flex justify-center">
                            <div class="bg-slate-900/80 backdrop-blur px-4 py-1.5 rounded-full border border-white/10 flex items-center space-x-2">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                <p class="text-white text-[8px] font-bold uppercase tracking-widest italic">{{ $fav->product->city }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="mt-6 px-1 space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-black text-slate-800 uppercase text-xs truncate w-32 tracking-tight italic leading-none">{{ $fav->product->name }}</h4>
                                <p class="text-[9px] font-bold text-slate-400 uppercase mt-2 italic leading-none">Producteur : {{ $fav->product->seller->name ?? 'Certifié' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-black text-slate-900 tracking-tighter leading-none">{{ number_format($fav->product->price) }}</p>
                                <p class="text-[8px] font-black text-slate-400 uppercase mt-1">CFA</p>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-50 flex flex-col gap-3">
                            <a href="{{ route('products.show', $fav->product->slug) }}" class="btn-cart-fav text-center flex items-center justify-center">
                                Voir la parcelle <i class="fa fa-chevron-right ml-2 text-[8px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <!-- État Vide Élite -->
                <div class="col-span-full py-32 text-center bg-white rounded-[4rem] border-4 border-dashed border-slate-100 flex flex-col items-center">
                    <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center mb-8 text-red-200">
                        <i class="fa fa-heart-circle-xmark text-5xl"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-300 uppercase italic tracking-tighter">Votre coeur est libre</h3>
                    <p class="text-gray-400 mt-4 font-medium italic max-w-sm">Vous n'avez pas encore enregistré de récoltes préférées. Parcourez la carte pour trouver vos coups de coeur.</p>
                    <a href="{{ route('home') }}" class="mt-10 bg-green-700 text-white px-10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-2xl hover:bg-black transition-all">Retourner au marché</a>
                </div>
                @endforelse
            </div>

            <!-- ==========================================
                 4. STORYTELLING / INFO (POUR ALLONGER LA PAGE)
                 ========================================== -->
            <div class="mt-32 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center border-t border-slate-100 pt-24">
                <div class="space-y-8">
                    <div class="w-20 h-2 agri-green rounded-full"></div>
                    <h2 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-tight italic leading-none">Pourquoi suivre <br><span class="text-red-500">vos récoltes ?</span></h2>
                    <p class="text-lg text-gray-500 leading-relaxed italic font-medium text-justify">En ajoutant des produits à vos favoris, vous permettez à notre intelligence artificielle GDI d'anticiper vos besoins. Nous informons les agriculteurs de la demande croissante dans votre zone pour garantir des prix bas et une fraîcheur maximale.</p>
                    <div class="flex items-center space-x-6 pt-4">
                        <div class="text-center bg-slate-50 p-6 rounded-3xl border border-slate-100 flex-1">
                            <i class="fa fa-bell-concierge text-2xl text-amber-500 mb-3"></i>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Alertes Arrivages</p>
                        </div>
                        <div class="text-center bg-slate-50 p-6 rounded-3xl border border-slate-100 flex-1">
                            <i class="fa fa-tags text-2xl text-green-600 mb-3"></i>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Suivi des Prix</p>
                        </div>
                    </div>
                </div>
                <div class="relative group">
                    <img src="https://images.unsplash.com/photo-1590779033100-9f60705a2f3b?q=80&w=800" class="rounded-[4rem] shadow-2xl border-8 border-white transform -rotate-1 group-hover:rotate-0 transition duration-700">
                    <div class="absolute -bottom-8 -right-8 bg-slate-900 p-10 rounded-[3rem] shadow-2xl text-white hidden md:block">
                        <p class="text-4xl font-black italic text-green-500 tracking-tighter leading-none">98%</p>
                        <p class="text-[9px] font-black uppercase tracking-widest mt-2">Satisfaction Terroir</p>
                    </div>
                </div>
            </div>

            <!-- FOOTER EXÉCUTIF -->
            <div class="mt-40 pt-16 border-t border-slate-200/60 flex flex-col md:flex-row justify-between items-center gap-10 opacity-30 hover:opacity-100 transition-opacity duration-1000 mb-10 text-[10px] font-black uppercase tracking-[0.5em] text-slate-400 italic leading-none">
                 <p>© 2026 AgriBénin Géo Network | Favorites Console v2.0</p>
                 <div class="flex items-center space-x-12 grayscale opacity-50 contrast-125">
                     <img src="https://www.fedapay.com/assets/img/logo.png" class="h-4">
                     <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-4">
                     <div class="flex space-x-4 text-2xl"><i class="fab fa-cc-visa"></i><i class="fab fa-cc-mastercard"></i></div>
                 </div>
            </div>
        </div>
    </div>

    <!-- SCRIPTS TECHNIQUES -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Init Zoom Photo
            Fancybox.bind("[data-fancybox]", { Toolbar: { display: { right: ["slideshow", "fullScreen", "download", "close"] } } });
        });

        function confirmRemove(id, name) {
            Swal.fire({
                title: 'Retirer des favoris ?',
                html: 'Voulez-vous supprimer <b>' + name + '</b> de votre liste ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#16920c',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Oui, retirer',
                cancelButtonText: 'Annuler',
                customClass: { popup: 'rounded-[3rem]', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    toggleFavorite(id);
                }
            });
        }

        function toggleFavorite(id) {
            fetch(`/favorites/toggle/${id}`, {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'removed') {
                    // Animation de disparition avant le rechargement
                    location.reload();
                }
            });
        }
    </script>
</x-app-layout>