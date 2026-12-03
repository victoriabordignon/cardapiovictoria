<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_manage_categories_and_products(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('admin.categories.store'), ['name' => 'Pratos'])
            ->assertRedirect(route('admin.categories.index'));
        $category = Category::query()->where('user_id', $user->id)->firstOrFail();
        $this->get(route('admin.categories.index'))->assertOk()->assertSee('Pratos');
        $this->get(route('admin.categories.edit', $category))->assertOk();

        $this->post(route('admin.products.store'), [
            'name' => 'Ravioli',
            'description' => 'Massa artesanal',
            'price' => '38.00',
            'category_id' => $category->id,
            'is_available' => '1',
        ])->assertRedirect(route('admin.products.index'));
        $product = Product::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame($category->id, $product->category_id);
        $this->get(route('admin.products.index'))->assertOk()->assertSee('Ravioli');
        $this->get(route('admin.products.edit', $product))->assertOk();

        $this->put(route('admin.categories.update', $category), ['name' => 'Massas'])
            ->assertRedirect(route('admin.categories.index'));
        $this->put(route('admin.products.update', $product), [
            'name' => 'Ravioli da casa',
            'description' => '',
            'price' => '40.50',
            'category_id' => $category->id,
            'is_available' => '0',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Ravioli da casa',
            'price' => '40.50',
            'is_available' => false,
        ]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => null,
        ]);

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_users_cannot_access_or_assign_another_users_records(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $owner->categories()->create(['name' => 'Sobremesas']);
        $product = $owner->products()->create([
            'category_id' => $category->id,
            'name' => 'Bolo',
            'price' => '12.00',
            'is_available' => true,
        ]);

        $this->actingAs($otherUser)
            ->get(route('admin.products.edit', $product))
            ->assertNotFound();

        $this->actingAs($otherUser)
            ->post(route('admin.products.store'), [
                'name' => 'Produto indevido',
                'price' => '10.00',
                'category_id' => $category->id,
                'is_available' => '1',
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseMissing('products', ['name' => 'Produto indevido']);
    }
}
