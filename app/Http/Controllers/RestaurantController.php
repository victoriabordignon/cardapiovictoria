<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RestaurantController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $restaurants = User::query()
            ->whereHas('products', fn ($query) => $query->where('is_available', true))
            ->withCount(['products' => fn ($query) => $query->where('is_available', true)])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('restaurants.index', compact('restaurants'));
    }

    public function show(Request $request, User $restaurant): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $restaurant->id),
            ],
        ]);

        $products = $restaurant->products()
            ->where('is_available', true)
            ->with('category')
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('ingredients', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = $restaurant->categories()
            ->whereHas('products', fn ($query) => $query->where('is_available', true))
            ->orderBy('name')
            ->get();
        $cartCount = array_sum($request->session()->get('carts.'.$restaurant->id, []));

        return view('restaurants.show', compact('restaurant', 'products', 'categories', 'cartCount'));
    }

    public function product(User $restaurant, Product $product): View
    {
        abort_unless($product->user_id === $restaurant->id && $product->is_available, 404);
        $product->load('category');
        $cartCount = array_sum(request()->session()->get('carts.'.$restaurant->id, []));

        return view('restaurants.products.show', compact('restaurant', 'product', 'cartCount'));
    }
}
