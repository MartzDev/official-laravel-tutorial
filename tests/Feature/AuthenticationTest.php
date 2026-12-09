<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

uses(RefreshDatabase::class);

test('registration screen can be rendered', function () {
    get(route('register'))
        ->assertOk()
        ->assertSee('Crear cuenta');
});

test('new users can register and username is normalized with @', function () {
    $response = post(route('register.store'), [
        'name' => 'Alex Martinez',
        'username' => 'alexmartinez',
        'email' => 'alex@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    assertAuthenticated();
    $response->assertRedirect(route('chirps.index'));

    assertDatabaseHas('users', [
        'name' => 'Alex Martinez',
        'username' => '@alexmartinez',
        'email' => 'alex@example.com',
    ]);
});

test('registration validates unique email and username', function () {
    User::factory()->create([
        'username' => '@existente',
        'email' => 'existente@example.com',
    ]);

    post(route('register.store'), [
        'name' => 'Otro Usuario',
        'username' => 'existente',
        'email' => 'existente@example.com',
        'password' => 'password123',
        'password_confirmation' => 'diferente',
    ])->assertSessionHasErrors(['username', 'email', 'password']);

    assertGuest();
});

test('login screen can be rendered', function () {
    get(route('login'))
        ->assertOk()
        ->assertSee('Iniciar sesión');
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => 'secret1234',
    ]);

    $response = post(route('login.store'), [
        'email' => 'test@example.com',
        'password' => 'secret1234',
    ]);

    assertAuthenticatedAs($user);
    $response->assertRedirect(route('chirps.index'));
});

test('users cannot authenticate with invalid password', function () {
    User::factory()->create([
        'email' => 'test@example.com',
        'password' => 'secret1234',
    ]);

    post(route('login.store'), [
        'email' => 'test@example.com',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors(['email']);

    assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = actingAs($user)
        ->post(route('logout'));

    assertGuest();
    $response->assertRedirect(route('chirps.index'));
});

test('authenticated users are redirected away from login and register', function () {
    $user = User::factory()->create();

    actingAs($user)->get(route('login'))->assertRedirect();
    actingAs($user)->get(route('register'))->assertRedirect();
});
