<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request, User $restaurant): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $cartKey = 'carts.'.$restaurant->id;
        $cart = $request->session()->get($cartKey, []);

        if ($cart === []) {
            throw ValidationException::withMessages(['cart' => 'Seu pedido está vazio. Adicione um prato antes de finalizar.']);
        }

        $order = DB::transaction(function () use ($request, $restaurant, $cart, $validated) {
            $products = $restaurant->products()
                ->whereIn('id', array_keys($cart))
                ->where('is_available', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages(['cart' => 'Um ou mais pratos não estão mais disponíveis. Revise seu pedido.']);
            }

            $subtotalCents = 0;
            foreach ($cart as $productId => $quantity) {
                $subtotalCents += (int) round((float) $products->get($productId)->price * 100) * (int) $quantity;
            }

            if ($subtotalCents > 9_999_999_999) {
                throw ValidationException::withMessages(['cart' => 'O total do pedido excede o limite permitido. Revise as quantidades.']);
            }

            $order = $request->user()->customerOrders()->create([
                'restaurant_id' => $restaurant->id,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $subtotalCents / 100,
            ]);

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                $unitCents = (int) round((float) $product->price * 100);
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $unitCents / 100,
                    'quantity' => $quantity,
                    'line_total' => ($unitCents * (int) $quantity) / 100,
                ]);
            }

            return $order;
        });

        $request->session()->forget($cartKey);

        return to_route('orders.payment', $order)->with('status', 'Pedido enviado. Escolha como prefere pagar.');
    }
}
