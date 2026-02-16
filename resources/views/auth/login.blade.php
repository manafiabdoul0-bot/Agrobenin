<x-guest-layout>
    <header class="mb-12 text-center">
        <h2 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">Accès <span class="text-green-600">Sentinel</span></h2>
        <p class="text-slate-400 font-bold uppercase text-[9px] tracking-[0.2em] mt-4 italic">Vérification des accès au réseau</p>
    </header>

    <form method="POST" action="{{ route('login') }}" class="space-y-8">
        @csrf
        
        <div class="space-y-2 group relative">
            <label class="text-[10px] font-black uppercase text-slate-400 ml-3 italic">Identifiant réseau</label>
            <div class="relative">
                <div class="icon-container"><i class="fa fa-at"></i></div>
                <input type="email" name="email" required autofocus class="input-trusty" placeholder="votre@email.bj">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="space-y-2 group relative">
            <div class="flex justify-between items-center px-2">
                <label class="text-[10px] font-black uppercase text-slate-400 italic">Code secret</label>
                <a href="{{ route('password.request') }}" class="text-[9px] font-bold text-amber-600 uppercase">Oublié ?</a>
            </div>
            <div class="relative">
                <div class="icon-container"><i class="fa fa-key"></i></div>
                <input type="password" name="password" required class="input-trusty" placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="btn-elite shadow-slate-200">
            Ouvrir la session <i class="fa fa-lock-open ml-2 text-[10px]"></i>
        </button>
    </form>

    <div class="mt-14 pt-8 border-t border-slate-100 text-center">
        <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-4">Besoin d'un accès certifié ?</p>
        <a href="{{ route('register') }}" class="text-green-600 font-black text-[10px] uppercase tracking-widest hover:underline">S'inscrire maintenant</a>
    </div>
</x-guest-layout>