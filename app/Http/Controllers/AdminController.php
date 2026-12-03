<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('admin', [
            'categoryCount' => $user->categories()->count(),
            'productCount' => $user->products()->count(),
            'orderCount' => $user->restaurantOrders()->whereIn('status', ['pending', 'preparing', 'ready'])->count(),
        ]);
    }
}
