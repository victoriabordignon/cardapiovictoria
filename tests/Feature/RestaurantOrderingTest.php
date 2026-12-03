<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CardapioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RestaurantOrderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_customer_can_filter_a_menu_and_submit_a_restaurant_scoped_order(): void
    {
        $restaurant = User::factory()->create(['name' => 'Bistrô Aurora']);
        $customer = User::factory()->create();
        $category = $restaurant->categories()->create(['name' => 'Pratos principais']);
        $dish = $restaurant->products()->create([
            'category_id' => $category->id,
            'name' => 'Ravioli de manjericão',
            'description' => 'Massa fresca com molho da casa.',
            'ingredients' => 'Ricota e manjericão',
            'preparation_instructions' => 'Cozinhe e sirva imediatamente.',
            'price' => '42.50',
            'is_available' => true,
        ]);
        $unavailable = $restaurant->products()->create([
            'name' => 'Prato indisponível',
            'price' => '20.00',
            'is_available' => false,
        ]);

        $this->actingAs($customer)
            ->get(route('restaurants.show', [$restaurant, 'q' => 'manjericão', 'category' => $category->id]))
            ->assertOk()
            ->assertSee($dish->name)
            ->assertDontSee($unavailable->name);

        $this->get(route('restaurants.products.show', [$restaurant, $dish]))
            ->assertOk()
            ->assertSee('Modo de preparo')
            ->assertSee('Cozinhe e sirva imediatamente.');

        $this->post(route('cart.items.store', [$restaurant, $dish]))
            ->assertRedirect()
            ->assertSessionHas('status');
        $this->patch(route('cart.items.update', [$restaurant, $dish]), ['quantity' => 2])
            ->assertRedirect(route('cart.index', $restaurant));
        $this->get(route('cart.index', $restaurant))
            ->assertOk()
            ->assertSee('R$ 85,00');

        $this->post(route('orders.store', $restaurant), ['notes' => 'Sem pimenta'])
            ->assertRedirect(route('orders.payment', 1));

        $order = Order::query()->with('items')->firstOrFail();
        $this->assertSame($customer->id, $order->user_id);
        $this->assertSame($restaurant->id, $order->restaurant_id);
        $this->assertSame('85.00', $order->subtotal);
        $this->assertSame('Ravioli de manjericão', $order->items->first()->product_name);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertFalse(session()->has('carts.'.$restaurant->id));

        $this->get(route('orders.payment', $order))
            ->assertOk()
            ->assertSee('Como você prefere pagar?')
            ->assertSee('Nenhuma cobrança online é feita');
        $this->get(route('orders.payment.success', $order))
            ->assertNotFound();
        $this->post(route('orders.payment.store', $order), ['payment_method' => 'pix'])
            ->assertRedirect(route('orders.payment.success', $order));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_method' => 'pix',
            'payment_status' => 'pending',
        ]);
        $this->get(route('orders.payment.success', $order))
            ->assertOk()
            ->assertSee('Obrigado pela compra!')
            ->assertSee('foi realizado com sucesso')
            ->assertSee('Combine a conclusão do pagamento diretamente com o restaurante.');
        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Pix combinado com o restaurante');
    }

    public function test_restaurants_can_only_manage_their_own_orders_and_valid_status_transitions(): void
    {
        $restaurant = User::factory()->create();
        $otherRestaurant = User::factory()->create();
        $customer = User::factory()->create();
        $order = $customer->customerOrders()->create([
            'restaurant_id' => $restaurant->id,
            'status' => 'pending',
            'subtotal' => '10.00',
            'payment_method' => 'pix',
        ]);

        $this->actingAs($otherRestaurant)
            ->patch(route('admin.orders.update', $order), ['status' => 'preparing'])
            ->assertNotFound();

        $this->actingAs($restaurant)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($customer->email)
            ->assertSee('Confirmar recebimento');

        $this->actingAs($restaurant)
            ->patch(route('admin.orders.update', $order), ['status' => 'preparing'])
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'preparing']);

        $this->patch(route('admin.orders.update', $order), ['status' => 'completed'])
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'preparing']);

        $this->patch(route('admin.orders.payment.confirm', $order))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'payment_status' => 'paid']);

        $this->actingAs($customer)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee($restaurant->name);
        $this->actingAs($customer)
            ->get(route('orders.show', $order))
            ->assertOk();
        $this->get(route('orders.payment', $order))
            ->assertOk()
            ->assertSee('confirmou o recebimento do pagamento')
            ->assertDontSee('Confirmar forma de pagamento');
        $this->post(route('orders.payment.store', $order), ['payment_method' => 'cash'])
            ->assertStatus(409);
        $this->actingAs($otherRestaurant)
            ->get(route('orders.show', $order))
            ->assertNotFound();
        $this->get(route('orders.payment', $order))->assertNotFound();
        $this->get(route('orders.payment.success', $order))->assertNotFound();
    }

    public function test_uploaded_dish_images_are_stored_and_removed_with_the_product(): void
    {
        Storage::fake('public');
        $restaurant = User::factory()->create();

        $this->actingAs($restaurant)
            ->post(route('admin.products.store'), [
                'name' => 'Torta de limão',
                'price' => '18.50',
                'is_available' => '1',
                'image' => UploadedFile::fake()->image('torta.jpg'),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('name', 'Torta de limão')->firstOrFail();
        Storage::disk('public')->assertExists($product->image_path);

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        Storage::disk('public')->assertMissing($product->image_path);
    }

    public function test_the_menu_seeder_creates_ten_complete_dishes_and_is_repeatable(): void
    {
        $this->seed(CardapioSeeder::class);
        $this->seed(CardapioSeeder::class);

        $this->assertDatabaseCount('products', 10);
        $this->assertDatabaseHas('products', [
            'name' => 'Ravioli artesanal de ricota',
            'preparation_minutes' => 30,
        ]);
        $this->assertSame(4, Category::query()->count());
    }
}
