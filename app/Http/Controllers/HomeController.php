<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $userId = Auth::id();

        $totalSalesCount = Sale::where('user_id', $userId)->count();
        $totalSalesAmount = Sale::where('user_id', $userId)->sum('total_amount');
        $totalClientsCount = Client::count();
        $totalProductsCount = Product::count();

        $latestSales = Sale::where('user_id', $userId)
                           ->with(['client', 'user'])
                           ->latest()
                           ->limit(5)
                           ->get();
                           
        return view('home', compact(
            'totalSalesCount',
            'totalSalesAmount',
            'totalClientsCount',
            'totalProductsCount',
            'latestSales'
        ));
    }
}