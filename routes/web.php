<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerFeedbackController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\SitePageController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DeliveryController as AdminDeliveryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ServiceRequestAdminController;
use App\Http\Controllers\Admin\SetupController as AdminSetupController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\CourierPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/boutique/suggestions', [CatalogController::class, 'suggestions'])->middleware('throttle:30,1')->name('catalog.suggestions');
Route::get('/boutique', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produits/{product:slug}', [CatalogController::class, 'show'])->name('products.show');
Route::get('/services', [ServiceRequestController::class, 'index'])->name('services.index');
Route::post('/services/demande', [ServiceRequestController::class, 'store'])->middleware('throttle:10,1')->name('services.store');
Route::get('/avis-support', [CustomerFeedbackController::class, 'index'])->name('feedback.index');
Route::post('/avis-support', [CustomerFeedbackController::class, 'store'])->middleware('throttle:5,1')->name('feedback.store');
Route::get('/setups', [SetupController::class, 'index'])->name('setups.index');
Route::get('/setups/{setup:slug}', [SetupController::class, 'show'])->name('setups.show');
Route::post('/setups/{setup:slug}/panier', [SetupController::class, 'addToCart'])->middleware('throttle:10,1')->name('setups.cart.add');

Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/articles', [CartController::class, 'add'])->name('cart.add');
Route::patch('/panier/{product}', [CartController::class, 'update'])->whereNumber('product')->name('cart.update');
Route::delete('/panier/{product}', [CartController::class, 'remove'])->whereNumber('product')->name('cart.remove');

Route::get('/commande', [CheckoutController::class, 'show'])->name('checkout.index');
Route::post('/commande', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/commande/confirmation/{token}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
Route::get('/suivi', OrderTrackingController::class)->middleware('throttle:10,1')->name('orders.track');
Route::get('/suivi/{token}', [OrderTrackingController::class, 'byToken'])->whereUuid('token')->name('orders.track.token');
Route::get('/course/{token}', [CourierPortalController::class, 'show'])->whereUuid('token')->middleware('throttle:30,1')->name('courier.orders.show');
Route::post('/course/{token}/livree', [CourierPortalController::class, 'delivered'])->whereUuid('token')->middleware('throttle:10,1')->name('courier.orders.delivered');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::get('/profil', [AdminAccountController::class, 'profile'])->name('accounts.profile');
    Route::put('/compte', [AdminAccountController::class, 'updateProfile'])->middleware('throttle:10,1')->name('accounts.profile.update');
    Route::middleware('superadmin')->group(function () {
        Route::get('/comptes', [AdminAccountController::class, 'index'])->name('accounts.index');
        Route::post('/comptes', [AdminAccountController::class, 'store'])->middleware('throttle:10,1')->name('accounts.store');
        Route::patch('/comptes/{user}/acces', [AdminAccountController::class, 'updateAccess'])->middleware('throttle:10,1')->name('accounts.access.update');
        Route::delete('/comptes/{user}', [AdminAccountController::class, 'destroy'])->middleware('throttle:10,1')->name('accounts.destroy');
    });
    Route::get('/produits', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/produits/creer', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/produits', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/produits/{product}/modifier', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/produits/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::patch('/produits/{product}/visibilite', [AdminProductController::class, 'toggle'])->name('products.toggle');
    Route::delete('/produits/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/setups', [AdminSetupController::class, 'index'])->name('setups.index');
    Route::get('/setups/creer', [AdminSetupController::class, 'create'])->name('setups.create');
    Route::post('/setups', [AdminSetupController::class, 'store'])->name('setups.store');
    Route::get('/setups/{setup}/modifier', [AdminSetupController::class, 'edit'])->name('setups.edit');
    Route::put('/setups/{setup}', [AdminSetupController::class, 'update'])->name('setups.update');
    Route::patch('/setups/{setup}/visibilite', [AdminSetupController::class, 'toggle'])->name('setups.toggle');
    Route::get('/commandes', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/{order}', [AdminOrderController::class, 'show'])->whereNumber('order')->name('orders.show');
    Route::patch('/commandes/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::get('/commandes/{order}/preuve-livraison', [AdminOrderController::class, 'deliveryProof'])->name('orders.delivery-proof');
    Route::get('/clients', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/livraisons', [AdminDeliveryController::class, 'index'])->name('deliveries.index');
    Route::post('/livraisons/livreurs', [AdminDeliveryController::class, 'storeCourier'])->name('deliveries.couriers.store');
    Route::put('/livraisons/livreurs/{courier}', [AdminDeliveryController::class, 'updateCourier'])->name('deliveries.couriers.update');
    Route::delete('/livraisons/livreurs/{courier}', [AdminDeliveryController::class, 'destroyCourier'])->name('deliveries.couriers.destroy');
    Route::get('/demandes', [ServiceRequestAdminController::class, 'index'])->name('requests.index');
    Route::patch('/demandes/{serviceRequest}', [ServiceRequestAdminController::class, 'update'])->name('requests.update');
    Route::get('/avis-support', [App\Http\Controllers\Admin\CustomerFeedbackController::class, 'index'])->name('feedback.index');
    Route::patch('/avis-support/{customerFeedback}', [App\Http\Controllers\Admin\CustomerFeedbackController::class, 'update'])->name('feedback.update');
    Route::get('/contenus', [SiteContentController::class, 'index'])->name('content.index');
    Route::put('/contenus', [SiteContentController::class, 'update'])->name('content.update');
});

Route::get('/{slug}', SitePageController::class)
    ->whereIn('slug', ['mentions-legales', 'conditions-generales-de-vente', 'politique-de-confidentialite', 'a-propos'])
    ->name('site.pages.show');
