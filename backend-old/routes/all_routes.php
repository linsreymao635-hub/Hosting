<?php
// ============================================================
// FILE: routes/api.php
// ============================================================
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController, ProductController, WishlistController, CartController, OrderController, ReviewController};

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::get('/categories',        [ProductController::class, 'categories']);
Route::get('/products',          [ProductController::class, 'index']);
Route::get('/products/{id}',     [ProductController::class, 'show']);
Route::get('/products/{id}/reviews', [ReviewController::class, 'index']);

// Protected routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',              [AuthController::class, 'logout']);
    Route::get('/profile',              [AuthController::class, 'profile']);
    Route::put('/profile',              [AuthController::class, 'updateProfile']);
    Route::put('/change-password',      [AuthController::class, 'changePassword']);

    Route::get('/wishlist',             [WishlistController::class, 'index']);
    Route::post('/wishlist',            [WishlistController::class, 'store']);
    Route::delete('/wishlist/{id}',     [WishlistController::class, 'destroy']);

    Route::get('/cart',                 [CartController::class, 'index']);
    Route::post('/cart',                [CartController::class, 'store']);
    Route::put('/cart/{id}',            [CartController::class, 'update']);
    Route::delete('/cart/{id}',         [CartController::class, 'destroy']);

    Route::post('/checkout',            [OrderController::class, 'checkout']);
    Route::get('/orders',               [OrderController::class, 'index']);
    Route::get('/orders/{id}',          [OrderController::class, 'show']);

    Route::post('/products/{id}/reviews', [ReviewController::class, 'store']);
});


// ============================================================
// FILE: routes/web.php  (Admin Blade Panel)
// ============================================================
use App\Http\Controllers\Admin\{AdminAuthController, DashboardController, CategoryController, ProductController as AdminProductController, OrderController as AdminOrderController};

Route::prefix('admin')->name('admin.')->group(function () {
    // Login
    Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);

    // Protected admin routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('/categories', CategoryController::class)->except(['show']);
        Route::resource('/products', AdminProductController::class)->except(['show']);

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    });
});
