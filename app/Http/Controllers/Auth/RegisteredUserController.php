<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Afficher le formulaire d'inscription.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Gérer l'inscription (avec NPI et Image).
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validation stricte
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone'         => ['required', 'string', 'max:20'],
            'role'          => ['required', 'string', 'in:acheteur,agriculteur'],
            'ifu_number'    => ['required', 'string', 'min:10'], 
            'id_card_image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'], 
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Vérification GDI (Détection de la photo)
        if (!$this->detectIdentityCard($request->file('id_card_image'))) {
            return back()->withErrors(['id_card_image' => '❌ ÉCHEC GDI : Photo non conforme.'])->withInput();
        }

        // 3. Enregistrement
        $path = $request->file('id_card_image')->store('identity_cards', 'public');

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'role'          => $request->role,
            'ifu_number'    => $request->ifu_number,
            'id_card_image' => $path,
            'password'      => Hash::make($request->password),
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard');
    }

    /**
     * Logique de détection simplifiée
     */
    private function detectIdentityCard($file)
    {
        $data = getimagesize($file);
        return ($data[0] >= 400); // Valide si l'image est assez large
    }
}