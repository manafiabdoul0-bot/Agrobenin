<x-guest-layout>
    <style>
        /* ============================================
           STYLES SPÉCIFIQUES À LA PAGE DE CONNEXION
           ============================================ */
        .login-wrapper {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .login-header {
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.1s;
            opacity: 0;
        }

        .login-header h2 {
            font-size: 2.5rem;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.02em;
            line-height: 1.1;
            text-transform: uppercase;
        }

        .login-header h2 span {
            color: #16920c;
            position: relative;
        }

        .login-header h2 span::after {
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

        .login-header p {
            color: #94a3b8;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            margin-top: 8px;
        }

        .input-trusty {
            width: 100%;
            padding: 16px 20px 16px 56px;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            font-family: 'Jost', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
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
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 24px;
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
            font-size: 0.65rem;
            font-weight: 900;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.1em;
            margin-bottom: 6px;
            margin-left: 4px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 4px;
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.3s;
            opacity: 0;
        }

        .form-options label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
        }

        .form-options label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #16920c;
            border-radius: 4px;
            cursor: pointer;
        }

        .form-options a {
            color: #16920c;
            font-weight: 700;
            font-size: 0.8rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .form-options a:hover {
            color: #0d6b06;
            transform: translateX(2px);
        }

        .btn-elite {
            width: 100%;
            padding: 16px 32px;
            background: linear-gradient(135deg, #16920c 0%, #0d6b06 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-family: 'Jost', sans-serif;
            font-weight: 900;
            font-size: 0.85rem;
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
            animation-delay: 0.4s;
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

        .btn-elite i {
            transition: transform 0.3s ease;
        }

        .btn-elite:hover i {
            transform: translateX(4px);
        }

        /* ===== SEPARATEUR ===== */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 24px 0;
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.45s;
            opacity: 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
        }

        .divider span {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 0.1em;
            white-space: nowrap;
            padding: 0 8px;
        }

        /* ===== BOUTONS SOCIAUX ===== */
        .social-login {
            display: flex;
            flex-direction: column;
            gap: 10px;
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.5s;
            opacity: 0;
        }

        .social-btn {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            font-family: 'Jost', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: white;
            color: #1e293b;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .social-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border-color: #cbd5e1;
        }

        .social-btn:active {
            transform: scale(0.98);
        }

        .social-btn .social-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
            flex-shrink: 0;
        }

        .social-btn .social-icon.whatsapp { background: #25D366; }
        .social-btn .social-icon.facebook { background: #1877F2; }
        .social-btn .social-icon.google { background: #DB4437; }

        .social-btn.whatsapp:hover { border-color: #25D366; }
        .social-btn.whatsapp:hover .social-icon.whatsapp { box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4); }

        .social-btn.facebook:hover { border-color: #1877F2; }
        .social-btn.facebook:hover .social-icon.facebook { box-shadow: 0 4px 15px rgba(24, 119, 242, 0.4); }

        .social-btn.google:hover { border-color: #DB4437; }
        .social-btn.google:hover .social-icon.google { box-shadow: 0 4px 15px rgba(219, 68, 55, 0.4); }

        .social-btn .social-text {
            flex: 1;
            text-align: center;
        }

        /* ===== REGISTER LINK ===== */
        .register-link {
            animation: fadeInUp 0.8s ease-out forwards;
            animation-delay: 0.55s;
            opacity: 0;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
        }

        .register-link p {
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            color: #cbd5e1;
            letter-spacing: 0.15em;
            margin-bottom: 8px;
        }

        .register-link a {
            color: #16920c;
            font-weight: 900;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .register-link a:hover {
            color: #0d6b06;
            transform: translateX(4px);
        }

        .register-link a i {
            transition: transform 0.3s ease;
        }

        .register-link a:hover i {
            transform: translateX(4px);
        }

        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 4px;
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

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .pulse {
            animation: pulse 2s ease-in-out infinite;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 640px) {
            .login-header h2 {
                font-size: 1.8rem;
            }
            .input-trusty {
                padding: 14px 16px 14px 48px;
                font-size: 0.85rem;
            }
            .icon-container {
                left: 12px;
                font-size: 0.9rem;
            }
            .btn-elite {
                font-size: 0.75rem;
                padding: 14px 24px;
            }
            .form-options {
                flex-direction: column;
                gap: 8px;
                align-items: flex-start;
            }
            .social-btn {
                font-size: 0.8rem;
                padding: 12px 16px;
            }
            .social-btn .social-text {
                font-size: 0.75rem;
            }
        }

        /* ============================================
           LOADER DE SUBMISSION
           ============================================ */
        .btn-elite.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .btn-elite.loading .btn-text {
            display: none;
        }

        .btn-elite.loading .loader {
            display: inline-block;
        }

        .loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    <div class="login-wrapper max-w-md mx-auto px-4 py-8">
        
        <!-- HEADER -->
        <header class="login-header text-center mb-10">
            <div class="flex items-center justify-center gap-3 mb-2">
                <div class="w-12 h-12 bg-green-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-green-100">
                    <i class="fa fa-leaf text-2xl"></i>
                </div>
                <span class="text-2xl font-black text-slate-900 uppercase tracking-tight">AgroBénin</span>
            </div>
            <h2>Accès <span>Sentinel</span></h2>
            <p>Vérification des accès au réseau</p>
        </header>

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            <!-- Email -->
            <div class="form-group">
                <label for="email">Identifiant réseau</label>
                <div class="input-group">
                    <div class="icon-container"><i class="fa fa-at"></i></div>
                    <input type="email" name="email" id="email" required autofocus 
                           class="input-trusty @error('email') error @enderror" 
                           placeholder="votre@email.bj" value="{{ old('email') }}">
                </div>
                @error('email')
                    <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <div class="flex justify-between items-center px-1">
                    <label for="password">Code secret</label>
                    <a href="{{ route('password.request') }}" class="text-[10px] font-bold text-amber-600 uppercase hover:text-amber-700 transition flex items-center gap-1">
                        <i class="fas fa-key"></i> Oublié ?
                    </a>
                </div>
                <div class="input-group">
                    <div class="icon-container"><i class="fa fa-key"></i></div>
                    <input type="password" name="password" id="password" required 
                           class="input-trusty @error('password') error @enderror" 
                           placeholder="••••••••">
                </div>
                @error('password')
                    <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <!-- Options -->
            <div class="form-options">
                <label>
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Se souvenir de moi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        <i class="fas fa-chevron-right text-[8px]"></i> Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-elite" id="submitBtn">
                <span class="btn-text">Ouvrir la session</span>
                <span class="loader"></span>
                <i class="fa fa-lock-open text-xs"></i>
            </button>
        </form>

        <!-- ===== SEPARATEUR ===== -->
        <div class="divider">
            <span>Ou continuer avec</span>
        </div>

        <!-- ===== BOUTONS SOCIAUX ===== -->
        <div class="social-login">
            <!-- WhatsApp -->
            <a href="#" class="social-btn whatsapp" onclick="socialLogin('whatsapp')">
                <div class="social-icon whatsapp"><i class="fab fa-whatsapp"></i></div>
                <span class="social-text">Se connecter avec WhatsApp</span>
                <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
            </a>

            <!-- Facebook -->
            <a href="#" class="social-btn facebook" onclick="socialLogin('facebook')">
                <div class="social-icon facebook"><i class="fab fa-facebook-f"></i></div>
                <span class="social-text">Se connecter avec Facebook</span>
                <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
            </a>

            <!-- Google -->
            <a href="#" class="social-btn google" onclick="socialLogin('google')">
                <div class="social-icon google"><i class="fab fa-google"></i></div>
                <span class="social-text">Se connecter avec Google</span>
                <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
            </a>
        </div>

        <!-- Register Link -->
        <div class="register-link">
            <p>Besoin d'un accès certifié ?</p>
            <a href="{{ route('register') }}">
                S'inscrire maintenant <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');

            form.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
            });
        });

        // Fonction pour la connexion sociale
        function socialLogin(provider) {
            // Afficher une notification
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%) translateY(100px);
                background: #0f172a;
                color: white;
                padding: 16px 32px;
                border-radius: 16px;
                font-family: 'Jost', sans-serif;
                font-weight: 700;
                font-size: 0.9rem;
                box-shadow: 0 20px 60px rgba(0,0,0,0.2);
                z-index: 9999;
                transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                display: flex;
                align-items: center;
                gap: 12px;
            `;
            
            const icons = {
                whatsapp: 'fab fa-whatsapp',
                facebook: 'fab fa-facebook-f',
                google: 'fab fa-google'
            };
            
            const names = {
                whatsapp: 'WhatsApp',
                facebook: 'Facebook',
                google: 'Google'
            };
            
            toast.innerHTML = `
                <span style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,0.1);font-size:1.2rem;">
                    <i class="${icons[provider]}"></i>
                </span>
                <span>Connexion via ${names[provider]} en cours...</span>
                <span style="display:inline-block;width:20px;height:20px;border:3px solid rgba(255,255,255,0.2);border-top-color:white;border-radius:50%;animation:spin 0.8s linear infinite;"></span>
            `;
            
            document.body.appendChild(toast);
            
            // Animer l'entrée
            setTimeout(() => {
                toast.style.transform = 'translateX(-50%) translateY(0)';
            }, 100);
            
            // Simuler la redirection
            setTimeout(() => {
                toast.innerHTML = `
                    <span style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:10px;background:rgba(34,197,94,0.2);font-size:1.2rem;color:#22c55e;">
                        <i class="fas fa-check-circle"></i>
                    </span>
                    <span>Connexion via ${names[provider]} réussie !</span>
                `;
                
                setTimeout(() => {
                    toast.style.transform = 'translateX(-50%) translateY(100px)';
                    setTimeout(() => {
                        toast.remove();
                    }, 500);
                }, 1500);
            }, 2000);
        }

        // Ajouter l'animation spin au document
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    </script>

</x-guest-layout>