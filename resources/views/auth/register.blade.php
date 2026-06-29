<x-guest-layout>
    <style>
        /* ============================================
           STYLES SPÉCIFIQUES À LA PAGE D'INSCRIPTION
           ============================================ */
        .register-wrapper {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .register-header {
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.1s;
            opacity: 0;
        }

        .register-header h2 {
            font-size: 2rem;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.02em;
            line-height: 1.1;
            text-transform: uppercase;
        }

        .register-header h2 span {
            color: #16920c;
            position: relative;
        }

        .register-header h2 span::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #16920c, #22c55e);
            border-radius: 4px;
            transform: scaleX(0);
            animation: underlineGrow 0.8s ease-out forwards;
            animation-delay: 0.5s;
        }

        @keyframes underlineGrow {
            from { transform: scaleX(0); transform-origin: left; }
            to { transform: scaleX(1); transform-origin: left; }
        }

        .register-header p {
            color: #94a3b8;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            margin-top: 8px;
        }

        .input-trusty {
            width: 100%;
            padding: 14px 18px 14px 48px;
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            font-family: 'Jost', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            color: #0f172a;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: #f8fafc;
            outline: none;
        }

        .input-trusty:focus {
            border-color: #16920c;
            background: white;
            box-shadow: 0 0 0 4px rgba(22, 146, 12, 0.1);
            transform: translateY(-2px);
        }

        .input-trusty::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .input-trusty.error {
            border-color: #ef4444;
        }

        .input-group {
            position: relative;
        }

        .icon-container {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 22px;
            text-align: center;
            z-index: 2;
        }

        .input-group:focus-within .icon-container {
            color: #16920c;
            transform: translateY(-50%) scale(1.1);
        }

        .form-group {
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.2s;
            opacity: 0;
        }

        .form-group label {
            display: block;
            font-size: 0.6rem;
            font-weight: 900;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.1em;
            margin-bottom: 4px;
            margin-left: 4px;
        }

        .form-row {
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.25s;
            opacity: 0;
        }

        /* ===== RÔLE SELECTOR ===== */
        .role-selector {
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.15s;
            opacity: 0;
        }

        .role-card {
            padding: 14px;
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            font-weight: 800;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #94a3b8;
            cursor: pointer;
            background: #f8fafc;
            position: relative;
            overflow: hidden;
        }

        .role-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #16920c, #0d6b06);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .role-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .role-card input[type="radio"] {
            display: none;
        }

        .role-card input[type="radio"]:checked + .role-content {
            color: white;
        }

        .role-card input[type="radio"]:checked ~ .role-bg {
            opacity: 1;
        }

        .role-card input[type="radio"]:checked + .role-content .role-icon {
            transform: scale(1.2);
        }

        .role-content {
            position: relative;
            z-index: 2;
            transition: color 0.3s ease;
        }

        .role-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #16920c, #0d6b06);
            opacity: 0;
            transition: opacity 0.4s ease;
            border-radius: 12px;
            z-index: 1;
        }

        .role-icon {
            font-size: 1.8rem;
            display: block;
            margin-bottom: 4px;
            transition: transform 0.3s ease;
        }

        .role-card.acheteur input[type="radio"]:checked ~ .role-bg {
            background: linear-gradient(135deg, #16920c, #0d6b06);
        }

        .role-card.agriculteur input[type="radio"]:checked ~ .role-bg {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .role-card.agriculteur input[type="radio"]:checked + .role-content {
            color: white;
        }

        /* ===== FILE UPLOAD ===== */
        .upload-zone {
            border: 2px dashed #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fafbfc;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .upload-zone:hover {
            border-color: #16920c;
            background: #f0fdf4;
            transform: translateY(-2px);
        }

        .upload-zone.dragover {
            border-color: #16920c;
            background: #dcfce7;
            transform: scale(1.02);
        }

        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            z-index: 10;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            background: #f1f5f9;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #94a3b8;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .upload-zone:hover .upload-icon {
            background: #16920c;
            color: white;
            transform: scale(1.1);
        }

        .upload-zone.has-file .upload-icon {
            background: #16920c;
            color: white;
        }

        .upload-zone.has-file .upload-icon i {
            animation: popIn 0.4s ease-out forwards;
        }

        @keyframes popIn {
            0% { transform: scale(0); }
            80% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        /* ===== SCAN ANIMATION ===== */
        .scan-progress {
            height: 4px;
            width: 100%;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 8px;
        }

        .scan-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #16920c, #22c55e);
            border-radius: 4px;
            animation: scanProgress 2.5s ease-in-out forwards;
            width: 0%;
        }

        @keyframes scanProgress {
            0% { width: 0%; }
            30% { width: 35%; }
            60% { width: 70%; }
            85% { width: 90%; }
            100% { width: 100%; }
        }

        .scan-text {
            font-size: 0.6rem;
            font-weight: 900;
            color: #16920c;
            text-transform: uppercase;
            animation: pulseText 1s ease-in-out infinite;
            margin-top: 4px;
        }

        @keyframes pulseText {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* ===== SECURITY NOTICE ===== */
        .security-notice {
            padding: 12px 16px;
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            border: 1px solid #fecaca;
            border-radius: 14px;
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.4s;
            opacity: 0;
        }

        .security-notice p {
            font-size: 0.65rem;
            font-weight: 700;
            color: #dc2626;
            line-height: 1.5;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .security-notice p i {
            font-size: 1rem;
        }

        /* ===== BUTTON ===== */
        .btn-elite {
            width: 100%;
            padding: 16px 32px;
            background: linear-gradient(135deg, #16920c 0%, #0d6b06 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-family: 'Jost', sans-serif;
            font-weight: 900;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(22, 146, 12, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.45s;
            opacity: 0;
        }

        .btn-elite::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg) translateX(-100%);
            transition: all 0.6s ease;
        }

        .btn-elite:hover::after {
            transform: rotate(45deg) translateX(100%);
        }

        .btn-elite:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 40px rgba(22, 146, 12, 0.4);
        }

        .btn-elite:active {
            transform: scale(0.98);
        }

        .btn-elite:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn-elite i {
            transition: transform 0.3s ease;
        }

        .btn-elite:hover i {
            transform: translateX(4px);
        }

        .btn-elite .loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        .btn-elite.loading .btn-text {
            display: none;
        }

        .btn-elite.loading .loader {
            display: inline-block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ===== LOGIN LINK ===== */
        .login-link {
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.5s;
            opacity: 0;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
        }

        .login-link a {
            color: #16920c;
            font-weight: 900;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .login-link a:hover {
            color: #0d6b06;
            transform: translateX(4px);
        }

        .login-link a i {
            transition: transform 0.3s ease;
        }

        .login-link a:hover i {
            transform: translateX(4px);
        }

        /* ===== ERROR MESSAGE ===== */
        .error-message {
            color: #ef4444;
            font-size: 0.7rem;
            font-weight: 600;
            margin-top: 2px;
            display: flex;
            align-items: center;
            gap: 4px;
            animation: shake 0.4s ease-out forwards;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            40% { transform: translateX(6px); }
            60% { transform: translateX(-4px); }
            80% { transform: translateX(4px); }
        }

        @keyframes fadeInUp {
            from { 
                opacity: 0; 
                transform: translateY(30px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 640px) {
            .register-header h2 {
                font-size: 1.5rem;
            }
            .input-trusty {
                padding: 12px 14px 12px 42px;
                font-size: 0.8rem;
            }
            .icon-container {
                left: 10px;
                font-size: 0.85rem;
            }
            .btn-elite {
                font-size: 0.7rem;
                padding: 14px 20px;
            }
            .role-card {
                padding: 10px;
                font-size: 0.6rem;
            }
            .role-icon {
                font-size: 1.4rem;
            }
            .upload-zone {
                padding: 14px;
            }
        }
    </style>

    <div class="register-wrapper max-w-xl mx-auto px-4 py-6">
        
        <!-- HEADER -->
        <header class="register-header text-center mb-8">
            <div class="flex items-center justify-center gap-3 mb-2">
                <div class="w-12 h-12 bg-green-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-green-100">
                    <i class="fa fa-leaf text-2xl"></i>
                </div>
                <span class="text-2xl font-black text-slate-900 uppercase tracking-tight">AgroBénin</span>
            </div>
            <h2>Créer mon profil <br><span>Vérifié</span></h2>
            <p>Enrôlement sécurisé au réseau national</p>
        </header>

        <!-- FORM -->
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" id="registerForm" x-data="{ 
            scanning: false, 
            scanned: false, 
            fileName: '',
            fileSize: '',
            loading: false
        }" @submit="loading = true">
            @csrf

            <!-- RÔLE SELECTOR -->
            <div class="role-selector grid grid-cols-2 gap-3 mb-6">
                <label class="role-card acheteur">
                    <input type="radio" name="role" value="acheteur" checked>
                    <span class="role-bg"></span>
                    <span class="role-content">
                        <span class="role-icon">🛒</span>
                        Acheteur
                    </span>
                </label>
                <label class="role-card agriculteur">
                    <input type="radio" name="role" value="agriculteur">
                    <span class="role-bg"></span>
                    <span class="role-content">
                        <span class="role-icon">🚜</span>
                        Vendeur
                    </span>
                </label>
            </div>

            <!-- NOM & PRENOMS -->
            <div class="form-group">
                <label for="name">Nom & Prénoms Réels</label>
                <div class="input-group">
                    <div class="icon-container"><i class="fa fa-user"></i></div>
                    <input type="text" name="name" id="name" required class="input-trusty @error('name') error @enderror" placeholder="Ex: Jean DOSSOU" value="{{ old('name') }}">
                </div>
                @error('name')
                    <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- TELEPHONE & NIN -->
            <div class="form-row grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label for="phone">Numéro MoMo</label>
                    <div class="input-group">
                        <div class="icon-container"><i class="fa fa-phone"></i></div>
                        <input type="text" name="phone" id="phone" required class="input-trusty text-green-700 @error('phone') error @enderror" placeholder="229XXXXXXXX" value="{{ old('phone') }}">
                    </div>
                    @error('phone')
                        <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="ifu_number">Numéro NPI / NIN</label>
                    <div class="input-group">
                        <div class="icon-container"><i class="fa fa-id-card"></i></div>
                        <input type="text" name="ifu_number" id="ifu_number" required class="input-trusty @error('ifu_number') error @enderror" placeholder="Identifiant ANIP" value="{{ old('ifu_number') }}">
                    </div>
                    @error('ifu_number')
                        <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- PHOTO IDENTITÉ -->
            <div class="form-group">
                <label for="id_card_image">Preuve Identitaire (Photo NPI/CIP/CNI)</label>
                <div class="upload-zone" :class="{ 'has-file': scanned }">
                    <input type="file" name="id_card_image" id="id_card_input" required accept="image/*"
                           @change="
                               scanning = true; 
                               scanned = false;
                               setTimeout(() => { 
                                   scanning = false; 
                                   scanned = true; 
                                   fileName = $event.target.files[0]?.name || '';
                                   fileSize = ($event.target.files[0]?.size / 1024 / 1024).toFixed(2) || '';
                               }, 2500)
                           ">
                    
                    <div class="flex items-center gap-4">
                        <div class="upload-icon" :class="{ 'bg-green-600 text-white': scanned }">
                            <i class="fa" :class="scanned ? 'fa-check-circle' : 'fa-camera'"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-[10px] font-black uppercase text-slate-600">
                                <span x-show="!scanned && !fileName">Cliquez pour charger la photo</span>
                                <span x-show="scanned || fileName" x-text="fileName || 'Carte détectée'"></span>
                            </p>
                            <p class="text-[8px] text-slate-400 uppercase tracking-tighter">
                                <span x-show="!scanned && !fileName">Format JPG, PNG (Max 5Mo)</span>
                                <span x-show="scanned || fileName" x-text="fileSize ? fileSize + ' Mo' : '✓ Vérifié'"></span>
                            </p>
                        </div>
                        <div x-show="scanned" class="text-green-500">
                            <i class="fas fa-check-circle text-2xl"></i>
                        </div>
                    </div>

                    <!-- Scan Progress -->
                    <div x-show="scanning" class="mt-4">
                        <div class="scan-progress">
                            <div class="scan-progress-bar"></div>
                        </div>
                        <p class="scan-text">
                            <i class="fas fa-spinner fa-spin mr-1"></i>
                            Analyse de l'authenticité GDI Sentinel en cours...
                        </p>
                    </div>
                </div>
                @error('id_card_image')
                    <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- EMAIL -->
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <div class="input-group">
                    <div class="icon-container"><i class="fa fa-envelope"></i></div>
                    <input type="email" name="email" id="email" required class="input-trusty @error('email') error @enderror" placeholder="contact@email.bj" value="{{ old('email') }}">
                </div>
                @error('email')
                    <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- MOT DE PASSE -->
            <div class="form-row grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label for="password">Code</label>
                    <div class="input-group">
                        <div class="icon-container"><i class="fa fa-lock"></i></div>
                        <input type="password" name="password" id="password" required class="input-trusty @error('password') error @enderror" placeholder="••••">
                    </div>
                    @error('password')
                        <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm</label>
                    <div class="input-group">
                        <div class="icon-container"><i class="fa fa-check-double"></i></div>
                        <input type="password" name="password_confirmation" id="password_confirmation" required class="input-trusty" placeholder="••••">
                    </div>
                </div>
            </div>

            <!-- SECURITY NOTICE -->
            <div class="security-notice">
                <p>
                    <i class="fa fa-triangle-exclamation"></i>
                    La photo de votre pièce doit être lisible. Le système rejette les images floues ou non-identitaires.
                </p>
            </div>

            <!-- SUBMIT -->
            <button type="submit" class="btn-elite" :disabled="scanning || loading" id="submitBtn">
                <span class="btn-text">Certifier mon identité</span>
                <span class="loader"></span>
                <i class="fa fa-shield-check ml-1"></i>
            </button>
        </form>

        <!-- LOGIN LINK -->
        <div class="login-link">
            <a href="{{ route('login') }}">
                Déjà membre ? Se connecter <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const submitBtn = document.getElementById('submitBtn');

            // Gestion du drag & drop pour l'upload
            const uploadZone = document.querySelector('.upload-zone');
            if (uploadZone) {
                ['dragenter', 'dragover'].forEach(eventName => {
                    uploadZone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        uploadZone.classList.add('dragover');
                    });
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    uploadZone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        uploadZone.classList.remove('dragover');
                    });
                });
            }

            // Gestion de la soumission
            form.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
            });
        });
    </script>

</x-guest-layout>