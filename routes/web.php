<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ============================================
// IMPORTS AGRICULTEUR
// ============================================
use App\Http\Controllers\Agriculteur\ProductController as AgriculteurProductController;
use App\Http\Controllers\Agriculteur\OrderController as AgriculteurOrderController;
use App\Http\Controllers\Agriculteur\DashboardController as AgriculteurDashboardController;
use App\Http\Controllers\Agriculteur\LogisticController as AgriculteurLogisticController;
use App\Http\Controllers\Agriculteur\ProfileController as AgriculteurProfileController;
use App\Http\Controllers\Agriculteur\NotificationController as AgriculteurNotificationController;

// ============================================
// IMPORTS ACHETEUR
// ============================================
use App\Http\Controllers\Acheteur\OrderController as AcheteurOrderController;
use App\Http\Controllers\Acheteur\CartController as AcheteurCartController;
use App\Http\Controllers\Acheteur\FavoriteController as AcheteurFavoriteController;
use App\Http\Controllers\Acheteur\PaymentController as AcheteurPaymentController;
use App\Http\Controllers\Acheteur\DashboardController as AcheteurDashboardController;
use App\Http\Controllers\Acheteur\ProfileController as AcheteurProfileController;
use App\Http\Controllers\Acheteur\NotificationController as AcheteurNotificationController;

// ============================================
// IMPORTS ADMIN
// ============================================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\LogController as AdminLogController;

/*
|--------------------------------------------------------------------------
| 1. ZONE PUBLIQUE (Visiteurs et Membres)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// RECHERCHE PUBLIQUE
Route::get('/recherche-nationale', [HomeController::class, 'search'])->name('products.search');

// PRODUITS PUBLICS
Route::get('/produit/details/{slug}', [AgriculteurProductController::class, 'show'])->name('products.show');
Route::get('/marche-de-gros', [HomeController::class, 'wholesale'])->name('page.wholesale');
Route::get('/carte-satellite', [HomeController::class, 'satellite'])->name('page.satellite');

// Pages d'information Footer
Route::view('/guide-utilisateur', 'public.guide')->name('page.guide');
Route::view('/mentions-legales', 'public.legal')->name('page.legal');
Route::view('/conditions-ventes', 'public.cgv')->name('page.cgv');
Route::view('/politique-confidentialite', 'public.confidentialite')->name('page.privacy');

// Pages statiques supplémentaires
Route::view('/a-propos', 'public.about')->name('page.about');
Route::view('/contact', 'public.contact')->name('page.contact');

// Paiement public (callback)
Route::post('/payment/callback', [AcheteurPaymentController::class, 'callback'])->name('payment.callback');
Route::get('/payment/success', [AcheteurPaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [AcheteurPaymentController::class, 'cancel'])->name('payment.cancel');

/*
|--------------------------------------------------------------------------
| 2. ZONE PRIVÉE (Utilisateurs connectés uniquement)
|--------------------------------------------------------------------------
*/

