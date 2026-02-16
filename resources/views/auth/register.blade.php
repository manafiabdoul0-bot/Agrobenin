<x-guest-layout>
    <header class="mb-10">
        <h2 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">Créer mon profil <br><span class="text-green-600">Vérifié</span></h2>
        <p class="text-slate-400 font-bold uppercase text-[9px] tracking-[0.2em] mt-4 italic">Enrôlement sécurisé au réseau national</p>
    </header>

    <!-- AJOUT DE enctype POUR LES IMAGES -->
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5" x-data="{ scanning: false, scanned: false }">
        @csrf

        <!-- RÔLE -->
        <div class="grid grid-cols-2 gap-4 mb-8">
            <label class="relative cursor-pointer">
                <input type="radio" name="role" value="acheteur" class="peer sr-only" checked>
                <div class="p-3 border-2 border-slate-100 rounded-xl peer-checked:border-green-600 peer-checked:bg-green-50 transition text-center font-black text-[10px] uppercase text-slate-400 peer-checked:text-green-600">
                    🛒 Acheteur
                </div>
            </label>
            <label class="relative cursor-pointer">
                <input type="radio" name="role" value="agriculteur" class="peer sr-only">
                <div class="p-3 border-2 border-slate-100 rounded-xl peer-checked:border-amber-500 peer-checked:bg-amber-50 transition text-center font-black text-[10px] uppercase text-slate-400 peer-checked:text-amber-500">
                    🚜 Vendeur
                </div>
            </label>
        </div>

        <!-- NOM & PRENOMS -->
        <div class="space-y-1 group relative">
            <label class="text-[9px] font-black uppercase text-slate-400 ml-2">Nom & Prénoms Réels</label>
            <div class="relative">
                <div class="icon-container"><i class="fa fa-user"></i></div>
                <input type="text" name="name" required class="input-trusty" placeholder="Ex: Jean DOSSOU">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- TELEPHONE MOMO -->
            <div class="space-y-1 group relative">
                <label class="text-[9px] font-black uppercase text-slate-400 ml-2">Numéro MoMo</label>
                <div class="relative">
                    <div class="icon-container"><i class="fa fa-phone"></i></div>
                    <input type="text" name="phone" required class="input-trusty text-green-700" placeholder="229XXXXXXXX">
                </div>
            </div>

            <!-- NIN / IFU -->
            <div class="space-y-1 group relative">
                <label class="text-[9px] font-black uppercase text-slate-400 ml-2">Numéro NPI / NIN</label>
                <div class="relative">
                    <div class="icon-container"><i class="fa fa-id-card"></i></div>
                    <input type="text" name="ifu_number" required class="input-trusty" placeholder="Identifiant ANIP">
                </div>
            </div>
        </div>

        <!-- CHAMP PHOTO IDENTITÉ (NEW) -->
        <div class="space-y-2 group relative">
            <label class="text-[9px] font-black uppercase text-slate-400 ml-2 italic">Preuve Identitaire (Photo NPI/CIP/CNI)</label>
            <div class="relative border-2 border-dashed border-slate-200 rounded-2xl p-4 transition hover:border-green-400 bg-slate-50/50">
                <input type="file" name="id_card_image" id="id_card_input" required accept="image/*"
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                       @change="scanning = true; setTimeout(() => { scanning = false; scanned = true }, 2500)">
                
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm text-slate-400" :class="scanned ? 'text-green-500' : ''">
                        <i class="fa" :class="scanned ? 'fa-check-circle' : 'fa-camera'"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase text-slate-600" x-text="scanned ? 'Carte détectée' : 'Cliquez pour charger la photo'"></p>
                        <p class="text-[8px] text-slate-400 uppercase tracking-tighter">Format JPG, PNG (Max 5Mo)</p>
                    </div>
                </div>

                <!-- Simulation Scan GDI -->
                <div x-show="scanning" class="mt-4 space-y-2">
                    <div class="h-1 w-full bg-slate-200 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 animate-[progress_2s_ease-in-out]"></div>
                    </div>
                    <p class="text-[7px] font-black text-green-600 uppercase animate-pulse">Analyse de l'authenticité GDI Sentinel en cours...</p>
                </div>
            </div>
        </div>

        <!-- EMAIL -->
        <div class="space-y-1 group relative">
            <label class="text-[9px] font-black uppercase text-slate-400 ml-2">Adresse Email</label>
            <div class="relative">
                <div class="icon-container"><i class="fa fa-envelope"></i></div>
                <input type="email" name="email" required class="input-trusty" placeholder="contact@email.bj">
            </div>
        </div>

        <!-- MOT DE PASSE -->
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1 group relative">
                <label class="text-[9px] font-black uppercase text-slate-400 ml-2 leading-none">Code</label>
                <div class="relative">
                    <div class="icon-container"><i class="fa fa-lock"></i></div>
                    <input type="password" name="password" required class="input-trusty" placeholder="••••">
                </div>
            </div>
            <div class="space-y-1 group relative">
                <label class="text-[9px] font-black uppercase text-slate-400 ml-2 leading-none">Confirm</label>
                <div class="relative">
                    <div class="icon-container"><i class="fa fa-check-double"></i></div>
                    <input type="password" name="password_confirmation" required class="input-trusty" placeholder="••••">
                </div>
            </div>
        </div>

        <!-- CLAUSE SECURITE -->
        <div class="p-4 bg-red-50 border border-red-100 rounded-2xl italic">
            <p class="text-[9px] text-red-600 font-bold leading-relaxed uppercase">
                <i class="fa fa-triangle-exclamation mr-1"></i> La photo de votre pièce doit être lisible. Le système rejette les images floues ou non-identitaires.
            </p>
        </div>

        <button type="submit" class="btn-elite mt-4 shadow-green-100" :disabled="scanning">
            Certifier mon identité <i class="fa fa-shield-check ml-2"></i>
        </button>
    </form>

    <style>
        @keyframes progress { 0% { width: 0%; } 100% { width: 100%; } }
    </style>

    <div class="mt-8 text-center border-t pt-6 border-slate-100">
        <a href="{{ route('login') }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-green-600 transition">Déjà membre ? Se connecter</a>
    </div>
</x-guest-layout>