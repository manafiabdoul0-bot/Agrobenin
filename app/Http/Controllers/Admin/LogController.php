<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $query = Log::with('user');

        // Filtres
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('action', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        if ($request->has('user_id') && !empty($request->user_id)) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total' => Log::count(),
            'info' => Log::where('type', 'info')->count(),
            'success' => Log::where('type', 'success')->count(),
            'warning' => Log::where('type', 'warning')->count(),
            'error' => Log::where('type', 'error')->count(),
            'today' => Log::whereDate('created_at', today())->count(),
        ];

        $types = ['info', 'success', 'warning', 'error'];
        $users = \App\Models\User::all();

        return view('admin.logs.index', compact('logs', 'stats', 'types', 'users'));
    }

    public function show($id)
    {
        $log = Log::with('user')->findOrFail($id);
        return view('admin.logs.show', compact('log'));
    }

    public function clear()
    {
        Log::truncate();

        return redirect()->route('admin.logs.index')
            ->with('success', 'Tous les logs ont été supprimés.');
    }

    public function export()
    {
        $logs = Log::with('user')->get();
        return response()->json(['logs' => $logs]);
    }

    public function systemLogs()
    {
        $logFiles = [];
        $path = storage_path('logs');
        
        if (is_dir($path)) {
            $files = scandir($path);
            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'log') {
                    $logFiles[] = [
                        'name' => $file,
                        'size' => filesize($path . '/' . $file),
                        'modified' => date('d/m/Y H:i', filemtime($path . '/' . $file)),
                    ];
                }
            }
            rsort($logFiles);
        }

        return view('admin.logs.system', compact('logFiles'));
    }

    public function viewSystemLog($filename)
    {
        $path = storage_path('logs/' . $filename);
        
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'Fichier de log introuvable.');
        }

        $content = file_get_contents($path);
        $lines = explode("\n", $content);
        $lines = array_slice($lines, 0, 1000); // Limiter à 1000 lignes

        return view('admin.logs.view', compact('filename', 'lines'));
    }
}