<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::with(['user', 'sender']);

        // Filtres
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('message', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        if ($request->has('is_read') && $request->is_read !== '') {
            $query->where('is_read', $request->is_read);
        }

        if ($request->has('is_global') && $request->is_global !== '') {
            $query->where('is_global', $request->is_global);
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => Notification::count(),
            'unread' => Notification::where('is_read', false)->count(),
            'read' => Notification::where('is_read', true)->count(),
            'global' => Notification::where('is_global', true)->count(),
            'today' => Notification::whereDate('created_at', today())->count(),
        ];

        $types = ['info', 'success', 'warning', 'danger'];

        return view('admin.notifications.index', compact('notifications', 'stats', 'types'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.notifications.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,danger',
            'user_id' => 'nullable|exists:users,id',
            'is_global' => 'boolean',
            'link' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['sender_id'] = auth()->id();

        if ($request->has('is_global') && $request->is_global) {
            // Notification globale
            $notification = Notification::create([
                'title' => $data['title'],
                'message' => $data['message'],
                'type' => $data['type'],
                'sender_id' => auth()->id(),
                'is_global' => true,
                'link' => $data['link'] ?? null,
                'is_read' => false,
            ]);

            // Créer des notifications individuelles pour chaque utilisateur
            $users = User::all();
            foreach ($users as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'title' => $data['title'],
                    'message' => $data['message'],
                    'type' => $data['type'],
                    'sender_id' => auth()->id(),
                    'link' => $data['link'] ?? null,
                    'is_read' => false,
                ]);
            }

            return redirect()->route('admin.notifications.index')
                ->with('success', 'Notification globale envoyée à tous les utilisateurs.');
        } else {
            // Notification individuelle
            if (empty($data['user_id'])) {
                return redirect()->back()->with('error', 'Veuillez sélectionner un utilisateur.')->withInput();
            }

            $notification = Notification::create([
                'user_id' => $data['user_id'],
                'title' => $data['title'],
                'message' => $data['message'],
                'type' => $data['type'],
                'sender_id' => auth()->id(),
                'link' => $data['link'] ?? null,
                'is_read' => false,
            ]);

            return redirect()->route('admin.notifications.index')
                ->with('success', 'Notification envoyée avec succès.');
        }
    }

    public function show($id)
    {
        $notification = Notification::with(['user', 'sender'])->findOrFail($id);
        
        // Marquer comme lu si ce n'est pas déjà fait
        if (!$notification->is_read) {
            $notification->markAsRead();
        }
        
        return view('admin.notifications.show', compact('notification'));
    }

    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        $users = User::all();
        $types = ['info', 'success', 'warning', 'danger'];
        return view('admin.notifications.edit', compact('notification', 'users', 'types'));
    }

    public function update(Request $request, $id)
    {
        $notification = Notification::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,danger',
            'is_read' => 'boolean',
            'link' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        
        if ($request->has('is_read')) {
            $data['read_at'] = $request->is_read ? now() : null;
        }

        $notification->update($data);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification supprimée avec succès.');
    }

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        Notification::where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    public function deleteAll()
    {
        Notification::truncate();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Toutes les notifications ont été supprimées.');
    }

    public function getUnread()
    {
        $unreadCount = Notification::where('is_read', false)->count();
        $unreadNotifications = Notification::where('is_read', false)
            ->with(['user', 'sender'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'count' => $unreadCount,
            'notifications' => $unreadNotifications,
        ]);
    }
}