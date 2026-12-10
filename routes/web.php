<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->name('dashboard');

Route::get('/products', function () {
    return Inertia::render('Products');
})->name('products');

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