// ⚠️ UN SEUL GROUPE POUR TOUTE LA ZONE PRIVÉE
Route::middleware(['auth', 'verified'])->group(function () {

    // ============================================
    // DASHBOARD PARTAGÉ (Redirection)
    // ============================================
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->role === 'agriculteur') {
            return redirect()->route('agriculteur.dashboard');
        } elseif ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('acheteur.dashboard');
    })->name('dashboard');

    // ============================================
    // CATÉGORIE PUBLIQUE (accessible aux membres)
    // ============================================
    Route::get('/categorie/{slug}', [HomeController::class, 'category'])->name('category.show');

    // ============================================
    // PROFIL (Root - Redirection)
    // ============================================
    Route::get('/profile', function () {
        $user = auth()->user();
        if ($user->role === 'agriculteur') {
            return redirect()->route('agriculteur.profile.index');
        } elseif ($user->role === 'admin') {
            return redirect()->route('admin.profile.index');
        }
        return redirect()->route('acheteur.profile.index');
    })->name('profile.index');

    // ============================================
    // ESPACE AGRICULTEUR
    // ============================================
    Route::prefix('agriculteur')->name('agriculteur.')->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [AgriculteurDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [AgriculteurDashboardController::class, 'getStats'])->name('dashboard.stats');

        // PROFIL
        Route::get('/profile', [AgriculteurProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/edit', [AgriculteurProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [AgriculteurProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/security', [AgriculteurProfileController::class, 'security'])->name('profile.security');
        Route::put('/profile/security', [AgriculteurProfileController::class, 'updatePassword'])->name('profile.update-password');
        Route::delete('/profile', [AgriculteurProfileController::class, 'destroy'])->name('profile.destroy');

        // PRODUITS
        Route::get('/produits', [AgriculteurProductController::class, 'myProducts'])->name('products.index');
        Route::get('/produit/ajouter', [AgriculteurProductController::class, 'create'])->name('products.create');
        Route::post('/produit/enregistrer', [AgriculteurProductController::class, 'store'])->name('products.store');
        Route::get('/produit/{slug}', [AgriculteurProductController::class, 'show'])->name('products.show');
        Route::get('/produit/{id}/edit', [AgriculteurProductController::class, 'edit'])->name('products.edit');
        Route::put('/produit/{id}', [AgriculteurProductController::class, 'update'])->name('products.update');
        Route::delete('/produit/supprimer/{product}', [AgriculteurProductController::class, 'destroy'])->name('products.destroy');
        Route::post('/produit/{id}/stock', [AgriculteurProductController::class, 'updateStock'])->name('products.update-stock');
        Route::post('/produit/{id}/toggle-availability', [AgriculteurProductController::class, 'toggleAvailability'])->name('products.toggle-availability');
        Route::post('/produit/{id}/duplicate', [AgriculteurProductController::class, 'duplicate'])->name('products.duplicate');
        Route::get('/produits/export', [AgriculteurProductController::class, 'export'])->name('products.export');
        Route::get('/produits/search', [AgriculteurProductController::class, 'search'])->name('products.search');

        // COMMANDES / VENTES
        Route::get('/mes-ventes', [AgriculteurOrderController::class, 'mySales'])->name('orders.sales');
        Route::get('/commande/{id}', [AgriculteurOrderController::class, 'show'])->name('orders.show');
        Route::patch('/vente/statut/{id}', [AgriculteurOrderController::class, 'updateItemStatus'])->name('orders.update-status');
        Route::get('/facture/{id}', [AgriculteurOrderController::class, 'generateInvoice'])->name('orders.invoice');
        Route::get('/ventes/export', [AgriculteurOrderController::class, 'export'])->name('orders.export');
        Route::post('/commande/{id}/annuler', [AgriculteurOrderController::class, 'cancel'])->name('orders.cancel');

        // LOGISTIQUE
        Route::get('/suivi-global', [AgriculteurLogisticController::class, 'index'])->name('logistics.index');
        Route::get('/logistique/{id}', [AgriculteurLogisticController::class, 'show'])->name('logistics.show');
        Route::post('/logistique/{id}/status', [AgriculteurLogisticController::class, 'updateStatus'])->name('logistics.update-status');
        Route::get('/logistique/export', [AgriculteurLogisticController::class, 'export'])->name('logistics.export');

        // NOTIFICATIONS
        Route::get('/notifications', [AgriculteurNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [AgriculteurNotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/mark-all-read', [AgriculteurNotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{id}', [AgriculteurNotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::delete('/notifications/delete-all', [AgriculteurNotificationController::class, 'deleteAll'])->name('notifications.delete-all');
        Route::get('/notifications/unread', [AgriculteurNotificationController::class, 'getUnread'])->name('notifications.unread');
    }); // ⚠️ FIN GROUPE AGRICULTEUR

    // ============================================
    // ESPACE ACHETEUR
    // ============================================
    Route::prefix('acheteur')->name('acheteur.')->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [AcheteurDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [AcheteurDashboardController::class, 'getStats'])->name('dashboard.stats');

        // PROFIL
        Route::get('/profile', [AcheteurProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/edit', [AcheteurProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [AcheteurProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/security', [AcheteurProfileController::class, 'security'])->name('profile.security');
        Route::put('/profile/security', [AcheteurProfileController::class, 'updatePassword'])->name('profile.update-password');
        Route::delete('/profile', [AcheteurProfileController::class, 'destroy'])->name('profile.destroy');

        // COMMANDES
        Route::get('/mes-commandes', [AcheteurOrderController::class, 'index'])->name('orders.index');
        Route::get('/commande/{id}', [AcheteurOrderController::class, 'show'])->name('orders.show');
        Route::get('/suivi-gps/{order_id}', [AcheteurOrderController::class, 'track'])->name('orders.track');
        Route::post('/commande/{id}/cancel', [AcheteurOrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('/commande/{id}/reorder', [AcheteurOrderController::class, 'reorder'])->name('orders.reorder');
        Route::get('/facture/{id}', [AcheteurOrderController::class, 'invoice'])->name('orders.invoice');
        Route::get('/commandes/export', [AcheteurOrderController::class, 'export'])->name('orders.export');

        // PANIER
        Route::get('/panier', [AcheteurCartController::class, 'index'])->name('cart.index');
        Route::post('/panier/ajouter/{product_id}', [AcheteurCartController::class, 'add'])->name('cart.add');
        Route::put('/panier/update/{id}', [AcheteurCartController::class, 'update'])->name('cart.update');
        Route::delete('/panier/retirer/{id}', [AcheteurCartController::class, 'remove'])->name('cart.remove');
        Route::delete('/panier/clear', [AcheteurCartController::class, 'clear'])->name('cart.clear');
        Route::get('/panier/checkout', [AcheteurCartController::class, 'checkout'])->name('cart.checkout');

        // PAIEMENT
        Route::get('/confirmation/{slug}', [AcheteurPaymentController::class, 'checkout'])->name('payment.checkout');
        Route::post('/payer/panier', [AcheteurPaymentController::class, 'processCartPayment'])->name('payment.process-cart');
        Route::post('/payer/direct/{product_id}', [AcheteurPaymentController::class, 'processDirectPayment'])->name('payment.process-direct');
        
        // ✅ LISTE DES PAIEMENTS DE L'ACHETEUR
        Route::get('/mes-paiements', [AcheteurPaymentController::class, 'index'])->name('payment.index');
         // ✅ AJOUTER CETTE ROUTE POUR L'EXPORT
    Route::get('/paiements/export', [AcheteurPaymentController::class, 'export'])->name('payment.export');
    
    // ✅ AJOUTER CETTE ROUTE POUR VOIR UN PAIEMENT
    Route::get('/paiement/{id}', [AcheteurPaymentController::class, 'show'])->name('payment.show');

        // FAVORIS
        Route::get('/favoris', [AcheteurFavoriteController::class, 'index'])->name('favorites.index');
        Route::post('/favoris/toggle/{product_id}', [AcheteurFavoriteController::class, 'toggle'])->name('favorites.toggle');
        Route::post('/favoris/add-to-cart/{id}', [AcheteurFavoriteController::class, 'addToCart'])->name('favorites.add-to-cart');
        Route::delete('/favoris/remove-all', [AcheteurFavoriteController::class, 'removeAll'])->name('favorites.remove-all');

        // NOTIFICATIONS
        Route::get('/notifications', [AcheteurNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [AcheteurNotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/mark-all-read', [AcheteurNotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
        Route::delete('/notifications/{id}', [AcheteurNotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::delete('/notifications/delete-all', [AcheteurNotificationController::class, 'deleteAll'])->name('notifications.delete-all');
        Route::get('/notifications/unread', [AcheteurNotificationController::class, 'getUnread'])->name('notifications.unread');
    }); // ⚠️ FIN GROUPE ACHETEUR

}); // ⚠️ FIN GROUPE AUTH (UN SEUL !)

/*
|--------------------------------------------------------------------------
| 3. ZONE ADMIN COMPLÈTE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/notifications', [AdminDashboardController::class, 'getNotifications'])->name('dashboard.notifications');
    Route::post('/dashboard/notifications/{id}/read', [AdminDashboardController::class, 'markNotificationRead'])->name('dashboard.notification.read');
    Route::post('/dashboard/notifications/read-all', [AdminDashboardController::class, 'markAllNotificationsRead'])->name('dashboard.notifications.read-all');
    Route::get('/dashboard/stats', [AdminDashboardController::class, 'getStats'])->name('dashboard.stats');

    // PROFIL ADMIN
    Route::get('/profile', [AdminUserController::class, 'profile'])->name('profile.index');
    Route::get('/profile/edit', [AdminUserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AdminUserController::class, 'updateProfile'])->name('profile.update');

    // UTILISATEURS
    Route::resource('users', AdminUserController::class);
    Route::post('users/bulk-action', [AdminUserController::class, 'bulkAction'])->name('users.bulk');
    Route::get('users/export', [AdminUserController::class, 'export'])->name('users.export');
    Route::get('users/search', [AdminUserController::class, 'search'])->name('users.search');
    Route::post('users/{id}/activate', [AdminUserController::class, 'activate'])->name('users.activate');
    Route::post('users/{id}/suspend', [AdminUserController::class, 'suspend'])->name('users.suspend');

    // PRODUITS
    Route::resource('products', AdminProductController::class);
    Route::post('products/{id}/stock', [AdminProductController::class, 'updateStock'])->name('products.update-stock');
    Route::post('products/{id}/toggle-featured', [AdminProductController::class, 'toggleFeatured'])->name('products.toggle-featured');
    Route::post('products/bulk-delete', [AdminProductController::class, 'bulkDelete'])->name('products.bulk-delete');
    Route::get('products/export', [AdminProductController::class, 'export'])->name('products.export');
    Route::get('products/search', [AdminProductController::class, 'search'])->name('products.search');
    Route::post('products/{id}/approve', [AdminProductController::class, 'approve'])->name('products.approve');
    Route::post('products/{id}/reject', [AdminProductController::class, 'reject'])->name('products.reject');

    // CATÉGORIES
    Route::resource('categories', AdminCategoryController::class);
    Route::post('categories/{id}/toggle-active', [AdminCategoryController::class, 'toggleActive'])->name('categories.toggle-active');
    Route::post('categories/bulk-delete', [AdminCategoryController::class, 'bulkDelete'])->name('categories.bulk-delete');
    Route::get('categories/export', [AdminCategoryController::class, 'export'])->name('categories.export');
    Route::get('categories/search', [AdminCategoryController::class, 'search'])->name('categories.search');

    // COMMANDES
    Route::resource('orders', AdminOrderController::class);
    Route::post('orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('orders/bulk-delete', [AdminOrderController::class, 'bulkDelete'])->name('orders.bulk-delete');
    Route::get('orders/{id}/invoice', [AdminOrderController::class, 'generateInvoice'])->name('orders.invoice');
    Route::get('orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
    Route::get('orders/search', [AdminOrderController::class, 'search'])->name('orders.search');

    // PAIEMENTS
    Route::resource('payments', AdminPaymentController::class);
    Route::post('payments/{id}/refund', [AdminPaymentController::class, 'refund'])->name('payments.refund');
    Route::get('payments/export', [AdminPaymentController::class, 'export'])->name('payments.export');
    Route::get('payments/search', [AdminPaymentController::class, 'search'])->name('payments.search');

    // NOTIFICATIONS
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [AdminNotificationController::class, 'index'])->name('index');
        Route::get('/create', [AdminNotificationController::class, 'create'])->name('create');
        Route::post('/', [AdminNotificationController::class, 'store'])->name('store');
        Route::get('/{id}', [AdminNotificationController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminNotificationController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminNotificationController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminNotificationController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('read');
        Route::get('/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('mark-all-read');
        Route::delete('/delete-all', [AdminNotificationController::class, 'deleteAll'])->name('delete-all');
        Route::get('/unread', [AdminNotificationController::class, 'getUnread'])->name('unread');
    });

    // RAPPORTS
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/products', [AdminReportController::class, 'products'])->name('reports.products');
    Route::get('reports/users', [AdminReportController::class, 'users'])->name('reports.users');
    Route::get('reports/orders', [AdminReportController::class, 'orders'])->name('reports.orders');
    Route::post('reports/generate', [AdminReportController::class, 'generate'])->name('reports.generate');
    Route::get('reports/export', [AdminReportController::class, 'export'])->name('reports.export');

    // PARAMÈTRES
    Route::get('settings', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::get('settings/edit', [AdminSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [AdminSettingsController::class, 'update'])->name('settings.update');
    Route::get('settings/cache-clear', [AdminSettingsController::class, 'cacheClear'])->name('settings.cache-clear');
    Route::get('settings/optimize', [AdminSettingsController::class, 'optimize'])->name('settings.optimize');
    Route::get('settings/system-info', [AdminSettingsController::class, 'systemInfo'])->name('settings.system-info');
    Route::get('settings/backup', [AdminSettingsController::class, 'backup'])->name('settings.backup');

    // LOGS
    Route::get('logs', [AdminLogController::class, 'index'])->name('logs.index');
    Route::get('logs/{id}', [AdminLogController::class, 'show'])->name('logs.show');
    Route::delete('logs/clear', [AdminLogController::class, 'clear'])->name('logs.clear');
    Route::get('logs/export', [AdminLogController::class, 'export'])->name('logs.export');
    Route::get('logs/system', [AdminLogController::class, 'systemLogs'])->name('logs.system');
});
Route::view('/contact', 'public.contact')->name('page.contact');

require __DIR__.'/auth.php';