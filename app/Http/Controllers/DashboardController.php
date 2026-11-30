<?php

namespace App\Http\Controllers;

use App\Models\SuntikOrder;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = SuntikOrder::where('user_id', Auth::id())->latest()->limit(5)->get();
        return view('dashboard.index', compact('orders'));
    }

    public function orders()
    {
        $orders = SuntikOrder::with('user')->latest()->paginate(30);
        return view('dashboard.orders', compact('orders'));
    }
}
