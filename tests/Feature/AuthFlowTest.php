<?php

namespace Tests\Feature;

use App\Livewire\HomeAuth;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_create_an_account_and_reach_the_restaurant_directory(): void
    {
        Livewire::test(HomeAuth::class)
            ->set('mode', 'register')
            ->set('name', 'Ana Souza')
            ->set('email', 'Ana@Example.com')
            ->set('password', 'senha-segura')
            ->set('password_confirmation', 'senha-segura')
            ->call('authenticate')
            ->assertRedirect(route('restaurants.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ana@example.com']);
        $this->get(route('admin'))->assertOk();
        $this->get(route('restaurants.index'))->assertOk();
    }

    public function test_a_registered_user_can_sign_in_and_guests_cannot_open_admin(): void
    {
        $user = User::factory()->create(['password' => 'senha-segura']);

        $this->get(route('admin'))->assertRedirect(route('home'));

        Livewire::test(HomeAuth::class)
            ->set('email', $user->email)
            ->set('password', 'senha-segura')
            ->call('authenticate')
            ->assertRedirect(route('restaurants.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_guests_are_redirected_before_accessing_restaurants_and_orders(): void
    {
        $restaurant = User::factory()->create();

        $this->get(route('restaurants.index'))->assertRedirect(route('home'));
        $this->get(route('restaurants.show', $restaurant))->assertRedirect(route('home'));
        $this->get(route('orders.index'))->assertRedirect(route('home'));
        $this->post(route('orders.store', $restaurant))->assertRedirect(route('home'));
    }

    public function test_authentication_errors_are_actionable_and_registration_rejects_duplicate_emails(): void
    {
        $user = User::factory()->create(['email' => 'ana@example.com']);

        Livewire::test(HomeAuth::class)
            ->set('email', $user->email)
            ->set('password', 'senha-incorreta')
            ->call('authenticate')
            ->assertHasErrors('email')
            ->assertSee('crie uma conta');

        Livewire::test(HomeAuth::class)
            ->set('mode', 'register')
            ->set('name', 'Ana Souza')
            ->set('email', $user->email)
            ->set('password', 'senha-segura')
            ->set('password_confirmation', 'senha-segura')
            ->call('authenticate')
            ->assertHasErrors(['email' => 'unique']);
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $login = Livewire::test(HomeAuth::class)
            ->set('email', 'missing@example.com')
            ->set('password', 'senha-incorreta');

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $login->call('authenticate');
        }

        $login->assertSee('Muitas tentativas de acesso');
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
