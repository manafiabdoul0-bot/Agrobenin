<!-- ===== FOOTER ===== -->
<footer class="bg-slate-900 text-white mt-16">
    <div class="container mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            
            <!-- Brand -->
            <div>
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                        <i class="fa fa-leaf text-xl"></i>
                    </div>
                    <span class="text-2xl font-black uppercase italic">AgroBénin</span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed font-medium">
                    Plateforme de vente directe entre agriculteurs et consommateurs au Bénin. Produits frais, traçabilité GPS et paiement sécurisé.
                </p>
                <div class="flex space-x-4 mt-6">
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-green-600 transition text-gray-300 hover:text-white">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-green-600 transition text-gray-300 hover:text-white">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-green-600 transition text-gray-300 hover:text-white">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-green-600 transition text-gray-300 hover:text-white">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- Liens rapides -->
            <div>
                <h4 class="text-sm font-black uppercase tracking-widest text-gray-400 mb-6">Liens utiles</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('page.guide') }}" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-book text-[10px] text-green-500"></i> Guide d'utilisation
                    </a></li>
                    <li><a href="{{ route('page.cgv') }}" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-file-contract text-[10px] text-green-500"></i> Conditions générales
                    </a></li>
                    <li><a href="{{ route('page.legal') }}" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-gavel text-[10px] text-green-500"></i> Mentions légales
                    </a></li>
                    <li><a href="{{ route('page.privacy') }}" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-shield-alt text-[10px] text-green-500"></i> Confidentialité
                    </a></li>
                    <li><a href="{{ route('page.about') }}" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-info-circle text-[10px] text-green-500"></i> À propos
                    </a></li>
                </ul>
            </div>

            <!-- Aide & Support -->
            <div>
                <h4 class="text-sm font-black uppercase tracking-widest text-gray-400 mb-6">Aide & Support</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('page.guide') }}#faq" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-question-circle text-[10px] text-amber-500"></i> FAQ
                    </a></li>
                    <li><a href="{{ route('page.contact') }}" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-headset text-[10px] text-green-500"></i> Contact
                    </a></li>
                    <li><a href="mailto:support@agrobenin.bj" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-envelope text-[10px] text-green-500"></i> Support
                    </a></li>
                    <li><a href="#" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fas fa-mobile-alt text-[10px] text-green-500"></i> Application mobile
                    </a></li>
                    <li><a href="https://wa.me/2290145207876" target="_blank" class="hover:text-green-400 transition flex items-center gap-2">
                        <i class="fab fa-whatsapp text-[10px] text-green-500"></i> WhatsApp
                    </a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-sm font-black uppercase tracking-widest text-gray-400 mb-6">Contact</h4>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-green-500">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Téléphone</p>
                            <p class="text-sm font-bold text-white">
                                <a href="tel:+2290145207876" class="hover:text-green-400 transition">+229 01 45 20 78 76</a>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-green-500">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="text-sm font-bold text-white">
                                <a href="mailto:contact@agrobenin.bj" class="hover:text-green-400 transition">contact@agrobenin.bj</a>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-green-500">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Adresse</p>
                            <p class="text-sm font-bold text-white">Cotonou, Bénin</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-green-500">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Horaires</p>
                            <p class="text-sm font-bold text-white">Lun-Ven, 8h-18h</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom -->
        <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-gray-500">
                © {{ date('Y') }} AgroBénin. Tous droits réservés.
            </p>
            <div class="flex items-center gap-6">
                <span class="text-xs text-gray-500">Paiements sécurisés</span>
                <div class="flex items-center gap-3 grayscale opacity-50 hover:opacity-100 transition">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/af/MTN_Logo.svg/800px-MTN_Logo.svg.png" class="h-6" alt="MTN">
                    <img src="https://www.moov-africa.bj/wp-content/uploads/2021/01/moov-africa-logo.png" class="h-6" alt="Moov">
                </div>
            </div>
        </div>
    </div>
</footer>