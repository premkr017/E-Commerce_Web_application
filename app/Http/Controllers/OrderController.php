<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    //
}
<?php namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth; use App\Models\Order;

class OrderController extends Controller
{
    public function index(){ $orders = Auth::user()->orders()->latest()->get(); return view('order.index', compact('orders')); }
}
