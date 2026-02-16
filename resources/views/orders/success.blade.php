<x-app-layout>
    <div class="py-20 bg-white min-h-screen flex items-center justify-center">
        <div class="max-w-2xl w-full text-center px-6">
            <!-- Animation de succès -->
            <div class="w-32 h-32 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-10 shadow-2xl shadow-green-100">
                <i class="fa fa-check text-5xl animate-bounce"></i>
            </div>

            <h1 class="text-5xl font-black text-slate-900 uppercase italic tracking-tighter mb-6">Paiement Réussi !</h1>
            <p class="text-xl text-gray-500 font-medium italic mb-12">Félicitations, votre commande a été transmise aux agriculteurs. Grâce à la géolocalisation, les livreurs sont déjà en route vers les champs.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('orders.my_purchases') }}" class="bg-gray-900 text-white py-5 rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-green-700 transition shadow-xl">
                    Suivre mes colis <i class="fa fa-map-marker-alt ml-2"></i>
                </a>
                <a href="{{ route('home') }}" class="bg-slate-100 text-slate-600 py-5 rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-slate-200 transition">
                    Retour au marché
                </a>
            </div>
            
            <p class="mt-16 text-[10px] font-black text-gray-300 uppercase tracking-[0.4em]">Merci de soutenir l'économie locale béninoise</p>
        </div>
    </div>
</x-app-layout>