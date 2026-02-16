<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. ZONE PUBLIQUE (Visiteurs et Membres)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// RECHERCHE PUBLIQUE : Redirige vers ta page search_results
Route::get('/recherche-nationale', [HomeController::class, 'search'])->name('products.search'); 

Route::get('/produit/details/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/marche-de-gros', [HomeController::class, 'wholesale'])->name('page.wholesale');
Route::get('/carte-satellite', [HomeController::class, 'satellite'])->name('page.satellite');

// Pages d'information Footer
Route::view('/guide-utilisateur', 'pages.guide')->name('page.guide');
Route::view('/mentions-legales', 'pages.legal')->name('page.legal');
Route::view('/conditions-ventes', 'pages.cgv')->name('page.cgv');
Route::view('/politique-confidentialite', 'pages.confidentialite')->name('page.privacy');


/*
|--------------------------------------------------------------------------
| 2. ZONE PRIVÉE (Utilisateurs connectés uniquement)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::get('/categorie/{slug}', [HomeController::class, 'category'])->name('category.show');

    // PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PANIER
    Route::get('/mon-panier', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // FAVORIS
    Route::get('/mes-favoris', [FavoriteController::class, 'index'])->name('page.favorites');
    Route::post('/favorites/toggle/{id}', [FavoriteController::class, 'toggle'])->name('favorite.toggle');

    // ACTIONS AGRICULTEUR
    Route::prefix('agriculteur')->group(function () {
        Route::get('/produit/ajouter', [ProductController::class, 'create'])->name('products.create');
        Route::post('/produit/enregistrer', [ProductController::class, 'store'])->name('products.store');
        Route::get('/mes-produits', [ProductController::class, 'myProducts'])->name('products.index');
        Route::delete('/produit/supprimer/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/mes-ventes', [OrderController::class, 'mySales'])->name('orders.my_sales');
        Route::patch('/vente/statut/{id}', [OrderController::class, 'updateItemStatus'])->name('orders.item_status');
        Route::get('/suivi-global', [OrderController::class, 'logisticsIndex'])->name('logistics.index');
    });

    // ACTIONS ACHETEUR
    Route::prefix('commande')->group(function () {
        Route::get('/confirmation/{slug}', [PaymentController::class, 'checkout'])->name('orders.checkout');
        Route::post('/payer/direct/{product_id}', [PaymentController::class, 'process'])->name('payment.process');
        Route::post('/payer/panier', [PaymentController::class, 'processCartPayment'])->name('cart.process');
        Route::get('/mes-achats', [OrderController::class, 'myOrders'])->name('orders.my_purchases');
        Route::get('/suivi-gps/{order_id}', [OrderController::class, 'trackLogistics'])->name('logistics.track');
    });

});

require __DIR__.'/auth.php';