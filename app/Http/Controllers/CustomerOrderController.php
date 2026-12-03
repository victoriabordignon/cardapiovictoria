<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->customerOrders()
            ->with(['restaurant', 'items'])
            ->latest()
            ->paginate(12);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        $order = $request->user()->customerOrders()
            ->with(['restaurant', 'items'])
            ->findOrFail($order->id);

        return view('orders.show', compact('order'));
    }
}
