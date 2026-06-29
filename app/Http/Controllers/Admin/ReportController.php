<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Payment;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Statistiques globales
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', 'livrée')->sum('total_price'),
            'total_payments' => Payment::where('status', 'payé')->sum('amount'),
            'pending_orders' => Order::where('status', 'en_attente')->count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'today_revenue' => Order::where('status', 'livrée')->whereDate('created_at', today())->sum('total_price'),
        ];

        // Ventes par mois (derniers 12 mois)
        $monthlySales = Order::where('status', 'livrée')
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('SUM(total_price) as total'))
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        // Top produits - CORRIGÉ avec price_at_purchase
        $topProducts = OrderItem::select(
                'product_id',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(quantity * price_at_purchase) as revenue')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

       // Top vendeurs - Version avec DB::table() (plus fiable)
$topSellers = DB::table('users')
    ->join('products', 'users.id', '=', 'products.user_id')
    ->join('order_items', 'products.id', '=', 'order_items.product_id')
    ->join('orders', 'order_items.order_id', '=', 'orders.id')
    ->where('users.role', 'agriculteur')
    ->where('orders.status', 'livrée')
    ->select(
        'users.id',
        'users.name',
        'users.email',
        DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
        DB::raw('SUM(order_items.quantity) as total_items_sold'),
        DB::raw('SUM(order_items.quantity * order_items.price_at_purchase) as total_revenue')
    )
    ->groupBy('users.id', 'users.name', 'users.email')
    ->orderBy('total_revenue', 'desc')
    ->limit(10)
    ->get();

        // Répartition des catégories
        $categoryStats = Category::withCount('products')->get();

        // Statuts des commandes
        $orderStatusStats = [
            'en_attente' => Order::where('status', 'en_attente')->count(),
            'confirmée' => Order::where('status', 'confirmée')->count(),
            'en_préparation' => Order::where('status', 'en_préparation')->count(),
            'expédiée' => Order::where('status', 'expédiée')->count(),
            'livrée' => Order::where('status', 'livrée')->count(),
            'annulée' => Order::where('status', 'annulée')->count(),
        ];

        return view('admin.reports.index', compact(
            'stats',
            'monthlySales',
            'topProducts',
            'topSellers',
            'categoryStats',
            'orderStatusStats'
        ));
    }

   public function sales(Request $request)
{
    // ⚠️ Utiliser 'livre' au lieu de 'livrée'
    $query = Order::with(['user', 'items.product'])->where('status', 'livre');

    // Filtres
    if ($request->has('date_from') && !empty($request->date_from)) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }

    if ($request->has('date_to') && !empty($request->date_to)) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    if ($request->has('seller_id') && !empty($request->seller_id)) {
        $query->whereHas('items.product', function($q) use ($request) {
            $q->where('user_id', $request->seller_id);
        });
    }

    $orders = $query->orderBy('created_at', 'desc')->paginate(20);

    $stats = [
        'total_orders' => $query->count(),
        'total_revenue' => $query->sum('total_price'),
        'average_order' => $query->count() > 0 ? $query->sum('total_price') / $query->count() : 0,
        'total_items' => OrderItem::whereIn('order_id', $query->pluck('id'))->sum('quantity'),
    ];

    $sellers = User::where('role', 'agriculteur')->get();

    return view('admin.reports.sales', compact('orders', 'stats', 'sellers'));
}

    public function products(Request $request)
    {
        $query = Product::with(['category', 'seller', 'orderItems']);

        // Filtres
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('description', 'LIKE', "%{$request->search}%");
        }

        if ($request->has('category_id') && !empty($request->category_id)) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('min_price') && !empty($request->min_price)) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price') && !empty($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total' => Product::count(),
            'available' => Product::where('is_available', true)->count(),
            'low_stock' => Product::where('stock_quantity', '<', 10)->where('stock_quantity', '>', 0)->count(),
            'out_of_stock' => Product::where('stock_quantity', '<=', 0)->count(),
        ];

        $categories = Category::all();

        return view('admin.reports.products', compact('products', 'stats', 'categories'));
    }

    public function users(Request $request)
    {
        $query = User::withCount(['orders', 'products']);

        // Filtres
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
        }

        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'agriculteurs' => User::where('role', 'agriculteur')->count(),
            'acheteurs' => User::where('role', 'acheteur')->count(),
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count(),
            'new_today' => User::whereDate('created_at', today())->count(),
        ];

        $roles = ['admin', 'agriculteur', 'acheteur'];
        $statuses = ['active', 'inactive', 'suspended'];

        return view('admin.reports.users', compact('users', 'stats', 'roles', 'statuses'));
    }

    public function orders(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        // Filtres
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        if ($request->has('payment_status') && !empty($request->payment_status)) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->has('user_id') && !empty($request->user_id)) {
            $query->where('user_id', $request->user_id);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total' => Order::count(),
            'total_revenue' => Order::where('status', 'livrée')->sum('total_price'),
            'en_attente' => Order::where('status', 'en_attente')->count(),
            'livree' => Order::where('status', 'livrée')->count(),
            'annulee' => Order::where('status', 'annulée')->count(),
            'today' => Order::whereDate('created_at', today())->count(),
        ];

        $statuses = ['en_attente', 'confirmée', 'en_préparation', 'expédiée', 'livrée', 'annulée'];
        $paymentStatuses = ['en_attente', 'payé', 'échoué', 'remboursé'];
        $users = User::where('role', 'acheteur')->get();

        return view('admin.reports.orders', compact('orders', 'stats', 'statuses', 'paymentStatuses', 'users'));
    }

    public function export(Request $request)
    {
        $type = $request->get('type', 'orders');
        $format = $request->get('format', 'csv');

        $data = [];

        switch ($type) {
            case 'orders':
                $data = Order::with(['user', 'items.product'])->get();
                break;
            case 'sales':
                $data = Order::where('status', 'livrée')->with(['user', 'items.product'])->get();
                break;
            case 'products':
                $data = Product::with(['category', 'seller'])->get();
                break;
            case 'users':
                $data = User::withCount(['orders', 'products'])->get();
                break;
            default:
                $data = Order::with(['user', 'items.product'])->get();
        }

        // Générer le CSV
        $filename = 'rapport_' . $type . '_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w+');

        // Headers
        $headers = [];
        if (!empty($data)) {
            $headers = array_keys($data->first()->toArray());
            fputcsv($handle, $headers);
        }

        // Data
        foreach ($data as $row) {
            fputcsv($handle, $row->toArray());
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function generate(Request $request)
    {
        $type = $request->get('type', 'summary');
        $date_from = $request->get('date_from');
        $date_to = $request->get('date_to');

        $report = [];

        switch ($type) {
            case 'summary':
                $report = [
                    'total_users' => User::count(),
                    'total_products' => Product::count(),
                    'total_orders' => Order::count(),
                    'total_revenue' => Order::where('status', 'livrée')->sum('total_price'),
                    'pending_orders' => Order::where('status', 'en_attente')->count(),
                ];
                break;
            case 'sales':
                $query = Order::where('status', 'livrée');
                if ($date_from) $query->whereDate('created_at', '>=', $date_from);
                if ($date_to) $query->whereDate('created_at', '<=', $date_to);
                $report = $query->get();
                break;
            case 'users':
                $report = User::withCount(['orders', 'products'])->get();
                break;
            default:
                $report = ['message' => 'Type de rapport non reconnu'];
        }

        return response()->json($report);
    }
}