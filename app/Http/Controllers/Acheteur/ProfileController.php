<?php

namespace App\Http\Controllers\Acheteur;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Order;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Afficher le profil de l'acheteur
     */
    public function index()
    {
        $user = Auth::user();
        
        // Statistiques de l'utilisateur
        $stats = [
            'orders_count' => Order::where('user_id', $user->id)->count(),
            'favorites_count' => Favorite::where('user_id', $user->id)->count(),
            'reviews_count' => 0, // À implémenter si vous avez un système d'avis
        ];
        
        return view('acheteur.profile.index', compact('user', 'stats'));
    }

    /**
     * Afficher le formulaire d'édition du profil
     */
    public function edit(Request $request): View
    {
        return view('acheteur.profile.edit', ['user' => $request->user()]);
    }

    /**
     * Mettre à jour le profil
     */
    public function update(ProfileUpdateRequest $request)
    {
        $user = $request->user();
        
        $validated = $request->validated();
        
        // Gestion de l'avatar
        if ($request->hasFile('avatar')) {
            // Supprimer l'ancien avatar
            if ($user->avatar) {
                \Illuminate\Support\Facades\Storage::delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }
        
        $user->fill($validated);
        
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        
        $user->save();
        
        return Redirect::route('acheteur.profile.index')->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Afficher la page de sécurité (changement de mot de passe)
     */
    public function security()
    {
        return view('acheteur.profile.security');
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return Redirect::route('acheteur.profile.security')->with('success', 'Mot de passe mis à jour avec succès.');
    }

    /**
     * Supprimer le compte
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        
        // Supprimer les données associées
        Order::where('user_id', $user->id)->delete();
        Favorite::where('user_id', $user->id)->delete();
        
        // Supprimer l'avatar
        if ($user->avatar) {
            \Illuminate\Support\Facades\Storage::delete($user->avatar);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('success', 'Votre compte a été supprimé avec succès.');
    }
}