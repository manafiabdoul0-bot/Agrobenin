<footer class="bg-[#0f172a] text-white pt-24 pb-12 mt-20 border-t-8 border-green-600">
    <div class="container mx-auto px-4 md:px-6">
        
        <!-- Section Newsletter & Réseaux Sociaux -->
        <div class="bg-white rounded-[3rem] p-8 md:p-12 mb-24 flex flex-col lg:flex-row items-center justify-between shadow-2xl relative overflow-hidden group border border-gray-100">
            <div class="relative z-10 mb-8 lg:mb-0 text-center lg:text-left">
                <h3 class="text-3xl font-black uppercase italic tracking-tighter mb-2 leading-none text-slate-900 uppercase tracking-widest">Suivez l'aventure AgroBénin</h3>
                <p class="text-gray-400 font-bold uppercase text-[10px] tracking-[0.3em]">Nos actualités en direct des champs sur vos réseaux préférés.</p>
                
                <!-- BOUTONS RÉSEAUX SOCIAUX (TES LIENS) -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-4 mt-8">
                    <!-- Facebook (Ton lien) -->
                    <a href="https://www.facebook.com/profile.php?id=61586646751976" target="_blank" class="w-14 h-14 bg-blue-600 text-white flex items-center justify-center rounded-2xl hover:scale-110 transition shadow-xl shadow-blue-200">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <!-- TikTok (Ton lien) -->
                    <a href="https://www.tiktok.com/@ayanokodji24?_r=1&_t=ZS-93S4NoXeLII" target="_blank" class="w-14 h-14 bg-black text-white flex items-center justify-center rounded-2xl hover:scale-110 transition shadow-xl shadow-gray-400">
                        <i class="fab fa-tiktok text-xl"></i>
                    </a>
                    <!-- Instagram (Page d'accueil) -->
                    <a href="https://www.instagram.com" target="_blank" class="w-14 h-14 bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 text-white flex items-center justify-center rounded-2xl hover:scale-110 transition shadow-xl shadow-red-200">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <!-- LinkedIn (Page d'accueil) -->
                    <a href="https://www.linkedin.com" target="_blank" class="w-14 h-14 bg-[#0077b5] text-white flex items-center justify-center rounded-2xl hover:scale-110 transition shadow-xl shadow-blue-100">
                        <i class="fab fa-linkedin-in text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Formulaire Newsletter -->
            <form class="relative z-10 w-full lg:w-max flex flex-col sm:flex-row gap-3">
                <input type="email" placeholder="S'abonner à la Newsletter" class="w-full sm:w-72 px-6 py-4 rounded-2xl bg-gray-100 border-none text-slate-900 font-bold text-sm focus:ring-2 focus:ring-green-600 outline-none">
                <button class="bg-green-700 text-white px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-black transition-all shadow-xl active:scale-95">Envoyer</button>
            </form>
        </div>

        <!-- Colonnes du Footer -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-16 pb-24 border-b border-white/5">
            <!-- Branding -->
            <div class="space-y-8">
                <span class="text-4xl font-black agri-text tracking-tighter uppercase italic leading-none"><span class="text-white">Agro</span>Bénin</span>
                <p class="text-gray-400 text-sm leading-relaxed font-medium italic opacity-70">Révolutionner l'agriculture béninoise par la donnée GPS et le paiement mobile sécurisé. La technologie au service du terroir.</p>
                <div class="pt-4">
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.3em] mb-4">Certifié par :</p>
                    <div class="flex items-center space-x-6 opacity-30 grayscale hover:opacity-100 hover:grayscale-0 transition duration-500">
                        <img src="https://www.fedapay.com/assets/img/logo.png" class="h-5">
                        <img src="https://kkiapay.me/wp-content/uploads/2019/06/kkiapay-logo.png" class="h-5">
                    </div>
                </div>
            </div>

            <!-- Navigation Store -->
            <div>
                <h4 class="text-lg font-black mb-8 uppercase italic border-l-4 border-green-600 pl-4 tracking-widest leading-none">Le Marché</h4>
                <ul class="space-y-5 text-gray-400 text-[11px] font-black uppercase tracking-widest">
                    <li><a href="/" class="hover:text-green-500 transition">Accueil Boutique</a></li>
<li><a href="{{ route('page.wholesale') }}" class="hover:text-green-500 transition">Marché de Gros (B2B)</a></li>
                    <li><a href="{{ route('register') }}" class="text-amber-500 underline decoration-2 underline-offset-4 hover:text-white transition">Devenir Producteur</a></li>
                    <li><a href="{{ route('page.satellite') }}" class="hover:text-green-500 transition">Carte Satellite</a></li>
                </ul>
            </div>

            <!-- Support & Légal (BOUTONS PRO) -->
            <div>
                <h4 class="text-lg font-black mb-8 uppercase italic border-l-4 border-green-600 pl-4 tracking-widest leading-none">Aide & Légal</h4>
                <ul class="space-y-4">
                    <li>
                        <a href="{{ route('page.guide') }}" class="flex items-center p-3 rounded-xl bg-white/5 hover:bg-green-600 transition group border border-white/5">
                            <i class="fa fa-book-open agri-text group-hover:text-white mr-3"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest">Guide de traçabilité</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('page.legal') }}" class="flex items-center p-3 rounded-xl bg-white/5 hover:bg-white text-gray-400 hover:text-black transition group border border-white/5">
                            <i class="fa fa-balance-scale mr-3"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest">Mentions Légales</span>
                        </a>
                    </li>
                    <li><a href="{{ route('page.cgv') }}" class="text-[9px] font-black text-gray-500 hover:text-white transition uppercase tracking-[0.2em] ml-2">Conditions Générales</a></li>
                    <li><a href="{{ route('page.privacy') }}" class="text-[9px] font-black text-gray-500 hover:text-white transition uppercase tracking-[0.2em] ml-2">Confidentialité GPS</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="space-y-8">
                <h4 class="text-lg font-black mb-8 uppercase italic border-l-4 border-green-600 pl-4 tracking-widest leading-none font-bold">Siège Social</h4>
                <div class="space-y-6 text-gray-400 text-sm font-medium italic leading-relaxed">
                    <p class="flex items-start"><i class="fa fa-map-marker-alt agri-text mr-4 mt-1 text-xl"></i> Cotonou, Zone Industrielle, Bénin</p>
                    <p class="flex items-center font-black text-white text-lg"><i class="fa fa-phone agri-text mr-4 text-xl leading-none"></i> +(229) 01 45 20 78 76</p>
                    <p class="flex items-center font-bold text-gray-400"><i class="fa fa-envelope agri-text mr-4 text-xl leading-none"></i> manafiabdoul0@gmail.com</p>
                </div>
                <!-- App Badges -->
                <div class="pt-6 flex gap-3">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Google_Play_Store_badge_EN.svg/512px-Google_Play_Store_badge_EN.svg.png" class="h-8 cursor-pointer opacity-70 hover:opacity-100 transition bg-black rounded-md">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3c/Download_on_the_App_Store_Badge.svg/512px-Download_on_the_App_Store_Badge.svg.png" class="h-8 cursor-pointer opacity-70 hover:opacity-100 transition bg-black rounded-md">
                </div>
            </div>
        </div>

        <!-- Copyright final -->
        <div class="py-12 flex flex-col md:flex-row justify-between items-center gap-10">
            <p class="text-[10px] md:text-[11px] text-gray-500 font-black uppercase tracking-[0.4em] text-center md:text-left leading-relaxed">
                © 2026 AgroBénin .<br>Développé pour la valorisation numérique de l'agriculture.
            </p>
            <div class="flex items-center space-x-10 text-gray-600 text-3xl">
                <i class="fab fa-cc-visa hover:text-white transition cursor-pointer"></i>
                <i class="fab fa-cc-mastercard hover:text-white transition cursor-pointer"></i>
                <i class="fa fa-mobile-alt hover:text-white transition cursor-pointer"></i>
            </div>
        </div>
    </div>
</footer>