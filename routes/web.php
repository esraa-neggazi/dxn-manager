<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});

// Pages pour les visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

// Pages réservées aux utilisateurs connectés
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])
    ->name('products');

    Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store');

    Route::put('/products/{product}', [ProductController::class, 'update'])
    ->name('products.update');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
    ->name('products.destroy');
    Route::get('/categories', function () {
        return Inertia::render('Categories');
    })->name('categories');

    Route::get('/sales', function () {
        return Inertia::render('Sales');
    })->name('sales');

    Route::get('/supplies', function () {
        return Inertia::render('Supplies');
    })->name('supplies');

    Route::get('/clients', function () {
        return Inertia::render('Clients');
    })->name('clients');

    Route::get('/reports', function () {
        return Inertia::render('Reports');
    })->name('reports');

    Route::get('/history', function () {
        return Inertia::render('History');
    })->name('history');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});