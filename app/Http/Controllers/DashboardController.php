<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'productsCount' => Product::count(),
                'stockValue'    => (float) Product::sum(DB::raw('price * stock')),
                'monthlySales'  => 0, // à brancher quand la table des ventes existera
                'lowStockCount' => Product::where('stock', '<=', 5)->count(),
            ],
            'recentMovements' => [], // à brancher avec les ventes et approvisionnements
            'periodLabel' => ucfirst(now()->locale('fr')->translatedFormat('F Y')),
        ]);
    }
}