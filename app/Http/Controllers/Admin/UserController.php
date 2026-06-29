<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs avec filtres
     */
    public function index(Request $request)
    {
        $query = User::withCount(['orders', 'products']);

        // Recherche
        if ($request->has('search') && !empty($request->search)) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        // Filtre par rôle
        if ($request->has('role') && !empty($request->role) && $request->role != 'all') {
            $query->where('role', $request->role);
        }

        // Filtre par statut
        if ($request->has('status') && !empty($request->status) && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'agriculteurs' => User::where('role', 'agriculteur')->count(),
            'acheteurs' => User::where('role', 'acheteur')->count(),
            'new_today' => User::whereDate('created_at', today())->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Créer un utilisateur
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,agriculteur,acheteur',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive,suspended',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Détails d'un utilisateur
     */
    public function show($id)
    {
        $user = User::with(['orders', 'products', 'payments'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role' => 'required|in:admin,agriculteur,acheteur',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive,suspended',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->except(['password', 'password_confirmation']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Vérifier si c'est le dernier admin
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer le dernier administrateur.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Actions groupées (suppression, activation, suspension)
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id',
            'action' => 'required|in:delete,activate,suspend',
        ]);

        $ids = $request->ids;
        $action = $request->action;

        // Vérifier si on supprime un admin seul
        if ($action === 'delete') {
            $admins = User::whereIn('id', $ids)->where('role', 'admin')->count();
            if ($admins > 0 && User::where('role', 'admin')->count() <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer le dernier administrateur.'
                ], 400);
            }
        }

        // Exécuter l'action
        if ($action === 'delete') {
            User::whereIn('id', $ids)->delete();
        } elseif ($action === 'activate') {
            User::whereIn('id', $ids)->update(['status' => 'active']);
        } elseif ($action === 'suspend') {
            User::whereIn('id', $ids)->update(['status' => 'suspended']);
        }

        return response()->json([
            'success' => true,
            'message' => count($ids) . ' utilisateur(s) ' . ($action === 'delete' ? 'supprimé(s)' : 'mis à jour') . ' avec succès.'
        ]);
    }

    /**
     * Export CSV/Excel
     */
    public function export(Request $request)
    {
        $query = User::query();

        // Filtres
        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }

        $users = $query->get();

        $filename = 'utilisateurs_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['ID', 'Nom', 'Email', 'Téléphone', 'Rôle', 'Statut', 'Ville', 'Inscrit le']);

        foreach ($users as $user) {
            fputcsv($handle, [
                $user->id,
                $user->name,
                $user->email,
                $user->phone ?? 'N/A',
                $user->role,
                $user->status ?? 'Actif',
                $user->city ?? 'N/A',
                $user->created_at->format('d/m/Y')
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Recherche AJAX pour autocomplete
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        $users = User::where('name', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%')
            ->limit(10)
            ->get(['id', 'name', 'email', 'role']);

        return response()->json($users);
    }

    /**
     * Suspendre un utilisateur
     */
    public function suspend($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Impossible de suspendre un administrateur.');
        }

        $user->update(['status' => 'suspended']);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur suspendu avec succès.');
    }

    /**
     * Réactiver un utilisateur
     */
    public function activate($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur réactivé avec succès.');
    }
}