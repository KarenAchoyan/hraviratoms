<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CustomerOrdersController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $orders = Order::where('user_id', $user->id)
            ->with(['template', 'invitation'])
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Customer/Orders', [
            'orders' => $orders,
        ]);
    }

    public function show($id)
    {
        $user = Auth::user();
        
        $order = Order::where('user_id', $user->id)
            ->with(['template', 'invitation'])
            ->findOrFail($id);

        return Inertia::render('Customer/OrderDetails', [
            'order' => $order,
        ]);
    }
}
