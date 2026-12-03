<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $products = $user->products()->with('category')->orderBy('name')->get();
        $categories = $user->categories()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $image = $data['image'] ?? null;
        unset($data['remove_image']);
        unset($data['image']);

        if ($image) {
            $data['image_path'] = $this->storeImage($image);
            $data['image_url'] = null;
        }

        $request->user()->products()->create($data);

        return to_route('admin.products.index')->with('status', 'Produto criado com sucesso.');
    }

    public function edit(Request $request, Product $product): View
    {
        $product = $request->user()->products()->findOrFail($product->id);
        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product = $request->user()->products()->findOrFail($product->id);
        $data = $this->validatedData($request);
        $image = $data['image'] ?? null;
        $removeImage = (bool) ($data['remove_image'] ?? false);
        unset($data['remove_image']);
        unset($data['image']);
        $oldImagePath = null;

        if ($image) {
            $oldImagePath = $product->image_path;
            $data['image_path'] = $this->storeImage($image);
            $data['image_url'] = null;
        } elseif ($removeImage || ($data['image_url'] ?? null) !== $product->image_url) {
            $oldImagePath = $product->image_path;
            $data['image_path'] = null;
            if ($removeImage) {
                $data['image_url'] = null;
            }
        }

        $product->update($data);

        if ($oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return to_route('admin.products.index')->with('status', 'Produto atualizado com sucesso.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $product = $request->user()->products()->findOrFail($product->id);
        $imagePath = $product->image_path;
        $product->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return to_route('admin.products.index')->with('status', 'Produto excluído com sucesso.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'preparation_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'ingredients' => ['nullable', 'string', 'max:2000'],
            'allergens' => ['nullable', 'string', 'max:1000'],
            'preparation_instructions' => ['nullable', 'string', 'max:5000'],
            'image_url' => ['nullable', 'url:https', 'max:2048'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'remove_image' => ['sometimes', 'boolean'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'is_available' => ['required', 'boolean'],
        ]);
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('dishes', 'public');

        if (! $path) {
            throw new RuntimeException('Não foi possível salvar a imagem do prato.');
        }

        return $path;
    }
}
