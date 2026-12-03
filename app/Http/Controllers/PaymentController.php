<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Request $request, Order $order): View
    {
        $order = $request->user()->customerOrders()
            ->with(['restaurant', 'items'])
            ->findOrFail($order->id);

        return view('orders.payment', compact('order'));
    }

    public function success(Request $request, Order $order): View
    {
        $order = $request->user()->customerOrders()
            ->with(['restaurant', 'items'])
            ->findOrFail($order->id);
        abort_if($order->payment_method === null, 404);

        return view('orders.payment-success', compact('order'));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        $order = $request->user()->customerOrders()->findOrFail($order->id);
        abort_unless($order->payment_status === 'pending', 409);

        $validated = $request->validate([
            'payment_method' => ['required', 'in:pix,card,cash'],
        ]);

        $order->update(['payment_method' => $validated['payment_method']]);

        return to_route('orders.payment.success', $order);
    }
}
