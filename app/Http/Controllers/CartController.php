<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request, User $restaurant): View
    {
        $cartKey = 'carts.'.$restaurant->id;
        $cart = $request->session()->get($cartKey, []);
        $products = $restaurant->products()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $staleIds = array_diff(array_keys($cart), $products->keys()->all());

        if ($staleIds !== []) {
            foreach ($staleIds as $staleId) {
                unset($cart[$staleId]);
            }
            $request->session()->put($cartKey, $cart);
            $request->session()->flash('status', 'Itens que não estão mais no cardápio foram removidos do carrinho.');
        }

        $items = collect($cart)->map(function ($quantity, $productId) use ($products) {
            $product = $products->get($productId);

            return [
                'product' => $product,
                'quantity' => (int) $quantity,
                'lineTotal' => ((int) round((float) $product->price * 100) * (int) $quantity) / 100,
            ];
        })->values();
        $subtotalCents = $items->sum(fn ($item) => (int) round((float) $item['product']->price * 100) * $item['quantity']);
        $subtotal = $subtotalCents / 100;

        return view('restaurants.cart', compact('restaurant', 'items', 'subtotal'));
    }

    public function store(Request $request, User $restaurant, Product $product): RedirectResponse
    {
        abort_unless($product->user_id === $restaurant->id && $product->is_available, 404);

        $validated = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:20'],
        ]);
        $cartKey = 'carts.'.$restaurant->id;
        $cart = $request->session()->get($cartKey, []);
        $quantity = (int) ($cart[$product->id] ?? 0) + (int) ($validated['quantity'] ?? 1);

        if ($quantity > 20) {
            return back()->withErrors(['quantity' => 'O limite por produto é de 20 unidades.']);
        }

        $cart[$product->id] = $quantity;
        $request->session()->put($cartKey, $cart);

        return back()->with('status', 'Produto adicionado ao pedido.');
    }

    public function update(Request $request, User $restaurant, Product $product): RedirectResponse
    {
        abort_unless($product->user_id === $restaurant->id, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
        $cartKey = 'carts.'.$restaurant->id;
        $cart = $request->session()->get($cartKey, []);

        if (! array_key_exists($product->id, $cart)) {
            abort(404);
        }

        $cart[$product->id] = (int) $validated['quantity'];
        $request->session()->put($cartKey, $cart);

        return to_route('cart.index', $restaurant)->with('status', 'Quantidade atualizada.');
    }

    public function destroy(Request $request, User $restaurant, Product $product): RedirectResponse
    {
        abort_unless($product->user_id === $restaurant->id, 404);

        $cartKey = 'carts.'.$restaurant->id;
        $cart = $request->session()->get($cartKey, []);

        if (! array_key_exists($product->id, $cart)) {
            abort(404);
        }

        unset($cart[$product->id]);
        $request->session()->put($cartKey, $cart);

        return to_route('cart.index', $restaurant)->with('status', 'Produto removido do pedido.');
    }
}
