<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = $request->user()->categories()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('categories', 'name')->where('user_id', $request->user()->id),
            ],
        ]);

        $request->user()->categories()->create($data);

        return to_route('admin.categories.index')->with('status', 'Categoria criada com sucesso.');
    }

    public function edit(Request $request, Category $category): View
    {
        $category = $request->user()->categories()->findOrFail($category->id);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category = $request->user()->categories()->findOrFail($category->id);
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('categories', 'name')
                    ->where('user_id', $request->user()->id)
                    ->ignore($category->id),
            ],
        ]);

        $category->update($data);

        return to_route('admin.categories.index')->with('status', 'Categoria atualizada com sucesso.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $category = $request->user()->categories()->findOrFail($category->id);
        $category->delete();

        return to_route('admin.categories.index')->with('status', 'Categoria excluída. Os produtos vinculados ficaram sem categoria.');
    }
}
