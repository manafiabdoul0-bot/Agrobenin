<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $data = [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalRevenue' => Payment::where('status', 'completé')->sum('amount') ?: 0,
            'totalCategories' => Category::count(),
            'pendingOrders' => Order::where('status', 'en_attente')->count(),
            'todayOrders' => Order::whereDate('created_at', Carbon::today())->count(),
            'recentOrders' => Order::with('user')->latest()->take(10)->get(),
            
            // Rôles
            'agriculteursCount' => User::where('role', 'agriculteur')->count(),
            'acheteursCount' => User::where('role', 'acheteur')->count(),
            'adminsCount' => User::where('role', 'admin')->count(),
            
            // Graphiques
            'months' => $this->getMonths(),
            'ordersData' => $this->getOrdersData(),
            'revenueData' => $this->getRevenueData(),
            
            // Croissances
            'ordersGrowth' => $this->calculateGrowth('orders'),
            'revenueGrowth' => $this->calculateGrowth('revenue'),
            'usersGrowth' => $this->calculateGrowth('users'),
            'productsGrowth' => $this->calculateGrowth('products'),
            
            // Taux de conversion
            'conversionRate' => $this->getConversionRate(),
            
            // Notifications - Avec gestion d'erreur
            'unreadNotifications' => $this->getUnreadNotificationsCount(),
            
            // Statistiques supplémentaires
            'ordersByStatus' => $this->getOrdersByStatus(),
            'topProducts' => $this->getTopProducts(),
            'recentUsers' => User::latest()->take(5)->get(),
            'monthlyStats' => $this->getMonthlyStats(),
        ];

        return view('admin.dashboard', $data);
    }

    /**
     * Récupérer le nombre de notifications non lues avec gestion d'erreur
     */
    private function getUnreadNotificationsCount()
    {
        try {
            // Vérifier si la table notifications existe
            if (!Schema::hasTable('notifications')) {
                return 0;
            }

            // Vérifier si la colonne user_id existe
            if (!Schema::hasColumn('notifications', 'user_id')) {
                return 0;
            }

            // Vérifier si l'utilisateur est connecté
            if (!auth()->check()) {
                return 0;
            }

            // Récupérer le nombre de notifications non lues
            return auth()->user()->notifications()->unread()->count();
            
        } catch (\Exception $e) {
            // En cas d'erreur, retourner 0
            return 0;
        }
    }

    private function getMonths()
    {
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = Carbon::create()->month($i)->translatedFormat('M');
        }
        return $months;
    }

    private function getOrdersData()
    {
        try {
            $ordersByMonth = Order::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->whereYear('created_at', Carbon::now()->year)
                ->groupBy('month')
                ->pluck('count', 'month')
                ->toArray();

            $data = [];
            for ($i = 1; $i <= 12; $i++) {
                $data[] = $ordersByMonth[$i] ?? 0;
            }
            return $data;
        } catch (\Exception $e) {
            return array_fill(0, 12, 0);
        }
    }

    private function getRevenueData()
    {
        try {
            $revenueByMonth = Payment::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
                ->where('status', 'completé')
                ->whereYear('created_at', Carbon::now()->year)
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            $data = [];
            for ($i = 1; $i <= 12; $i++) {
                $data[] = $revenueByMonth[$i] ?? 0;
            }
            return $data;
        } catch (\Exception $e) {
            return array_fill(0, 12, 0);
        }
    }

    private function calculateGrowth($type)
    {
        try {
            $currentMonth = Carbon::now()->month;
            $lastMonth = Carbon::now()->subMonth()->month;

            switch ($type) {
                case 'orders':
                    $current = Order::whereMonth('created_at', $currentMonth)->count();
                    $last = Order::whereMonth('created_at', $lastMonth)->count();
                    break;
                case 'revenue':
                    $current = Payment::whereMonth('created_at', $currentMonth)->where('status', 'completé')->sum('amount');
                    $last = Payment::whereMonth('created_at', $lastMonth)->where('status', 'completé')->sum('amount');
                    break;
                case 'users':
                    $current = User::whereMonth('created_at', $currentMonth)->count();
                    $last = User::whereMonth('created_at', $lastMonth)->count();
                    break;
                case 'products':
                    $current = Product::whereMonth('created_at', $currentMonth)->count();
                    $last = Product::whereMonth('created_at', $lastMonth)->count();
                    break;
                default:
                    return 0;
            }

            return $last > 0 ? round((($current - $last) / $last) * 100) : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getConversionRate()
    {
        try {
            $totalUsers = User::count();
            $totalOrders = Order::count();
            return $totalUsers > 0 ? round(($totalOrders / $totalUsers) * 100, 1) : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getOrdersByStatus()
    {
        try {
            return Order::select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getTopProducts()
    {
        try {
            return DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->select('products.id', 'products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
                ->groupBy('products.id', 'products.name')
                ->orderBy('total_sold', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            return collect();
        }
    }

    private function getMonthlyStats()
    {
        try {
            $stats = [];
            for ($i = 0; $i < 12; $i++) {
                $date = Carbon::now()->subMonths($i);
                $stats[] = [
                    'month' => $date->translatedFormat('M Y'),
                    'orders' => Order::whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->count(),
                    'revenue' => Payment::whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->where('status', 'completé')->sum('amount') ?: 0,
                ];
            }
            return array_reverse($stats);
        } catch (\Exception $e) {
            return [];
        }
    }

    // Méthodes AJAX
    public function getNotifications()
    {
        try {
            return response()->json([
                'count' => $this->getUnreadNotificationsCount(),
                'notifications' => auth()->user()->notifications()->latest()->take(10)->get()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'count' => 0,
                'notifications' => []
            ]);
        }
    }

    public function markNotificationRead($id)
    {
        try {
            $notification = auth()->user()->notifications()->find($id);
            if ($notification) {
                $notification->markAsRead();
            }
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function markAllNotificationsRead()
    {
        try {
            auth()->user()->notifications()->update(['is_read' => true]);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function getStats()
    {
        return response()->json([
            'total_users' => User::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Payment::where('status', 'completé')->sum('amount'),
            'pending_orders' => Order::where('status', 'en_attente')->count(),
        ]);
    }
}