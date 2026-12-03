<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderManagementController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->restaurantOrders()
            ->with(['customer', 'items'])
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $order = $request->user()->restaurantOrders()->findOrFail($order->id);
        $validated = $request->validate([
            'status' => ['required', 'in:preparing,ready,completed,cancelled'],
        ]);
        $transitions = [
            'pending' => ['preparing', 'cancelled'],
            'preparing' => ['ready', 'cancelled'],
            'ready' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        if (! in_array($validated['status'], $transitions[$order->status] ?? [], true)) {
            throw ValidationException::withMessages(['status' => 'Essa alteração de status não é permitida.']);
        }

        $order->update(['status' => $validated['status']]);

        return to_route('admin.orders.index')->with('status', 'Status do pedido atualizado.');
    }

    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        $order = $request->user()->restaurantOrders()->findOrFail($order->id);
        abort_unless($order->payment_method && $order->payment_status === 'pending', 409);

        $order->update(['payment_status' => 'paid']);

        return to_route('admin.orders.index')->with('status', 'Recebimento do pagamento confirmado.');
    }
}
